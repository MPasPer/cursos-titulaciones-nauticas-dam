# DA-013 — Gestionar la realización de una Practica

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-013 — Gestionar la realización de una Practica.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | Gestionar la realización de una Practica |
| **Identificador** | `DA-013` |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-09-26 |
| **Última revisión** | 2026-09-26 |
| **Descripción** | Representa mediante UML Activity Diagram el recorrido funcional por el que un Gestor gestiona una realización concreta de Practica dentro de un Acta, determinando condiciones, Instructores, ubicación, recursos, Fechas, participaciones individuales, Resultados y efectos sin confundir planificación, realización, participación, satisfacción ni reconocimiento. |
| **Documentos relacionados** | `DA-000`, `CU-014`, `PRC-004`, `PRC-005`, `PRC-010`, `PRC-011`, `PRC-012`, `PRC-013`, `RF-000`, `DOM-000`, `DOM-001`, `DOM-002`, `DOM-003`, `NOM-001`, `NOM-002`, `NOM-004`, `ARQ-000` |
| **Dependencias** | Comportamiento funcional definido por `CU-014 — Gestionar la realización de una Practica` y `PRC-004 — Gestionar la Realización de una Practica`, junto con RF, RN y conceptos de dominio vigentes aplicables |
| **Palabras clave** | Practica, ActaPractica, AlumnoActaPractica, Instructor, ActaPracticaInstructor, Centro, LugarPractica, Recurso, Fecha, Resultado, satisfacción, histórico |

---

## Índice

