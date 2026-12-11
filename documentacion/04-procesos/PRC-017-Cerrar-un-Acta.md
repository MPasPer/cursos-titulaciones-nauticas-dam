# PRC-017 — Cerrar un Acta

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| ----------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Documento** | Cerrar un Acta |
| **Identificador** | `PRC-017` |
| **Versión** | 1.2 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-08-23 |
| **Última revisión** | 2026-10-14 |
| **Descripción** | Define el proceso funcional mediante el que se comprueba y formaliza el cierre de un Acta al finalizar su recorrido general, conservando las condiciones aplicadas, las actividades desarrolladas, la situación académica individual de sus AlumnoActa y el contexto histórico necesario para interpretar posteriormente dicho cierre. |
| **Documentos relacionados** | `PRC-000` · `PRC-001` · `PRC-002` · `PRC-003` · `PRC-004` · `PRC-005` · `PRC-006` · `PRC-007` · `PRC-008` · `PRC-009` · `PRC-010` · `PRC-011` · `PRC-012` · `PRC-013` · `PRC-014` · `PRC-015` · `PRC-016` · `DOM-000` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000` |
| **Dependencias** | `PRC-000` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000` |
| **Palabras clave** | Acta, cierre, AlumnoActa, situación académica, actividades, condiciones, Fecha, Resultado, histórico funcional |

---

## Índice

