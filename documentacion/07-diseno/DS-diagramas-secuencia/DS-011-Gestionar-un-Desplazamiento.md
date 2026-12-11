# DS-011 — Gestionar un Desplazamiento

[Imagen del diagrama](<../imagenes/diagramas-secuencia/DS-011 — Gestionar un Desplazamiento.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| ----------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Documento** | Gestionar un Desplazamiento |
| **Identificador** | `DS-011` |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-09-23 |
| **Última revisión** | 2026-09-24 |
| **Descripción** | Representa la colaboración temporal necesaria para gestionar un Desplazamiento, diferenciando coordinación del traslado, planificación, recursos, condiciones, dependencias e histórico funcional. |
| **Documentos relacionados** | `DS-000`, `CU-012`, `DA-011`, `PRC-012`, `CU-010`, `CU-011`, `PRC-010`, `PRC-011`, `NOM-001`, `NOM-002`, `NOM-004`, `ARQ-000` |
| **Dependencias** | Comportamiento funcional definido por `CU-012`, `PRC-012` y `DA-011`, junto con RF, RN y dominio vigentes aplicables |
| **Palabras clave** | Desplazamiento, Gestor, interacción, planificación, recursos, condiciones, incidencias, histórico, dependencias, Resultado |

---

## Índice

1. [Propósito](#1-propósito)
2. [Justificación del Sequence Diagram](#2-justificación-del-sequence-diagram)
3. [Nivel y fuentes](#3-nivel-y-fuentes)
4. [Fronteras de la interacción](#4-fronteras-de-la-interacción)
5. [Participantes](#5-participantes)
6. [Orden temporal de alto nivel](#6-orden-temporal-de-alto-nivel)
7. [Catálogo inicial de mensajes](#7-catálogo-inicial-de-mensajes)
8. [Alternativas y Combined Fragments](#8-alternativas-y-combined-fragments)
9. [Resultados](#9-resultados)
10. [Criterios de representación](#10-criterios-de-representación)
11. [Correspondencia con la materialización UML](#11-correspondencia-con-la-materialización-uml)
12. [Estado de revisión](#12-estado-de-revisión)
13. [Guía específica de implementación](#13-guía-específica-de-implementación)

---

## 1. Propósito

`DS-011` representa la colaboración temporal entre el `Gestor` y las responsabilidades conceptuales necesarias para gestionar un Desplazamiento funcionalmente relevante desde su identificación y preparación hasta la conservación de su Resultado e histórico.

No reproduce mecánicamente `DA-011`. El Activity Diagram conserva la perspectiva de flujo, decisiones, retornos y terminaciones; `DS-011` expresa quién solicita, aporta, comprueba, conserva o informa cada aspecto cuando existe colaboración temporal relevante.

---

## 2. Justificación del Sequence Diagram

La evaluación definitiva conforme a §5 de `DS-000`, realizada después de estabilizar `DA-011`, determina que existe valor adicional suficiente para crear un Sequence Diagram.

La interacción exige distinguir temporalmente:

* intervención del `Gestor`;
* coordinación funcional del Desplazamiento;
* contexto de planificación sin absorber `CU-010`/`PRC-010`;
* asignaciones y condiciones de recursos sin absorber `CU-011`/`PRC-011`;
* comprobaciones propias del Desplazamiento;
* identificación de dependencias afectadas;
* conservación del histórico funcional;
* y devolución del Resultado al `Gestor`.

Estas responsabilidades producen solicitudes y respuestas encadenadas cuyo orden aporta información que `CU-012`, `PRC-012` y `DA-011` no expresan con la misma precisión temporal.

Por tanto:

**necesidad de Sequence Diagram = justificada.**

**identificador = `DS-011 — Gestionar un Desplazamiento`.**

---

## 3. Nivel y fuentes

### 3.1. Nivel

**Conceptual o de análisis.**

No se introducirán controladores, servicios, repositorios, endpoints, tablas, modelos Eloquent, componentes Android, clases Java ni mecanismos de persistencia.

### 3.2. Fuentes responsables

Fuente principal:

`CU-012 — Gestionar un Desplazamiento`.

Proceso principal:

`PRC-012 — Gestionar un Desplazamiento`.

Fuente gráfica complementaria:

`DA-011 — Gestionar un Desplazamiento`.

Fuentes contextuales: `CU-010`/`PRC-010`, `CU-011`/`PRC-011`, RF, RN, dominio vigente, `DS-000`, `NOM-001`, `NOM-002` y `ARQ-000`.

---

## 4. Fronteras de la interacción

Deberán conservarse expresamente:

**planificación ≠ Desplazamiento.**

**asignación ≠ Desplazamiento.**

**Recurso previsto ≠ Recurso utilizado.**

**Persona prevista ≠ participante efectivo.**

**Fecha prevista ≠ Fecha efectiva.**

**previsión ≠ realización efectiva.**

**Estado ≠ Resultado.**

**Auditoria ≠ histórico funcional.**

Las responsabilidades contextuales aportan información o reciben referencias para revisión, pero `DS-011` no ejecuta íntegramente sus procesos especializados.

---

## 5. Participantes

Se establecen inicialmente siete lifelines.

### 5.1. `Gestor`

Actor UML canónico reutilizado.

**Documentation exacta**

> Representa al actor funcional que inicia la gestión del Desplazamiento, aporta o confirma el contexto que le corresponde, adopta decisiones dentro de su ámbito autorizado, registra o confirma hechos e incidencias y recibe el Resultado funcional alcanzado.

### 5.2. `Gestión del Desplazamiento`

Responsabilidad conceptual coordinadora.

**Documentation exacta**

> Coordina funcionalmente la gestión del Desplazamiento, integra contexto, condiciones, previsión y hechos efectivos, mantiene las fronteras con procesos especializados y determina el Resultado sin anticipar una solución técnica de implementación.

### 5.3. `Planificación y contexto temporal`

Responsabilidad conceptual contextual.

**Documentation exacta**

> Aporta el contexto temporal y de planificación aplicable al Desplazamiento y permite identificar efectos de reprogramación sin absorber la responsabilidad propia de planificación ni modificar automáticamente hechos del traslado.

### 5.4. `Asignación y condiciones de recursos`

Responsabilidad conceptual contextual.

**Documentation exacta**

> Aporta las asignaciones, disponibilidad, compatibilidad y demás condiciones de recursos que resulten relevantes para el Desplazamiento, manteniendo diferenciadas asignación y utilización efectiva.

### 5.5. `Condiciones del Desplazamiento`

Responsabilidad conceptual propia del traslado.

**Documentation exacta**

> Determina las condiciones funcionales propias del Desplazamiento que deben cumplirse o valorarse para preparar, prever, iniciar, continuar o cerrar el traslado, sin convertir una condición pendiente en un hecho inventado.

### 5.6. `Dependencias del Desplazamiento`

Responsabilidad conceptual de frontera.

**Documentation exacta**

> Identifica procesos, elementos o contextos que deban revisarse como consecuencia de cambios, cancelación, incidencias o Resultado del Desplazamiento, sin ejecutar automáticamente las actuaciones de los procesos responsables.

### 5.7. `Histórico funcional`

Responsabilidad conceptual de conservación.

**Documentation exacta**

> Conserva la evolución funcional necesaria para relacionar previsión, modificaciones, reprogramaciones, hechos efectivos, incidencias y Resultado del Desplazamiento sin sustituir dicho histórico por Auditoria técnica.

No se crearán lifelines para Persona, Alumno, Instructor, Buque, Vehiculo, Remolque, Fecha, EventoCalendario, Documento, Normativa, Configuracion o Auditoria únicamente porque intervengan como información o conceptos del dominio.

---

## 6. Orden temporal de alto nivel

La interacción seguirá conceptualmente:

1. solicitud de gestión;
2. determinación de relevancia funcional;
3. obtención o confirmación de contexto;
4. consulta del contexto temporal;
5. consulta de asignaciones y condiciones de recursos;
6. valoración de condiciones propias del Desplazamiento;
7. preparación o conservación de previsión;
8. tratamiento de modificación, reprogramación o cancelación antes del inicio;
9. confirmación del comienzo efectivo;
10. aportación y conservación de hechos e incidencias;
11. determinación del Resultado efectivo;
12. conservación del histórico;
13. identificación de dependencias afectadas;
14. información del Resultado al `Gestor`.

El orden podrá representarse mediante Combined Fragments cuando una alternativa cambie realmente la secuencia, repetición o terminación.

---

## 7. Catálogo inicial de mensajes

### 7.1. M01 — `Solicitar gestión del Desplazamiento`
`Gestor` → `Gestión del Desplazamiento`

> Solicita gestionar una necesidad de traslado cuyo significado funcional debe determinarse, sin asumir anticipadamente que todo movimiento constituye un Desplazamiento.

### 7.2. M02 — `Determinar relevancia funcional del movimiento`
Self-message de `Gestión del Desplazamiento`.

> Determina si la necesidad de movimiento posee relevancia funcional suficiente para tratarse como Desplazamiento.

### 7.3. M03/R03 — `Solicitar contexto del Desplazamiento` / `Aportar contexto del Desplazamiento`
`Gestión del Desplazamiento` ↔ `Gestor`

> Solicita al Gestor el contexto organizativo que deba aportar o confirmar para interpretar el traslado.

> Aporta o confirma el contexto conocido por el Gestor sin inventar información todavía no determinable.

### 7.4. M04/R04 — `Solicitar contexto temporal aplicable` / `Contexto temporal aportado`
`Gestión del Desplazamiento` ↔ `Planificación y contexto temporal`

> Solicita la previsión temporal y los efectos de planificación relevantes para el traslado sin ejecutar dentro de esta interacción el proceso completo de planificación.

> Devuelve el contexto temporal aplicable manteniendo diferenciadas planificación y realización efectiva.

### 7.5. M05/R05 — `Solicitar asignaciones y condiciones de recursos` / `Asignaciones y condiciones aportadas`
`Gestión del Desplazamiento` ↔ `Asignación y condiciones de recursos`

> Solicita las asignaciones, disponibilidad, compatibilidad y condiciones de recursos necesarias para interpretar la previsión del Desplazamiento.

> Devuelve las condiciones relevantes sin convertir asignación en utilización efectiva.

### 7.6. M06/R06 — `Solicitar valoración de condiciones del Desplazamiento` / `Condiciones del Desplazamiento valoradas`
`Gestión del Desplazamiento` ↔ `Condiciones del Desplazamiento`

> Solicita valorar las condiciones funcionales propias necesarias para preparar, prever o continuar el Desplazamiento.

> Devuelve la valoración aplicable, diferenciando información todavía determinable de imposibilidad funcional.

### 7.7. M07 — `Conservar previsión del Desplazamiento`
Self-message de `Gestión del Desplazamiento`.

> Conserva la previsión suficientemente determinada manteniéndola diferenciada de la realización efectiva posterior.

### 7.8. M08/R08 — `Solicitar decisión previa al inicio` / `Aportar decisión previa al inicio`
`Gestión del Desplazamiento` ↔ `Gestor`

> Solicita al Gestor la decisión que corresponda cuando la previsión pueda mantenerse, modificarse, reprogramarse o cancelarse dentro de su ámbito autorizado.

> Aporta la decisión aplicable sin reinterpretar hechos efectivos ya consolidados.

### 7.9. M09 — `Revisar efecto de modificación o reprogramación`
Self-message de `Gestión del Desplazamiento`.

> Revisa el efecto real de una modificación o reprogramación y devuelve la previsión a las comprobaciones necesarias sin aplicar automáticamente el cambio procedente de otro proceso.

### 7.10. M10/R10 — `Solicitar confirmación de inicio efectivo` / `Confirmar inicio efectivo`
`Gestión del Desplazamiento` ↔ `Gestor`

> Solicita confirmar si el traslado ha comenzado efectivamente.

> Confirma el inicio efectivo cuando éste se ha producido, sin convertir la mera previsión en realización.

### 7.11. M11/R11 — `Solicitar hechos e incidencias efectivos` / `Aportar hechos e incidencias efectivos`
`Gestión del Desplazamiento` ↔ `Gestor`

> Solicita los cambios, hechos e incidencias relevantes conocidos durante la realización.

> Aporta los hechos e incidencias conocidos para su conservación funcional.

### 7.12. M12 — `Conservar hechos efectivos`
Self-message de `Gestión del Desplazamiento`.

> Conserva origen, destino, Fechas, Personas, funciones y recursos efectivos manteniéndolos diferenciados de sus equivalentes previstos.

### 7.13. M13/R13 — `Solicitar valoración de continuidad` / `Continuidad valorada`
`Gestión del Desplazamiento` ↔ `Condiciones del Desplazamiento`

> Solicita valorar el efecto funcional de una incidencia y si el traslado puede continuar.

> Devuelve la valoración de continuidad sin borrar los hechos ya producidos.

### 7.14. M14 — `Determinar Resultado efectivo`
Self-message de `Gestión del Desplazamiento`.

> Determina el Resultado funcional a partir de los hechos realmente producidos, diferenciando realización completa, parcial, interrupción e imposibilidad posterior al inicio.

### 7.15. M15/R15 — `Solicitar conservación del histórico funcional` / `Histórico funcional conservado`
`Gestión del Desplazamiento` ↔ `Histórico funcional`

> Solicita conservar la relación entre previsión, modificaciones, reprogramaciones, hechos efectivos, incidencias y Resultado.

> Confirma la conservación suficiente del histórico funcional sin sustituirlo por Auditoria técnica.

### 7.16. M16/R16 — `Solicitar dependencias a revisar` / `Dependencias a revisar identificadas`
`Gestión del Desplazamiento` ↔ `Dependencias del Desplazamiento`

> Solicita identificar las dependencias afectadas por el Resultado o por una terminación relevante del Desplazamiento.

> Devuelve las dependencias que deberán quedar identificadas para revisión por sus procesos responsables.

### 7.17. M17 — Información del Resultado del Desplazamiento

Después de determinar el Resultado efectivo, conservar el histórico funcional e identificar las dependencias que deban revisarse, `Gestión del Desplazamiento` informa al `Gestor` del **único Resultado funcional previamente determinado**.

La responsabilidad conceptual M17 se materializa mediante uno de los siguientes mensajes mutuamente excluyentes, conservando la identidad del Resultado a través del corredor común de histórico y dependencias.

#### 7.17.1. M17a — `Informar Desplazamiento realizado`

`Gestión del Desplazamiento` → `Gestor`

> Informa al Gestor de que el Desplazamiento se ha realizado completamente conforme a los hechos efectivos conservados, manteniendo disponible su evolución funcional.

#### 7.17.2. M17b — `Informar Desplazamiento parcialmente realizado`

`Gestión del Desplazamiento` → `Gestor`

> Informa al Gestor de que el Desplazamiento se ha realizado solo parcialmente, conservando tanto los hechos producidos como los elementos no completados y su contexto funcional.

#### 7.17.3. M17c — `Informar Desplazamiento interrumpido`

`Gestión del Desplazamiento` → `Gestor`

> Informa al Gestor de que un Desplazamiento ya iniciado ha quedado interrumpido, conservando la situación alcanzada, la causa conocida y las dependencias que deban revisarse.

#### 7.17.4. M17d — `Informar Desplazamiento imposible tras el inicio`

`Gestión del Desplazamiento` → `Gestor`

> Informa al Gestor de que, después de haberse iniciado el traslado, una imposibilidad funcional impide completarlo, conservando los hechos producidos y la causa conocida sin reescribir la previsión ni la realización anterior.

M17a, M17b, M17c y M17d son **materializaciones alternativas de la misma responsabilidad conceptual de información M17**. No constituyen cuatro mensajes consecutivos de un mismo recorrido.

En cada ejecución deberá emitirse exclusivamente el mensaje correspondiente al Resultado efectivo previamente determinado.

---

## 8. Alternativas y Combined Fragments

La estructura deberá contemplar, sin transformar uno a uno los Decision Nodes de `DA-011`:

* `break — Movimiento sin Desplazamiento`;
* `alt — Suficiencia de condiciones`, diferenciando condiciones suficientes, información todavía determinable e imposibilidad funcional;
* `alt — Actuación previa al inicio`, diferenciando continuar, modificar, reprogramar y cancelar;
* `break — Desplazamiento cancelado`;
* `alt — Inicio del Desplazamiento`, diferenciando previsión todavía no realizada e inicio efectivo confirmado;
* `loop — Continuación tras incidencia`, únicamente mientras existan nuevos hechos o actuaciones que deban reevaluarse y el traslado pueda continuar;
* `alt — Resultado efectivo`, con los operandos `[realizado]`, `[parcial]`, `[interrumpido]` e `[imposible tras el inicio]`;
* corredor común posterior de conservación del histórico funcional e identificación de dependencias afectadas;
* `alt — Información del Resultado efectivo`, que conserva la alternativa determinada anteriormente y permite informar exclusivamente el Resultado correspondiente mediante M17a, M17b, M17c o M17d.

`Resultado efectivo` e `Información del Resultado efectivo` representan responsabilidades temporales diferentes:

* `Resultado efectivo` determina qué Resultado funcional se ha alcanzado a partir de los hechos efectivos;
* después se ejecuta el corredor común de histórico y dependencias;
* `Información del Resultado efectivo` conserva la identidad del Resultado ya determinado y selecciona exclusivamente el mensaje final que debe recibir el `Gestor`.

La existencia del corredor común no autoriza a perder la alternativa previamente determinada ni a representar M17a, M17b, M17c y M17d como mensajes consecutivos.

Los nombres de grupos y frames serán descriptivos; no se utilizarán etiquetas genéricas `Fn`.

Los `break` se reservarán para terminaciones reales de la interacción. `opt`, `alt` y `loop` se utilizarán únicamente cuando modifiquen de forma relevante el orden temporal.

---

## 9. Resultados

La interacción deberá poder informar, según el recorrido aplicable:

1. `Movimiento sin Desplazamiento`;
2. `Desplazamiento en preparación`;
3. `Desplazamiento previsto`;
4. `Desplazamiento cancelado`;
5. `Desplazamiento realizado`;
6. `Desplazamiento parcialmente realizado`;
7. `Desplazamiento interrumpido`;
8. `Desplazamiento imposible`.

Cuando exista inicio efectivo, la secuencia de cierre será conceptualmente:

`determinar Resultado efectivo`
→ `conservar histórico funcional`
→ `identificar dependencias a revisar`
→ `informar exclusivamente el Resultado efectivo previamente determinado`.

La información al `Gestor` no sustituye la conservación funcional del Resultado.

El corredor común de histórico y dependencias no modifica el Resultado previamente determinado y no convierte sus alternativas en una secuencia de mensajes finales.

---

## 10. Criterios de representación

* `Gestor` se reutilizará como Actor UML canónico.
* Las seis lifelines restantes representan responsabilidades conceptuales, no clases o servicios.
* Los mensajes se nombrarán por significado funcional.
* Se utilizarán replies cuando exista una solicitud y una respuesta conceptual diferenciadas.
* Los self-messages expresarán coordinación o determinación interna únicamente cuando no exista otra responsabilidad participante que deba intervenir.
* Los Combined Fragments no se deducirán automáticamente de los nodos de decisión de `DA-011`.
* No se introducirá una lifeline `Auditoria`.
* No se introducirán lifelines para entidades del dominio por mera presencia informativa.
* La planificación y la asignación se consultarán como responsabilidades contextuales sin absorber sus procesos.
* La realización efectiva conservará la previsión con significado histórico.
* El Resultado deberá permanecer interpretable después de cualquier corredor común de histórico y dependencias.
* `Resultado efectivo` determinará la alternativa funcional alcanzada antes del corredor común.
* El corredor común de histórico y dependencias no duplicará artificialmente sus mensajes dentro de cada alternativa de Resultado.
* `Información del Resultado efectivo` recuperará la alternativa ya determinada exclusivamente para seleccionar el mensaje final correspondiente.
* M17a, M17b, M17c y M17d serán mutuamente excluyentes; nunca se representarán como cuatro mensajes consecutivos dentro del mismo recorrido.
* La estructura UML deberá hacer visible que únicamente uno de los mensajes finales alcanza al `Gestor` en cada recorrido.

---

## 11. Correspondencia con la materialización UML

Cadena de autoridad:

`CU-012 / PRC-012 y fuentes responsables`
→ `DS-011 — fuente canónica`
→ `DS-011-Implementacion-Visual-Paradigm.md — guía específica`
→ `Sequence Diagram materializado`
→ `XMI / imágenes — evidencias de contraste`.

El XMI y las exportaciones no constituirán fuentes funcionales independientes.

---

## 12. Estado de revisión

La revisión formal de `DS-011` se ha completado conjuntamente sobre la fuente canónica, la guía específica de implementación, la representación visual y el XMI exportado desde Visual Paradigm 17.

Se ha comprobado que:

* existen exactamente siete participantes y corresponden a las responsabilidades previstas;
* existen exactamente ocho Combined Fragments, con los operadores, operandos, guardas y anidamientos definidos;
* `Movimiento sin Desplazamiento` y `Suficiencia de condiciones` permanecen en el nivel principal;
* `Actuación previa al inicio`, `Desplazamiento cancelado`, `Inicio del Desplazamiento`, `Continuación tras incidencia`, `Resultado efectivo` e `Información del Resultado efectivo` conservan la jerarquía prevista;
* los mensajes, replies y self-messages mantienen su responsabilidad y ubicación estructural;
* M17a, M17b, M17c y M17d permanecen como alternativas mutuamente excluyentes de una misma responsabilidad conceptual M17;
* el corredor común de histórico funcional y dependencias permanece situado entre la determinación del Resultado efectivo y su información final;
* planificación, asignación, realización efectiva, histórico funcional y Auditoria permanecen conceptualmente diferenciados;
* los participantes, Combined Fragments y mensajes materializados conservan `Documentation`;
* la revisión visual del JPG es satisfactoria;
* y el contraste XMI confirma participantes, mensajes, Combined Fragments, operadores, operandos, guardas y anidamiento sin discrepancias estructurales bloqueantes.

Resultado:

**revisión global = satisfactoria.**

**revisión visual = satisfactoria.**

**contraste XMI = satisfactorio.**

**correspondencia DS-011 ↔ guía de implementación ↔ Visual Paradigm/XMI = satisfactoria.**

**cuestiones funcionales bloqueantes = 0.**

**cuestiones UML o materiales bloqueantes = 0.**

**residuos documentales bloqueantes = 0.**

Por tanto:

**`DS-011 — Gestionar un Desplazamiento` queda establecido como Versión 1.0 — Consolidado.**

La consolidación no convierte el documento ni su representación UML en inmutables. Cualquier evolución posterior deberá revisar las fuentes y representaciones realmente afectadas y mantener la correspondencia entre la fuente canónica, la guía específica y la materialización Visual Paradigm/XMI.

---

## 13. Guía específica de implementación

La construcción material se documenta separadamente en:

`documentacion/implementacion/visual-paradigm/diagramas-secuencia/DS-011-Implementacion-Visual-Paradigm.md`

**Fin de DS-011 — Versión 1.0 — Consolidado.**

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