1. [Propósito](#1-propósito)
2. [Identificación del diagrama](#2-identificación-del-diagrama)
3. [Justificación del Activity Diagram](#3-justificación-del-activity-diagram)
4. [Alcance](#4-alcance)
5. [Fuentes y trazabilidad](#5-fuentes-y-trazabilidad)
6. [Nivel de representación](#6-nivel-de-representación)
7. [Particiones y responsabilidades](#7-particiones-y-responsabilidades)
8. [Actividades principales](#8-actividades-principales)
9. [Decisiones y recorridos](#9-decisiones-y-recorridos)
10. [Resultados funcionales representados](#10-resultados-funcionales-representados)
11. [Excepciones e interrupciones](#11-excepciones-e-interrupciones)
12. [Decisiones de modelado](#12-decisiones-de-modelado)
13. [Correspondencia con la materialización UML](#13-correspondencia-con-la-materialización-uml)
14. [Correspondencia con el modelo](#14-correspondencia-con-el-modelo)
15. [Criterios de validación](#15-criterios-de-validación)
16. [Cuestiones abiertas y estado](#16-cuestiones-abiertas-y-estado)
17. [Revisión formal conforme a DA-000](#17-revisión-formal-conforme-a-da-000)
18. [Guía específica de implementación](#18-guía-específica-de-implementación)

---

## 1. Propósito

`DA-013` representa gráficamente el recorrido funcional mediante el que el `Gestor` gestiona una realización concreta de Practica dentro del contexto de un Acta, desde la identificación de la realización hasta la conservación de sus participaciones y efectos.

El diagrama deberá permitir observar con claridad:

* identificación de `Acta`, `Practica` y, cuando corresponda, `TituloPractica`;
* reutilización de un `ActaPractica` existente o constitución de una nueva realización sin duplicarla;
* determinación de condiciones aplicables y del momento en que deben satisfacerse;
* necesidad de Instructor y comprobación de su capacitación cuando resulte exigible;
* conservación contextual mediante `ActaPracticaInstructor`;
* determinación de ubicación ordinaria mediante Centro o específica mediante `LugarPractica`;
* utilización de `TramoActaPractica` únicamente cuando una realización necesite partes diferenciadas;
* identificación y comprobación de Buque y demás recursos cuando correspondan;
* identificación de necesidades logísticas sin absorber `CU-012`;
* diferenciación entre Fechas previstas y efectivas;
* tratamiento individual de cada `AlumnoActa` participante;
* ausencia de creación ficticia de `AlumnoActaPractica` cuando no exista participación efectiva;
* conservación de Resultado cuando corresponda;
* determinación independiente de si la participación puede satisfacer `TituloPractica`;
* tratamiento de condiciones pendientes o incumplidas sin borrar el hecho material producido;
* comprobación de coherencia global;
* consolidación de la realización con el Estado y efectos que correspondan;
* y conservación del histórico funcional independiente de `Auditoria`.

El Activity Diagram no será una transcripción uno a uno de `CU-014` ni de `PRC-004`.

---

## 2. Identificación del diagrama

| Campo | Valor |
| --- | --- |
| **Identificador** | `DA-013` |
| **Nombre** | Gestionar la realización de una Practica |
| **Tipo UML** | Activity Diagram |
| **Nivel** | Funcional o conceptual |
| **Elemento principal relacionado** | `CU-014 — Gestionar la realización de una Practica` |
| **Proceso principal relacionado** | `PRC-004 — Gestionar la Realización de una Practica` |
| **Actor principal relacionado** | `Gestor` |
| **Actores secundarios relacionados** | Ninguno en la arquitectura funcional actual |
| **Representación en Visual Paradigm 17** | Construida y revisada visual y estructuralmente |

### 2.1. Objetivo gráfico principal

El objetivo gráfico es representar:

**cómo una realización concreta de Practica recorre la determinación de su contexto y condiciones, la preparación funcional necesaria, la participación efectiva de los AlumnoActa y la determinación de Resultados y efectos, sin convertir planificación, asignación, Desplazamiento, reconocimiento o satisfacción en sinónimos de realización.**

Recorrido general:

`solicitud de gestión`
→ `identificación de Acta, Practica y contexto`
→ `identificación o constitución de ActaPractica`
→ `determinación de condiciones`
→ `Instructor / ubicación / recursos / logística / Fechas`
→ `participaciones individuales`
→ `Resultado cuando corresponda`
→ `determinación de efectos sobre TituloPractica`
→ `coherencia global`
→ `confirmación del Gestor`
→ `consolidación e histórico funcional`.

### 2.2. Principios funcionales centrales

El diagrama deberá conservar expresamente:

**planificación ≠ realización efectiva.**

**asignación de recursos ≠ utilización efectiva.**

**realización ≠ participación individual.**

**participación ≠ Resultado favorable.**

**Resultado favorable ≠ satisfacción automática de `TituloPractica`.**

**realización actual ≠ reconocimiento de un antecedente.**

**hecho material producido ≠ validez automática de todos sus efectos.**

**histórico funcional ≠ `Auditoria`.**

---

## 3. Justificación del Activity Diagram

La necesidad de `DA-013` fue evaluada positivamente en `CU-014` conforme a `DA-000`.

El comportamiento contiene decisiones, alternativas, retornos y convergencias cuya comprensión mejora mediante Activity Diagram, especialmente:

* `ActaPractica` existente frente a nueva realización;
* exigencia o ausencia de `TituloPractica`;
* Instructor no requerido, uno o varios Instructores;
* capacitación válida, pendiente o no válida cuando sea exigible;
* Centro suficiente frente a `LugarPractica` específico;
* una ubicación frente a varios tramos funcionalmente diferenciados;
* ausencia o presencia de recursos y logística especializada;
* necesidad de Desplazamiento sin absorber su proceso;
* previsión temporal frente a realización efectiva;
* participación efectiva frente a no asistencia;
* Resultado necesario frente a actividad sin Resultado individual;
* satisfacción de `TituloPractica`, efecto pendiente o ausencia de satisfacción;
* condición pendiente no impeditiva frente a condición que limita la validez;
* realización combinada conservando cada requisito;
* y antecedente histórico que debe derivarse a reconocimiento en lugar de duplicarse.

Por tanto:

**existencia de DA-013 = justificada.**

No se convertirá cada condición de `CU-014` o `PRC-004` en un `Decision Node`. Las decisiones se agruparán por significado funcional para conservar legibilidad y valor documental.

---

## 4. Alcance

### 4.1. Incluido

`DA-013` representará con granularidad funcional:

* inicio de la gestión por el Gestor;
* identificación de `Acta`, `Practica` y contexto;
* determinación de `TituloPractica` cuando el efecto académico lo requiera;
* identificación o constitución de `ActaPractica`;
* determinación de condiciones aplicables;
* Instructor y capacitación cuando correspondan;
* ubicación ordinaria o específica;
* tramos cuando resulten funcionalmente necesarios;
* Buque y demás recursos cuando correspondan;
* necesidades logísticas relacionadas;
* Fechas funcionales previstas y efectivas;
* identificación y reevaluación de condiciones de `AlumnoActa`;
* participación efectiva mediante `AlumnoActaPractica`;
* Resultado individual cuando corresponda;
* determinación del efecto sobre `TituloPractica`;
* comprobación de coherencia global;
* confirmación del Gestor;
* consolidación de la realización;
* conservación del histórico funcional;
* e información del Resultado al Gestor.

### 4.2. Excluido

No deberá absorber:

* definición general de `Practica` o `TituloPractica`;
* creación general del Acta;
* incorporación inicial del Alumno al Acta;
* planificación general de actividades;
* asignación general de recursos;
* gestión completa de Desplazamiento;
* acreditación completa de requisitos mediante evidencia;
* reconocimiento de antecedentes;
* gestión completa de comunicaciones;
* gestión general de seguridad, Roles y Permisos;
* configuración transversal de Empresa;
* cierre del Acta;
* emisión de Titulo;
* ni decisiones técnicas de persistencia o implementación.

### 4.3. Fronteras funcionales

Cuando se necesite planificación, asignación, Desplazamiento, acreditación, reconocimiento o comunicación, `DA-013` identificará la necesidad o utilizará el Resultado del proceso responsable sin representar íntegramente dicho proceso.

La autorización efectiva constituye una precondición contextual del actor que opera mediante `Usuario`; no se representará como un recorrido de gestión de seguridad dentro de `DA-013`.

---

## 5. Fuentes y trazabilidad

### 5.1. Fuente principal

`CU-014 — Gestionar la realización de una Practica`.

### 5.2. Proceso principal

`PRC-004 — Gestionar la Realización de una Practica`.

### 5.3. Fuentes complementarias

Se contrastarán cuando corresponda:

* `DOM-000` a `DOM-003`;
* `RF-000`;
* RN y RF directos y condicionados identificados por `CU-014` y `PRC-004`;
* `PRC-005` para la frontera con reconocimiento;
* `PRC-010` para planificación;
* `PRC-011` para asignación de recursos;
* `PRC-012` para Desplazamiento;
* `PRC-013` para acreditación mediante evidencia;
* procesos responsables de comunicaciones y cierre cuando resulten aplicables;
* `DA-000`;
* `NOM-001`;
* `NOM-002`;
* `NOM-004`;
* `ARQ-000`.

Los DA anteriores, especialmente los que contienen decisiones, retornos y convergencias comparables, se utilizarán únicamente como precedentes de representación. No se trasladará automáticamente su estructura.

### 5.4. Trazabilidad funcional principal

Como referencias directas estructurales se mantienen los RF identificados por `CU-014`: `RF-PRA-002`, `RF-PRA-003`, `RF-PRA-004`, `RF-PRA-005`, `RF-CAL-001` y `RF-AUD-001`.

Cuando concurra su supuesto se aplicarán además `RF-PRA-008`, `RF-PRA-009`, `RF-PRA-010`, `RF-INS-001`, `RF-INS-002`, `RF-EVA-003`, `RF-NOR-003` y `RF-AUD-004`.

Como reglas directas estructurales se mantienen `RN-PRA-003`, `RN-PRA-004`, `RN-PRA-005`, `RN-PRA-014`, `RN-PRA-015`, `RN-PRA-017`, `RN-CAL-009`, `RN-CAL-010`, `RN-CAL-014`, `RN-CAL-015`, `RN-AUD-001` y `RN-AUD-002`, junto con las reglas condicionadas de Instructor, evaluación, Normativa, Auditoria y composición de Practica identificadas por las fuentes responsables.

Esta trazabilidad no convierte el DA en catálogo de RF/RN ni transfiere al diagrama la responsabilidad de definirlas.

---

## 6. Nivel de representación

### 6.1. Nivel

`DA-013` se mantendrá en:

**nivel funcional o conceptual.**

### 6.2. Exclusiones técnicas

No se incorporarán controladores, servicios, repositorios, endpoints, tablas, modelos Eloquent, clases Java, componentes Android, consultas SQL, transacciones, mecanismos de persistencia ni decisiones de interfaz no definidas.

### 6.3. Significado de los elementos

Las `Action`, `Decision Node`, `Merge Node`, `Activity Final`, `Activity Partition` y `Control Flow` representan comportamiento y responsabilidad funcional.

Su existencia no implica automáticamente clase, método, componente, servicio, tabla ni estructura futura de persistencia.

---

## 7. Particiones y responsabilidades

Se establecen inicialmente dos `Activity Partition`.

### 7.1. `Gestor`

**Responsabilidad**

Representa las intervenciones externas del Gestor: iniciar la gestión, identificar o confirmar Instructores, recursos, Fechas y participantes cuando corresponda, aportar o confirmar Resultados, decidir dentro de su ámbito autorizado y confirmar la actuación resultante.

**Documentation exacta**

> Representa la responsabilidad funcional externa del Gestor durante la gestión de una realización concreta de Practica: inicia la actuación, aporta o confirma los datos y hechos que le corresponden, identifica participantes y recursos cuando proceda, confirma Resultados y adopta las decisiones organizativas de su ámbito autorizado, sin sustituir las comprobaciones internas del Sistema ni adquirir autorización universal.

### 7.2. `Sistema`

**Responsabilidad**

Representa la identificación del contexto, determinación y comprobación de condiciones, conservación de Instructor, ubicación, recursos, Fechas, participaciones y Resultados, determinación de efectos y mantenimiento del histórico funcional.

**Documentation exacta**

> Representa la responsabilidad del Sistema de identificar y conservar el contexto de la realización de Practica, determinar y comprobar las condiciones aplicables, mantener diferenciados planificación y hechos efectivos, conservar participantes, ubicación, recursos, Fechas y Resultados, determinar los efectos funcionales que correspondan y preservar el histórico de la realización sin sustituirlo por Auditoria técnica.

### 7.3. Participantes del dominio que no constituyen particiones

No se crearán particiones permanentes para `Instructor`, `Alumno`, Centro, `LugarPractica`, Buque, Recurso ni `TituloPractica`.

Instructor y Alumno intervienen en el dominio, pero no interactúan directamente con el Sistema en la arquitectura funcional actual. Sus hechos se representan mediante acciones del Gestor y del Sistema, no mediante actores o particiones artificiales.

---

## 8. Actividades principales

### 8.1. Inicio, contexto y realización

1. `Solicitar gestión de una realización de Practica` — `Gestor`.
2. `Identificar Acta, Practica y contexto funcional` — `Sistema`.
3. `Determinar TituloPractica aplicable cuando corresponda` — `Sistema`.
4. `Localizar realización existente compatible` — `Sistema`.
5. `Constituir ActaPractica cuando sea necesario` — `Sistema`.
6. `Determinar condiciones aplicables a la realización` — `Sistema`.

### 8.2. Instructor

7. `Determinar necesidad de Instructor` — `Sistema`.
8. `Identificar Instructor o Instructores participantes` — `Gestor`, cuando corresponda.
9. `Comprobar condiciones y capacitación de Instructor` — `Sistema`.
10. `Conservar participación contextual de Instructor` — `Sistema`.

### 8.3. Ubicación, recursos, logística y Fechas

11. `Determinar referencia de ubicación de la realización` — `Sistema`.
12. `Determinar tramos diferenciados cuando sean necesarios` — `Sistema`.
13. `Identificar Buque y recursos participantes` — `Gestor`, cuando corresponda.
14. `Comprobar condiciones relevantes de los recursos` — `Sistema`.
15. `Identificar necesidades logísticas relacionadas` — `Sistema`.
16. `Determinar o confirmar Fechas funcionales` — `Gestor`.
17. `Conservar diferenciadas previsión y realización efectiva` — `Sistema`.

### 8.4. Participaciones individuales

18. `Identificar AlumnoActa participante` — `Gestor`.
19. `Reevaluar condiciones individuales exigibles` — `Sistema`.
20. `Registrar participación efectiva en AlumnoActaPractica` — `Sistema`, cuando exista.
21. `Aportar o confirmar Resultado individual` — `Gestor`, cuando corresponda.
22. `Conservar Resultado en la participación individual` — `Sistema`.
23. `Determinar efecto sobre TituloPractica` — `Sistema`, cuando corresponda.
24. `Determinar si existen más participaciones que tratar` — `Sistema`.

### 8.5. Coherencia, confirmación y cierre

25. `Comprobar coherencia global de la realización` — `Sistema`.
26. `Confirmar actuación según las comprobaciones` — `Gestor`.
27. `Consolidar realización y participaciones con sus efectos` — `Sistema`.
28. `Conservar histórico funcional de la realización` — `Sistema`.
29. `Informar al Gestor del Resultado de la gestión` — `Sistema`.

No todas las acciones se ejecutarán en todos los recorridos.

---

## 9. Decisiones y recorridos

### 9.1. ¿Existe ya la misma realización?

Después de identificar el contexto:

* `[existe y corresponde]` → reutilizar el `ActaPractica` existente;
* `[no existe]` → constituir un nuevo `ActaPractica`;
* `[posible duplicidad o contexto incoherente]` → detener la consolidación hasta resolver la identidad correcta.

Una nueva gestión no deberá duplicar una realización ya representada.

### 9.2. ¿La realización pretende satisfacer un TituloPractica?

Se diferenciará:

* `[sí]` → identificar `TituloPractica` antes de atribuir efectos académicos;
* `[no]` → continuar sin inventar una exigencia académica.

La ausencia de `TituloPractica` no impide toda realización; impide atribuirle ese efecto cuando sería necesario identificarlo.

### 9.3. ¿Se requiere Instructor?

* `[no]` → continuar hacia ubicación;
* `[sí]` → identificar uno o varios Instructores y comprobar las condiciones aplicables.

### 9.4. ¿Los Instructores satisfacen las condiciones exigibles?

* `[sí]` → conservar su participación contextual;
* `[condición pendiente no impeditiva]` → conservar el pendiente y limitar únicamente el efecto correspondiente;
* `[condición impeditiva]` → no atribuir validez funcional al efecto afectado; si el hecho material ya se produjo, deberá conservarse históricamente.

### 9.5. ¿El Centro del Acta resulta suficiente como ubicación?

* `[sí]` → utilizar Centro como referencia ordinaria;
* `[no]` → identificar `LugarPractica` específico.

Cuando una única realización necesite varias partes con ubicación diferenciada, podrá utilizarse `TramoActaPractica`.

### 9.6. ¿Se necesitan recursos o logística especializada?

La decisión agrupa funcionalmente:

* `[sin recursos adicionales]` → continuar;
* `[con recursos]` → identificar y comprobar recursos;
* `[requiere Desplazamiento u otra gestión especializada]` → relacionar con el proceso responsable y continuar únicamente con el Resultado necesario para la realización.

`DA-013` no ejecutará íntegramente `CU-011` ni `CU-012`.

### 9.7. ¿Existe participación efectiva del AlumnoActa?

Para cada AlumnoActa tratado:

* `[participa]` → registrar `AlumnoActaPractica`;
* `[no participa]` → conservar la no asistencia o situación aplicable sin crear una participación ficticia.

### 9.8. ¿La participación requiere Resultado?

* `[sí]` → obtener o confirmar el Resultado y conservarlo en `AlumnoActaPractica`;
* `[no]` → continuar sin inventar Resultado.

### 9.9. ¿La participación satisface TituloPractica?

Cuando exista `TituloPractica` aplicable:

* `[satisface]` → conservar el fundamento funcional de la satisfacción;
* `[no satisface]` → conservar participación y Resultado sin atribuir satisfacción;
* `[efecto pendiente]` → conservar el pendiente sin eliminar la participación;
* `[no puede determinarse]` → conservar la situación sin afirmar satisfacción.

### 9.10. ¿Existen más participaciones?

* `[sí]` → retornar a `Identificar AlumnoActa participante`;
* `[no]` → continuar a la comprobación global.

Este retorno expresa tratamiento iterativo de participantes y no concurrencia obligatoria.

### 9.11. ¿La realización es globalmente coherente para consolidar?

* `[sí]` → solicitar confirmación del Gestor;
* `[con efectos limitados o pendientes]` → conservar la realización y limitar únicamente los efectos afectados cuando las reglas lo permitan;
* `[incoherencia bloqueante]` → no consolidar como válida la situación incoherente y conservar la información necesaria para su resolución;
* `[hecho material producido con condición impeditiva]` → conservar el hecho material y la incidencia, sin atribuir el efecto funcional impedido.

### 9.12. Antecedente histórico

Si durante la gestión se detecta que el supuesto corresponde realmente a una realización anterior que debe aprovecharse en el contexto actual:

* no se creará un nuevo `ActaPractica` para simular la realización actual;
* se conservará el antecedente original;
* y se derivará al proceso de reconocimiento cuando corresponda.

---

## 10. Resultados funcionales representados

Se establecen inicialmente cinco Resultados funcionales principales del recorrido de gestión.

### 10.1. `Realización consolidada`

La realización y las participaciones que correspondan quedan suficientemente contextualizadas y conservadas con los efectos válidos que procedan.

### 10.2. `Realización consolidada con efectos pendientes o limitados`

El hecho funcional puede conservarse, pero uno o varios efectos permanecen pendientes o limitados por condiciones que no deben convertir automáticamente toda la realización en inexistente.

### 10.3. `Hecho material conservado sin efecto funcional válido`

La actividad se produjo materialmente, pero una condición impeditiva impide atribuirle determinado efecto. El histórico conserva lo ocurrido y la causa relevante.

### 10.4. `Gestión no consolidada por incoherencia`

La información disponible no permite consolidar válidamente la realización o participación pretendida sin resolver una incoherencia relevante.

### 10.5. `Antecedente derivado a reconocimiento`

La situación corresponde a una realización histórica que no debe duplicarse como nueva; su posible utilización en el contexto actual se remite al mecanismo de reconocimiento responsable.

Estos Resultados no sustituyen los Resultados individuales de `AlumnoActaPractica` ni el Estado propio de otros conceptos.

---

## 11. Excepciones e interrupciones

El diagrama deberá permitir representar, sin convertir cada excepción textual en una rama independiente innecesaria:

* Acta o Practica no identificables;
* `TituloPractica` no identificable cuando se pretende atribuir satisfacción;
* posible duplicidad de `ActaPractica`;
* Instructor no válido o capacitación insuficiente cuando sea exigible;
* ubicación incompatible;
* Recurso obligatorio no válido o no disponible;
* `AlumnoActa` no identificable;
* posible duplicidad de `AlumnoActaPractica`;
* Resultado incoherente con la participación;
* participación confundida con satisfacción;
* antecedente histórico tratado erróneamente como realización nueva;
* Fecha funcional incoherente;
* planificación sin realización efectiva;
* no asistencia;
* cambio posterior de condiciones individuales;
* autorización insuficiente del Usuario que actúa como Gestor;
* e información histórica insuficiente para interpretar correctamente una realización previa.

Cuando una excepción corresponda a un proceso especializado, `DA-013` conservará la frontera y no absorberá dicho proceso.

---

## 12. Decisiones de modelado

### 12.1. Particiones

Se utilizarán únicamente:

`Gestor | Sistema`.

No se crean particiones para Instructor o Alumno porque actualmente no existe interacción directa de estos participantes con el Sistema.

### 12.2. Concurrencia

No se identifica inicialmente concurrencia funcional obligatoria.

Por tanto:

**Fork Node = no previsto inicialmente.**

**Join Node = no previsto inicialmente.**

La existencia de varios Instructores, recursos o AlumnoActa no implica por sí misma ejecución concurrente en el Activity Diagram.

### 12.3. Iteración

El tratamiento de varios `AlumnoActa` se representará mediante retorno funcional desde `¿Existen más participaciones?` al corredor de participación individual.

No se duplicará gráficamente el mismo bloque para cada Alumno.

### 12.4. Merge Nodes

Se utilizarán Merge Nodes únicamente donde varios recorridos alternativos deban continuar por un tramo común, especialmente:

* realización existente o recién constituida;
* Instructor no requerido o participación de Instructor ya resuelta;
* Centro ordinario o ubicación específica ya determinada;
* recursos/logística resueltos o no requeridos;
* participación con o sin Resultado individual;
* efectos de `TituloPractica` resueltos;
* y recorridos de consolidación que deban conservar un corredor común de histórico e información final.

### 12.5. Object Nodes

No se crearán automáticamente Object Nodes para `Acta`, `Practica`, `TituloPractica`, `ActaPractica`, `AlumnoActa`, `AlumnoActaPractica`, `Instructor`, `LugarPractica`, Centro, Recurso, Fecha, Resultado, Configuracion o Auditoria.

Solo se incorporarían si una revisión posterior demostrara valor documental real.

### 12.6. Guardas

Las guardas serán funcionales y legibles. Se preferirán formulaciones como:

* `[existe y corresponde]` / `[no existe]`;
* `[requiere Instructor]` / `[no requiere Instructor]`;
* `[condiciones satisfechas]` / `[pendiente no impeditivo]` / `[condición impeditiva]`;
* `[Centro suficiente]` / `[requiere LugarPractica]`;
* `[participa]` / `[no participa]`;
* `[requiere Resultado]` / `[no requiere Resultado]`;
* `[satisface]` / `[no satisface]` / `[efecto pendiente]` / `[indeterminado]`;
* `[hay más participaciones]` / `[no hay más participaciones]`;
* `[coherente]` / `[efectos limitados]` / `[incoherencia bloqueante]`.

### 12.7. Configuracion y seguridad

`Configuracion` permanece como contexto transversal y no se convierte en acción o decisión interna de este DA.

La actuación del Gestor presupone un `Usuario` autenticado con acceso efectivo conforme a las reglas vigentes de seguridad. La autorización no sustituye las condiciones funcionales de validez de la realización.

---

## 13. Correspondencia con la materialización UML

`DA-013` dispone de representación material en Visual Paradigm 17, revisada visualmente mediante la imagen exportada y contrastada estructuralmente mediante XMI. Ambas se mantienen como evidencias auxiliares y no como fuentes semánticas independientes.

La cadena de autoridad será:

`CU-014 / PRC-004 y fuentes responsables`
→ `DA-013 — fuente canónica`
→ `DA-013-Implementacion-Visual-Paradigm.md — guía específica`
→ `Activity Diagram materializado`
→ `XMI / imágenes — evidencias de contraste`.

La materialización no podrá introducir decisiones funcionales nuevas. Cualquier necesidad detectada durante la construcción deberá resolverse primero en la fuente responsable.

---

## 14. Correspondencia con el modelo

### 14.1. Activity Diagram

**Nombre exacto**

`DA-013 — Gestionar la realización de una Practica`

**Documentation exacta**

> Representa el recorrido funcional mediante el que el Gestor gestiona una realización concreta de Practica dentro de un Acta y el Sistema determina sus condiciones, Instructores, ubicación, recursos, Fechas, participaciones individuales, Resultados y efectos, conservando diferenciadas planificación, realización efectiva, participación, satisfacción y reconocimiento y preservando el histórico funcional de lo realmente ocurrido.

### 14.2. Nodo inicial

**Elemento UML:** Initial Node.  
**Partición:** `Gestor`.

**Documentation exacta**

> Indica el inicio del recorrido funcional en el que el Gestor solicita gestionar una realización concreta de Practica dentro de un contexto de Acta suficientemente identificable.

### 14.3. Finales previstos

Los `Activity Final` utilizarán inicialmente los nombres:

* `Realización consolidada`;
* `Realización con efectos pendientes o limitados`;
* `Hecho material conservado sin efecto funcional válido`;
* `Gestión no consolidada por incoherencia`;
* `Antecedente derivado a reconocimiento`.

La construcción material deberá comprobar si todos necesitan nodo final independiente o si algún Resultado puede conservarse con una convergencia final sin perder significado.

---

## 15. Criterios de validación

Antes de considerar estabilizada la estructura del DA deberá comprobarse que:

1. el recorrido comienza con una actuación real del Gestor;
2. las precondiciones de acceso no se transforman en acciones de seguridad;
3. `Acta`, `Practica` y contexto se identifican antes de crear efectos;
4. `TituloPractica` solo interviene cuando corresponde;
5. no se duplica `ActaPractica`;
6. Instructor solo se exige cuando corresponde;
7. la capacitación se comprueba únicamente cuando resulte exigible;
8. Centro y `LugarPractica` conservan sus significados diferenciados;
9. `TramoActaPractica` no se utiliza salvo necesidad real;
10. asignación de recursos y utilización efectiva permanecen diferenciadas;
11. Desplazamiento permanece fuera de la responsabilidad completa del DA;
12. Fechas previstas y efectivas permanecen diferenciadas;
13. no asistencia no crea `AlumnoActaPractica` ficticio;
14. Resultado se conserva en la participación correcta;
15. Resultado favorable no equivale automáticamente a satisfacción;
16. la satisfacción se determina respecto del `TituloPractica` aplicable;
17. condiciones pendientes limitan únicamente los efectos que correspondan;
18. hechos materiales producidos no desaparecen por una invalidez funcional posterior;
19. antecedentes históricos no se duplican como nuevas realizaciones;
20. el tratamiento de varios AlumnoActa utiliza iteración legible;
21. no existe concurrencia artificial;
22. las decisiones son preguntas funcionales reales;
23. las guardas son comprensibles y coherentes;
24. los Merge Nodes representan convergencia y no sincronización;
25. `Auditoria` no sustituye el histórico funcional;
26. Instructor y Alumno no se convierten en actores o particiones sin interacción directa;
27. Configuracion no se diseña prematuramente dentro del DA;
28. no se absorben planificación, recursos, Desplazamiento, acreditación, reconocimiento ni comunicaciones;
29. no se introducen clases o componentes técnicos prematuros;
30. la futura guía de implementación permite construir cada elemento con origen, destino y Documentation exacta.

---

## 16. Cuestiones abiertas y estado

### 16.1. Estado actual

`DA-013 — Gestionar la realización de una Practica` se encuentra en:

**Versión 1.0 — Consolidado.**

La definición funcional, la materialización en Visual Paradigm 17, la revisión visual, el contraste XMI, la revisión formal contra los 43 criterios de `DA-000` y la evaluación independiente de Sequence Diagram conforme a `DS-000` han sido completados. La evaluación de DS resulta positiva y origina `DS-013 — Gestionar la realización de una Practica`, sin introducir correcciones funcionales en este DA.

### 16.2. Decisiones iniciales establecidas

* existencia del DA justificada;
* fuente principal `CU-014`;
* proceso principal `PRC-004`;
* nivel funcional o conceptual;
* dos particiones: `Gestor | Sistema`;
* Instructor y Alumno permanecen como participantes del dominio, no actores del Sistema;
* planificación ≠ realización;
* asignación ≠ utilización efectiva;
* realización ≠ participación;
* participación ≠ Resultado favorable;
* Resultado favorable ≠ satisfacción automática;
* realización actual ≠ reconocimiento;
* hecho material ≠ validez automática de todos sus efectos;
* histórico funcional ≠ `Auditoria`;
* tratamiento iterativo de varios `AlumnoActa`;
* ausencia inicial de concurrencia obligatoria;
* y cinco Resultados funcionales principales candidatos a cierre gráfico.

### 16.3. Comprobaciones completadas y pendiente de cierre

Quedan completadas:

1. construcción material en Visual Paradigm 17 siguiendo la guía específica;
2. revisión estructural amplia de acciones, decisiones, guardas, Merge Nodes y finales;
3. contraste visual del diagrama completo;
4. contraste XMI como evidencia estructural complementaria;
5. revisión formal contra los 43 criterios de `DA-000`;
6. revisión transversal contra `CU-014`, `PRC-004`, DOM, RF/RN, NOM y ARQ vigentes.

La evaluación independiente de Sequence Diagram conforme a `DS-000` ha resultado positiva. Se crea `DS-013 — Gestionar la realización de una Practica` como perspectiva temporal complementaria. Esta decisión no modifica el comportamiento canónico de `DA-013`.

---

## 17. Revisión formal conforme a DA-000

### 17.1. Método de aplicación

Se ha realizado la revisión formal completa de `DA-013` contra los **43 criterios de calidad vigentes** definidos en §19 de `DA-000 — Marco de diagramas de actividad`.

La comprobación combina el presente documento canónico, la guía específica de implementación, la representación material en Visual Paradigm 17, la revisión visual de la imagen exportada, el contraste estructural mediante XMI, `CU-014`, `PRC-004`, RF/RN vigentes, DOM, NOM y ARQ aplicables y el inventario de la familia DA. El XMI y la imagen se utilizan como evidencias complementarias y no como fuentes funcionales independientes.

### 17.2. Justificación, fuentes y nivel — criterios 1–10

Los criterios 1–10 quedan **10/10 satisfechos**. Existe necesidad real del diagrama; fuente principal, proceso y fuentes complementarias están identificados; los precedentes se utilizan únicamente como referencia; el nivel funcional o conceptual es explícito y coherente; las Actions tienen significado y granularidad funcional; y la `Documentation` necesaria se conserva canónicamente y se repite de forma controlada en la guía específica.

### 17.3. Decisiones, guardas y responsabilidades — criterios 11–20

Los criterios 11–20 quedan **10/10 satisfechos**. Las decisiones representan condiciones funcionales reales, las guardas son semánticas, los `Merge Node` recomponen alternativas y no sustituyen sincronizaciones, no existe concurrencia artificial y las particiones `Gestor | Sistema` expresan responsabilidades sin convertir participantes del dominio en actores o componentes técnicos.

### 17.4. Excepciones, Resultados y fronteras — criterios 21–30

Los criterios 21–30 quedan **10/10 satisfechos**. Se reutilizan responsabilidades existentes sin inventar actores o componentes; las excepciones significativas alteran el recorrido cuando corresponde; intento, hecho material, validez y Resultado permanecen diferenciados; los fallos o condiciones impeditivas no borran lo ocurrido; y los Resultados funcionales pueden derivarse inequívocamente de los recorridos representados.

### 17.5. Trazabilidad, guía y materialización — criterios 31–40

31. **Satisfecho.** El diagrama no anticipa mecanismos técnicos incompatibles con su nivel funcional o conceptual.
32. **Satisfecho.** La trazabilidad con `CU-014`, `PRC-004`, RF/RN, DOM, NOM y ARQ resulta suficiente y mantiene explícitas las fronteras con planificación, recursos, Desplazamiento, acreditación, reconocimiento y comunicaciones.
33. **Satisfecho.** La guía específica proporciona tipo UML, nombre funcional, partición, `Documentation`, origen, destino, guardas y convergencias; los códigos auxiliares se acompañan de denominación funcional legible.
34. **Satisfecho.** La construcción se organiza en bloques A–E y checkpoints amplios, evitando revisiones triviales elemento a elemento.
35. **Satisfecho.** La revisión visual del diagrama completo permite seguir el flujo principal, retornos, ramas terminales y convergencias sin ambigüedad funcional relevante.
36. **Satisfecho.** No se utilizan Notes UML para sustituir comportamiento que deba representarse mediante Actions, decisiones, guardas, convergencias o finales.
37. **Satisfecho.** El XMI final se ha utilizado como comprobación estructural de la materialización y contiene el diagrama `DA-013`, sus elementos principales y las terminaciones funcionales revisadas.
38. **Satisfecho.** El contraste XMI complementa la revisión visual y no la sustituye.
39. **Satisfecho.** La representación material revisada conserva el comportamiento definido por `DA-013` y sus fuentes responsables.
40. **Satisfecho.** Visual Paradigm, la imagen y el XMI permanecen trazables a la fuente canónica sin adquirir autoridad semántica independiente.

**Resultado — criterios 31–40 = 10/10 satisfechos.**

### 17.6. Valor documental e inventario — criterios 41–43

41. **Satisfecho.** El diagrama aporta claridad adicional al hacer visibles identidad de realización, condiciones, Instructor, ubicación, recursos, participaciones, Resultados, efectos, retornos y terminaciones.
42. **Satisfecho.** El identificador `DA-013` y el nombre `Gestionar la realización de una Practica` permiten localizar de forma estable documento y representación.
43. **Satisfecho tras propagación.** El `../README.md` de la familia DA se actualiza para incorporar `DA-013` al inventario con estado `En revisión`.

**Resultado — criterios 41–43 = 3/3 satisfechos.**

### 17.7. Resultado formal de la revisión

La revisión formal completa de los **43 criterios vigentes de `DA-000`** queda concluida:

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

La revisión transversal confirma además que el diagrama mantiene las distinciones vigentes entre `Practica`, `TituloPractica`, `ActaPractica`, `AlumnoActaPractica`, `ActaPracticaInstructor`, ubicación, recursos, Fechas, Resultado, satisfacción y reconocimiento. No se detecta una corrección funcional o UML bloqueante.

---

## 18. Guía específica de implementación

La construcción material se documenta separadamente en:

`DA-013-Implementacion-Visual-Paradigm.md` (referencia de trabajo: `../../../implementacion/visual-paradigm/diagramas-actividad/DA-013-Implementacion-Visual-Paradigm.md`)

`DA-013` conserva la definición canónica del flujo, acciones, decisiones, guardas, convergencias, particiones, Resultados, trazabilidad y `Documentation` independiente de herramienta.

La guía específica y `NOM-004` conservarán el procedimiento concreto de creación, disposición, revisión visual, XMI y exportaciones.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
