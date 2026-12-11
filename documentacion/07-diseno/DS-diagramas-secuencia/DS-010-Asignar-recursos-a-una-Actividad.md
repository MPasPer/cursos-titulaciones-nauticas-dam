# DS-010 — Asignar recursos a una actividad

[Imagen del diagrama](<../imagenes/diagramas-secuencia/DS-010 — Asignar recursos a una actividad.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | Asignar recursos a una actividad |
| **Identificador** | `DS-010` |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Fecha de creación** | 2026-09-21 |
| **Última revisión** | 2026-09-22 |
| **Fuente funcional principal** | `CU-011 — Asignar recursos a una actividad` |
| **Proceso principal** | `PRC-011 — Asignar Recursos a una Actividad` |
| **Activity Diagram relacionado** | `DA-010 — Asignar recursos a una actividad` |
| **Nivel** | Conceptual o de análisis |
| **Herramienta objetivo** | Visual Paradigm 17 |

---

## Índice

1. [Propósito](#1-propósito)
2. [Justificación y alcance](#2-justificación-y-alcance)
3. [Fuentes y trazabilidad](#3-fuentes-y-trazabilidad)
4. [Nivel de representación](#4-nivel-de-representación)
5. [Participantes](#5-participantes)
6. [Fronteras temporales y responsabilidades](#6-fronteras-temporales-y-responsabilidades)
7. [Interacción principal prevista](#7-interacción-principal-prevista)
8. [Decisiones iniciales de modelado](#8-decisiones-iniciales-de-modelado)
9. [Relación con Visual Paradigm 17](#9-relación-con-visual-paradigm-17)
10. [Mensajes y replies conceptuales](#10-mensajes-y-replies-conceptuales)
11. [Alternativas y Combined Fragments](#11-alternativas-y-combined-fragments)
12. [Planificación estructural](#12-planificación-estructural)
13. [Relación con la implementación en Visual Paradigm 17](#13-implementación-en-visual-paradigm-17)
14. [Estado de la materialización](#14-estado-de-la-materialización)
15. [Revisión formal conforme a DS-000](#15-revisión-formal-conforme-a-ds-000)

---

## 1. Propósito

`DS-010 — Asignar recursos a una actividad` representa la realización dinámica de las interacciones conceptuales relevantes mediante las que el `Gestor` solicita gestionar la asignación de recursos de una actividad, una responsabilidad coordinadora obtiene y contrasta las condiciones necesarias, presenta alternativas cuando corresponda, recibe la selección del Gestor, reconfirma su validez antes de consolidarla y conserva el Resultado y la evolución funcional de la asignación.

El diagrama complementa a:

* `CU-011 — Asignar recursos a una actividad`;
* `PRC-011 — Asignar Recursos a una Actividad`;
* y `DA-010 — Asignar recursos a una actividad`.

No reproduce mecánicamente el Activity Diagram.

Su aportación específica consiste en hacer visible:

* quién inicia la interacción;
* qué responsabilidad coordina la asignación;
* qué responsabilidades aportan las comprobaciones funcionales necesarias;
* qué solicitudes y respuestas conceptuales se intercambian;
* en qué orden temporal se comprueban condiciones, se presentan alternativas, se selecciona y se reconfirma;
* cómo se repite la evaluación cuando existen varios candidatos o varias necesidades;
* cómo se diferencian mantenimiento, sustitución y finalización;
* cuándo una dependencia externa al alcance debe revisarse sin ser absorbida;
* y cómo se conserva el histórico funcional y se devuelve el Resultado al `Gestor`.

---

## 2. Justificación y alcance

### 2.1. Justificación de existencia

La evaluación independiente realizada conforme a `DS-000` resulta positiva.

`DS-010` aporta información adicional respecto de `DA-010` porque el flujo de actividad no muestra por sí solo con el mismo grado de precisión:

* qué responsabilidad solicita cada comprobación;
* qué Resultado vuelve a la coordinación;
* la colaboración entre evaluación de condiciones y disponibilidad/compatibilidad;
* la intervención temporal del `Gestor` en la selección;
* la reconfirmación posterior a dicha selección;
* la repetición de candidatos y necesidades;
* la separación temporal entre solicitar una finalización y poder liberar realmente el Recurso;
* ni el cierre histórico posterior a la actuación funcional.

Se mantiene expresamente:

**DA existente ≠ DS automático.**

La existencia de `DS-010` se justifica por el valor temporal y colaborativo añadido.

### 2.2. Incluido

El diagrama incluirá conceptualmente:

* solicitud del `Gestor`;
* identificación del contexto de asignación y de la necesidad;
* revisión de una asignación existente cuando corresponda;
* evaluación de la naturaleza propia y adecuación del candidato;
* determinación del periodo completo de compromiso;
* consulta del contexto temporal necesario;
* comprobación de disponibilidad;
* comprobación de compatibilidad;
* comprobación de condiciones especializadas cuando correspondan;
* repetición de candidatos;
* presentación de alternativas válidas;
* selección o confirmación por el `Gestor`;
* reconfirmación previa a consolidar;
* establecimiento, mantenimiento o sustitución de la asignación;
* repetición para varias necesidades;
* identificación de dependencias que deban revisarse;
* finalización únicamente cuando haya terminado el periodo completo de compromiso;
* conservación del histórico funcional;
* trazabilidad;
* e información del Resultado al `Gestor`.

### 2.3. Fuera de alcance

No se representará como comportamiento propio de `DS-010`:

* planificación o reprogramación completa de la actividad;
* ejecución de la actividad;
* utilización efectiva del Recurso;
* realización de una Practica;
* participación individual en una convocatoria de Examen;
* gestión completa de un Desplazamiento;
* gestión general de la capacitación de Instructor;
* mantenimiento general de Buque;
* gestión completa de Documentos;
* mantenimiento general de Normativa;
* gestión de Configuracion;
* administración de Roles o Permisos;
* gestión de comunicaciones;
* gestión económica;
* ni decisiones técnicas de implementación.

### 2.4. Fronteras esenciales

El Sequence Diagram deberá conservar:

**Recurso candidato ≠ Recurso válido.**

**Recurso válido ≠ Recurso seleccionado.**

**Recurso seleccionado ≠ Recurso asignado.**

**Recurso asignado ≠ Recurso utilizado efectivamente.**

**adecuación ≠ disponibilidad.**

**disponibilidad ≠ compatibilidad.**

**planificación ≠ asignación.**

**asignación ≠ Desplazamiento.**

**autorización de seguridad ≠ validez funcional.**

**histórico funcional ≠ Auditoria.**

### 2.5. Periodo completo de compromiso

La disponibilidad no deberá interpretarse únicamente respecto del instante principal de utilización.

Cuando corresponda, el periodo de compromiso podrá abarcar preparación, Desplazamiento de ida, utilización, regreso, descarga, devolución, reacondicionamiento, mantenimiento u otras actuaciones necesarias.

Por tanto, solicitar finalizar una asignación no implica que el Recurso pueda considerarse inmediatamente liberado.

---

## 3. Fuentes y trazabilidad

### 3.1. Fuente funcional principal

`CU-011 — Asignar recursos a una actividad`.

### 3.2. Proceso principal

`PRC-011 — Asignar Recursos a una Actividad`.

### 3.3. Activity Diagram complementario

`DA-010 — Asignar recursos a una actividad`.

No se aplicará transformación mecánica:

`Action → mensaje`

ni:

`Decision Node → Combined Fragment`.

### 3.4. Requisitos funcionales directos

La trazabilidad directa identificada por `CU-011` y `PRC-011` comprende:

* `RF-REC-001`;
* `RF-REC-002`;
* `RF-REC-003`;
* `RF-REC-005`;
* `RF-CAL-001`;
* `RF-NOR-001`;
* `RF-AUD-001`;
* `RF-INS-002`;
* `RF-NOR-002`.

La existencia de estos requisitos no implica una lifeline por requisito.

### 3.5. Reglas de negocio directas

La representación deberá respetar las 19 reglas directas identificadas por la fuente funcional, especialmente:

* contextualidad de `Recurso`;
* adecuación;
* disponibilidad y compatibilidad;
* temporalidad;
* conservación histórica;
* condiciones específicas de Buque;
* compatibilidad Buque–Remolque–Vehiculo;
* Fechas funcionales;
* separación respecto de marcas temporales técnicas;
* histórico independiente de `Auditoria`;
* capacitación, vigencia y alcance del Instructor cuando corresponda;
* y Normativa aplicable según vigencia y ámbito.

Estas reglas restringen el significado de la interacción; no se convertirán mecánicamente en mensajes o participantes.

### 3.6. Marcos documentales

`DS-010` queda subordinado a:

* `DS-000 — Marco de diagramas de secuencia`;
* `CU-000 — Marco General de Casos de Uso`;
* `DA-000 — Marco de Diagramas de Actividad`;
* `NOM-001`;
* `NOM-002`;
* `ARQ-000`;
* y las fuentes vigentes de dominio, requisitos y reglas realmente afectadas.

### 3.7. Cadena principal de trazabilidad

`RN/RF de recursos y contextuales aplicables`

→ `PRC-011`

→ `CU-011`

→ `DA-010`

→ `DS-010`.

La presencia de `DA-010` expresa complementariedad documental y no generación automática.

---

## 4. Nivel de representación

### 4.1. Nivel

`DS-010` se mantendrá en:

**nivel conceptual o de análisis**.

### 4.2. Exclusiones técnicas

No deberán incorporarse prematuramente:

* controladores;
* endpoints;
* rutas;
* repositorios;
* servicios técnicos;
* modelos Eloquent;
* componentes Android;
* clases Java;
* tablas;
* mecanismos de persistencia;
* ni otros participantes de implementación todavía no definidos.

### 4.3. Significado de las lifelines

Las lifelines representan:

* actor funcional;
* responsabilidad coordinadora;
* y responsabilidades conceptuales diferenciadas cuya colaboración temporal aporta claridad.

No implican automáticamente:

* clase;
* interfaz;
* componente;
* servicio técnico;
* tabla;
* paquete;
* ni futura unidad de implementación.

### 4.4. Mensajes y replies

Los mensajes expresarán solicitudes funcionales significativas entre responsabilidades.

Los replies se utilizarán cuando exista una respuesta conceptual directa y temporalmente significativa que deba regresar a la responsabilidad solicitante.

No se crearán replies únicamente por simetría gráfica.

---

## 5. Participantes

### 5.1. Criterio general

La selección inicial busca el conjunto mínimo de responsabilidades capaz de explicar la colaboración temporal sin convertir cada concepto, regla o comprobación en una lifeline.

Se proponen inicialmente **seis participantes**:

1. `Gestor`;
2. `Asignación de recursos`;
3. `Condiciones del recurso`;
4. `Disponibilidad y compatibilidad`;
5. `Dependencias de la asignación`;
6. `Trazabilidad`.

La selección deberá contrastarse durante la planificación de mensajes y la construcción material. Una lifeline solo se conservará si aporta interacción temporal significativa.

No se propone una lifeline independiente `Recurso`, porque Recurso es una función contextual desempeñada por elementos de naturaleza heterogénea y no una responsabilidad coordinadora.

Tampoco se proponen inicialmente lifelines separadas para `Planificación` y `Desplazamiento`: ambos pertenecen a procesos responsables distintos y, dentro de `DS-010`, interesa representar únicamente el contexto o efecto que aportan a la asignación. Si durante la planificación temporal se demostrase que necesitan intercambios diferenciados no absorbibles sin pérdida de significado, deberá revisarse primero esta decisión documental.

### 5.2. P01 — `Gestor`

**Tipo:** Actor contextual.

**Responsabilidad:** iniciar la gestión de recursos, valorar las alternativas funcionalmente válidas, seleccionar o confirmar el Recurso cuando corresponda a su ámbito de decisión, promover mantenimiento, sustitución o finalización y conocer el Resultado alcanzado.

**Reutilización UML:** deberá reutilizarse el Actor UML canónico `Gestor`; no se creará un duplicado.

**Documentation exacta para Visual Paradigm 17:**

> Actor funcional externo que inicia la gestión de recursos de una actividad, valora las alternativas funcionalmente válidas, selecciona o confirma el Recurso cuando la decisión corresponde a su ámbito y conoce el Resultado alcanzado, sin sustituir las comprobaciones funcionales ni disponer por ello de autorización universal.

### 5.3. P02 — `Asignación de recursos`

**Tipo:** Responsabilidad coordinadora conceptual.

**Responsabilidad:** coordinar la interacción completa de asignación, identificar actividad y necesidades, solicitar las comprobaciones necesarias, reunir candidatos válidos, presentar alternativas al Gestor, reconfirmar la selección, establecer, mantener, sustituir o finalizar la asignación y determinar el Resultado funcional.

No representa automáticamente:

* clase `Recurso`;
* servicio técnico;
* controlador;
* repositorio;
* tabla;
* ni componente de implementación.

**Documentation exacta para Visual Paradigm 17:**

> Representa la responsabilidad conceptual que coordina la asignación de recursos de una actividad: identifica el contexto y las necesidades, solicita y reúne las comprobaciones aplicables, presenta alternativas válidas, reconfirma la selección y establece, mantiene, sustituye o finaliza la asignación según corresponda, manteniendo diferenciadas planificación, asignación y utilización efectiva.

### 5.4. P03 — `Condiciones del recurso`

**Tipo:** Responsabilidad conceptual especializada.

**Responsabilidad:** determinar si un candidato conserva su naturaleza propia y satisface las condiciones funcionales necesarias para desempeñar la función requerida, incluyendo cuando corresponda vigencia, capacitación, Documentos, Normativa y otras condiciones especializadas.

Esta responsabilidad evita crear una lifeline distinta para cada naturaleza posible del Recurso.

No decide:

* disponibilidad temporal;
* compatibilidad global con otros recursos;
* selección del Gestor;
* ni consolidación de la asignación.

**Documentation exacta para Visual Paradigm 17:**

> Representa la responsabilidad conceptual que determina si un candidato, conservando su naturaleza propia, resulta adecuado para la función requerida y satisface las condiciones especializadas, de vigencia, capacitación, documentación o normativa que correspondan, sin decidir su disponibilidad temporal ni consolidar la asignación.

### 5.5. P04 — `Disponibilidad y compatibilidad`

**Tipo:** Responsabilidad conceptual especializada.

**Responsabilidad:** comprobar que un candidato permanece disponible durante el periodo completo de compromiso y que resulta compatible con la actividad, lugar, participantes, otros recursos y restricciones aplicables.

Podrá utilizar contexto temporal procedente de planificación y efectos conocidos de Desplazamiento sin asumir la gestión completa de esos procesos.

**Documentation exacta para Visual Paradigm 17:**

> Representa la responsabilidad conceptual que comprueba la disponibilidad de un candidato durante el periodo completo de compromiso y su compatibilidad con la actividad, lugar, participantes, otros recursos y restricciones aplicables, utilizando cuando corresponda contexto de planificación o Desplazamiento sin sustituir sus procesos responsables.

### 5.6. P05 — `Dependencias de la asignación`

**Tipo:** Responsabilidad conceptual de frontera.

**Responsabilidad:** proporcionar o recibir el contexto funcional necesario cuando la asignación depende de hechos gestionados por otros procesos o provoca que estos deban revisarse, especialmente planificación, reprogramación, logística o Desplazamiento.

Su finalidad es conservar visible la frontera:

**utilizar contexto o identificar necesidad de revisión ≠ ejecutar el proceso relacionado.**

No representa un componente genérico de integración ni un servicio técnico.

**Documentation exacta para Visual Paradigm 17:**

> Representa la responsabilidad conceptual de frontera mediante la que la asignación utiliza contexto relevante de otros procesos o identifica que alguno debe revisarse, especialmente planificación, reprogramación, logística o Desplazamiento, sin modificar automáticamente esos procesos ni absorber sus responsabilidades.

### 5.7. P06 — `Trazabilidad`

**Tipo:** Responsabilidad conceptual transversal.

**Responsabilidad:** conservar la evolución funcional necesaria para interpretar asignaciones, mantenimiento, sustituciones, finalizaciones y diferencias posteriores entre asignación y utilización efectiva.

No equivale a `Auditoria`.

No determina la validez de un candidato ni el Resultado de la asignación.

**Documentation exacta para Visual Paradigm 17:**

> Representa la responsabilidad conceptual que conserva la evolución funcional necesaria para reconstruir las asignaciones, revisiones, sustituciones y finalizaciones relevantes y mantener interpretable su contexto histórico, sin sustituir el dominio funcional mediante Auditoria ni determinar por sí misma la validez o el Resultado de la asignación.

### 5.8. Elementos que no se convierten inicialmente en participantes

No se crearán lifelines independientes por la mera presencia de:

* `Recurso`;
* Instructor;
* Buque;
* Vehiculo;
* Remolque;
* Centro;
* lugar;
* Documento;
* Normativa;
* Fecha;
* EventoCalendario;
* Configuracion;
* `Auditoria`;
* Rol;
* Permiso;
* actividad;
* necesidad;
* candidato;
* ni cada Action de `DA-010`.

Si durante el diseño temporal aparece una responsabilidad nueva realmente diferenciada, deberá justificarse antes de incorporarla.

---

## 6. Fronteras temporales y responsabilidades

### 6.1. Adecuación frente a disponibilidad y compatibilidad

`Condiciones del recurso` responde a la pregunta conceptual:

**¿puede este elemento desempeñar válidamente la función requerida según su propia naturaleza y condiciones especializadas?**

`Disponibilidad y compatibilidad` responde a:

**¿puede quedar comprometido durante todo el periodo necesario y coexistir válidamente con el contexto concreto de la actividad?**

Ambas respuestas son necesarias cuando resulten aplicables y ninguna sustituye a la otra.

### 6.2. Selección frente a asignación

`Gestor` podrá seleccionar o confirmar una alternativa válida.

La selección deberá regresar a `Asignación de recursos`.

Después de esa intervención deberá existir una reconfirmación de las condiciones relevantes antes de consolidar.

Por tanto:

**selección del Gestor ≠ asignación consolidada.**

### 6.3. Planificación y Desplazamiento

La interacción podrá necesitar contexto de planificación o detectar la necesidad de revisar planificación o Desplazamiento.

`DS-010` no desarrollará internamente los recorridos completos de esos procesos.

`Dependencias de la asignación` funcionará inicialmente como frontera conceptual para representar esos intercambios sin convertir automáticamente `CU-010`, `PRC-010` o `PRC-012` en lifelines.

### 6.4. Histórico funcional

La actuación funcional —establecer, mantener, sustituir o finalizar— precederá al cierre histórico que corresponda.

`Trazabilidad` conservará el significado necesario sin transformar el histórico funcional en un mero registro técnico de Auditoria.

### 6.5. Finalización

Una solicitud de finalización podrá iniciar la comprobación del periodo pendiente.

Si el Recurso continúa comprometido, la interacción no deberá representarlo como liberado.

Solo cuando el periodo completo haya terminado podrá cerrarse funcionalmente la asignación y conservarse la finalización correspondiente.

---

## 7. Interacción principal prevista

La estructura temporal inicial será:

1. `Gestor` solicita gestionar los recursos de una actividad a `Asignación de recursos`.
2. `Asignación de recursos` identifica actividad, necesidad y contexto relevante.
3. Si existe asignación previa, determina si debe mantenerse, sustituirse o finalizarse.
4. Para una asignación inicial o sustitución, identifica candidatos.
5. Por cada candidato, solicita a `Condiciones del recurso` la comprobación de naturaleza, adecuación y condiciones especializadas.
6. Si el candidato supera esa comprobación, determina el periodo completo de compromiso.
7. Obtiene mediante `Dependencias de la asignación` el contexto externo necesario cuando corresponda.
8. Solicita a `Disponibilidad y compatibilidad` comprobar disponibilidad y compatibilidad durante todo el periodo.
9. Repite la evaluación hasta reunir candidatos válidos o agotar las alternativas.
10. Cuando existan alternativas válidas, `Asignación de recursos` las presenta al `Gestor`.
11. `Gestor` selecciona o confirma el Recurso.
12. `Asignación de recursos` reconfirma las condiciones que puedan haber cambiado.
13. Si la selección continúa siendo válida, establece o sustituye la asignación.
14. Solicita a `Trazabilidad` conservar la evolución funcional correspondiente.
15. Si quedan necesidades de recursos, repite el ciclo para la siguiente necesidad.
16. Determina la cobertura alcanzada e identifica dependencias que deban revisarse sin modificarlas automáticamente.
17. Devuelve al `Gestor` el Resultado funcional.

Los recorridos de mantenimiento y finalización deberán integrarse posteriormente sin duplicar artificialmente la interacción principal.

---

## 8. Decisiones iniciales de modelado

### 8.1. Participantes iniciales

Se parte de seis lifelines.

La cantidad no se considera definitiva hasta cerrar mensajes, replies y Combined Fragments.

### 8.2. Repetición de candidatos

La evaluación de candidatos constituye repetición temporal significativa y es candidata natural a un `loop`.

No se fijará todavía su guarda exacta hasta diseñar conjuntamente los mensajes.

### 8.3. Varias necesidades

El tratamiento de varias necesidades también presenta repetición.

Durante el siguiente bloque deberá decidirse si se representa mediante:

* un `loop` exterior que contenga el ciclo de candidatos;
* una estructura temporal equivalente más legible;
* o una simplificación que preserve la diferencia entre necesidad y candidato.

No deberá duplicarse físicamente todo el corredor por cada necesidad.

### 8.4. Asignación existente

Mantenimiento, sustitución y finalización son alternativas funcionales relevantes.

Deberá evaluarse una estructura `alt` que las represente sin copiar mecánicamente las decisiones de `DA-010`.

### 8.5. Reconfirmación

La pérdida de validez después de la selección es temporalmente significativa.

El diseño deberá permitir volver a alternativas válidas o continuar la búsqueda sin representar una asignación que nunca llegó a consolidarse.

### 8.6. Resultados

`DS-010` deberá conservar los Resultados funcionales establecidos por `CU-011` y representados por `DA-010` sin crear Resultados nuevos únicamente para resolver la estructura del Sequence Diagram.

### 8.7. Ausencia inicial de concurrencia

No se presupone concurrencia por el hecho de que adecuación, disponibilidad y compatibilidad sean comprobaciones distintas.

La secuencia se diseñará inicialmente con orden temporal explícito y solo se introduciría paralelismo si una fuente responsable lo justificase.

---

## 9. Relación con Visual Paradigm 17

### 9.1. Nombre exacto previsto

`DS-010 — Asignar recursos a una actividad`

### 9.2. Documentation exacta prevista para el Sequence Diagram

> Representa la colaboración temporal mediante la que el Gestor solicita gestionar los recursos necesarios para una actividad y la responsabilidad de asignación coordina la comprobación de condiciones, disponibilidad y compatibilidad, presenta alternativas válidas, recibe y reconfirma la selección, establece, mantiene, sustituye o finaliza asignaciones y conserva su evolución funcional, sin confundir asignación con planificación, Desplazamiento ni utilización efectiva.

### 9.3. Orden horizontal inicial

De izquierda a derecha:

1. `Gestor`;
2. `Asignación de recursos`;
3. `Condiciones del recurso`;
4. `Disponibilidad y compatibilidad`;
5. `Dependencias de la asignación`;
6. `Trazabilidad`.

Este orden es una propuesta documental inicial y deberá confirmarse al diseñar los mensajes.

### 9.4. Reutilización

`Gestor` deberá reutilizar el Actor UML canónico existente.

Las restantes lifelines representan responsabilidades conceptuales. Antes de crear elementos reutilizables en el modelo deberá comprobarse si ya existe un elemento conceptual equivalente que deba reutilizarse.

No deberán crearse duplicados únicamente para construir el diagrama.

---

## 10. Mensajes y replies conceptuales

### 10.1. Criterio general

Los mensajes siguientes constituyen la primera planificación documental completa de la Interaction.

Los identificadores `Mxx`, `Rxx` y `CFxx` son auxiliares de construcción y revisión y **no formarán parte de los nombres visibles** en Visual Paradigm 17.

Se utilizan replies cuando una responsabilidad consultada devuelve información necesaria para que `Asignación de recursos` continúe. Las actuaciones internas de coordinación se representan mediante self-messages únicamente cuando aportan significado temporal suficiente.

### 10.2. M01 — `Solicitar gestión de recursos de la actividad`

**Origen:** `Gestor`  
**Destino:** `Asignación de recursos`

**Documentation exacta:**

> Solicita establecer, revisar, mantener, sustituir o finalizar la asignación de los recursos necesarios para una actividad identificable dentro del contexto funcional y de autorización aplicable.

### 10.3. M02 — `Determinar contexto, necesidad y asignación anterior`

**Origen:** `Asignación de recursos`  
**Destino:** self-message

**Documentation exacta:**

> Identifica la actividad, determina la necesidad de Recurso que debe tratarse y recupera, cuando exista, la asignación anterior relevante para interpretar si corresponde una asignación inicial, mantenimiento, sustitución o finalización.

### 10.4. M03 — `Determinar actuación sobre asignación existente`

**Origen:** `Asignación de recursos`  
**Destino:** self-message  
**Condición:** cuando exista una asignación anterior.

**Documentation exacta:**

> Determina si la asignación existente debe revisarse para mantenerla, sustituirla o finalizarla, sin considerar que un cambio de contexto produzca automáticamente una modificación de la asignación.

### 10.5. M04/R04 — `Solicitar comprobación de condiciones del candidato` / `Condiciones del candidato determinadas`

**Origen M04:** `Asignación de recursos`  
**Destino M04:** `Condiciones del recurso`

**Documentation exacta M04:**

> Solicita comprobar si el candidato, conservando su naturaleza propia, resulta adecuado para la función requerida y satisface las condiciones especializadas, de vigencia, capacitación, documentación o normativa que correspondan al contexto.

**Origen R04:** `Condiciones del recurso`  
**Destino R04:** `Asignación de recursos`

**Documentation exacta R04:**

> Devuelve el Resultado de la comprobación de adecuación y condiciones propias del candidato, manteniendo diferenciada esta valoración de su disponibilidad temporal y compatibilidad con el contexto concreto.

### 10.6. M05 — `Determinar periodo completo de compromiso`

**Origen:** `Asignación de recursos`  
**Destino:** self-message  
**Condición:** candidato con condiciones propias suficientes.

**Documentation exacta:**

> Determina el periodo completo durante el que el candidato deberá permanecer comprometido para satisfacer la necesidad, incluyendo cuando corresponda preparación, desplazamientos, utilización, retorno, descarga, devolución, reacondicionamiento, mantenimiento u otras actuaciones necesarias.

### 10.7. M06/R06 — `Solicitar contexto dependiente aplicable` / `Contexto dependiente aportado`

**Origen M06:** `Asignación de recursos`  
**Destino M06:** `Dependencias de la asignación`

**Documentation exacta M06:**

> Solicita el contexto funcional de otros procesos que resulte necesario para valorar la asignación, especialmente planificación, reprogramación, logística o Desplazamiento, sin solicitar que dichos procesos sean ejecutados dentro de esta interacción.

**Origen R06:** `Dependencias de la asignación`  
**Destino R06:** `Asignación de recursos`

**Documentation exacta R06:**

> Devuelve el contexto dependiente relevante que puede utilizarse para valorar la asignación, manteniendo identificada su procedencia y sin convertirlo por sí mismo en una asignación funcional.

### 10.8. M07/R07 — `Solicitar disponibilidad y compatibilidad` / `Disponibilidad y compatibilidad determinadas`

**Origen M07:** `Asignación de recursos`  
**Destino M07:** `Disponibilidad y compatibilidad`

**Documentation exacta M07:**

> Solicita comprobar que el candidato permanece disponible durante todo el periodo de compromiso y resulta compatible con la actividad, lugar, participantes, otros recursos y demás restricciones aplicables.

**Origen R07:** `Disponibilidad y compatibilidad`  
**Destino R07:** `Asignación de recursos`

**Documentation exacta R07:**

> Devuelve la valoración de disponibilidad y compatibilidad del candidato para el periodo y contexto considerados, manteniendo diferenciadas estas condiciones de su adecuación y de cualquier asignación efectiva.

### 10.9. M08 — `Incorporar candidato válido`

**Origen:** `Asignación de recursos`  
**Destino:** self-message  
**Condición:** candidato que satisface las comprobaciones aplicables.

**Documentation exacta:**

> Incorpora el candidato al conjunto de alternativas funcionalmente válidas para la necesidad tratada, sin convertir todavía su condición de candidato válido en selección ni en asignación.

### 10.10. M09 — `Presentar candidatos válidos`

**Origen:** `Asignación de recursos`  
**Destino:** `Gestor`

**Documentation exacta:**

> Presenta al Gestor las alternativas que han superado las comprobaciones funcionales necesarias para que pueda seleccionar o confirmar el Recurso dentro de su ámbito de decisión.

### 10.11. R09 — `Aportar selección de Recurso`

**Origen:** `Gestor`  
**Destino:** `Asignación de recursos`

**Documentation exacta:**

> Aporta la selección o confirmación del Recurso realizada por el Gestor entre las alternativas funcionalmente válidas, sin considerar todavía consolidada la asignación.

### 10.12. M10 — `Reconfirmar condiciones de la selección`

**Origen:** `Asignación de recursos`  
**Destino:** self-message

**Documentation exacta:**

> Reconfirma antes de consolidar la asignación que las condiciones relevantes de la alternativa seleccionada continúan siendo válidas y que no ha aparecido un conflicto sobrevenido que impida utilizar la evaluación anterior.

La reconfirmación podrá apoyarse en las responsabilidades especializadas ya consultadas cuando haya cambiado información relevante. No se duplican mensajes especializados de forma obligatoria si no existe un nuevo intercambio significativo.

### 10.13. M11 — `Establecer o sustituir asignación`

**Origen:** `Asignación de recursos`  
**Destino:** self-message  
**Condición:** selección reconfirmada.

**Documentation exacta:**

> Establece la asignación inicial o sustituye la asignación anterior por el Recurso seleccionado cuando las condiciones continúan siendo válidas, conservando actividad, necesidad, función, periodo, Fechas y contexto funcional que resulten necesarios.

### 10.14. M12 — `Mantener asignación existente`

**Origen:** `Asignación de recursos`  
**Destino:** self-message  
**Condición:** asignación anterior que continúa siendo válida y cuya actuación elegida es mantener.

**Documentation exacta:**

> Mantiene la asignación existente cuando continúa satisfaciendo las condiciones aplicables, evitando crear una asignación artificialmente duplicada y conservando la revisión cuando resulte funcionalmente relevante.

### 10.15. M13 — `Determinar periodo pendiente de compromiso`

**Origen:** `Asignación de recursos`  
**Destino:** self-message  
**Condición:** actuación de finalización.

**Documentation exacta:**

> Determina si permanece alguna parte del periodo completo de compromiso o alguna actuación necesaria que impida considerar liberado al Recurso después de solicitar o valorar la finalización.

### 10.16. M14 — `Finalizar asignación`

**Origen:** `Asignación de recursos`  
**Destino:** self-message  
**Condición:** periodo completo de compromiso finalizado.

**Documentation exacta:**

> Determina el fin funcional de la asignación cuando ha terminado realmente el periodo completo de compromiso, sin eliminar la asignación histórica ni alterar los hechos efectivos anteriores.

### 10.17. M15/R15 — `Solicitar conservación de evolución de la asignación` / `Evolución de la asignación conservada`

**Origen M15:** `Asignación de recursos`  
**Destino M15:** `Trazabilidad`

**Documentation exacta M15:**

> Solicita conservar la evolución funcional necesaria para interpretar la asignación, revisión, mantenimiento, sustitución o finalización realizada y mantener diferenciados asignación histórica, utilización efectiva y Auditoria técnica.

**Origen R15:** `Trazabilidad`  
**Destino R15:** `Asignación de recursos`

**Documentation exacta R15:**

> Confirma la conservación suficiente de la evolución funcional de la asignación y de su contexto histórico, sin sustituir mediante Auditoria los hechos propios del dominio.

### 10.18. M16 — `Determinar necesidades pendientes y cobertura`

**Origen:** `Asignación de recursos`  
**Destino:** self-message

**Documentation exacta:**

> Determina qué necesidades de recursos han quedado cubiertas y cuáles permanecen pendientes, evitando considerar completa la cobertura de la actividad por la mera existencia de una asignación válida.

### 10.19. M17/R17 — `Solicitar dependencias a revisar` / `Dependencias a revisar identificadas`

**Origen M17:** `Asignación de recursos`  
**Destino M17:** `Dependencias de la asignación`

**Documentation exacta M17:**

> Solicita identificar los procesos o elementos dependientes que deban revisarse como consecuencia del Resultado de la asignación, sin autorizar su modificación automática.

**Origen R17:** `Dependencias de la asignación`  
**Destino R17:** `Asignación de recursos`

**Documentation exacta R17:**

> Devuelve las referencias de las dependencias que deben quedar identificadas para revisión por sus procesos responsables, manteniendo diferenciada la detección del efecto de su ejecución efectiva.

### 10.20. M18 — `Informar asignación gestionada`

**Origen:** `Asignación de recursos`  
**Destino:** `Gestor`

**Documentation exacta:**

> Informa al Gestor de que las necesidades necesarias tratadas han quedado cubiertas mediante asignaciones funcionalmente válidas o mediante el mantenimiento válido de las existentes, conservando la evolución correspondiente.

### 10.21. M19 — `Informar asignación parcialmente resuelta`

**Origen:** `Asignación de recursos`  
**Destino:** `Gestor`

**Documentation exacta:**

> Informa al Gestor de que se han conservado o establecido asignaciones válidas para parte de las necesidades, pero permanecen una o más necesidades pendientes que impiden considerar completa la cobertura de recursos.

### 10.22. M20 — `Informar asignación no consolidada`

**Origen:** `Asignación de recursos`  
**Destino:** `Gestor`

**Documentation exacta:**

> Informa al Gestor de que no ha podido consolidarse una asignación válida para la necesidad o conjunto de necesidades tratadas, conservando cuando sea posible la causa y las actuaciones posteriores que deban considerarse.

### 10.23. M21 — `Informar asignación finalizada`

**Origen:** `Asignación de recursos`  
**Destino:** `Gestor`

**Documentation exacta:**

> Informa al Gestor de que la asignación ha finalizado después de concluir realmente el periodo completo de compromiso, manteniendo conservado su significado histórico.

### 10.24. M22 — `Informar Recurso todavía comprometido`

**Origen:** `Asignación de recursos`  
**Destino:** `Gestor`

**Documentation exacta:**

> Informa al Gestor de que la asignación no puede finalizar todavía porque el Recurso continúa comprometido por alguna parte del periodo o por actuaciones necesarias posteriores a la actividad principal.

### 10.25. Resultado de la revisión de participantes mediante mensajes

El catálogo confirma interacción propia para las seis lifelines:

* `Gestor` inicia, selecciona o confirma y recibe el Resultado;
* `Asignación de recursos` coordina e integra;
* `Condiciones del recurso` responde a M04 mediante R04;
* `Disponibilidad y compatibilidad` responde a M07 mediante R07;
* `Dependencias de la asignación` interviene tanto aportando contexto mediante M06/R06 como identificando efectos posteriores mediante M17/R17;
* `Trazabilidad` conserva la evolución mediante M15/R15.

Por tanto:

**participantes confirmados documentalmente = 6.**

No se identifica actualmente una lifeline redundante que deba fusionarse antes de construir los Combined Fragments.

---

## 11. Alternativas y Combined Fragments

### 11.1. Criterio general

No se trasladan automáticamente los Decision Nodes de `DA-010`.

Solo se crea un Combined Fragment cuando una alternativa modifica de forma relevante:

* el orden de mensajes;
* la repetición;
* el comportamiento opcional;
* o la terminación de la Interaction.

### 11.2. CF01 — `Contexto insuficiente`

**Operador:** `break`

**Guardas de aplicación:** `[actividad no identificable]`, `[necesidad insuficientemente definida]` o `[información imprescindible insuficiente]`.

**Contenido:** M20 y terminación del recorrido.

**Documentation exacta:**

> Termina la interacción cuando no existe contexto suficiente para gestionar una asignación interpretable, informando un Resultado no consolidado sin inventar actividad, necesidad, candidato ni condiciones funcionales.

### 11.3. CF02 — `Actuación sobre asignación existente`

**Operador:** `alt`

**Condición de entrada:** existe asignación anterior relevante.

**Operandos:**

* `[mantener]`;
* `[sustituir]`;
* `[finalizar]`.

**Documentation exacta:**

> Distingue las actuaciones posibles sobre una asignación existente después de revisar su contexto: mantenerla cuando continúa siendo válida, sustituirla cuando debe utilizarse otra alternativa o finalizarla cuando el Recurso deja de ser necesario y puede evaluarse su liberación.

La ausencia de asignación anterior no atraviesa CF02 y continúa directamente por el recorrido de asignación inicial.

### 11.4. CF03 — `Finalización de la asignación`

**Operador:** `alt`

**Ubicación:** dentro de CF02 `[finalizar]`, después de M13.

**Operandos:**

* `[continúa comprometido]` → M22 y terminación del recorrido;
* `[periodo completo finalizado]` → M14 → M15/R15 → M21 y terminación del recorrido.

**Documentation exacta:**

> Diferencia la solicitud o valoración de finalización de la liberación efectiva del Recurso, permitiendo finalizar la asignación únicamente cuando ha terminado el periodo completo de compromiso y conservando su evolución histórica.

El operando `[continúa comprometido]` termina ese recorrido sin ejecutar M14.

### 11.5. CF04 — `Necesidades de recursos`

**Operador:** `loop`

**Guarda inicial propuesta:** `[mientras existan necesidades de recursos por tratar]`.

**Contenido conceptual:** determinación de la necesidad → asignación inicial, mantenimiento o sustitución → determinación de cobertura de la necesidad.

**Documentation exacta:**

> Repite el tratamiento funcional para cada necesidad de recursos que deba resolverse, manteniendo diferenciada cada necesidad de los candidatos que puedan satisfacerla y evitando duplicar físicamente el recorrido completo en el diagrama.

CF04 constituye el `loop` exterior del recorrido ordinario de cobertura.

**Decisión del segundo pase:** CF02 no envuelve materialmente a CF04. Cuando la actuación sea `[sustituir]`, la rama abandona la decisión sobre la asignación existente y entra en el mismo corredor de CF04/CF05 utilizado por una asignación inicial. De este modo, sustitución y asignación inicial reutilizan la evaluación de necesidades y candidatos sin duplicar fragmentos ni crear un anidamiento artificial.

### 11.6. CF05 — `Evaluación de candidatos`

**Operador:** `loop`

**Ubicación:** dentro de CF04 cuando la necesidad requiera asignación inicial o sustitución.

**Guarda inicial propuesta:** `[mientras existan candidatos por evaluar y deba continuarse la búsqueda]`.

**Contenido:** M04/R04 →, cuando proceda, M05 → CF06 → M07/R07 → CF07 → M08.

**Documentation exacta:**

> Repite la evaluación de candidatos para una necesidad hasta reunir alternativas funcionalmente válidas suficientes o agotar las opciones disponibles, sin confundir candidato evaluado, candidato válido, Recurso seleccionado y Recurso asignado.

### 11.7. CF06 — `Contexto dependiente aplicable`

**Operador:** `opt`

**Ubicación:** dentro de CF05, después de M05 y antes de M07.

**Guarda:** `[se requiere contexto de otros procesos]`.

**Contenido:** M06/R06.

**Documentation exacta:**

> Obtiene, cuando resulte necesario, contexto de planificación, reprogramación, logística, Desplazamiento u otros procesos relacionados para valorar el candidato, sin ejecutar ni modificar automáticamente esos procesos.

### 11.8. CF07 — `Candidato funcionalmente válido`

**Operador:** `opt`

**Ubicación:** dentro de CF05, después de las comprobaciones aplicables.

**Guarda:** `[candidato adecuado, disponible, compatible y con condiciones aplicables satisfechas]`.

**Contenido:** M08.

**Documentation exacta:**

> Incorpora al conjunto de alternativas válidas únicamente los candidatos que han satisfecho las comprobaciones funcionales aplicables, manteniendo fuera del conjunto a los descartados sin convertir cada causa de descarte en una terminación independiente.

Los candidatos descartados continúan por la siguiente iteración de CF05 cuando exista otra alternativa.

### 11.9. CF08 — `Disponibilidad de alternativas válidas`

**Operador:** `alt`

**Ubicación:** después de CF05 y antes de presentar alternativas al `Gestor`.

**Operandos:**

* `[existen candidatos válidos]` → M09/R09 → M10 → CF09;
* `[sin candidatos válidos]` → registrar necesidad pendiente dentro de la coordinación y continuar CF04 cuando existan otras necesidades.

**Documentation exacta:**

> Distingue una necesidad para la que existen alternativas funcionalmente válidas de otra que permanece sin cobertura después de evaluar los candidatos disponibles, evitando crear una asignación inválida por agotamiento de alternativas.

No se informa todavía M20 en cada necesidad fallida, porque pueden existir otras necesidades que sí queden cubiertas; el Resultado global se determina después de CF04.

### 11.10. CF09 — `Validez de la selección reconfirmada`

**Operador:** `alt`

**Ubicación:** dentro de CF08 `[existen candidatos válidos]`, después de M10.

**Operandos:**

* `[selección continúa válida]` → M11;
* `[selección deja de ser válida y quedan alternativas válidas]` → volver a M09 para presentar al Gestor el conjunto actualizado;
* `[selección deja de ser válida y deben reevaluarse candidatos]` → volver a CF05.

**Documentation exacta:**

> Comprueba el efecto temporal de la reconfirmación posterior a la selección: solo permite consolidar la asignación cuando la alternativa elegida continúa siendo válida y devuelve el recorrido a las alternativas o a la evaluación cuando aparece un conflicto sobrevenido.

CF09 no vuelve a pedir una decisión al `Gestor` si la misma selección sigue siendo válida. Si la alternativa deja de ser válida, nunca se consolida automáticamente otra opción: cuando quedan alternativas ya válidas se vuelve a M09/R09; cuando la pérdida de validez obliga a repetir comprobaciones se vuelve a CF05. Si la reevaluación agota las alternativas, la necesidad queda pendiente y el Resultado global se determina al finalizar CF04.

### 11.11. CF10 — `Conservación de evolución de la asignación`

**Operador:** `opt`

**Guarda:** `[mantenimiento con revisión funcionalmente relevante]`.

**Contenido:** M15/R15.

**Documentation exacta:**

> Conserva la evolución funcional cuando establecer, mantener, sustituir, revisar o finalizar una asignación produzca información necesaria para interpretar su historia, sin crear un hecho artificial por una comprobación carente de relevancia funcional.

**Decisión del segundo pase:** CF10 se reserva únicamente para el mantenimiento sin cambio cuando la revisión posea relevancia funcional conforme a `CU-011`.

M15/R15 se sitúa **fuera de CF10 y de forma obligatoria** después de M11 cuando se establece o sustituye una asignación, y después de M14 cuando se finaliza. En sustitución y finalización la conservación histórica no es opcional. Esto evita que un `opt` sugiera que puede omitirse la evolución necesaria de una actuación que modifica el estado funcional.

### 11.12. CF11 — `Dependencias derivadas`

**Operador:** `opt`

**Guarda:** `[existen dependencias que deben revisarse]`.

**Contenido:** M17/R17.

**Documentation exacta:**

> Identifica los procesos o elementos que deben revisarse como consecuencia del Resultado de la asignación y conserva sus referencias sin modificar automáticamente planificación, Desplazamiento u otros ámbitos responsables.

### 11.13. CF12 — `Resultado de asignación`

**Operador:** `alt`

**Ubicación:** después de CF04, M16 y CF11.

**Operandos:**

* `[cobertura completa]` → M18;
* `[cobertura parcial]` → M19;
* `[sin asignación consolidada]` → M20.

**Documentation exacta:**

> Encamina el Resultado global ya determinado después de tratar las necesidades de recursos, informando de forma mutuamente excluyente cobertura completa, cobertura parcial o ausencia de asignación consolidada sin volver a decidir la validez de los candidatos.

CF12 es un encaminamiento estructural del Resultado ya producido por el recorrido anterior, no una nueva decisión funcional.

### 11.14. Fragmentos no previstos

No se prevén inicialmente:

* `par`;
* un `alt` independiente por cada causa concreta de descarte;
* un fragmento por cada tipo de Recurso;
* un fragmento específico para Documento, Normativa, Instructor, Buque, Vehiculo o Remolque;
* ni un fragmento que convierta la utilización efectiva en parte de la asignación.

---

## 12. Planificación estructural

### 12.1. Orden horizontal confirmado documentalmente

De izquierda a derecha:

1. `Gestor`;
2. `Asignación de recursos`;
3. `Condiciones del recurso`;
4. `Disponibilidad y compatibilidad`;
5. `Dependencias de la asignación`;
6. `Trazabilidad`.

El orden mantiene al actor y a la coordinación a la izquierda, las responsabilidades de validación en el centro y las fronteras/dependencias y conservación transversal hacia la derecha.

### 12.2. Eje vertical — Bloque A: inicio y contexto

M01 → M02 → CF01 cuando proceda.

Si existe asignación anterior:

M03 → CF02.

Si no existe asignación anterior:

continuar directamente al tratamiento de necesidades mediante CF04.

### 12.3. Eje vertical — Bloque B: asignación existente

Dentro de CF02:

**`[mantener]`**

→ M12  
→ CF10 con M15/R15 únicamente cuando la revisión posea relevancia funcional  
→ continuar con M16 o con la siguiente necesidad cuando existan varias.

**`[sustituir]`**

→ salir de CF02 y entrar en el corredor común CF04/CF05 para evaluar y seleccionar una alternativa  
→ M11  
→ M15/R15 obligatorio para conservar la evolución respecto de la asignación anterior.

**`[finalizar]`**

→ M13  
→ CF03.

En CF03:

* `[continúa comprometido]` → M22 y termina el recorrido de finalización;
* `[periodo completo finalizado]` → M14 → M15/R15 → M21 y termina el recorrido de finalización.

La finalización no atraviesa CF12 porque posee Resultado terminal propio `Asignación finalizada`. El Resultado `Recurso todavía comprometido` informa que la finalización solicitada no puede completarse todavía y no crea un quinto Resultado funcional de DA-010: materialmente representa una asignación que permanece vigente.

### 12.4. Eje vertical — Bloque C: tratamiento de necesidades

CF04 `Necesidades de recursos` constituye el loop exterior.

Para cada necesidad que requiera asignación inicial o sustitución:

→ identificar candidatos dentro de la coordinación  
→ CF05 `Evaluación de candidatos`.

### 12.5. Eje vertical — Bloque D: evaluación de candidatos

Dentro de CF05:

M04/R04.

Si las condiciones propias no son suficientes:

→ siguiente candidato.

Si son suficientes:

M05  
→ CF06 M06/R06 cuando se requiera contexto dependiente  
→ M07/R07.

Si disponibilidad o compatibilidad no son suficientes:

→ siguiente candidato.

Si las comprobaciones aplicables son satisfactorias:

→ CF07 con M08.

La secuencia conserva:

**condiciones propias → periodo → contexto dependiente cuando corresponda → disponibilidad/compatibilidad → candidato válido.**

No presupone concurrencia.

### 12.6. Eje vertical — Bloque E: selección y reconfirmación

Después de CF05:

CF08.

En `[existen candidatos válidos]`:

M09  
→ R09  
→ M10  
→ CF09.

En CF09 `[selección continúa válida]`:

M11  
→ CF10.

En `[selección deja de ser válida]`:

→ volver a alternativas restantes o a la evaluación necesaria; si debe elegirse otra alternativa, se vuelve a M09/R09 antes de consolidar.

En CF08 `[sin candidatos válidos]`:

→ la necesidad queda pendiente  
→ CF04 continúa si existen otras necesidades.

### 12.7. Eje vertical — Bloque F: varias necesidades y cobertura

Al finalizar cada iteración de CF04 se conserva si la necesidad ha quedado:

* cubierta;
* o pendiente.

Finalizado CF04:

M16 `Determinar necesidades pendientes y cobertura`.

La existencia de una asignación válida no implica automáticamente cobertura completa.

### 12.8. Eje vertical — Bloque G: dependencias y Resultado

Después de M16:

CF11 con M17/R17 cuando existan dependencias que deban revisarse.

Después:

CF12 `Resultado de asignación`:

* `[cobertura completa]` → M18;
* `[cobertura parcial]` → M19;
* `[sin asignación consolidada]` → M20.

Los recorridos de CF01 y CF03 terminan antes de este cierre cuando corresponda.

### 12.9. Jerarquía inicial de Combined Fragments

A nivel principal:

* CF01 `Contexto insuficiente` — `break`;
* CF04 `Necesidades de recursos` — `loop`;
* CF11 `Dependencias derivadas` — `opt`;
* CF12 `Resultado de asignación` — `alt`.

Condicionado a asignación existente:

* CF02 `Actuación sobre asignación existente` — `alt`;
* dentro de `[finalizar]`, CF03 `Finalización de la asignación` — `alt`.

Dentro de CF04, cuando se necesita asignación inicial o sustitución:

* CF05 `Evaluación de candidatos` — `loop`;
* dentro de CF05, CF06 `Contexto dependiente aplicable` — `opt`;
* dentro de CF05, CF07 `Candidato funcionalmente válido` — `opt`;
* después de CF05, CF08 `Disponibilidad de alternativas válidas` — `alt`;
* dentro de CF08 `[existen candidatos válidos]`, CF09 `Validez de la selección reconfirmada` — `alt`;
* CF10 `Conservación de evolución de la asignación` — `opt`, únicamente para mantenimiento sin cambio con revisión funcionalmente relevante.

M15/R15 queda fuera de CF10 y es obligatorio después de establecer o sustituir mediante M11 y después de finalizar mediante M14.

La materialización deberá revisar especialmente el solapamiento visual entre CF02 y CF04: la sustitución de una asignación existente reutiliza el mismo corredor de necesidades/candidatos que la asignación inicial y no debe duplicarlo.

### 12.10. Activaciones conceptuales

Se prevé:

* una activación conceptual principal sobre `Asignación de recursos` desde M01 hasta el mensaje terminal correspondiente;
* activaciones breves en `Condiciones del recurso` entre M04 y R04;
* activaciones breves en `Disponibilidad y compatibilidad` entre M07 y R07;
* activaciones breves en `Dependencias de la asignación` entre M06/R06 y, separadamente, M17/R17;
* activaciones breves en `Trazabilidad` entre M15 y R15.

`Gestor` no necesita una activación prolongada.

Las activaciones no representan thread, método, transacción, bloqueo, sesión ni duración física.

### 12.11. Cobertura horizontal de fragmentos

Los Combined Fragments podrán extenderse horizontalmente sobre todas las lifelines cuando ello mejore:

* lectura;
* alineación;
* estabilidad visual;
* y comparación de regiones.

La cobertura gráfica no implica participación funcional de todas las lifelines.

La participación real se determina por mensajes, replies, guardas y Documentation.

### 12.12. Note UML funcional

Se considera útil una Note breve asociada a `Asignación de recursos`.

**Encabezado recomendado:**

`Fronteras de la asignación`

**Texto exacto previsto:**

`Un candidato válido no es todavía un Recurso asignado. La selección del Gestor debe reconfirmarse antes de consolidar la asignación. La asignación no implica utilización efectiva y el Recurso solo puede considerarse liberado cuando finaliza el periodo completo de compromiso. Planificación, Desplazamiento e histórico funcional conservan sus responsabilidades propias.`

La Note no constituye regla nueva, requisito nuevo ni fuente funcional independiente.

### 12.13. Revisión de participantes después del diseño temporal

El diseño conjunto de mensajes y fragmentos confirma provisionalmente los seis participantes.

En particular, `Dependencias de la asignación` justifica lifeline propia porque interviene en dos colaboraciones temporalmente diferenciadas:

* aportar contexto externo necesario antes de valorar disponibilidad/compatibilidad;
* e identificar dependencias que deben revisarse después de determinar el efecto de la asignación.

`Condiciones del recurso` y `Disponibilidad y compatibilidad` permanecen separadas porque responden a preguntas funcionales distintas y sus replies condicionan momentos diferentes del corredor de candidatos.

No se identifica necesidad de añadir una séptima lifeline.

---

## 13. Implementación en Visual Paradigm 17

La construcción material de este Sequence Diagram se mantiene en la capa de implementación:

`DS-010-Implementacion-Visual-Paradigm.md` (referencia de trabajo: `../../../implementacion/visual-paradigm/diagramas-secuencia/DS-010-Implementacion-Visual-Paradigm.md`)

`DS-010` conserva la definición canónica de participantes, mensajes, replies, Combined Fragments, guardas, responsabilidades, orden lógico, trazabilidad y `Documentation` que corresponda. La guía enlazada y `NOM-004` conservan el procedimiento concreto de materialización, revisión visual, contraste XMI y exportaciones.

El modelo editable, las imágenes y el XMI son materializaciones y evidencias de contraste; no constituyen fuentes canónicas independientes.

## 14. Estado de la materialización

### 14.1. Estado actual

`DS-010 — Asignar recursos a una actividad` permanece en:

**Versión 1.0 — Consolidado.**

### 14.2. Decisiones estabilizadas documentalmente

Quedan definidos:

* justificación, alcance, fuentes y nivel;
* seis participantes;
* Documentation exacta de participantes y del Sequence Diagram;
* interacción temporal principal;
* M01–M22;
* replies R04, R06, R07, R09, R15 y R17;
* CF01–CF12;
* dos loops diferenciados: necesidades y candidatos;
* recorrido de asignación existente;
* mantenimiento, sustitución y finalización;
* reconfirmación posterior a la selección;
* imposibilidad y cobertura parcial;
* dependencias anteriores y posteriores a la asignación;
* activaciones conceptuales;
* Note UML funcional;
* orden horizontal;
* eje vertical por bloques;
* y jerarquía inicial de Combined Fragments.

### 14.3. Segundo pase estructural

Se ha completado el segundo pase estructural contrastando el diseño temporal con `CU-011` y con el precedente reciente `DS-009`.

Quedan estabilizadas las siguientes decisiones:

1. **CF02 no envuelve CF04.** La sustitución abandona la decisión sobre la asignación existente y reutiliza el mismo corredor de necesidades/candidatos de la asignación inicial.
2. **CF09 conserva dos necesidades de continuación sin dibujar retornos hacia arriba.** Si quedan alternativas válidas conserva la necesidad de una nueva selección; si deben repetirse comprobaciones conserva la necesidad de reevaluar candidatos. En ambos casos el `loop — Necesidades de recursos` reutiliza el corredor correspondiente en una nueva iteración aplicable. Nunca se consolida automáticamente una alternativa distinta de la seleccionada.
3. **M15/R15 deja de ser opcional en cambios de estado.** Es obligatorio después de establecer/sustituir mediante M11 y después de finalizar mediante M14. CF10 queda reservado al mantenimiento sin cambio cuando la revisión tenga relevancia funcional.
4. **M22 termina el recorrido de finalización no completada.** No continúa hacia CF12 ni produce `Asignación finalizada`; la asignación permanece vigente.
5. **CF12 conserva únicamente los tres Resultados ordinarios de cobertura.** `Asignación finalizada` mantiene su recorrido terminal propio.
6. **No se añade `par`.** No existe fuente funcional que exija concurrencia.
7. **Se conservan CF01–CF12.** La cantidad de fragmentos es elevada pero cada uno expresa una diferencia temporal útil; fusionarlos ahora ocultaría la separación entre necesidades, candidatos, selección, reconfirmación, conservación y Resultado.

### 14.4. Guía específica de implementación

La guía específica de implementación conserva de forma autocontenida la construcción material en Visual Paradigm 17.

La guía incorpora:

* creación del Sequence Diagram;
* reutilización del Actor canónico `Gestor`;
* creación de las cinco lifelines conceptuales restantes;
* orden horizontal;
* mensajes, replies y self-messages;
* CF01–CF12;
* operadores, guardas y anidamientos;
* terminaciones;
* activaciones conceptuales;
* Note UML;
* `Documentation exacta` junto a cada elemento;
* y checkpoints amplios mediante JPG y XMI.

### 14.5. Estado consolidado

La construcción material y sus checkpoints fueron completados posteriormente y se encuentran consolidados.

Los pasos operativos, el orden de los bloques y las comprobaciones mediante JPG/XMI se conservan en `DS-010-Implementacion-Visual-Paradigm.md`. Este apartado registra únicamente el estado alcanzado y no prescribe una actuación futura.

---

## 15. Revisión formal conforme a DS-000

### 15.1. Cierre de la construcción material y segundo checkpoint

La construcción material de:

`DS-010 — Asignar recursos a una actividad`

ha sido completada en Visual Paradigm 17.

La revisión se ha realizado contrastando:

* esta fuente canónica y sus fuentes funcionales responsables;
* la representación visual final aportada mediante JPG;
* el XMI final `fav(3).xmi`;
* y la guía específica de implementación como registro del procedimiento material.

La revisión visual confirma:

* seis participantes en el orden previsto;
* `Gestor` como actor contextual;
* responsabilidad coordinadora `Asignación de recursos`;
* responsabilidades diferenciadas de condiciones, disponibilidad y compatibilidad, dependencias y trazabilidad;
* recorrido temprano de contexto insuficiente;
* tratamiento de asignación existente mediante mantenimiento, sustitución o finalización;
* finalización condicionada por el periodo completo de compromiso;
* repetición de necesidades;
* repetición de evaluación de candidatos;
* selección y reconfirmación diferenciadas;
* conservación explícita de la necesidad de nueva selección cuando la alternativa elegida pierde validez pero quedan alternativas;
* conservación explícita de la necesidad de reevaluar candidatos cuando el conjunto disponible deja de ser suficiente;
* determinación posterior de cobertura;
* identificación opcional de dependencias a revisar;
* tres Resultados ordinarios mutuamente excluyentes;
* y la Note `Fronteras de la asignación`.

El contraste XMI confirma la existencia material de los participantes, mensajes, replies, self-messages, Combined Fragments, operandos, guardas y relaciones de contención relevantes.

En particular, la rectificación realizada durante la construcción evita representar mediante flechas de retorno propias de un Activity Diagram la pérdida sobrevenida de validez de una selección. La necesidad pendiente se conserva mediante self-messages explícitos y la repetición permanece gobernada por el `loop` funcional correspondiente.

Resultado:

**construcción material = completada.**

**revisión visual = satisfactoria.**

**contraste XMI = satisfactorio.**

**correspondencia de la materialización Visual Paradigm/XMI con la fuente canónica = satisfactoria.**

**correcciones materiales bloqueantes = 0.**

Por tanto:

**segundo checkpoint material = superado.**

`DS-010` pasa a:

**Versión 1.0 — Consolidado.**

### 15.2. Método de revisión formal

Cumplidas las condiciones materiales previas, se inicia la revisión formal conforme a los **36 criterios de calidad vigentes de §17 de `DS-000 — Marco de diagramas de secuencia`**.

La revisión combina:

* `DS-010`;
* representación material en Visual Paradigm 17;
* JPG final;
* XMI final `fav(3).xmi`;
* `CU-011 — Asignar recursos a una actividad`;
* `DA-010 — Asignar recursos a una actividad`;
* `PRC-011 — Asignar Recursos a una Actividad`;
* fuentes RF y RN referenciadas por el caso;
* documentación de dominio vigente;
* fronteras con planificación y Desplazamiento;
* `DS-000`;
* `NOM-001`;
* `NOM-002`;
* y `ARQ-000`.

El XMI se utiliza como comprobación estructural complementaria y no como fuente funcional independiente.

La revisión se realizará en **tres bloques amplios de 12 criterios**:

1. criterios 1–12;
2. criterios 13–24;
3. criterios 25–36.

Cada criterio se clasifica individualmente como:

* satisfecho;
* requiere corrección;
* o no aplicable con justificación expresa.

### 15.3. Revisión formal — criterios 1–12

1. **Satisfecho.** Existe una necesidad real que justifica `DS-010`: la colaboración temporal entre el `Gestor`, la coordinación de asignación y las responsabilidades especializadas aporta información que `CU-011` y `DA-010` no expresan con la misma precisión, especialmente en selección, reconfirmación, pérdida sobrevenida de validez, conservación histórica y dependencias.

2. **Satisfecho.** La fuente principal está identificada de forma estable como `CU-011 — Asignar recursos a una actividad`.

3. **Satisfecho.** Las fuentes directas y contextuales relevantes están identificadas, incluyendo `PRC-011`, `DA-010`, RF, RN, dominio, planificación y Desplazamiento cuando actúan como contexto o frontera.

4. **Satisfecho.** Los precedentes de la familia DS se han utilizado únicamente como apoyo de representación y contraste. El comportamiento de `DS-010` se ha derivado de las fuentes activas responsables y no de una traslación automática de documentación histórica o de otro Sequence Diagram.

5. **Satisfecho.** El nivel está declarado expresamente como **conceptual o de análisis**.

6. **Satisfecho.** Los seis participantes poseen responsabilidades comprensibles y diferenciadas: `Gestor`, `Asignación de recursos`, `Condiciones del recurso`, `Disponibilidad y compatibilidad`, `Dependencias de la asignación` y `Trazabilidad`.

7. **Satisfecho.** `Gestor` reutiliza el Actor UML canónico vigente y no se ha creado un segundo actor específico para `DS-010`.

8. **Satisfecho.** No se han inventado clases, servicios, controladores, repositorios, endpoints, componentes técnicos ni responsabilidades de implementación. Las lifelines no actor representan responsabilidades conceptuales propias del nivel declarado.

9. **Satisfecho.** Los conceptos del dominio que intervienen como información o sujetos funcionales —entre ellos Recurso, Instructor, Buque, Vehiculo, Remolque, Centro, Documento, Normativa, Fecha o Configuracion— no se han convertido automáticamente en lifelines.

10. **Satisfecho.** Los mensajes expresan solicitudes, aportaciones, decisiones o conservación de efectos funcionales coherentes con el nivel conceptual. No describen llamadas técnicas, persistencia, API, base de datos ni implementación.

11. **Satisfecho.** Los self-messages representan actuaciones internas temporalmente relevantes de la responsabilidad `Asignación de recursos`, entre ellas determinar contexto, periodo de compromiso, mantener/finalizar/establecer asignación, reconfirmar la selección y conservar el estado pendiente de nueva selección o reevaluación. No se utilizan como relleno gráfico.

12. **Satisfecho.** Los replies conceptuales representan respuestas directas a solicitudes previas: condiciones del candidato, contexto dependiente, disponibilidad y compatibilidad, selección aportada por el Gestor, evolución conservada y dependencias identificadas. El XMI y la representación material permiten distinguirlos de mensajes ordinarios en sentido contrario.

**Resultado — criterios 1–12 = 12/12 satisfechos.**

No se identifica en este bloque:

* corrección funcional pendiente;
* participante injustificado;
* duplicación de Actor;
* lifeline técnica accidental;
* mensaje situado en un nivel impropio;
* self-message artificial;
* reply conceptual mal utilizado;
* ni necesidad de reabrir Visual Paradigm 17.

**Bloque formal 1–12 = cerrado satisfactoriamente.**



### 15.4. Revisión formal — criterios 13–24

Se ha completado el segundo bloque amplio de la revisión formal aplicando individualmente los criterios 13–24 de §17 de `DS-000`.

13. **Satisfecho.** El orden temporal resulta comprensible y conserva una progresión funcional estable: solicitud y contexto → tratamiento de asignación existente cuando proceda → necesidades → evaluación de candidatos → selección → reconfirmación → establecimiento o mantenimiento → conservación de evolución → cobertura → dependencias → Resultado. Los recorridos terminales de contexto insuficiente y finalización quedan separados del cierre ordinario.

14. **Satisfecho.** Las alternativas relevantes están representadas cuando modifican de forma significativa la interacción. Se distinguen contexto insuficiente, actuación sobre asignación existente, finalización, disponibilidad de alternativas válidas, validez posterior de la selección y Resultado global. No se crea un fragmento por cada decisión textual o causa de descarte.

15. **Satisfecho.** Los operadores de los Combined Fragments corresponden a su significado funcional: `break` para terminación temprana por contexto insuficiente; `alt` para alternativas mutuamente diferenciadas; `loop` para necesidades y candidatos; y `opt` para contexto dependiente, incorporación de candidato válido, conservación condicionada del mantenimiento y dependencias derivadas. No se utiliza `par` porque el recorrido no presupone concurrencia.

16. **Satisfecho.** Las guardas expresan condiciones funcionales comprensibles y están alineadas con las fronteras del caso. Entre ellas se mantienen `[mantener]`, `[sustituir]`, `[finalizar]`, `[continúa comprometido]`, `[periodo completo finalizado]`, las condiciones de repetición, `[se requiere contexto de otros procesos]`, la validez funcional del candidato, la disponibilidad de alternativas, la validez posterior de la selección, las dependencias y los tres Resultados globales.

17. **Satisfecho.** Los operandos funcionalmente vacíos no contienen mensajes artificiales de relleno. Cuando una alternativa significa únicamente conservar una necesidad pendiente, descartar un candidato o continuar la repetición, la semántica se mantiene mediante la guarda, el estado de coordinación o el `loop`, sin inventar mensajes para ocupar gráficamente el operando.

18. **Satisfecho.** Los fragmentos anidados pertenecen estructuralmente al operando correcto. La revisión material y el XMI confirman especialmente CF03 dentro de `[finalizar]`, CF05 dentro del tratamiento de necesidades, CF06 y CF07 dentro de la evaluación de candidatos, y CF09 dentro de `[existen candidatos válidos]`. CF02 no envuelve artificialmente CF04: la sustitución converge en el corredor común de asignación inicial/sustitución.

19. **Satisfecho.** Las repeticiones estructurales son intencionadas y se distinguen de duplicaciones accidentales. CF04 representa varias necesidades y CF05 varios candidatos. La pérdida sobrevenida de validez no se representa mediante flechas de retorno impropias: se conserva mediante self-messages y la continuación del `loop` correspondiente. Las instancias repetidas de conservación de evolución responden a actuaciones funcionalmente distintas.

20. **Satisfecho.** Los errores, excepciones y resultados ordinarios permanecen diferenciados. `Contexto insuficiente` termina anticipadamente con asignación no consolidada; un candidato descartado no constituye por sí mismo excepción; una necesidad sin candidato válido puede coexistir con otras cubiertas; y un Recurso todavía comprometido impide completar la finalización sin convertir esa situación en fallo técnico.

21. **Satisfecho.** El Resultado funcional permanece diferenciado de la validez de candidatos, estado de cobertura, conservación histórica, dependencias y comunicación al `Gestor`. CF12 únicamente encamina el Resultado global ya determinado entre asignación gestionada, parcialmente resuelta o no consolidada; `Asignación finalizada` posee su recorrido terminal propio. La trazabilidad no sustituye al Resultado.

22. **Satisfecho.** No se mezclan innecesariamente niveles conceptual, de diseño y técnico. Participantes, mensajes, guardas y fragmentos describen colaboración funcional; no aparecen métodos, clases técnicas, repositorios, transacciones, hilos, endpoints, tablas ni mecanismos de persistencia.

23. **Satisfecho.** La trazabilidad resulta suficiente respecto de `CU-011`, `DA-010`, `PRC-011`, RF/RN, dominio y marcos vigentes. Las fronteras con planificación, reprogramación y Desplazamiento se mantienen como contexto o dependencias a revisar y no como comportamiento ejecutado automáticamente por `DS-010`.

24. **Satisfecho.** La transformación entre `CU-011`, `DA-010` y `DS-010` conserva el significado funcional sin exigir correspondencia uno a uno. Las Actions y Decision Nodes de `DA-010` no se han trasladado mecánicamente a mensajes o Combined Fragments; el Sequence Diagram representa la colaboración temporal que aporta valor propio.

**Resultado — criterios 13–24 = 12/12 satisfechos.**

No se identifica en este bloque:

* desviación del orden temporal;
* Combined Fragment con operador incorrecto;
* guarda funcionalmente incoherente;
* mensaje artificial de relleno;
* anidamiento material incorrecto;
* repetición accidental;
* confusión entre descarte, excepción y Resultado;
* mezcla de niveles;
* pérdida de trazabilidad;
* ni necesidad de reabrir Visual Paradigm 17.

**Bloque formal 13–24 = cerrado satisfactoriamente.**

Acumulado de la revisión formal:

**criterios 1–24 = 24/24 satisfechos.**



### 15.5. Revisión formal — criterios 25–36

Se ha completado el tercer y último bloque amplio de la revisión formal aplicando individualmente los criterios 25–36 de §17 de `DS-000`.

25. **Satisfecho.** La materialización UML no contradice la fuente canónica. La representación material conserva los seis participantes, recorridos, Combined Fragments, guardas, mensajes, replies, self-messages, Resultados y fronteras documentados. Las rectificaciones surgidas durante la construcción material se han propagado a la fuente canónica cuando afectaban a su responsabilidad.

26. **Satisfecho.** Los elementos existentes del modelo se reutilizan cuando corresponde. En particular, `Gestor` reutiliza el Actor UML canónico vigente; no se han creado copias conceptuales de actores, recursos, actividades ni procesos relacionados.

27. **Satisfecho.** No existe duplicidad injustificada de actores u otros elementos UML. `Usuario` no se incorpora como segundo actor por el mero hecho de que el Gestor opere mediante identidad de acceso; Instructor, Alumno y los posibles tipos concretos de Recurso tampoco se duplican como actores o lifelines sin interacción propia que lo justifique.

28. **Satisfecho.** La representación es independiente de tecnologías todavía no decididas. No depende de Laravel, Android, Java, API, endpoints, controladores, repositorios, persistencia, tablas, transacciones ni mecanismos técnicos concretos.

29. **Satisfecho.** El diagrama aporta información adicional respecto de la especificación textual al explicitar la colaboración temporal entre responsabilidades, las solicitudes y replies, la separación entre condiciones y disponibilidad/compatibilidad, la reconfirmación posterior a la selección, la conservación de necesidades pendientes, la evolución histórica y la identificación posterior de dependencias.

30. **Satisfecho.** La `Documentation` canónica necesaria para participantes, mensajes, replies, self-messages, Combined Fragments y Note está incorporada en este documento y repetida de forma controlada junto a los pasos correspondientes de la guía específica de implementación.

31. **Satisfecho.** La guía específica de implementación permite reproducir el diagrama sin búsquedas documentales repetitivas. Durante la construcción material se detectó y corrigió expresamente el uso excesivo de identificadores auxiliares aislados; la guía vigente utiliza referencias operativas en forma `identificador — nombre visible` y explica directamente los recorridos de pérdida de validez.

32. **Satisfecho.** La complejidad estructural justificó comprobaciones XMI. Los checkpoints realizados confirmaron participantes, Combined Fragments, operandos, guardas, mensajes, replies, self-messages y pertenencias estructurales relevantes, incluida la anidación de los fragmentos de finalización, evaluación y reconfirmación.

33. **Satisfecho.** La apariencia gráfica no se ha utilizado como sustituto de la comprobación estructural. La revisión material ha combinado JPG y XMI, utilizando el primero para legibilidad y disposición y el segundo para pertenencia, tipo y estructura UML cuando la apariencia podía resultar ambigua.

34. **Satisfecho.** La materialización Visual Paradigm/XMI permanece trazable y coherente con la fuente canónica después de las rectificaciones y checkpoints. La modificación del tratamiento de las selecciones que pierden validez fue incorporada tanto a la construcción material como a la guía documental antes de cerrar la revisión.

35. **Satisfecho.** El identificador y nombre `DS-010 — Asignar recursos a una actividad` permiten localizar de forma estable el documento y su Interaction, manteniendo la numeración propia de la familia DS.

36. **Satisfecho.** `DS-010` existe material y documentalmente y el inventario de la familia se actualiza conjuntamente para incorporarlo al inventario principal con estado `En revisión`, retirándolo de `Diagramas previstos`. En la misma propagación se corrige el estado residual de `DS-009` a `Consolidado`.

**Resultado — criterios 25–36 = 12/12 satisfechos.**

No se identifica en este bloque:

* contradicción entre la fuente canónica y su materialización UML;
* duplicidad UML injustificada;
* dependencia tecnológica;
* carencia de Documentation necesaria para construir;
* insuficiencia estructural del XMI;
* descoordinación conocida entre la fuente canónica y su materialización Visual Paradigm/XMI;
* ni necesidad de reabrir el diagrama.

### 15.6. Resultado de la revisión formal

La aplicación individual de los 36 criterios vigentes de §17 de `DS-000` produce:

**criterios 1–12 = 12/12 satisfechos.**

**criterios 13–24 = 12/12 satisfechos.**

**criterios 25–36 = 12/12 satisfechos.**

Por tanto:

**revisión formal = 36/36 criterios satisfechos.**

**Correcciones formales del diagrama pendientes = 0.**

**Propagación documental del inventario = realizada.**

La revisión formal no implica todavía el pase a `Consolidado`.

Antes de dicho cambio deberá completarse la revisión global y transversal final con las fuentes responsables vigentes y comprobar si existe alguna propagación adicional realmente necesaria. El inventario de la familia ya ha sido actualizado.



### 15.7. Revisión global y transversal final

Completadas la construcción material, los checkpoints, la revisión visual, el contraste XMI y la revisión formal de 36 criterios, se ha realizado la revisión global y transversal final de la unidad:

`CU-011 ↔ DA-010 ↔ DS-010`

contra:

* `PRC-011 — Asignar Recursos a una Actividad`;
* documentación de dominio vigente;
* los 9 RF directos y los RF contextuales identificados por la fuente funcional;
* las 19 RN directas y las RN contextuales identificadas por la fuente funcional;
* `CU-000`, `DA-000` y `DS-000`;
* `NOM-001` y `NOM-002`;
* `ARQ-000`;
* y las fronteras vigentes con planificación, Desplazamiento, comunicaciones, seguridad e histórico funcional.

La revisión confirma:

* `CU-011` conserva el objetivo funcional, alcance, actor, recorridos y Resultados;
* `DA-010` representa flujo, decisiones, convergencias, repetición y terminaciones sin alterar el significado del caso;
* `DS-010` aporta la colaboración temporal entre responsabilidades sin introducir comportamiento funcional nuevo;
* `Recurso` continúa siendo una función contextual y no sustituye la naturaleza propia de Instructor, Buque, Vehiculo, Remolque, Centro u otros elementos;
* candidato, candidato válido, Recurso seleccionado, Recurso asignado y Recurso utilizado efectivamente permanecen diferenciados;
* adecuación, disponibilidad y compatibilidad permanecen diferenciadas;
* la disponibilidad se considera durante el periodo completo de compromiso;
* selección y asignación no se colapsan y las condiciones relevantes se reconfirman antes de consolidar;
* mantenimiento, sustitución y finalización conservan significados diferentes;
* una necesidad no cubierta no crea una asignación inválida;
* varias necesidades permiten cobertura completa, parcial o ausencia de asignación consolidada;
* planificación y asignación permanecen diferenciadas;
* Desplazamiento y asignación permanecen diferenciados;
* asignación y utilización efectiva permanecen diferenciadas;
* autorización de seguridad y validez funcional permanecen diferenciadas;
* histórico funcional y `Auditoria` permanecen diferenciados;
* las dependencias se identifican para revisión por sus procesos responsables sin modificarlas automáticamente;
* `Gestor` continúa como actor principal ordinario sin adquirir autorización universal;
* y no aparece una contradicción entre las perspectivas textual, de actividad y de secuencia.

El contraste con dominio, RF y RN no descubre una necesidad funcional nueva. `DS-010` no redefine las fuentes responsables ni requiere crear o modificar RF, RN, conceptos de dominio, procesos o actores.

Resultado:

**revisión global = satisfactoria.**

**revisión transversal = satisfactoria.**

**CU-011 ↔ DA-010 ↔ DS-010 = unidad funcional coherente.**

**propagación funcional correctiva = 0.**

**cuestiones funcionales bloqueantes = 0.**

**cuestiones UML o materiales bloqueantes = 0.**

**residuos documentales bloqueantes = 0.**

### 15.8. Consolidación

La revisión formal permanece en:

**36/36 criterios satisfechos.**

Además:

* construcción material = completada;
* revisión visual = satisfactoria;
* contraste XMI = satisfactorio;
* correspondencia de la materialización Visual Paradigm/XMI con la fuente canónica = satisfactoria;
* revisión global = satisfactoria;
* revisión transversal = satisfactoria;
* `DA-010` = Versión 1.0 — Consolidado;
* propagación funcional correctiva = 0;
* y cuestiones bloqueantes = 0.

Por tanto:

**`DS-010 — Asignar recursos a una actividad` queda establecido como Versión 1.0 — Consolidado.**

El inventario de la familia DS se actualiza conjuntamente para reflejar el estado consolidado.

La consolidación no convierte el documento ni la representación UML en inmutables. Cualquier evolución posterior deberá revisar únicamente las fuentes y representaciones realmente afectadas y mantener trazable y coherente la materialización Visual Paradigm/XMI con la fuente canónica.


**Fin de DS-010 — Versión 1.0 — Consolidado.**

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
