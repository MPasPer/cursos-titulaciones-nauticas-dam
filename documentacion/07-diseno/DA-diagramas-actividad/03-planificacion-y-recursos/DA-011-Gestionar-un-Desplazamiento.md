# DA-011 — Gestionar un Desplazamiento

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-011 — Gestionar un Desplazamiento.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | Gestionar un Desplazamiento |
| **Identificador** | `DA-011` |
| **Versión** | 0.1 |
| **Estado** | En revisión |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-09-22 |
| **Última revisión** | 2026-09-23 |
| **Descripción** | Representa mediante UML Activity Diagram el recorrido funcional por el que un Gestor gestiona un Desplazamiento funcionalmente relevante, diferenciando previsión y realización efectiva y conservando contexto, incidencias, histórico y Resultado. |
| **Documentos relacionados** | `DA-000`, `CU-012`, `PRC-012`, `CU-010`, `CU-011`, `PRC-010`, `PRC-011`, `RF-000`, `DOM-000`, `DOM-001`, `DOM-002`, `DOM-003`, `NOM-001`, `NOM-002`, `NOM-004`, `ARQ-000` |
| **Dependencias** | Comportamiento funcional definido por `CU-012 — Gestionar un Desplazamiento` y `PRC-012 — Gestionar un Desplazamiento`, junto con RF, RN y conceptos de dominio vigentes aplicables |
| **Palabras clave** | Desplazamiento, Gestor, origen, destino, Persona, Recurso, Fecha, previsión, realización, incidencia, histórico, trazabilidad, Resultado |

---

## Índice

