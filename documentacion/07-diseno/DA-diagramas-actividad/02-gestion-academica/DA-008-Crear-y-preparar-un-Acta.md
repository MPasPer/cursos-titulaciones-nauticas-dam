# DA-008 — Crear y preparar un Acta

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-008 — Crear y preparar un Acta.jpg>).

| Campo                       | Valor |
|-----------------------------|-------|
| **Documento**               | Crear y preparar un Acta |
| **Identificador**           | `DA-008` |
| **Versión** | 1.1 |
| **Estado**                  | Consolidado |
| **Autor**                   | Miguel Angel Pastora Pereila |
| **Fecha de creación**       | 2026-09-17 |
| **Última revisión** | 2026-11-16 |
| **Descripción**             | Representa mediante UML Activity Diagram el recorrido funcional por el que un Gestor considera una nueva Acta, determina progresivamente su contexto, valora la información pertinente, diferencia impedimentos obligatorios de circunstancias de valoración y decide realizarla o no realizarla, consolidando su preparación únicamente cuando corresponde. |
| **Documentos relacionados** | `DA-000`, `CU-009`, `PRC-002`, `RF-000`, `DOM-000`, `DOM-001`, `DOM-002`, `DOM-003`, `CU-000`, `NOM-001`, `NOM-002`, `ARQ-000`, `DS-000` |
| **Dependencias**            | Comportamiento funcional definido por `CU-009 — Crear y preparar un Acta` y recorrido funcional definido por `PRC-002 — Crear y preparar un Acta`, junto con los requisitos, reglas de negocio y conceptos de dominio vigentes aplicables |
| **Palabras clave**          | actividad, Gestor, Acta, Titulo, Plantilla, Configuracion, Normativa, Examen, Practica, recursos, previsión, decisión, preparación, trazabilidad, Resultado |

---

## Índice

