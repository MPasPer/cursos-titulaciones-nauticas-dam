# DS-009 — Planificar y reprogramar una actividad

[Imagen del diagrama](<../imagenes/diagramas-secuencia/DS-009 — Planificar y reprogramar una actividad.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | Planificar y reprogramar una actividad |
| **Identificador** | `DS-009` |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Fecha de creación** | 2026-09-19 |
| **Última revisión** | 2026-09-22 |
| **Fuente funcional principal** | `CU-010 — Planificar y reprogramar una actividad` |
| **Proceso principal** | `PRC-010 — Planificar y reprogramar una actividad` |
| **Activity Diagram relacionado** | `DA-009 — Planificar y reprogramar una actividad` |
| **Nivel** | Conceptual o de análisis |
| **Herramienta objetivo** | Visual Paradigm 17 |

---

## Índice

1.  [Propósito](#1-propósito)
2.  [Justificación y alcance](#2-justificación-y-alcance)
3.  [Fuentes y trazabilidad](#3-fuentes-y-trazabilidad)
4.  [Nivel de representación](#4-nivel-de-representación)
5.  [Participantes](#5-participantes)
6.  [Interacción principal](#6-interacción-principal)
7.  [Mensajes y replies
    conceptuales](#7-mensajes-y-replies-conceptuales)
8.  [Alternativas y Combined
    Fragments](#8-alternativas-y-combined-fragments)
9.  [Decisiones de modelado](#9-decisiones-de-modelado)
10. [Planificación estructural](#10-planificación-estructural)
11. [Relación con la implementación en Visual Paradigm
    17](#11-relación-con-la-implementación-en-visual-paradigm-17)
12. [Correspondencia con el modelo](#12-correspondencia-con-el-modelo)
13. [Revisión formal de la representación
    material](#13-revisión-formal-de-la-representación-material)
14. [Cuestiones abiertas y estado](#14-cuestiones-abiertas-y-estado)

------------------------------------------------------------------------

## 1. Propósito

`DS-009 — Planificar y reprogramar una actividad` representa la
colaboración temporal entre el `Gestor` y las responsabilidades
conceptuales necesarias para establecer, mantener, reprogramar o
cancelar la planificación temporal de una actividad.

El diagrama complementa a `CU-010` y `DA-009`.

No reproduce mecánicamente el Activity Diagram.

Su aportación específica consiste en hacer visible:

-   quién inicia la interacción;
-   qué responsabilidad coordina la planificación;
-   qué responsabilidades aportan información temporal y de viabilidad;
-   qué solicitudes y Resultados se intercambian;
-   en qué orden se obtiene y contrasta la información;
-   cuándo una condición comprobada por el Sistema permite o impide
    continuar;
-   cuándo corresponde una decisión voluntaria del `Gestor`;
-   cómo se diferencia mantenimiento, planificación inicial,
    reprogramación y cancelación;
-   cómo se conserva la planificación anterior cuando posee relevancia
    histórica;
-   cómo se identifican dependencias sin modificarlas automáticamente;
-   y cómo se conserva la trazabilidad temporal y se informa el
    Resultado.

------------------------------------------------------------------------

## 2. Justificación y alcance

### 2.1. Justificación de existencia

La evaluación independiente realizada en `CU-010` conforme a §5 de
`DS-000` resulta positiva.

`DS-009` aporta información adicional respecto de `DA-009` porque el
flujo de actividad no muestra por sí solo con el mismo grado de
precisión:

-   la colaboración temporal entre responsabilidades;
-   quién solicita información sobre condiciones, disponibilidad,
    compatibilidad o dependencias;
-   qué Resultado devuelve cada responsabilidad;
-   el orden en que dichas aportaciones permiten valorar la viabilidad;
-   la separación entre una condición funcional comprobada y una
    decisión voluntaria del `Gestor`;
-   la conservación temporal de la planificación anterior antes de
    aplicar una reprogramación;
-   la derivación de efectos hacia responsabilidades ajenas sin
    absorberlas;
-   ni el retorno final del Resultado al `Gestor`.

Se mantiene expresamente:

**DA existente ≠ DS automático.**

La existencia de `DS-009` deriva de una evaluación independiente del
valor de la interacción temporal.

### 2.2. Incluido

El diagrama incluirá conceptualmente:

-   inicio de la actuación por el `Gestor`;
-   identificación de la actividad y de su contexto de planificación;
-   recuperación de una planificación anterior cuando exista;
-   solicitud y aportación de condiciones temporales aplicables;
-   comprobación de suficiencia de información;
-   solicitud y aportación de disponibilidad y compatibilidad cuando
    resulten necesarias;
-   identificación de conflictos o restricciones temporales relevantes;
-   presentación de la situación al `Gestor`;
-   decisión de mantener una previsión existente cuando continúe siendo
    viable;
-   decisión de cancelar una planificación existente cuando corresponda;
-   determinación por el `Gestor` de una previsión temporal entre
    alternativas funcionalmente válidas;
-   diferenciación entre planificación inicial y reprogramación;
-   comprobación de que una reprogramación continúa correspondiendo a la
    misma actividad;
-   conservación de la planificación anterior cuando posea relevancia
    histórica;
-   protección de hechos efectivos y Fechas oficiales;
-   identificación de elementos dependientes afectados;
-   conservación de trazabilidad temporal;
-   y comunicación del Resultado al `Gestor`.

### 2.3. Fuera de alcance

No se representará como comportamiento propio de `DS-009`:

-   creación o preparación completa de un Acta;
-   realización efectiva de una Practica;
-   participación individual completa en una convocatoria de Examen;
-   producción de Resultados académicos;
-   asignación funcional completa de recursos;
-   gestión completa de un Desplazamiento;
-   gestión completa de comunicaciones;
-   acreditación de requisitos;
-   reconocimiento de antecedentes;
-   obligaciones económicas o Pagos;
-   cierre de un Acta;
-   mantenimiento de Configuracion;
-   ni mecanismos técnicos de persistencia, servicios, repositorios,
    endpoints o controladores.

### 2.4. Frontera temporal

Se mantendrá:

**planificación ≠ realización efectiva.**

Una Fecha prevista no constituye una Fecha efectiva.

Una reprogramación no sobrescribe hechos efectivos ni Fechas oficiales
cuya responsabilidad pertenezca a otro ámbito.

### 2.5. Frontera con recursos

`DS-009` podrá solicitar información suficiente sobre disponibilidad y
compatibilidad para valorar la viabilidad temporal.

No representará por ello la asignación funcional completa de recursos.

Se mantiene:

**disponibilidad ≠ asignación.**

### 2.6. Frontera con dependencias

La planificación podrá identificar elementos dependientes afectados.

`DS-009` no deberá modificar automáticamente esos elementos cuando su
tratamiento corresponda a otro proceso responsable.

La interacción conservará la referencia suficiente para que puedan ser
revisados posteriormente.

### 2.7. Frontera histórica

La reprogramación y la cancelación deberán conservar información
suficiente para interpretar la evolución temporal.

La responsabilidad de `Trazabilidad` no sustituye a la
planificación ni convierte `Auditoria` en histórico funcional.

Se mantiene:

**histórico funcional ≠ Auditoria.**

------------------------------------------------------------------------

## 3. Fuentes y trazabilidad

### 3.1. Fuente funcional principal

La fuente principal es:

`CU-010 — Planificar y reprogramar una actividad`.

### 3.2. Proceso principal

El proceso responsable es:

`PRC-010 — Planificar y reprogramar una actividad`.

### 3.3. Activity Diagram complementario

Se utiliza como perspectiva gráfica complementaria:

`DA-009 — Planificar y reprogramar una actividad`.

No se aplicará transformación:

`Action → mensaje`

ni:

`Decision Node → Combined Fragment`.

La estructura del Sequence Diagram deberá derivarse del significado
temporal de las interacciones.

### 3.4. Requisitos funcionales relacionados

Se consideran especialmente relacionados:

-   `RF-CAL-001 — Representar los hechos temporales funcionales mediante Fecha`;
-   `RF-CAL-004 — Planificar actividades mediante EventoCalendario`;
-   `RF-CAL-005 — Reprogramar una actividad conservando su contexto`;
-   `RF-CAL-006 — Conservar la multiplicidad y el histórico de Fechas`;
-   `RF-AUD-001`, en el alcance transversal que resulte aplicable;
-   y, de forma condicionada por el contexto, `RF-CAL-002`, `RF-CAL-003`
    y `RF-CAL-007`.

### 3.5. Reglas de negocio relacionadas

Se consideran nucleares para esta interacción:

-   `RN-CAL-005 — Planificación mediante EventoCalendario`;
-   `RN-CAL-006 — Reprogramación sin pérdida histórica`;
-   `RN-CAL-007 — Efectos de la reprogramación`.

También deberán respetarse las reglas temporales, de disponibilidad,
trazabilidad y autorización vigentes que resulten aplicables.

### 3.6. Procesos especializados relacionados

Podrán aportar contexto sin ser absorbidos por `DS-009`:

-   `PRC-002 — Crear y preparar un Acta`;
-   `PRC-004 — Gestionar la realización de una Practica`;
-   `PRC-006 — Gestionar la participación en una convocatoria de Examen`;
-   `PRC-011 — Gestionar la asignación de recursos`;
-   `PRC-012 — Gestionar un Desplazamiento`;
-   `PRC-014 — Gestionar una comunicación`;
-   `PRC-017 — Cerrar un Acta`.

### 3.7. Marcos documentales

La representación se mantiene subordinada a:

-   `DS-000 — Marco de diagramas de secuencia`;
-   `CU-000 — Marco General de Casos de Uso`;
-   `DA-000 — Marco de Diagramas de Actividad`;
-   `NOM-001`;
-   `NOM-002`;
-   `ARQ-000`;
-   y las fuentes de dominio, requisitos y procesos vigentes realmente
    afectadas.

### 3.8. Cadena principal de trazabilidad

`RN-CAL-005 / RN-CAL-006 / RN-CAL-007`

→ `RF-CAL-004 / RF-CAL-005 / RF-CAL-006`

→ `PRC-010`

→ `CU-010`

→ `DA-009`

→ `DS-009`.

La presencia de `DA-009` expresa complementariedad documental y no
generación automática.

### 3.9. Precedentes

Los DS anteriores podrán utilizarse para contrastar convenciones de
representación, mensajes, replies, Combined Fragments, activaciones,
notas y construcción en Visual Paradigm 17.

No se trasladarán automáticamente:

-   participantes;
-   mensajes;
-   fragmentos;
-   guardas;
-   recorridos;
-   ni soluciones estructurales

desde ningún DS anterior.

------------------------------------------------------------------------

## 4. Nivel de representación

### 4.1. Nivel

`DS-009` se mantendrá en:

**nivel conceptual o de análisis**.

### 4.2. Significado de las lifelines

Las lifelines representarán responsabilidades funcionales diferenciadas
cuya colaboración sea necesaria para comprender la planificación.

No representan automáticamente:

-   clases;
-   interfaces técnicas;
-   servicios;
-   controladores;
-   repositorios;
-   tablas;
-   endpoints;
-   componentes;
-   módulos;
-   ni elementos de implementación.

### 4.3. Mensajes

Los mensajes expresarán solicitudes o aportaciones funcionales
significativas.

Los replies se utilizarán cuando una respuesta directa y temporalmente
significativa deba volver a la responsabilidad solicitante.

No se crearán replies únicamente por simetría gráfica.

### 4.4. Combined Fragments

Se utilizarán únicamente cuando expresen de forma útil:

-   alternativas;
-   comportamiento opcional;
-   repetición significativa;
-   o terminación anticipada.

No se creará un Combined Fragment por cada Decision Node de `DA-009`.

### 4.5. Ausencia de concurrencia asumida

La existencia de varias comprobaciones no demuestra concurrencia
temporal real.

No se incorporará `par` salvo que una fuente vigente demuestre que la
simultaneidad posee significado funcional.

------------------------------------------------------------------------

## 5. Participantes

### 5.1. Criterio general de selección

Los participantes deberán representar:

**responsabilidades funcionales diferenciadas que intercambian
solicitudes o Resultados relevantes para comprender la planificación y
reprogramación.**

No se seleccionarán mediante correspondencia mecánica con:

-   entidades del dominio;
-   futuras clases;
-   tablas;
-   Actions de `DA-009`;
-   todos los procesos relacionados;
-   requisitos;
-   reglas;
-   ni conceptos que únicamente transporten información.

La hipótesis inicial derivada de `CU-010` se somete aquí a revisión
documental antes de materializar el diagrama.

### 5.2. P01 --- `Gestor`

**Tipo**

Actor contextual de la Interaction, trazable al Actor UML canónico
`Gestor`.

**Responsabilidad**

Iniciar la planificación o revisión, aportar o confirmar información
cuando corresponda, adoptar las decisiones organizativas que le
competen, determinar la previsión entre alternativas válidas y conocer
el Resultado final.

**Documentation exacta:**

Actor funcional que inicia la planificación o revisión temporal de una
actividad, aporta o confirma la información que le corresponde, adopta
las decisiones organizativas dentro de su autorización efectiva,
determina la previsión entre alternativas funcionalmente válidas y
recibe el Resultado alcanzado.

**Decisión de reutilización**

Se reutilizará el Actor UML canónico `Gestor`.

No se creará un Actor nuevo para DS-009.

### 5.3. P02 --- `Planificación`

**Tipo**

Lifeline conceptual coordinadora.

**Responsabilidad**

Coordinar la interacción necesaria para identificar el contexto,
recuperar la planificación anterior, solicitar las comprobaciones
pertinentes, presentar la situación al `Gestor`, aplicar la actuación
temporal válida y coordinar la conservación del Resultado.

**Documentation exacta:**

Responsabilidad conceptual que coordina la planificación temporal de una
actividad, recupera su contexto y planificación anterior, solicita las
comprobaciones necesarias, presenta al Gestor la situación
interpretable, aplica la actuación temporal funcionalmente válida y
coordina la conservación del Resultado sin representar un servicio,
controlador o clase de implementación.

**Decisión**

Se mantiene como participante independiente porque existe una
responsabilidad coordinadora reconocible que intercambia
mensajes con el actor y con las responsabilidades especializadas.

### 5.4. P03 --- `Condiciones de planificación`

**Tipo**

Lifeline conceptual especializada.

**Responsabilidad**

Determinar y aportar las Fechas, duración, restricciones y condiciones
temporales relevantes para valorar la previsión.

**Documentation exacta:**

Responsabilidad conceptual que determina y aporta las condiciones
temporales relevantes para la planificación, incluyendo Fechas
funcionales, duración, restricciones y condiciones aplicables, sin
convertir Fecha o EventoCalendario en participantes autónomos ni asumir
la decisión organizativa del Gestor.

**Decisión**

Se mantiene provisionalmente separada de `Planificación` porque
aporta información especializada que condiciona temporalmente la
continuación de la interacción.

### 5.5. P04 --- `Disponibilidad y compatibilidad`

**Tipo**

Lifeline conceptual especializada.

**Responsabilidad**

Aportar la valoración necesaria sobre disponibilidad durante el periodo
requerido, compatibilidad y conflictos conocidos de los elementos
relevantes.

**Documentation exacta:**

Responsabilidad conceptual que aporta información sobre disponibilidad,
compatibilidad y conflictos conocidos de los elementos relevantes
durante el periodo necesario, permitiendo valorar la viabilidad temporal
sin realizar por sí misma la asignación funcional de recursos ni
absorber los procesos especializados responsables.

**Decisión**

Se mantiene como responsabilidad candidata única para evitar multiplicar
lifelines por cada clase de recurso, lugar, participante o elemento
logístico.

### 5.6. P05 --- `Dependencias`

**Tipo**

Lifeline conceptual especializada.

**Responsabilidad**

Identificar elementos dependientes afectados por una planificación,
reprogramación o cancelación y devolver las referencias que deban quedar
pendientes de revisión.

**Documentation exacta:**

Responsabilidad conceptual que identifica los elementos dependientes
afectados por una planificación, reprogramación o cancelación y aporta
las referencias necesarias para su revisión posterior por los procesos
responsables, sin modificarlos automáticamente ni absorber su
comportamiento especializado.

**Decisión**

Su presencia deberá conservarse únicamente si durante la planificación
de mensajes se confirma un intercambio funcional relevante. Si solo
constituye una comprobación interna sin intercambio diferenciado, deberá
integrarse en `Planificación`.

### 5.7. P06 --- `Trazabilidad`

**Tipo**

Lifeline conceptual especializada.

**Responsabilidad**

Conservar la evolución temporal interpretable y el Resultado funcional
relevante, manteniendo diferenciados histórico funcional y Auditoria.

**Documentation exacta:**

Responsabilidad conceptual que conserva la evolución temporal necesaria
para interpretar la planificación, reprogramación o cancelación y su
Resultado, manteniendo el histórico funcional diferenciado de la
Auditoria técnica y sin sustituir a los conceptos funcionales que
originan la trazabilidad.

**Decisión**

Se mantiene provisionalmente porque la conservación de la evolución es
una colaboración temporal explícita y transversal en los recorridos que
alcanzan un Resultado interpretable.

### 5.8. Participantes que no se crean automáticamente

No se crearán lifelines independientes para:

-   `Fecha`;
-   `EventoCalendario`;
-   `Recurso`;
-   `Buque`;
-   `Vehiculo`;
-   `Remolque`;
-   `Centro`;
-   `LugarPractica`;
-   `LugarExamen`;
-   `Desplazamiento`;
-   `Recordatorio`;
-   `Notificacion`;
-   `Auditoria`;
-   `Alumno`;
-   `Instructor`;
-   `Usuario`;
-   `Administrador del Sistema`.

Su presencia en las fuentes no demuestra por sí misma una
responsabilidad temporal independiente.

### 5.9. Revisión inicial de participantes

La revisión documental inicial confirma como suficientemente
justificados para continuar:

1.  `Gestor`;
2.  `Planificación`;
3.  `Condiciones de planificación`;
4.  `Disponibilidad y compatibilidad`;
5.  `Trazabilidad`.

`Dependencias` queda **confirmado** como participante independiente. La interacción requiere que `Planificación` solicite expresamente la identificación de elementos dependientes afectados y reciba las referencias que deberán quedar pendientes de revisión por sus procesos responsables. Esa solicitud y su reply poseen significado funcional propio y permiten mantener visible la frontera «identificar ≠ modificar».

Por tanto, la selección documental queda cerrada con seis participantes:

1. `Gestor`;
2. `Planificación`;
3. `Condiciones de planificación`;
4. `Disponibilidad y compatibilidad`;
5. `Dependencias`;
6. `Trazabilidad`.

No se materializará todavía ninguna lifeline en Visual Paradigm 17 hasta estabilizar también mensajes y Combined Fragments.

------------------------------------------------------------------------

## 6. Interacción principal

### 6.1. Eje de interacción

El recorrido conceptual se organiza en cinco bloques funcionales:

1. **inicio y contexto** — el `Gestor` solicita planificar o revisar una actividad y `Planificación` determina su contexto y planificación anterior;
2. **condiciones y viabilidad** — `Planificación` obtiene condiciones de planificación y, cuando existe base suficiente, disponibilidad, compatibilidad y conflictos;
3. **decisión organizativa** — `Planificación` presenta la situación al `Gestor`, que puede mantener, cancelar o determinar una previsión;
4. **aplicación y protección** — `Planificación` aplica la actuación válida, conserva la planificación anterior cuando corresponde y protege hechos efectivos y Fechas oficiales;
5. **dependencias, trazabilidad y Resultado** — se identifican dependencias afectadas, se conserva la evolución funcional y se informa el Resultado.

### 6.2. Resultados terminales

La Interaction deberá distinguir exactamente:

* `Planificación aplicable`;
* `Planificación cancelada`;
* `Planificación pendiente o no establecida`;
* `Cambio derivado como otra actividad`.

No se creará un Resultado adicional para cada causa de imposibilidad o insuficiencia.

---

## 7. Mensajes y replies conceptuales

### 7.1. Criterio

Los mensajes siguientes constituyen la primera planificación documental completa de la interacción.

Los replies se utilizan cuando una responsabilidad consultada devuelve información necesaria para que `Planificación` continúe. Las decisiones internas de coordinación se expresan mediante self-messages cuando aportan significado suficiente.

Los identificadores `Mxx` y `Rxx` son auxiliares documentales y **no forman parte del nombre visible** en Visual Paradigm 17.

### 7.2. M01 — `Solicitar planificación o revisión de una actividad`

**Origen:** `Gestor`  
**Destino:** `Planificación`

**Documentation exacta:**

> Solicita establecer, revisar, mantener, reprogramar o cancelar la planificación de una actividad identificable dentro del contexto funcional y de autorización aplicable.

### 7.3. M02 — `Determinar contexto y planificación anterior`

**Origen:** `Planificación`  
**Destino:** self-message

**Documentation exacta:**

> Identifica la actividad objeto de la actuación, recupera su contexto funcional y determina si existe una planificación anterior relevante para interpretar correctamente el recorrido posterior.

### 7.4. M03/R03 — `Solicitar condiciones de planificación` / `Condiciones de planificación determinadas`

**Origen M03:** `Planificación`  
**Destino M03:** `Condiciones de planificación`

**Documentation exacta M03:**

> Solicita determinar las Fechas funcionales, duración, restricciones y demás condiciones de planificación aplicables a la actividad y al contexto concreto.

**Origen R03:** `Condiciones de planificación`  
**Destino R03:** `Planificación`

**Documentation exacta R03:**

> Devuelve las condiciones de planificación aplicables con información suficiente para distinguir restricciones obligatorias, Fechas protegidas y condiciones que permiten continuar la valoración.

### 7.5. M04 — `Comprobar suficiencia de información`

**Origen:** `Planificación`  
**Destino:** self-message

**Documentation exacta:**

> Comprueba si la actividad, su contexto y las condiciones disponibles proporcionan información suficiente para continuar una planificación funcionalmente interpretable.

### 7.6. M05/R05 — `Solicitar disponibilidad y compatibilidad` / `Disponibilidad y compatibilidad determinadas`

**Origen M05:** `Planificación`  
**Destino M05:** `Disponibilidad y compatibilidad`

**Documentation exacta M05:**

> Solicita valorar la disponibilidad durante el periodo necesario, la compatibilidad y los conflictos conocidos de los elementos relevantes para la planificación, sin solicitar su asignación efectiva.

**Origen R05:** `Disponibilidad y compatibilidad`  
**Destino R05:** `Planificación`

**Documentation exacta R05:**

> Devuelve la información disponible sobre disponibilidad, compatibilidad y conflictos conocidos necesaria para valorar la viabilidad, sin convertir la consulta en asignación funcional de recursos.

### 7.7. M06 — `Determinar situación de planificación`

**Origen:** `Planificación`  
**Destino:** self-message

**Documentation exacta:**

> Integra las condiciones de planificación, la disponibilidad, la compatibilidad y los conflictos o restricciones conocidos para determinar la situación funcional que debe presentarse al Gestor.

### 7.8. M07/R07 — `Presentar situación de planificación` / `Aportar decisión de planificación`

**Origen M07:** `Planificación`  
**Destino M07:** `Gestor`

**Documentation exacta M07:**

> Presenta al Gestor la planificación anterior cuando exista, las condiciones aplicables y la situación de viabilidad suficientemente interpretada para que pueda adoptar la decisión organizativa que le corresponde.

**Origen R07:** `Gestor`  
**Destino R07:** `Planificación`

**Documentation exacta R07:**

> Aporta la decisión organizativa del Gestor de mantener una previsión existente, cancelar la planificación o establecer o modificar una previsión dentro de las alternativas funcionalmente válidas.

### 7.9. M08 — `Determinar previsión propuesta`

**Origen:** `Gestor`  
**Destino:** `Planificación`

**Condición:** cuando la decisión requiera establecer o modificar una previsión.

**Documentation exacta:**

> Determina la previsión que el Gestor desea establecer o modificar entre las alternativas funcionalmente válidas presentadas, sin convertir dicha elección en realización efectiva de la actividad.

### 7.10. M09 — `Comprobar naturaleza del cambio`

**Origen:** `Planificación`  
**Destino:** self-message

**Condición:** cuando exista una planificación anterior que deba modificarse.

**Documentation exacta:**

> Comprueba si la previsión propuesta continúa correspondiendo a la misma actividad y puede tratarse como reprogramación, o si el cambio representa una nueva necesidad que debe derivarse como otra actividad.

### 7.11. M10 — `Comprobar coherencia de la previsión`

**Origen:** `Planificación`  
**Destino:** self-message

**Condición:** cuando deba establecerse o modificarse una previsión.

**Documentation exacta:**

> Comprueba que la previsión determinada resulta coherente con las condiciones, disponibilidad, compatibilidad, restricciones y protecciones funcionales aplicables antes de consolidarla.

### 7.12. M11 — `Conservar planificación anterior`

**Origen:** `Planificación`  
**Destino:** self-message

**Condición:** cuando una reprogramación o cancelación deba preservar una planificación anterior con relevancia histórica.

**Documentation exacta:**

> Conserva la planificación anterior cuando posee relevancia para interpretar la evolución funcional, evitando que la nueva previsión o la cancelación eliminen el contexto histórico necesario.

### 7.13. M12 — `Aplicar actuación de planificación`

**Origen:** `Planificación`  
**Destino:** self-message

**Documentation exacta:**

> Aplica la actuación funcional válida resultante del recorrido, diferenciando mantenimiento, planificación inicial, reprogramación y cancelación sin confundir ninguna de ellas con la realización efectiva de la actividad.

### 7.14. M13 — `Proteger hechos efectivos y Fechas oficiales`

**Origen:** `Planificación`  
**Destino:** self-message

**Documentation exacta:**

> Garantiza que la actuación organizativa no modifique automáticamente hechos efectivos consolidados ni Fechas oficiales cuya responsabilidad corresponda a otro ámbito funcional.

### 7.15. M14/R14 — `Solicitar dependencias afectadas` / `Dependencias afectadas identificadas`

**Origen M14:** `Planificación`  
**Destino M14:** `Dependencias`

**Documentation exacta M14:**

> Solicita identificar los elementos dependientes que puedan resultar afectados por la planificación, reprogramación o cancelación para conservar la referencia necesaria sin modificar automáticamente dichos elementos.

**Origen R14:** `Dependencias`  
**Destino R14:** `Planificación`

**Documentation exacta R14:**

> Devuelve las referencias de los elementos dependientes afectados que deberán quedar identificados para revisión posterior por sus procesos responsables.

### 7.16. M15/R15 — `Solicitar conservación de trazabilidad` / `Trazabilidad conservada`

**Origen M15:** `Planificación`  
**Destino M15:** `Trazabilidad`

**Documentation exacta M15:**

> Solicita conservar la evolución funcional necesaria para interpretar la planificación anterior, la actuación realizada, las dependencias identificadas y el Resultado alcanzado.

**Origen R15:** `Trazabilidad`  
**Destino R15:** `Planificación`

**Documentation exacta R15:**

> Confirma la conservación suficiente de la trazabilidad funcional de la planificación y su evolución, manteniéndola diferenciada de la Auditoria técnica.

### 7.17. M16 — `Informar planificación aplicable`

**Origen:** `Planificación`  
**Destino:** `Gestor`

**Documentation exacta:**

> Informa al Gestor de que existe una planificación aplicable, ya sea porque se ha mantenido una previsión válida, se ha establecido una planificación inicial o se ha completado una reprogramación coherente.

### 7.18. M17 — `Informar planificación cancelada`

**Origen:** `Planificación`  
**Destino:** `Gestor`

**Documentation exacta:**

> Informa al Gestor de que la planificación ha quedado cancelada conservando el contexto histórico y las referencias funcionales necesarias, sin interpretar automáticamente que la actividad haya sido cancelada.

### 7.19. M18 — `Informar planificación pendiente o no establecida`

**Origen:** `Planificación`  
**Destino:** `Gestor`

**Documentation exacta:**

> Informa al Gestor de que no puede establecerse o consolidarse una planificación aplicable con la información y condiciones actuales, manteniendo identificable la situación sin convertirla automáticamente en cancelación de la actividad.

### 7.20. M19 — `Informar cambio derivado como otra actividad`

**Origen:** `Planificación`  
**Destino:** `Gestor`

**Documentation exacta:**

> Informa al Gestor de que el cambio solicitado ya no puede interpretarse como reprogramación de la misma actividad y debe tratarse como una nueva necesidad mediante el proceso funcional que corresponda.

### 7.21. Resultado de la revisión de participantes mediante mensajes

El catálogo confirma interacción propia para las seis lifelines:

* `Gestor` inicia, decide y recibe el Resultado;
* `Planificación` coordina e integra;
* `Condiciones de planificación` responde a M03 mediante R03;
* `Disponibilidad y compatibilidad` responde a M05 mediante R05;
* `Dependencias` responde a M14 mediante R14;
* `Trazabilidad` responde a M15 mediante R15.

No se identifica una lifeline redundante que deba fusionarse antes de diseñar los Combined Fragments.

**participantes confirmados = 6.**

---

## 8. Alternativas y Combined Fragments

### 8.1. Criterio general

No se trasladan automáticamente los Decision Node de `DA-009`.

Solo se crean Combined Fragments cuando una alternativa modifica de forma relevante el orden de mensajes, el comportamiento opcional o la terminación de la Interaction.

### 8.2. CF01 — `Contexto o información insuficiente`

**Operador:** `break`

**Guardas de aplicación:** `[actividad no identificable]` o `[información insuficiente]`

**Contenido:** conservación interna del contexto disponible cuando corresponda → M18.

**Documentation exacta:**

> Termina la interacción cuando la actividad no puede identificarse suficientemente o cuando falta información necesaria para continuar una planificación interpretable, devolviendo Resultado de planificación pendiente o no establecida sin convertir la situación en cancelación de la actividad.

### 8.3. CF02 — `Viabilidad de planificación`

**Operador:** `alt`

**Operandos:**

* `[situación no consolidable]` → conservar situación interpretable → M18;
* `[situación valorable]` → M07/R07 y continuación.

**Documentation exacta:**

> Diferencia una situación que no permite consolidar una planificación aplicable de aquella en la que existe información suficiente para presentar al Gestor las condiciones y alternativas funcionalmente valorables.

### 8.4. CF03 — `Decisión del Gestor`

**Operador:** `alt`

**Operandos:**

* `[decide mantener]`;
* `[decide cancelar]`;
* `[decide establecer o modificar]`.

**Documentation exacta:**

> Representa las alternativas organizativas que corresponden al Gestor después de recibir una situación funcionalmente valorable: mantener una previsión existente cuando continúe siendo válida, cancelar la planificación o determinar una previsión para establecerla o modificarla.

La alternativa `[decide mantener]` solo resulta aplicable cuando existe una planificación anterior viable.

La alternativa `[decide cancelar]` solo resulta aplicable cuando existe una planificación anterior susceptible de cancelación.

### 8.5. CF04 — `Planificación inicial o reprogramación`

**Operador:** `alt`

**Ubicación:** dentro de `[decide establecer o modificar]` de CF03.

**Operandos:**

* `[sin planificación anterior]` → planificación inicial;
* `[existe planificación anterior]` → M09 y evaluación de identidad de actividad.

**Documentation exacta:**

> Distingue el establecimiento de una planificación inicial de la modificación de una planificación anterior, reservando el término reprogramación para los cambios que continúan correspondiendo a la misma actividad.

### 8.6. CF05 — `Identidad de la actividad`

**Operador:** `break`

**Ubicación:** dentro de `[existe planificación anterior]` de CF04.

**Guarda:** `[el cambio corresponde a otra actividad]`

**Contenido:** M19.

**Documentation exacta:**

> Termina el recorrido de reprogramación cuando el cambio solicitado deja de corresponder a la misma actividad, informando que debe tratarse como una nueva necesidad sin forzar una reprogramación artificial.

### 8.7. CF06 — `Previsión no consolidable`

**Operador:** `break`

**Ubicación:** en el recorrido que establece o modifica una previsión, después de M10.

**Guarda:** `[previsión no coherente]`

**Contenido:** M18.

**Documentation exacta:**

> Termina el recorrido cuando la previsión propuesta no puede consolidarse de forma coherente con las condiciones, disponibilidad, compatibilidad, restricciones o protecciones aplicables, conservando Resultado pendiente o no establecido.

### 8.8. CF07 — `Conservación de planificación anterior`

**Operador:** `opt`

**Guarda:** `[planificación anterior con relevancia histórica]`

**Contenido:** M11.

**Documentation exacta:**

> Conserva la planificación anterior cuando posee relevancia histórica suficiente para interpretar una reprogramación o cancelación, evitando la pérdida de la evolución funcional.

### 8.9. CF08 — `Dependencias afectadas`

**Operador:** `opt`

**Guarda:** `[existen dependencias potencialmente afectadas]`

**Contenido:** M14/R14.

**Documentation exacta:**

> Identifica, cuando existan, los elementos dependientes potencialmente afectados por la actuación y devuelve sus referencias para revisión posterior sin modificarlos automáticamente.

### 8.10. Tramo común de cierre

Los recorridos que producen una actuación aplicable o una cancelación comparten:

M13 → CF08 → M15/R15.

Después del tramo común debe conservarse de forma explícita la identidad del Resultado ya determinada por el recorrido anterior. Para ello se incorpora un Combined Fragment final:

**CF09 — `Resultado de planificación`**

**Operador:** `alt`.

**Operandos:**

* `[resultado aplicable]` → M16 `Informar planificación aplicable`;
* `[resultado cancelado]` → M17 `Informar planificación cancelada`.

CF09 **no vuelve a decidir funcionalmente** si hubo cancelación. Sus guardas representan el Resultado ya producido por CF03 y por la actuación aplicada; únicamente evitan que M16 y M17 aparezcan como mensajes secuenciales después del tramo común.

Los Resultados M18 y M19 terminan sus respectivos recorridos antes de este cierre y no atraviesan CF09.

**Documentation exacta de CF09:**

> Conserva explícitamente, después del tramo común de protección, dependencias y trazabilidad, la identidad del Resultado ya determinada por el recorrido funcional anterior, permitiendo informar de forma mutuamente excluyente una planificación aplicable o una planificación cancelada sin volver a adoptar la decisión organizativa.

### 8.11. Fragmentos no previstos

No se prevén:

* `par`;
* `loop`;
* fragmentos para cada comprobación individual de disponibilidad;
* fragmentos específicos por cada tipo de Recurso o Lugar;
* ni un fragmento que vuelva a adoptar la decisión funcional del Gestor.

CF09 `Resultado de planificación` constituye únicamente un encaminamiento estructural del Resultado ya determinado y no una nueva decisión funcional.

---

## 9. Decisiones de modelado

### 9.1. No transformar DA-009 en mensajes

No existe correspondencia uno a uno entre Actions y mensajes.

### 9.2. Decisión humana y condición funcional

La interacción deberá mantener diferenciadas:

**condición funcional comprobada**

y:

**decisión voluntaria del Gestor**.

### 9.3. Fecha y EventoCalendario

No se convertirán automáticamente en lifelines.

### 9.4. Disponibilidad y asignación

La responsabilidad `Disponibilidad y compatibilidad` informa sobre
viabilidad.

No ejecuta `PRC-011`.

### 9.5. Dependencias

Identificar una dependencia afectada no autoriza a modificarla.

### 9.6. Histórico y Auditoria

`Trazabilidad` no representa `Auditoria`.

### 9.7. Reprogramación

Solo se representará como reprogramación cuando continúe tratándose de
la misma actividad.

### 9.8. Resultados

El Resultado informado al `Gestor` deberá conservar la diferencia entre:

-   planificación aplicable;
-   planificación cancelada;
-   planificación pendiente o no establecida;
-   y cambio derivado como otra actividad.

------------------------------------------------------------------------

## 10. Planificación estructural

### 10.1. Orden horizontal consolidado

De izquierda a derecha:

1. `Gestor`;
2. `Planificación`;
3. `Condiciones de planificación`;
4. `Disponibilidad y compatibilidad`;
5. `Dependencias`;
6. `Trazabilidad`.

El orden mantiene al actor y a la coordinación a la izquierda, sitúa las responsabilidades consultadas en el centro y reserva el extremo derecho para conservación transversal.

### 10.2. Eje vertical consolidado

**Bloque A — Inicio y contexto**

M01 → M02 → M03/R03 → M04 → CF01 cuando proceda.

**Bloque B — Viabilidad**

M05/R05 → M06 → CF02.

El operando `[situación no consolidable]` termina mediante M18.

El operando `[situación valorable]` continúa con M07/R07.

**Bloque C — Decisión del Gestor**

CF03 contiene:

* `[decide mantener]`;
* `[decide cancelar]`;
* `[decide establecer o modificar]`.

En `[decide establecer o modificar]` se ejecuta M08 y se anida CF04.

**Bloque D — Planificación inicial o reprogramación**

CF04 distingue:

* `[sin planificación anterior]` → M10;
* `[existe planificación anterior]` → M09 → CF05 cuando proceda → M10.

Después de M10 puede activarse CF06 `[previsión no coherente]`, que termina mediante M18.

Cuando la previsión es coherente continúa la actuación.

**Bloque E — Aplicación**

Las ramas de CF03 se resuelven así:

* `[decide mantener]` → M12 como mantenimiento;
* `[decide cancelar]` → CF07 cuando proceda → M12 como cancelación;
* `[decide establecer o modificar]` → CF04 → M10 → CF06 cuando proceda → CF07 cuando proceda → M12 como planificación inicial o reprogramación.

M11 no se ejecuta en el simple mantenimiento de una previsión sin cambio.

CF07 se sitúa antes de M12 cuando la actuación vaya a sustituir o cancelar una planificación anterior con relevancia histórica.

**Bloque F — Protección, dependencias y trazabilidad**

Después de una actuación consolidada:

M13 → CF08 con M14/R14 cuando proceda → M15/R15.

Este tramo es común a mantenimiento, planificación inicial, reprogramación y cancelación siempre que el recorrido haya producido una actuación de planificación consolidada.

**Bloque G — Resultado**

Después de M15/R15 se crea CF09 `Resultado de planificación`:

* `[resultado aplicable]` → M16;
* `[resultado cancelado]` → M17.

CF09 conserva estructuralmente un Resultado ya determinado; no vuelve a decidir la actuación.

Los recorridos de CF01, CF02 `[situación no consolidable]` y CF06 terminan mediante M18.

CF05 termina mediante M19.

### 10.3. Jerarquía consolidada de Combined Fragments

A nivel principal de la Interaction:

* CF01 `Contexto o información insuficiente` — `break`;
* CF02 `Viabilidad de planificación` — `alt`;
* CF03 `Decisión del Gestor` — `alt`, dentro de CF02 `[situación valorable]`;
* CF08 `Dependencias afectadas` — `opt`, después de la aplicación y protección;
* CF09 `Resultado de planificación` — `alt`, después de M15/R15 y dentro del recorrido `[situación valorable]`.

Dentro de CF03 `[decide establecer o modificar]`:

* CF04 `Planificación inicial o reprogramación` — `alt`.

Dentro de CF04 `[existe planificación anterior]`:

* CF05 `Identidad de la actividad` — `break`.

En el recorrido de establecimiento o modificación, después de M10:

* CF06 `Previsión no consolidable` — `break`.

CF07 `Conservación de planificación anterior` se aplica en las ramas de cancelación o modificación cuando exista una planificación anterior con relevancia histórica; no se introduce en mantenimiento ni en planificación inicial sin antecedente.

### 10.4. Revisión de M11–M15

La segunda revisión fija:

* **M11 `Conservar planificación anterior`** — únicamente cuando una cancelación o reprogramación deba preservar el antecedente por relevancia histórica;
* **M12 `Aplicar actuación de planificación`** — después de resolver la alternativa concreta; representa mantenimiento, planificación inicial, reprogramación o cancelación según el recorrido;
* **M13 `Proteger hechos efectivos y Fechas oficiales`** — después de M12 y antes de cualquier tratamiento de dependencias;
* **M14/R14 `Solicitar dependencias afectadas` / reply** — dentro de CF08, después de M13;
* **M15/R15 `Solicitar conservación de trazabilidad` / reply** — después de CF08 y antes de informar M16 o M17.

La secuencia resultante es:

`actuación válida`
→ conservación histórica cuando corresponda
→ aplicación
→ protección
→ dependencias cuando existan
→ trazabilidad
→ Resultado.

### 10.5. Simplificaciones confirmadas

No se necesita:

* una nueva decisión funcional después del tramo común; CF09 únicamente encamina el Resultado ya determinado;
* un `loop`;
* un `par`;
* un fragmento específico para cada clase de recurso, lugar o persona;
* un participante `Fecha`;
* un participante `EventoCalendario`;
* ni duplicar M13–M15 por cada rama de actuación.

La identidad del Resultado se conserva desde CF03/CF04 y no se vuelve a decidir al final.

### 10.6. Checkpoint material previsto

No se realizará checkpoint tras crear únicamente las seis lifelines.

El primer checkpoint material deberá producirse después de crear:

* las seis lifelines;
* CF01–CF08 con sus operandos, guardas y anidamientos;
* y los mensajes/replies hasta M10 inclusive.

En ese momento el XMI permitirá comprobar de forma útil:

* participantes;
* orden horizontal;
* jerarquía de fragmentos;
* anidamientos;
* guardas;
* replies;
* y primera parte del orden vertical.

La segunda revisión material se realizará después de completar M11–M19 y el tramo común de cierre.

---

## 11. Implementación en Visual Paradigm 17

La construcción material de este Sequence Diagram se mantiene en la capa de implementación:

`DS-009-Implementacion-Visual-Paradigm.md` (referencia de trabajo: `../../../implementacion/visual-paradigm/diagramas-secuencia/DS-009-Implementacion-Visual-Paradigm.md`)

`DS-009` conserva la definición canónica de participantes, mensajes, replies, Combined Fragments, guardas, responsabilidades, orden lógico, trazabilidad y `Documentation` que corresponda. La guía enlazada y `NOM-004` conservan el procedimiento concreto de materialización, revisión visual, contraste XMI y exportaciones.

El modelo editable, las imágenes y el XMI son materializaciones y evidencias de contraste; no constituyen fuentes canónicas independientes.

## 12. Correspondencia con el modelo

La representación deberá reutilizar el Actor UML canónico `Gestor`.

Las demás lifelines conceptuales representan responsabilidades
temporales y no crean automáticamente clases, componentes o servicios.

Especialmente:

-   `Fecha` conserva su significado funcional;
-   `EventoCalendario` conserva su responsabilidad de planificación
    cuando corresponda, pero no se convierte automáticamente en
    lifeline;
-   `Recurso`, lugares y Desplazamientos permanecen en sus procesos
    responsables;
-   `Auditoria` no sustituye al histórico funcional;
-   y los participantes conceptuales de DS-009 no determinan todavía la
    estructura del futuro modelo de diseño.

------------------------------------------------------------------------

## 13. Revisión formal de la representación material

### 13.1. Revisión material final previa

Se ha completado la revisión material final contrastando:

* la fuente canónica vigente `DS-009`;
* su representación gráfica final en Visual Paradigm 17;
* y el XMI final exportado (`fav(3).xmi`) como evidencia estructural.

La comprobación confirma:

* seis participantes en el orden horizontal previsto;
* reutilización contextual del Actor `Gestor`;
* responsabilidades conceptuales no técnicas;
* veintinueve mensajes materiales numerados en la representación final;
* replies conceptuales reconocibles para condiciones, disponibilidad y compatibilidad, dependencias y trazabilidad;
* self-messages justificados por actuaciones internas temporalmente significativas;
* CF01–CF09 materializados con los operadores y guardas previstos;
* pertenencia estructural de CF09 `Resultado de planificación` al recorrido `[situación valorable]`;
* operandos `[resultado aplicable]` y `[resultado cancelado]` mutuamente excluyentes;
* un único mensaje `Informar planificación aplicable` dentro del primer operando;
* un único mensaje `Informar planificación cancelada` dentro del segundo operando;
* separación de los Resultados terminales `Planificación pendiente o no establecida` y `Cambio derivado como otra actividad`;
* conservación de la secuencia común `Proteger hechos efectivos y Fechas oficiales` → dependencias → trazabilidad → información del Resultado;
* ausencia de `par` o concurrencia artificial;
* activaciones coherentes con las posibilidades materiales de Visual Paradigm 17 y sin interpretación técnica añadida;
* lectura vertical y guardas suficientemente legibles;
* y correspondencia satisfactoria de la materialización Visual Paradigm/JPG/XMI con la fuente canónica.

El XMI confirma expresamente CF09 como `CombinedFragment` con operador `alt`, las guardas `resultado aplicable` y `resultado cancelado`, la Documentation prevista del fragmento y la pertenencia de los mensajes terminales a sus operandos respectivos.

La activación prolongada de `Gestor` se mantiene aceptada conforme a §11.51: deriva del comportamiento material de Visual Paradigm 17 al crear y extender las activaciones con los mensajes y no representa por sí misma thread, método, sesión, transacción, bloqueo ni ejecución técnica continua.

No se identifica ninguna desviación material que obligue a reabrir la construcción en Visual Paradigm 17.

**Revisión material final de Visual Paradigm/JPG/XMI frente a la fuente canónica = satisfactoria.**

**Correcciones materiales pendientes = 0.**

### 13.2. Inicio de la revisión formal

Cumplidas las condiciones previas establecidas para §13, la revisión formal conforme a los criterios vigentes de `DS-000` queda habilitada.

Se aplicarán individualmente los **36 criterios de calidad de §17 de `DS-000`**, combinando:

* revisión documental;
* contraste visual del JPG;
* comprobación estructural mediante XMI cuando corresponda;
* y contraste con las fuentes responsables vigentes para los criterios funcionales, de dominio, normativos y arquitectónicos.

La revisión formal se realizará en bloques amplios para evitar interrupciones innecesarias.

---

### 13.3. Revisión formal — criterios 1–12

Se ha completado el primer bloque amplio de la revisión formal aplicando individualmente los criterios 1–12 de §17 de `DS-000`.

La revisión se ha realizado contrastando:

* `DS-009`;
* `CU-010`;
* `PRC-010`;
* `DA-009`;
* `DOM-000`, `DOM-001`, `DOM-002` y `DOM-003`;
* `RF-000`;
* `NOM-001` y `NOM-002`;
* `ARQ-000`;
* el inventario de fuentes normativas territoriales cuando la planificación pueda quedar condicionada por Fechas, convocatorias o condiciones oficiales;
* el JPG final;
* y el XMI final `fav(3).xmi`.

Resultado individual:

1. **Satisfecho.** Existe una necesidad real que justifica el diagrama: la colaboración temporal entre el Gestor y cinco responsabilidades conceptuales aporta información dinámica que CU-010 y DA-009 no expresan con igual precisión.
2. **Satisfecho.** La fuente principal está identificada expresamente como `CU-010 — Planificar y reprogramar una actividad`.
3. **Satisfecho.** Las fuentes directas y contextuales relevantes están identificadas: `PRC-010`, `DA-009`, RF/RN, dominio, procesos especializados y marcos de gobierno y UML.
4. **Satisfecho.** No se ha trasladado automáticamente comportamiento histórico. Las fuentes históricas o precedentes DS se mantienen únicamente como apoyo de contraste y representación.
5. **Satisfecho.** El nivel está declarado como conceptual o de análisis.
6. **Satisfecho.** Los seis participantes poseen responsabilidades dinámicas comprensibles y diferenciadas.
7. **Satisfecho.** `Gestor` conserva correspondencia con el Actor UML canónico y su participación contextual se mantiene conforme a `NOM-002`.
8. **Satisfecho.** `Planificación`, `Condiciones de planificación`, `Disponibilidad y compatibilidad`, `Dependencias` y `Trazabilidad` se documentan como responsabilidades conceptuales; no se presentan como clases, servicios, controladores o componentes técnicos.
9. **Satisfecho.** `Fecha`, `EventoCalendario`, recursos, lugares, `Desplazamiento`, `Auditoria`, `Alumno`, `Instructor`, `Usuario` y `Administrador del Sistema` no se convierten automáticamente en lifelines.
10. **Satisfecho.** Los mensajes expresan intención funcional adecuada al nivel conceptual y no incorporan endpoints, persistencia, métodos, frameworks ni otros detalles técnicos.
11. **Satisfecho.** Los self-messages conservados representan actuaciones internas temporalmente significativas de la responsabilidad coordinadora y no se utilizan como traducción mecánica de Actions ni como relleno.
12. **Satisfecho.** Los replies conceptuales corresponden a respuestas directas de las responsabilidades consultadas y no se utilizan únicamente porque el mensaje circule en dirección contraria.

**Criterios 1–12 = 12/12 satisfechos.**

### 13.4. Revisión formal — criterios 13–24

Se ha completado el segundo bloque amplio de la revisión formal, incluyendo el contraste funcional, de dominio, requisitos, reglas de negocio y fuentes normativas aplicables.

Resultado individual:

13. **Satisfecho.** El orden temporal resulta comprensible y conserva la secuencia funcional necesaria: contexto → condiciones → viabilidad → decisión del Gestor → aplicación → protección → dependencias → trazabilidad → Resultado.
14. **Satisfecho.** Las alternativas relevantes de información insuficiente, viabilidad, mantenimiento, cancelación, planificación inicial o reprogramación, identidad de la actividad, previsión no consolidable, dependencias y Resultado están representadas.
15. **Satisfecho.** Los Combined Fragments `alt`, `opt` y `break` se utilizan conforme a su significado; no existe `par` ni concurrencia artificial.
16. **Satisfecho.** Las guardas son funcionales y comprensibles y permanecen diferenciadas de condiciones técnicas.
17. **Satisfecho.** No se introducen mensajes artificiales para rellenar operandos funcionalmente vacíos.
18. **Satisfecho.** La pertenencia estructural de los fragmentos anidados ha sido comprobada mediante XMI, incluyendo CF09 dentro del recorrido `[situación valorable]`.
19. **Satisfecho.** Las repeticiones estructurales necesarias se distinguen de duplicaciones accidentales; las dos conservaciones de planificación anterior responden a cancelación y reprogramación, mientras el tramo común posterior permanece único.
20. **Satisfecho.** Las situaciones no consolidables y terminaciones relevantes se mantienen diferenciadas sin introducir fallos técnicos imaginarios.
21. **Satisfecho.** Los Resultados funcionales permanecen diferenciados del estado efectivo, de la trazabilidad, de la incidencia y de la mera comunicación. El tramo común no vuelve a decidir el Resultado.
22. **Satisfecho.** El diagrama permanece íntegramente en nivel conceptual o de análisis y no mezcla diseño técnico.
23. **Satisfecho.** La trazabilidad resulta suficiente con `CU-010`, `PRC-010`, `DA-009`, `RF-000`, `DOM-000`–`DOM-003`, reglas CAL/AUD y los marcos `ARQ`/`NOM` aplicables.
24. **Satisfecho.** La transformación entre CU, DA y DS conserva el significado funcional sin imponer equivalencia uno a uno entre pasos, Actions, Decision Nodes, mensajes o Combined Fragments.

#### Contraste transversal incorporado en los criterios 13–24

El contraste de dominio confirma especialmente:

* `EventoCalendario` puede coordinar planificación pero no sustituye a la actividad ni a `Fecha`;
* la planificación representa previsión y permanece diferenciada de la realización efectiva;
* la reprogramación modifica una planificación anterior sin borrar Fechas históricas, realizaciones efectivas ni demás información funcional histórica;
* las Fechas oficiales permanecen diferenciadas de las organizativas;
* la planificación individual no modifica automáticamente la general;
* y el histórico funcional no depende exclusivamente de `Auditoria`.

Se han contrastado expresamente las 17 reglas directas establecidas por `PRC-010`: las trece estructurales `RN-CAL-005`, `RN-CAL-006`, `RN-CAL-007`, `RN-CAL-001`, `RN-CAL-002`, `RN-CAL-009`, `RN-CAL-010`, `RN-CAL-011`, `RN-CAL-012`, `RN-CAL-014`, `RN-CAL-015`, `RN-AUD-001` y `RN-AUD-002`; y las cuatro condicionadas `RN-CAL-003`, `RN-CAL-004`, `RN-CAL-008` y `RN-CAL-013`.

También se han contrastado los ocho requisitos funcionales directos de `PRC-010`: `RF-CAL-001`, `RF-CAL-004`, `RF-CAL-005`, `RF-CAL-006` y `RF-AUD-001` como estructurales, y `RF-CAL-002`, `RF-CAL-003` y `RF-CAL-007` como condicionados.

El contraste normativo no convierte `DS-009` en fuente normativa ni introduce reglas territoriales nuevas. Cuando una planificación dependa de una convocatoria, Fecha oficial, práctica, examen u otra condición regulada, la fuente oficial y el proceso especializado correspondiente conservan su autoridad. `DS-009` únicamente protege dichas condiciones como restricciones del contexto de planificación y evita que una reprogramación organizativa las modifique por sí misma.

No se identifica contradicción con el principio vigente de separar:

`norma estatal / aplicación territorial / convocatoria concreta / operativa de academia / necesidad del sistema`.

**Criterios 13–24 = 12/12 satisfechos.**

### 13.5. Revisión formal — criterios 25–36

Se ha completado el tercer y último bloque de la revisión formal.

Resultado individual:

25. **Satisfecho.** La materialización UML no presenta contradicciones materiales conocidas con la fuente canónica después del contraste final Visual Paradigm/JPG/XMI.
26. **Satisfecho.** Los elementos existentes se reutilizan cuando corresponde; especialmente se conserva la identidad del Actor canónico `Gestor`.
27. **Satisfecho.** No existe duplicidad injustificada de actores ni de elementos UML conceptuales.
28. **Satisfecho.** La representación no depende de Laravel, Android, Java, endpoints, controladores, repositorios, persistencia ni otras tecnologías todavía no decididas.
29. **Satisfecho.** El diagrama aporta información adicional al explicitar colaboración, solicitudes, replies, orden temporal y delimitación dinámica de responsabilidades.
30. **Satisfecho.** La `Documentation exacta` necesaria para cada participante, mensaje y Combined Fragment está incorporada junto al paso correspondiente de la guía.
31. **Satisfecho.** La guía de §11 es autocontenida y permite reproducir el diagrama sin búsquedas documentales repetitivas.
32. **Satisfecho.** La complejidad estructural justificó comprobación XMI y esta confirma la pertenencia estructural esperada.
33. **Satisfecho.** La revisión no se ha basado únicamente en apariencia gráfica: JPG y XMI se han utilizado de forma complementaria.
34. **Satisfecho.** La materialización Visual Paradigm/XMI permanece trazable y coherente con la fuente canónica después de los checkpoints y la revisión material final.
35. **Satisfecho.** El identificador y nombre `DS-009 — Planificar y reprogramar una actividad` permiten localizar establemente la unidad documental y UML.
36. **Satisfecho.** El inventario de la familia deberá conservar `DS-009` y reflejar su estado vigente; su comprobación final se integra en la revisión transversal previa a consolidación.

**Criterios 25–36 = 12/12 satisfechos.**

### 13.6. Resultado de la revisión formal

La aplicación individual de los 36 criterios vigentes de §17 de `DS-000` produce:

**criterios 1–12 = 12/12 satisfechos.**

**criterios 13–24 = 12/12 satisfechos.**

**criterios 25–36 = 12/12 satisfechos.**

Por tanto:

**revisión formal = 36/36 criterios satisfechos.**

**Correcciones formales pendientes = 0.**

La revisión formal no implica todavía el pase a `Consolidado`.

Antes de dicho cambio deberá completarse la revisión transversal final con las fuentes responsables vigentes, comprobar el inventario de la familia y propagar únicamente las referencias documentales realmente afectadas.

### 13.7. Revisión global y transversal previa a consolidación

Después de completar la construcción documental y material, los checkpoints, la revisión visual, el contraste XMI y la revisión formal 36/36, se ha realizado la revisión global y transversal contra las fuentes responsables vigentes.

Se confirma:

* `CU-010` continúa siendo la fuente funcional principal y `PRC-010` el proceso principal relacionado;
* `DA-009` y `DS-009` representan perspectivas complementarias del mismo objetivo sin introducir equivalencia mecánica entre Actions, decisiones, mensajes o Combined Fragments;
* `DOM-000`, `DOM-001`, `DOM-002` y `DOM-003` mantienen las fronteras utilizadas por el diagrama entre actividad, planificación, `EventoCalendario`, `Fecha`, reprogramación, realización efectiva, dependencias e histórico;
* las 17 reglas de negocio directas determinadas por `PRC-010` permanecen cubiertas sin crear reglas nuevas desde el diagrama;
* los ocho requisitos funcionales directos determinados por `PRC-010` permanecen cubiertos sin crear requisitos nuevos desde el diagrama;
* las condiciones normativas u oficiales que puedan afectar a una planificación permanecen bajo la autoridad de su fuente y proceso especializado; `DS-009` no convierte una decisión organizativa en modificación de una Fecha o condición oficial;
* `Gestor` permanece como Actor contextual canónico y no se incorporan `Usuario`, `Instructor`, `Alumno` ni `Administrador del Sistema` como actores o lifelines universales;
* disponibilidad y compatibilidad permanecen diferenciadas de asignación;
* la identificación de dependencias no modifica automáticamente recursos, lugares, Desplazamientos, comunicaciones ni otros elementos especializados;
* `Trazabilidad` conserva histórico funcional sin sustituirlo por `Auditoria`;
* los cuatro Resultados funcionales admitidos permanecen diferenciados y el CF09 únicamente conserva la identidad del Resultado ya determinada por el recorrido previo;
* no se introducen clases, tablas, servicios, controladores, endpoints, repositorios ni decisiones de implementación;
* la materialización Visual Paradigm/JPG/XMI permanece trazable y coherente con la fuente canónica;
* no existe corrección funcional que deba propagarse desde `DS-009` hacia `CU-010`, `PRC-010`, `DA-009`, DOM, RF o RN;
* y no permanece cuestión funcional, documental, UML o material bloqueante.

Resultado:

**revisión global = satisfactoria.**

**revisión transversal = satisfactoria.**

**propagación correctiva hacia fuentes responsables = 0.**

**correcciones materiales pendientes = 0.**

**cuestiones bloqueantes = 0.**

### 13.8. Consolidación

Cumplidas las comprobaciones previas exigidas por la familia DS y los marcos documentales vigentes:

**contraste material Visual Paradigm/JPG/XMI frente a la fuente canónica = satisfactorio.**

**revisión formal = 36/36 criterios satisfechos.**

**revisión global y transversal = satisfactoria.**

**inventario de la familia DS = actualizado conjuntamente con esta consolidación.**

Por tanto:

**`DS-009 — Planificar y reprogramar una actividad` queda establecido como Versión 1.0 — Consolidado.**

La consolidación no convierte el documento ni su representación en inmutables. Cualquier evolución posterior deberá revisar únicamente las fuentes y representaciones realmente afectadas, conservar la trazabilidad y aplicar las reglas de versionado de `NOM-001`.

---

## 14. Cuestiones abiertas y estado

### 14.1. Estado actual

`DS-009 — Planificar y reprogramar una actividad` se encuentra en:

**Versión 1.0 — Consolidado.**

La construcción material, el contraste de Visual Paradigm/JPG/XMI frente a la fuente canónica, la revisión formal 36/36, la revisión global y la revisión transversal han finalizado satisfactoriamente. No permanece corrección funcional, documental, UML o material bloqueante.

### 14.2. Decisiones establecidas

Se consideran establecidas:

-   necesidad de Sequence Diagram justificada independientemente
    conforme a `DS-000`;
-   fuente principal = `CU-010`;
-   proceso principal = `PRC-010`;
-   `DA-009` como fuente complementaria;
-   nivel conceptual o de análisis;
-   `Gestor` reutiliza el Actor UML canónico;
-   `Planificación` como responsabilidad coordinadora;
-   `Condiciones de planificación` como responsabilidad conceptual confirmada;
-   `Disponibilidad y compatibilidad` como responsabilidad conceptual confirmada;
-   `Trazabilidad` como responsabilidad conceptual confirmada;
-   `Dependencias` confirmada como responsabilidad conceptual mediante la interacción material;
-   planificación ≠ realización;
-   disponibilidad ≠ asignación;
-   histórico funcional ≠ Auditoria;
-   condición funcional ≠ decisión voluntaria del `Gestor`;
-   construcción material completada y estabilizada;

### 14.3. Avance documental

Se ha completado la primera planificación documental conjunta de:

* seis participantes;
* interacción principal;
* mensajes M01–M19 y replies R03, R05, R07, R14 y R15;
* Combined Fragments CF01–CF08;
* cuatro Resultados terminales;
* y tramo común de dependencias y trazabilidad.

La revisión de mensajes confirma que `Dependencias` aporta colaboración propia suficiente y conserva lifeline independiente.

### 14.4. Segunda revisión estructural

Se ha completado el segundo pase sobre la estructura de la Interaction.

Quedan estabilizados:

* orden horizontal de seis participantes;
* eje vertical por bloques;
* jerarquía y anidamiento de CF01–CF09;
* terminaciones mediante `break`;
* ubicación de M11–M15;
* tramo común de protección, dependencias y trazabilidad;
* y conservación del Resultado sin una decisión artificial al final.

No se identifican por ahora fragmentos adicionales necesarios.

### 14.5. Guía operativa preparada

Se ha completado la guía autocontenida de construcción en Visual Paradigm 17.

Incluye:

* creación del Sequence Diagram;
* seis participantes;
* CF01–CF09;
* M01–M19 y replies;
* guardas y anidamientos;
* `Documentation exacta` junto a cada elemento;
* primer checkpoint después de la estructura y M01–M10;
* segundo checkpoint después de completar M11–M19;
* y criterios de activación, XMI, JPG y revisión visual.

### 14.6. Corrección de la guía durante la construcción

La construcción material del primer checkpoint permitió detectar que la guía anterior de §§11.37–11.49 resultaba demasiado referencial y podía inducir dos errores:

* aplicar la planificación inicial antes de comprobar la coherencia de la previsión;
* y no distinguir suficientemente la ubicación del `opt` histórico de reprogramación respecto de la planificación inicial.

La guía se ha reescrito de forma autocontenida. Cada paso indica directamente qué elemento crear, dónde situarlo, su significado y su `Documentation exacta`, sin obligar a consultar apartados anteriores.

### 14.7. Corrección del cierre de Resultados durante el segundo checkpoint

La construcción material completa mostró que, después del tramo común de protección, dependencias y trazabilidad, situar consecutivamente `Informar planificación aplicable` e `Informar planificación cancelada` hacía parecer que ambos mensajes se ejecutaban secuencialmente.

Se corrige la planificación incorporando CF09 `Resultado de planificación`, operador `alt`, con:

* `[resultado aplicable]` → `Informar planificación aplicable`;
* `[resultado cancelado]` → `Informar planificación cancelada`.

CF09 no vuelve a adoptar la decisión del Gestor ni vuelve a comprobar la viabilidad. Conserva únicamente la exclusión mutua del Resultado ya determinado antes del tramo común.

`Informar planificación cancelada` permanece dentro del recorrido `[situación valorable]` de CF02.

### 14.8. Segundo checkpoint material JPG ↔ XMI

Se ha completado el segundo checkpoint material de §11.50 contrastando la representación gráfica final del bloque de construcción con el XMI exportado desde Visual Paradigm 17.

La revisión confirma:

* existencia de las seis lifelines previstas y conservación del orden horizontal documentado;
* reutilización del Actor `Gestor`;
* existencia de CF01–CF09 con los operadores previstos;
* existencia de dos ocurrencias justificadas de `Conservación de planificación anterior`, una para cancelación y otra para reprogramación;
* presencia de `Contexto o información insuficiente`, `Viabilidad de planificación`, `Decisión del Gestor`, `Planificación inicial o reprogramación`, `Identidad de la actividad`, `Previsión no consolidable`, `Dependencias afectadas` y `Resultado de planificación`;
* guardas funcionales coherentes con la guía;
* terminación independiente de los recorridos de información insuficiente, situación no consolidable, cambio derivado como otra actividad y previsión no coherente;
* presencia de los mensajes de solicitud y reply de condiciones, disponibilidad y compatibilidad, dependencias y trazabilidad;
* presencia de los self-messages de coordinación y comprobación previstos;
* existencia de tres ocurrencias materiales de `Aplicar actuación de planificación`: mantenimiento, cancelación y una aplicación común posterior a la comprobación de coherencia para planificación inicial o reprogramación;
* existencia de una única ocurrencia del tramo común `Proteger hechos efectivos y Fechas oficiales`;
* ubicación de `Dependencias afectadas` después de la protección;
* ubicación de la conservación de trazabilidad después del tratamiento opcional de dependencias;
* existencia de CF09 `Resultado de planificación` después de `Trazabilidad conservada`;
* existencia en CF09 de los operandos `[resultado aplicable]` y `[resultado cancelado]`;
* inclusión exclusiva de `Informar planificación aplicable` e `Informar planificación cancelada` en sus respectivos operandos;
* permanencia de CF09 dentro del recorrido `[situación valorable]` de `Viabilidad de planificación`;
* ausencia de ejecución secuencial artificial de ambos Resultados finales;
* y correspondencia material satisfactoria entre la estructura visible y la estructura exportada en XMI.

La activación principal de `Planificación` se interpreta como responsabilidad coordinadora mantenida desde la recepción de la solicitud hasta la información del Resultado. Los self-messages y las colaboraciones con responsabilidades especializadas conservan activaciones diferenciadas, por lo que la representación no introduce por sí misma una responsabilidad técnica adicional.

La activación prolongada de `Gestor` se acepta igualmente como consecuencia material del modo en que Visual Paradigm 17 crea y extiende la activación conforme se incorporan mensajes. No se interpreta como ejecución continua del actor ni se exige reducirla cuando la herramienta no permite hacerlo de forma independiente sin alterar la interacción.

No se identifican en este checkpoint desviaciones estructurales que requieran modificar el recorrido funcional antes de los ajustes visuales finales.

**Segundo checkpoint material JPG ↔ XMI = satisfactorio.**

**Correcciones estructurales pendientes = 0.**

### 14.9. Revisión material final y cambio de estado

Los ajustes visuales finales de §§11.51–11.52 han sido contrastados mediante el JPG final y el XMI `fav(3).xmi`.

El resultado queda registrado en §13.1:

**Revisión material final de Visual Paradigm/JPG/XMI frente a la fuente canónica = satisfactoria.**

**Correcciones materiales pendientes = 0.**

Al haberse completado la construcción, los checkpoints materiales y la sincronización final, el documento avanza a:

**Versión 1.0 — Consolidado.**

### 14.10. Revisión formal completada

Se ha completado la revisión formal individual conforme a los 36 criterios vigentes de §17 de `DS-000`.

Resultado:

**36/36 criterios satisfechos.**

**Correcciones formales pendientes = 0.**

La revisión ha incluido contraste con `CU-010`, `PRC-010`, `DA-009`, `DOM-000`–`DOM-003`, `RF-000`, las reglas directas CAL/AUD, `NOM-001`, `NOM-002`, `ARQ-000` y las fuentes normativas aplicables al contexto regulado cuando corresponde.

No se identifica ninguna necesidad de reabrir Visual Paradigm 17 antes de la revisión transversal final.

### 14.11. Próxima actuación

La unidad documental `DS-009` queda cerrada en su primera consolidación.

La siguiente actuación del proyecto deberá continuar desde el inventario lógico de documentación pendiente, seleccionando la siguiente unidad funcional conforme a las prioridades vigentes. No deberá reabrirse `DS-009`, `DA-009` o `CU-010` por mera continuidad documental salvo que una revisión posterior demuestre impacto real.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