1. [Propósito](#1-propósito)
2. [Alcance](#2-alcance)
3. [Inicio](#3-inicio)
4. [Resultado](#4-resultado)
5. [Entradas y salidas](#5-entradas-y-salidas)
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

### 1.1. Objetivo general

El propósito de `PRC-017 — Cerrar un Acta` es determinar si un Acta ha alcanzado las condiciones necesarias para finalizar su recorrido general y, cuando corresponda, formalizar su cierre conservando información suficiente para interpretar posteriormente el contexto funcional en el que dicho cierre se produjo.

El proceso deberá permitir determinar y conservar, cuando corresponda:

* Acta objeto de cierre;
* Titulo asociado;
* condiciones concretas aplicables al Acta;
* actividades previstas;
* actividades desarrolladas;
* situación general del Acta;
* `AlumnoActa` relacionados;
* situación académica individual de cada `AlumnoActa`;
* Fechas funcionales relevantes;
* Fecha funcional de cierre;
* Estado;
* Resultado;
* incidencias o condiciones pendientes;
* Usuario actor cuando corresponda;
* autorización efectiva cuando la operación esté protegida;
* trazabilidad;
* histórico funcional;
* y demás información necesaria para interpretar el cierre.

El cierre deberá representar:

**la finalización del recorrido general del Acta**

y no:

**la obtención automática del Titulo por todos sus Alumnos**.

---

### 1.2. Principio general de cierre

Un Acta únicamente deberá cerrarse cuando pueda determinarse de forma coherente que su recorrido general ha finalizado conforme a las condiciones que realmente le resultaban aplicables.

El cierre deberá considerar el contexto propio del Acta.

No deberá deducirse exclusivamente de:

* la Fecha actual;
* una Fecha prevista de finalización;
* la ausencia de nuevas actividades;
* la existencia de Resultados;
* la situación de un único `AlumnoActa`;
* la obtención del Titulo por uno o varios Alumnos;
* ni un cambio técnico de Estado.

Deberá existir una comprobación funcional del Acta y de la información necesaria para interpretar su recorrido.

Cuando una condición dependa de una funcionalidad configurable deberá determinarse si dicha funcionalidad resultaba aplicable al Acta.

La ausencia de hechos pertenecientes exclusivamente a una funcionalidad que no resultaba aplicable no deberá interpretarse como incumplimiento de una condición de cierre.

---

### 1.3. Cierre del Acta y situación de AlumnoActa

El cierre general del Acta deberá mantenerse expresamente diferenciado de la situación académica individual de cada `AlumnoActa`.

Por tanto:

**Acta cerrada**

no equivale a

**todos los AlumnoActa han obtenido el Titulo**.

Un Acta podrá alcanzar el final de su recorrido general aunque existan `AlumnoActa` con situaciones académicas diferentes.

Según las condiciones aplicables, podrán existir Alumnos que:

* hayan satisfecho todas las condiciones;
* hayan obtenido resultados favorables;
* mantengan condiciones pendientes;
* no hayan satisfecho determinadas condiciones;
* hayan abandonado su recorrido;
* hayan sido trasladados;
* hayan cambiado de titulación;
* dispongan de reconocimientos o acreditaciones;
* o presenten otra situación académica admitida.

Cada `AlumnoActa` deberá conservar su propia situación académica con independencia del cierre general del Acta.

---

### 1.4. Relación con la situación académica individual

Antes del cierre deberá poder conocerse, cuando resulte necesario, la situación académica de los `AlumnoActa` relacionados con el Acta.

La determinación de dicha situación corresponderá a:

`PRC-007 — Determinar la Situación Académica de un AlumnoActa`.

`PRC-017` no deberá volver a ejecutar conceptualmente todo el proceso académico individual.

Deberá utilizar sus resultados cuando sean necesarios para comprobar que el Acta puede cerrarse de forma coherente.

Por tanto:

**determinar situación académica de AlumnoActa**

no equivale a

**cerrar el Acta**;

y

**cerrar el Acta**

no deberá modificar automáticamente la situación académica individual previamente determinada.

---

### 1.5. Condiciones concretas del Acta

El cierre deberá interpretarse respecto de las condiciones concretas que resultaron aplicables al Acta.

No deberá reconstruirse exclusivamente a partir de:

* condiciones actuales del Titulo;
* valores actuales de una Plantilla;
* Configuracion modificada posteriormente;
* Normativa que haya cambiado;
* ni otros valores externos cuya evolución pudiera alterar retrospectivamente el significado del Acta.

Deberá conservarse suficiente contexto para determinar:

* qué condiciones resultaban aplicables;
* qué adaptaciones válidas se realizaron;
* qué actividades fueron previstas;
* qué actividades fueron desarrolladas;
* qué hechos resultaron relevantes;
* y bajo qué contexto se produjo finalmente el cierre.

Cuando una condición derive de una funcionalidad configurable deberá conservarse suficiente contexto para determinar si dicha funcionalidad resultaba aplicable durante el recorrido del Acta.

Deberán mantenerse diferenciadas:

**condición no aplicable por configuración funcional**

y

**condición aplicable no satisfecha**.

La Configuracion no deberá permitir considerar no aplicable una condición obligatoria cuando dicha posibilidad no esté admitida por las reglas correspondientes.

---

### 1.6. Actividades previstas y desarrolladas

El cierre deberá permitir interpretar qué actividades formaban parte del recorrido del Acta y cuáles fueron efectivamente desarrolladas.

No deberá suponerse que:

**actividad prevista**

equivale necesariamente a

**actividad desarrollada**.

Cuando una actividad:

* haya sido cancelada;
* sustituida;
* modificada;
* no haya llegado a realizarse;
* o haya seguido otro recorrido admitido,

dicha situación deberá conservarse cuando resulte necesaria para interpretar correctamente el Acta.

El cierre no deberá falsear retrospectivamente la planificación original ni presentar como desarrollada una actividad que no lo fue.

---

### 1.7. Cierre y Resultado

El cierre podrá producir o asociarse a un Resultado cuando dicho Resultado sea necesario para expresar el desenlace funcional de la operación.

Resultado deberá mantenerse diferenciado de:

* Estado;
* Fecha;
* situación académica de `AlumnoActa`;
* autorización;
* y existencia histórica del Acta.

El Resultado del cierre deberá expresar el desenlace de la actuación correspondiente sin sustituir los hechos funcionales que justifican dicho desenlace.

---

### 1.8. Fecha funcional de cierre

Cuando el cierre del Acta constituya un hecho temporal con significado funcional deberá representarse mediante `Fecha`.

La Fecha funcional de cierre deberá mantenerse diferenciada de:

* `created_at`;
* `updated_at`;
* instante técnico de persistencia;
* Fecha prevista de finalización;
* Fecha de una actividad;
* Fecha de un Examen;
* y demás Fechas que posean otro significado funcional.

La Fecha de cierre deberá clasificarse mediante `Tipo` conforme al modelo temporal general del dominio.

El registro técnico del momento en que se modifica un dato no deberá sustituir la Fecha funcional en la que el Acta se considera cerrada.

---

### 1.9. Cierre y Estado

Estado podrá utilizarse para representar la situación operativa del Acta cuando corresponda.

Sin embargo:

**Estado cerrado**

no deberá constituir por sí solo la explicación histórica del cierre.

El cierre deberá poder interpretarse mediante los hechos funcionales que lo justifican.

Estado deberá mantenerse diferenciado de:

* Fecha de cierre;
* Resultado;
* condiciones aplicadas;
* actividades desarrolladas;
* situación de los `AlumnoActa`;
* y trazabilidad histórica.

---

### 1.10. Cierre y autorización

Cuando cerrar, revisar o modificar el cierre de un Acta constituya una operación protegida deberá comprobarse la autorización efectiva correspondiente.

`PRC-016 — Gestionar asignaciones de seguridad`

deberá determinar:

**si el Usuario dispone de autorización**.

`PRC-017`

deberá determinar:

**si el Acta cumple las condiciones funcionales necesarias para su cierre**.

Por tanto:

**Usuario autorizado para cerrar un Acta**

no equivale a

**Acta funcionalmente cerrable**.

Ambas condiciones deberán satisfacerse cuando resulten exigibles.

---

### 1.11. Cierre e histórico funcional

El cierre no deberá eliminar, sustituir ni reinterpretar retrospectivamente el recorrido anterior del Acta.

Deberá conservarse información suficiente para reconstruir posteriormente, cuando corresponda:

* cómo fue preparada el Acta;
* qué condiciones resultaron aplicables;
* qué actividades se planificaron;
* qué actividades se desarrollaron;
* qué modificaciones se produjeron;
* qué Alumnos participaron;
* qué `AlumnoActa` existieron;
* cuál fue la situación académica individual relevante;
* qué Resultados se produjeron;
* qué incidencias afectaron al recorrido;
* cuándo se produjo el cierre;
* quién realizó la actuación cuando exista Usuario actor;
* y cuál era el contexto funcional aplicable.

`Auditoria` podrá complementar esta trazabilidad.

No deberá sustituir el histórico funcional propio del Acta y de los elementos relacionados.

---

### 1.12. Cierre y modificación posterior

El cierre deberá establecer una frontera funcional en el recorrido general del Acta.

Una vez cerrado el Acta, las modificaciones posteriores que afecten a información consolidada deberán estar sujetas a las reglas específicas que correspondan.

No deberá asumirse que cerrar un Acta convierte técnicamente todos sus datos en inmutables.

Tampoco deberá permitirse que una modificación ordinaria posterior reescriba libremente hechos que ya formaban parte del contexto histórico consolidado por el cierre.

Cuando resulte necesario:

* corregir;
* revisar;
* rectificar;
* reabrir;
* o realizar otra actuación posterior al cierre,

deberá conservarse la trazabilidad suficiente y aplicarse el mecanismo funcional que corresponda.

`PRC-017` no deberá inventar en esta fase un procedimiento de reapertura si dicho procedimiento no se encuentra definido por las reglas del dominio.

---

### 1.13. Principio de trazabilidad

El cierre deberá conservar suficiente información para responder posteriormente, cuando corresponda, a preguntas como:

* qué Acta fue cerrada;
* a qué Titulo correspondía;
* qué condiciones se aplicaron;
* qué actividades se desarrollaron;
* qué actividades no llegaron a desarrollarse;
* qué `AlumnoActa` estaban relacionados;
* cuál era la situación académica individual relevante;
* qué hechos impedían o permitían el cierre;
* qué Resultado produjo la comprobación;
* cuándo se cerró;
* quién realizó el cierre cuando exista Usuario actor;
* y qué contexto funcional resultaba aplicable.

La reconstrucción del cierre no deberá depender exclusivamente del Estado actual ni de `Auditoria`.

---

### 1.14. Principio general del proceso

`PRC-017` deberá interpretarse conforme al siguiente principio:

**cerrar un Acta significa finalizar formalmente su recorrido general después de comprobar las condiciones funcionales aplicables y conservar el contexto necesario para interpretar históricamente dicho cierre, sin convertirlo en la finalización automática ni en la obtención del Titulo de todos sus AlumnoActa.**

Por tanto:

* cierre de Acta no equivale a obtención general del Titulo;
* cierre de Acta no equivale a situación académica individual;
* Fecha prevista de finalización no equivale a Fecha de cierre;
* actividad prevista no equivale a actividad desarrollada;
* Estado no equivale al hecho funcional de cierre;
* Resultado no sustituye los hechos que justifican el cierre;
* autorización no equivale a posibilidad funcional de cierre;
* cierre no equivale a eliminación o sustitución del histórico;
* y Auditoria no sustituye la trazabilidad funcional del Acta;
* condición no aplicable no equivale a condición incumplida;
* ausencia de hechos de una funcionalidad no aplicable no equivale a recorrido incompleto;
* y Configuracion actual no sustituye las condiciones históricamente aplicables.

---

## 2. Alcance

### 2.1. Incluido en el proceso

`PRC-017` comprende, cuando corresponda:

* identificar el Acta que se pretende cerrar;
* comprobar que el Acta ha alcanzado el final de su recorrido general;
* identificar el Titulo asociado;
* recuperar las condiciones concretas que resultaron aplicables al Acta;
* identificar las actividades previstas;
* determinar qué actividades fueron efectivamente desarrolladas;
* identificar actividades no desarrolladas, sustituidas, canceladas o modificadas cuando resulten relevantes;
* comprobar la coherencia del recorrido general del Acta;
* considerar la situación académica individual de los `AlumnoActa` cuando resulte necesaria para interpretar el cierre;
* mantener diferenciada dicha situación individual del cierre general;
* identificar información insuficiente o incoherente;
* determinar si el cierre puede formalizarse;
* impedir el cierre cuando no exista información funcional suficiente;
* conservar la Fecha funcional de cierre;
* determinar el Resultado del proceso;
* modificar el Estado del Acta cuando corresponda;
* comprobar la autorización efectiva cuando la operación esté protegida;
* conservar trazabilidad;
* conservar histórico funcional;
* y mantener suficiente contexto para interpretar posteriormente bajo qué condiciones se cerró el Acta.

---

### 2.2. Fuera del alcance

`PRC-017` no deberá absorber:

* definición de las condiciones generales de un Titulo;
* creación y preparación inicial de un Acta;
* incorporación de Alumno a Acta;
* realización de Practica;
* reconocimiento de antecedentes académicos;
* gestión de participación en convocatorias de Examen;
* determinación completa de la situación académica individual de un `AlumnoActa`;
* traslado entre Actas;
* cambio de titulación;
* planificación completa de actividades;
* asignación funcional de recursos;
* gestión de Desplazamientos;
* acreditación completa de requisitos;
* gestión de comunicaciones;
* gestión económica;
* administración de asignaciones de seguridad;
* emisión del Titulo;
* ni ejecución de las actividades que conformaron el recorrido del Acta.

Estos procesos podrán:

* proporcionar información necesaria para el cierre;
* haber producido hechos que deban considerarse;
* o consumir posteriormente información del Acta cerrada.

`PRC-017` deberá conservar exclusivamente la responsabilidad sobre la comprobación y formalización del cierre general del Acta.

---

### 2.3. Frontera con PRC-002

`PRC-002 — Crear y preparar un Acta` deberá conservar la responsabilidad sobre la creación y preparación inicial del Acta.

Podrá determinar y conservar, entre otros elementos:

* Titulo;
* Empresa responsable;
* condiciones concretas;
* condiciones organizativas;
* Plantilla de Acta cuando corresponda;
* actividades previstas;
* y contexto inicial.

`PRC-017` deberá utilizar dicho contexto para interpretar el recorrido finalmente realizado.

Por tanto:

**preparar un Acta**

no equivale a

**cerrar un Acta**.

Las condiciones previstas inicialmente deberán mantenerse diferenciadas de los hechos realmente producidos durante su recorrido.

---

### 2.4. Frontera con las actividades del Acta

Los procesos responsables de las actividades deberán conservar la responsabilidad sobre su realización y sus hechos propios.

`PRC-017` deberá poder determinar, cuando resulte necesario para el cierre:

* qué actividades estaban previstas;
* cuáles fueron desarrolladas;
* cuáles no se desarrollaron;
* y qué modificaciones funcionalmente relevantes se produjeron.

No deberá recrear ni sustituir los procesos que originaron dichos hechos.

`RN-ACT-008` exige precisamente que al finalizar un Acta pueda determinarse qué actividades fueron desarrolladas y qué condiciones resultaron aplicadas durante su recorrido.

---

### 2.5. Frontera con PRC-007

`PRC-007 — Determinar la Situación Académica de un AlumnoActa` deberá conservar la responsabilidad sobre la situación académica individual.

`PRC-017` podrá utilizar dicha información para interpretar el contexto del cierre general.

No deberá volver a determinar completamente la situación académica de cada Alumno dentro del propio proceso de cierre.

La situación académica final deberá continuar dependiendo del conjunto de condiciones aplicables a cada `AlumnoActa`, no de una única actividad.

Por tanto:

**situación académica final de AlumnoActa**

no equivale a

**situación general de cierre del Acta**.

---

### 2.6. Frontera con la obtención del Titulo

`PRC-017` no deberá interpretar el cierre del Acta como concesión automática del Titulo.

El cierre general podrá coexistir con `AlumnoActa` que:

* hayan satisfecho las condiciones;
* no las hayan satisfecho;
* mantengan otra situación académica final admitida;
* o hayan seguido recorridos funcionales distintos.

`RF-ACT-006` establece expresamente que el cierre general no implica que todos los `AlumnoActa` hayan obtenido el Titulo o completado su recorrido individual.

---

### 2.7. Frontera con traslados y cambios de titulación

Cuando un Alumno haya sido:

* trasladado a otra Acta;
* o afectado por un cambio de titulación,

`PRC-017` deberá considerar el contexto histórico correspondiente únicamente en la medida necesaria para interpretar correctamente el Acta que se cierra.

No deberá:

* ejecutar el traslado;
* ejecutar el cambio de titulación;
* modificar retrospectivamente el `AlumnoActa` de origen;
* ni trasladar automáticamente al cierre del Acta de origen la situación académica del destino.

Cada participación deberá conservar su propia identidad e histórico.

---

### 2.8. Frontera con la gestión económica

La situación económica deberá mantenerse diferenciada del cierre general del Acta.

Cuando alguna condición económica resulte funcionalmente relevante para el cierre, `PRC-017` podrá consumir la información correspondiente de `PRC-015`.

No deberá:

* crear ObligacionEconomica;
* registrar Pago;
* aplicar Pago mediante PagoObligacion;
* generar ApunteContable;
* ni gestionar ajustes económicos.

La existencia de una situación económica concreta no deberá interpretarse automáticamente como condición de cierre salvo que exista una regla específica que establezca dicha dependencia.

Cuando la gestión económica interna no resulte aplicable a la Empresa conforme a su Configuracion, la mera inexistencia de ObligacionEconomica, Pago, PagoObligacion o ApunteContable internos no deberá constituir por sí sola una condición pendiente de cierre.

Esta circunstancia no deberá eliminar otras condiciones económicas que resulten obligatorias por una regla distinta.

---

### 2.9. Frontera con Configuracion y funcionalidades configurables

Configuracion podrá determinar que determinadas funcionalidades resulten aplicables o no aplicables para una Empresa conforme a las reglas correspondientes.

Cuando una condición del recorrido del Acta dependa de una funcionalidad configurable, `PRC-017` deberá utilizar el contexto aplicable para interpretar correctamente el cierre.

La ausencia de hechos pertenecientes exclusivamente a una funcionalidad no aplicable no deberá constituir por sí sola:

* actividad pendiente;
* información insuficiente;
* incoherencia;
* condición incumplida;
* ni causa que impida el cierre.

La deshabilitación posterior de una funcionalidad no deberá eliminar ni reinterpretar los hechos producidos cuando esta resultaba aplicable.

Del mismo modo, su habilitación posterior no deberá crear retrospectivamente actividades, condiciones u obligaciones que no resultaban aplicables al Acta.

`PRC-017` no deberá absorber la responsabilidad general de resolver la Configuracion de la Empresa.

Deberán mantenerse diferenciadas:

**funcionalidad no aplicable**

y

**condición aplicable incumplida**.

---

### 2.10. Frontera con la seguridad

`PRC-016` deberá determinar la autorización efectiva para realizar una operación de cierre cuando esta se encuentre protegida.

`PRC-017` deberá determinar si el Acta resulta funcionalmente cerrable.

Ambas decisiones deberán mantenerse diferenciadas.

Por tanto:

**Usuario autorizado**

no equivale a

**Acta cerrable**.

Esta frontera ya está establecida en `PRC-016`.

---

### 2.11. Frontera con Auditoria

Auditoria podrá registrar actuaciones relacionadas con:

* comprobación;
* intento de cierre;
* cierre;
* modificación posterior;
* u otras acciones relevantes.

Sin embargo:

**Auditoria no deberá sustituir el histórico funcional del Acta.**

La reconstrucción del cierre deberá depender de:

* Acta;
* condiciones aplicadas;
* actividades desarrolladas;
* `AlumnoActa`;
* situaciones académicas;
* Fechas;
* Resultado;
* y demás conceptos propios del dominio.

---

### 2.12. Frontera con una eventual reapertura

La documentación actual establece el cierre funcional del Acta.

No establece todavía un proceso específico de reapertura.

Por tanto, `PRC-017` no deberá inventar:

* condiciones de reapertura;
* permisos específicos de reapertura;
* efectos automáticos sobre actividades;
* ni restauración automática de un Estado anterior.

Si posteriormente el dominio necesitara una reapertura formal, deberá definirse expresamente y propagarse a:

* dominio;
* requisitos;
* reglas;
* procesos;
* y modelo conceptual.

---

### 2.13. Principio de alcance

El alcance de `PRC-017` deberá interpretarse conforme al siguiente principio:

**el proceso comprueba y formaliza la finalización del recorrido general del Acta utilizando los hechos ya producidos por los procesos responsables, sin absorber dichos procesos ni convertir el cierre en una decisión sobre la obtención individual del Titulo.**

Por tanto:

* preparar no equivale a cerrar;
* actividad prevista no equivale a actividad realizada;
* cierre general no equivale a situación académica individual;
* cerrar no equivale a emitir Titulo;
* cierre no equivale automáticamente a situación económica satisfecha;
* autorización no equivale a posibilidad funcional de cierre;
* y Auditoria no sustituye el histórico funcional;
* funcionalidad no aplicable no equivale a condición pendiente;
* ausencia de hechos no exigibles no equivale a información insuficiente;
* y Configuracion posterior no reinterpreta el recorrido histórico del Acta.

---

## 3. Inicio

### 3.1. Inicio general

`PRC-017` podrá iniciarse cuando exista una necesidad funcional de comprobar si un Acta ha finalizado su recorrido general y puede formalizarse su cierre.

La solicitud de cierre no deberá implicar que el Acta resulte automáticamente cerrable.

Deberá iniciarse una comprobación funcional del contexto aplicable.

---

### 3.2. Inicio por finalización del recorrido previsto

El proceso podrá iniciarse cuando las actividades y hechos previstos para el recorrido general del Acta hayan alcanzado un punto en el que pueda evaluarse su finalización.

La llegada a una Fecha prevista no deberá producir automáticamente el cierre.

Deberá comprobarse qué ocurrió realmente durante el recorrido.

---

### 3.3. Inicio por finalización de actividades

El proceso podrá iniciarse cuando las actividades que correspondían al Acta hayan finalizado o dispongan de un Resultado funcional que permita determinar su situación.

Deberá distinguirse:

* actividad desarrollada;
* actividad cancelada;
* actividad sustituida;
* actividad modificada;
* actividad no realizada;
* y demás situaciones admitidas.

La ausencia de actividad futura planificada no deberá equivaler por sí sola al cierre.

---

### 3.4. Inicio por solicitud de Usuario

El proceso podrá iniciarse cuando un Usuario solicite formalizar el cierre.

Cuando la operación se encuentre protegida deberá comprobarse mediante `PRC-016` que dispone de autorización efectiva.

La autorización permitirá intentar el cierre.

No deberá determinar que el cierre resulte funcionalmente válido.

---

### 3.5. Inicio por proceso o mecanismo funcional

Cuando las reglas lo permitan, otro proceso o mecanismo podrá identificar que un Acta debe someterse a comprobación de cierre.

En este caso deberá conservarse el origen correspondiente cuando resulte necesario.

No deberá atribuirse artificialmente la actuación a un Usuario si no existe Usuario actor.

---

### 3.6. Identificación inicial del Acta

Al comenzar deberá identificarse exactamente el Acta objeto de la comprobación.

Deberá poder determinarse, cuando corresponda:

* Titulo;
* Empresa responsable;
* condiciones concretas;
* contexto organizativo;
* actividades;
* `AlumnoActa`;
* Fechas;
* Estado;
* y demás información necesaria.

---

### 3.7. Comprobación del contexto histórico

El proceso deberá iniciarse utilizando el contexto propio del Acta.

No deberá utilizarse exclusivamente la situación actual de:

* Titulo;
* Plantilla de Acta;
* Normativa;
* Configuracion;
* u otros elementos externos

cuando sus valores hayan podido cambiar después de la creación o desarrollo del Acta.

Cuando durante el recorrido hayan intervenido funcionalidades configurables deberá poder determinarse, cuando resulte relevante para el cierre, si dichas funcionalidades resultaban aplicables al Acta.

La Configuracion actual no deberá utilizarse para concluir retrospectivamente que:

* una funcionalidad resultaba aplicable cuando entonces no lo era;
* una funcionalidad no resultaba aplicable cuando entonces sí lo era;
* una actividad era exigible cuando no formaba parte del recorrido aplicable;
* ni un hecho histórico deja de ser válido por una modificación posterior de Configuracion.

---

### 3.8. Identificación de actividades desarrolladas

Deberá poder identificarse qué actividades se desarrollaron durante el recorrido.

`RF-ACT-006` exige que el cierre conserve información suficiente para determinar qué actividades fueron desarrolladas.

Cuando exista diferencia entre planificación y ejecución deberá conservarse la interpretación funcional correspondiente.

---

### 3.9. Identificación de condiciones aplicadas

Deberá poder determinarse qué condiciones resultaron realmente aplicables durante el recorrido del Acta.

El cierre no deberá reconstruirse utilizando únicamente las condiciones generales actuales del Titulo.

Las condiciones concretas del Acta deberán conservar su significado histórico.

Cuando la aplicabilidad de una condición dependa de Configuracion deberá utilizarse el contexto correspondiente al recorrido del Acta.

No deberá considerarse incumplida una condición que válidamente no resultaba aplicable.

---

### 3.10. Identificación de AlumnoActa

Deberán identificarse los `AlumnoActa` relacionados con el Acta cuando su contexto resulte necesario para interpretar el cierre.

No deberá suponerse que todos comparten:

* la misma situación académica;
* el mismo recorrido;
* los mismos Resultados;
* ni las mismas condiciones individuales.

---

### 3.11. Identificación de situación académica individual

Cuando resulte necesario deberá poder conocerse la situación académica final o actual de cada `AlumnoActa`.

La determinación deberá proceder de `PRC-007`.

`PRC-017` deberá utilizarla como información de entrada, no reconstruirla únicamente a partir de una actividad aislada.

`RN-ALU-012` exige que la situación académica final se determine considerando el conjunto de condiciones aplicables a cada `AlumnoActa`.

---

### 3.12. Detección de información insuficiente

Si al iniciar la comprobación faltan datos necesarios para interpretar el recorrido del Acta, el proceso deberá poder detectar dicha insuficiencia.

La información insuficiente no deberá resolverse mediante suposiciones.

Podrá impedir la formalización del cierre hasta que el contexto pueda determinarse correctamente.

La ausencia de información perteneciente exclusivamente a una funcionalidad que no resultaba aplicable no deberá considerarse información insuficiente.

Antes de declarar una información necesaria como ausente deberá determinarse que dicha información era realmente exigible para el Acta.

---

### 3.13. Detección de incoherencias

Cuando existan datos contradictorios sobre:

* actividades;
* condiciones;
* Fechas;
* Resultados;
* `AlumnoActa`;
* Estado;
* o demás elementos relevantes,

deberá detectarse la incoherencia antes de formalizar el cierre.

No deberá modificarse automáticamente el histórico únicamente para permitir cerrar el Acta.

La ausencia coherente de hechos correspondientes a una funcionalidad no aplicable no deberá considerarse una incoherencia.

Deberá distinguirse entre:

* hecho no exigible por no aplicabilidad;
* información obligatoria ausente;
* y contradicción entre hechos existentes.

---

### 3.14. Principio de inicio

El inicio de `PRC-017` deberá interpretarse conforme al siguiente principio:

**la solicitud o proximidad del final de un Acta inicia una comprobación de cierre, no el cierre automático, y dicha comprobación deberá basarse en el recorrido realmente producido y en las condiciones que resultaron aplicables.**

Por tanto:

* solicitud no equivale a cierre;
* Fecha prevista no equivale a cierre;
* última actividad no equivale necesariamente a cierre;
* autorización no equivale a cierre válido;
* y Estado previo no sustituye la comprobación funcional.

---

## 4. Resultado

### 4.1. Resultado general

`PRC-017` deberá producir un Resultado que permita determinar si el Acta:

* ha podido cerrarse;
* no puede cerrarse todavía;
* o requiere resolver información o incoherencias antes de adoptar una decisión válida.

El Resultado deberá conservar suficiente contexto para interpretar la decisión.

---

### 4.2. Resultado de cierre válido

Cuando el Acta cumpla las condiciones funcionales necesarias deberá poder formalizarse el cierre.

El Resultado deberá permitir determinar:

* Acta cerrada;
* Fecha funcional de cierre;
* actividades desarrolladas;
* condiciones aplicadas;
* contexto funcional;
* situación relevante de los `AlumnoActa`;
* Usuario actor cuando exista;
* y demás información necesaria.

El cierre deberá representar la finalización del recorrido general del Acta.

---

### 4.3. Resultado de Acta no cerrable

Cuando el Acta no pueda cerrarse deberá conservarse un Resultado que permita interpretar la causa cuando corresponda.

Podrá deberse, entre otros motivos, a:

* recorrido general todavía no finalizado;
* información insuficiente;
* incoherencias;
* actividades cuyo contexto no pueda determinarse;
* condiciones aplicadas no identificables;
* u otra circunstancia establecida por las reglas aplicables.

No deberá inventarse una causa de cierre o rechazo no respaldada por el dominio.

La mera ausencia de hechos pertenecientes exclusivamente a una funcionalidad que no resultaba aplicable al Acta no deberá constituir por sí sola una causa de cierre no realizado.

---

### 4.4. Resultado por información insuficiente

Cuando no exista información suficiente para determinar válidamente el cierre deberá mantenerse dicha situación.

No deberá formalizarse el cierre mediante:

* valores por defecto;
* inferencias arbitrarias;
* utilización exclusiva del Estado actual;
* o reconstrucción incompleta del contexto.

La información deberá completarse o resolverse conforme a los procesos responsables.

No deberá considerarse información insuficiente la ausencia de datos que no resultaban exigibles por corresponder exclusivamente a una funcionalidad no aplicable.

La exigibilidad de la información deberá interpretarse conforme al contexto funcional aplicable al Acta.

---

### 4.5. Resultado por incoherencia

Cuando existan contradicciones relevantes deberá impedirse una conclusión funcionalmente falsa.

El Resultado deberá permitir identificar que existen incoherencias pendientes de resolución cuando corresponda.

No deberá reescribirse automáticamente el histórico para eliminar la contradicción.

La ausencia coherente de hechos correspondientes a una funcionalidad no aplicable no deberá considerarse por sí sola una incoherencia.

---

### 4.6. Resultado sobre las actividades

Al finalizar el proceso deberá poder determinarse qué actividades fueron desarrolladas durante el recorrido del Acta.

Esta información constituye parte explícita del cierre exigido por `RF-ACT-006`.

Cuando resulte relevante también deberá poder distinguirse qué actividades:

* no se desarrollaron;
* fueron sustituidas;
* fueron canceladas;
* o fueron modificadas.

---

### 4.7. Resultado sobre las condiciones aplicadas

El cierre deberá permitir determinar qué condiciones resultaron aplicadas al Acta durante su recorrido.

No deberá limitarse a enlazar con la definición actual del Titulo si dicha definición puede haber cambiado.

El contexto histórico deberá permitir interpretar las condiciones bajo las que se desarrolló y cerró el Acta.

Cuando la aplicabilidad de una condición haya dependido de Configuracion deberá poder distinguirse entre:

* condición aplicable;
* condición no aplicable;
* condición aplicable satisfecha;
* condición aplicable no satisfecha;
* e información insuficiente para determinar su situación.

Una condición válidamente no aplicable no deberá reinterpretarse como incumplida.

---

### 4.8. Resultado sobre AlumnoActa

El cierre general no deberá modificar automáticamente la situación académica individual de los `AlumnoActa`.

Cada `AlumnoActa` deberá mantener su propia situación final.

`RN-ACT-008` establece expresamente esta independencia.

---

### 4.9. Resultado con AlumnoActa que no han completado el Titulo

La existencia de uno o varios `AlumnoActa` que no hayan satisfecho todas las condiciones necesarias para obtener el Titulo no deberá interpretarse por sí sola como contradicción con el cierre general.

El cierre del Acta y la obtención individual del Titulo deberán mantenerse diferenciados.

La situación individual deberá conservarse correctamente para cada participación.

---

### 4.10. Resultado con AlumnoActa trasladado

Cuando exista `AlumnoActaTraslado`, el cierre deberá respetar la independencia entre:

* participación de origen;
* participación de destino;
* y relación histórica del traslado.

No deberá trasladarse automáticamente al Acta de origen la situación académica del destino.

El Acta cerrada deberá conservar el contexto histórico que realmente le corresponde.

---

### 4.11. Resultado después de un cambio de titulación

Cuando un Alumno haya cambiado de titulación, el cierre deberá conservar correctamente la información correspondiente al contexto del Acta objeto de cierre.

No deberá reinterpretarse retrospectivamente el recorrido anterior a partir de la nueva titulación.

---

### 4.12. Resultado sobre situación económica

`PRC-017` no deberá modificar automáticamente:

* ObligacionEconomica;
* Pago;
* PagoObligacion;
* ApunteContable;
* ni situación económica.

Cuando otra regla requiera consecuencias económicas derivadas del cierre, estas deberán gestionarse mediante `PRC-015`.

Cuando la gestión económica interna no resultara aplicable a la Empresa, la inexistencia de hechos económicos internos no deberá producir por sí sola un Resultado negativo de cierre.

Esta circunstancia no deberá eliminar otras condiciones económicas que resultasen obligatorias conforme a reglas diferentes.

---

### 4.13. Resultado sobre autorización

Una comprobación de cierre podrá producir:

* autorización positiva;
* o autorización negativa

desde el punto de vista de seguridad cuando corresponda.

Sin embargo, esta información deberá mantenerse diferenciada del Resultado funcional del cierre.

Podrán existir:

* Usuario autorizado + Acta cerrable;
* Usuario autorizado + Acta no cerrable;
* Acta funcionalmente cerrable + Usuario no autorizado.

Solo podrá formalizarse la actuación cuando se satisfagan todas las condiciones exigibles.

---

### 4.14. Resultado temporal

Cuando el cierre se produzca deberá conservarse la Fecha funcional correspondiente.

Dicha Fecha deberá representar:

**cuándo se considera funcionalmente cerrado el Acta**.

No deberá deducirse necesariamente del instante técnico de modificación del registro.

---

### 4.15. Resultado sobre Estado

Cuando el modelo utilice Estado para representar la situación del Acta deberá actualizarse conforme al Resultado válido del proceso.

Sin embargo, Estado deberá considerarse una expresión de la situación resultante.

No deberá sustituir:

* Fecha;
* actividades;
* condiciones;
* Resultado;
* ni histórico.

---

### 4.16. Resultado histórico

Después de un cierre válido deberá poder reconstruirse:

* Acta;
* Titulo;
* condiciones aplicadas;
* actividades desarrolladas;
* modificaciones relevantes;
* `AlumnoActa`;
* situaciones académicas individuales;
* Fecha de cierre;
* Estado;
* Resultado;
* Usuario actor cuando corresponda;
* y demás contexto relevante.

Los cambios posteriores no deberán eliminar esta capacidad.

---

### 4.17. Resultado sobre modificaciones posteriores

El cierre deberá constituir una referencia histórica del recorrido general finalizado.

Una modificación posterior no deberá reescribir libremente el contexto consolidado.

Cuando exista una corrección posterior deberán aplicarse las reglas específicas correspondientes y conservarse trazabilidad suficiente.

No deberá inventarse automáticamente una reapertura.

---

### 4.18. Resultado frente a Auditoria

Auditoria podrá registrar la actuación de cierre.

Sin embargo, el Resultado funcional deberá poder interpretarse mediante los propios conceptos del dominio.

Por tanto:

**registro de Auditoria de cierre**

no equivale a

**hecho funcional completo de cierre**.

---

### 4.19. Principio de resultado

El Resultado de `PRC-017` deberá interpretarse conforme al siguiente principio:

**un Acta queda cerrada cuando se ha determinado válidamente la finalización de su recorrido general y se conserva el contexto necesario para interpretar qué actividades se desarrollaron y qué condiciones resultaron aplicadas, manteniendo independientes los recorridos y situaciones académicas de sus AlumnoActa.**

Por tanto:

* cierre general no equivale a obtención individual del Titulo;
* Acta cerrada no implica que todos sus AlumnoActa hayan satisfecho las condiciones;
* situación académica individual no equivale a Resultado de cierre;
* Estado no sustituye el cierre funcional;
* Fecha técnica no sustituye Fecha funcional;
* autorización no sustituye la comprobación funcional;
* cierre no reescribe el histórico;
* y Auditoria no sustituye el Resultado ni el contexto funcional;
* condición no aplicable no equivale a condición incumplida;
* ausencia de hechos no exigibles no equivale a información insuficiente;
* y Configuracion posterior no modifica el contexto funcional bajo el que se produjo el cierre.

---

## 5. Entradas y salidas

### 5.1. Entradas generales

`PRC-017` podrá recibir como entrada la información funcional necesaria para determinar si un Acta ha finalizado su recorrido general y puede formalizarse su cierre.

Deberá poder utilizar, cuando corresponda:

* Acta;
* Titulo;
* condiciones concretas del Acta;
* actividades previstas;
* actividades desarrolladas;
* actividades no desarrolladas cuando resulten relevantes;
* modificaciones producidas durante el recorrido;
* `AlumnoActa`;
* situación académica individual;
* Fechas funcionales;
* Estado;
* Resultados existentes;
* incidencias;
* contexto normativo;
* autorización efectiva;
* y demás información necesaria.

La existencia de cualquiera de estas entradas de forma aislada no deberá implicar automáticamente que el Acta pueda cerrarse.

---

### 5.2. Entrada de Acta

Acta constituye el objeto principal sobre el que se realiza la comprobación de cierre.

Deberá poder identificarse de forma inequívoca.

El Acta deberá proporcionar o permitir relacionar el contexto necesario para interpretar:

* Titulo;
* condiciones concretas;
* actividades;
* `AlumnoActa`;
* Fechas;
* Estado;
* y demás elementos relevantes.

El cierre deberá interpretarse respecto del Acta concreta y no de una definición general abstracta.

---

### 5.3. Entrada de Titulo

Titulo deberá proporcionar el contexto académico general asociado al Acta.

Podrá resultar necesario para interpretar:

* condiciones de obtención;
* actividades;
* Practicas;
* Examen;
* requisitos;
* Prerrequisitos;
* u otros elementos aplicables.

`PRC-017` deberá utilizar el contexto del Titulo sin modificarlo.

Las condiciones actuales del Titulo no deberán sustituir automáticamente las condiciones históricas concretas que resultaron aplicables al Acta.

---

### 5.4. Entrada de condiciones concretas del Acta

Las condiciones concretas del Acta deberán constituir una de las principales entradas para interpretar su cierre.

Deberá poder determinarse qué condiciones:

* resultaban aplicables;
* fueron adaptadas válidamente;
* permanecieron obligatorias;
* y formaron parte del recorrido real del Acta.

El cierre no deberá basarse exclusivamente en la configuración actual externa cuando esta pueda haber cambiado posteriormente.

Cuando la aplicabilidad de una condición dependa de una funcionalidad configurable deberá poder determinarse si dicha funcionalidad resultaba aplicable durante el recorrido del Acta.

La Configuracion posterior no deberá modificar retrospectivamente esta interpretación.

---

### 5.5. Entrada de actividades previstas

La planificación o preparación del Acta podrá aportar las actividades inicialmente previstas.

Estas actividades permitirán interpretar el recorrido planificado.

Sin embargo:

**actividad prevista**

no equivale automáticamente a

**actividad desarrollada**.

La información prevista deberá mantenerse diferenciada del hecho realmente producido.

---

### 5.6. Entrada de actividades desarrolladas

Deberá poder determinarse qué actividades fueron efectivamente desarrolladas.

Esta información constituye una entrada nuclear del cierre.

Podrán resultar relevantes, según el recorrido del Acta:

* Practicas;
* actividades formativas;
* evaluaciones;
* participaciones en Examen;
* u otras actividades funcionales aplicables.

`PRC-017` deberá utilizar los hechos conservados por sus procesos responsables.

No deberá recrearlos.

---

### 5.7. Entrada de actividades no desarrolladas

Cuando resulte necesario para interpretar correctamente el cierre deberá poder determinarse qué actividades previstas:

* no llegaron a desarrollarse;
* fueron canceladas;
* fueron sustituidas;
* fueron modificadas;
* o siguieron otro recorrido admitido.

La ausencia de realización no deberá transformarse retrospectivamente en una actividad desarrollada.

Deberá mantenerse diferenciada una actividad prevista que no llegó a desarrollarse de una actividad que no resultaba exigible por no ser aplicable la funcionalidad correspondiente.

La no aplicabilidad no deberá reinterpretarse automáticamente como cancelación, incumplimiento ni actividad pendiente.

---

### 5.8. Entrada de modificaciones del recorrido

Las modificaciones producidas durante el Acta podrán resultar relevantes para interpretar:

* qué condiciones terminaron aplicándose;
* qué actividades fueron sustituidas;
* qué planificación cambió;
* y qué contexto existía en el momento del cierre.

El cierre deberá utilizar el recorrido realmente producido sin borrar la planificación o situación anterior cuando estas sean necesarias para mantener trazabilidad.

---

### 5.9. Entrada de AlumnoActa

Los `AlumnoActa` relacionados podrán constituir entradas relevantes para interpretar el contexto general del Acta.

Cada `AlumnoActa` deberá conservar su identidad propia.

No deberá suponerse que todos:

* siguen el mismo recorrido;
* presentan los mismos Resultados;
* satisfacen las mismas condiciones;
* ni poseen la misma situación académica final.

---

### 5.10. Entrada de situación académica individual

Cuando la situación académica individual resulte necesaria para el cierre deberá utilizarse la determinación producida por `PRC-007`.

Podrá reflejar, según corresponda:

* condiciones satisfechas;
* condiciones pendientes;
* condiciones no satisfechas;
* condiciones no aplicables;
* información insuficiente;
* incoherencias;
* y situación académica resultante.

`PRC-017` no deberá sustituir esta información por una interpretación simplificada basada en una única actividad.

---

### 5.11. Entrada de AlumnoActa trasladado

Cuando un Alumno haya sido trasladado deberá poder conservarse el contexto correspondiente.

Podrán resultar relevantes:

* `AlumnoActa` de origen;
* `AlumnoActa` de destino;
* `AlumnoActaTraslado`;
* y situación académica propia de cada participación.

El cierre del Acta de origen no deberá utilizar automáticamente la situación académica del destino.

---

### 5.12. Entrada derivada de cambio de titulación

Cuando exista un cambio de titulación deberá poder identificarse qué hechos pertenecen al contexto del Acta que se pretende cerrar.

La nueva titulación no deberá reinterpretar retrospectivamente las condiciones o hechos históricos del Acta anterior.

---

### 5.13. Entrada de Fecha

Las Fechas funcionales podrán resultar necesarias para interpretar:

* inicio del recorrido;
* actividades;
* modificaciones;
* Resultados;
* finalización;
* cierre;
* u otros hechos relevantes.

Cada Fecha deberá conservar su significado mediante `Tipo`.

Las Fechas técnicas no deberán sustituir automáticamente a las Fechas funcionales.

---

### 5.14. Entrada de Estado

Estado podrá aportar información sobre la situación operativa del Acta.

Sin embargo, deberá mantenerse diferenciado de:

* recorrido funcional;
* Fecha;
* Resultado;
* actividades;
* condiciones;
* y cierre efectivo.

Un Estado compatible con cierre no deberá sustituir la comprobación funcional.

---

### 5.15. Entrada de Resultado

Resultados producidos por actividades o procesos relacionados podrán resultar relevantes para interpretar el recorrido del Acta.

`PRC-017` deberá utilizar dichos Resultados en su contexto.

No deberá:

* crearlos;
* modificarlos;
* ni reinterpretarlos fuera de las reglas que les corresponden.

---

### 5.16. Entrada de incidencias o incoherencias

Las incidencias e incoherencias conocidas podrán actuar como entrada cuando afecten a la posibilidad de determinar un cierre válido.

Deberá poder identificarse:

* qué información resulta afectada;
* qué contradicción existe;
* y si impide o no adoptar una decisión válida.

La existencia de una incidencia no deberá resolverse automáticamente modificando el histórico.

---

### 5.17. Entrada de contexto normativo

Cuando las condiciones del Acta dependan de Normativa deberá utilizarse el contexto normativo que resulte aplicable.

Los cambios posteriores de Normativa no deberán modificar automáticamente el significado de las condiciones históricas bajo las que se desarrolló el Acta.

---

### 5.18. Entrada de autorización

Cuando la operación de cierre se encuentre protegida deberá recibirse o determinarse la autorización efectiva correspondiente mediante `PRC-016`.

La autorización deberá permitir únicamente intentar la operación.

No deberá sustituir la comprobación de cierre.

---

### 5.19. Salidas generales

`PRC-017` podrá producir como salida:

* Acta cerrada;
* Acta no cerrable;
* cierre pendiente;
* información insuficiente;
* incoherencias pendientes de resolución;
* Fecha funcional de cierre;
* Estado actualizado cuando corresponda;
* Resultado del proceso;
* contexto de actividades desarrolladas;
* contexto de condiciones aplicadas;
* trazabilidad;
* histórico funcional;
* y demás información necesaria para interpretar la decisión.

---

### 5.20. Salida de cierre válido

Cuando el Acta resulte cerrable deberá poder conservarse la formalización del cierre.

La salida deberá permitir conocer, cuando corresponda:

* Acta;
* Fecha de cierre;
* condiciones aplicadas;
* actividades desarrolladas;
* Resultado;
* Estado;
* y demás contexto.

---

### 5.21. Salida de cierre no realizado

Cuando el cierre no pueda formalizarse deberá mantenerse diferenciada la existencia de una solicitud de cierre del hecho de cierre efectivo.

El Acta no deberá considerarse cerrada únicamente porque:

* se inició la comprobación;
* un Usuario lo solicitó;
* se alcanzó una Fecha prevista;
* o se modificó un dato técnico.

---

### 5.22. Salida por información insuficiente

Cuando falte información necesaria deberá poder devolverse una situación que indique que no es posible determinar válidamente el cierre.

La salida deberá permitir que los procesos responsables completen o corrijan la información correspondiente.

`PRC-017` no deberá inventar los hechos ausentes.

No deberá solicitarse completar información perteneciente exclusivamente a una funcionalidad que válidamente no resultaba aplicable al Acta.

Antes de devolver esta salida deberá determinarse que la información ausente era realmente necesaria para adoptar la decisión de cierre.

---

### 5.23. Salida por incoherencia

Cuando exista una contradicción relevante deberá poder devolverse una situación de cierre no consolidado.

La incoherencia deberá resolverse en el ámbito funcional correspondiente.

No deberá ocultarse mediante un cambio arbitrario de Estado.

---

### 5.24. Salida hacia procesos asociados

Otros procesos podrán consumir información sobre el cierre del Acta.

Podrán necesitar conocer:

* si el Acta está cerrada;
* Fecha funcional de cierre;
* condiciones que resultaron aplicadas;
* actividades desarrolladas;
* situación histórica;
* u otro dato relevante.

El proceso asociado deberá mantener la responsabilidad sobre las consecuencias funcionales pertenecientes a su propio ámbito.

---

### 5.25. Salida histórica

La salida de `PRC-017` deberá permitir reconstruir posteriormente:

* contexto del Acta;
* actividades;
* condiciones;
* `AlumnoActa`;
* Fecha;
* Estado;
* Resultado;
* incidencias;
* y demás información relevante.

No deberá limitarse a un indicador booleano de Acta cerrada.

---

### 5.26. Principio de entradas y salidas

Las entradas y salidas de `PRC-017` deberán interpretarse conforme al siguiente principio:

**el proceso recibe los hechos ya producidos durante el recorrido del Acta, los utiliza para determinar si su finalización general puede formalizarse y produce un cierre contextualizado y trazable sin modificar los hechos utilizados para justificarlo.**

Por tanto:

* planificación no equivale a realización;
* situación de AlumnoActa no equivale a cierre;
* Resultado académico no equivale a Resultado de cierre;
* solicitud no equivale a cierre;
* autorización no equivale a cierre válido;
* y Estado no sustituye los hechos del recorrido;
* condición no aplicable no equivale a condición incumplida;
* ausencia de información no exigible no equivale a información insuficiente;
* y Configuracion actual no sustituye el contexto histórico aplicable.

---

## 6. Participantes

### 6.1. Criterio general

Los participantes de `PRC-017` deberán interpretarse conforme a su función dentro del cierre.

Podrán intervenir:

* Acta;
* Titulo;
* `AlumnoActa`;
* Alumno;
* Usuario;
* procesos originadores de hechos;
* Empresa;
* y demás contextos funcionalmente necesarios.

La participación en el cierre no deberá modificar la identidad o responsabilidad propia de estos conceptos.

---

### 6.2. Acta

Acta constituye el sujeto principal del proceso.

El cierre deberá referirse exactamente a un Acta concreta.

Acta deberá conservar relación con el contexto necesario para interpretar:

* Titulo;
* condiciones;
* actividades;
* `AlumnoActa`;
* Fechas;
* Estado;
* y demás hechos del recorrido.

---

### 6.3. Titulo

Titulo constituye la referencia académica general asociada al Acta.

Podrá aportar las condiciones generales necesarias para interpretar el recorrido.

No deberá sustituir las condiciones concretas históricas del Acta cuando estas hayan sido adaptadas o materializadas específicamente.

---

### 6.4. AlumnoActa

`AlumnoActa` representa la participación individual de un Alumno en el Acta.

Cada `AlumnoActa` deberá conservar:

* recorrido propio;
* hechos académicos propios;
* situación académica propia;
* y contexto histórico propio.

El cierre general del Acta no deberá fusionar ni uniformar dichas situaciones.

---

### 6.5. Alumno

Alumno representa la identidad académica relacionada con cada `AlumnoActa`.

La existencia de Alumno no deberá utilizarse como sustituto de la participación concreta.

Cuando un mismo Alumno participe en diferentes Actas, cada `AlumnoActa` deberá mantenerse independiente.

---

### 6.6. Usuario

Usuario podrá intervenir cuando la operación de cierre sea realizada mediante una cuenta identificable.

Podrá actuar como Usuario solicitante o actor de la operación.

La existencia de Usuario no deberá implicar autorización.

La autorización deberá determinarse mediante `PRC-016`.

---

### 6.7. Empresa

Empresa podrá formar parte del contexto organizativo del Acta.

Cuando resulte necesario podrá aportar información para identificar el ámbito en el que se desarrolló el Acta.

La existencia de Empresa no deberá determinar por sí sola que el Acta pueda cerrarse.

Cuando determinadas funcionalidades sean configurables para la Empresa, su contexto podrá resultar relevante para interpretar qué condiciones eran aplicables al Acta.

La existencia de Empresa no deberá utilizarse para inferir por sí sola dicha aplicabilidad.

---

### 6.8. Procesos originadores de hechos

Otros procesos podrán haber producido información utilizada durante el cierre.

Podrán incluir, entre otros, procesos responsables de:

* preparación del Acta;
* Practicas;
* evaluaciones;
* Examen;
* reconocimientos;
* situación académica;
* traslados;
* cambios de titulación;
* planificación;
* recursos;
* acreditaciones;
* economía;
* y seguridad.

Cuando uno de estos procesos corresponda a una funcionalidad configurable, deberá conservar la responsabilidad sobre la determinación funcional que le corresponda.

`PRC-017` deberá utilizar únicamente el contexto necesario para interpretar el cierre.

---

### 6.9. PRC-007 como proveedor de situación académica

`PRC-007` deberá actuar como fuente funcional de la situación académica individual cuando esta resulte necesaria para el cierre.

`PRC-017` no deberá reconstruir dicha situación mediante una lógica paralela.

La situación de cada `AlumnoActa` deberá mantenerse independiente del cierre general.

---

### 6.10. PRC-016 como proveedor de autorización

`PRC-016` deberá proporcionar la autorización efectiva cuando el cierre sea una operación protegida.

`PRC-017` deberá conservar la decisión funcional sobre la posibilidad de cierre.

---

### 6.11. Participantes múltiples

Un cierre podrá depender de información originada por múltiples participantes o procesos.

La multiplicidad de fuentes no deberá convertir el cierre en varios cierres diferentes.

Deberá existir una única decisión funcional sobre el Acta concreta, sustentada por la información correspondiente.

---

### 6.12. Principio de participación

Los participantes de `PRC-017` deberán interpretarse conforme al siguiente principio:

**Acta constituye el objeto de cierre; Titulo, AlumnoActa, Usuario, Empresa y los procesos relacionados aportan el contexto necesario sin sustituir la responsabilidad propia del proceso de cierre.**

Por tanto:

* Titulo no equivale a Acta;
* Alumno no equivale a AlumnoActa;
* AlumnoActa no equivale a Acta;
* Usuario no equivale a participante académico;
* Usuario autorizado no equivale a responsable funcional suficiente;
* y proceso originador no equivale al proceso de cierre;
* Empresa no equivale a Configuracion aplicable;
* y proceso originador no aplicable no equivale a hecho pendiente.

---

## 7. Información y conceptos implicados

### 7.1. Acta

Acta representa el contexto general cuya finalización funcional se formaliza mediante `PRC-017`.

El cierre deberá relacionarse con un Acta concreta.

Deberá poder conservar información suficiente para interpretar:

* Titulo;
* condiciones;
* actividades;
* participantes;
* `AlumnoActa`;
* Fechas;
* Estado;
* Resultado;
* y histórico.

---

### 7.2. Recorrido general del Acta

El recorrido general representa el conjunto de hechos funcionales que permiten interpretar la evolución del Acta desde su preparación hasta su finalización.

Podrá incluir:

* condiciones concretas;
* planificación;
* actividades;
* modificaciones;
* incidencias;
* Fechas;
* y demás hechos relevantes.

El cierre constituye la finalización de dicho recorrido general.

No deberá confundirse con el recorrido académico individual de cada `AlumnoActa`.

---

### 7.3. Titulo

Titulo representa la referencia académica general asociada al Acta.

Podrá definir las condiciones generales sobre las que posteriormente se concretó el Acta.

No deberá utilizarse su situación actual para sustituir automáticamente el contexto histórico del Acta cerrada.

---

### 7.4. Condiciones de Acta

Las condiciones del Acta representan las condiciones concretas que resultaron aplicables durante su recorrido.

Podrán proceder de:

* Titulo;
* Normativa;
* adaptación permitida;
* Configuracion;
* u otros mecanismos válidos.

El cierre deberá permitir determinar qué condiciones resultaron realmente aplicadas.

Cada condición deberá poder interpretarse conforme a su aplicabilidad real durante el recorrido.

Deberán mantenerse diferenciadas:

* condición aplicable satisfecha;
* condición aplicable no satisfecha;
* condición no aplicable;
* e información insuficiente para determinar su situación.

---

### 7.5. Actividad prevista

Actividad prevista representa una actividad considerada dentro de la preparación o planificación del Acta.

Su existencia no deberá implicar que finalmente se desarrollara.

---

### 7.6. Actividad desarrollada

Actividad desarrollada representa una actividad que efectivamente formó parte del recorrido realizado.

`RF-ACT-006` exige que el cierre permita determinar qué actividades fueron desarrolladas.

Esta información deberá derivarse de los hechos funcionales correspondientes.

---

### 7.7. Actividad no desarrollada

Actividad no desarrollada representa una actividad prevista que finalmente:

* no se realizó;
* fue cancelada;
* fue sustituida;
* o siguió otro tratamiento funcional.

Cuando resulte relevante deberá conservarse esta diferencia para interpretar el recorrido.

Actividad no desarrollada deberá mantenerse diferenciada de una actividad que no resultaba exigible por no ser aplicable la funcionalidad correspondiente.

---

### 7.8. AlumnoActa

`AlumnoActa` representa la participación individual de un Alumno dentro del Acta.

Su situación académica deberá mantenerse independiente del cierre general.

Conceptualmente deberá interpretarse:

**Acta cerrada**

sin implicar necesariamente:

**AlumnoActa con Titulo obtenido**.

---

### 7.9. Situación académica individual

La situación académica representa la interpretación conjunta de las condiciones aplicables a un `AlumnoActa` y los hechos que permiten determinar su cumplimiento.

Podrá contener:

* condiciones satisfechas;
* pendientes;
* no satisfechas;
* no aplicables;
* información insuficiente;
* incoherencias;
* y situación resultante.

`PRC-017` deberá utilizar esta información cuando corresponda sin modificarla automáticamente.

---

### 7.10. Situación académica final

La situación académica final deberá corresponder a cada `AlumnoActa`.

No deberá derivarse del cierre general del Acta.

Un Acta cerrada podrá conservar distintos `AlumnoActa` con situaciones finales diferentes.

---

### 7.11. Estado del Acta

Estado podrá representar una síntesis de la situación operativa del Acta.

Podrá reflejar que el Acta se encuentra cerrada cuando corresponda.

Sin embargo, Estado no deberá sustituir:

* Fecha de cierre;
* recorrido;
* condiciones;
* actividades;
* Resultado;
* ni histórico.

---

### 7.12. Fecha de cierre

Fecha de cierre representa el hecho temporal funcional mediante el que se determina cuándo se considera finalizado el recorrido general del Acta.

Deberá representarse mediante `Fecha`.

Su significado deberá clasificarse mediante `Tipo`.

No deberá confundirse con la marca técnica de actualización.

---

### 7.13. Fecha

`Fecha` deberá utilizarse para representar los hechos temporales funcionales necesarios durante el cierre.

Podrán resultar relevantes:

* Fechas de actividades;
* modificaciones;
* Resultados;
* finalización;
* cierre;
* u otros hechos.

Cada Fecha deberá conservar su significado funcional.

---

### 7.14. Tipo

`Tipo` deberá permitir clasificar Fechas y demás conceptos extensibles cuando resulte adecuado.

No deberá sustituir conceptos con identidad o relaciones propias.

En particular, no deberá sustituir:

* Acta;
* AlumnoActa;
* Resultado;
* Estado;
* ni cierre funcional.

---

### 7.15. Resultado de cierre

Resultado de cierre representa el desenlace de la comprobación realizada por `PRC-017`.

Podrá expresar, cuando el modelo lo permita:

* cierre realizado;
* cierre no realizado;
* información insuficiente;
* incoherencia;
* u otra situación funcional válida.

No deberá confundirse con Resultado académico de una actividad.

---

### 7.16. Resultado académico

Los Resultados académicos deberán conservar su significado dentro de las actividades o procesos que los generan.

`PRC-017` podrá utilizarlos como parte del contexto.

No deberá convertirlos en Resultado de cierre.

---

### 7.17. Información insuficiente

Información insuficiente representa una situación en la que faltan hechos necesarios para determinar válidamente el cierre.

No deberá interpretarse automáticamente como:

* Acta no cerrable definitivamente;
* condición incumplida;
* ni error del dominio.

Deberá indicar que la decisión no puede consolidarse todavía con la información disponible.

Tampoco deberá utilizarse esta situación para representar la ausencia de información que no resultaba exigible por corresponder a una funcionalidad no aplicable.

---

### 7.18. Incoherencia

Incoherencia representa la existencia de información contradictoria que impide interpretar de forma fiable el recorrido o el cierre.

Deberá resolverse en el ámbito funcional correspondiente.

No deberá corregirse alterando arbitrariamente los hechos históricos.

La ausencia de un hecho no exigible por no aplicabilidad no constituye por sí sola una incoherencia.

---

### 7.19. Autorización efectiva

Autorización efectiva representa la capacidad de un Usuario para intentar realizar la operación protegida.

Deberá derivarse mediante `PRC-016`.

No deberá confundirse con la condición funcional de que el Acta pueda cerrarse.

---

### 7.20. Usuario actor

Usuario actor representa el Usuario identificable que realiza una actuación de cierre cuando corresponda.

Podrá conservarse mediante los mecanismos de trazabilidad y Auditoria aplicables.

Usuario actor no deberá sustituir el contexto funcional del cierre.

---

### 7.21. Normativa

Normativa podrá formar parte del contexto que determina las condiciones del Acta.

Cuando resulte relevante históricamente deberá poder interpretarse qué Normativa era aplicable.

Una modificación posterior no deberá reinterpretar automáticamente el cierre.

---

### 7.22. Configuracion

Configuracion podrá haber influido en determinados aspectos permitidos del Acta y en la aplicabilidad de funcionalidades configurables para la Empresa.

Cuando resulte necesaria para interpretar históricamente el cierre deberá conservarse suficiente contexto para determinar qué Configuracion resultaba aplicable durante el recorrido del Acta.

Deberán mantenerse diferenciadas:

**funcionalidad no aplicable**

y

**condición aplicable incumplida**.

La inexistencia de hechos pertenecientes exclusivamente a una funcionalidad no aplicable no deberá interpretarse automáticamente como:

* información insuficiente;
* incoherencia;
* actividad pendiente;
* condición incumplida;
* ni causa que impida el cierre.

Los valores actuales de Configuracion no deberán modificar automáticamente las condiciones históricas aplicadas.

Una modificación posterior tampoco deberá:

* crear retrospectivamente obligaciones o actividades;
* eliminar hechos históricos existentes;
* convertir una condición anteriormente aplicable en no aplicable;
* ni convertir una condición anteriormente no aplicable en incumplida.

Configuracion no deberá permitir ignorar una condición obligatoria cuando las reglas correspondientes no admitan dicha posibilidad.

---

### 7.23. Plantilla de Acta

Plantilla de Acta podrá haber servido como base para la preparación inicial.

No deberá considerarse la fuente definitiva de las condiciones históricas del Acta.

La modificación posterior de la Plantilla no deberá modificar la interpretación del Acta cerrada.

---

### 7.24. Histórico funcional

El histórico funcional deberá permitir reconstruir:

* cómo se preparó el Acta;
* qué condiciones se aplicaron;
* qué actividades se desarrollaron;
* qué modificaciones existieron;
* qué `AlumnoActa` participaron;
* qué situaciones académicas resultaron relevantes;
* qué Fecha de cierre se produjo;
* y cuál fue el Resultado.

El cierre no deberá eliminar los hechos anteriores.

---

### 7.25. Auditoria

Auditoria podrá conservar las acciones realizadas durante el cierre.

Podrá registrar, cuando corresponda:

* Usuario actor;
* actuación;
* elemento afectado;
* momento técnico;
* y demás información auditable.

Sin embargo:

**Auditoria no deberá sustituir el histórico funcional del cierre**.

---

### 7.26. Cierre funcional

Cierre funcional representa la formalización de la finalización del recorrido general del Acta.

Deberá poder interpretarse mediante:

* Acta;
* actividades desarrolladas;
* condiciones aplicadas;
* Fecha;
* Resultado;
* Estado cuando corresponda;
* y contexto histórico.

No deberá reducirse a un valor booleano aislado.

---

### 7.27. Reapertura

La reapertura no constituye actualmente un concepto funcional definido dentro de `PRC-017`.

El documento no deberá establecer:

* condiciones;
* Fechas específicas;
* Estado;
* Resultado;
* ni efectos de reapertura

mientras el dominio no defina expresamente dicha capacidad.

---

### 7.28. Principio conceptual

Los conceptos implicados en `PRC-017` deberán interpretarse conforme al siguiente principio:

**el cierre pertenece al recorrido general del Acta, mientras que las actividades, condiciones y situaciones académicas individuales conservan su identidad propia y actúan como contexto para determinar y explicar dicha finalización.**

Por tanto:

* Acta no equivale a AlumnoActa;
* cierre general no equivale a situación académica individual;
* actividad prevista no equivale a desarrollada;
* Resultado académico no equivale a Resultado de cierre;
* Estado no equivale al cierre funcional;
* Fecha técnica no equivale a Fecha de cierre;
* autorización efectiva no equivale a posibilidad funcional de cierre;
* Plantilla actual no sustituye condiciones históricas;
* Configuracion actual no sustituye contexto histórico;
* condición no aplicable no equivale a condición incumplida;
* actividad no exigible no equivale a actividad no desarrollada;
* ausencia de información no exigible no equivale a información insuficiente;
* Configuracion posterior no reinterpreta la aplicabilidad histórica;
* y Auditoria no sustituye el histórico funcional.

---

## 8. Actividades principales

### 8.1. Identificar el Acta objeto de cierre

Deberá identificarse de forma inequívoca el Acta que se pretende cerrar.

La identificación deberá permitir recuperar el contexto necesario para interpretar su recorrido funcional.

Deberán poder conocerse, cuando corresponda:

* Titulo;
* Empresa;
* condiciones concretas;
* actividades;
* `AlumnoActa`;
* Fechas;
* Estado;
* Resultados;
* incidencias;
* y demás información relevante.

No deberá iniciarse la comprobación de cierre sobre un Acta indeterminada o ambigua.

---

### 8.2. Comprobar la autorización cuando corresponda

Cuando el cierre constituya una operación protegida deberá comprobarse la autorización efectiva del Usuario mediante `PRC-016`.

La autorización deberá determinar únicamente si el Usuario puede intentar realizar la operación.

No deberá sustituir la comprobación funcional del cierre.

Por tanto:

**Usuario autorizado**

no equivale a

**Acta cerrable**.

---

### 8.3. Identificar el contexto histórico del Acta

Deberá determinarse el contexto que realmente resultó aplicable durante el recorrido del Acta.

Podrán resultar relevantes:

* condiciones del Titulo;
* condiciones concretas del Acta;
* adaptaciones permitidas;
* Normativa;
* Configuracion;
* Plantilla de Acta;
* Fechas;
* modificaciones;
* y demás elementos.

El cierre no deberá reconstruirse exclusivamente a partir de valores actuales que puedan haber cambiado posteriormente.

---

### 8.4. Identificar las condiciones concretas aplicadas

Deberá determinarse qué condiciones resultaron realmente aplicables durante el recorrido del Acta.

Podrán proceder de:

* Titulo;
* Normativa;
* Configuracion;
* adaptación válida;
* u otros mecanismos admitidos.

`PRC-017` no deberá modificar estas condiciones.

Deberá utilizarlas como contexto para interpretar la finalización del Acta.

Cuando la aplicabilidad de una condición dependa de una funcionalidad configurable deberá determinarse conforme al contexto que resultaba aplicable al Acta.

Una condición válidamente no aplicable no deberá reinterpretarse como condición incumplida.

---

### 8.5. Identificar las actividades previstas

Deberán identificarse las actividades que formaban parte de la preparación o planificación del Acta cuando resulten necesarias para interpretar su recorrido.

Las actividades previstas deberán mantenerse diferenciadas de las desarrolladas.

No deberá suponerse que toda actividad prevista se realizó finalmente.

---

### 8.6. Identificar las actividades desarrolladas

Deberá determinarse qué actividades fueron efectivamente desarrolladas.

Esta comprobación constituye una actividad nuclear de `PRC-017`.

`RF-ACT-006` establece expresamente que el cierre deberá conservar información suficiente para determinar qué actividades fueron desarrolladas.

La determinación deberá basarse en los hechos conservados por los procesos responsables.

---

### 8.7. Identificar las actividades no desarrolladas

Cuando resulte necesario deberá determinarse qué actividades previstas:

* no se realizaron;
* fueron canceladas;
* fueron sustituidas;
* fueron modificadas;
* o siguieron otro recorrido admitido.

La falta de realización no deberá ocultarse ni reinterpretarse retrospectivamente como ejecución.

Deberá mantenerse diferenciada una actividad prevista que no llegó a desarrollarse de una actividad que dejó de resultar aplicable o que no era exigible conforme al contexto funcional correspondiente.

---

### 8.8. Identificar sustituciones o modificaciones de actividades

Cuando una actividad prevista haya sido sustituida o modificada deberá conservarse suficiente contexto para interpretar:

* qué se había previsto;
* qué cambió;
* por qué contexto funcional;
* y qué actividad terminó desarrollándose cuando corresponda.

El cierre deberá reflejar el recorrido real sin borrar la planificación histórica.

---

### 8.9. Comprobar la coherencia entre planificación y ejecución

Deberá comprobarse que la diferencia entre:

* actividades previstas;
* actividades desarrolladas;
* actividades canceladas;
* actividades sustituidas;
* y actividades modificadas

puede interpretarse de forma coherente.

Una discrepancia no deberá considerarse automáticamente error si existe contexto funcional suficiente que la explique.

---

### 8.10. Identificar los AlumnoActa relacionados

Deberán identificarse los `AlumnoActa` pertenecientes al Acta cuando su información resulte necesaria para interpretar el cierre.

Cada `AlumnoActa` deberá mantenerse como participación independiente.

No deberá suponerse que todos comparten:

* la misma situación;
* los mismos Resultados;
* las mismas condiciones satisfechas;
* ni el mismo recorrido.

---

### 8.11. Obtener la situación académica individual cuando corresponda

Cuando resulte necesario deberá obtenerse la situación académica individual de cada `AlumnoActa` mediante `PRC-007`.

`PRC-017` no deberá reconstruir una situación académica paralela.

Deberá utilizar el Resultado académico existente conforme a su contexto.

---

### 8.12. Comprobar que la situación académica individual se mantiene independiente

El proceso deberá comprobar que el cierre general no se interpreta como una modificación automática de la situación académica individual.

Cada `AlumnoActa` deberá mantener su propia situación final con independencia del cierre del Acta.

Esta separación está exigida expresamente por `RF-ACT-006` y `RN-ACT-008`.

---

### 8.13. Identificar AlumnoActa con recorridos especiales

Cuando existan `AlumnoActa` afectados por:

* traslado;
* cambio de titulación;
* reconocimiento;
* acreditación;
* participación en convocatorias diferentes;
* u otro recorrido especial,

deberá conservarse el contexto necesario para interpretar su relación con el Acta.

El cierre no deberá uniformar artificialmente estos recorridos.

---

### 8.14. Mantener el contexto de AlumnoActa trasladado

Cuando exista `AlumnoActaTraslado` deberá conservarse la independencia entre:

* participación de origen;
* participación de destino;
* y relación histórica de traslado.

El cierre del Acta de origen no deberá:

* eliminar el `AlumnoActa` de origen;
* borrar el traslado;
* ni trasladar automáticamente la situación académica del destino.

---

### 8.15. Mantener el contexto de cambio de titulación

Cuando exista un cambio de titulación deberán mantenerse diferenciados:

* contexto anterior;
* nueva titulación;
* participaciones correspondientes;
* y hechos históricos.

El cierre no deberá reinterpretar retrospectivamente el Acta mediante la nueva titulación.

---

### 8.16. Identificar los Resultados relevantes

Deberán identificarse los Resultados funcionales relevantes producidos durante el recorrido del Acta.

Podrán proceder de:

* Practicas;
* evaluaciones;
* convocatorias;
* Examen;
* u otras actividades.

`PRC-017` deberá consumir dichos Resultados.

No deberá generarlos ni alterar su significado.

---

### 8.17. Mantener diferenciados Resultado académico y Resultado de cierre

Los Resultados académicos utilizados como contexto deberán mantenerse diferenciados del Resultado producido por `PRC-017`.

Por tanto:

**Resultado académico**

no equivale a

**Resultado de cierre**.

El primero pertenece a la actividad académica correspondiente.

El segundo representa el desenlace de la comprobación de cierre.

---

### 8.18. Identificar las Fechas funcionales relevantes

Deberán identificarse las Fechas necesarias para interpretar:

* preparación;
* actividades;
* modificaciones;
* Resultados;
* finalización;
* y cierre.

Cada Fecha deberá conservar su significado mediante `Tipo`.

No deberá utilizarse automáticamente una marca temporal técnica como Fecha funcional.

---

### 8.19. Determinar si el recorrido general ha finalizado

Deberá determinarse si el Acta ha alcanzado la finalización de su recorrido general.

La decisión deberá basarse en los hechos realmente producidos.

No deberá inferirse únicamente de:

* Fecha prevista;
* última actividad registrada;
* Estado;
* ausencia de planificación futura;
* ni situación de un `AlumnoActa`.

---

### 8.20. Comprobar que pueden identificarse las actividades desarrolladas

Antes de formalizar el cierre deberá poder determinarse qué actividades fueron desarrolladas.

Cuando esta información no pueda reconstruirse de manera suficiente no deberá consolidarse un cierre que impida interpretar posteriormente el recorrido del Acta.

---

### 8.21. Comprobar que pueden identificarse las condiciones aplicadas

Antes de formalizar el cierre deberá poder determinarse qué condiciones resultaron aplicadas durante el recorrido.

Cuando esta información resulte necesaria y no pueda conocerse de forma fiable, la situación deberá resolverse antes de consolidar el cierre.

---

### 8.22. Detectar información insuficiente

Deberá comprobarse si falta información necesaria para adoptar una decisión válida.

Podrá afectar, entre otros elementos, a:

* actividades;
* condiciones;
* Fechas;
* Resultados;
* `AlumnoActa`;
* Estado;
* o contexto histórico.

La falta de información no deberá resolverse mediante inferencias arbitrarias.

La ausencia de información perteneciente exclusivamente a una funcionalidad no aplicable no deberá considerarse información insuficiente.

---

### 8.23. Determinar el efecto de la información insuficiente

Cuando exista información insuficiente deberá determinarse si:

* impide el cierre;
* permite una interpretación válida pese a no ser necesaria para el cierre;
* o debe ser resuelta por otro proceso.

`PRC-017` no deberá establecer como obligatoria información que las reglas del dominio no exijan para el cierre.

---

### 8.24. Detectar incoherencias

Deberán identificarse contradicciones entre los hechos relevantes.

Podrán existir incoherencias entre:

* actividades previstas y realizadas;
* Fechas;
* Estado;
* Resultados;
* condiciones;
* `AlumnoActa`;
* u otros elementos.

Una incoherencia no deberá ocultarse mediante un cambio automático de Estado.

---

### 8.25. Determinar si una incoherencia impide el cierre

No toda diferencia deberá impedir necesariamente el cierre.

Deberá determinarse si la contradicción:

* impide interpretar el recorrido;
* afecta a una condición necesaria;
* o puede mantenerse como incidencia histórica sin invalidar la finalización general.

`PRC-017` no deberá inventar una política universal distinta de las reglas aplicables.

---

### 8.26. Comprobar la situación económica únicamente cuando una regla lo exija

Cuando exista una regla específica que haga relevante una condición económica para el cierre deberá solicitarse la información correspondiente a `PRC-015`.

No deberá suponerse de forma general que:

* todas las obligaciones deben estar satisfechas;
* todos los Pagos deben existir;
* o toda situación económica debe encontrarse cerrada

para poder cerrar el Acta.

La documentación actual no establece esa condición universal.

Cuando la gestión económica interna no resulte aplicable a la Empresa, su mera inexistencia no deberá interpretarse como una condición económica pendiente.

---

### 8.27. Mantener economía y cierre diferenciados

Cuando se consulte información económica, `PRC-017` deberá utilizar únicamente el Resultado necesario.

No deberá:

* crear obligaciones;
* registrar Pagos;
* modificar PagoObligacion;
* ni generar ApuntesContables.

La gestión económica deberá permanecer en `PRC-015`.

---

### 8.28. Comprobar el Estado actual del Acta

Cuando Estado forme parte del modelo deberá comprobarse su situación actual.

Estado podrá utilizarse para detectar, por ejemplo, una situación incompatible con el cierre.

Sin embargo, no deberá constituir la única condición funcional.

---

### 8.29. Evitar cerrar nuevamente un Acta ya cerrada

Cuando el Acta ya se encuentre funcionalmente cerrada no deberá generarse un segundo cierre ordinario como si el primero no existiera.

Deberá conservarse el cierre histórico existente.

Cuando posteriormente resulte necesaria una corrección o actuación especial deberá utilizarse el mecanismo funcional que corresponda.

No deberá inventarse automáticamente una reapertura.

---

### 8.30. Determinar si existe contexto suficiente para el cierre

Una vez evaluados:

* recorrido;
* condiciones;
* aplicabilidad de las condiciones cuando resulte necesario;
* actividades;
* `AlumnoActa`;
* Fechas;
* Estado;
* Resultados;
* incidencias;
* e información complementaria,

deberá determinarse si existe contexto funcional suficiente para adoptar una decisión.

---

### 8.31. Determinar si el Acta resulta cerrable

Cuando el recorrido general haya finalizado y pueda interpretarse de forma suficientemente coherente deberá determinarse si el Acta resulta cerrable.

La decisión no deberá depender de que todos los `AlumnoActa` hayan obtenido el Titulo.

`RN-ACT-008` establece expresamente esta independencia.

---

### 8.32. Determinar cierre no realizado

Cuando el Acta no resulte cerrable deberá conservarse el Resultado correspondiente.

Podrá deberse, cuando las reglas lo permitan, a:

* recorrido no finalizado;
* información insuficiente;
* incoherencia relevante;
* falta de autorización;
* o cualquier otra condición aplicable.

No deberá modificarse el Acta artificialmente para conseguir un Resultado positivo.

---

### 8.33. Formalizar el cierre

Cuando el Acta resulte cerrable deberá formalizarse su cierre.

La formalización deberá conservar:

* Acta;
* Fecha funcional;
* Estado cuando corresponda;
* Resultado;
* condiciones aplicadas;
* actividades desarrolladas;
* y demás contexto necesario.

---

### 8.34. Registrar la Fecha funcional de cierre

Cuando se formalice el cierre deberá conservarse la Fecha funcional correspondiente.

Dicha Fecha deberá expresar:

**cuándo se considera funcionalmente cerrado el Acta**.

No deberá limitarse al instante técnico en que se persiste una modificación.

---

### 8.35. Actualizar el Estado cuando corresponda

Cuando Estado forme parte de la representación del Acta deberá actualizarse conforme al cierre válido.

La modificación de Estado deberá ser consecuencia del cierre.

No deberá utilizarse como sustituto del proceso de cierre.

---

### 8.36. Determinar el Resultado de cierre

Deberá conservarse el Resultado correspondiente a la comprobación.

Podrá permitir interpretar, conforme al modelo que corresponda:

* cierre realizado;
* cierre no realizado;
* información insuficiente;
* incoherencia;
* u otro desenlace válido.

Resultado deberá mantenerse diferenciado de Estado.

---

### 8.37. Conservar las actividades desarrolladas como contexto de cierre

El cierre deberá permitir reconstruir qué actividades formaron parte del recorrido realmente desarrollado.

No será necesario duplicar dichas actividades dentro de `PRC-017`.

Deberá mantenerse la relación o contexto suficiente con los hechos existentes.

---

### 8.38. Conservar las condiciones aplicadas como contexto de cierre

El cierre deberá permitir reconstruir qué condiciones resultaban aplicables.

Los cambios posteriores en:

* Titulo;
* Normativa;
* Configuracion;
* Plantilla de Acta;
* u otros elementos

no deberán alterar automáticamente la interpretación histórica.

---

### 8.39. Conservar la situación individual de los AlumnoActa

El cierre no deberá:

* fusionar;
* modificar;
* sustituir;
* ni recalcular automáticamente

las situaciones académicas individuales.

Cada `AlumnoActa` deberá mantener su propio contexto.

---

### 8.40. Conservar el Usuario actor cuando corresponda

Cuando el cierre sea realizado mediante una cuenta identificable deberá poder conservarse el Usuario actor conforme al mecanismo de trazabilidad aplicable.

Usuario actor deberá mantenerse diferenciado de:

* responsable académico;
* Usuario autorizado;
* y demás participantes

cuando representen papeles distintos.

---

### 8.41. Registrar Auditoria cuando corresponda

La actuación de cierre podrá registrarse mediante Auditoria cuando resulte relevante.

Auditoria podrá conservar:

* acción;
* Usuario actor;
* elemento afectado;
* instante técnico;
* y demás información auditable.

No deberá sustituir:

* Fecha funcional de cierre;
* actividades;
* condiciones;
* Resultado;
* ni histórico funcional.

---

### 8.42. Conservar el histórico del recorrido

Después del cierre deberá poder reconstruirse el recorrido relevante del Acta.

Deberá conservarse suficiente información sobre:

* preparación;
* condiciones;
* actividades;
* cambios;
* `AlumnoActa`;
* Resultados;
* Fechas;
* incidencias;
* y cierre.

---

### 8.43. Mantener el cierre como frontera histórica

El cierre deberá representar una frontera funcional en el recorrido general del Acta.

Los hechos anteriores deberán conservarse con su significado.

Una modificación posterior no deberá hacer aparecer retrospectivamente que el Acta siempre tuvo su nueva situación.

---

### 8.44. Gestionar correcciones posteriores sin reescribir el cierre

Cuando posteriormente se detecte una información incorrecta deberá aplicarse el mecanismo funcional que corresponda.

No deberá modificarse de forma silenciosa el histórico cuando dicha corrección afecte al significado del cierre ya producido.

La documentación actual no define un proceso específico de reapertura.

Por tanto, `PRC-017` no deberá inventarlo.

---

### 8.45. Proporcionar información de cierre a procesos asociados

Cuando otro proceso necesite conocer la situación del Acta, `PRC-017` deberá poder proporcionar:

* existencia de cierre;
* Fecha funcional;
* Estado;
* Resultado;
* actividades desarrolladas;
* condiciones aplicadas;
* u otra información relevante.

El proceso asociado deberá aplicar las consecuencias propias de su ámbito.

---

### 8.46. Evitar derivar consecuencias no definidas

El cierre no deberá producir automáticamente:

* emisión de Titulo;
* modificación de situación académica;
* cancelación de obligaciones económicas;
* modificación de Pagos;
* eliminación de planificación;
* eliminación de recursos;
* baja de Usuarios;
* ni otras consecuencias

si no existe una regla específica que las establezca.

---

### 8.47. Conservar la independencia de los procesos relacionados

Los hechos utilizados durante el cierre deberán conservar la responsabilidad de su proceso originador.

`PRC-017` deberá consumir información sin absorber:

* `PRC-007`;
* `PRC-015`;
* `PRC-016`;
* ni los procesos responsables de actividades académicas u organizativas.

---

### 8.48. Comprobar la coherencia final del cierre

Antes de considerar el proceso finalizado deberá comprobarse que:

* el Acta está identificada;
* el Resultado puede interpretarse;
* las actividades desarrolladas pueden determinarse;
* las condiciones aplicadas pueden determinarse;
* la Fecha de cierre existe cuando el cierre se formaliza;
* la situación individual de los `AlumnoActa` permanece independiente;
* las condiciones no aplicables no se han interpretado como incumplidas;
* la ausencia de hechos no exigibles no se ha interpretado como información insuficiente;
* y el histórico necesario se conserva.

---

### 8.49. Conservar la trazabilidad

El proceso deberá permitir reconstruir:

* qué Acta se sometió a cierre;
* qué comprobaciones resultaron relevantes;
* qué hechos se utilizaron;
* qué información faltaba cuando correspondía;
* qué incoherencias existieron;
* qué Resultado se obtuvo;
* cuándo se produjo el cierre;
* y quién realizó la actuación cuando exista Usuario actor.

---

### 8.50. Principio de ejecución

Las actividades de `PRC-017` deberán interpretarse conforme al siguiente principio:

**cerrar un Acta significa comprobar su recorrido real, determinar las actividades desarrolladas y las condiciones aplicadas, verificar que existe contexto suficiente para considerar finalizado su recorrido general y formalizar dicho cierre sin modificar los recorridos académicos individuales ni los hechos históricos que lo justifican.**

Por tanto:

* solicitud de cierre no equivale a cierre;
* autorización no equivale a Acta cerrable;
* Fecha prevista no equivale a Fecha de cierre;
* Estado no equivale al proceso de cierre;
* actividad prevista no equivale a desarrollada;
* AlumnoActa con Titulo no equivale a Acta cerrada;
* Acta cerrada no implica que todos los AlumnoActa hayan obtenido el Titulo;
* situación económica no deberá convertirse en condición universal de cierre sin una regla específica;
* Resultado de cierre no sustituye los hechos;
* cierre no equivale a reapertura futura;
* condición no aplicable no equivale a condición incumplida;
* actividad no exigible no equivale a actividad pendiente;
* ausencia de información no exigible no equivale a información insuficiente;
* y Auditoria no sustituye el histórico funcional.

---

## 9. Decisiones y condiciones

### 9.1. Determinar si el recorrido general del Acta ha finalizado

Antes de formalizar el cierre deberá determinarse si el Acta ha alcanzado realmente la finalización de su recorrido general.

La decisión deberá basarse en los hechos funcionales conservados.

No deberá derivarse únicamente de:

* Fecha prevista de finalización;
* ausencia de nuevas actividades;
* último Resultado registrado;
* Estado;
* situación de un único `AlumnoActa`;
* ni solicitud de cierre.

`RF-ACT-006` establece que el cierre corresponde a la finalización del recorrido funcional del Acta.

---

### 9.2. Determinar si pueden identificarse las actividades desarrolladas

Antes del cierre deberá poder determinarse qué actividades fueron efectivamente desarrolladas.

La comprobación deberá apoyarse en los hechos producidos por los procesos responsables.

No deberá inferirse realización únicamente porque:

* la actividad estuviera prevista;
* existiera planificación;
* hubiera una Fecha;
* o apareciera en una Plantilla.

---

### 9.3. Determinar si una actividad prevista llegó a desarrollarse

Cuando exista una actividad prevista deberá determinarse su recorrido real.

Podrá haber resultado:

* desarrollada;
* cancelada;
* sustituida;
* modificada;
* no realizada;
* o tratada de otra forma admitida.

No deberá transformarse automáticamente planificación en ejecución.

---

### 9.4. Determinar si una actividad no desarrollada impide el cierre

La existencia de una actividad prevista no desarrollada no deberá impedir automáticamente el cierre.

Deberá determinarse si:

* era obligatoria dentro del contexto aplicable;
* fue válidamente sustituida;
* dejó de resultar aplicable;
* existe otro hecho que permita interpretar su ausencia;
* o representa realmente una condición pendiente que impide finalizar el recorrido.

`PRC-017` no deberá introducir una regla universal distinta de las condiciones aplicables al Acta.

---

### 9.5. Determinar si pueden identificarse las condiciones aplicadas

Antes de cerrar deberá poder determinarse qué condiciones resultaron realmente aplicadas durante el recorrido del Acta.

Estas condiciones deberán interpretarse conforme al contexto histórico correspondiente.

No deberá utilizarse únicamente la definición actual del Titulo cuando pueda haber cambiado posteriormente.

---

### 9.6. Determinar qué condiciones eran realmente aplicables

Deberá distinguirse entre:

* condiciones generales posibles;
* condiciones concretas del Acta;
* condiciones adaptadas válidamente;
* condiciones no aplicables;
* y condiciones efectivamente utilizadas durante el recorrido.

El cierre deberá apoyarse en las condiciones reales del Acta.

---

### 9.7. Determinar si un cambio posterior de Titulo afecta al cierre

Cuando las condiciones actuales del Titulo hayan cambiado respecto de las aplicables al Acta no deberán reinterpretarse retrospectivamente los hechos históricos.

El cierre deberá utilizar el contexto que resultaba válido durante el recorrido correspondiente.

---

### 9.8. Determinar si un cambio de Normativa afecta al cierre histórico

Cuando Normativa haya cambiado posteriormente deberá utilizarse la disposición temporalmente aplicable al recorrido del Acta.

No deberá aplicarse automáticamente una disposición posterior para reinterpretar hechos ya producidos.

---

### 9.9. Determinar si Configuracion histórica resulta necesaria

Cuando Configuracion haya influido materialmente en las condiciones del Acta deberá determinarse si es necesario conocer qué valor resultaba efectivo.

Cuando una funcionalidad configurable determine la aplicabilidad de una condición deberá utilizarse la Configuracion que correspondía al contexto histórico del Acta.

Deberán mantenerse diferenciadas:

**funcionalidad no aplicable**

y

**condición aplicable incumplida**.

La Configuracion actual no deberá sustituir automáticamente el contexto histórico.

Su modificación posterior no deberá:

* crear retrospectivamente una condición pendiente;
* convertir una condición no aplicable en incumplida;
* eliminar hechos producidos cuando la funcionalidad resultaba aplicable;
* ni modificar el significado del cierre ya producido.

---

### 9.10. Determinar si la Plantilla de Acta sigue siendo representativa

Cuando una Plantilla haya servido como base para preparar el Acta deberá determinarse si sus valores actuales siguen representando el contexto histórico.

Una modificación posterior de la Plantilla no deberá modificar las condiciones aplicadas al Acta.

---

### 9.11. Determinar si deben considerarse los AlumnoActa

Deberá determinarse qué información de los `AlumnoActa` resulta necesaria para interpretar el cierre general.

La existencia de `AlumnoActa` deberá considerarse sin convertir el cierre en una determinación conjunta de sus situaciones académicas.

---

### 9.12. Determinar si todos los AlumnoActa deben haber obtenido el Titulo

No.

El cierre general del Acta no deberá exigir automáticamente que todos sus `AlumnoActa` hayan obtenido el Titulo.

Cada participación deberá conservar su propia situación académica final.

Esta independencia constituye una condición expresa de `RF-ACT-006`.

---

### 9.13. Determinar si un AlumnoActa incompleto impide el cierre

La existencia de un `AlumnoActa` con condiciones:

* pendientes;
* no satisfechas;
* no aplicables;
* o con otra situación académica

no deberá impedir automáticamente el cierre del Acta.

Deberá mantenerse la situación individual correspondiente.

`PRC-007` establece expresamente que la situación académica individual no implica por sí misma cierre del Acta.

---

### 9.14. Determinar si la situación académica individual está suficientemente determinada

Cuando la situación académica de un `AlumnoActa` resulte necesaria para interpretar el cierre deberá comprobarse que exista una determinación suficiente mediante `PRC-007`.

Cuando todavía exista información insuficiente o incoherente deberá determinarse si dicha situación impide realmente el cierre general o únicamente afecta al recorrido individual.

---

### 9.15. Determinar si un traslado afecta al cierre

Cuando exista `AlumnoActaTraslado` deberá determinarse qué hechos pertenecen al Acta de origen y cuáles al destino.

El cierre del Acta de origen no deberá:

* eliminar el `AlumnoActa` de origen;
* borrar la relación de traslado;
* ni utilizar automáticamente la situación académica del destino.

Esta frontera ya se encuentra establecida en `PRC-008`.

---

### 9.16. Determinar si un cambio de titulación afecta al cierre

Cuando exista un cambio de titulación deberá conservarse el contexto histórico correspondiente al Acta objeto de cierre.

No deberá utilizarse la titulación posterior para reinterpretar automáticamente:

* condiciones;
* actividades;
* Resultados;
* ni situación del contexto anterior.

---

### 9.17. Determinar si existe información insuficiente

Deberá comprobarse si falta información necesaria para determinar:

* actividades desarrolladas;
* condiciones aplicadas;
* recorrido general;
* Fecha;
* Resultado;
* u otro elemento esencial.

Cuando la información sea necesaria y no esté disponible no deberá formalizarse una conclusión artificial.

---

### 9.18. Determinar si la información ausente es realmente necesaria

No toda información faltante deberá impedir el cierre.

Deberá distinguirse entre:

* información imprescindible para interpretar el cierre;
* información complementaria;
* e información perteneciente a otros procesos que no condiciona la finalización general;
* información no exigible por corresponder a una condición o funcionalidad no aplicable.

La información no exigible no deberá convertirse en información insuficiente.

`PRC-017` no deberá elevar información secundaria a requisito universal de cierre.

---

### 9.19. Determinar si existe una incoherencia relevante

Cuando existan datos contradictorios deberá determinarse si impiden interpretar válidamente el recorrido.

Podrán afectar, entre otros, a:

* actividades;
* condiciones;
* Fechas;
* Resultados;
* Estado;
* `AlumnoActa`;
* o contexto histórico.

---

### 9.20. Determinar si una incoherencia impide el cierre

Una incoherencia deberá impedir el cierre cuando haga imposible adoptar una decisión funcionalmente fiable sobre la finalización del recorrido.

No toda diferencia deberá considerarse necesariamente impeditiva.

Cuando la diferencia pueda explicarse mediante hechos históricos válidos deberá conservarse dicha explicación.

---

### 9.21. Determinar si el Acta ya está cerrada

Antes de formalizar un cierre deberá comprobarse si ya existe un cierre funcional previo.

Cuando el Acta ya esté cerrada no deberá generarse un segundo cierre ordinario.

Deberá conservarse el cierre existente.

---

### 9.22. Determinar si procede una corrección posterior

Cuando se detecte un error después del cierre deberá determinarse qué mecanismo funcional corresponde.

No deberá modificarse silenciosamente el cierre histórico cuando dicha modificación altere su significado.

La documentación actual no define un procedimiento formal de reapertura.

Por tanto, `PRC-017` no deberá inventarlo.

---

### 9.23. Determinar si la Fecha prevista equivale a cierre

No.

La Fecha prevista podrá servir como contexto temporal.

No deberá considerarse Fecha funcional de cierre mientras no se haya formalizado la finalización del recorrido general.

---

### 9.24. Determinar la Fecha funcional de cierre

Cuando el cierre sea válido deberá determinarse la Fecha funcional correspondiente.

La Fecha deberá representar:

**el momento funcional en el que se considera cerrado el Acta**.

No deberá derivarse automáticamente de:

* `updated_at`;
* Fecha de solicitud;
* última actividad;
* ni Fecha prevista.

---

### 9.25. Determinar si el Estado permite el cierre

Cuando Estado forme parte del modelo deberá comprobarse si resulta compatible con la actuación.

Sin embargo, Estado no deberá constituir la única condición de cierre.

La posibilidad funcional deberá derivarse del recorrido real.

---

### 9.26. Determinar el Estado resultante

Cuando el cierre se formalice deberá determinarse el Estado correspondiente cuando el modelo lo utilice.

El cambio de Estado deberá ser consecuencia del cierre válido.

No deberá utilizarse un cambio manual de Estado como sustituto del proceso.

---

### 9.27. Determinar el Resultado de cierre

Deberá determinarse el Resultado correspondiente a la comprobación.

Podrá expresar, conforme al modelo aplicable:

* cierre realizado;
* cierre no realizado;
* información insuficiente;
* incoherencia;
* u otro desenlace válido.

Resultado y Estado deberán mantenerse diferenciados.

---

### 9.28. Determinar si la situación económica condiciona el cierre

La situación económica únicamente deberá condicionar el cierre cuando exista una regla específica que así lo determine.

No deberá suponerse universalmente que:

* todas las ObligacionEconomica estén satisfechas;
* todos los Pagos hayan sido realizados;
* no exista deuda;
* ni el circuito económico esté completamente resuelto.

La documentación vigente no establece dicha condición general.

---

### 9.29. Determinar si una obligación económica pendiente impide el cierre

No deberá considerarse automáticamente impeditiva.

Cuando exista una regla concreta que relacione economía y cierre deberá utilizarse el Resultado de `PRC-015`.

En ausencia de dicha regla, ambos ámbitos deberán mantenerse diferenciados.

---

### 9.30. Determinar si existe autorización efectiva

Cuando el cierre sea una operación protegida deberá comprobarse la autorización mediante `PRC-016`.

Sin autorización no deberá formalizarse la actuación.

La autorización deberá mantenerse diferenciada de la posibilidad funcional de cierre.

---

### 9.31. Determinar si una autorización positiva basta para cerrar

No.

La autorización únicamente establece que el Usuario puede intentar realizar la operación.

`PRC-017` deberá continuar comprobando el recorrido funcional y las demás condiciones aplicables.

---

### 9.32. Determinar si la falta de autorización modifica la situación del Acta

No.

La falta de autorización deberá impedir que dicho Usuario formalice el cierre.

No deberá modificar automáticamente:

* Estado;
* recorrido;
* condiciones;
* actividades;
* ni posibilidad funcional de cierre.

---

### 9.33. Determinar si debe conservarse Usuario actor

Cuando la actuación se realice mediante una cuenta identificable deberá conservarse el Usuario actor cuando corresponda.

La identidad del actor no deberá sustituir la información funcional que justifica el cierre.

---

### 9.34. Determinar si debe registrarse Auditoria

Cuando la actuación de cierre sea auditable deberá registrarse mediante el mecanismo correspondiente.

Auditoria deberá complementar:

* Fecha funcional;
* Resultado;
* Estado;
* actividades;
* condiciones;
* y contexto histórico.

No deberá sustituirlos.

---

### 9.35. Determinar si existe contexto suficiente para formalizar

La formalización únicamente deberá producirse cuando pueda interpretarse suficientemente:

* qué Acta se cierra;
* que su recorrido general ha finalizado;
* qué actividades se desarrollaron;
* qué condiciones se aplicaron;
* qué Fecha corresponde;
* y qué Resultado se produce.

---

### 9.36. Determinar la posibilidad funcional de cierre

Cuando las comprobaciones anteriores sean coherentes deberá determinarse si el Acta resulta funcionalmente cerrable.

Esta decisión deberá mantenerse diferenciada de:

* autorización;
* Estado;
* situación académica individual;
* situación económica;
* y resultado de cualquier actividad aislada.

La posibilidad funcional deberá interpretarse conforme a las condiciones históricamente aplicables y no conforme a una Configuracion posterior.

---

### 9.37. Determinar el cierre efectivo

Solo cuando:

* el Acta resulte funcionalmente cerrable;
* exista autorización cuando sea necesaria;
* y pueda conservarse el contexto requerido

deberá formalizarse el cierre efectivo.

---

### 9.38. Principio de decisión

Las decisiones de `PRC-017` deberán interpretarse conforme al siguiente principio:

**el cierre solo deberá producirse cuando pueda determinarse de manera suficiente y coherente que el recorrido general del Acta ha finalizado, pudiendo identificarse las actividades desarrolladas y las condiciones aplicadas, sin exigir como regla general que todos los AlumnoActa hayan completado su recorrido individual.**

Por tanto:

* Fecha prevista no implica cierre;
* actividad prevista no implica actividad desarrollada;
* actividad no desarrollada no implica automáticamente imposibilidad de cierre;
* AlumnoActa pendiente no implica automáticamente Acta no cerrable;
* cierre no implica obtención del Titulo por todos los AlumnoActa;
* información secundaria ausente no deberá convertirse en requisito universal;
* incoherencia relevante sí puede impedir una conclusión válida;
* Estado no sustituye la comprobación;
* deuda no implica automáticamente imposibilidad de cierre;
* autorización no implica cierre funcionalmente válido;
* condición no aplicable no implica condición incumplida;
* actividad no exigible no implica actividad pendiente;
* información no exigible no implica información insuficiente;
* Configuracion posterior no modifica la aplicabilidad histórica;
* y Auditoria no sustituye los hechos del recorrido.

---

## 10. Excepciones

### 10.1. Acta no identificable

Cuando no pueda determinarse inequívocamente qué Acta se pretende cerrar no deberá iniciarse o consolidarse la operación.

No deberá elegirse un Acta por aproximación.

---

### 10.2. Acta ya cerrada

Cuando exista un cierre funcional previo no deberá registrarse otro cierre ordinario como si el anterior no existiera.

Deberá conservarse el cierre histórico.

Una corrección posterior deberá seguir el mecanismo específico que corresponda.

---

### 10.3. Solicitud de cierre prematura

Cuando se solicite cerrar un Acta cuyo recorrido general todavía no ha finalizado no deberá formalizarse el cierre.

La solicitud deberá mantenerse diferenciada del hecho funcional de cierre.

---

### 10.4. Fecha prevista alcanzada sin recorrido finalizado

Alcanzar la Fecha prevista de finalización no deberá cerrar automáticamente el Acta.

Deberá evaluarse el recorrido real.

---

### 10.5. Fecha prevista superada

Cuando la Fecha prevista haya sido superada pero existan actividades o hechos válidos posteriores, el cierre deberá utilizar el recorrido real.

La Fecha prevista no deberá reinterpretar retrospectivamente dichos hechos como inválidos.

---

### 10.6. Actividad prevista no realizada

La existencia de una actividad prevista no realizada no deberá tratarse automáticamente como error.

Deberá determinarse su contexto.

Podrá haber sido:

* cancelada;
* sustituida;
* modificada;
* dejada sin efecto;
* no aplicable conforme al contexto funcional;
* o permanecer pendiente.

---

### 10.7. Actividad obligatoria no resuelta

Cuando una actividad realmente obligatoria dentro del contexto aplicable no haya sido satisfecha y dicha situación impida considerar finalizado el recorrido general, no deberá formalizarse el cierre.

La obligatoriedad deberá proceder de las condiciones aplicables.

No deberá inventarse por el mero hecho de existir en la planificación.

---

### 10.8. Actividad sustituida

Cuando una actividad haya sido válidamente sustituida no deberá exigirse también la realización de la actividad original únicamente por haber sido prevista inicialmente.

Deberá conservarse la trazabilidad de la sustitución.

---

### 10.9. Actividad cancelada

Cuando una actividad haya sido cancelada deberá conservarse dicha situación.

No deberá registrarse como desarrollada.

La cancelación deberá evaluarse conforme a su efecto real sobre el recorrido.

---

### 10.10. Actividad modificada

Cuando una actividad haya cambiado durante el recorrido deberá utilizarse el hecho realmente desarrollado.

La planificación original deberá conservarse cuando sea necesaria para interpretar el cambio.

---

### 10.11. Imposibilidad de determinar las actividades desarrolladas

Cuando no pueda determinarse qué actividades fueron realmente desarrolladas y esa información resulte necesaria para interpretar el cierre, no deberá consolidarse el cierre.

`RF-ACT-006` exige conservar esta información.

---

### 10.12. Imposibilidad de determinar las condiciones aplicadas

Cuando no pueda determinarse qué condiciones resultaron aplicadas durante el recorrido y esta información sea necesaria para interpretar el cierre, no deberá formalizarse una conclusión artificial.

También constituye información expresamente exigida por `RF-ACT-006`.

La inexistencia de una condición por resultar válidamente no aplicable no deberá confundirse con imposibilidad de determinar las condiciones aplicadas.

---

### 10.13. Condiciones actuales distintas de las históricas

Cuando el Titulo, Normativa, Configuracion o Plantilla hayan cambiado posteriormente, el cierre no deberá utilizar automáticamente los valores actuales para reinterpretar el Acta.

Deberá utilizarse el contexto histórico aplicable.

En particular, una modificación posterior de Configuracion no deberá convertir retrospectivamente:

* una condición no aplicable en incumplida;
* una condición aplicable en no aplicable;
* ni una actividad no exigible en pendiente.

---

### 10.14. AlumnoActa sin Titulo obtenido

La existencia de un `AlumnoActa` que no haya obtenido el Titulo no deberá impedir automáticamente el cierre general.

Cada `AlumnoActa` deberá conservar su propia situación académica final.

---

### 10.15. Varios AlumnoActa con situaciones diferentes

La existencia de situaciones académicas diferentes dentro del mismo Acta no constituye una incoherencia del cierre.

El cierre general y los recorridos individuales son dimensiones distintas.

---

### 10.16. AlumnoActa con condiciones pendientes

Cuando un `AlumnoActa` mantenga condiciones pendientes deberá conservarse dicha situación.

No deberá considerarse satisfecho artificialmente para poder cerrar el Acta.

Tampoco deberá suponerse que dicha situación impide siempre el cierre general.

---

### 10.17. AlumnoActa con información insuficiente

Cuando `PRC-007` determine información insuficiente para un Alumno deberá evaluarse si dicha insuficiencia afecta realmente al cierre general.

No deberá sustituirse la determinación individual por una conclusión inventada.

---

### 10.18. AlumnoActa con incoherencias académicas

Cuando existan incoherencias individuales deberán conservarse y resolverse mediante el proceso académico correspondiente.

`PRC-017` no deberá modificar los hechos académicos para obtener un cierre.

---

### 10.19. AlumnoActa trasladado

Cuando un Alumno haya sido trasladado deberá conservarse el `AlumnoActa` de origen.

El cierre del Acta de origen no deberá copiar la situación académica del destino.

---

### 10.20. Traslado pendiente de resolución

Cuando exista una situación de traslado cuya información necesaria sea incoherente o insuficiente deberá determinarse si dicha situación impide interpretar correctamente el Acta.

No deberá inventarse la situación del Alumno.

---

### 10.21. Cambio de titulación

Cuando exista un cambio de titulación no deberá reinterpretarse el Acta anterior mediante las condiciones de la nueva titulación.

Cada contexto deberá mantener su significado histórico.

---

### 10.22. Resultado académico ausente

La ausencia de un Resultado académico concreto no deberá considerarse automáticamente error de cierre.

Deberá determinarse si dicho Resultado era realmente necesario conforme al recorrido y condiciones aplicables.

---

### 10.23. Resultado académico existente pero incoherente

Cuando un Resultado resulte contradictorio con otros hechos no deberá modificarse desde `PRC-017`.

La incoherencia deberá resolverse en el proceso responsable.

---

### 10.24. Información insuficiente general

Cuando falte información esencial para interpretar la finalización del Acta, el cierre deberá permanecer pendiente.

No deberán utilizarse:

* valores por defecto;
* inferencias arbitrarias;
* ni supuestos no documentados.

---

### 10.25. Información complementaria ausente

Cuando falte información que no sea necesaria para determinar el cierre no deberá bloquearse automáticamente la operación.

Deberá distinguirse entre información esencial y complementaria.

La información perteneciente exclusivamente a una funcionalidad no aplicable deberá tratarse como no exigible y no como información insuficiente.

---

### 10.26. Incoherencia entre Estado y recorrido

Cuando Estado indique una situación incompatible con los hechos del recorrido no deberá prevalecer automáticamente el Estado.

Deberá resolverse la inconsistencia antes de reinterpretar el Acta.

---

### 10.27. Estado de cerrado sin cierre funcional trazable

Cuando un Acta aparezca en Estado cerrado pero no pueda reconstruirse un cierre funcional suficiente deberá considerarse una inconsistencia.

Estado no deberá utilizarse como único sustituto del cierre.

---

### 10.28. Cierre funcional con Estado no actualizado

Cuando exista evidencia funcional suficiente de un cierre pero el Estado no refleje correctamente la situación deberá tratarse como inconsistencia a resolver.

No deberá generarse automáticamente un segundo cierre.

---

### 10.29. Fecha técnica utilizada como cierre

Cuando únicamente exista `updated_at` u otra marca técnica no deberá considerarse automáticamente Fecha funcional de cierre.

La Fecha funcional deberá conservarse mediante el mecanismo temporal del dominio.

---

### 10.30. Fecha de cierre anterior a hechos necesarios del recorrido

Cuando la Fecha de cierre resulte incompatible con hechos que necesariamente pertenecen al recorrido anterior al cierre deberá detectarse la incoherencia.

No deberá alterarse automáticamente una Fecha histórica para ocultar el problema.

---

### 10.31. Situación económica pendiente

La existencia de deuda, Pago parcial u otra situación económica pendiente no deberá impedir automáticamente el cierre general.

Solo deberá hacerlo cuando exista una regla específica que establezca dicha dependencia.

---

### 10.32. Pago posterior al cierre

La existencia de un Pago posterior al cierre no deberá reinterpretar automáticamente el cierre como inválido.

El hecho económico deberá permanecer en `PRC-015` y conservar su propia temporalidad.

---

### 10.33. Usuario no autorizado

Cuando el Usuario carezca de autorización efectiva para cerrar el Acta no deberá permitírsele formalizar la operación.

La falta de autorización no deberá modificar la posibilidad funcional de que otro Usuario autorizado pueda cerrar posteriormente el Acta.

---

### 10.34. Usuario autorizado pero Acta no cerrable

Cuando el Usuario disponga de autorización pero las condiciones funcionales no permitan cerrar, la operación no deberá formalizarse.

La autorización no sustituye las reglas de cierre.

---

### 10.35. Acta cerrable pero Usuario no autorizado

Cuando el Acta sea funcionalmente cerrable pero el Usuario no disponga de autorización, el cierre no deberá formalizarse mediante dicho Usuario.

La situación funcional del Acta no deberá alterarse por la denegación.

---

### 10.36. Usuario actor desconocido

Cuando el cierre proceda de un contexto válido sin Usuario actor identificable no deberá inventarse uno.

Deberá conservarse el origen disponible cuando corresponda.

---

### 10.37. Auditoria ausente

La ausencia de un registro de Auditoria no deberá utilizarse por sí sola para concluir que el cierre no existió cuando el histórico funcional permita reconstruirlo.

Auditoria complementa, no sustituye, el cierre.

---

### 10.38. Auditoria existente sin contexto funcional

La existencia de un registro de Auditoria que indique una acción de cierre no deberá considerarse suficiente si no puede interpretarse:

* Acta;
* Fecha funcional;
* actividades desarrolladas;
* condiciones aplicadas;
* y demás contexto necesario.

---

### 10.39. Modificación posterior al cierre

Una modificación posterior no deberá reescribir silenciosamente:

* actividades;
* condiciones;
* Fechas;
* Resultados;
* ni contexto

que formaban parte del cierre histórico.

Deberá utilizarse el mecanismo funcional de corrección que corresponda.

---

### 10.40. Reapertura solicitada

Cuando se solicite reabrir un Acta no deberá aplicarse automáticamente un procedimiento inexistente.

La documentación actual no define formalmente:

* reapertura;
* condiciones;
* efectos;
* Estado;
* Fechas;
* ni Resultado de reapertura.

La necesidad deberá documentarse primero en el nivel correspondiente.

---

### 10.41. Cancelación después del cierre

`PRC-017` no deberá asumir automáticamente que un Acta cerrada puede cancelarse o que requiere reapertura previa.

La documentación activa del dominio deberá establecer expresamente dicha capacidad antes de incorporarla como regla.

No deberán promoverse reglas procedentes únicamente de documentación histórica o auxiliar.

---

### 10.42. Emisión del Titulo confundida con cierre

El cierre del Acta no deberá generar automáticamente la emisión de Títulos.

La situación académica y las condiciones de cada `AlumnoActa` deberán seguir su recorrido correspondiente.

---

### 10.43. Cierre utilizado para completar situaciones académicas

No deberá modificarse la situación académica de los Alumnos únicamente para obtener coherencia aparente con un Acta cerrada.

`PRC-007` deberá mantener la responsabilidad sobre dichas situaciones.

---

### 10.44. Cierre utilizado para resolver hechos económicos

No deberá utilizarse el cierre para:

* cancelar obligaciones;
* marcar Pagos como satisfechos;
* eliminar deuda;
* generar ajustes;
* ni modificar ApunteContable.

Dichas actuaciones pertenecen a `PRC-015`.

---

### 10.45. Cierre utilizado para modificar seguridad

El cierre no deberá modificar automáticamente:

* UsuarioRol;
* PermisoRol;
* Roles;
* ni Permisos.

Cuando exista una consecuencia de seguridad deberá gestionarse mediante `PRC-016` conforme a una regla específica.

---

### 10.46. Cambio posterior de Normativa

La Normativa posterior no deberá modificar automáticamente el significado del cierre ya realizado.

La interpretación histórica deberá mantener el contexto aplicable en el momento correspondiente.

---

### 10.47. Cambio posterior de Configuracion

Los cambios posteriores de Configuracion no deberán modificar automáticamente las condiciones históricas utilizadas para cerrar el Acta.

Una modificación posterior no deberá:

* convertir una funcionalidad históricamente no aplicable en aplicable;
* convertir una condición no aplicable en incumplida;
* hacer aparecer retrospectivamente actividades pendientes;
* eliminar hechos producidos cuando una funcionalidad resultaba aplicable;
* ni reinterpretar el Resultado histórico del cierre.

Cuando resulte necesario interpretar el recorrido deberá utilizarse el contexto de Configuracion históricamente aplicable.

---

### 10.48. Cambio posterior de Plantilla

Una modificación de la Plantilla de Acta no deberá reinterpretar retrospectivamente las actividades o condiciones del Acta ya cerrada.

---

### 10.49. Imposibilidad de determinar una conclusión

Cuando, después de las comprobaciones necesarias, no sea posible determinar de forma válida si el Acta puede cerrarse, no deberá inventarse una conclusión.

El Resultado deberá reflejar la situación pendiente, insuficiente o incoherente conforme al modelo aplicable.

---

### 10.50. Principio de tratamiento de excepciones

Las excepciones de `PRC-017` deberán resolverse conforme al siguiente principio:

**ninguna ausencia, incoherencia, situación individual o cambio posterior deberá resolverse alterando artificialmente los hechos del Acta para conseguir el cierre; el proceso deberá preservar el recorrido real y formalizar la finalización únicamente cuando exista contexto suficiente y coherente.**

Por tanto:

* Acta ya cerrada no debe cerrarse de nuevo ordinariamente;
* Fecha prevista no equivale a cierre;
* actividad prevista no equivale a actividad desarrollada;
* actividad no realizada debe interpretarse según su contexto;
* AlumnoActa sin Titulo no impide automáticamente el cierre;
* información insuficiente no debe completarse mediante suposiciones;
* incoherencias no deben ocultarse mediante Estado;
* deuda no impide automáticamente el cierre;
* autorización no sustituye la validez funcional;
* Auditoria no sustituye el histórico;
* modificación posterior no debe reescribir silenciosamente el cierre;
* condición no aplicable no debe tratarse como incumplida;
* actividad no exigible no debe tratarse como pendiente;
* información no exigible no debe tratarse como insuficiente;
* Configuracion posterior no debe reinterpretar la aplicabilidad histórica;
* y reapertura no debe inventarse mientras no exista definición funcional.

---

## 11. Requisitos funcionales relacionados

### 11.1. Requisitos funcionales directos

#### RF-ACT-006 — Cerrar un Acta conservando su contexto funcional

`RF-ACT-006` constituye el requisito funcional directo y nuclear de `PRC-017`.

El sistema deberá permitir cerrar un Acta cuando finalice su recorrido funcional y conservar información suficiente para determinar:

* qué actividades fueron desarrolladas;
* y qué condiciones resultaron aplicadas.

El cierre general del Acta no deberá implicar automáticamente que todos sus `AlumnoActa`:

* hayan obtenido el Titulo;
* hayan satisfecho todas las condiciones;
* ni hayan completado de igual forma su recorrido individual.

Cada `AlumnoActa` deberá conservar su propia situación académica final con independencia del cierre general.

La Fecha funcional de cierre deberá representarse mediante el mecanismo general de `Fecha` cuando resulte necesaria.

**Clasificación:** requisito funcional directo y nuclear.

---

#### RF-CAL-001 — Representar los hechos temporales funcionales mediante Fecha

`RF-CAL-001` constituye un requisito funcional directo y estructural de `PRC-017`.

La Fecha de cierre, cuando constituya un hecho funcional del dominio, deberá representarse mediante `Fecha`.

También podrán resultar relevantes Fechas correspondientes a:

* actividades;
* modificaciones;
* Resultados;
* incidencias;
* finalización del recorrido;
* y demás hechos necesarios para interpretar el cierre.

Cada Fecha deberá conservar su significado funcional mediante `Tipo`.

Las marcas temporales técnicas no deberán sustituir la Fecha funcional de cierre.

**Clasificación:** requisito funcional directo y estructural.

---

#### RF-CAL-006 — Conservar la multiplicidad y el histórico de Fechas

`RF-CAL-006` constituye un requisito funcional directo y estructural de `PRC-017`.

El recorrido de un Acta podrá contener múltiples Fechas con distintos significados funcionales.

También podrán existir varias Fechas del mismo Tipo cuando correspondan a hechos históricos distintos.

La incorporación de la Fecha de cierre no deberá sobrescribir automáticamente:

* Fechas previstas;
* Fechas efectivas de actividades;
* modificaciones;
* incidencias;
* ni otras Fechas históricas válidas.

El cierre deberá incorporarse al histórico temporal, no sustituirlo.

**Clasificación:** requisito funcional directo y estructural.

---

#### RF-AUD-001 — Conservar el significado histórico independientemente de Auditoria

`RF-AUD-001` constituye un requisito funcional directo y estructural de `PRC-017`.

El sistema deberá conservar información suficiente para interpretar el cierre aunque posteriormente cambien:

* Titulo;
* condiciones generales;
* Normativa;
* Configuracion;
* Plantilla de Acta;
* actividades relacionadas;
* Estado;
* u otros elementos de referencia.

El contexto funcional histórico no deberá depender exclusivamente de Auditoria.

El modelo conceptual establece igualmente que, una vez consolidadas las condiciones de un Acta, los cambios posteriores en Titulo, Normativa, Configuracion, Plantilla, Empresa, Centro u otros elementos no deberán modificar automáticamente su contexto histórico.

**Clasificación:** requisito funcional directo y estructural.

---

### 11.2. Requisitos funcionales contextuales

#### RF-ACT-002 — Determinar y conservar las condiciones concretas aplicables al Acta

`RF-ACT-002` constituye un requisito funcional contextual para `PRC-017`.

Las condiciones concretas del Acta deberán haber sido determinadas y conservadas dentro del recorrido correspondiente.

`PRC-017` deberá utilizarlas para conocer qué condiciones resultaron aplicables durante el recorrido.

No deberá volver a definirlas.

La responsabilidad principal de su determinación pertenece a `PRC-002`.

**Clasificación:** requisito funcional contextual.

---

#### RF-ACT-003 — Identificar la Empresa responsable del Acta

`RF-ACT-003` constituye un requisito funcional contextual para `PRC-017`.

Cuando el contexto organizativo resulte necesario para interpretar el cierre deberá poder identificarse la Empresa responsable del Acta.

`PRC-017` deberá consumir dicha información.

No deberá establecer ni modificar la organización responsable como consecuencia del cierre.

**Clasificación:** requisito funcional contextual.

---

#### RF-CFG-004 — Resolver la disponibilidad de funcionalidades configurables para una Empresa

`RF-CFG-004` constituye un requisito funcional contextual condicionado para `PRC-017`.

Cuando una condición del recorrido del Acta dependa de una funcionalidad cuya disponibilidad sea configurable para la Empresa, deberá poder determinarse si dicha funcionalidad resultaba aplicable conforme a la Configuracion efectiva correspondiente.

`PRC-017` deberá utilizar esta información únicamente cuando resulte necesaria para interpretar:

* las condiciones aplicables;
* las actividades exigibles;
* la información necesaria;
* y la posibilidad funcional de cierre.

La resolución general de la habilitación funcional no deberá convertirse en responsabilidad propia de `PRC-017`.

Deberán mantenerse diferenciadas:

* funcionalidad no aplicable;
* condición aplicable satisfecha;
* condición aplicable no satisfecha;
* e información insuficiente para determinar su situación.

La ausencia de hechos pertenecientes exclusivamente a una funcionalidad no aplicable no deberá convertirse en una condición pendiente de cierre.

Los cambios posteriores de Configuracion no deberán modificar retrospectivamente la aplicabilidad histórica del Acta.

**Clasificación:** requisito funcional contextual condicionado.

---

#### RF-ALU-006 — Determinar la situación académica final de un AlumnoActa

`RF-ALU-006` constituye un requisito funcional contextual para `PRC-017`.

Cuando resulte necesario interpretar la situación individual de un participante deberá utilizarse la situación académica determinada para el `AlumnoActa` correspondiente.

`PRC-017` no deberá volver a calcularla mediante una lógica paralela.

La situación individual y el cierre general deberán mantenerse diferenciados.

`PRC-007` establece además que su Resultado no implica automáticamente el cierre del Acta.

**Clasificación:** requisito funcional contextual.

---

#### RF-SEG-001 — Determinar la autorización efectiva mediante UsuarioRol y PermisoRol

`RF-SEG-001` constituye un requisito funcional transversal y contextual para `PRC-017`.

Cuando cerrar un Acta sea una operación protegida deberá determinarse la autorización efectiva del Usuario.

La autorización deberá mantenerse diferenciada de la posibilidad funcional de cierre.

Por tanto:

**Usuario autorizado**

no equivale a

**Acta cerrable**.

La propia documentación de `PRC-016` mantiene fuera de su responsabilidad la realización de los procesos protegidos: determina seguridad, no sustituye sus reglas funcionales.

**Clasificación:** requisito funcional transversal y contextual.

---

#### RF-AUD-002 — Registrar mediante Auditoria las acciones relevantes

`RF-AUD-002` constituye un requisito funcional transversal y contextual para `PRC-017`.

Cuando la actuación de cierre deba quedar auditada podrá registrarse mediante Auditoria.

Auditoria podrá conservar:

* Usuario actor;
* actuación;
* elemento afectado;
* momento técnico;
* y demás información correspondiente.

No deberá sustituir:

* Fecha funcional de cierre;
* Resultado;
* actividades desarrolladas;
* condiciones aplicadas;
* ni histórico funcional.

**Clasificación:** requisito funcional transversal y contextual.

---

### 11.3. Requisitos fuera de la trazabilidad directa

No deberán considerarse requisitos funcionales directos de `PRC-017` aquellos cuyo objeto principal sea:

* definir las condiciones generales del Titulo;
* crear y preparar el Acta;
* incorporar Alumnos;
* gestionar Practicas;
* reconocer antecedentes;
* gestionar convocatorias de Examen;
* determinar íntegramente la situación académica de cada `AlumnoActa`;
* trasladar Alumnos;
* gestionar cambios de titulación;
* planificar o reprogramar actividades;
* asignar recursos;
* gestionar Desplazamientos;
* acreditar requisitos;
* gestionar comunicaciones;
* gestionar obligaciones económicas y Pagos;
* administrar Roles y Permisos;
* resolver con carácter general la habilitación de funcionalidades configurables para una Empresa;
* ni emitir Títulos.

Estos requisitos podrán haber producido hechos necesarios para interpretar el cierre.

`PRC-017` deberá utilizar dichos hechos sin absorber los procesos responsables.

`RF-CFG-004` podrá proporcionar contexto necesario para interpretar el cierre cuando una condición dependa de habilitación funcional, sin convertirse por ello en requisito directo de `PRC-017`.

---

### 11.4. Síntesis de trazabilidad funcional directa

La revisión inicial de `RF-000` determina como requisitos funcionales directos de `PRC-017`:

| Requisito | Función dentro de `PRC-017` |
| -------------- | ------------------------------------------------------------------------------ |
| `RF-ACT-006` | Cerrar el Acta conservando actividades desarrolladas y condiciones aplicadas |
| `RF-CAL-001` | Representar la Fecha funcional de cierre y demás Fechas necesarias |
| `RF-CAL-006` | Conservar la multiplicidad y el histórico temporal |
| `RF-AUD-001` | Mantener interpretable el contexto histórico independientemente de Auditoria |

Se determinan:

**4 requisitos funcionales directos.**

Deberán distinguirse:

**Requisito directo nuclear**

* `RF-ACT-006`.

**Requisitos directos estructurales**

* `RF-CAL-001`;
* `RF-CAL-006`;
* `RF-AUD-001`.

El área `ACT` de `RF-000` culmina precisamente en `RF-ACT-006`, requisito asignado específicamente al cierre del Acta; `PRC-002` declara expresamente que dicho requisito no forma parte de su responsabilidad y corresponde a `PRC-017`.

---

### 11.5. Criterio de frontera funcional

La trazabilidad funcional de `PRC-017` deberá interpretarse conforme al siguiente principio:

**PRC-017 determina y formaliza la finalización del recorrido general del Acta utilizando los hechos funcionales ya existentes, pero no vuelve a producir las actividades, condiciones, Resultados ni situaciones individuales utilizadas para justificar dicho cierre.**

Por tanto:

* condición general no equivale a condición concreta del Acta;
* actividad prevista no equivale a actividad desarrollada;
* Resultado académico no equivale a Resultado de cierre;
* situación académica individual no equivale a cierre general;
* Fecha prevista no equivale a Fecha de cierre;
* autorización no equivale a posibilidad funcional de cierre;
* Estado no sustituye los hechos que justifican el cierre;
* y Auditoria no sustituye el histórico funcional;
* condición no aplicable no equivale a condición incumplida;
* ausencia de información no exigible no equivale a información insuficiente;
* Configuracion actual no sustituye la habilitación funcional histórica;
* y `RF-CFG-004` aporta contexto cuando resulte necesario sin formar parte de la responsabilidad directa del cierre.

---

## 12. Reglas de negocio relacionadas

### 12.1. Reglas de negocio directas del cierre

#### RN-ACT-008 — Cierre funcional de un Acta

`RN-ACT-008` constituye la regla de negocio directa y nuclear de `PRC-017`.

Cuando un Acta finalice deberá poder determinarse:

* qué actividades fueron desarrolladas;
* y qué condiciones resultaron aplicadas durante su recorrido.

El cierre no deberá implicar por sí mismo que todos los `AlumnoActa` hayan satisfecho las condiciones necesarias para obtener el Titulo.

Cada `AlumnoActa` deberá conservar su propia situación académica final con independencia del cierre general del Acta.

**Clasificación:** regla de negocio directa y nuclear.

---

#### RN-ACT-003 — Conservación de las condiciones aplicables al Acta

`RN-ACT-003` constituye una regla de negocio directa y estructural de `PRC-017`.

El Acta deberá conservar las condiciones y referencias necesarias para determinar bajo qué:

* Normativa;
* requisitos;
* valores procedentes de Configuracion;
* y demás condiciones aplicables

fue organizada.

Los cambios posteriores producidos en las fuentes de dichas condiciones no deberán modificar automáticamente el significado histórico del Acta.

Esta regla resulta estructural para el cierre porque `RN-ACT-008` exige que pueda determinarse qué condiciones resultaron aplicadas.

Cuando Configuracion haya determinado la aplicabilidad de una funcionalidad deberá conservarse suficiente contexto para distinguir una condición no aplicable de una condición aplicable no satisfecha.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CFG-008 — Habilitación de funcionalidades opcionales mediante Configuracion

`RN-CFG-008` constituye una regla de negocio contextual condicionada para `PRC-017`.

Cuando una condición del Acta dependa de una funcionalidad configurable deberá determinarse si dicha funcionalidad resultaba aplicable para la Empresa conforme a la Configuracion efectiva correspondiente.

La no aplicabilidad de una funcionalidad deberá mantenerse diferenciada de:

* incumplimiento;
* actividad pendiente;
* información insuficiente;
* incoherencia;
* y cierre no realizado.

La ausencia de hechos pertenecientes exclusivamente a una funcionalidad no aplicable no deberá impedir por sí sola el cierre del Acta.

La habilitación o deshabilitación posterior de una funcionalidad no deberá:

* crear retrospectivamente nuevas condiciones;
* eliminar hechos históricos;
* transformar una condición no aplicable en incumplida;
* ni reinterpretar un cierre ya producido.

Una Configuracion empresarial tampoco deberá permitir ignorar una condición obligatoria cuando dicha posibilidad no esté admitida por las reglas aplicables.

**Clasificación:** regla de negocio contextual condicionada.

---

### 12.2. Reglas temporales directas

#### RN-CAL-001 — Conservación de Fechas funcionales

`RN-CAL-001` constituye una regla de negocio directa y estructural de `PRC-017`.

La Fecha de cierre y demás hechos temporales con significado funcional deberán conservarse mediante Fecha.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-002 — Diferencia entre Fecha funcional y marca temporal técnica

`RN-CAL-002` constituye una regla de negocio directa y estructural de `PRC-017`.

Una marca temporal técnica no deberá sustituir la Fecha funcional de cierre.

Por tanto:

* `created_at`;
* `updated_at`;
* instante de persistencia;
* u otra marca técnica

no deberán utilizarse automáticamente para expresar cuándo se considera funcionalmente cerrado el Acta.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-009 — Representación funcional mediante Fecha

`RN-CAL-009` constituye una regla de negocio directa y estructural de `PRC-017`.

Los hechos temporales del cierre que posean significado funcional propio deberán representarse mediante Fecha.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-010 — Clasificación de Fecha

`RN-CAL-010` constituye una regla de negocio directa y estructural de `PRC-017`.

Toda Fecha funcional deberá disponer de Tipo suficiente para determinar su significado.

Deberán poder diferenciarse, cuando corresponda:

* previsión;
* realización;
* modificación;
* finalización;
* cierre;
* y demás hechos temporales.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-011 — Multiplicidad histórica de Fecha

`RN-CAL-011` constituye una regla de negocio directa y estructural de `PRC-017`.

Un Acta y los conceptos relacionados podrán disponer de múltiples Fechas.

También podrán existir varias Fechas del mismo Tipo cuando correspondan a hechos históricos diferentes.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-012 — Conservación del histórico temporal

`RN-CAL-012` constituye una regla de negocio directa y estructural de `PRC-017`.

La incorporación de la Fecha de cierre no deberá sobrescribir automáticamente Fechas anteriores que continúen representando hechos válidos.

El cierre deberá conservarse como un nuevo hecho temporal dentro del recorrido.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-014 — Precisión temporal

`RN-CAL-014` constituye una regla de negocio directa y estructural de `PRC-017`.

La Fecha funcional de cierre deberá conservar la precisión necesaria para interpretar correctamente cuándo se produjo el hecho.

Cuando resulte necesario deberá poder conservarse:

* fecha;
* y hora.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-CAL-015 — Fecha funcional frente a marca temporal técnica

`RN-CAL-015` constituye una regla de negocio directa y estructural de `PRC-017`.

Los valores técnicos de:

* creación;
* modificación;
* eliminación lógica;
* u otras actuaciones de persistencia

no deberán generar ni sustituir automáticamente la Fecha funcional de cierre.

**Clasificación:** regla de negocio directa y estructural.

---

### 12.3. Reglas directas de histórico funcional

#### RN-AUD-001 — Conservación del histórico funcional

`RN-AUD-001` constituye una regla de negocio directa y estructural de `PRC-017`.

El cierre deberá conservar suficiente información para interpretar el Acta aunque posteriormente cambien elementos de referencia.

Especialmente deberán mantenerse interpretables:

* condiciones aplicadas;
* actividades desarrolladas;
* Fechas;
* `AlumnoActa`;
* y demás contexto relevante.

El modelo conceptual establece expresamente que los cambios posteriores de Titulo, Normativa, Configuracion, Plantilla, Empresa, Centro u otros elementos no deberán modificar automáticamente el contexto histórico del Acta.

**Clasificación:** regla de negocio directa y estructural.

---

#### RN-AUD-002 — Histórico funcional independiente de Auditoria

`RN-AUD-002` constituye una regla de negocio directa y estructural de `PRC-017`.

La reconstrucción del cierre no deberá depender exclusivamente de Auditoria.

Deberá poder realizarse mediante:

* Acta;
* condiciones aplicadas;
* actividades desarrolladas;
* `AlumnoActa`;
* Fecha;
* Estado cuando corresponda;
* Resultado;
* y demás conceptos funcionales.

Auditoria podrá complementar dicha información.

No deberá sustituirla.

**Clasificación:** regla de negocio directa y estructural.

---

### 12.4. Reglas de negocio contextuales

#### RN-ACT-002 — Condiciones concretas de un Acta

`RN-ACT-002` constituye una regla de negocio contextual para `PRC-017`.

El Acta deberá disponer de las condiciones concretas aplicables a su desarrollo.

`PRC-017` deberá utilizarlas.

No deberá volver a determinarlas ni modificarlas para conseguir artificialmente un cierre.

**Clasificación:** regla de negocio contextual.

---

#### RN-ACT-006 — Utilización de una Plantilla de Acta

`RN-ACT-006` constituye una regla de negocio contextual para `PRC-017`.

Una Plantilla podrá haber servido como punto de partida del Acta.

Sus valores deberán considerarse una propuesta inicial y no sustituir las condiciones concretas finalmente aplicables.

La modificación posterior de la Plantilla no deberá modificar automáticamente el Acta ya creada.

**Clasificación:** regla de negocio contextual.

---

#### RN-ACT-007 — Adaptación permitida de un Acta

`RN-ACT-007` constituye una regla de negocio contextual para `PRC-017`.

Un Acta podrá haber concretado o añadido condiciones cuando dicha adaptación estuviera permitida.

El cierre deberá respetar dichas condiciones históricas.

No deberá volver a validar o redefinir el mecanismo completo de adaptación, pero tampoco deberá sustituirlas por las condiciones generales actuales.

**Clasificación:** regla de negocio contextual.

---

#### RN-ALU-012 — Determinación de la situación académica final

`RN-ALU-012` constituye una regla de negocio contextual y especialmente relevante para `PRC-017`.

La situación académica final de un `AlumnoActa` deberá determinarse considerando el conjunto de condiciones que realmente le resulten aplicables y no únicamente el Resultado de una actividad concreta.

`PRC-017` deberá respetar dicha situación.

No deberá modificarla automáticamente como consecuencia del cierre.

**Clasificación:** regla de negocio contextual.

---

#### RN-ALU-001 — Participación mediante AlumnoActa

`RN-ALU-001` constituye una regla de negocio contextual para `PRC-017`.

Cada participación de un Alumno en un Acta deberá estar representada mediante un `AlumnoActa` propio.

El cierre deberá utilizar dichas participaciones sin fusionarlas.

**Clasificación:** regla de negocio contextual.

---

#### RN-ALU-002 — Independencia de las participaciones

`RN-ALU-002` constituye una regla de negocio contextual para `PRC-017`.

Las diferentes participaciones de un mismo Alumno deberán mantenerse independientes.

El cierre de un Acta no deberá modificar automáticamente otra participación del mismo Alumno.

**Clasificación:** regla de negocio contextual.

---

#### RN-ALU-003 — Conservación del historial académico

`RN-ALU-003` constituye una regla de negocio contextual para `PRC-017`.

La evolución académica deberá poder reconstruirse mediante los `AlumnoActa` y los hechos académicos conservados.

El cierre general no deberá destruir ni uniformar este histórico.

**Clasificación:** regla de negocio contextual.

---

#### RN-SEG-001 — Autorización efectiva

`RN-SEG-001` constituye una regla de negocio transversal y contextual para `PRC-017`.

Cuando cerrar el Acta constituya una operación protegida deberá comprobarse la autorización efectiva.

La autorización no deberá sustituir la comprobación funcional del cierre.

**Clasificación:** regla de negocio transversal y contextual.

---

#### RN-AUD-003 — Actuaciones auditables

`RN-AUD-003` constituye una regla de negocio transversal y contextual para `PRC-017`.

Cuando el cierre constituya una actuación auditable deberá conservarse la acción correspondiente mediante Auditoria.

La auditoría deberá complementar el hecho funcional de cierre.

**Clasificación:** regla de negocio transversal y contextual.

---

### 12.5. Reglas fuera de la trazabilidad directa

No deberán considerarse reglas directas de `PRC-017` aquellas cuyo objeto principal sea:

* definir las condiciones generales del Titulo;
* preparar el Acta;
* realizar Practicas;
* evaluar actividades;
* reconocer antecedentes;
* gestionar convocatorias;
* determinar en detalle la situación académica individual;
* trasladar Alumnos;
* cambiar titulaciones;
* planificar;
* asignar Recursos;
* gestionar economía;
* acreditar evidencia;
* comunicar;
* gestionar seguridad;
* resolver con carácter general la habilitación funcional de capacidades configurables;
* o emitir Títulos.

`RN-CFG-008` podrá resultar necesaria como regla contextual para interpretar qué condiciones eran exigibles, sin convertirse por ello en una regla interna de cierre.

Estas reglas podrán determinar hechos que `PRC-017` necesita utilizar.

No deberán convertirse por ello en reglas internas de cierre.

---

### 12.6. Síntesis de reglas de negocio directas

La revisión inicial de `DOM-002` determina como reglas de negocio directas de `PRC-017`:

| Regla | Función dentro de `PRC-017` |
| -------------- | ---------------------------------------------------------------------------- |
| `RN-ACT-008` | Determinar el cierre funcional del Acta |
| `RN-ACT-003` | Conservar las condiciones históricas necesarias para interpretar el cierre |
| `RN-CAL-001` | Conservar Fechas funcionales |
| `RN-CAL-002` | Diferenciar Fecha funcional y marca técnica |
| `RN-CAL-009` | Representar hechos temporales mediante Fecha |
| `RN-CAL-010` | Clasificar Fecha mediante Tipo |
| `RN-CAL-011` | Permitir multiplicidad histórica de Fechas |
| `RN-CAL-012` | Conservar histórico temporal |
| `RN-CAL-014` | Conservar precisión temporal |
| `RN-CAL-015` | Separar Fecha funcional y marca técnica |
| `RN-AUD-001` | Conservar histórico funcional |
| `RN-AUD-002` | Mantener histórico independiente de Auditoria |

Se determinan:

**12 reglas de negocio directas.**

Deberán distinguirse:

**Regla directa nuclear**

* `RN-ACT-008`.

**Reglas directas estructurales**

* `RN-ACT-003`;
* `RN-CAL-001`;
* `RN-CAL-002`;
* `RN-CAL-009`;
* `RN-CAL-010`;
* `RN-CAL-011`;
* `RN-CAL-012`;
* `RN-CAL-014`;
* `RN-CAL-015`;
* `RN-AUD-001`;
* `RN-AUD-002`.

---

### 12.7. Criterio de frontera de las reglas de negocio

Las reglas de `PRC-017` deberán interpretarse conforme al siguiente principio:

**el cierre deberá conservar el contexto histórico suficiente para determinar cómo finalizó el recorrido general del Acta, qué actividades se desarrollaron y qué condiciones se aplicaron, sin transformar el cierre en una reevaluación global de los procesos que produjeron dichos hechos.**

Por tanto:

* condición actual del Titulo no sustituye condición histórica del Acta;
* Plantilla actual no sustituye condiciones concretas;
* actividad prevista no sustituye actividad desarrollada;
* AlumnoActa no pierde su identidad por el cierre;
* situación académica individual permanece independiente;
* Resultado académico no equivale a Resultado de cierre;
* Fecha técnica no sustituye Fecha funcional de cierre;
* deuda no constituye una condición universal de cierre mientras no exista regla específica;
* autorización no sustituye posibilidad funcional;
* Estado no sustituye el hecho de cierre;
* Auditoria no sustituye el histórico;
* y cierre no implica reapertura, emisión del Titulo ni modificación automática de otros ámbitos;
* condición no aplicable no equivale a condición incumplida;
* actividad no exigible no equivale a actividad pendiente;
* información no exigible no equivale a información insuficiente;
* Configuracion posterior no modifica la aplicabilidad histórica;
* y una funcionalidad deshabilitada no deberá generar artificialmente una causa de cierre negativo.

---

## 13. Procesos relacionados

### 13.1. PRC-001 — Gestionar las condiciones de un Titulo

`PRC-001` deberá conservar la responsabilidad sobre la definición general de las condiciones necesarias para obtener un Titulo.

`PRC-017` deberá utilizar dichas condiciones únicamente como parte del contexto necesario para interpretar el Acta.

El cierre deberá considerar las condiciones concretas que realmente resultaron aplicables durante el recorrido del Acta.

Por tanto:

**condición general del Titulo**

no equivale a

**condición concreta aplicada al Acta**.

Los cambios posteriores en las condiciones generales no deberán reinterpretar automáticamente el Acta cerrada.

---

### 13.2. PRC-002 — Crear y preparar un Acta

`PRC-002` constituye uno de los principales procesos proveedores de contexto para `PRC-017`.

Deberá conservar la responsabilidad sobre:

* creación del Acta;
* Titulo asociado;
* Empresa responsable;
* condiciones concretas;
* adaptaciones permitidas;
* Plantilla de Acta cuando corresponda;
* Configuracion aplicable;
* y preparación inicial.

`PRC-017` deberá utilizar ese contexto para interpretar el recorrido finalmente realizado.

El propio `PRC-002` establece que `RF-ACT-006` no pertenece a su responsabilidad y corresponde expresamente a `PRC-017`.

Por tanto:

**preparar**

no equivale a

**cerrar**.

---

### 13.3. PRC-003 — Incorporar un Alumno a un Acta

`PRC-003` deberá conservar la responsabilidad sobre la creación de cada participación `AlumnoActa`.

`PRC-017` podrá utilizar los `AlumnoActa` pertenecientes al Acta para interpretar su contexto general.

No deberá:

* crear nuevas participaciones;
* modificar la pertenencia de un `AlumnoActa`;
* ni utilizar el cierre para uniformar sus situaciones individuales.

Cada `AlumnoActa` constituye un concepto propio y pertenece a una única Acta.

---

### 13.4. PRC-004 — Gestionar la realización de una Practica

Las Practicas desarrolladas durante el recorrido de un Acta podrán formar parte de las actividades que `PRC-017` necesita identificar.

`PRC-004` deberá conservar la responsabilidad sobre:

* realización de Practica;
* participantes;
* condiciones de realización;
* Resultados;
* Fechas;
* y demás hechos propios.

`PRC-017` deberá utilizar esos hechos únicamente para determinar qué actividades fueron efectivamente desarrolladas y cómo contribuyeron al recorrido general.

Por tanto:

**Practica realizada**

no equivale a

**Acta cerrada**.

---

### 13.5. PRC-005 — Reconocer antecedentes académicos

Cuando un reconocimiento haya producido efectos sobre un `AlumnoActa`, dicho hecho podrá formar parte del contexto académico utilizado durante el cierre.

`PRC-005` deberá conservar la responsabilidad sobre:

* antecedente;
* reconocimiento;
* procedencia;
* validez;
* y aplicación contextual.

`PRC-017` no deberá generar reconocimientos para facilitar artificialmente el cierre.

---

### 13.6. PRC-006 — Gestionar la participación en una convocatoria de Examen

Las participaciones en convocatorias y sus Resultados podrán formar parte del recorrido académico relacionado con el Acta.

`PRC-006` deberá conservar la responsabilidad sobre:

* convocatoria;
* participación;
* Examen;
* lugar;
* Fechas;
* y Resultado correspondiente.

`PRC-017` podrá utilizar dichos hechos cuando resulten necesarios para interpretar el recorrido.

No deberá:

* crear participaciones;
* modificar Resultados;
* ni considerar que una participación administrativa implica por sí sola cumplimiento académico.

---

### 13.7. PRC-007 — Determinar la Situación Académica de un AlumnoActa

`PRC-007` constituye el proceso responsable de determinar la situación académica individual de cada `AlumnoActa`.

`PRC-017` deberá consumir esa información cuando resulte necesaria.

No deberá duplicar su lógica.

La situación académica final deberá mantenerse individual y considerar el conjunto de condiciones aplicables, no una sola actividad.

Por tanto:

**situación académica final**

no equivale a

**cierre general del Acta**.

---

### 13.8. PRC-008 — Trasladar un Alumno entre Actas

Cuando exista un traslado deberá conservarse:

* `AlumnoActa` de origen;
* `AlumnoActa` de destino;
* y relación histórica entre ambos.

El Acta asociada a un `AlumnoActa` forma parte de la identidad conceptual de la participación y no deberá modificarse para representar un traslado.

`PRC-017` deberá respetar esta estructura al cerrar el Acta de origen o de destino.

No deberá trasladar automáticamente la situación académica de una participación a otra.

---

### 13.9. PRC-009 — Gestionar un cambio de titulación

Cuando exista un cambio de titulación deberán mantenerse diferenciados:

* contexto anterior;
* nuevo Titulo;
* nuevas condiciones;
* participaciones correspondientes;
* y hechos históricos.

`PRC-009` deberá gestionar el cambio.

`PRC-017` deberá utilizar únicamente el contexto histórico perteneciente al Acta que se pretende cerrar.

La titulación posterior no deberá modificar retrospectivamente el significado del recorrido anterior.

---

### 13.10. PRC-010 — Planificar y reprogramar una actividad

`PRC-010` podrá proporcionar información sobre:

* actividades previstas;
* Fechas previstas;
* reprogramaciones;
* participantes;
* recursos;
* lugares;
* y evolución de la planificación.

Sin embargo, dicho proceso mantiene expresamente diferenciadas planificación y realización:

**planificación confirmada**

no equivale a

**actividad realizada**.

`PRC-017` deberá utilizar la planificación para interpretar el recorrido, pero deberá determinar las actividades realmente desarrolladas mediante los hechos correspondientes.

---

### 13.11. PRC-011 — Asignar recursos a una actividad

La asignación de Recursos podrá formar parte del contexto de las actividades desarrolladas.

`PRC-011` deberá conservar la responsabilidad sobre:

* Recurso;
* adecuación;
* disponibilidad;
* asignación;
* sustitución;
* y periodo de compromiso.

`PRC-017` no deberá volver a validar ni modificar dichas asignaciones como parte ordinaria del cierre.

La existencia o ausencia de un Recurso no deberá convertirse automáticamente en condición universal de cierre mientras no exista una regla específica que así lo establezca.

---

### 13.12. PRC-012 — Gestionar un Desplazamiento

Cuando un Desplazamiento haya formado parte del desarrollo de una actividad podrá conservarse como contexto histórico.

`PRC-012` deberá mantener la responsabilidad sobre:

* origen;
* destino;
* Personas;
* Recursos;
* Fechas;
* realización;
* e incidencias.

`PRC-017` no deberá absorber dicho recorrido.

La existencia de un Desplazamiento no deberá constituir por sí sola condición de cierre.

---

### 13.13. PRC-013 — Acreditar un requisito mediante evidencia

Cuando el cumplimiento de una condición dependa de evidencia, `PRC-013` deberá conservar la responsabilidad sobre la acreditación.

`PRC-017` podrá utilizar el Resultado correspondiente cuando resulte necesario para interpretar el Acta o la situación de un `AlumnoActa`.

No deberá:

* validar Documentos;
* decidir suficiencia de evidencia;
* ni sustituir el proceso de acreditación.

---

### 13.14. PRC-014 — Gestionar una comunicación

El cierre podrá originar una necesidad de comunicación cuando así lo establezca el recorrido correspondiente.

`PRC-017` deberá conservar el hecho funcional de cierre.

`PRC-014` deberá conservar la responsabilidad sobre:

* Notificacion;
* destinatarios;
* canal;
* destino;
* programación;
* intentos;
* y Resultado de comunicación.

Por tanto:

**Acta cerrada**

no equivale a

**comunicación enviada**.

Un fallo de comunicación no deberá modificar automáticamente el cierre ya producido.

---

### 13.15. PRC-015 — Gestionar obligaciones económicas y Pagos

Cuando una regla específica haga relevante la situación económica para el cierre, `PRC-017` podrá consumir el Resultado correspondiente de `PRC-015`.

`PRC-015` deberá conservar la responsabilidad sobre:

* ObligacionEconomica;
* Pago;
* PagoObligacion;
* ApunteContable;
* ApunteCausante;
* ajustes;
* devoluciones;
* compensaciones;
* y situación económica.

`PRC-017` no deberá considerar universalmente que toda situación económica debe estar resuelta para cerrar el Acta.

Por tanto:

**Acta cerrada**

no equivale automáticamente a

**todas las obligaciones económicas satisfechas**.

Cuando la gestión económica interna no resulte aplicable a la Empresa conforme a su Configuracion, la inexistencia de hechos económicos internos no deberá interpretarse como situación económica pendiente ni como causa de cierre negativo.

Esta circunstancia no deberá eliminar otras condiciones económicas que resulten exigibles por una regla distinta.

---

### 13.16. PRC-016 — Gestionar asignaciones de seguridad

Cuando el cierre constituya una operación protegida deberá comprobarse mediante `PRC-016` la autorización efectiva del Usuario.

`PRC-016` deberá determinar:

* UsuarioRol;
* Rol;
* PermisoRol;
* Permiso;
* ámbito;
* vigencia;
* Estado;
* y autorización efectiva.

`PRC-017` deberá determinar la posibilidad funcional del cierre.

La documentación de seguridad mantiene expresamente fuera de `PRC-016` la realización de los procesos protegidos, incluido el cierre de Actas.

Por tanto:

**autorización**

no equivale a

**Acta cerrable**.

Cuando la operación de cierre pertenezca además a un contexto condicionado por funcionalidades configurables deberán mantenerse diferenciadas:

* habilitación funcional;
* autorización de seguridad;
* y posibilidad funcional de cierre.

La autorización positiva no deberá habilitar una funcionalidad no aplicable.

La habilitación funcional tampoco deberá conceder autorización al Usuario.

---

### 13.17. Relación transversal entre procesos

`PRC-017` se sitúa al final del recorrido general del Acta y, por ello, utiliza información generada por numerosos procesos anteriores.

Sin embargo, esta posición no deberá interpretarse como una agregación de sus responsabilidades.

El patrón general deberá ser:

**proceso especializado**

→ produce y conserva su hecho funcional;

**PRC-017**

→ utiliza dicho hecho para interpretar el cierre cuando resulte necesario.

Por tanto, el cierre no deberá:

* recalcular situaciones académicas;
* rehacer acreditaciones;
* repetir evaluaciones;
* modificar Pagos;
* cambiar asignaciones de seguridad;
* reprogramar actividades;
* ni reconstruir manualmente los hechos de procesos anteriores.

Cuando el hecho perteneciente al proceso especializado dependa de una funcionalidad configurable, su aplicabilidad deberá mantenerse bajo la responsabilidad del proceso correspondiente.

`PRC-017` deberá utilizar esa interpretación para determinar qué hechos y condiciones eran realmente exigibles durante el recorrido del Acta.

---

### 13.18. Principio de relación entre procesos

Las relaciones de `PRC-017` deberán interpretarse conforme al siguiente principio:

**PRC-017 constituye el proceso finalizador del recorrido general del Acta, no un proceso agregador que sustituye las responsabilidades de todos los procesos anteriores.**

Deberán mantenerse especialmente diferenciados:

* preparar y cerrar;
* incorporar y cerrar;
* realizar actividad y cerrar;
* reconocer antecedente y cerrar;
* evaluar y cerrar;
* determinar situación académica y cerrar;
* trasladar y cerrar;
* cambiar titulación y cerrar;
* planificar y realizar;
* situación económica y cierre;
* autorización y posibilidad funcional de cierre;
* comunicación de cierre y cierre;
* funcionalidad no aplicable y condición incumplida;
* habilitación funcional y autorización;
* y Auditoria e histórico funcional.

---

## 14. Trazabilidad e histórico funcional

### 14.1. Principio general

El cierre deberá conservar información suficiente para reconstruir posteriormente:

* qué Acta se cerró;
* a qué Titulo correspondía;
* qué condiciones resultaban aplicables;
* qué actividades estaban previstas;
* qué actividades fueron desarrolladas;
* qué actividades no se desarrollaron cuando resulte relevante;
* qué modificaciones se produjeron;
* qué `AlumnoActa` estaban relacionados;
* qué situaciones académicas individuales resultaban relevantes;
* qué Fechas intervinieron;
* qué Estado correspondía;
* qué Resultado se obtuvo;
* cuándo se produjo el cierre;
* quién realizó la actuación cuando exista Usuario actor;
* y qué contexto histórico justificó la decisión.

El cierre deberá poder interpretarse mediante los conceptos funcionales del dominio.

No deberá depender exclusivamente de Auditoria.

---

### 14.2. Identidad del Acta

La identidad del Acta deberá mantenerse estable a lo largo de su recorrido.

El cierre deberá relacionarse con la misma Acta que fue:

* creada;
* preparada;
* desarrollada;
* y utilizada para las participaciones correspondientes.

No deberá crearse una nueva Acta únicamente para representar el cierre de la anterior.

---

### 14.3. Titulo histórico

Deberá poder conocerse a qué Titulo correspondía el Acta.

Los cambios posteriores sobre el Titulo no deberán modificar automáticamente el contexto histórico del Acta.

La relación histórica deberá permitir interpretar correctamente las condiciones generales de referencia.

---

### 14.4. Condiciones concretas históricas

El cierre deberá poder reconstruir qué condiciones concretas resultaban aplicables al Acta.

El modelo conceptual establece expresamente que los cambios posteriores realizados sobre:

* Titulo;
* Normativa;
* Configuracion;
* Plantilla de Acta;
* Empresa;
* Centro;
* u otros elementos de referencia

no deberán modificar automáticamente el contexto histórico del Acta.

Por tanto, la interpretación posterior del cierre deberá utilizar el contexto conservado, no los valores actuales por defecto.

---

### 14.5. Planificación histórica

Cuando la planificación resulte relevante deberá poder conocerse:

* qué actividades estaban previstas;
* qué Fechas se habían establecido;
* qué modificaciones se produjeron;
* y qué planificación dejó de resultar aplicable.

Una reprogramación no deberá eliminar la información necesaria para reconstruir la planificación anterior cuando tenga relevancia histórica.

---

### 14.6. Actividades desarrolladas

El histórico deberá permitir determinar qué actividades fueron efectivamente desarrolladas.

Este elemento constituye parte esencial del significado del cierre conforme a `RN-ACT-008`.

No deberá reconstruirse únicamente a partir de la planificación.

---

### 14.7. Actividades no desarrolladas

Cuando una actividad prevista no se haya desarrollado y dicha circunstancia sea necesaria para interpretar el recorrido deberá conservarse suficiente contexto para conocer:

* actividad prevista;
* situación final;
* cancelación;
* sustitución;
* modificación;
* no aplicabilidad conforme al contexto funcional;
* o motivo funcional correspondiente.

La ausencia de realización no deberá borrarse o transformarse retrospectivamente en realización.

---

### 14.8. Sustituciones y modificaciones

Cuando una actividad haya sido sustituida o modificada deberá poder reconstruirse:

* situación original;
* cambio;
* nueva situación;
* y hecho finalmente desarrollado.

No deberá conservarse únicamente el resultado final cuando dicha simplificación impida interpretar la evolución del Acta.

---

### 14.9. AlumnoActa

Cada `AlumnoActa` deberá conservar identidad histórica propia.

El modelo conceptual establece que cada `AlumnoActa` pertenece a una única Acta y conserva información individual relativa a requisitos, Practicas, evaluación, documentación, Fechas, situación académica, economía, planificación, Notificaciones, reconocimientos y demás circunstancias propias.

El cierre general no deberá eliminar ni fusionar dicha información.

---

### 14.10. Situación académica individual

Deberá poder interpretarse la situación académica de cada `AlumnoActa` con independencia del cierre general.

Un Acta cerrada podrá haber contenido `AlumnoActa` con situaciones distintas.

El histórico no deberá hacer aparecer retrospectivamente que todos completaron el Titulo por el simple hecho de existir cierre.

---

### 14.11. Traslados

Cuando exista traslado deberán conservarse:

* `AlumnoActa` de origen;
* `AlumnoActa` de destino;
* `AlumnoActaTraslado`;
* y relación histórica correspondiente.

No deberá modificarse el Acta de un `AlumnoActa` para representar el traslado.

El cierre deberá respetar esta independencia.

---

### 14.12. Cambios de titulación

Cuando un Alumno cambie de titulación deberá poder distinguirse qué hechos pertenecían al contexto anterior y cuáles al nuevo.

El cierre del Acta anterior no deberá reinterpretarse a partir de las condiciones del nuevo Titulo.

---

### 14.13. Resultados académicos

Los Resultados de las actividades deberán conservar su significado propio.

El cierre podrá utilizarlos como hechos de contexto.

No deberá sustituirlos por un Resultado global que elimine:

* actividad;
* participación;
* Fecha;
* o significado original.

---

### 14.14. Resultado de cierre

El Resultado de `PRC-017` deberá conservarse como desenlace de la comprobación de cierre.

Deberá mantenerse diferenciado de:

* Resultados académicos;
* Estado;
* Fecha;
* autorización;
* y demás hechos.

Cuando el cierre no pueda consolidarse por información insuficiente o incoherencia, dicha circunstancia deberá poder interpretarse sin inventar un cierre efectivo.

---

### 14.15. Fecha funcional de cierre

La Fecha de cierre deberá conservarse mediante `Fecha`.

Deberá representar:

**cuándo se considera funcionalmente finalizado el recorrido general del Acta**.

No deberá confundirse con:

* Fecha prevista;
* última actividad;
* instante de solicitud;
* `updated_at`;
* ni momento técnico de persistencia.

---

### 14.16. Fechas anteriores

La incorporación de la Fecha de cierre no deberá eliminar ni sobrescribir:

* previsiones;
* Fechas de actividades;
* reprogramaciones;
* Resultados;
* incidencias;
* ni demás Fechas funcionales.

El histórico temporal deberá conservar la secuencia necesaria para interpretar el recorrido.

---

### 14.17. Estado

Estado podrá expresar la situación operativa resultante.

Sin embargo, para la reconstrucción histórica deberá poder conocerse:

* qué hechos justificaron el Estado;
* cuándo se produjo el cierre;
* y qué Resultado existió.

Un valor actual de Estado no deberá sustituir el histórico funcional.

---

### 14.18. Información insuficiente

Cuando un intento de cierre haya quedado pendiente por falta de información y dicha circunstancia tenga relevancia histórica deberá poder conservarse suficiente trazabilidad.

No deberá reconstruirse posteriormente como si el cierre hubiera sido válido desde el primer intento.

No deberá reconstruirse como información insuficiente la ausencia de datos que no resultaban exigibles por corresponder a una funcionalidad no aplicable.

---

### 14.19. Incoherencias

Cuando existan incoherencias que impidan el cierre deberá conservarse la información necesaria para:

* identificarlas;
* conocer el contexto;
* resolverlas en el proceso correspondiente;
* y diferenciar el intento de la formalización posterior.

La resolución no deberá borrar silenciosamente la situación anterior cuando resulte históricamente relevante.

---

### 14.20. Situación económica

Cuando la situación económica haya sido consultada por existir una regla específica deberá conservarse en su propio ámbito.

Los Pagos o ajustes posteriores no deberán reinterpretar automáticamente el cierre.

Del mismo modo, el cierre no deberá modificar retrospectivamente los hechos económicos.

---

### 14.21. Autorización

Cuando una operación de cierre requiera autorización deberá poder conocerse, cuando corresponda, que la actuación se realizó dentro de un contexto autorizado.

Sin embargo, la reconstrucción de la autorización deberá permanecer en `PRC-016`.

`PRC-017` deberá conservar su propio significado funcional.

---

### 14.22. Usuario actor

Cuando exista Usuario actor deberá poder identificarse quién realizó la actuación de cierre.

El cambio posterior de:

* Usuario;
* Persona;
* Rol;
* Permiso;
* o asignación de seguridad

no deberá modificar retrospectivamente quién realizó la actuación.

---

### 14.23. Normativa histórica

Cuando Normativa haya influido materialmente en las condiciones del Acta deberá poder determinarse qué contexto normativo resultaba aplicable.

Los cambios normativos posteriores no deberán reinterpretar automáticamente el cierre.

---

### 14.24. Configuracion histórica

Cuando valores de Configuracion hayan determinado condiciones del Acta deberá conservarse suficiente información para interpretarlos históricamente.

Cuando la Configuracion haya determinado además la habilitación o no aplicabilidad de una funcionalidad deberá poder conocerse, cuando resulte necesario para interpretar el cierre:

* qué funcionalidad estaba afectada;
* si resultaba aplicable;
* qué condiciones dependían de dicha aplicabilidad;
* qué actividades eran exigibles;
* y qué información debía existir.

`RN-CFG-002` establece que los cambios posteriores no deberán impedir conocer las condiciones que resultaban aplicables cuando el hecho se produjo.

`RN-CFG-008` deberá mantener diferenciada la no aplicabilidad de una funcionalidad de una condición aplicable incumplida.

Los cambios posteriores de Configuracion no deberán:

* crear retrospectivamente actividades pendientes;
* convertir una condición no aplicable en incumplida;
* eliminar hechos producidos cuando la funcionalidad resultaba aplicable;
* ni reinterpretar el cierre histórico.

---

### 14.25. Plantilla histórica

Cuando una Plantilla haya servido como base para crear el Acta deberá conservarse suficiente contexto para diferenciar:

* valores propuestos originalmente;
* condiciones concretas finalmente aplicadas;
* y cambios posteriores de la propia Plantilla.

La modificación de la Plantilla no deberá modificar automáticamente las Actas ya creadas.

---

### 14.26. Correcciones posteriores

Cuando posteriormente sea necesario corregir información relacionada con un Acta cerrada deberá conservarse la trazabilidad suficiente para no reescribir silenciosamente el cierre histórico.

La documentación activa no define todavía un mecanismo formal de reapertura.

Por tanto, no deberá inferirse automáticamente:

* reapertura;
* nuevo Estado;
* anulación de cierre;
* ni restauración del recorrido anterior.

---

### 14.27. Auditoria

Auditoria podrá complementar el cierre mediante el registro de:

* acción;
* Usuario actor;
* elemento afectado;
* momento técnico;
* y demás información auditable.

Sin embargo:

**Auditoria no sustituye el histórico funcional del cierre**.

El significado del cierre deberá poder reconstruirse mediante:

* Acta;
* condiciones;
* actividades;
* AlumnoActa;
* Fecha;
* Resultado;
* Estado;
* y demás conceptos del dominio.

---

### 14.28. Principio de trazabilidad

La trazabilidad de `PRC-017` deberá interpretarse conforme al siguiente principio:

**el cierre deberá constituir un hecho final del recorrido general del Acta que pueda interpretarse posteriormente a partir del contexto que realmente existía, sin utilizar los valores actuales ni Auditoria como sustitutos de los hechos históricos.**

Por tanto:

* Titulo actual no sustituye contexto histórico;
* condiciones actuales no sustituyen condiciones aplicadas;
* Plantilla actual no sustituye Acta histórica;
* Configuracion actual no sustituye valores históricos;
* planificación actual no sustituye planificación anterior;
* actividad prevista no sustituye actividad desarrollada;
* situación académica actual no reescribe participaciones anteriores;
* Estado actual no sustituye cierre funcional;
* Fecha técnica no sustituye Fecha de cierre;
* modificación posterior no reescribe silenciosamente el pasado;
* funcionalidad actualmente habilitada no implica que lo estuviera históricamente;
* funcionalidad actualmente deshabilitada no implica que no resultara aplicable al Acta;
* condición no aplicable no debe reconstruirse como incumplida;
* ausencia de información no exigible no debe reconstruirse como insuficiente;
* y Auditoria no sustituye el histórico funcional.

---

## 15. Resultado consolidado del proceso

### 15.1. Recorrido funcional consolidado

`PRC-017` puede representarse inicialmente mediante el siguiente recorrido:

`identificar Acta`

→

`comprobar autorización cuando corresponda`

→

`recuperar contexto histórico del Acta`

→

`determinar la aplicabilidad histórica de funcionalidades configurables cuando resulte necesario`

→

`identificar Titulo y condiciones concretas`

→

`distinguir condiciones aplicables, no aplicables y pendientes`

→

`identificar actividades previstas`

→

`identificar actividades desarrolladas`

→

`identificar actividades no desarrolladas, sustituidas o modificadas cuando resulte relevante`

→

`comprobar coherencia entre planificación y recorrido real`

→

`identificar AlumnoActa`

→

`obtener situaciones académicas individuales cuando sean necesarias`

→

`respetar traslados, cambios de titulación y recorridos individuales`

→

`identificar Resultados relevantes`

→

`identificar Fechas funcionales`

→

`determinar si el recorrido general ha finalizado`

→

`comprobar que pueden determinarse las actividades desarrolladas`

→

`comprobar que pueden determinarse las condiciones aplicadas`

→

`detectar información insuficiente`

→

`detectar incoherencias`

→

`consultar otros ámbitos únicamente cuando una regla específica lo requiera`

→

`determinar si el Acta resulta funcionalmente cerrable`

→

`formalizar el cierre`

→

`conservar Fecha funcional`

→

`actualizar Estado cuando corresponda`

→

`conservar Resultado`

→

`conservar contexto histórico`

→

`proporcionar información de cierre a procesos asociados`.

---

### 15.2. Resultado funcional

El resultado de `PRC-017` constituye:

**la formalización trazable de la finalización del recorrido general de un Acta, sustentada en las actividades realmente desarrolladas y las condiciones efectivamente aplicadas, manteniendo independientes los recorridos y situaciones académicas de cada AlumnoActa.**

---

### 15.3. Resultado de cierre válido

Cuando el Acta resulte cerrable deberá poder determinarse:

* Acta;
* Titulo;
* actividades desarrolladas;
* condiciones aplicadas;
* Fecha funcional de cierre;
* Estado cuando corresponda;
* Resultado;
* Usuario actor cuando corresponda;
* y contexto histórico necesario.

El cierre deberá representar el final general del recorrido del Acta.

---

### 15.4. Resultado sin obtención general del Titulo

El cierre no deberá implicar:

* que todos los `AlumnoActa` hayan obtenido el Titulo;
* que todos hayan satisfecho las mismas condiciones;
* que todos hayan completado idéntico recorrido;
* ni que todos compartan la misma situación académica final.

Esta independencia forma parte expresa de `RN-ACT-008`.

---

### 15.5. Resultado sobre actividades

El cierre deberá permitir conocer qué actividades fueron desarrolladas.

Cuando resulte relevante también deberá poder distinguirse cuáles:

* no se desarrollaron;
* fueron canceladas;
* fueron sustituidas;
* o fueron modificadas.

No deberá convertirse la planificación original en una representación falsa del recorrido real.

---

### 15.6. Resultado sobre condiciones

El cierre deberá permitir determinar qué condiciones resultaron aplicadas.

Cuando corresponda deberá permitir distinguir:

* condiciones aplicables satisfechas;
* condiciones aplicables no satisfechas;
* condiciones no aplicables;
* e información insuficiente para determinar su situación.

Los cambios posteriores sobre las fuentes de esas condiciones no deberán alterar automáticamente la interpretación del Acta.

Una condición no aplicable no deberá reinterpretarse como incumplida.

---

### 15.7. Resultado individual de AlumnoActa

Cada `AlumnoActa` deberá conservar su propia situación académica.

`PRC-017` no deberá producir una situación académica colectiva que sustituya las individuales.

---

### 15.8. Resultado de información insuficiente

Cuando no exista contexto suficiente para determinar válidamente el cierre, el Resultado deberá reflejar dicha situación.

No deberá considerarse el Acta cerrada.

La información faltante deberá resolverse mediante el proceso responsable.

La ausencia de información no exigible por corresponder a una funcionalidad no aplicable no deberá producir este Resultado.

---

### 15.9. Resultado de incoherencia

Cuando exista una incoherencia que impida interpretar correctamente el recorrido, el cierre no deberá formalizarse hasta que pueda resolverse conforme al dominio.

La corrección no deberá consistir en alterar arbitrariamente los hechos históricos.

---

### 15.10. Resultado de falta de autorización

Cuando el Acta sea funcionalmente cerrable pero el Usuario no esté autorizado, dicho Usuario no deberá poder formalizar el cierre.

La posibilidad funcional del Acta deberá mantenerse independiente de la autorización del actor concreto.

---

### 15.11. Resultado económico

El cierre no deberá generar automáticamente:

* Pago;
* satisfacción de ObligacionEconomica;
* ajuste;
* devolución;
* compensación;
* ni ApunteContable.

Cuando exista una consecuencia económica específica deberá gestionarse mediante `PRC-015`.

Cuando la gestión económica interna no resultara aplicable a la Empresa, su inexistencia no deberá interpretarse por sí sola como condición económica pendiente de cierre.

---

### 15.12. Resultado de seguridad

El cierre no deberá modificar automáticamente:

* UsuarioRol;
* PermisoRol;
* Rol;
* Permiso;
* ni ámbito de seguridad.

Cuando exista una consecuencia de seguridad deberá gestionarse mediante `PRC-016`.

---

### 15.13. Resultado de comunicación

Cuando el cierre origine una necesidad de comunicación deberá proporcionarse el hecho correspondiente a `PRC-014`.

La comunicación deberá mantenerse diferenciada del cierre.

---

### 15.14. Resultado frente a emisión del Titulo

`PRC-017` no deberá emitir automáticamente el Titulo.

La obtención individual deberá depender de la situación académica y de las condiciones aplicables a cada `AlumnoActa`.

---

### 15.15. Modificación posterior

Una modificación posterior al cierre deberá respetar el contexto histórico consolidado.

No deberá reescribirse silenciosamente:

* Fecha;
* actividades;
* condiciones;
* Resultados;
* ni situación histórica.

Si posteriormente se define formalmente una capacidad de reapertura deberá documentarse de manera explícita y propagarse al dominio, requisitos y procesos correspondientes.

---

### 15.16. Granularidad

La definición detallada de `PRC-017` confirma que:

* determinación del fin del recorrido general;
* identificación de actividades desarrolladas;
* identificación de condiciones aplicadas;
* comprobación de información suficiente;
* formalización de cierre;
* Fecha funcional;
* Resultado;
* Estado;
* y conservación histórica

forman un único núcleo funcional coherente.

Las situaciones académicas individuales, economía, seguridad, planificación, acreditación y comunicaciones permanecen en procesos especializados.

Por tanto:

**no se identifica una frontera funcional que justifique dividir `PRC-017` en varios procesos independientes.**

Tampoco se identifica actualmente fundamento suficiente para crear dentro de él un subproceso formal de reapertura.

---

### 15.17. Principio de resultado consolidado

El resultado consolidado de `PRC-017` deberá interpretarse conforme al siguiente principio:

**el Acta queda cerrada cuando puede determinarse válidamente que ha finalizado su recorrido general y se conserva contexto suficiente para conocer qué actividades fueron desarrolladas y qué condiciones resultaron aplicadas, sin alterar los recorridos individuales ni sustituir los procesos que produjeron dichos hechos.**

Por tanto:

* preparar no equivale a cerrar;
* planificar no equivale a realizar;
* actividad prevista no equivale a actividad desarrollada;
* situación académica individual no equivale a cierre general;
* AlumnoActa incompleto no impide automáticamente el cierre;
* cierre no implica obtención general del Titulo;
* Estado no sustituye el cierre funcional;
* Fecha técnica no sustituye Fecha funcional;
* Resultado académico no equivale a Resultado de cierre;
* situación económica no constituye condición universal de cierre;
* autorización no sustituye posibilidad funcional;
* comunicación no equivale a cierre;
* modificación posterior no equivale a reapertura;
* condición no aplicable no equivale a condición incumplida;
* actividad no exigible no equivale a actividad pendiente;
* información no exigible no equivale a información insuficiente;
* Configuracion posterior no modifica la aplicabilidad histórica;
* habilitación funcional no equivale a autorización;
* y Auditoria no sustituye el histórico funcional.

---

## 16. Referencias

### 16.1. Documentos de procesos

* [PRC-000 — Marco y Catálogo de Procesos](PRC-000-Marco-y-Catalogo-de-Procesos.md).
* [PRC-001 — Gestionar las condiciones de un Titulo](PRC-001-Gestionar-las-Condiciones-de-un-Titulo.md).
* [PRC-002 — Crear y preparar un Acta](PRC-002-Crear-y-Preparar-un-Acta.md).
* [PRC-003 — Incorporar un Alumno a un Acta](PRC-003-Incorporar-un-Alumno-a-un-Acta.md).
* [PRC-004 — Gestionar la realización de una Practica](PRC-004-Gestionar-la-Realizacion-de-una-Practica.md).
* [PRC-005 — Reconocer antecedentes académicos](PRC-005-Reconocer-Antecedentes-Academicos.md).
* [PRC-006 — Gestionar la participación en una convocatoria de Examen](PRC-006-Gestionar-la-Participacion-en-una-Convocatoria-de-Examen.md).
* [PRC-007 — Determinar la Situación Académica de un AlumnoActa](PRC-007-Determinar-la-Situacion-Academica-de-un-AlumnoActa.md).
* [PRC-008 — Trasladar un Alumno entre Actas](PRC-008-Trasladar-un-Alumno-entre-Actas.md).
* [PRC-009 — Gestionar un cambio de titulación](PRC-009-Gestionar-un-Cambio-de-Titulacion.md).
* [PRC-010 — Planificar y reprogramar una actividad](PRC-010-Planificar-y-Reprogramar-una-Actividad.md).
* [PRC-011 — Asignar recursos a una actividad](PRC-011-Asignar-Recursos-a-una-Actividad.md).
* [PRC-012 — Gestionar un Desplazamiento](PRC-012-Gestionar-un-Desplazamiento.md).
* [PRC-013 — Acreditar un requisito mediante evidencia](PRC-013-Acreditar-un-Requisito-Mediante-Evidencia.md).
* [PRC-014 — Gestionar una comunicación](PRC-014-Gestionar-una-Comunicacion.md).
* [PRC-015 — Gestionar obligaciones económicas y Pagos](PRC-015-Gestionar-Obligaciones-Economicas-y-Pagos.md).
* [PRC-016 — Gestionar asignaciones de seguridad](PRC-016-Gestionar-Asignaciones-de-Seguridad.md).

Todos estos archivos existen actualmente dentro de `documentacion/04-procesos/`.

---

### 16.2. Dominio

* [DOM-000 — Mapa del dominio](../02-dominio/DOM-000-Mapa-Dominio.md).
* [DOM-001 — Glosario del dominio](../02-dominio/DOM-001-Glosario-Dominio.md).
* [DOM-002 — Reglas de negocio del dominio](../02-dominio/DOM-002-Reglas-Negocio-Dominio.md).
* [DOM-003 — Modelo conceptual del dominio](../02-dominio/DOM-003-Modelo-Conceptual-Dominio.md).

Los cuatro documentos constituyen actualmente los artefactos activos de `documentacion/02-dominio/`.

---

### 16.3. Requisitos funcionales

* [RF-000 — Marco y Catálogo de Requisitos Funcionales](../03-requisitos/RF-000-Marco-y-Catalogo-de-Requisitos-Funcionales.md).

Requisitos funcionales directos de `PRC-017` definidos en `RF-000`:

* `RF-ACT-006 — Cerrar un Acta conservando su contexto funcional`;
* `RF-CAL-001 — Representar los hechos temporales funcionales mediante Fecha`;
* `RF-CAL-006 — Conservar la multiplicidad y el histórico de Fechas`;
* `RF-AUD-001 — Conservar el significado histórico independientemente de Auditoria`.

Requisitos funcionales contextuales especialmente relacionados:

* `RF-ACT-002`;
* `RF-ACT-003`;
* `RF-ALU-006`;
* `RF-SEG-001`;
* `RF-AUD-002`;
* `RF-CFG-004 — Resolver la disponibilidad de funcionalidades configurables para una Empresa`.

La trazabilidad funcional directa y contextual de `PRC-017` queda desarrollada en la sección 11.

`RF-000` constituye actualmente el documento real que contiene el catálogo de requisitos funcionales.

---

### 16.4. Reglas de negocio

* [DOM-002 — Reglas de negocio del dominio](../02-dominio/DOM-002-Reglas-Negocio-Dominio.md).

Reglas de negocio directas de `PRC-017`:

* `RN-ACT-008`;
* `RN-ACT-003`;
* `RN-CAL-001`;
* `RN-CAL-002`;
* `RN-CAL-009`;
* `RN-CAL-010`;
* `RN-CAL-011`;
* `RN-CAL-012`;
* `RN-CAL-014`;
* `RN-CAL-015`;
* `RN-AUD-001`;
* `RN-AUD-002`.

Reglas de negocio contextuales especialmente relacionadas:

* `RN-ACT-002`;
* `RN-ACT-006`;
* `RN-ACT-007`;
* `RN-ALU-001`;
* `RN-ALU-002`;
* `RN-ALU-003`;
* `RN-ALU-012`;
* `RN-SEG-001`;
* `RN-CFG-002`;
* `RN-CFG-008`;
* `RN-AUD-003`.

La trazabilidad de las reglas directas y contextuales aplicables a `PRC-017` queda desarrollada en la sección 12.

---


**Ajuste terminológico 2026-10-14:** se adopta «elemento asociado» y, para procesos que utilizan información o Resultados, «proceso asociado». Cambio editorial compatible; identidad, comportamiento, autorización, multiplicidades y estados documentales conservados.