1. [1. Propósito](#1-propósito)
2. [2. Identificación del diagrama](#2-identificación-del-diagrama)
3. [3. Alcance](#3-alcance)
4. [4. Fuentes y trazabilidad](#4-fuentes-y-trazabilidad)
5. [5. Nivel de representación](#5-nivel-de-representación)
6. [6. Actividades principales](#6-actividades-principales)
7. [7. Decisiones y recorridos](#7-decisiones-y-recorridos)
8. [8. Particiones y responsabilidades](#8-particiones-y-responsabilidades)
9. [9. Excepciones e interrupciones](#9-excepciones-e-interrupciones)
10. [10. Decisiones de modelado](#10-decisiones-de-modelado)
11. [11. Correspondencia con la materialización UML](#11-correspondencia-con-la-materialización-uml)
12. [12. Correspondencia con el modelo](#12-correspondencia-con-el-modelo)
13. [13. Criterios de validación](#13-criterios-de-validación)
14. [14. Cuestiones abiertas y estado](#14-cuestiones-abiertas-y-estado)
15. [15. Criterios canónicos de estructura y legibilidad](#15-criterios-canónicos-de-estructura-y-legibilidad)
16. [16. Guía específica de implementación](#16-guía-específica-de-implementación)
17. [17. Referencias del conjunto](#17-referencias-del-conjunto)

---

## 1. Propósito

Representar mediante un UML Activity Diagram el recorrido funcional
principal y los recorridos relevantes de:

`CU-009 — Crear y preparar un Acta`.

El diagrama deberá hacer visible cómo un `Gestor`, ante un interés,
necesidad, propuesta, instrucción u otro motivo funcional pertinente,
puede iniciar o asumir el estudio de una nueva Acta, constituir un
contexto inicial identificable, reunir y valorar la información
necesaria y adoptar la decisión funcional de realizarla o no realizarla.

Deberá facilitar especialmente la comprensión de:

-   la diferencia entre motivo de la iniciativa y actor que conduce el
    caso;
-   la identificación del Titulo y del contexto organizativo mínimo;
-   la creación del contexto inicial y la existencia de un Acta todavía
    no preparada;
-   la creación directa o la utilización opcional de una Plantilla;
-   la determinación de Titulo, Empresa, Centros, Normativa,
    Configuracion y condiciones concretas;
-   la valoración de formación teórica, tiempo, Examen, prácticas,
    recursos, logística, participación prevista y economía;
-   la diferencia entre previsiones y hechos o asignaciones efectivas;
-   la posibilidad de información todavía insuficiente;
-   la diferencia entre impedimento obligatorio y circunstancia
    desfavorable no impeditiva;
-   la presentación de información pertinente al Gestor;
-   la decisión humana de realizar o no realizar el Acta;
-   la comprobación final de coherencia;
-   la consolidación de la preparación únicamente cuando corresponde;
-   y la conservación de trazabilidad e histórico funcional.

El Activity Diagram no deberá convertirse en una transcripción gráfica
uno a uno de `CU-009` o `PRC-002`, ni introducir comportamiento nuevo.

------------------------------------------------------------------------

## 2. Identificación del diagrama

  --------------------------------------------------------------------------
  Campo                               Valor
  ----------------------------------- --------------------------------------
  **Identificador**                   `DA-008`

  **Nombre**                          Crear y preparar un Acta

  **Tipo UML**                        Activity Diagram

  **Nivel**                           Funcional o conceptual

  **Elemento principal relacionado**  `CU-009 — Crear y preparar un Acta`

  **Proceso principal relacionado**   `PRC-002 — Crear y preparar un Acta`

  **Actor principal relacionado**     `Gestor`

  **Actores secundarios               No se identifica actualmente ningún
  relacionados**                      actor secundario universalmente
                                      necesario

  **Sujeto funcional principal**      `Acta`

  **Representación en Visual Paradigm Construida, revisada visualmente y
  17**                                contrastada mediante XMI
  --------------------------------------------------------------------------

### 2.1. Justificación de existencia

La evaluación formal conforme a `DA-000` confirma que la representación
aporta valor adicional porque el recorrido combina numerosas decisiones
y convergencias:

-   creación directa o utilización opcional de Plantilla;
-   información suficiente o todavía insuficiente;
-   convocatoria concreta de Examen u horizonte razonablemente
    compatible;
-   recursos determinados o todavía previsionales;
-   condiciones obligatorias y circunstancias de valoración;
-   existencia o ausencia de impedimento obligatorio;
-   decisión del Gestor de realizar o no realizar el Acta;
-   consolidación o no consolidación de la preparación;
-   y permanencia posible de un Acta existente pero todavía no
    preparada.

La creación de `DA-008` no responde a correspondencia numérica con
`CU-009`. `DA-008` es el siguiente identificador disponible comprobado
en el inventario vigente de la familia `DA`.

### 2.2. Objetivo gráfico principal

El recorrido nuclear deberá poder seguirse visualmente como:

`motivo pertinente`

→ `Gestor inicia o asume el estudio`

→ `Titulo y contexto mínimo`

→ `contexto inicial del Acta`

→ `Acta existente, todavía no preparada`

→ `fuentes y condiciones aplicables`

→ `valoración de realización`

→ `información suficiente`

→ `impedimentos obligatorios`

→ `información pertinente al Gestor`

→ `decisión del Gestor`

→ `coherencia final`

→ `consolidación de la preparación`

→ `Resultado`.

### 2.3. Resultados funcionales generales

El diagrama deberá conservar los tres estados de terminación
funcionalmente significativos establecidos por `CU-009`:

-   `Acta preparada`;
-   `Decisión de no realizar`;
-   `Preparación pendiente`.

Un impedimento obligatorio o una incoherencia no deberán transformarse
automáticamente en una decisión discrecional negativa del Gestor.
Deberán impedir la consolidación de la preparación mientras subsistan.

------------------------------------------------------------------------

## 3. Alcance

### 3.1. Incluido

`DA-008` representará, con la granularidad gráfica que finalmente
resulte adecuada:

-   inicio del estudio ante un motivo funcional pertinente;
-   identificación del Titulo y contexto organizativo mínimo;
-   creación del contexto inicial del Acta;
-   diferenciación entre Acta existente y Acta preparada;
-   determinación de Empresa y Centros;
-   recuperación de condiciones del Titulo;
-   determinación de Normativa;
-   resolución de Configuracion efectiva;
-   utilización opcional de Plantilla;
-   incorporación de decisiones organizativas permitidas;
-   determinación progresiva de condiciones concretas;
-   valoración de formación teórica y margen temporal;
-   tratamiento de convocatoria u horizonte de Examen;
-   valoración de prácticas, Instructores, lugares, Buques, recursos y
    logística;
-   consideración de participación prevista cuando resulte relevante;
-   diferenciación de límites normativos, físicos, operativos,
    organizativos y económicos;
-   consideración de condiciones económicas y estimación previa cuando
    proceda;
-   detección de información insuficiente;
-   comprobación de impedimentos obligatorios;
-   presentación de circunstancias de valoración;
-   decisión del Gestor;
-   comprobación final de suficiencia y coherencia;
-   consolidación de la preparación;
-   trazabilidad e histórico funcional;
-   y Resultados.

### 3.2. Fuera de alcance

No deberá representar íntegramente como recorridos internos de `DA-008`:

-   incorporación efectiva de Alumnos mediante `AlumnoActa`;
-   realización de formación teórica;
-   realización concreta de prácticas;
-   participación individual en Examen;
-   Resultados académicos;
-   situación académica individual;
-   planificación y reprogramación detalladas;
-   asignación funcional completa de recursos;
-   materialización de ObligacionesEconomicas, Pagos, PagoObligacion o
    ApunteContable;
-   comunicaciones posteriores completas;
-   cambios de titulación;
-   traslados entre Actas;
-   cierre del Acta;
-   mantenimiento de Configuracion;
-   mantenimiento de Plantillas;
-   ni decisiones técnicas de persistencia o implementación.

Cuando alguno de estos ámbitos sea relevante para decidir sobre la
realización del Acta, el diagrama representará únicamente la
información, condición o necesidad funcional imprescindible para el
recorrido de `CU-009`.

### 3.3. Frontera con Plantilla

La Plantilla constituye una vía opcional de preparación dentro del mismo
objetivo.

El diagrama deberá representar:

`usar Plantilla`

como decisión subordinada del recorrido, no como otro caso de uso ni
como comportamiento obligatorio.

### 3.4. Frontera con planificación y recursos

`DA-008` podrá mostrar que deben existir previsiones temporales o una
disponibilidad razonable de medios para que el Gestor pueda valorar la
realización.

No deberá convertir:

`previsión`

en:

`planificación detallada`

ni:

`disponibilidad razonable`

en:

`asignación funcional efectiva`.

### 3.5. Frontera con economía

La estimación económica constituye información para la decisión.

El diagrama no deberá representar la previsión como
`ObligacionEconomica`, `Pago`, `PagoObligacion` o `ApunteContable`.

La rentabilidad positiva no será una guarda universal de éxito.

------------------------------------------------------------------------

## 4. Fuentes y trazabilidad

### 4.1. Fuente funcional principal

`CU-009 — Crear y preparar un Acta`.

Define el objetivo del Gestor, alcance, actores, disparador,
precondiciones, recorrido, alternativas, excepciones, postcondiciones y
Resultados.

### 4.2. Proceso principal relacionado

`PRC-002 — Crear y preparar un Acta`.

Conserva la responsabilidad sobre el proceso funcional de creación y
preparación del Acta.

### 4.3. Requisito nuclear

`RF-ACT-007 — Proporcionar información para decidir y preparar la realización de un Acta`.

### 4.4. Reglas nucleares

-   `RN-ACT-009 — Preparación y decisión de realización de un Acta`.
-   `RN-ACT-010 — Diferencia entre impedimento obligatorio y circunstancia de valoración`.

### 4.5. Fuentes complementarias

Deberán mantenerse como fuentes complementarias, cuando resulten
aplicables:

-   `DOM-000`;
-   `DOM-001`;
-   `DOM-002`;
-   `DOM-003`;
-   `RF-000`;
-   `PRC-001`;
-   `PRC-004`;
-   `PRC-006`;
-   `PRC-010`;
-   `PRC-011`;
-   `PRC-014`;
-   `PRC-015`;
-   `PRC-017`;
-   `CU-000`;
-   `DA-000`;
-   `NOM-001`;
-   `NOM-002`;
-   `ARQ-000`;
-   `DS-000`.

### 4.6. Cadena principal de trazabilidad

`RF-ACT-007 / RN-ACT-009 / RN-ACT-010`

→ `PRC-002 — Crear y preparar un Acta`

→ `CU-009 — Crear y preparar un Acta`

→ `DA-008 — Crear y preparar un Acta`.

`DA-008` representa gráficamente las consecuencias necesarias de estas
fuentes y no sustituye su responsabilidad documental.

------------------------------------------------------------------------

## 5. Nivel de representación

El nivel adoptado será:

**Funcional o conceptual.**

El diagrama deberá expresar:

-   qué ocurre funcionalmente;
-   qué decisiones modifican el recorrido;
-   qué responsabilidad corresponde al Gestor y cuál al Sistema;
-   dónde existen recorridos alternativos o pendientes;
-   dónde convergen recorridos;
-   y cómo se alcanza cada Resultado.

No deberá expresar:

-   pantallas;
-   formularios;
-   controladores;
-   endpoints;
-   servicios técnicos;
-   repositorios;
-   tablas;
-   transacciones;
-   frameworks;
-   ni mecanismos de persistencia.

------------------------------------------------------------------------

## 6. Actividades principales

La estructura inicial de actividades deberá organizarse por significado
funcional, no por correspondencia literal con los treinta pasos de
`CU-009`.

Se prevén inicialmente los siguientes bloques:

1.  **Inicio y constitución del contexto**
    -   recibir o reconocer el motivo pertinente;
    -   iniciar o asumir el estudio;
    -   identificar Titulo y contexto mínimo;
    -   constituir el contexto inicial del Acta.
2.  **Determinación del contexto aplicable**
    -   determinar Empresa y Centros;
    -   recuperar condiciones del Titulo;
    -   determinar Normativa;
    -   resolver Configuracion;
    -   decidir si se utiliza Plantilla;
    -   incorporar decisiones organizativas;
    -   determinar condiciones concretas.
3.  **Valoración de realización**
    -   valorar formación teórica y tiempo;
    -   determinar contexto previsto de Examen;
    -   valorar prácticas y medios;
    -   considerar participación prevista;
    -   valorar condiciones económicas;
    -   reunir información pertinente.
4.  **Suficiencia e impedimentos**
    -   comprobar si la información es suficiente;
    -   comprobar impedimentos obligatorios;
    -   diferenciar circunstancias de valoración.
5.  **Decisión del Gestor**
    -   presentar la situación resultante;
    -   valorar información;
    -   decidir realizar o no realizar.
6.  **Consolidación**
    -   conservar la decisión;
    -   comprobar suficiencia y coherencia final;
    -   consolidar contexto;
    -   conservar trazabilidad;
    -   informar Resultado.

Estos bloques no constituyen elementos UML obligatorios ni grupos
técnicos. La construcción deberá decidir qué conceptos necesitan
realmente una `Action`, un `Decision Node`, un `Merge Node` u otro
elemento UML.

------------------------------------------------------------------------

## 7. Decisiones y recorridos

### 7.1. Utilización de Plantilla

Pregunta funcional:

**¿Se utilizará una Plantilla pertinente?**

Recorridos:

-   `[sí]` → incorporar propuestas y contrastarlas con las fuentes
    obligatorias;
-   `[no]` → continuar directamente con las fuentes y decisiones
    aplicables.

Ambos recorridos deberán converger antes de continuar la determinación
del contexto concreto.

### 7.2. Convocatoria concreta de Examen

Cuando el Titulo exija Examen:

**¿Puede determinarse ya una convocatoria adecuada?**

-   `[sí]` → considerar la convocatoria prevista;
-   `[no]` → valorar un horizonte de Examen razonablemente compatible.

Ambos recorridos mantienen carácter de preparación y no representan
participación individual.

### 7.3. Recursos no definitivamente asignados

Cuando existan medios necesarios todavía no asignados:

**¿Existe previsión razonable suficiente?**

-   `[sí]` → continuar la valoración;
-   `[no]` → la información podrá quedar insuficiente o podrá aparecer
    un impedimento según la naturaleza de la carencia.

No deberá representarse una asignación efectiva inexistente.

### 7.4. Información suficiente

Pregunta funcional:

**¿Existe información suficiente para que el Gestor pueda decidir?**

-   `[no]` → conservar la indeterminación y finalizar o suspender el
    recorrido como `Preparación pendiente`;
-   `[sí]` → continuar hacia la comprobación de impedimentos.

### 7.5. Impedimento obligatorio

Pregunta funcional:

**¿Existe algún impedimento obligatorio?**

-   `[sí]` → no permitir consolidar la preparación; informar y conservar
    el contexto que corresponda;
-   `[no]` → presentar al Gestor las condiciones y circunstancias de
    valoración.

Esta decisión deberá permanecer claramente separada de la decisión
discrecional del Gestor.

### 7.6. Decisión del Gestor

Pregunta funcional:

**¿Decide el Gestor realizar el Acta?**

-   `[no]` → conservar la decisión y finalizar como
    `Decisión de no realizar`;
-   `[sí]` → continuar hacia la comprobación final y la consolidación.

Una circunstancia desfavorable no impeditiva podrá estar presente en
ambos recorridos.

### 7.7. Coherencia final

Antes de consolidar:

**¿El contexto obligatorio es suficiente y coherente?**

-   `[no]` → no consolidar; mantener pendiente o tratar la situación
    conforme a la causa responsable;
-   `[sí]` → consolidar la preparación.

------------------------------------------------------------------------

## 8. Particiones y responsabilidades

Se prevén inicialmente dos particiones:

### 8.1. Gestor

Responsabilidad funcional:

-   iniciar o asumir el estudio;
-   aportar o confirmar información cuando corresponda;
-   decidir si utiliza Plantilla cuando sea una opción;
-   valorar la información pertinente;
-   adoptar la decisión de realizar o no realizar el Acta.

### 8.2. Sistema

Responsabilidad funcional:

-   solicitar, recuperar, determinar y comprobar información;
-   constituir el contexto inicial del Acta;
-   resolver fuentes y condiciones;
-   presentar previsiones y circunstancias relevantes;
-   distinguir condiciones obligatorias de circunstancias de valoración;
-   impedir una consolidación incompatible con condiciones obligatorias;
-   conservar decisiones y contexto cuando corresponda;
-   consolidar la preparación cuando resulte válida;
-   mantener trazabilidad;
-   e informar el Resultado.

No se prevén actualmente particiones independientes para:

-   Titulo;
-   Acta;
-   Plantilla;
-   Configuracion;
-   Normativa;
-   Examen;
-   Practica;
-   Alumno;
-   recursos;
-   ni otros conceptos de dominio,

porque no constituyen por sí mismos responsables externos o
participantes funcionales equivalentes a una partición.

------------------------------------------------------------------------

## 9. Excepciones e interrupciones

El diagrama deberá permitir representar, sin convertir cada excepción
textual en una rama independiente cuando no aporte claridad:

-   Titulo no determinable;
-   Normativa obligatoria indeterminada o contradictoria;
-   Configuracion incompatible;
-   Plantilla incompatible;
-   impedimento obligatorio;
-   contexto incoherente;
-   imposibilidad de conservar de forma fiable la decisión o el
    contexto.

La incompatibilidad de una Plantilla no deberá terminar automáticamente
el recorrido si la preparación directa sigue siendo posible.

Las situaciones resolubles deberán distinguirse de los impedimentos
definitivos o de las condiciones que únicamente obligan a mantener la
preparación pendiente.

------------------------------------------------------------------------

## 10. Decisiones de modelado

### 10.1. Acta existente no equivale a Acta preparada

El diagrama deberá hacer visible el punto en que el Acta adquiere
existencia funcional y el punto posterior, condicionado, en que queda
suficientemente preparada.

No se creará por ello una clase o elemento estructural `Estado`,
`ViabilidadActa` o `DecisionActa`.

### 10.2. Decisión humana

La valoración del Sistema no deberá representarse como decisión
automática sobre la realización.

El `Decision Node` relativo a la realización deberá expresar la decisión
funcional del Gestor.

### 10.3. Impedimento frente a valoración

Deberán existir recorridos visualmente distinguibles para:

-   impedimento obligatorio;
-   circunstancia desfavorable no impeditiva;
-   y decisión del Gestor.

### 10.4. Plantilla

La Plantilla será una variante interna del recorrido. No se representará
como `include`, `extend` ni actividad independiente por el mero hecho de
ser opcional.

### 10.5. Previsiones

Las previsiones de:

-   alumnos;
-   Examen;
-   prácticas;
-   recursos;
-   Fechas;
-   economía

no deberán aparecer como hechos efectivos cuando las fuentes solo
justifican una estimación.

### 10.6. Concurrencia

No se introducirán `Fork Node` o `Join Node` únicamente porque varias
valoraciones puedan conceptualmente obtenerse en distinto orden.

La concurrencia solo se representará si durante la construcción se
demuestra que existe paralelismo funcional relevante y que su
representación aporta claridad.

------------------------------------------------------------------------

## 11. Correspondencia con la materialización UML

### 11.1. Nombre del diagrama

**Name**

`DA-008 — Crear y preparar un Acta`

### 11.2. Documentation del Activity Diagram

**Documentation**

> Representa el recorrido funcional mediante el que un Gestor considera
> la realización de una nueva Acta, constituye su contexto inicial,
> determina y valora la información pertinente, diferencia impedimentos
> obligatorios de circunstancias de valoración, adopta la decisión de
> realizarla o no realizarla y consolida la preparación únicamente
> cuando la decisión es positiva y el contexto obligatorio resulta
> suficiente y coherente.

### 11.3. Construcción progresiva

La definición del diagrama conserva actividades, decisiones, guardas, responsabilidades, conexiones y Documentation en este apartado. Las instrucciones de creación, disposición y revisión progresiva permanecen en las guías de trabajo. Su exclusión del paquete no elimina la información semántica necesaria para interpretar y mantener el diagrama.

---

### 11.4. Elementos canónicos

Las tablas recogen propiedades semánticas de las fichas existentes, sin trasladar órdenes, checkpoints o disposición de herramienta. Las referencias auxiliares no forman parte del Name. «No especificada en la ficha» conserva una ausencia de definición en esa fuente y no asigna una partición por deducción. Un nombre auxiliar documental no se convierte en nombre visible.

#### Particiones

| Nombre | Documentation exacta |
|---|---|
| Gestor | Agrupa las acciones funcionales mediante las que el Gestor inicia o asume el estudio de una posible Acta, aporta o confirma información cuando corresponde, valora la información pertinente y adopta la decisión de realizarla o no realizarla cuando no existe un impedimento obligatorio. |
| Sistema | Agrupa las actuaciones funcionales mediante las que el Sistema solicita, recupera, determina, comprueba, presenta y conserva la información necesaria para preparar el Acta, impide consolidaciones incompatibles con condiciones obligatorias y consolida la preparación cuando corresponde. |

#### Nodos

| Referencia auxiliar | Tipo UML | Partición | Nombre visible definido | Documentation exacta |
|---|---|---|---|---|
| N01 | Initial Node | Gestor | Sin nombre visible prescrito | Representa el inicio del recorrido cuando existe un interés, necesidad, propuesta, instrucción u otro motivo funcional pertinente para considerar una nueva Acta. |
| A01 | Action | Gestor | Iniciar o asumir estudio de nueva Acta | El Gestor inicia por iniciativa propia o asume por un origen funcional pertinente el estudio de una posible nueva Acta. La acción no presupone todavía que el Acta vaya a realizarse ni que el motivo proceda necesariamente del propio Gestor. |
| A02 | Action | Gestor | Solicitar comenzar creación y preparación | El Gestor solicita al Sistema comenzar la creación y preparación de la posible Acta para poder determinar su contexto y disponer de información suficiente para decidir sobre su realización. |
| A03 | Action | Sistema | Obtener Titulo y contexto organizativo inicial | Solicita o recupera la identificación del Titulo y el contexto organizativo inicial necesarios para constituir un contexto funcional identificable del Acta, sin considerar todavía completada su preparación. |
| A04 | Action | Gestor | Aportar o confirmar información inicial | El Gestor aporta o confirma la información inicial necesaria para identificar suficientemente el Titulo y el contexto organizativo mínimo de la posible Acta. |
| D01 | Decision Node | Sistema | ¿Titulo y contexto mínimo suficientemente identificados? | Determina si el Titulo y el contexto organizativo mínimo pueden identificarse con suficiencia para constituir el contexto inicial del Acta. La insuficiencia impide atribuir todavía una existencia funcional suficientemente identificable al Acta. |
| A05 | Action | Sistema | Crear contexto inicial del Acta | Constituye el contexto inicial identificable de una nueva Acta una vez suficientemente determinados el Titulo y el contexto organizativo mínimo exigible. La creación inicial no implica que el Acta se encuentre suficientemente preparada para procesos posteriores. |
| A06 | Action | Sistema | Reconocer Acta existente todavía no preparada | Establece la existencia funcional del Acta creada sin confundirla con una Acta suficientemente preparada. Desde este punto el contexto puede conservar historia aunque la preparación quede pendiente o el Gestor decida posteriormente no realizarla. |
| A07 | Action | Sistema | Determinar Empresa y Centros aplicables | Determina la Empresa responsable y el contexto de Centros aplicable al Acta, incluyendo la existencia de un Centro principal cuando resulte exigible y sin convertir esta determinación en una gestión general de Centros. |
| A08 | Action | Sistema | Recuperar condiciones del Titulo y Normativa | Recupera las condiciones vigentes del Titulo y la Normativa aplicable que deberán respetarse durante la preparación del Acta y que no pueden ser sustituidas por preferencias organizativas o valores configurables incompatibles. |
| A09 | Action | Sistema | Resolver Configuracion efectiva | Resuelve la Configuracion efectiva aplicable a la Empresa y obtiene los valores, referencias o criterios que puedan utilizarse como apoyo inicial para preparar el Acta, sin convertirlos automáticamente en condiciones materializadas ni permitir que prevalezcan sobre Titulo o Normativa. |
| D02 | Decision Node | Sistema | ¿Se utilizará una Plantilla pertinente? | Distingue la preparación directa de la variante en la que se utiliza una Plantilla pertinente como origen o apoyo. La Plantilla es opcional y sus propuestas deben contrastarse con las fuentes obligatorias y el contexto real del Acta. |
| A10 | Action | Sistema | Incorporar propuestas pertinentes de Plantilla | Utiliza como propuestas iniciales los elementos pertinentes de una Plantilla seleccionada y los contrasta con Titulo, Normativa, Configuracion y circunstancias concretas. La inclusión en Plantilla no convierte una propuesta en hecho, asignación o condición definitiva del Acta. |
| M01 | Merge Node | Sistema | Sin nombre visible prescrito | Converge la preparación directa con la variante que utiliza una Plantilla, restableciendo un recorrido común para determinar las condiciones concretas del Acta sin atribuir a la convergencia significado funcional adicional. |
| A11 | Action | Sistema | Determinar condiciones concretas del Acta | Consolida progresivamente las decisiones organizativas permitidas y las condiciones concretas aplicables al Acta, conservando su procedencia y diferenciando las fuentes obligatorias, configurables, propuestas y decididas para el contexto concreto. |
| A12 | Action | Sistema | Valorar formación y margen temporal | Valora si la formación teórica y demás actividades previas exigibles pueden desarrollarse dentro de un margen temporal razonablemente compatible con la finalidad del Acta y con los hitos posteriores conocidos o previsibles. |
| D03 | Decision Node | Sistema | ¿Puede determinarse una convocatoria de Examen adecuada? | Determina si existe una convocatoria de Examen suficientemente conocida y adecuada para utilizarla como contexto previsto del Acta. La ausencia de convocatoria concreta no impide por sí sola continuar si puede valorarse un horizonte razonablemente compatible. |
| A13 | Action | Sistema | Considerar convocatoria prevista de Examen | Considera una convocatoria adecuada como contexto previsto del Acta sin crear ni presumir la participación individual de ningún AlumnoActa en dicha convocatoria. |
| A14 | Action | Sistema | Valorar horizonte razonable de Examen | Valora si existe un horizonte temporal de Examen razonablemente compatible con la preparación del Acta cuando todavía no puede determinarse una convocatoria concreta, sin convertir esa previsión en convocatoria efectiva ni en participación individual. |
| M02 | Merge Node | Sistema | Sin nombre visible prescrito | Converge el recorrido que dispone de convocatoria prevista con el que utiliza un horizonte razonable de Examen, permitiendo continuar la valoración general sin confundir ambos grados de determinación. |
| A15 | Action | Sistema | Valorar prácticas, recursos y logística | Valora si las prácticas exigibles pueden organizarse razonablemente considerando Instructores, lugares, Centros, Buques, Vehiculos, Remolques, Desplazamientos, equipamiento y demás medios pertinentes, sin convertir una previsión suficiente en asignación funcional o uso efectivo. |
| A16 | Action | Sistema | Considerar participación prevista y límites aplicables | Considera, cuando resulte relevante para la viabilidad organizativa o económica, una previsión razonable de participantes y los límites normativos, físicos, operativos u organizativos aplicables, sin crear AlumnoActa ni reducir el número adecuado de participantes a un único valor universal. |
| A17 | Action | Sistema | Valorar condiciones económicas previsibles | Valora las condiciones económicas previsibles cuando sean pertinentes para la decisión, considerando ingresos, costes y demás circunstancias conocidas o estimables sin crear ObligacionesEconomicas, Pagos, PagoObligacion ni ApuntesContables y sin exigir rentabilidad positiva como condición universal. |
| A18 | Action | Sistema | Reunir información pertinente para la decisión | Reúne la información académica, temporal, organizativa, logística, económica y de cualquier otra naturaleza pertinente para que pueda evaluarse la realización del Acta, manteniendo diferenciadas las condiciones obligatorias, las previsiones y las circunstancias de valoración. |
| D04 | Decision Node | Sistema | ¿Existe información suficiente para decidir? | Determina si la información disponible permite al Gestor adoptar una decisión funcional suficientemente fundada. No exige que todos los hechos futuros, participantes, recursos, Fechas o asignaciones se encuentren definitivamente materializados cuando una previsión razonable sea suficiente. |
| D05 | Decision Node | Sistema | ¿Existe impedimento obligatorio? | Comprueba si existe una condición normativa, funcional u otra condición obligatoria que impida consolidar válidamente la preparación del Acta. Un impedimento obligatorio se diferencia de una circunstancia desfavorable que el Gestor puede valorar dentro de su decisión. |
| A19 | Action | Sistema | Informar impedimento y conservar contexto | Informa que existe un impedimento obligatorio que no puede ser neutralizado mediante decisión discrecional y conserva el contexto funcional e histórico que corresponda, sin presentar el recorrido como una decisión negativa voluntaria del Gestor. |
| M03 | Merge Node | Sistema | Sin nombre visible prescrito | Converge los recorridos en los que la preparación no puede consolidarse todavía por información insuficiente o por una condición obligatoria pendiente o impeditiva, conservando la diferencia causal en las guardas y acciones precedentes. |
| A20 | Action | Sistema | Presentar condiciones y circunstancias de valoración | Presenta al Gestor la información pertinente diferenciando las condiciones obligatorias ya satisfechas de las circunstancias favorables o desfavorables que deben ser valoradas, sin transformar la evaluación del Sistema en una decisión automática sobre la realización del Acta. |
| A21 | Action | Gestor | Valorar información y motivos pertinentes | El Gestor valora la información presentada junto con los motivos funcionales pertinentes para la realización del Acta, incluidos intereses, necesidades, decisiones organizativas o instrucciones procedentes de otros estamentos actuales o futuros, sin limitar la decisión a una lista cerrada de causas. |
| D06 | Decision Node | Gestor | ¿Decide el Gestor realizar el Acta? | Representa la decisión funcional humana sobre la realización del Acta una vez disponible información suficiente y descartado un impedimento obligatorio. Una valoración favorable no obliga a realizarla y una circunstancia desfavorable no impeditiva no obliga a descartarla. |
| A22 | Action | Sistema | Conservar decisión de realizar | Conserva de forma funcionalmente interpretable la decisión del Gestor de realizar el Acta y el contexto pertinente bajo el que fue adoptada, sin sustituir este histórico por Auditoria técnica. |
| D07 | Decision Node | Sistema | ¿Contexto obligatorio suficiente y coherente? | Realiza la comprobación final de que el contexto obligatorio del Acta continúa siendo suficiente, coherente e interpretable antes de consolidar su preparación. La decisión positiva del Gestor no autoriza a consolidar un contexto que haya quedado incompleto o contradictorio. |
| A23 | Action | Sistema | Consolidar preparación del Acta | Consolida el contexto concreto del Acta como suficientemente preparado para habilitar los procesos posteriores que dependan de esa condición, conservando la procedencia de las decisiones y sin materializar anticipadamente hechos pertenecientes a fases posteriores. |
| A24 | Action | Sistema | Conservar trazabilidad de la preparación | Conserva la trazabilidad funcional necesaria para interpretar qué condiciones, previsiones, fuentes y decisiones sustentaron la preparación del Acta, manteniendo la Auditoria como mecanismo complementario y no sustitutivo del histórico funcional. |
| A25 | Action | Sistema | Conservar decisión de no realizar | Conserva la decisión funcional del Gestor de no realizar el Acta y, cuando el contexto inicial ya exista, mantiene el histórico necesario para interpretar la actuación sin borrar automáticamente la existencia funcional previa ni inventar un nuevo estado estructural. |
| A26 | Action | Sistema | No habilitar procesos que exigen Acta preparada | Impide tratar como preparada una Acta cuya realización ha sido descartada por el Gestor y evita habilitar por esta vía procesos posteriores que exijan expresamente una Acta suficientemente preparada. |
| A27 | Action | Sistema | Conservar contexto pendiente | Conserva el contexto funcional disponible cuando la preparación no puede consolidarse todavía, manteniendo identificable la causa pertinente sin falsear una Acta preparada ni convertir automáticamente la situación en decisión negativa del Gestor. |
| A28 | Action | Sistema | Informar Acta preparada | Devuelve el Resultado funcional que confirma que el Acta ha quedado suficientemente preparada y que su contexto puede utilizarse por los procesos posteriores que dependan de esa condición. |
| F01 | Activity Final | No especificada en la ficha | Sin nombre visible prescrito | Finaliza el recorrido con el Resultado Acta preparada después de una decisión positiva del Gestor y de la comprobación de que el contexto obligatorio es suficiente y coherente. |
| A29 | Action | Sistema | Informar decisión de no realizar | Devuelve el Resultado funcional correspondiente a la decisión válida del Gestor de no realizar el Acta, diferenciándolo de una excepción, de un impedimento obligatorio y de una preparación pendiente. |
| F02 | Activity Final | No especificada en la ficha | Sin nombre visible prescrito | Finaliza el recorrido después de que el Gestor, disponiendo de información suficiente y sin impedimento obligatorio, haya decidido no realizar el Acta. |
| A30 | Action | Sistema | Informar preparación pendiente | Devuelve el Resultado funcional que indica que el Acta existe o el estudio ha comenzado pero la preparación no puede consolidarse todavía por información insuficiente, incoherencia o condición obligatoria pendiente o impeditiva. |
| F03 | Activity Final | No especificada en la ficha | Sin nombre visible prescrito | Finaliza el recorrido actual sin considerar el Acta suficientemente preparada y sin confundir la situación con una decisión voluntaria del Gestor de no realizarla. |

#### Flujos

| Origen — referencia y nombre funcional | Destino — referencia y nombre funcional | Guarda |
|---|---|---|
| N01 — Initial Node | A01 — Iniciar o asumir estudio de nueva Acta | Sin guarda |
| A01 — Iniciar o asumir estudio de nueva Acta | A02 — Solicitar comenzar creación y preparación | Sin guarda |
| A02 — Solicitar comenzar creación y preparación | A03 — Obtener Titulo y contexto organizativo inicial | Sin guarda |
| A03 — Obtener Titulo y contexto organizativo inicial | A04 — Aportar o confirmar información inicial | Sin guarda |
| A04 — Aportar o confirmar información inicial | D01 — ¿Titulo y contexto mínimo suficientemente identificados? | Sin guarda |
| D01 — ¿Titulo y contexto mínimo suficientemente identificados? | A05 — Crear contexto inicial del Acta | [identificados suficientemente] |
| D01 — ¿Titulo y contexto mínimo suficientemente identificados? | M03 — Preparación pendiente | [información inicial insuficiente] |
| A05 — Crear contexto inicial del Acta | A06 — Reconocer Acta existente todavía no preparada | Sin guarda |
| A06 — Reconocer Acta existente todavía no preparada | A07 — Determinar Empresa y Centros aplicables | Sin guarda |
| A07 — Determinar Empresa y Centros aplicables | A08 — Recuperar condiciones del Titulo y Normativa | Sin guarda |
| A08 — Recuperar condiciones del Titulo y Normativa | A09 — Resolver Configuracion efectiva | Sin guarda |
| A09 — Resolver Configuracion efectiva | D02 — ¿Se utilizará una Plantilla pertinente? | Sin guarda |
| D02 — ¿Se utilizará una Plantilla pertinente? | A10 — Incorporar propuestas pertinentes de Plantilla | [usar Plantilla] |
| D02 — ¿Se utilizará una Plantilla pertinente? | M01 — Continuar determinación del contexto | [preparación directa] |
| A10 — Incorporar propuestas pertinentes de Plantilla | M01 — Continuar determinación del contexto | Sin guarda |
| M01 — Continuar determinación del contexto | A11 — Determinar condiciones concretas del Acta | Sin guarda |
| A11 — Determinar condiciones concretas del Acta | A12 — Valorar formación y margen temporal | Sin guarda |
| A12 — Valorar formación y margen temporal | D03 — ¿Puede determinarse una convocatoria de Examen adecuada? | Sin guarda |
| D03 — ¿Puede determinarse una convocatoria de Examen adecuada? | A13 — Considerar convocatoria prevista de Examen | [convocatoria adecuada] |
| D03 — ¿Puede determinarse una convocatoria de Examen adecuada? | A14 — Valorar horizonte razonable de Examen | [sin convocatoria concreta] |
| A13 — Considerar convocatoria prevista de Examen | M02 — Continuar valoración de realización | Sin guarda |
| A14 — Valorar horizonte razonable de Examen | M02 — Continuar valoración de realización | Sin guarda |
| M02 — Continuar valoración de realización | A15 — Valorar prácticas, recursos y logística | Sin guarda |
| A15 — Valorar prácticas, recursos y logística | A16 — Considerar participación prevista y límites aplicables | Sin guarda |
| A16 — Considerar participación prevista y límites aplicables | A17 — Valorar condiciones económicas previsibles | Sin guarda |
| A17 — Valorar condiciones económicas previsibles | A18 — Reunir información pertinente para la decisión | Sin guarda |
| A18 — Reunir información pertinente para la decisión | D04 — ¿Existe información suficiente para decidir? | Sin guarda |
| D04 — ¿Existe información suficiente para decidir? | D05 — ¿Existe impedimento obligatorio? | [información suficiente] |
| D04 — ¿Existe información suficiente para decidir? | M03 — Preparación pendiente | [información insuficiente] |
| D05 — ¿Existe impedimento obligatorio? | A19 — Informar impedimento y conservar contexto | [existe impedimento obligatorio] |
| D05 — ¿Existe impedimento obligatorio? | A20 — Presentar condiciones y circunstancias de valoración | [sin impedimento obligatorio] |
| A19 — Informar impedimento y conservar contexto | M03 — Preparación pendiente | Sin guarda |
| M03 — Preparación pendiente | A27 — Conservar contexto pendiente | Sin guarda |
| A20 — Presentar condiciones y circunstancias de valoración | A21 — Valorar información y motivos pertinentes | Sin guarda |
| A21 — Valorar información y motivos pertinentes | D06 — ¿Decide el Gestor realizar el Acta? | Sin guarda |
| D06 — ¿Decide el Gestor realizar el Acta? | A22 — Conservar decisión de realizar | [decide realizar] |
| D06 — ¿Decide el Gestor realizar el Acta? | A25 — Conservar decisión de no realizar | [decide no realizar] |
| A22 — Conservar decisión de realizar | D07 — ¿Contexto obligatorio suficiente y coherente? | Sin guarda |
| D07 — ¿Contexto obligatorio suficiente y coherente? | A23 — Consolidar preparación del Acta | [contexto suficiente y coherente] |
| D07 — ¿Contexto obligatorio suficiente y coherente? | M03 — Preparación pendiente | [contexto insuficiente o incoherente] |
| A23 — Consolidar preparación del Acta | A24 — Conservar trazabilidad de la preparación | Sin guarda |
| A24 — Conservar trazabilidad de la preparación | A28 — Informar Acta preparada | Sin guarda |
| A25 — Conservar decisión de no realizar | A26 — No habilitar procesos que exigen Acta preparada | Sin guarda |
| A26 — No habilitar procesos que exigen Acta preparada | A29 — Informar decisión de no realizar | Sin guarda |
| A27 — Conservar contexto pendiente | A30 — Informar preparación pendiente | Sin guarda |
| A28 — Informar Acta preparada | F01 — Acta preparada | Sin guarda |
| A29 — Informar decisión de no realizar | F02 — Decisión de no realizar | Sin guarda |
| A30 — Informar preparación pendiente | F03 — Preparación pendiente | Sin guarda |

Se identifican 44 nodos: 30 Actions, siete decisiones, tres Merge, un Initial y tres Activity Finals, con 48 flujos y dos particiones. Este recuento corresponde a la definición documental; su extracción no constituye una nueva inspección XMI/JPG.

---

## 12. Correspondencia con el modelo

La existencia de `DA-008` no implica nuevas clases ni relaciones
estructurales.

Los conceptos utilizados deberán corresponderse con el dominio vigente,
especialmente:

-   Acta;
-   Titulo;
-   Empresa;
-   Centro;
-   Configuracion;
-   Plantilla;
-   Normativa;
-   Practica;
-   Examen;
-   Fecha;
-   Tipo;
-   recursos logísticos;
-   y conceptos económicos aplicables.

La aparición de un concepto en una acción o decisión no implica
automáticamente que deba existir como clase, tabla, atributo o
asociación.

------------------------------------------------------------------------

## 13. Criterios de validación

Los 32 criterios específicos siguientes complementan DA-000 §19. Son condiciones a comprobar, no resultados de pruebas o de una revisión material nueva.

1. `CU-009` permanece como fuente funcional principal;
2. `PRC-002` permanece como proceso principal relacionado;
3. el actor principal es `Gestor`;
4. no se crean actores secundarios sin fuente responsable;
5. se diferencia Acta existente de Acta preparada;
6. Plantilla es opcional;
7. creación directa sigue siendo válida;
8. la Plantilla no prevalece sobre condiciones obligatorias;
9. se diferencia convocatoria concreta de horizonte de Examen;
10. previsión de alumnos no equivale a `AlumnoActa`;
11. previsión de recursos no equivale a asignación;
12. estimación económica no equivale a hechos económicos;
13. rentabilidad positiva no constituye guarda universal;
14. información insuficiente puede conducir a preparación pendiente;
15. impedimento obligatorio se diferencia de circunstancia desfavorable;
16. el Gestor conserva la decisión funcional;
17. una valoración favorable no obliga a realizar el Acta;
18. una circunstancia desfavorable no impeditiva no obliga a rechazarla;
19. un impedimento obligatorio no puede neutralizarse discrecionalmente;
20. la consolidación exige contexto obligatorio suficiente y coherente;
21. no se absorben procesos especializados;
22. Auditoria no sustituye el histórico funcional;
23. no se introducen decisiones técnicas;
24. no se transforma mecánicamente cada paso de CU-009 en una Action;
25. las particiones responden a responsabilidades reales;
26. las guardas son funcionalmente interpretables;
27. las convergencias no alteran el significado del recorrido;
28. no se introduce concurrencia artificial;
29. la `Documentation` canónica de los elementos relevantes está definida en este documento y repetida de forma controlada en la guía específica de implementación;
30. la materialización Visual Paradigm/XMI resulta coherente con la fuente canónica cuando exista XMI;
31. los Resultados finales permanecen coherentes con CU-009;
32. y la revisión transversal no detecta contradicciones con las fuentes responsables vigentes.

---

## 14. Cuestiones abiertas y estado

DA-008 mantiene **1.1 — Consolidado**. La identidad funcional, el nivel y las representaciones canónicas conservan sus responsabilidades. La inclusión documental no acredita una nueva inspección del modelo, imágenes o XMI ni pruebas de aplicación.

Las variantes futuras o decisiones técnicas se resuelven en sus fuentes responsables. Los criterios se verifican con evidencia propia de cada versión y alcance, sin convertir un estado documental en resultado de ejecución.

---

## 15. Criterios canónicos de estructura y legibilidad

### 15.1. Principio

La representación deberá organizar el comportamiento por bloques funcionales y no reproducir mediante copia vertical los pasos de `CU-009`. El orden material de creación y las paradas de revisión pertenecen a la guía específica de implementación.

### 15.2. Particiones canónicas

La representación utiliza dos responsabilidades mediante particiones:

`Gestor`

`Sistema`

La orientación concreta podrá adaptarse si la legibilidad mejora, pero
deberá mantenerse inequívoca la responsabilidad de cada acción.

### 15.3. Eje funcional principal

El eje funcional principal deberá mantener visible:

`inicio`

→ `contexto mínimo`

→ `Acta existente`

→ `determinación`

→ `valoración`

→ `suficiencia`

→ `impedimentos`

→ `decisión Gestor`

→ `coherencia`

→ `consolidación`

→ `Acta preparada`.

Los recorridos de Plantilla, Examen y previsiones deberán reincorporarse
al eje mediante convergencias claras.

Los recorridos `Preparación pendiente` y `Decisión de no realizar`
deberán separarse visualmente del recorrido satisfactorio sin obligar a
atravesar ramas que semánticamente no les corresponden.

------------------------------------------------------------------------

## 16. Guía específica de implementación

Las instrucciones operativas, disposición y checkpoints de construcción se conservan en el proyecto de trabajo. La definición semántica y la Documentation permanecen en este documento y sus fuentes responsables. El modelo editable, imágenes y XMI son materializaciones o evidencias, sin adquirir autoridad funcional independiente.

---



## 17. Referencias del conjunto

- [CU-008](../../../05-casos-uso/CU-03-alumnos-instructores/CU-008-Incorporar-un-Alumno-a-un-Acta.md).
- [CU-009](../../../05-casos-uso/CU-05-actas/CU-009-Crear-y-preparar-un-Acta.md).
- [PRC-002](../../../04-procesos/PRC-002-Crear-y-Preparar-un-Acta.md).
- [PRC-003](../../../04-procesos/PRC-003-Incorporar-un-Alumno-a-un-Acta.md).
- [Dominio](../../../02-dominio/README.md).
- [Requisitos](../../../03-requisitos/README.md).


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
