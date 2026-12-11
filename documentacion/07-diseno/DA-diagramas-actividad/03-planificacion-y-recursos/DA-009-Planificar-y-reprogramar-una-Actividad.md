# DA-009 — Planificar y reprogramar una actividad

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-009 — Planificar y reprogramar una actividad.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | Planificar y reprogramar una actividad |
| **Identificador** | `DA-009` |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-09-18 |
| **Última revisión** | 2026-09-22 |
| **Descripción** | Representa mediante UML Activity Diagram el recorrido funcional por el que un Gestor establece, mantiene, reprograma o cancela la planificación temporal de una actividad, comprobando su viabilidad y conservando el histórico funcional sin confundir previsión con realización efectiva. |
| **Documentos relacionados** | `DA-000`, `CU-010`, `PRC-010`, `RF-000`, `DOM-000`, `DOM-001`, `DOM-002`, `DOM-003`, `CU-000`, `NOM-001`, `NOM-002`, `ARQ-000`, `DS-000` |
| **Dependencias** | Comportamiento funcional definido por `CU-010 — Planificar y reprogramar una actividad` y `PRC-010 — Planificar y reprogramar una actividad`, junto con RF, RN y conceptos de dominio vigentes aplicables |
| **Palabras clave** | actividad, planificación, reprogramación, Gestor, EventoCalendario, Fecha, disponibilidad, compatibilidad, conflicto, dependencia, histórico, trazabilidad, Resultado |

---

## Índice

