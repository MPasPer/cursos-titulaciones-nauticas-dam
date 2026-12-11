# DS-008 — Crear y preparar un Acta

[Imagen del diagrama](<../imagenes/diagramas-secuencia/DS-008 — Crear y preparar un Acta.jpg>).

| Campo | Valor |
|---|---|
| **Documento** | Crear y preparar un Acta |
| **Identificador** | `DS-008` |
| **Versión** | 1.1 |
| **Estado** | Consolidado |
| **Fecha de creación** | 2026-09-18 |
| **Última revisión** | 2026-11-16 |
| **Fuente funcional principal** | `CU-009 — Crear y preparar un Acta` |
| **Proceso principal** | `PRC-002 — Crear y preparar un Acta` |
| **Activity Diagram relacionado** | `DA-008 — Crear y preparar un Acta` |
| **Nivel** | Conceptual o de análisis |
| **Herramienta objetivo** | Visual Paradigm 17 |

---

## Índice

1. [1. Propósito](#1-propósito)
2. [2. Justificación y alcance](#2-justificación-y-alcance)
3. [3. Fuentes y trazabilidad](#3-fuentes-y-trazabilidad)
4. [4. Nivel de representación](#4-nivel-de-representación)
5. [5. Participantes](#5-participantes)
6. [6. Interacción principal](#6-interacción-principal)
7. [7. Mensajes y replies conceptuales](#7-mensajes-y-replies-conceptuales)
8. [8. Alternativas y Combined Fragments](#8-alternativas-y-combined-fragments)
9. [9. Decisiones de modelado](#9-decisiones-de-modelado)
10. [10. Planificación estructural](#10-planificación-estructural)
11. [11. Implementación en Visual Paradigm 17](#11-implementación-en-visual-paradigm-17)
12. [12. Correspondencia con el modelo](#12-correspondencia-con-el-modelo)
13. [13. Revisión formal de la representación material](#13-revisión-formal-de-la-representación-material)
14. [14. Cuestiones abiertas y estado](#14-cuestiones-abiertas-y-estado)
15. [15. Referencias del conjunto](#15-referencias-del-conjunto)

---

## 1. Propósito

`DS-008 — Crear y preparar un Acta` representa la realización dinámica de las interacciones conceptuales relevantes mediante las que el `Gestor` solicita la creación y preparación de una nueva Acta, el Sistema coordina la obtención y valoración de la información pertinente, el Gestor adopta la decisión funcional sobre su realización y el Resultado queda conservado de forma interpretable.

El diagrama complementa a `CU-009` y `DA-008`.

No reproduce mecánicamente el Activity Diagram.

Su aportación específica consiste en hacer visible:

* quién inicia la interacción;
* qué responsabilidad coordina la preparación;
* qué responsabilidades conceptuales aportan información relevante;
* qué solicitudes y Resultados se intercambian;
* en qué orden temporal se obtiene y contrasta la información;
* cuándo puede detenerse la preparación por insuficiencia o impedimento;
* cuándo corresponde la decisión del Gestor;
* y cómo se conserva la trazabilidad del Resultado.

---

## 2. Justificación y alcance

### 2.1. Justificación de existencia

La evaluación independiente prevista por `CU-009` y gobernada por `DS-000` resulta positiva.

`DS-008` aporta información adicional respecto de `DA-008` porque el flujo de actividad no muestra por sí solo con el mismo grado de precisión:

* la colaboración temporal entre responsabilidades;
* quién solicita cada información;
* qué Resultado vuelve a la coordinación;
* la separación entre obtención de información y decisión humana;
* la diferencia entre una responsabilidad que informa y otra que decide;
* ni la conservación final del Resultado y su trazabilidad.

Se mantiene expresamente:

**DA existente ≠ DS automático.**

### 2.2. Incluido

El diagrama incluye conceptualmente:

* inicio por el Gestor;
* determinación del contexto mínimo;
* constitución del contexto inicial del Acta;
* utilización opcional de Plantilla;
* consulta de condiciones académicas y normativas;
* resolución del contexto organizativo y Configuracion;
* valoración temporal, de prácticas, recursos y logística;
* determinación de convocatoria prevista u horizonte razonable de Examen;
* consideración de participación prevista;
* valoración económica previsional cuando resulte pertinente;
* comprobación de suficiencia de la información;
* identificación de impedimentos obligatorios;
* presentación de circunstancias al Gestor;
* decisión del Gestor;
* comprobación final de coherencia;
* consolidación de la preparación cuando proceda;
* conservación del Resultado y trazabilidad;
* y terminaciones `Acta preparada`, `Decisión de no realizar` y `Preparación pendiente`.

### 2.3. Fuera de alcance

No se representará como comportamiento propio de `DS-008`:

* incorporación efectiva de `AlumnoActa`;
* realización de prácticas;
* asignación detallada de recursos;
* participación individual en Examen;
* planificación o reprogramación especializada;
* acreditación individual de requisitos;
* reconocimiento de antecedentes;
* materialización de `ObligacionEconomica`, Pago, `PagoObligacion` o `ApunteContable`;
* cierre del Acta;
* comunicación externa posterior;
* ni decisiones técnicas de implementación.

### 2.4. Acta existente y Acta preparada

La interacción deberá conservar la distinción:

**Acta existente ≠ Acta suficientemente preparada.**

La constitución del contexto inicial no constituye por sí misma el Resultado satisfactorio de la interacción.

### 2.5. Decisión humana

La valoración del Sistema proporciona información para la decisión.

No sustituye al `Gestor`.

Una valoración favorable no obliga a realizar el Acta y una circunstancia desfavorable no impeditiva no obliga a descartarla.

Un impedimento obligatorio sí impide consolidar la preparación y no puede ser neutralizado mediante decisión discrecional.

---

## 3. Fuentes y trazabilidad

### 3.1. Fuente funcional principal

La fuente principal es:

`CU-009 — Crear y preparar un Acta`.

### 3.2. Proceso principal

El proceso responsable es:

`PRC-002 — Crear y preparar un Acta`.

### 3.3. Activity Diagram complementario

Se utiliza como perspectiva gráfica complementaria:

`DA-008 — Crear y preparar un Acta`.

No se aplicará transformación:

`Action → mensaje`

ni:

`Decision Node → Combined Fragment`.

### 3.4. Requisito nuclear

`RF-ACT-007 — Proporcionar información para decidir y preparar la realización de un Acta`.

### 3.5. Reglas nucleares

* `RN-ACT-009 — Preparación y decisión de realización de un Acta`.
* `RN-ACT-010 — Diferencia entre impedimento obligatorio y circunstancia de valoración`.

### 3.6. Marcos documentales

La representación se mantiene subordinada a:

* `DS-000 — Marco de diagramas de secuencia`;
* `CU-000 — Marco General de Casos de Uso`;
* `DA-000 — Marco de Diagramas de Actividad`;
* `NOM-001`;
* `NOM-002`;
* `ARQ-000`;
* y las fuentes de dominio, requisitos y procesos vigentes realmente afectadas.

### 3.7. Cadena principal de trazabilidad

`RN-ACT-009 / RN-ACT-010`

→ `RF-ACT-007`

→ `PRC-002`

→ `CU-009`

→ `DA-008`

→ `DS-008`.

La presencia de `DA-008` en esta cadena expresa relación documental y complementariedad, no dependencia automática de generación.

---

## 4. Nivel de representación

### 4.1. Nivel

`DS-008` se mantendrá en:

**nivel conceptual o de análisis**.

### 4.2. Exclusiones técnicas

No deberán incorporarse prematuramente:

* controladores;
* rutas;
* endpoints;
* repositorios;
* modelos Eloquent;
* servicios técnicos;
* componentes Android;
* clases Java;
* tablas;
* ni otros participantes de implementación todavía no definidos.

### 4.3. Significado de las lifelines

Las lifelines representan responsabilidades temporales diferenciadas cuya colaboración aporta claridad.

No implican automáticamente:

* clase;
* interfaz;
* componente;
* servicio técnico;
* tabla;
* paquete;
* ni futura unidad de implementación.

---

## 5. Participantes

### 5.1. Criterio general

La selección consolidada utiliza responsabilidades suficientemente diferenciadas para explicar la colaboración sin convertir cada concepto consultado en una lifeline.

Se establecen ocho participantes:

1. `Gestor`;
2. `Preparación del Acta`;
3. `Condiciones académicas y normativas`;
4. `Contexto organizativo`;
5. `Planificación y recursos`;
6. `Contexto de Examen`;
7. `Valoración económica`;
8. `Trazabilidad`.

La selección ha sido contrastada durante la construcción material. Las ocho lifelines se conservan porque aportan interacción temporal significativa.

### 5.2. P01 — `Gestor`

**Tipo:** Actor contextual.

**Responsabilidad:** iniciar o asumir el estudio de una nueva Acta, aportar o confirmar información cuando corresponda, valorar la información presentada y adoptar la decisión funcional de realizar o no realizar el Acta.

**Reutilización en Visual Paradigm 17:**

Debe reutilizarse el Actor `Gestor` ya existente en el modelo. No deberá crearse un Actor específico para `CU-009` ni sustituirse su `Documentation` general por una descripción particular de este Sequence Diagram.

**Documentation general del Actor reutilizado — conservar sin modificar:**

> Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación.

La responsabilidad específica que asume el Gestor en `DS-008` se expresa mediante los mensajes y la interacción del diagrama, no modificando la definición general del Actor.

### 5.3. P02 — `Preparación del Acta`

**Tipo:** Responsabilidad coordinadora conceptual.

**Responsabilidad:** coordinar la constitución y preparación del contexto del Acta, solicitar la información pertinente, integrar Resultados, comprobar suficiencia y coherencia y determinar el Resultado funcional de la interacción.

**Documentation exacta para Visual Paradigm 17:**

> Responsabilidad conceptual que coordina la creación y preparación del Acta. Solicita e integra la información pertinente, mantiene diferenciadas existencia y preparación suficiente, presenta al Gestor las condiciones relevantes y coordina la consolidación o conservación del contexto según el Resultado alcanzado. No representa un controlador ni una clase técnica.

### 5.4. P03 — `Condiciones académicas y normativas`

**Tipo:** Responsabilidad conceptual especializada.

**Responsabilidad:** aportar las condiciones del Titulo, Normativa y demás restricciones académicas obligatorias relevantes para preparar el Acta.

**Documentation exacta para Visual Paradigm 17:**

> Responsabilidad conceptual que aporta y contrasta las condiciones académicas y normativas aplicables al Acta, incluyendo las derivadas del Titulo y de la Normativa vigente. Permite distinguir condiciones obligatorias de aspectos configurables o de mera valoración. No representa una clase ni un repositorio.

### 5.5. P04 — `Contexto organizativo`

**Tipo:** Responsabilidad conceptual especializada.

**Responsabilidad:** resolver Empresa, Centro o Centros aplicables, Configuracion efectiva y propuestas de Plantilla cuando se utilice.

**Documentation exacta para Visual Paradigm 17:**

> Responsabilidad conceptual que aporta el contexto organizativo necesario para preparar el Acta: Empresa, Centro principal y demás Centros cuando proceda, Configuracion efectiva y, si se utiliza, propuestas pertinentes procedentes de una Plantilla. Ningún valor configurable o de Plantilla puede prevalecer sobre una condición obligatoria.

### 5.6. P05 — `Planificación y recursos`

**Tipo:** Responsabilidad conceptual especializada.

**Responsabilidad:** aportar previsiones suficientes sobre formación, margen temporal, prácticas, recursos, logística y participación esperada sin materializar prematuramente asignaciones o participaciones.

**Documentation exacta para Visual Paradigm 17:**

> Responsabilidad conceptual que aporta previsiones suficientes sobre formación, tiempo, prácticas, recursos, logística y participación esperada para valorar la futura realización del Acta. Mantiene diferenciadas previsión, disponibilidad razonable, asignación efectiva y participación real.

### 5.7. P06 — `Contexto de Examen`

**Tipo:** Responsabilidad conceptual especializada.

**Responsabilidad:** aportar una convocatoria prevista adecuada cuando pueda determinarse o, en su defecto, un horizonte de Examen razonablemente compatible.

**Documentation exacta para Visual Paradigm 17:**

> Responsabilidad conceptual que determina el contexto de Examen necesario para la preparación del Acta. Puede aportar una convocatoria prevista adecuada o, cuando todavía no proceda concretarla, un horizonte razonablemente compatible. No representa participación individual de alumnos en Examen.

### 5.8. P07 — `Valoración económica`

**Tipo:** Responsabilidad conceptual especializada.

**Responsabilidad:** aportar estimaciones económicas pertinentes para apoyar la valoración del Gestor sin crear hechos económicos materializados.

**Documentation exacta para Visual Paradigm 17:**

> Responsabilidad conceptual que aporta, cuando resulte pertinente, estimaciones de ingresos, costes u otras condiciones económicas previsibles como información de apoyo a la decisión del Gestor. No crea ObligacionesEconomicas, Pagos, PagoObligacion ni ApuntesContables y una rentabilidad positiva no constituye una precondición universal.

### 5.9. P08 — `Trazabilidad`

**Tipo:** Responsabilidad conceptual transversal.

**Responsabilidad:** conservar el contexto funcional, la decisión y el Resultado necesarios para interpretar posteriormente qué ocurrió y bajo qué condiciones.

**Documentation exacta para Visual Paradigm 17:**

> Responsabilidad conceptual transversal que conserva la trazabilidad funcional necesaria de la preparación del Acta, de la decisión del Gestor y del Resultado alcanzado. No sustituye el histórico funcional por Auditoria técnica ni convierte por sí misma el Resultado en una nueva entidad de dominio.

---

## 6. Interacción principal

### 6.1. Eje temporal

El recorrido conceptual principal es:

1. el `Gestor` solicita comenzar la creación y preparación;
2. `Preparación del Acta` determina el contexto inicial;
3. si el contexto mínimo no puede identificarse, la interacción termina como preparación pendiente;
4. cuando existe contexto mínimo, se constituye el contexto inicial del Acta;
5. se obtiene el contexto organizativo y, opcionalmente, se incorporan propuestas de Plantilla;
6. se solicitan condiciones académicas y normativas;
7. se solicitan previsiones de planificación y recursos;
8. se determina el contexto de Examen;
9. se obtiene, cuando resulte pertinente, valoración económica previsional;
10. la coordinación integra la información;
11. si la información no es suficiente, se conserva preparación pendiente;
12. si existe impedimento obligatorio, se informa y conserva el contexto sin permitir decisión discrecional que lo neutralice;
13. si no existe impedimento, se presentan al Gestor las condiciones y circunstancias relevantes;
14. el `Gestor` valora la información y decide;
15. si decide no realizar, se conserva la decisión y no se habilitan procesos que exijan Acta preparada;
16. si decide realizar, se comprueba coherencia final;
17. si la coherencia no es suficiente, la preparación permanece pendiente;
18. si es suficiente, se consolida la preparación;
19. se solicita conservación de trazabilidad;
20. se devuelve el Resultado correspondiente al `Gestor`.

### 6.2. Resultados terminales

La Interaction permite distinguir:

* `Acta preparada`;
* `Decisión de no realizar`;
* `Preparación pendiente`.

No deberá crear un Resultado automático `Acta no viable` para circunstancias desfavorables no impeditivas.

---

## 7. Mensajes y replies conceptuales

### 7.1. Criterio

Los mensajes siguientes documentan la interacción temporal consolidada.

Los replies se utilizan cuando el Resultado devuelto es conceptualmente relevante para que la coordinación continúe.

### 7.2. M01 — `Solicitar creación y preparación del Acta`

**Origen:** `Gestor`  
**Destino:** `Preparación del Acta`

**Documentation:**

> Solicita iniciar o continuar la creación y preparación funcional de una nueva Acta para que pueda reunirse la información pertinente y, cuando corresponda, someterse a la decisión del Gestor.

### 7.3. M02 — `Determinar contexto mínimo de creación`

**Origen:** `Preparación del Acta`  
**Destino:** self-message.

**Documentation:**

> Determina si existe información mínima suficiente para identificar el Titulo y el contexto necesario para constituir funcionalmente el Acta sin confundir dicha existencia inicial con una preparación completa.

### 7.4. M03 — `Constituir contexto inicial del Acta`

**Origen:** `Preparación del Acta`  
**Destino:** self-message.

**Documentation:**

> Constituye el contexto funcional inicial de la nueva Acta cuando el Titulo y el contexto mínimo resultan suficientemente identificables. La creación inicial no implica que el Acta esté todavía suficientemente preparada.

### 7.5. M04/R04 — `Solicitar contexto organizativo` / `Contexto organizativo determinado`

**Origen:** `Preparación del Acta`  
**Destino:** `Contexto organizativo`

**Documentation M04:**

> Solicita determinar Empresa, Centro principal y demás Centros aplicables, Configuracion efectiva y demás contexto organizativo pertinente para la nueva Acta.

**Documentation R04:**

> Devuelve el contexto organizativo determinado con el grado de concreción necesario para continuar la preparación, manteniendo diferenciados valores configurables, condiciones concretas y obligaciones superiores.

### 7.6. M05/R05 — `Solicitar propuestas de Plantilla` / `Propuestas pertinentes de Plantilla`

Mensaje condicionado al uso de una Plantilla.

**Documentation M05:**

> Solicita obtener de la Plantilla seleccionada únicamente las propuestas pertinentes que puedan utilizarse como punto de partida para preparar el Acta concreta.

**Documentation R05:**

> Devuelve las propuestas pertinentes de la Plantilla sin convertirlas automáticamente en hechos efectivos ni permitir que prevalezcan sobre condiciones obligatorias.

### 7.7. M06/R06 — `Solicitar condiciones académicas y normativas` / `Condiciones aplicables determinadas`

**Origen:** `Preparación del Acta`  
**Destino:** `Condiciones académicas y normativas`

**Documentation M06:**

> Solicita determinar las condiciones académicas y normativas aplicables al Acta concreta a partir del Titulo, la Normativa y las demás fuentes responsables.

**Documentation R06:**

> Devuelve las condiciones académicas y normativas aplicables, identificando suficientemente aquellas cuyo cumplimiento resulta obligatorio para considerar preparada el Acta.

### 7.8. M07/R07 — `Solicitar previsión de planificación y recursos` / `Previsión de planificación y recursos`

**Origen:** `Preparación del Acta`  
**Destino:** `Planificación y recursos`

**Documentation M07:**

> Solicita una previsión suficiente sobre formación, margen temporal, prácticas, recursos, logística y participación esperada para valorar razonablemente la futura realización del Acta.

**Documentation R07:**

> Devuelve la previsión disponible sin confundir disponibilidad razonable con asignación efectiva ni participación esperada con AlumnoActa existente.

### 7.9. M08/R08 — `Solicitar contexto previsto de Examen` / `Contexto previsto de Examen`

**Origen:** `Preparación del Acta`  
**Destino:** `Contexto de Examen`

**Documentation M08:**

> Solicita determinar el contexto de Examen que resulte suficientemente útil para preparar el Acta, sin exigir una convocatoria concreta cuando todavía sea suficiente un horizonte razonable.

**Documentation R08:**

> Devuelve una convocatoria prevista adecuada cuando puede determinarse o, en su defecto, un horizonte de Examen razonablemente compatible con el desarrollo previo del Acta.

### 7.10. M09/R09 — `Solicitar valoración económica previsional` / `Valoración económica previsional`

Mensaje condicionado a que la dimensión económica resulte pertinente.

**Documentation M09:**

> Solicita una valoración económica previsional suficiente para apoyar la decisión del Gestor sin materializar obligaciones, pagos ni apuntes económicos reales.

**Documentation R09:**

> Devuelve la estimación económica pertinente como circunstancia de valoración, sin convertir automáticamente un resultado desfavorable en impedimento obligatorio ni exigir rentabilidad positiva universal.

### 7.11. M10 — `Integrar información para la decisión`

**Origen:** `Preparación del Acta`  
**Destino:** self-message.

**Documentation:**

> Integra la información académica, normativa, organizativa, temporal, logística, de recursos, participación prevista, Examen y economía que resulte pertinente para determinar si existe base suficiente para la decisión del Gestor.

### 7.12. M11 — `Comprobar impedimentos obligatorios`

**Origen:** `Preparación del Acta`  
**Destino:** self-message.

**Documentation:**

> Comprueba si existe alguna condición obligatoria incumplida o irresuelta que impida consolidar el Acta como suficientemente preparada y que no pueda neutralizarse mediante decisión discrecional.

### 7.13. M12/R12 — `Presentar condiciones para la decisión` / `Decisión sobre realización`

**Origen M12:** `Preparación del Acta`  
**Destino M12:** `Gestor`

**Documentation M12:**

> Presenta al Gestor la información suficiente, los impedimentos descartados y las circunstancias favorables o desfavorables relevantes para que pueda adoptar la decisión funcional sobre la realización del Acta.

**Origen R12:** `Gestor`  
**Destino R12:** `Preparación del Acta`

**Documentation R12:**

> Devuelve la decisión funcional del Gestor de realizar o no realizar el Acta. La decisión responde a los motivos pertinentes valorados por el Gestor y no constituye una conclusión automática del Sistema.

### 7.14. M13 — `Comprobar coherencia final de preparación`

**Origen:** `Preparación del Acta`  
**Destino:** self-message.

**Documentation:**

> Comprueba, después de una decisión positiva, que el contexto obligatorio continúa siendo suficiente y coherente antes de consolidar la preparación del Acta.

### 7.15. M14 — `Consolidar preparación del Acta`

**Origen:** `Preparación del Acta`  
**Destino:** self-message.

**Documentation:**

> Consolida el contexto concreto del Acta como suficientemente preparado únicamente cuando el Gestor ha decidido realizarla y las condiciones obligatorias resultan suficientes y coherentes.

### 7.16. M15/R15 — `Solicitar conservación de trazabilidad` / `Trazabilidad conservada`

**Origen:** `Preparación del Acta`  
**Destino:** `Trazabilidad`

**Documentation M15:**

> Solicita conservar la información funcional necesaria para interpretar posteriormente el contexto de preparación, la decisión del Gestor y el Resultado alcanzado.

**Documentation R15:**

> Confirma la conservación suficiente de la trazabilidad funcional del contexto, la decisión y el Resultado sin sustituirla por un mero registro técnico de Auditoria.

### 7.17. M16 — `Conservar contexto pendiente`

**Origen:** `Preparación del Acta`  
**Destino:** self-message.

**Documentation:**

> Conserva el contexto funcional disponible cuando la preparación no puede consolidarse todavía, manteniendo identificable la causa pertinente sin falsear una Acta preparada ni convertir automáticamente la situación en decisión negativa del Gestor.

### 7.18. M17 — `Conservar decisión de no realizar`

**Origen:** `Preparación del Acta`  
**Destino:** self-message.

**Documentation:**

> Conserva la decisión del Gestor de no realizar el Acta y el contexto funcional necesario, sin presentar el Acta como suficientemente preparada ni habilitar procesos que presupongan dicha condición.

### 7.19. M18 — `Informar Acta preparada`

**Origen:** `Preparación del Acta`  
**Destino:** `Gestor`

**Documentation:**

> Informa al Gestor de que el Acta ha quedado suficientemente preparada después de una decisión positiva, comprobación de coherencia y conservación del contexto funcional necesario.

### 7.20. M19 — `Informar decisión de no realizar`

**Origen:** `Preparación del Acta`  
**Destino:** `Gestor`

**Documentation:**

> Informa al Gestor de que se ha conservado la decisión de no realizar el Acta y de que no se habilitan procesos que exijan una Acta suficientemente preparada.

### 7.21. M20 — `Informar preparación pendiente`

**Origen:** `Preparación del Acta`  
**Destino:** `Gestor`

**Documentation:**

> Informa de que el Acta existe o el estudio ha comenzado pero la preparación no puede consolidarse todavía por información insuficiente, incoherencia o condición obligatoria pendiente o impeditiva.

---

## 8. Alternativas y Combined Fragments

### 8.1. Criterio general

No se creará un Combined Fragment por cada decisión de `DA-008`.

Solo se utilizarán cuando la alternativa modifique de forma relevante la secuencia temporal o la terminación de la Interaction.

### 8.2. CF01 — `Contexto mínimo de creación`

**Operador:** `break`

**Guarda:** `[contexto mínimo insuficiente]`

**Contenido:** M16 → M15/R15 cuando proceda → M20.

**Documentation:**

> Termina la interacción cuando no puede determinarse suficientemente el Titulo o el contexto mínimo necesario para constituir o continuar la preparación del Acta. Conserva el contexto pertinente y devuelve Resultado de preparación pendiente.

### 8.3. CF02 — `Utilización de Plantilla`

**Operador:** `opt`

**Guarda:** `[se utiliza Plantilla pertinente]`

**Contenido:** M05/R05.

**Documentation:**

> Incorpora opcionalmente propuestas pertinentes de una Plantilla como apoyo a la preparación del Acta concreta. La ausencia de Plantilla constituye el recorrido ordinario directo y no requiere un operando alternativo vacío.

### 8.4. CF03 — `Contexto de Examen`

**Operador:** `alt`

**Operandos:**
* `[convocatoria prevista determinable]`
* `[sin convocatoria concreta suficiente]`

**Documentation:**

> Distingue temporalmente la obtención de una convocatoria prevista adecuada de la utilización de un horizonte razonable de Examen cuando todavía no resulte necesario o posible concretar una convocatoria.

### 8.5. CF04 — `Valoración económica pertinente`

**Operador:** `opt`

**Guarda:** `[valoración económica pertinente]`

**Contenido:** M09/R09.

**Documentation:**

> Incorpora la valoración económica previsional únicamente cuando resulte pertinente para la decisión, sin convertirla en requisito universal ni materializar hechos económicos.

### 8.6. CF05 — `Información insuficiente`

**Operador:** `break`

**Guarda:** `[información insuficiente para decidir]`

**Contenido:** M16 → M15/R15 cuando proceda → M20.

**Documentation:**

> Termina la interacción actual cuando la información reunida todavía no permite una decisión suficientemente fundada. El contexto queda pendiente y podrá retomarse posteriormente.

### 8.7. CF06 — `Impedimento obligatorio`

**Operador:** `break`

**Guarda:** `[existe impedimento obligatorio]`

**Contenido:** informar condición impeditiva mediante M20, conservar contexto mediante M16 y trazabilidad cuando proceda.

**Documentation:**

> Termina la preparación sin someter el impedimento a decisión discrecional del Gestor cuando existe una condición obligatoria que impide consolidar el Acta como preparada. Conserva el contexto y comunica preparación pendiente o impeditiva.

### 8.8. CF07 — `Decisión del Gestor`

**Operador:** `alt`

**Operandos:**
* `[decide realizar]`
* `[decide no realizar]`

**Documentation:**

> Representa la decisión funcional del Gestor una vez presentada información suficiente y descartado un impedimento obligatorio. La decisión no es calculada automáticamente por el Sistema.

### 8.9. CF08 — `Coherencia final insuficiente`

**Operador:** `break`, dentro de `[decide realizar]`.

**Guarda:** `[contexto obligatorio insuficiente o incoherente]`

**Contenido:** M16 → M15/R15 cuando proceda → M20.

**Documentation:**

> Interrumpe la consolidación después de una decisión positiva cuando la comprobación final detecta insuficiencia o incoherencia del contexto obligatorio. La decisión positiva no convierte por sí sola el Acta en preparada.

### 8.10. Rama `[decide no realizar]`

Dentro de CF07:

M17 → M15/R15 → M19.

No se ejecutan M13 ni M14.

### 8.11. Rama `[decide realizar]`

Dentro de CF07:

M13 → CF08 si procede → M14 → M15/R15 → M18.

### 8.12. Error de conservación

Si no puede conservarse de forma fiable la decisión o el contexto, CU-009 no permite informar una preparación consolidada satisfactoriamente. Esta interacción no define un Combined Fragment específico adicional para ese fallo y no acredita por ello un tratamiento técnico implementado. No se deduce un nuevo Resultado ni se presume conservación por la mera emisión de una solicitud.

---

## 9. Decisiones de modelado

### 9.1. Responsabilidad coordinadora

`Preparación del Acta` se utiliza para expresar coordinación temporal.

No implica la creación de una clase `PreparacionActa`.

### 9.2. Ausencia de lifeline `Acta`

`Acta` es el sujeto funcional de la interacción, pero no se convierte automáticamente en participante.

Su existencia conceptual no demuestra que intercambie mensajes como responsabilidad diferenciada.

### 9.3. Ausencia de lifeline `Plantilla`

La Plantilla aporta propuestas opcionales. En esta planificación no requiere una lifeline propia porque su intervención puede expresarse mediante la responsabilidad `Contexto organizativo`.

Se reconsiderará solo si el modelado temporal demuestra una colaboración independiente relevante.

### 9.4. Ausencia de lifeline `Alumno`

La preparación puede realizarse sin `AlumnoActa`.

La participación prevista no justifica una lifeline `Alumno`.

### 9.5. Economía previsional

`Valoración económica` representa únicamente información previsional.

No absorbe `PRC-015`.

### 9.6. Planificación y recursos

La lifeline no ejecuta `PRC-010` ni `PRC-011`.

Aporta únicamente la previsión suficiente requerida por CU-009.

### 9.7. Examen

`Contexto de Examen` no representa participación individual ni sustituye `PRC-006`.

### 9.8. Trazabilidad

La trazabilidad se mantiene diferenciada de Auditoria técnica.

### 9.9. Replies

Los replies R04, R05, R06, R07, R08, R09, R12 y R15 se justifican porque el Resultado devuelto modifica o permite continuar la interacción.

No se añadirán replies únicamente por simetría gráfica.

### 9.10. Self-messages

Los self-messages de `Preparación del Acta` representan decisiones o integraciones propias de la responsabilidad coordinadora.

No implican métodos de una futura clase.

### 9.11. Ausencia de concurrencia

La interacción se representa secuencialmente.

La posibilidad de obtener información desde distintas fuentes no demuestra por sí misma concurrencia temporal real ni justifica `par`.

### 9.12. Nombres visibles

Los identificadores `Pxx`, `Mxx`, `Rxx` y `CFxx` pertenecen exclusivamente al documento.

En Visual Paradigm se utilizarán los nombres humanos definidos.

---

## 10. Planificación estructural

### 10.1. Orden horizontal recomendado

De izquierda a derecha:

1. `Gestor`;
2. `Preparación del Acta`;
3. `Contexto organizativo`;
4. `Condiciones académicas y normativas`;
5. `Planificación y recursos`;
6. `Contexto de Examen`;
7. `Valoración económica`;
8. `Trazabilidad`.

Este orden mantiene al actor y coordinación a la izquierda, las fuentes de información en el centro y la conservación transversal al final.

### 10.2. Eje vertical resumido

**Bloque A — Inicio y contexto mínimo**
M01 → M02 → CF01 → M03.

**Bloque B — Obtención de contexto**
M04/R04 → CF02 → M06/R06.

**Bloque C — Previsiones**
M07/R07 → CF03 con M08/R08 → CF04 con M09/R09.

**Bloque D — Integración y posibilidad de decisión**
M10 → CF05 → M11 → CF06.

**Bloque E — Decisión**
M12/R12 → CF07.

**Bloque F — Resultado positivo**
M13 → CF08 → M14 → M15/R15 → M18.

**Bloque G — Resultado negativo**
M17 → M15/R15 → M19.

Los recorridos de preparación pendiente utilizan M16, trazabilidad cuando corresponda y M20.

### 10.3. Jerarquía consolidada de fragmentos

A nivel principal de la Interaction:

* CF01 `Contexto mínimo de creación`;
* CF02 `Utilización de Plantilla`;
* CF03 `Contexto de Examen`;
* CF04 `Valoración económica pertinente`;
* CF05 `Información insuficiente`;
* CF06 `Impedimento obligatorio`;
* CF07 `Decisión del Gestor`.

Dentro del operando `[decide realizar]` de CF07:

* CF08 `Coherencia final insuficiente`.

### 10.4. Checkpoint material

La revisión material distingue nombres, participantes, extremos, tipo de mensaje/reply, operadores, guardas, pertenencia y orden temporal. La evidencia visual y la estructural XMI se complementan y conservan sus límites. El procedimiento y los checkpoints operativos permanecen en la guía de trabajo.

---

## 11. Implementación en Visual Paradigm 17

Las instrucciones operativas, disposición y checkpoints de construcción se conservan en el proyecto de trabajo. La definición semántica y la Documentation permanecen en este documento y sus fuentes responsables. El modelo editable, imágenes y XMI son materializaciones o evidencias, sin adquirir autoridad funcional independiente.

---

## 12. Correspondencia con el modelo

### 12.1. Principio

Los participantes de `DS-008` representan responsabilidades conceptuales.

No deberá deducirse de ellos automáticamente una estructura de clases.

### 12.2. Conceptos especialmente protegidos

La representación no crea por sí misma:

* `PreparacionActa`;
* `ViabilidadActa`;
* `EstudioViabilidad`;
* `DecisionActa`;
* `Rentabilidad`;
* `SolicitudActa`;
* `Preinscripcion`;
* `InteresadoActa`;
* `ReservaPlaza`;
* ni un nuevo `Estado` estructural.

### 12.3. DC-031

La estructura de Configuracion y la resolución de sus valores pertenecen a DOM-003, DOM-004 y al documento DC responsable. DS-008 utiliza ese contrato sin deducir por sus lifelines nuevas clases o campos ni declarar por sí solo abierto o cerrado un diagrama de clases. La disponibilidad por Empresa y la autorización conservan sus responsabilidades diferenciadas.

---

## 13. Revisión formal de la representación material

Los 56 criterios específicos se utilizan junto a DS-000 §17 y las fuentes responsables. La evidencia de ejecución o revisión material identifica su propio alcance, versión y artefactos; este listado no repite como actuales los resultados de contrastes históricos.

1. el nombre es `DS-008 — Crear y preparar un Acta`;
2. la fuente principal es CU-009;
3. DA-008 se utiliza solo como fuente complementaria;
4. el nivel permanece conceptual o de análisis;
5. `Gestor` es actor contextual;
6. `Preparación del Acta` no se interpreta como clase técnica;
7. existen solo participantes con responsabilidad temporal justificada;
8. `Acta` no se convierte automáticamente en lifeline;
9. Plantilla no se convierte automáticamente en lifeline;
10. no existe lifeline `Alumno`;
11. previsión de participantes no crea `AlumnoActa`;
12. previsión de recursos no equivale a asignación;
13. valoración económica no materializa hechos económicos;
14. Examen previsto no equivale a participación individual;
15. Acta existente se diferencia de Acta preparada;
16. el Sistema no adopta la decisión final del Gestor;
17. la decisión se produce después de información suficiente;
18. un impedimento obligatorio se trata antes de la decisión discrecional;
19. circunstancia desfavorable no impeditiva puede llegar a la decisión;
20. Plantilla se representa como opcional;
21. creación directa no necesita operando vacío;
22. convocatoria concreta y horizonte de Examen permanecen diferenciados;
23. la ausencia de valoración económica cuando no sea pertinente es válida;
24. información insuficiente termina como preparación pendiente;
25. impedimento obligatorio no se presenta como decisión negativa voluntaria;
26. decisión de no realizar se diferencia de preparación pendiente;
27. decisión positiva no basta sin coherencia final;
28. solo el recorrido positivo coherente ejecuta consolidación;
29. la trazabilidad no se sustituye por Auditoria;
30. los replies solo existen cuando devuelven Resultado relevante;
31. no se crea un fragmento por cada decisión de DA-008;
32. CF08 está anidado en `[decide realizar]`;
33. no se utiliza `par` sin concurrencia demostrada;
34. los nombres visibles no incluyen Pxx/Mxx/Rxx/CFxx;
35. cada participante tiene Documentation;
36. cada mensaje tiene Documentation;
37. cada Combined Fragment tiene Documentation;
38. las guardas son funcionales y legibles;
39. los `break` terminan realmente el recorrido;
40. las activaciones no sugieren comportamiento técnico;
41. la Note no sustituye estructura incorrecta;
42. se conservan las fronteras con PRC-004, PRC-006, PRC-010, PRC-011, PRC-015 y PRC-017;
43. no se inventan RF o RN nuevos;
44. no se inventan conceptos estructurales;
45. la representación es coherente con RN-ACT-009;
46. la representación es coherente con RN-ACT-010;
47. la representación es coherente con RF-ACT-007;
48. la representación es coherente con PRC-002;
49. la representación es coherente con CU-009;
50. la representación es coherente funcionalmente con DA-008;
51. el XMI confirma participantes y mensajes;
52. el XMI confirma operadores, operandos y anidamientos;
53. la revisión visual permanece diferenciada de la revisión XMI;
54. la materialización Visual Paradigm/XMI no presenta contradicciones con la fuente canónica;
55. la guía permite reconstruir el diagrama sin deducir decisiones esenciales;
56. y cualquier necesidad funcional nueva se corrige primero en su fuente responsable.

---

## 14. Cuestiones abiertas y estado

DS-008 mantiene **1.1 — Consolidado**. La identidad funcional, el nivel y las representaciones canónicas conservan sus responsabilidades. La inclusión documental no acredita una nueva inspección del modelo, imágenes o XMI ni pruebas de aplicación.

Las variantes futuras o decisiones técnicas se resuelven en sus fuentes responsables. Los criterios se verifican con evidencia propia de cada versión y alcance, sin convertir un estado documental en resultado de ejecución.

---



## 15. Referencias del conjunto

- [CU-008](../../05-casos-uso/CU-03-alumnos-instructores/CU-008-Incorporar-un-Alumno-a-un-Acta.md).
- [CU-009](../../05-casos-uso/CU-05-actas/CU-009-Crear-y-preparar-un-Acta.md).
- [PRC-002](../../04-procesos/PRC-002-Crear-y-Preparar-un-Acta.md).
- [PRC-003](../../04-procesos/PRC-003-Incorporar-un-Alumno-a-un-Acta.md).
- [Dominio](../../02-dominio/README.md).
- [Requisitos](../../03-requisitos/README.md).


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