2. [Propósito](#2-propósito)
3. [Justificación del Activity Diagram](#3-justificación-del-activity-diagram)
4. [Nivel de representación](#4-nivel-de-representación)
5. [Fuentes y trazabilidad](#5-fuentes-y-trazabilidad)
6. [Particiones](#6-particiones)
7. [Decisiones estructurales del recorrido](#7-decisiones-estructurales-del-recorrido)
8. [Resultados funcionales representados](#8-resultados-funcionales-representados)
9. [Estructura funcional propuesta](#9-estructura-funcional-propuesta)
10. [Elementos UML previstos](#10-elementos-uml-previstos)
11. [Criterios de representación](#11-criterios-de-representación)
12. [Correspondencia con la materialización UML](#12-correspondencia-con-la-materialización-uml)
13. [Estado de revisión](#13-estado-de-revisión)
14. [Guía específica de implementación](#14-guía-específica-de-implementación)
15. [Revisión formal conforme a DA-000](#15-revisión-formal-conforme-a-da-000)

---

## 2. Propósito

`DA-011` representa gráficamente el recorrido funcional mediante el que el `Gestor` gestiona un Desplazamiento funcionalmente relevante desde la identificación de la necesidad de traslado hasta la determinación de su Resultado, manteniendo diferenciadas la previsión y la realización efectiva.

El diagrama deberá permitir observar con claridad:

* determinación de la relevancia funcional del movimiento;
* identificación del contexto y, cuando exista, de la actividad causante;
* determinación de origen y destino;
* identificación de Personas, funciones, recursos y demás elementos participantes;
* utilización de asignaciones existentes sin absorber `CU-011`;
* comprobación de compatibilidades y demás condiciones aplicables;
* tratamiento temporal y coordinación con planificación sin absorber `CU-010`;
* conservación de un Desplazamiento en preparación cuando falte información todavía determinable;
* validación y conservación de la previsión;
* modificación, reprogramación o cancelación antes del inicio;
* registro del comienzo y de los hechos efectivos;
* incidencias, realización parcial e interrupción;
* diferenciación entre previsión y realización efectiva;
* conservación del histórico funcional;
* identificación de dependencias afectadas;
* y determinación del Resultado alcanzado.

El Activity Diagram no será una transcripción uno a uno de `CU-012` ni de `PRC-012`.

---

## 3. Justificación del Activity Diagram

La necesidad de `DA-011` fue evaluada positivamente en `CU-012`.

El comportamiento contiene decisiones, alternativas, retornos y convergencias cuyo significado resulta más claro mediante Activity Diagram:

* movimiento con relevancia funcional frente a movimiento que no constituye Desplazamiento;
* información suficiente frente a Desplazamiento todavía en preparación;
* previsión frente a realización efectiva;
* modificación o reprogramación frente a continuidad de la previsión;
* cancelación antes del inicio;
* comienzo efectivo frente a ausencia de comienzo;
* incidencia durante el traslado;
* realización completa, parcial, interrupción o imposibilidad;
* y revisión de dependencias sin absorber los procesos responsables.

Por tanto:

**existencia de DA-011 = justificada.**

---

## 4. Nivel de representación

### 4.1. Nivel

`DA-011` se mantendrá en:

**nivel funcional o conceptual.**

### 4.2. Exclusiones técnicas

No deberán incorporarse controladores, servicios, repositorios, endpoints, tablas, modelos Eloquent, clases Java, componentes Android, consultas SQL, transacciones ni decisiones de persistencia no definidas.

### 4.3. Significado de los elementos

Las `Action`, `Decision Node`, `Merge Node`, `Activity Final` y `Activity Partition` representan comportamiento y responsabilidad funcional.

Su existencia no implica automáticamente clase, método, componente, servicio, tabla ni estructura de persistencia futura.

---

## 5. Fuentes y trazabilidad

### 5.1. Fuente principal

`CU-012 — Gestionar un Desplazamiento`.

### 5.2. Proceso principal

`PRC-012 — Gestionar un Desplazamiento`.

### 5.3. Fuentes complementarias

Se contrastarán cuando corresponda:

* `DOM-000` a `DOM-003`;
* `RF-000`;
* las 13 RN directas identificadas por `CU-012`;
* los 6 RF directos identificados por `CU-012`;
* `PRC-010` y `CU-010` para la frontera con planificación;
* `PRC-011` y `CU-011` para la frontera con asignación;
* procesos responsables de comunicaciones, seguridad, documentación y demás ámbitos contextuales cuando resulten aplicables;
* `DA-000`;
* `NOM-001`;
* `NOM-002`;
* `ARQ-000`.

Los DA anteriores se utilizarán únicamente como precedentes de representación cuando su patrón sea pertinente, sin trasladar automáticamente su estructura.

---

## 6. Particiones

Se establecen inicialmente dos `Activity Partition`.

### 6.1. `Gestor`

**Responsabilidad**

Representa las intervenciones externas que corresponden al Gestor: iniciar la gestión, aportar o confirmar contexto organizativo, adoptar decisiones entre alternativas válidas, confirmar la actuación que corresponda y registrar o confirmar hechos efectivos e incidencias.

**Documentation exacta**

> Representa la responsabilidad funcional externa del Gestor durante la gestión de un Desplazamiento: inicia la actuación, aporta o confirma el contexto organizativo que le corresponde, adopta decisiones dentro de su ámbito autorizado y registra o confirma hechos efectivos e incidencias relevantes, sin asumir las comprobaciones internas del Sistema ni adquirir autorización universal.

### 6.2. `Sistema`

**Responsabilidad**

Representa la identificación del contexto, las comprobaciones y determinaciones funcionales, la conservación diferenciada de previsión y realización, el histórico y la obtención del Resultado.

**Documentation exacta**

> Representa la responsabilidad del Sistema de identificar el contexto y la relevancia funcional del traslado, determinar y comprobar las condiciones aplicables, conservar diferenciadas la previsión y la realización efectiva, mantener el histórico funcional, identificar dependencias afectadas y determinar el Resultado del Desplazamiento.

No se crean particiones para Persona, Alumno, Instructor, Buque, Vehiculo, Remolque, Recurso, Fecha, EventoCalendario, Documento, Normativa, Configuracion ni Auditoria únicamente porque intervengan como conceptos del dominio.

---

## 7. Decisiones estructurales del recorrido

### 7.1. Relevancia funcional

El recorrido deberá decidir expresamente si la necesidad de movimiento posee relevancia suficiente para representarse como Desplazamiento.

Un movimiento sin relevancia funcional finaliza sin crear artificialmente un hecho logístico.

### 7.2. Suficiencia para continuar

La falta de información todavía determinable no equivale automáticamente a error.

Cuando exista una necesidad válida pero no puedan determinarse todavía todos los datos exigibles, el Desplazamiento podrá conservarse en preparación sin inventar información.

### 7.3. Previsión y realización

Deberán permanecer diferenciadas:

**previsión del Desplazamiento**

y

**realización efectiva del Desplazamiento**.

El comienzo efectivo, los participantes, recursos, Fechas, origen o destino efectivos no sobrescribirán la previsión cuando esta conserve significado histórico.

### 7.4. Planificación

`DA-011` podrá utilizar o coordinar información de planificación, pero no asumirá la responsabilidad completa de `CU-010`/`PRC-010`.

Una reprogramación no modificará automáticamente el Desplazamiento: deberá determinarse su efecto real.

### 7.5. Asignación y utilización

`DA-011` podrá utilizar asignaciones válidas, pero no asumirá la responsabilidad completa de `CU-011`/`PRC-011`.

**Recurso asignado ≠ Recurso efectivamente utilizado.**

### 7.6. Modificación y cancelación

Antes del inicio deberá poder determinarse si la previsión se mantiene, modifica, reprograma, invalida o cancela.

La cancelación antes del comienzo no deberá representarse como fallo técnico ni como realización efectiva.

### 7.7. Incidencias durante la realización

Una incidencia podrá conducir a continuar, modificar condiciones, sustituir elementos mediante el proceso responsable, reprogramar, interrumpir, cancelar cuando funcionalmente proceda o determinar otra actuación.

Los hechos ya producidos deberán conservarse.

### 7.8. Histórico

Los cambios posteriores no deberán reescribir el Desplazamiento histórico.

`Auditoria` no sustituye el histórico funcional.

### 7.9. Concurrencia

No se identifica inicialmente concurrencia funcional obligatoria.

Por tanto:

**Fork = no previsto inicialmente.**

**Join = no previsto inicialmente.**

---

## 8. Resultados funcionales representados

Se establecen inicialmente los siguientes Resultados principales:

### 8.1. `Movimiento sin Desplazamiento`

El movimiento carece de relevancia funcional suficiente para conservarse como Desplazamiento.

### 8.2. `Desplazamiento en preparación`

Existe una necesidad funcional válida, pero todavía falta información determinable necesaria para avanzar sin inventar hechos.

### 8.3. `Desplazamiento previsto`

El traslado dispone de una previsión funcional suficientemente determinada y conservada, pero todavía no constituye realización efectiva.

### 8.4. `Desplazamiento cancelado`

La previsión se cancela antes de producirse realización efectiva.

### 8.5. `Desplazamiento realizado`

El traslado se completa y se conservan los hechos efectivos relevantes.

### 8.6. `Desplazamiento parcialmente realizado`

El traslado comienza pero no alcanza completamente el Resultado previsto.

### 8.7. `Desplazamiento interrumpido`

El traslado iniciado se detiene y debe conservarse la situación efectivamente alcanzada.

### 8.8. `Desplazamiento imposible`

No existe una alternativa funcional válida para realizar el traslado en las condiciones evaluadas.

Estos finales representan Resultados funcionales y no simples terminaciones técnicas del flujo.

---

## 9. Estructura funcional propuesta

### 9.1. Inicio y relevancia

`Initial Node`
→ en `Gestor`: `Solicitar gestión de una necesidad de traslado`
→ en `Sistema`: `Identificar necesidad y contexto disponible`
→ `¿El movimiento posee relevancia funcional?`

Ramas:

* `[no]` → `Informar que no corresponde gestionar un Desplazamiento` → final `Movimiento sin Desplazamiento`;
* `[sí]` → `Identificar actividad causante cuando exista`.

### 9.2. Contexto del Desplazamiento

`Identificar actividad causante cuando exista`
→ en `Gestor`: `Aportar o confirmar contexto organizativo`
→ en `Sistema`: `Determinar origen`
→ `Determinar destino`
→ `Identificar Personas, recursos y demás elementos`
→ `Determinar funciones previstas cuando resulten relevantes`
→ `Utilizar asignaciones válidas cuando correspondan`
→ `Determinar combinación prevista de recursos`
→ `Comprobar compatibilidades aplicables`
→ `Determinar Fechas, duración y periodo de compromiso`
→ `Utilizar o coordinar contexto de planificación cuando corresponda`
→ `Comprobar Documentos, vigencias, autorizaciones funcionales y restricciones aplicables`.

### 9.3. Suficiencia y preparación

Después de las comprobaciones:

`¿Existen condiciones suficientes para avanzar?`

* `[no, información todavía determinable]` → `Conservar información conocida sin inventar datos` → final `Desplazamiento en preparación`;
* `[no, imposibilidad funcional]` → `Conservar causa funcional conocida` → `Identificar dependencias afectadas` → final `Desplazamiento imposible`;
* `[sí]` → en `Gestor`: `Confirmar actuación organizativa`.

### 9.4. Conservación de la previsión

`Confirmar actuación organizativa`
→ en `Sistema`: `Conservar previsión funcional del Desplazamiento`
→ `¿Debe modificarse, reprogramarse o cancelarse antes del inicio?`

Ramas:

* `[modificar]` → `Determinar efecto real del cambio` → `Revisar condiciones afectadas` → volver a la comprobación de suficiencia;
* `[reprogramar]` → `Revisar efecto de la planificación sobre el Desplazamiento` → `Revisar condiciones afectadas` → volver a la comprobación de suficiencia;
* `[cancelar]` → `Conservar cancelación y contexto previo relevante` → `Identificar dependencias afectadas` → final `Desplazamiento cancelado`;
* `[continuar]` → `¿Ha comenzado el traslado?`.

### 9.5. Previsión todavía no iniciada

Desde `¿Ha comenzado el traslado?`:

* `[no]` → `Mantener previsión diferenciada de realización` → final `Desplazamiento previsto`;
* `[sí]` → en `Gestor`: `Registrar o confirmar inicio efectivo`.

### 9.6. Realización efectiva

`Registrar o confirmar inicio efectivo`
→ en `Sistema`: `Conservar inicio efectivo sin sustituir la previsión`
→ en `Gestor`: `Aportar cambios, incidencias o hechos efectivos relevantes`
→ en `Sistema`: `Conservar origen, destino, Fechas, Personas, funciones y recursos efectivos`
→ `¿Se ha producido una incidencia relevante?`

Ramas:

* `[no]` → `Determinar situación efectiva del traslado`;
* `[sí]` → `Determinar efecto funcional de la incidencia` → `¿Puede continuar el traslado?`.

Desde `¿Puede continuar el traslado?`:

* `[sí]` → `Aplicar o coordinar la actuación responsable necesaria` → volver a `Aportar cambios, incidencias o hechos efectivos relevantes`;
* `[no]` → `Conservar situación alcanzada y causa de interrupción` → `Identificar dependencias afectadas` → final `Desplazamiento interrumpido`.

### 9.7. Determinación del Resultado efectivo

`Determinar situación efectiva del traslado`
→ `¿Qué Resultado efectivo se ha alcanzado?`

* `[realizado]` → `Conservar realización completa`;
* `[parcial]` → `Conservar hechos realizados y elementos no completados`;
* `[interrumpido]` → `Conservar situación alcanzada y causa de interrupción`;
* `[imposible tras el inicio]` → `Conservar hechos producidos y causa de imposibilidad`.

Las cuatro ramas convergen conceptualmente en:

`Conservar histórico funcional de previsión, modificaciones y realización`
→ `Identificar dependencias que deban revisarse`
→ `Informar al Gestor del Resultado alcanzado`
→ `¿Qué Resultado efectivo debe cerrarse?`

Desde este `Decision Node`, el cierre se dirige mediante guardas al `Activity Final` correspondiente:

* `[realizado]` → `Desplazamiento realizado`;
* `[parcial]` → `Desplazamiento parcialmente realizado`;
* `[interrumpido]` → `Desplazamiento interrumpido`;
* `[imposible tras el inicio]` → `Desplazamiento imposible`.

La decisión final no recalcula el Resultado. Conserva, después del corredor común de histórico, dependencias e información al Gestor, la identidad del Resultado que ya había sido determinada anteriormente y evita múltiples salidas directas desde una `Action`.

---

## 10. Elementos UML previstos

### 10.1. Activity Diagram

**Nombre exacto**

`DA-011 — Gestionar un Desplazamiento`

**Documentation exacta**

> Representa el recorrido funcional mediante el que el Gestor gestiona un Desplazamiento funcionalmente relevante y el Sistema determina su contexto, origen, destino, Personas, recursos, condiciones y previsión, conserva diferenciada la realización efectiva, trata modificaciones, cancelaciones, incidencias e interrupciones, mantiene el histórico funcional e identifica el Resultado alcanzado sin confundir Desplazamiento con planificación ni asignación de recursos.

### 10.2. Nodo inicial

**Elemento UML:** Initial Node.  
**Partición:** `Gestor`.

**Documentation exacta**

> Indica el inicio del recorrido funcional de gestión de una necesidad de traslado que debe evaluarse para determinar si constituye un Desplazamiento funcionalmente relevante.

### 10.3. Finales

Los `Activity Final` utilizarán como nombres visibles:

* `Movimiento sin Desplazamiento`;
* `Desplazamiento en preparación`;
* `Desplazamiento previsto`;
* `Desplazamiento cancelado`;
* `Desplazamiento realizado`;
* `Desplazamiento parcialmente realizado`;
* `Desplazamiento interrumpido`;
* `Desplazamiento imposible`.

Cada final deberá conservar el significado establecido en §8.

---

## 11. Criterios de representación

### 11.1. Decisions y Merge Nodes

Cada `Decision Node` expresará una pregunta funcional real.

Los `Merge Node` se utilizarán exclusivamente para convergencias alternativas y reutilización de recorridos comunes. No sustituirán a `Join Node`.

### 11.2. Fork y Join

No se utilizarán inicialmente `Fork Node` ni `Join Node`, al no existir concurrencia funcional obligatoria identificada.

### 11.3. Object Nodes

No se crearán automáticamente Object Nodes para Desplazamiento, Persona, Recurso, Buque, Vehiculo, Remolque, Fecha, EventoCalendario, Documento, Normativa, Configuracion o Auditoria.

### 11.4. Guardas

Las guardas deberán expresar significado funcional. Se utilizarán formulaciones como:

* `[sí]` / `[no]`;
* `[modificar]`;
* `[reprogramar]`;
* `[cancelar]`;
* `[continuar]`;
* `[información todavía determinable]`;
* `[imposibilidad funcional]`;
* `[realizado]`;
* `[parcial]`;
* `[interrumpido]`;
* `[imposible tras el inicio]`.

Cuando una guarda específica mejore la interpretación se preferirá a una formulación genérica.

### 11.5. Fronteras

La representación deberá conservar inequívocamente:

* planificación ≠ Desplazamiento;
* asignación ≠ Desplazamiento;
* Recurso previsto ≠ Recurso utilizado;
* Persona prevista ≠ participante efectivo;
* Fecha prevista ≠ Fecha efectiva;
* Estado ≠ Resultado;
* Auditoria ≠ histórico funcional.

---

## 12. Correspondencia con la materialización UML

`DA-011` dispone ya de representación material completa en Visual Paradigm 17, revisada visualmente y contrastada estructuralmente mediante el XMI `fav(8).xmi`.

La cadena de autoridad será:

`CU-012 / PRC-012 y fuentes responsables`
→
`DA-011 — fuente canónica`
→
`DA-011-Implementacion-Visual-Paradigm.md — guía específica`
→
`Activity Diagram materializado`
→
`XMI / imágenes — evidencias de contraste`.

La representación material se utiliza como evidencia de contraste y no altera la autoridad de la fuente canónica.

---

## 13. Estado de revisión

### 13.1. Estado actual

`DA-011 — Gestionar un Desplazamiento`

se encuentra en:

**Versión 1.0 — Consolidado.**

La fase `0.1 — En revisión` quedó superada tras completar `DS-011` y la revisión global y transversal de la unidad.

### 13.2. Decisiones iniciales establecidas

* existencia del DA justificada;
* fuente principal `CU-012`;
* proceso principal `PRC-012`;
* nivel funcional o conceptual;
* actor funcional principal `Gestor`;
* dos particiones: `Gestor | Sistema`;
* movimiento ≠ Desplazamiento;
* planificación ≠ Desplazamiento;
* asignación ≠ Desplazamiento;
* previsión ≠ realización efectiva;
* Recurso previsto ≠ Recurso utilizado;
* Persona prevista ≠ participante efectivo;
* Fecha prevista ≠ Fecha efectiva;
* histórico funcional ≠ `Auditoria`;
* ausencia inicial de concurrencia obligatoria;
* y ocho Resultados funcionales principales.

### 13.3. Revisión material completada

Para el paso a `En revisión` se han contrastado conjuntamente:

* estructura funcional completa;
* granularidad de acciones y decisiones;
* necesidad y posición de Merge Nodes;
* recorridos de preparación, modificación, reprogramación y cancelación;
* tratamiento de incidencias durante la realización;
* diferenciación visual entre previsión y hechos efectivos;
* terminaciones funcionales;
* trazabilidad con `CU-012`, `PRC-012`, RN, RF y dominio;
* y suficiencia de la guía específica para construir el diagrama sin introducir decisiones semánticas nuevas.

---

## 14. Guía específica de implementación

La construcción material de este Activity Diagram se documenta separadamente en:

`DA-011-Implementacion-Visual-Paradigm.md` (referencia de trabajo: `../../../implementacion/visual-paradigm/diagramas-actividad/DA-011-Implementacion-Visual-Paradigm.md`)

`DA-011` conserva la definición canónica del flujo, acciones, decisiones, guardas, convergencias, particiones, Resultados, trazabilidad y `Documentation`.

La guía específica y `NOM-004` conservan el procedimiento concreto de creación, disposición, revisión visual, XMI y exportaciones.

---

## 15. Revisión formal conforme a DA-000

### 15.1. Método de aplicación

Se ha realizado la revisión formal completa de `DA-011` contra los **43 criterios de calidad vigentes** definidos en §19 de `DA-000 — Marco de diagramas de actividad`.

La comprobación combina:

* el presente documento canónico;
* la guía `DA-011-Implementacion-Visual-Paradigm.md`;
* la representación material final revisada en Visual Paradigm 17;
* el JPG final aportado para revisión visual;
* la exportación XMI `fav(8).xmi`;
* `CU-012 — Gestionar un Desplazamiento`;
* `PRC-012 — Gestionar un Desplazamiento`;
* las fronteras vigentes con planificación y asignación;
* RF, RN y dominio referenciados por las fuentes responsables;
* `DA-000`, `NOM-001`, `NOM-002`, `NOM-004` y `ARQ-000`;
* y el inventario vigente de la familia DA.

El XMI se utiliza como contraste estructural complementario y no como fuente funcional independiente.

### 15.2. Justificación, fuentes y nivel — criterios 1–10

1. **Satisfecho.** La combinación de relevancia funcional, preparación progresiva, previsión, modificación, reprogramación, cancelación, realización, incidencias, Resultados e histórico justifica el Activity Diagram.
2. **Satisfecho.** La fuente principal está identificada como `CU-012`.
3. **Satisfecho.** Se identifican `PRC-012`, RF, RN, dominio y procesos fronterizos relevantes.
4. **Satisfecho.** Los DA anteriores se utilizan únicamente como precedentes de representación y no como autoridad funcional.
5. **Satisfecho.** El nivel está declarado como funcional o conceptual.
6. **Satisfecho.** El nivel es coherente con la madurez de las fuentes y no anticipa diseño técnico.
7. **Satisfecho.** Las Actions expresan responsabilidades funcionales reconocibles.
8. **Satisfecho.** La granularidad permite comprender el recorrido sin transformar uno a uno `CU-012` o `PRC-012`.
9. **Satisfecho.** Las acciones relevantes disponen de `Documentation` suficiente.
10. **Satisfecho.** La guía de implementación sitúa la `Documentation` junto al elemento que debe materializarse.

**Resultado — criterios 1–10 = 10/10 satisfechos.**

### 15.3. Decisiones, guardas y convergencias — criterios 11–20

11. **Satisfecho.** Las decisiones representan condiciones funcionales reales: relevancia, suficiencia, cambio previo, comienzo, incidencia, continuidad y Resultado.
12. **Satisfecho.** Las decisiones derivan de `CU-012`, `PRC-012` y sus fronteras responsables.
13. **Satisfecho.** Las guardas son semánticas y comprensibles.
14. **Satisfecho.** No se utilizan identificadores auxiliares artificiales en la representación.
15. **Satisfecho.** Las alternativas relevantes están representadas, incluidas preparación, imposibilidad, cancelación, previsión, interrupción y los Resultados efectivos.
16. **Satisfecho.** Los `Merge Node` se utilizan para converger alternativas de modificación/reprogramación y de Resultado efectivo.
17. **Satisfecho.** No se han introducido `Fork Node` ni `Join Node`, al no existir concurrencia funcional obligatoria.
18. **Satisfecho.** Las convergencias permanecen diferenciadas de cualquier sincronización.
19. **Satisfecho.** No se anticipan mecanismos técnicos de concurrencia.
20. **Satisfecho.** Las particiones `Gestor` y `Sistema` aportan claridad sobre la responsabilidad de cada actuación.

**Resultado — criterios 11–20 = 10/10 satisfechos.**

### 15.4. Responsabilidades, excepciones y Resultados — criterios 21–30

21. **Satisfecho.** Las particiones no se interpretan como clases, servicios o componentes.
22. **Satisfecho.** `Gestor` conserva la identidad funcional ya establecida.
23. **Satisfecho.** No se inventan actores, clases, servicios ni componentes.
24. **Satisfecho.** Preparación insuficiente, imposibilidad e incidencias significativas disponen de recorridos explícitos.
25. **Satisfecho.** La cancelación previa al inicio se mantiene diferenciada de fallo e imposibilidad.
26. **Satisfecho.** La interrupción posterior al inicio se diferencia de la finalización ordinaria.
27. **Satisfecho.** Los Resultados funcionales pueden derivarse inequívocamente del recorrido. El `Decision Node` final conserva la identidad del Resultado después del corredor común.
28. **Satisfecho.** La previsión y el intento de traslado no se interpretan automáticamente como realización satisfactoria.
29. **Satisfecho.** Previsión, modificación y realización efectiva permanecen diferenciadas.
30. **Satisfecho.** Histórico, dependencias y demás responsabilidades transversales no reinterpretan el Resultado previamente determinado.

**Resultado — criterios 21–30 = 10/10 satisfechos.**

### 15.5. Trazabilidad, implementación y revisión material — criterios 31–40

31. **Satisfecho.** No aparecen controladores, servicios, persistencia, endpoints ni otros mecanismos técnicos incompatibles con el nivel.
32. **Satisfecho.** La trazabilidad con `CU-012`, `PRC-012`, RF, RN, dominio, planificación y asignación es suficiente.
33. **Satisfecho.** La guía específica proporciona tipo UML, nombre, partición, origen, destino, guardas y `Documentation` junto a cada elemento.
34. **Satisfecho.** La construcción se realizó progresivamente por bloques amplios A–C, D y E.
35. **Satisfecho.** La revisión visual final permite seguir los recorridos sin ambigüedades relevantes.
36. **Satisfecho.** El comportamiento necesario está representado estructuralmente y no se delega en notas UML.
37. **Satisfecho.** `fav(8).xmi` se ha utilizado como comprobación estructural complementaria.
38. **Satisfecho.** El contraste XMI se ha realizado conjuntamente con la revisión visual del JPG.
39. **Satisfecho.** La fuente canónica y la representación material expresan el mismo comportamiento, incluida la separación entre determinación del Resultado y encaminamiento al Activity Final correspondiente.
40. **Satisfecho.** La materialización y el XMI permanecen trazables a `DA-011`; el XMI confirma, entre otros elementos, el `Decision Node` `¿Qué Resultado efectivo debe cerrarse?` y los Activity Final correspondientes.

**Resultado — criterios 31–40 = 10/10 satisfechos.**

### 15.6. Claridad, identidad e inventario — criterios 41–43

41. **Satisfecho.** El diagrama aporta claridad adicional al hacer visibles decisiones, retornos, convergencias, terminaciones tempranas, bucle de incidencia y conservación de la identidad del Resultado.
42. **Satisfecho.** El identificador `DA-011` y el nombre `Gestionar un Desplazamiento` permiten localizar de forma estable documento y representación.
43. **Satisfecho.** El `../README.md` de la familia DA incorpora `DA-011` al inventario con estado `En revisión`.

**Resultado — criterios 41–43 = 3/3 satisfechos.**

### 15.7. Resultado formal de la revisión

Resultado acumulado:

* criterios 1–10: **10/10 satisfechos**;
* criterios 11–20: **10/10 satisfechos**;
* criterios 21–30: **10/10 satisfechos**;
* criterios 31–40: **10/10 satisfechos**;
* criterios 41–43: **3/3 satisfechos**.

Por tanto:

**criterios evaluados formalmente = 43/43.**

**criterios satisfechos = 43.**

**criterios que requieren corrección = 0.**

**criterios no aplicables = 0.**

**revisión formal conforme a DA-000 = satisfactoria.**

La superación de esta revisión formal deja `DA-011` estabilizado en **Versión 0.1 — En revisión**. La evaluación independiente posterior conforme a `DS-000` ha determinado que la colaboración temporal aporta valor adicional suficiente y ha dado lugar a `DS-011 — Gestionar un Desplazamiento`.

La condición que mantenía `DA-011` en revisión ha quedado satisfecha: `DS-011` ha sido construido, revisado y consolidado y se ha completado la revisión global y transversal de la unidad `CU-012 ↔ DA-011 ↔ DS-011`.

El contraste final con `CU-012`, `PRC-012`, `DOM-002`, `RF-000`, RN vigentes, `DA-000`, `NOM-001`, `NOM-002`, `NOM-004` y `ARQ-000` confirma que no existen contradicciones funcionales, UML o materiales bloqueantes ni propagaciones correctivas pendientes.

Por tanto:

**revisión formal conforme a DA-000 = 43/43 criterios satisfechos.**

**revisión material = satisfactoria.**

**revisión transversal final = satisfactoria.**

**`DA-011 — Gestionar un Desplazamiento` queda establecido como Versión 1.0 — Consolidado.**

**Fin de DA-011 — Versión 1.0 — Consolidado.**

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