1. [Propósito](#1-propósito)
2. [Identificación del diagrama](#2-identificación-del-diagrama)
3. [Alcance](#3-alcance)
4. [Fuentes y trazabilidad](#4-fuentes-y-trazabilidad)
5. [Nivel de representación](#5-nivel-de-representación)
6. [Actividades principales](#6-actividades-principales)
7. [Decisiones y recorridos](#7-decisiones-y-recorridos)
8. [Particiones y responsabilidades](#8-particiones-y-responsabilidades)
9. [Excepciones e interrupciones](#9-excepciones-e-interrupciones)
10. [Decisiones de modelado](#10-decisiones-de-modelado)
11. [Correspondencia con la materialización UML](#11-correspondencia-con-la-materialización-uml)
12. [Correspondencia con el modelo](#12-correspondencia-con-el-modelo)
13. [Criterios de validación](#13-criterios-de-validación)
14. [Cuestiones abiertas y estado](#14-cuestiones-abiertas-y-estado)
15. [Criterios canónicos de estructura y legibilidad](#15-criterios-canónicos-de-estructura-y-legibilidad)
16. [Guía específica de implementación](#16-guía-específica-de-implementación)

---

## 1. Propósito

Representar mediante un UML Activity Diagram el recorrido funcional principal y los recorridos relevantes de:

`CU-010 — Planificar y reprogramar una actividad`.

El diagrama deberá permitir comprender visualmente cómo el `Gestor` solicita establecer, revisar o modificar una previsión temporal y cómo el Sistema:

* identifica la actividad y su contexto;
* determina si existe planificación anterior;
* recupera las condiciones temporales relevantes;
* comprueba restricciones, disponibilidad, compatibilidad, conflictos y dependencias;
* diferencia mantenimiento, planificación inicial, reprogramación y cancelación;
* protege Fechas oficiales y hechos efectivos;
* conserva el histórico cuando corresponde;
* identifica efectos sobre elementos dependientes;
* y obtiene un Resultado temporal interpretable.

El Activity Diagram no será una transcripción uno a uno de `CU-010` ni de `PRC-010`.

---

## 2. Identificación del diagrama

| Campo | Valor |
| --- | --- |
| **Identificador** | `DA-009` |
| **Nombre** | Planificar y reprogramar una actividad |
| **Tipo UML** | Activity Diagram |
| **Nivel** | Funcional o conceptual |
| **Elemento principal relacionado** | `CU-010 — Planificar y reprogramar una actividad` |
| **Proceso principal relacionado** | `PRC-010 — Planificar y reprogramar una actividad` |
| **Actor principal relacionado** | `Gestor` |
| **Actores secundarios relacionados** | Ninguno universalmente necesario |
| **Sujeto funcional principal** | Actividad planificable y su previsión temporal |
| **Representación en Visual Paradigm 17** | Construida, revisada visualmente y contrastada mediante XMI |

### 2.1. Justificación de existencia

La evaluación formal realizada en `CU-010` conforme a `DA-000` determina que el diagrama aporta claridad adicional suficiente.

La necesidad deriva especialmente de:

* planificación inicial, revisión y reprogramación;
* mantenimiento sin cambios;
* cancelación de la planificación;
* información o condición pendiente;
* comprobaciones de disponibilidad y compatibilidad;
* conflictos y restricciones;
* planificación general o específica;
* Fechas oficiales;
* diferenciación entre misma actividad y nueva actividad;
* hechos efectivos que no pueden reinterpretarse;
* conservación histórica;
* efectos sobre elementos dependientes;
* múltiples convergencias;
* y Resultados cuyo significado depende del recorrido.

### 2.2. Objetivo gráfico principal

El recorrido nuclear deberá poder seguirse visualmente como:

`solicitud de planificación o revisión`

→ `identificar actividad y contexto`

→ `determinar planificación anterior`

→ `determinar condiciones temporales`

→ `comprobar viabilidad`

→ `presentar situación`

→ `Gestor determina actuación temporal`

→ `comprobar coherencia`

→ `establecer / mantener / reprogramar / cancelar`

→ `conservar histórico y trazabilidad`

→ `Resultado`.

### 2.3. Resultados funcionales generales

El diagrama deberá permitir distinguir al menos:

* `Planificación inicial establecida`;
* `Planificación mantenida`;
* `Planificación reprogramada`;
* `Planificación cancelada`;
* `Planificación pendiente o no establecida`;
* y `Cambio no tratado como reprogramación` cuando la necesidad corresponda realmente a otra actividad.

---

## 3. Alcance

### 3.1. Incluido

`DA-009` representará:

* identificación de la actividad;
* recuperación del contexto funcional;
* identificación de planificación anterior;
* determinación de Fechas, duración y restricciones;
* consideración de participantes, recursos, lugares, dependencias y Desplazamientos cuando condicionen temporalmente;
* comprobación de disponibilidad y compatibilidad;
* identificación de conflictos y Fechas oficiales;
* presentación de la situación al Gestor;
* decisión de mantener, establecer, modificar o cancelar la previsión;
* comprobación de que una reprogramación sigue correspondiendo a la misma actividad;
* comprobación final de coherencia;
* conservación de la planificación anterior cuando posea significado histórico;
* protección de hechos efectivos;
* identificación de elementos dependientes afectados;
* trazabilidad;
* e información del Resultado.

### 3.2. Fuera de alcance

No representará íntegramente:

* creación o preparación completa de un Acta;
* realización efectiva de una Practica;
* participación individual completa en Examen;
* producción de Resultados académicos;
* determinación de situación académica;
* asignación funcional completa de recursos;
* gestión completa de Desplazamientos;
* gestión completa de comunicaciones;
* mantenimiento de Configuracion;
* obligaciones económicas o Pagos;
* cierre del Acta;
* ni mecanismos técnicos de persistencia.

### 3.3. Frontera temporal

Se mantendrá:

**planificación ≠ realización efectiva.**

Una Fecha prevista no constituye una Fecha efectiva.

Una planificación confirmada no prueba que la actividad haya sido realizada.

### 3.4. Frontera con recursos

Se mantendrá:

**disponibilidad ≠ asignación.**

El diagrama podrá comprobar disponibilidad y compatibilidad para determinar viabilidad temporal, pero no sustituirá `PRC-011`.

### 3.5. Frontera con EventoCalendario

Se mantendrá:

**Fecha ≠ EventoCalendario.**

La existencia de una Fecha no obliga a crear `EventoCalendario`.

`EventoCalendario` solo aparecerá cuando la coordinación operativa lo justifique conforme a las fuentes vigentes.

---

## 4. Fuentes y trazabilidad

### 4.1. Fuente funcional principal

`CU-010 — Planificar y reprogramar una actividad`.

### 4.2. Proceso principal

`PRC-010 — Planificar y reprogramar una actividad`.

### 4.3. Requisitos funcionales directos

Se mantiene trazabilidad con los requisitos directos establecidos por `CU-010`:

* `RF-CAL-004 — Planificar actividades mediante EventoCalendario`;
* `RF-CAL-005 — Reprogramar una actividad conservando su contexto`;
* `RF-CAL-001 — Representar los hechos temporales funcionales mediante Fecha`;
* `RF-CAL-006 — Conservar la multiplicidad y el histórico de Fechas`;
* `RF-AUD-001`;
* y, condicionadamente, `RF-CAL-002`, `RF-CAL-003` y `RF-CAL-007`.

### 4.4. Reglas directas

El diagrama deberá respetar las 17 reglas directas identificadas por `CU-010`, especialmente el núcleo:

* `RN-CAL-005 — Planificación mediante EventoCalendario`;
* `RN-CAL-006 — Reprogramación sin pérdida histórica`;
* `RN-CAL-007 — Efectos de la reprogramación`.

También deberán conservarse las reglas de Fecha, clasificación, multiplicidad, precisión, histórico y Auditoria que `CU-010` identifica como estructurales o condicionadas.

### 4.5. Fuentes complementarias

* `DOM-000`;
* `DOM-001`;
* `DOM-002`;
* `DOM-003`;
* `RF-000`;
* `PRC-002`;
* `PRC-004`;
* `PRC-006`;
* `PRC-011`;
* `PRC-012`;
* `PRC-014`;
* `PRC-017`;
* `CU-000`;
* `DA-000`;
* `NOM-001`;
* `NOM-002`;
* `ARQ-000`;
* `DS-000`.

### 4.6. Cadena principal

`RF-CAL / RN-CAL`

→ `PRC-010`

→ `CU-010`

→ `DA-009`.

---

## 5. Nivel de representación

El nivel será:

**Funcional o conceptual.**

Representará qué ocurre, qué decisiones modifican el recorrido, qué corresponde al `Gestor`, qué corresponde al Sistema y cómo se alcanza cada Resultado.

No representará pantallas, formularios, controladores, servicios técnicos, repositorios, endpoints, tablas, transacciones, frameworks ni mecanismos de persistencia.

---

## 6. Actividades principales

La construcción se organizará inicialmente en seis bloques funcionales.

### 6.1. Inicio y contexto

* solicitar planificación o revisión;
* identificar actividad;
* recuperar contexto;
* determinar planificación anterior.

### 6.2. Determinación temporal

* determinar Fechas y duración;
* identificar restricciones;
* identificar participantes, recursos, lugares, dependencias y Desplazamientos relevantes.

### 6.3. Comprobación de viabilidad

* comprobar disponibilidad;
* comprobar compatibilidad;
* identificar conflictos;
* identificar Fechas oficiales;
* comprobar suficiencia de información.

### 6.4. Determinación del Gestor

* presentar situación;
* cuando exista planificación anterior todavía viable, determinar si se mantiene o se modifica;
* cuando exista planificación anterior, determinar si se cancela cuando corresponda;
* determinar la nueva previsión cuando proceda establecerla o modificarla.

### 6.5. Consolidación temporal

* comprobar coherencia;
* diferenciar planificación inicial y reprogramación;
* conservar histórico;
* proteger hechos efectivos;
* conservar Fechas y relaciones aplicables.

### 6.6. Efectos y cierre

* identificar elementos dependientes afectados;
* conservar trazabilidad;
* informar Resultado.

---

## 7. Decisiones y recorridos

### 7.1. ¿Existe planificación anterior?

* `[no]` → recorrido de planificación inicial;
* `[sí]` → revisar planificación existente.

### 7.2. ¿La planificación existente continúa siendo viable?

Esta decisión expresa una condición funcional determinada a partir de las comprobaciones aplicables; no sustituye la decisión posterior del `Gestor`.

* `[sí]` → presentar la planificación existente y permitir al `Gestor` decidir si desea mantenerla o modificarla;
* `[no]` → continuar hacia la determinación de una actuación temporal diferente.

### 7.3. ¿Existe información suficiente para determinar una previsión válida?

* `[sí]` → continuar;
* `[no]` → no consolidar una previsión inválida y finalizar como pendiente/no establecida.

### 7.4. ¿La disponibilidad necesaria cubre el periodo completo?

* `[sí]` → continuar;
* `[no]` → previsión no viable mientras subsista la indisponibilidad indispensable.

### 7.5. ¿Los elementos disponibles son compatibles?

* `[sí]` → continuar;
* `[no]` → no consolidar por incompatibilidad obligatoria.

### 7.6. ¿Existe conflicto temporal obligatorio?

* `[no]` → continuar;
* `[sí]` → no consolidar hasta resolverlo por el ámbito responsable.

### 7.7. ¿Existe una Fecha oficial afectada?

* `[no]` → continuar;
* `[sí]` → proteger la Fecha oficial; la planificación organizativa no la modifica automáticamente.

### 7.8. ¿El Gestor decide cancelar la planificación?

* `[sí]` → conservar histórico y cancelar previsión sin eliminar la actividad;
* `[no]` → continuar.

### 7.9. ¿El Gestor decide mantener la previsión existente?

Esta decisión expresa una decisión voluntaria del actor y se utilizará únicamente cuando exista planificación previa y el Sistema haya determinado que continúa siendo viable.

* `[sí]` → mantener la planificación existente sin crear una reprogramación artificial;
* `[no]` → continuar hacia la modificación de la previsión.

### 7.10. ¿La modificación continúa correspondiendo a la misma actividad?

* `[sí]` → reprogramación;
* `[no]` → no registrar reprogramación y derivar la nueva necesidad al proceso responsable.

### 7.11. ¿La previsión seleccionada es coherente?

* `[sí]` → consolidar;
* `[no]` → no consolidar y devolver la situación al Gestor o finalizar pendiente según la causa.

### 7.12. ¿Existen elementos dependientes afectados?

Esta decisión se utilizará únicamente cuando la planificación, reprogramación o cancelación pueda producir efectos relevantes fuera de la propia previsión temporal.

* `[sí]` → identificarlos para revisión por sus procesos responsables, sin modificarlos automáticamente;
* `[no]` → continuar al cierre.

---

## 8. Particiones y responsabilidades

Se utilizarán inicialmente dos `Activity Partitions`.

### 8.1. Gestor

Responsabilidad:

* iniciar la solicitud;
* aportar o confirmar condiciones cuando corresponda;
* valorar la situación presentada;
* decidir mantener, modificar o cancelar dentro de su ámbito;
* determinar la previsión entre alternativas válidas.

### 8.2. Sistema

Responsabilidad:

* identificar actividad y contexto;
* recuperar planificación anterior;
* determinar información temporal;
* comprobar condiciones;
* detectar conflictos;
* proteger restricciones obligatorias;
* establecer, mantener, reprogramar o cancelar la planificación conforme a la decisión válida;
* conservar histórico y trazabilidad;
* identificar efectos;
* informar Resultado.

No se crearán particiones para `Alumno`, `Instructor`, `Usuario` o `Administrador del Sistema` sin interacción funcional real demostrada.

---

## 9. Excepciones e interrupciones

Las excepciones significativas se integrarán en el recorrido cuando alteren el Resultado:

* actividad no identificable;
* planificación anterior no identificable cuando se pretende reprogramar;
* Fecha sin significado funcional;
* conflicto temporal no resoluble;
* indisponibilidad indispensable;
* incompatibilidad;
* duración insuficiente;
* Fecha oficial incompatible con la modificación pretendida;
* hecho efectivo ya consolidado;
* autorización insuficiente.

No todas requerirán un `Activity Final` independiente. Se agruparán cuando compartan el mismo significado funcional.

La cancelación se mantendrá diferenciada del fallo.

---

## 10. Decisiones de modelado

### 10.1. No transformar el CU paso a paso

Los 18 pasos del flujo principal no producirán automáticamente 18 `Actions`.

### 10.2. Mantener decisiones semánticas

Las preguntas del diagrama expresarán condiciones funcionales y no identificadores auxiliares.

### 10.3. Convergencias

Los recorridos alternativos que continúen hacia una misma responsabilidad deberán converger mediante `Merge Node` cuando resulte necesario para evitar ambigüedad.

### 10.4. Sin concurrencia artificial

No se prevén inicialmente `Fork Node` o `Join Node`.

La comprobación de varios factores no implica ejecución concurrente.

### 10.5. Histórico

La conservación histórica se representará como responsabilidad funcional cuando sea necesaria para interpretar una reprogramación o cancelación.

`Auditoria` no sustituirá este histórico.

### 10.6. Resultados

Se utilizarán Resultados legibles y funcionales. No se crearán terminaciones diferentes únicamente por diferencias técnicas internas.


### 10.7. Revisión funcional de §§1–10

Se ha realizado una revisión conjunta de §§1–10 contrastando el documento con `CU-010`, `PRC-010` y el marco vigente `DA-000`.

La revisión confirma:

* propósito y justificación del diagrama suficientemente definidos;
* nivel funcional o conceptual correcto;
* alcance compatible con la frontera de `CU-010` y `PRC-010`;
* trazabilidad principal y complementaria suficiente para esta fase;
* organización por bloques funcionales sin transformación mecánica del flujo textual;
* `Gestor` y `Sistema` como únicas particiones inicialmente justificadas;
* separación correcta entre planificación y realización efectiva;
* separación correcta entre disponibilidad y asignación;
* separación correcta entre `Fecha` y `EventoCalendario`;
* diferenciación entre planificación inicial, mantenimiento, reprogramación y cancelación;
* diferenciación entre condición funcional y decisión voluntaria del `Gestor`;
* reprogramación limitada a la misma actividad;
* protección de Fechas oficiales y hechos efectivos;
* conservación histórica independiente de `Auditoria`;
* tratamiento de excepciones por su efecto funcional;
* convergencias mediante `Merge Node` cuando resulten necesarias;
* y ausencia de concurrencia artificial.

Durante la revisión se ha precisado expresamente la diferencia entre:

**`la planificación existente continúa siendo viable`**

y:

**`el Gestor decide mantener la previsión existente`.**

La primera constituye una condición funcional comprobada por el Sistema; la segunda constituye una decisión del actor. Esta separación evita atribuir automáticamente al `Gestor` una decisión que no ha realizado y aplica el criterio general de `DA-000` sobre decisiones del actor y condiciones funcionales.

También se ha precisado que la comprobación de elementos dependientes afectados solo deberá representarse como decisión cuando produzca recorridos realmente diferenciados y que dichos elementos no se modificarán automáticamente desde `DA-009`.

No se han identificado contradicciones que requieran modificar `CU-010`, `PRC-010`, RF, RN o dominio.

**DA-009 §§1–10 = revisión funcional completada.**

La revisión documental posterior abarcó conjuntamente §§11–16, incluida la coherencia entre la planificación estructural canónica y la guía específica de implementación en Visual Paradigm 17.

---

## 11. Correspondencia con la materialización UML

El diagrama se encuentra construido y revisado en Visual Paradigm 17 con nombre:

**`DA-009 — Planificar y reprogramar una actividad`**

La Documentation exacta del diagrama será:

**Documentation exacta:**

Representa el recorrido funcional mediante el que el Gestor establece, revisa, mantiene, reprograma o cancela la planificación temporal de una actividad, mientras el Sistema comprueba las condiciones necesarias para que la previsión resulte válida, protege las restricciones y hechos efectivos aplicables, conserva el histórico funcional cuando corresponde e identifica los efectos dependientes sin confundir planificación con realización efectiva.

La `Documentation` canónica de los elementos significativos pertenece a este documento; su incorporación material se detalla en `DA-009-Implementacion-Visual-Paradigm.md`.

---

## 12. Correspondencia con el modelo

La representación deberá reutilizar conceptos existentes cuando corresponda, pero su presencia en el Activity Diagram no crea automáticamente clases, tablas, componentes ni participantes de Sequence Diagram.

Especialmente:

* `Gestor` conserva su identidad funcional;
* `Fecha` conserva su significado temporal;
* `Tipo` clasifica cuando corresponda;
* `EventoCalendario` no sustituye a la actividad;
* `Recurso`, lugares y Desplazamientos permanecen en sus responsabilidades;
* `Auditoria` no sustituye histórico funcional.

---

## 13. Criterios de validación

### 13.1. Método de aplicación

La revisión formal de `DA-009` se realiza conforme a los **43 criterios de calidad vigentes de `DA-000 — Marco de diagramas de actividad`**.

La comprobación combina:

* documento `DA-009`;
* representación material vigente en Visual Paradigm 17;
* JPG final revisado;
* XMI final exportado;
* `CU-010` y `PRC-010` como fuentes funcionales principales;
* RF y RN vigentes aplicables;
* documentación de dominio relacionada;
* y `NOM-001`, `NOM-002`, `ARQ-000`, `CU-000`, `DA-000` y `DS-000` cuando corresponde.

El XMI se utiliza únicamente como mecanismo de contraste estructural y no como fuente funcional.

### 13.2. Revisión formal — criterios 1–10

1. **Satisfecho.** Existe una necesidad real que justifica el diagrama: la combinación de planificación inicial, mantenimiento, reprogramación, cancelación, viabilidad, dependencias, histórico y Resultados aporta complejidad de flujo suficiente.
2. **Satisfecho.** La fuente principal está identificada: `CU-010 — Planificar y reprogramar una actividad`.
3. **Satisfecho.** Las fuentes directas y contextuales relevantes están identificadas, incluyendo `PRC-010`, RF, RN, dominio y procesos relacionados.
4. **Satisfecho.** No se ha incorporado comportamiento por traslado automático de documentación histórica; los precedentes DA se han utilizado únicamente como referencia de representación.
5. **Satisfecho.** El nivel está declarado como funcional o conceptual.
6. **Satisfecho.** El nivel es coherente con la madurez de `CU-010`, `PRC-010` y las fuentes activas, sin anticipar diseño técnico.
7. **Satisfecho.** Las Actions poseen significado funcional reconocible.
8. **Satisfecho.** La granularidad es coherente y evita reproducir mecánicamente cada paso textual.
9. **Satisfecho.** Cada Action relevante dispone de Documentation suficiente para interpretar su significado.
10. **Satisfecho.** La guía operativa proporciona la Documentation junto al elemento y la construcción material ha permitido contrastar su incorporación.

**Resultado — criterios 1–10 = 10/10 satisfechos.**

### 13.3. Revisión formal — criterios 11–20

11. **Satisfecho.** Los Decision Node representan condiciones o decisiones reales del comportamiento.
12. **Satisfecho.** Las decisiones se justifican por `CU-010`, `PRC-010` y las reglas aplicables; no se introducen para resolver únicamente la geometría.
13. **Satisfecho.** Las guardas son semánticas y comprensibles, mediante formulaciones como `[sí]`, `[no]`, `[existe]` y `[no existe]` asociadas a preguntas funcionales explícitas.
14. **Satisfecho.** No se utilizan identificadores auxiliares artificiales para ocultar el significado funcional.
15. **Satisfecho.** Se representan las alternativas relevantes: planificación inicial, mantenimiento, reprogramación, cancelación, situación no consolidable y cambio correspondiente a otra actividad.
16. **Satisfecho.** Los Merge Node representan convergencia de recorridos alternativos.
17. **Satisfecho.** No existen Fork Node ni Join Node, al no haberse demostrado concurrencia funcional real.
18. **Satisfecho.** Las convergencias permanecen diferenciadas de una sincronización.
19. **Satisfecho.** No se anticipan hilos, tareas, colas, asincronía ni otros mecanismos técnicos de concurrencia.
20. **Satisfecho.** Las particiones `Gestor` y `Sistema` aportan claridad real sobre la distribución de responsabilidades.

**Resultado — criterios 11–20 = 10/10 satisfechos.**

### 13.4. Revisión formal — criterios 21–30

21. **Satisfecho.** Las particiones no se convierten en clases, componentes ni servicios.
22. **Satisfecho.** La denominación `Gestor` conserva la identidad semántica del actor canónico sin crear un Actor UML duplicado dentro del Activity Diagram.
23. **Satisfecho.** No se inventan actores, clases, servicios o componentes no justificados.
24. **Satisfecho.** Las excepciones significativas se representan por su efecto funcional, especialmente mediante el recorrido común de situación no consolidable y el cambio derivado como otra actividad.
25. **Satisfecho.** La cancelación voluntaria se mantiene diferenciada de fallo, imposibilidad o situación pendiente.
26. **Satisfecho.** Las interrupciones o imposibilidades funcionales no se confunden con la finalización ordinaria satisfactoria.
27. **Satisfecho.** Los Resultados pueden derivarse del recorrido: planificación aplicable, cancelada, pendiente/no establecida y cambio derivado como otra actividad.
28. **Satisfecho.** La solicitud o el intento de planificar no se interpreta automáticamente como Resultado satisfactorio.
29. **Satisfecho.** Cuando resulta relevante, los hechos efectivos y Fechas oficiales se mantienen diferenciados de la previsión y del intento de modificación.
30. **Satisfecho.** La protección, dependencias y trazabilidad no reinterpretan automáticamente el Resultado funcional ya alcanzado; la decisión final sobre cancelación recupera el Resultado del recorrido y no vuelve a decidirlo.

**Resultado — criterios 21–30 = 10/10 satisfechos.**

### 13.5. Revisión formal — criterios 31–40

31. **Satisfecho.** No aparecen mecanismos técnicos incompatibles con el nivel funcional o conceptual.
32. **Satisfecho.** La trazabilidad con `CU-010`, `PRC-010`, RF, RN, dominio, arquitectura y familias relacionadas resulta suficiente para interpretar el diagrama.
33. **Satisfecho.** La guía específica de implementación autocontenida proporciona junto a cada elemento tipo, nombre, partición, `Documentation` canónica repetida de forma controlada, entradas, salidas, guardas, convergencias y comprobaciones cuando corresponden.
34. **Satisfecho.** El diagrama se construyó y revisó progresivamente por bloques funcionales, con revisiones materiales en los puntos de control relevantes.
35. **Satisfecho.** La revisión visual final permite seguir los recorridos sin ambigüedades semánticas relevantes; los flujos que llegan desde distintas direcciones a un Merge mantienen inequívoco su sentido.
36. **Satisfecho.** No se utilizan notas UML para sustituir comportamiento que deba representarse estructuralmente.
37. **Satisfecho.** El XMI final se ha utilizado como comprobación estructural y permitió detectar y corregir, entre otros aspectos, la partición de `Determinar previsión temporal` y la Documentation de la decisión terminal.
38. **Satisfecho.** La revisión XMI ha complementado, y no sustituido, la revisión visual y funcional.
39. **Satisfecho.** El Activity Diagram material representa el comportamiento definido por la fuente canónica tras la sincronización realizada.
40. **Satisfecho.** La materialización Visual Paradigm/XMI permanece trazable y coherente con la fuente canónica después de las correcciones verificadas.

**Resultado — criterios 31–40 = 10/10 satisfechos.**

### 13.6. Revisión formal — criterios 41–43

41. **Satisfecho.** `DA-009` aporta claridad adicional respecto de la especificación textual al hacer visibles decisiones, convergencias, responsabilidades, recorridos terminales y la conservación de identidad del Resultado después del tramo común.
42. **Satisfecho.** El identificador `DA-009` y el nombre `Planificar y reprogramar una actividad` permiten localizar el diagrama de forma estable.
43. **Satisfecho.** El `../README.md` de la familia DA refleja la existencia de `DA-009` y su estado documental vigente.

**Resultado — criterios 41–43 = 3/3 satisfechos.**

### 13.7. Resultado formal de la revisión

La revisión formal completa de los **43 criterios vigentes de `DA-000`** se ha realizado combinando revisión documental, representación material, revisión visual, contraste XMI y contraste con las fuentes responsables activas.

Resultado:

**criterios evaluados formalmente = 43/43.**

**criterios satisfechos = 43.**

**criterios que requieren corrección = 0.**

**criterios no aplicables = 0.**

Por tanto:

**revisión formal conforme a DA-000 = satisfactoria.**

La superación de esta revisión no modifica por sí sola el estado documental. Antes de cualquier cambio de estado deberán realizarse las comprobaciones globales, transversales y documentales que correspondan conforme a `NOM-001` y al propio flujo de trabajo de la familia DA.

---

## 14. Cuestiones abiertas y estado

### 14.1. Estado actual

`DA-009 — Planificar y reprogramar una actividad` se encuentra en:

**Versión 1.0 — Consolidado.**

La construcción documental y material, revisión visual, contraste XMI, revisión formal 43/43 y revisión global y transversal final han concluido satisfactoriamente. No permanece corrección funcional, documental o UML bloqueante.

### 14.2. Decisiones establecidas

* existencia del DA justificada;
* nivel funcional o conceptual;
* fuente principal `CU-010`;
* proceso principal `PRC-010`;
* actor principal `Gestor`;
* dos particiones: `Gestor` y `Sistema`;
* planificación ≠ realización;
* disponibilidad ≠ asignación;
* `Fecha` ≠ `EventoCalendario`;
* reprogramación ≠ nueva actividad;
* histórico funcional ≠ `Auditoria`;
* condición de viabilidad ≠ decisión voluntaria del `Gestor`;
* sin concurrencia artificial prevista;
* cuatro terminaciones funcionales principales;
* y construcción progresiva por bloques amplios con revisión únicamente en puntos estructurales relevantes.

### 14.3. Revisión documental de §§11–16

Se han revisado conjuntamente la relación con la materialización Visual Paradigm 17, la correspondencia con el modelo, los criterios de validación, el estado, la planificación estructural canónica y la guía específica de implementación.

La revisión ha detectado y corregido una incoherencia de orden en la propuesta inicial: no debe decidirse que una planificación existente puede mantenerse antes de comprobar las condiciones actuales que determinan su viabilidad. La estructura queda normalizada de modo que:

1. se identifica si existe planificación anterior;
2. se determinan y comprueban las condiciones temporales actuales;
3. se presenta la situación resultante al `Gestor`;
4. si existe planificación anterior y continúa siendo viable, el `Gestor` puede decidir mantenerla;
5. el `Gestor` puede decidir cancelar una planificación existente cuando corresponda;
6. si procede establecer o modificar una previsión, determina una alternativa temporal válida;
7. solo entonces se diferencia planificación inicial de reprogramación;
8. y la reprogramación exige comprobar que continúa tratándose de la misma actividad.

Con ello se mantiene la diferencia establecida en §§7 y 10 entre:

**condición funcional comprobada por el Sistema**

y:

**decisión voluntaria del Gestor**.

La guía específica de implementación conserva de forma autocontenida, junto a cada paso material, el tipo UML, nombre, partición cuando procede, `Documentation` canónica repetida de forma controlada, entrada, salida, guardas o convergencia cuando corresponden y una comprobación local.

La construcción material y la revisión conjunta de JPG + XMI han introducido una mejora compatible con esta estructura: planificación aplicable y cancelación reutilizan una única cadena de `Proteger hechos efectivos y Fechas oficiales` → dependencias → `Conservar trazabilidad temporal`, y posteriormente `¿La planificación ha quedado cancelada?` dirige hacia el Resultado correspondiente. Esta decisión posterior no sustituye ni repite la decisión voluntaria del `Gestor`; únicamente conserva la identidad del Resultado después del tramo común.

También se ha validado materialmente la convergencia de situaciones no consolidables aunque sus flujos de entrada procedan de distintas direcciones geométricas, al mantenerse inequívoco que todos entran en un `Merge Node` y que existe una única salida hacia `Conservar situación no consolidable`.

No se identifica ninguna necesidad de modificar `CU-010`, `PRC-010`, RF, RN o dominio.

**DA-009 §§11–16 = revisión documental completada y sincronizada con la estructura material revisada en Visual Paradigm 17.**

### 14.4. Revisión de la materialización frente a la fuente canónica

Se ha completado la revisión material del diagrama construido en Visual Paradigm 17 contrastando la materialización gráfica y el XMI exportado frente a la fuente canónica.

La revisión confirma:

* existencia de las dos particiones previstas: `Gestor` y `Sistema`;
* ubicación de las decisiones voluntarias de cancelación y mantenimiento en la responsabilidad del `Gestor`;
* ubicación de `Determinar previsión temporal` en la partición `Gestor`;
* ubicación en `Sistema` de las comprobaciones y acciones de aplicación;
* diferenciación material entre condición funcional y decisión voluntaria del actor;
* existencia de una única Action `Proteger hechos efectivos y Fechas oficiales`;
* existencia de una única Action `Conservar trazabilidad temporal`;
* reutilización de una única cadena común de protección, dependencias y trazabilidad para planificación aplicable y cancelación;
* existencia y conexión de `¿La planificación ha quedado cancelada?` después de `Conservar trazabilidad temporal`;
* guardas `[sí]` y `[no]` hacia los Resultados de cancelación y planificación aplicable respectivamente;
* conservación independiente del Resultado `Planificación pendiente o no establecida`;
* conservación independiente del Resultado `Cambio derivado como otra actividad`;
* convergencias mediante `Merge Node` sin concurrencia artificial;
* validez de la convergencia de situaciones no consolidables aunque sus flujos entren desde direcciones geométricas diferentes;
* presencia de los cuatro recorridos terminales funcionalmente diferenciados;
* y correspondencia de la `Documentation` materializada con la definición canónica.

Durante esta revisión se corrigió materialmente la ubicación de `Determinar previsión temporal`, trasladándola de `Sistema` a `Gestor` sin alterar su nombre, Documentation ni significado funcional.

También se comprobó en el XMI final que `¿La planificación ha quedado cancelada?` incorpora la Documentation exacta prevista:

> Determina, a partir del recorrido funcional conservado, si la actuación ha finalizado con la cancelación de una planificación anterior o con una previsión temporal aplicable, permitiendo informar el Resultado correcto después de compartir las responsabilidades comunes de protección, dependencias y trazabilidad.

Esta decisión no vuelve a decidir la cancelación: únicamente recupera el Resultado ya producido después del tramo común. La decisión voluntaria de cancelar permanece en `¿El Gestor decide cancelar la planificación?`.

No se identifican desviaciones materiales pendientes que requieran modificar el diagrama antes de la revisión formal conforme a `DA-000`.

**Revisión de la materialización JPG/XMI frente a la fuente canónica = satisfactoria.**

**Correcciones materiales pendientes = 0.**

### 14.5. Revisión global y transversal previa al estado En revisión

Se ha realizado una revisión global y transversal después de completar la construcción material y los 43 criterios de `DA-000`.

La comprobación confirma:

* cabecera, identificador, nombre, nivel y fuentes coherentes;
* correspondencia funcional con `CU-010` y `PRC-010`;
* ausencia de contradicciones conocidas con RF, RN y dominio vigentes;
* mantenimiento de las fronteras planificación ≠ realización, disponibilidad ≠ asignación y `Fecha` ≠ `EventoCalendario`;
* `Gestor` como responsabilidad externa ordinaria de planificación sin convertirlo en autorización universal;
* separación entre decisiones voluntarias del `Gestor` y condiciones comprobadas por el `Sistema`;
* protección de hechos efectivos y Fechas oficiales;
* conservación del histórico funcional independiente de `Auditoria`;
* tratamiento de dependencias sin absorber los procesos especializados responsables;
* cuatro Resultados terminales diferenciados y trazables;
* ausencia de decisiones de implementación;
* correspondencia satisfactoria de la materialización Visual Paradigm/JPG/XMI con la fuente canónica;
* 43/43 criterios de calidad de `DA-000` satisfechos;
* y ausencia de cuestiones funcionales, documentales o UML bloqueantes para iniciar la revisión global previa a consolidación.

La revisión no identifica una corrección que deba propagarse a `CU-010`, `PRC-010`, RF, RN o dominio.

Conforme a `NOM-001`, el documento reúne las condiciones para abandonar `En elaboración` y pasar a `En revisión`, sin necesidad de incrementar la versión `0.1`.

**revisión global y transversal previa al estado En revisión = satisfactoria.**

**cuestiones bloqueantes para el paso a En revisión = 0.**

**DA-009 = Versión 0.1 — En revisión.**

### 14.6. Revisión global y transversal final

La revisión final se ha realizado después de disponer también del `DS-009` materialmente estabilizado y consolidado, contrastando conjuntamente:

* `CU-010` y `PRC-010`;
* `DOM-000`–`DOM-003`;
* los RF y RN directos y condicionados identificados por `PRC-010`;
* `NOM-001`, `NOM-002`, `ARQ-000`, `CU-000`, `DA-000` y `DS-000`;
* las condiciones normativas u oficiales aplicables cuando una planificación dependa de ellas;
* `DS-009` como perspectiva dinámica complementaria;
* y la correspondencia de la materialización Visual Paradigm/JPG/XMI con la fuente canónica.

Se confirma:

* planificación continúa diferenciada de realización efectiva;
* `Fecha` continúa diferenciada de `EventoCalendario`;
* reprogramación conserva la identidad de la misma actividad y no sustituye la creación de otra;
* disponibilidad y compatibilidad no se convierten en asignación;
* Fechas oficiales y hechos efectivos permanecen protegidos;
* dependencias se identifican sin modificar automáticamente los procesos especializados;
* histórico funcional y `Auditoria` permanecen diferenciados;
* las decisiones del `Gestor` permanecen diferenciadas de las condiciones comprobadas por el `Sistema`;
* los cuatro Resultados funcionales siguen siendo coherentes con `CU-010` y `DS-009`;
* no existe corrección que deba propagarse a las fuentes responsables;
* y no existe residuo material o documental bloqueante.

Resultado:

**revisión formal = 43/43 criterios satisfechos.**

**revisión global y transversal final = satisfactoria.**

**propagación correctiva hacia fuentes responsables = 0.**

**cuestiones bloqueantes = 0.**

### 14.7. Consolidación

Cumplidas las comprobaciones previstas por `DA-000`, `NOM-001` y los marcos relacionados:

**`DA-009 — Planificar y reprogramar una actividad` queda establecido como Versión 1.0 — Consolidado.**

El `../README.md` de la familia DA se actualiza conjuntamente para reflejar el estado consolidado.

La consolidación no convierte el documento ni la representación UML en inmutables. Cualquier evolución posterior deberá revisar únicamente las fuentes y representaciones realmente afectadas.

---

## 15. Criterios canónicos de estructura y legibilidad

### 15.1. Responsabilidades y estructura funcional

La representación utiliza dos `Activity Partition`: `Gestor` y `Sistema`. Deberán permanecer diferenciadas las actuaciones voluntarias del Gestor y las comprobaciones o actuaciones internas del Sistema.

El comportamiento se organiza conceptualmente en inicio e identificación, situación previa, viabilidad temporal, determinación del Gestor, aplicación temporal y protección, efectos y cierre. Esta agrupación expresa estructura funcional y no prescribe el orden material de creación.

### 15.2. Convergencias y Resultados

Las convergencias deberán preservar las diferencias entre planificación inicial, mantenimiento, reprogramación, cancelación, situación no consolidable y cambio que representa otra actividad.

Después de la trazabilidad, la representación conservará la distinción entre planificación aplicable y planificación cancelada sin duplicar responsabilidades comunes. Los `Merge Node` reunirán alternativas y no recorridos concurrentes.

Se mantienen cuatro situaciones finales: `Planificación aplicable`, `Planificación cancelada`, `Planificación pendiente o no establecida` y `Cambio derivado como otra actividad`.

### 15.3. Ausencia de concurrencia y ciclos artificiales

No se utilizarán `Fork Node` ni `Join Node` mientras no exista concurrencia funcional real. Tampoco se introducirá un ciclo automático para corregir una previsión incoherente: una nueva tentativa futura constituirá una nueva ejecución del comportamiento.

### 15.4. Legibilidad y materialización

La disposición deberá permitir seguir las decisiones, convergencias y Resultados sin ocultar guardas ni confundir condición funcional con decisión voluntaria del Gestor.

Los bloques materiales de construcción, el orden concreto de creación, los puntos de revisión estructural, la revisión material completa y el momento de exportar XMI pertenecen a `DA-009-Implementacion-Visual-Paradigm.md`, donde ya se conservan como procedimiento autocontenido.

---

## 16. Guía específica de implementación


La guía de implementación enlazada conserva exclusivamente el procedimiento material específico de Visual Paradigm 17. La semántica del flujo, los elementos UML, sus nombres, guardas, responsabilidades y descripciones canónicas permanecen bajo autoridad de este documento y de sus fuentes responsables. El modelo editable, las imágenes y el XMI son materializaciones y evidencias de contraste; no constituyen fuentes canónicas independientes.
La construcción material de este Activity Diagram se mantiene en la capa de implementación:

`DA-009-Implementacion-Visual-Paradigm.md` (referencia de trabajo: `../../../implementacion/visual-paradigm/diagramas-actividad/DA-009-Implementacion-Visual-Paradigm.md`)

`DA-009` conserva la definición canónica del flujo, actividades, decisiones, guardas, convergencias, particiones, finales, trazabilidad y `Documentation` que corresponda. La guía enlazada y `NOM-004` conservan el procedimiento concreto de materialización, revisión visual, XMI y exportaciones.


## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
