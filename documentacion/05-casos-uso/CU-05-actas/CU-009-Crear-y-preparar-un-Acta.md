# CU-009 — Crear y preparar un Acta

**Ajuste documental — 22/11/2026.** Las reglas de planificación y catálogo de lugares de esta revisión sustituyen las exigencias anteriores incompatibles. Los registros de revisión previos se conservan como evidencia histórica, no como verificación del ajuste actual. Se conserva el estado de la base; no se acredita una nueva ejecución SQL ni una revisión material del modelo.

| Campo                       | Valor |
|-----------------------------|-------|
| **Documento**               | Crear y preparar un Acta |
| **Identificador**           | `CU-009` |
| **Versión** | 1.2 |
| **Estado**                  | Consolidado |
| **Autor**                   | Miguel Angel Pastora Pereila |
| **Fecha de creación**       | 2026-09-17 |
| **Última revisión** | 2026-11-22 |
| **Descripción**             | Caso de uso mediante el que un Gestor crea el contexto inicial de una nueva Acta, reúne y valora la información pertinente para decidir sobre su realización y, cuando decide realizarla y se satisfacen las condiciones obligatorias, consolida un contexto suficientemente preparado para los procesos posteriores. |
| **Documentos relacionados** | `CU-000` · `CU-008` · `DA-008` · `DS-008` · `PRC-001` · `PRC-002` · `PRC-004` · `PRC-006` · `PRC-010` · `PRC-015` · `PRC-017` · `DOM-000` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000` · `ARQ-000` · `NOM-001` · `NOM-002` |
| **Dependencias**            | `CU-000` · `PRC-002` · `DOM-001` · `DOM-002` · `DOM-003` · `RF-000` |
| **Palabras clave**          | Gestor, Acta, Titulo, Empresa, Centro, Configuracion, Plantilla, Normativa, Examen, Practica, viabilidad, previsión, decisión, preparación, trazabilidad |

---

## Índice


- [22. Previsión inicial de lugar de examen — 2026-11-22](#22-previsión-inicial-de-lugar-de-examen--2026-11-22)
1. [1. Propósito](#1-propósito)
2. [2. Identificación funcional](#2-identificación-funcional)
3. [3. Alcance](#3-alcance)
4. [4. Actores](#4-actores)
5. [5. Disparador](#5-disparador)
6. [6. Precondiciones](#6-precondiciones)
7. [7. Flujo principal](#7-flujo-principal)
8. [8. Flujos alternativos](#8-flujos-alternativos)
9. [9. Excepciones](#9-excepciones)
10. [10. Postcondiciones](#10-postcondiciones)
11. [11. Reglas de negocio relacionadas](#11-reglas-de-negocio-relacionadas)
12. [12. Requisitos funcionales relacionados](#12-requisitos-funcionales-relacionados)
13. [13. Procesos relacionados](#13-procesos-relacionados)
14. [14. Auditoría](#14-auditoría)
15. [15. Notificaciones y comunicaciones](#15-notificaciones-y-comunicaciones)
16. [16. Conceptos del dominio implicados](#16-conceptos-del-dominio-implicados)
17. [17. Relaciones con otros casos de uso](#17-relaciones-con-otros-casos-de-uso)
18. [18. Correspondencia UML canónica](#18-correspondencia-uml-canónica)
19. [19. Criterios de aceptación](#19-criterios-de-aceptación)
20. [20. Cuestiones abiertas y estado funcional](#20-cuestiones-abiertas-y-estado-funcional)

---

## 1. Propósito

Permitir que un `Gestor` considere la realización de una nueva `Acta`, cree cuando corresponda su contexto inicial, reúna y valore la información pertinente y adopte la decisión funcional de realizarla o no realizarla.

Cuando el Gestor decida realizar el Acta y no exista ningún impedimento obligatorio, el caso deberá permitir completar y consolidar una preparación suficiente para que los procesos posteriores puedan utilizar el contexto concreto del Acta sin reconstruirlo arbitrariamente.

El caso deberá mantener diferenciados:

* el motivo por el que se considera la realización del Acta;
* la creación inicial del contexto del Acta;
* la existencia funcional del Acta;
* la obtención y valoración de información;
* los impedimentos obligatorios;
* las circunstancias organizativas, temporales, logísticas o económicas de valoración;
* la decisión del Gestor;
* y la condición de Acta suficientemente preparada.

`Acta existente` no equivale a `Acta suficientemente preparada`.

La evaluación realizada por el Sistema no deberá sustituir la decisión funcional del Gestor.

---

## 2. Identificación funcional

| Campo                         | Valor |
|-------------------------------|-------|
| **Grupo funcional**           | `CU-05-actas` |
| **Actor principal**           | `Gestor` |
| **Actores secundarios**       | Ninguno establecido con carácter universal |
| **Sujeto funcional principal**| `Acta` |
| **Proceso principal**         | `PRC-002 — Crear y preparar un Acta` |
| **Requisito nuclear**         | `RF-ACT-007 — Proporcionar información para decidir y preparar la realización de un Acta` |
| **Reglas nucleares**          | `RN-ACT-009` · `RN-ACT-010` |
| **Resultado satisfactorio**   | Decisión del Gestor de realizar el Acta y contexto del Acta suficientemente preparado, coherente, interpretable y trazable |

### 2.1. Objetivo del actor

El `Gestor` persigue disponer de información suficiente sobre una posible Acta para decidir si interesa realizarla y, cuando la decisión sea positiva y las condiciones obligatorias lo permitan, dejarla suficientemente preparada para su desarrollo posterior.

El objetivo no consiste únicamente en crear un registro ni en obtener automáticamente una calificación de viabilidad.

### 2.2. Gestor y procedencia de la iniciativa

El `Gestor` es el actor principal porque es quien utiliza el Sistema para conducir la preparación y adoptar la decisión funcional sobre la realización del Acta.

La iniciativa que motiva el estudio no deberá quedar limitada al propio Gestor. Podrá proceder de un interés, necesidad, propuesta, instrucción, decisión de otro estamento o cualquier otra causa funcional pertinente actual o futura.

La procedencia de la iniciativa no convertirá automáticamente a quien la origine en actor secundario de `CU-009`. Solo deberá modelarse otro actor cuando exista una interacción externa necesaria y suficientemente identificada dentro del propio caso.

### 2.3. Decisión humana y apoyo del Sistema

El Sistema deberá facilitar la determinación, comprobación, presentación y conservación de la información pertinente.

Corresponderá al Gestor decidir si se realizará el Acta cuando la decisión sea funcionalmente posible.

Una valoración favorable no obligará al Gestor a realizarla. Una circunstancia económica, organizativa, logística o temporal desfavorable tampoco impedirá por sí misma que el Gestor decida realizarla.

La decisión del Gestor no podrá dejar sin efecto una condición normativa u otra condición obligatoria que constituya un verdadero impedimento.

---

## 3. Alcance

### 3.1. Incluido

El caso comprende, cuando corresponda:

* identificar el motivo funcional por el que se considera una nueva Acta sin exigir una clasificación cerrada de causas;
* identificar el `Titulo`;
* crear el contexto inicial del Acta;
* determinar la `Empresa` responsable;
* determinar exactamente un Centro principal y los demás Centros participantes cuando proceda;
* recuperar las condiciones generales del Titulo;
* determinar la Normativa aplicable;
* resolver la Configuracion efectiva;
* utilizar opcionalmente una `Plantilla` como origen de preparación;
* incorporar decisiones organizativas permitidas;
* determinar las condiciones concretas del Acta;
* valorar el contexto de formación teórica;
* valorar el margen temporal disponible;
* considerar las prácticas exigibles y su organización razonablemente posible;
* considerar los Instructores, lugares, Buques y demás medios necesarios cuando resulten relevantes;
* considerar el contexto previsto de Examen;
* considerar una convocatoria adecuada cuando ya pueda determinarse o un horizonte de Examen razonablemente compatible cuando todavía no corresponda fijarla;
* considerar previsiones de participación cuando afecten a la decisión;
* distinguir límites normativos, físicos, operativos, organizativos y económicos relativos al número de participantes;
* determinar las condiciones económicas aplicables;
* realizar una estimación económica suficiente cuando resulte pertinente para la decisión;
* distinguir impedimentos obligatorios de circunstancias de valoración;
* presentar al Gestor información suficiente para decidir;
* registrar funcionalmente la decisión de realizar o no realizar el Acta cuando deba conservarse;
* comprobar la coherencia del contexto;
* consolidar la preparación cuando proceda;
* y conservar el contexto histórico necesario.

### 3.2. Fuera del alcance

No pertenece al objetivo propio de `CU-009`:

* incorporar Alumnos mediante `AlumnoActa`;
* convertir una previsión de alumnos en incorporaciones efectivas;
* realizar formación teórica;
* realizar prácticas o crear por la mera preparación una `ActaPractica` efectiva;
* registrar participaciones individuales en prácticas;
* registrar participación efectiva de un Alumno en una convocatoria de Examen;
* registrar Resultados académicos;
* determinar la situación académica individual de un `AlumnoActa`;
* gestionar cambios de titulación o traslados;
* crear automáticamente obligaciones económicas, Pagos, aplicaciones de Pago o apuntes contables;
* ejecutar la planificación detallada de todas las actividades futuras cuando corresponda a procesos especializados;
* cerrar el Acta;
* ni crear actores, órganos o entidades hipotéticas para representar posibles fuentes futuras de la iniciativa.

### 3.3. Frontera con la Plantilla de Acta

`CU-009` admite dos vías de preparación:

* creación directa;
* utilización opcional de una `Plantilla` como origen de preparación.

Ambas pertenecen al mismo objetivo funcional del Gestor.

La Plantilla podrá aportar valores, previsiones y referencias reutilizables, pero no acreditará por sí misma la viabilidad del Acta ni sustituirá la determinación de sus condiciones concretas.

La utilización de Plantilla no constituye en esta fase un caso de uso independiente ni una relación UML `<<include>>` o `<<extend>>`.

### 3.4. Frontera con planificación y reprogramación

`CU-009` podrá necesitar previsiones temporales suficientes para valorar si el Acta puede organizarse razonablemente.

No deberá asumir por ello toda la responsabilidad de planificación detallada o reprogramación de las actividades posteriores, que permanecerá en los procesos especializados correspondientes, especialmente `PRC-010` cuando resulte aplicable.

### 3.5. Frontera con economía

La valoración económica previa constituye información para la decisión del Gestor.

No equivale a materializar un hecho económico.

Deberán permanecer diferenciados:

* precio o condiciones económicas previstas;
* costes previsibles;
* estimación organizativa/económica;
* `ObligacionEconomica`;
* `Pago`;
* `PagoObligacion`;
* y `ApunteContable`.

La rentabilidad positiva no constituye una precondición universal para preparar un Acta.

CU-100 conserva la valoración independiente de rentabilidad antes, durante o después del Acta; CU-101 conserva el registro y revisión de estimaciones. La información de preparación de CU-009 no sustituye esos objetivos ni sus hechos conservados. Precisión, impuestos, gastos fijos, reparto y demás valores configurables se resuelven en Configuracion conforme a sus fuentes y alcance.

---

## 4. Actores

### 4.1. Actor principal — Gestor

El actor principal es `Gestor`.

El Gestor inicia o asume funcionalmente el estudio de la posible Acta, utiliza la información proporcionada por el Sistema y adopta la decisión de realizarla o no realizarla cuando no exista un impedimento obligatorio.

### 4.2. Actores secundarios

No se establece ningún actor secundario universal.

Que una propuesta o instrucción pueda proceder de otro estamento actual o futuro no obliga a introducirlo como actor en este caso. Su eventual modelado deberá derivarse de una interacción funcional real documentada posteriormente.

### 4.3. Autorización

La condición funcional de `Gestor` no deberá confundirse con la autorización efectiva de seguridad.

La ejecución del caso deberá requerir la autorización que establezcan las fuentes responsables de seguridad y acceso, sin convertir dicha comprobación en el objetivo propio de `CU-009`.

---

## 5. Disparador

Existe un interés, necesidad, propuesta, instrucción o cualquier otro motivo funcional pertinente para considerar la realización de una nueva Acta correspondiente a un Titulo.

El origen concreto del motivo podrá ser conocido y conservarse cuando resulte funcionalmente necesario, pero el caso no deberá exigir una enumeración cerrada de causas ni de estamentos originadores.

---

## 6. Precondiciones

Para iniciar el caso deberán cumplirse al menos las siguientes condiciones:

1. existe un `Gestor` que puede interactuar con el Sistema;
2. existe un motivo funcional suficiente para considerar una nueva Acta;
3. puede identificarse suficientemente el `Titulo` que se pretende organizar o puede resolverse antes de completar la creación funcional;
4. existe un contexto organizativo desde el que puede iniciarse la preparación;
5. el Sistema dispone de acceso a las fuentes necesarias para determinar las condiciones aplicables en la medida exigible en ese momento.

No constituye precondición universal:

* que exista ya una Plantilla;
* que existan `AlumnoActa`;
* que todos los recursos estén definitivamente asignados;
* que todas las prácticas estén programadas;
* que exista ya una convocatoria oficial concreta de Examen;
* ni que la rentabilidad estimada sea positiva.

---

## 7. Flujo principal

### 7.1. Inicio y creación del contexto

1. El Gestor solicita considerar la creación y preparación de una nueva Acta.
2. El Sistema solicita o recupera la identificación del Titulo y el contexto organizativo inicial necesario.
3. El Gestor aporta o confirma la información necesaria.
4. El Sistema crea el contexto inicial identificable del Acta.
5. El Acta adquiere existencia funcional, sin que ello implique todavía que esté suficientemente preparada.

### 7.2. Determinación de fuentes y condiciones

6. El Sistema determina la Empresa responsable y el contexto de Centros aplicable.
7. El Sistema recupera las condiciones generales del Titulo.
8. El Sistema determina la Normativa aplicable.
9. El Sistema resuelve la Configuracion efectiva, la disponibilidad por Empresa y las condiciones realmente aplicables conforme al contrato central, diferenciándolas de autorización y obligaciones independientes.
10. Cuando el Gestor decida utilizar una Plantilla pertinente, el Sistema incorpora sus propuestas como valores de preparación sujetos a comprobación.
11. El Sistema permite incorporar las decisiones organizativas que resulten permitidas.
12. El Sistema determina progresivamente las condiciones concretas del Acta y conserva su procedencia cuando resulte necesaria para la interpretación histórica.

### 7.3. Valoración de realización

13. El Sistema determina o presenta la información pertinente sobre la formación teórica, incluyendo lugar, Centro, disponibilidad temporal, Instructores y demás medios cuando resulten relevantes.
14. Cuando el Titulo exija Examen, el Sistema determina una convocatoria adecuada prevista cuando pueda concretarse o un horizonte compatible. El Gestor puede seleccionar un LugarExamen previsto reutilizable cuando se conozca, sin exigir un catálogo completo ni asignarlo automáticamente a las participaciones.
15. El Sistema comprueba que el horizonte temporal permita razonablemente desarrollar las actividades que deban preceder al Examen.
16. Cuando existan prácticas exigibles, el Sistema determina las necesidades previsibles y permite valorar si podrán organizarse razonablemente los Instructores, lugares, Buques, instalaciones, recursos, logística y ventanas temporales necesarios.
17. Cuando la participación prevista afecte a la decisión, el Sistema permite considerar una previsión suficiente de participantes sin convertirla en `AlumnoActa`.
18. El Sistema distingue, cuando corresponda, límites normativos, físicos u operativos de los criterios organizativos o económicos relativos al número de participantes.
19. El Sistema determina las condiciones económicas aplicables y, cuando resulte pertinente, proporciona información suficiente para una estimación económica previa.
20. El Sistema reúne las circunstancias relevantes conocidas para la decisión.

### 7.4. Impedimentos y decisión del Gestor

21. El Sistema comprueba si existe alguna condición obligatoria incumplida que constituya un impedimento para considerar el Acta suficientemente preparada.
22. Si no existe impedimento obligatorio, el Sistema presenta al Gestor la información pertinente disponible, diferenciando las condiciones obligatorias de las circunstancias de valoración.
23. El Gestor valora la información y decide realizar el Acta.
24. El Sistema conserva la decisión y el contexto necesario para interpretarla cuando corresponda.

### 7.5. Consolidación de la preparación

25. El Sistema comprueba que el contexto obligatorio esté suficientemente determinado y sea coherente.
26. El Sistema comprueba que las previsiones necesarias permitan interpretar razonablemente cómo podrá desarrollarse el Acta, sin exigir la materialización anticipada de todos los hechos futuros.
27. El Sistema consolida el contexto concreto e histórico del Acta.
28. El Acta queda suficientemente preparada para habilitar los procesos posteriores que requieran dicha condición.
29. El Sistema informa al Gestor del resultado.

---

## 8. Flujos alternativos

### 8.1. Creación directa sin Plantilla

En el paso 10, si el Gestor no desea utilizar una Plantilla o no existe una Plantilla pertinente:

1. el Sistema continúa la preparación directamente a partir del Titulo, Normativa, Configuracion, contexto organizativo y decisiones permitidas;
2. la ausencia de Plantilla no se considera anomalía;
3. el flujo continúa en el paso 11.

### 8.2. Utilización opcional de Plantilla

En el paso 10, si existe una Plantilla pertinente y el Gestor decide utilizarla:

1. el Sistema recupera sus propuestas y previsiones;
2. contrasta su aplicabilidad con las fuentes obligatorias;
3. descarta o ajusta aquello que no resulte aplicable conforme a las reglas responsables;
4. conserva la relación de origen cuando resulte relevante;
5. continúa en el paso 11.

### 8.3. No existe todavía convocatoria concreta de Examen

En el paso 14, si el Titulo exige Examen pero todavía no existe o no corresponde seleccionar una convocatoria concreta:

1. el Sistema permite determinar un horizonte de Examen razonablemente compatible con la organización del Acta;
2. se conserva su carácter previsional;
3. la ausencia de convocatoria concreta no impide por sí misma continuar;
4. el flujo continúa en el paso 15.

### 8.4. Recursos todavía no asignados definitivamente

En los pasos 13 o 16, si determinados recursos necesarios todavía no pueden asignarse de forma definitiva:

1. el Sistema permite valorar su disponibilidad razonable o alternativas organizativas suficientes;
2. no materializa una asignación efectiva inexistente;
3. si la identidad o disponibilidad de un recurso concreto resulta imprescindible para la viabilidad, deberá determinarse suficientemente antes de consolidar;
4. el flujo continúa cuando la previsión resulte suficiente.

### 8.5. Participación prevista sin AlumnoActa

En el paso 17, cuando el número previsto de participantes sea relevante pero todavía no existan incorporaciones:

1. el Sistema utiliza una previsión o estimación suficiente según las fuentes responsables;
2. no crea `AlumnoActa` por este motivo;
3. la previsión no se interpreta como participación efectiva;
4. el flujo continúa en el paso 18.

### 8.6. Circunstancia desfavorable no impeditiva

En los pasos 13 a 20, si se identifica una circunstancia económica, organizativa, logística, temporal o de conveniencia desfavorable que no constituye un impedimento obligatorio:

1. el Sistema la presenta de forma interpretable al Gestor;
2. no transforma automáticamente la circunstancia en una decisión negativa;
3. el Gestor podrá considerarla junto con los demás motivos pertinentes;
4. el flujo continúa en el paso 21.

### 8.7. El Gestor decide no realizar el Acta

En el paso 23, si el Gestor decide no realizar el Acta:

1. el Sistema no consolida el Acta como suficientemente preparada;
2. no habilita procesos posteriores que presupongan dicha preparación;
3. conserva la decisión y el contexto histórico necesario cuando el Acta ya haya adquirido existencia funcional o la decisión deba ser trazable;
4. finaliza el caso con resultado válido de no continuación.

### 8.8. Información todavía insuficiente para decidir

Antes del paso 23, si falta información pertinente cuya ausencia impide una decisión suficientemente fundada:

1. el Sistema identifica la indeterminación;
2. el Gestor podrá aportar, completar o promover la obtención de la información necesaria;
3. el Acta permanece existente pero no suficientemente preparada cuando ya se hubiera creado su contexto;
4. el caso podrá reanudarse cuando exista información suficiente.

---

## 9. Excepciones

### 9.1. Titulo no determinable

Si no puede identificarse suficientemente el Titulo, no deberá completarse la creación funcional ni la preparación del Acta.

### 9.2. Normativa obligatoria indeterminada o contradictoria

Si no puede determinarse suficientemente una Normativa necesaria o existe una contradicción no resuelta que afecte a condiciones obligatorias, el Acta no deberá consolidarse como preparada.

### 9.3. Configuracion incompatible

Una Configuracion que contradiga una condición obligatoria, reduzca mínimos, elimine obligaciones o modifique aspectos invariables no deberá aplicarse.

La Configuracion efectiva se resuelve para la Empresa conforme al contrato de DOM-003 §12: contenido específico válido cuando exista y fallback general sólo ante ausencia admisible. false y cero informados no equivalen a ausencia; un dato inválido no se sustituye silenciosamente por la general. Se distinguen disponibilidad funcional, autorización y condiciones obligatorias independientes.

Una capacidad deshabilitada excluye sus datos y comprobaciones exclusivos no aplicables; no suprime obligaciones independientes, histórico o permisos. Una condición necesaria no resuelta impide comunicar una preparación o incorporación completa. La resolución utiliza la fuente central de configuración, sin listas paralelas por pantalla ni cambios de esquema por Empresa.

---

### 9.4. Plantilla incompatible

Una Plantilla incompatible con una condición obligatoria no deberá prevalecer sobre ella. La incompatibilidad de la Plantilla no implica necesariamente que el Acta sea imposible si puede prepararse correctamente sin utilizarla.

### 9.5. Impedimento obligatorio

Si en el paso 21 se identifica un impedimento obligatorio:

1. el Sistema informa al Gestor de la condición que impide consolidar la preparación;
2. el Acta no queda suficientemente preparada;
3. la decisión discrecional del Gestor no podrá neutralizar el impedimento;
4. el contexto podrá mantenerse pendiente o conservarse históricamente según corresponda.

### 9.6. Contexto incoherente

Si las condiciones determinadas son contradictorias o insuficientes para interpretar el desarrollo posterior, no deberá consolidarse la preparación hasta resolver la incoherencia.

### 9.7. Error al conservar la decisión o el contexto

Si no puede conservarse de forma fiable la información funcional necesaria para interpretar la decisión o la preparación, el Sistema no deberá presentar la operación como consolidada satisfactoriamente.

---

## 10. Postcondiciones

### 10.1. Resultado satisfactorio — Acta preparada

Cuando el Gestor decide realizar el Acta y se satisfacen las condiciones obligatorias:

* existe una Acta identificable;
* su Titulo y contexto organizativo están determinados;
* existe exactamente un Centro principal cuando resulte exigible conforme al dominio;
* se conocen suficientemente las condiciones obligatorias;
* la Normativa y Configuracion aplicables son interpretables;
* las previsiones necesarias son suficientemente razonables;
* el Gestor ha adoptado la decisión de realizarla;
* el contexto concreto e histórico queda consolidado;
* y el Acta puede ser utilizada por procesos posteriores que exijan que esté preparada.

### 10.2. Resultado válido — decisión de no realizar

Cuando el Gestor decide no realizar el Acta:

* el Acta no queda consolidada como suficientemente preparada;
* no se habilitan procesos posteriores que presupongan dicha preparación;
* y se conserva el contexto necesario cuando exista un hecho funcional que deba permanecer trazable.

### 10.3. Resultado pendiente

Cuando la información sea todavía insuficiente o exista una situación resoluble pendiente:

* el Acta podrá existir funcionalmente sin estar preparada;
* no deberá interpretarse como lista para procesos posteriores;
* y podrá continuar su preparación cuando se resuelva la indeterminación.

### 10.4. Sin materializaciones indebidas

La finalización de `CU-009` no implica por sí misma:

* existencia de `AlumnoActa`;
* realización de prácticas;
* participación efectiva en Examen;
* Resultado académico;
* `ObligacionEconomica`;
* Pago;
* `PagoObligacion`;
* `ApunteContable`;
* ni cierre del Acta.

---

## 11. Reglas de negocio relacionadas

### 11.1. Reglas principales

#### `RN-ACT-009 — Preparación y decisión de realización de un Acta`

Constituye la regla nuclear para distinguir la obtención y valoración de información de la decisión funcional del Gestor y de la consolidación posterior de la preparación.

#### `RN-ACT-010 — Diferencia entre impedimento obligatorio y circunstancia de valoración`

Impide convertir automáticamente una circunstancia desfavorable en prohibición y mantiene separados los verdaderos impedimentos de las circunstancias que el Gestor puede ponderar.

### 11.2. Reglas complementarias

Deberán aplicarse además las reglas vigentes de `DOM-002` relativas, según corresponda, a:

* identidad y condiciones del Acta;
* Titulo y Normativa;
* Configuracion y prevalencia de condiciones obligatorias;
* Centro principal y participaciones contextuales;
* prácticas y Examen;
* Fechas e histórico;
* economía;
* autorización;
* y trazabilidad.

`CU-009` no deberá duplicar la definición canónica de dichas reglas.

---

## 12. Requisitos funcionales relacionados

### 12.1. Requisito principal

#### `RF-ACT-007 — Proporcionar información para decidir y preparar la realización de un Acta`

Es el requisito nuclear del caso. El Sistema deberá proporcionar información suficiente para que el Gestor adopte la decisión y deberá permitir consolidar la preparación cuando corresponda, sin sustituir la decisión humana ni ignorar impedimentos obligatorios.

### 12.2. Requisitos complementarios

Se aplicarán los requisitos vigentes de `RF-000` relacionados con:

* gestión del Acta y sus condiciones;
* Configuracion;
* Titulo y Normativa;
* prácticas;
* Examen;
* recursos y logística;
* Fechas y planificación;
* economía;
* seguridad y autorización;
* y trazabilidad,

cuando su ámbito resulte efectivamente aplicable.

---

## 13. Procesos relacionados

### 13.1. PRC-002 — Crear y preparar un Acta

Es el proceso principal y fuente funcional responsable del recorrido representado por `CU-009`.

### 13.2. PRC-001 — Gestionar las condiciones de un Titulo

Proporciona las condiciones generales del Titulo. `CU-009` las utiliza para determinar el contexto concreto del Acta, sin redefinirlas.

### 13.3. PRC-004 — Gestionar la realización de una Practica

`CU-009` podrá prever y valorar la organización razonable de prácticas. La creación, preparación operativa y realización concreta de `ActaPractica` permanece en `PRC-004`.

### 13.4. PRC-006 — Gestionar la participación en una convocatoria de Examen

`CU-009` podrá considerar una convocatoria prevista u horizonte de Examen. La participación efectiva individual pertenece a `PRC-006`.

### 13.5. PRC-010 — Planificar y reprogramar una Actividad

Las previsiones necesarias para decidir sobre el Acta no sustituyen la planificación y reprogramación especializada de actividades posteriores.

### 13.6. PRC-015 — Gestionar obligaciones económicas y Pagos

La estimación económica previa de `CU-009` no crea hechos económicos. Su materialización posterior permanece bajo `PRC-015`.

### 13.7. PRC-017 — Cerrar un Acta

Preparar un Acta no equivale a cerrarla. `PRC-017` utilizará posteriormente el contexto histórico producido por `PRC-002` y `CU-009` cuando resulte necesario.

---

## 14. Auditoría

La Auditoria podrá registrar técnicamente las actuaciones relevantes conforme a las reglas transversales aplicables.

No deberá sustituir el histórico funcional necesario para interpretar:

* qué Acta se consideró;
* qué condiciones se conocían;
* qué impedimentos o circunstancias resultaban relevantes;
* qué decisión adoptó el Gestor;
* y bajo qué contexto quedó preparada o no continuó.

La trazabilidad funcional no deberá depender exclusivamente de registros técnicos de Auditoria.

---

## 15. Notificaciones y comunicaciones

`CU-009` no exige una notificación externa universal para alcanzar su objetivo principal.

El Sistema deberá informar al Gestor del resultado de la actuación dentro de la propia interacción.

Si una decisión sobre el Acta debe comunicarse posteriormente a otros destinatarios, deberá utilizarse el mecanismo o caso de uso responsable de comunicaciones cuando exista, sin convertir esa comunicación en parte obligatoria de `CU-009` salvo que una regla futura lo establezca expresamente.

---

## 16. Conceptos del dominio implicados

### 16.1. Acta

Es el sujeto funcional principal. Puede adquirir existencia antes de estar suficientemente preparada.

### 16.2. Titulo

Determina una fuente esencial de condiciones generales y actividades exigibles.

### 16.3. Empresa y Centro

Proporcionan el contexto organizativo. El Acta deberá conservar exactamente un Centro principal cuando corresponda conforme al modelo vigente y podrá relacionar otros Centros con función contextual justificada.

### 16.4. Configuracion

Aporta valores, referencias o criterios reutilizables cuando resulten configurables. No sustituye las condiciones obligatorias ni materializa automáticamente relaciones concretas del Acta.

### 16.5. Plantilla

Constituye un mecanismo opcional de preparación. Puede ser origen de valores y previsiones, pero el Acta conserva después su propio contexto concreto.

### 16.6. Normativa

Determina condiciones obligatorias conforme a vigencia y ámbito. Un verdadero impedimento normativo no puede neutralizarse mediante decisión discrecional.

### 16.7. Practica y recursos

Durante `CU-009` se consideran exigencias y disponibilidad razonable. Previsión, asignación, disponibilidad, uso efectivo e histórico deberán permanecer diferenciados.

### 16.8. Examen

La convocatoria prevista del Acta, la convocatoria oficial y la participación efectiva individual son conceptos diferentes. También deberán distinguirse lugar y Fecha previstos, oficiales y efectivos cuando resulte necesario.

### 16.9. AlumnoActa

No es necesario para que el Acta pueda prepararse. Una previsión de participantes no equivale a incorporaciones efectivas.

### 16.10. Economía

La valoración previa puede utilizar precios, costes y previsiones, pero no deberá confundirse con hechos económicos materializados.

### 16.11. Fecha

Permite expresar previsiones, periodos, hitos y demás significados temporales funcionales sin confundirlos con marcas técnicas.

### 16.12. Tipo

Podrá clasificar Estados, funciones u otros conceptos cuando las fuentes responsables lo establezcan. `CU-009` no crea por sí mismo una clase `Estado`, `ViabilidadActa` o `DecisionActa`.

---

## 17. Relaciones con otros casos de uso

### 17.1. Relación con CU-008

`CU-008 — Incorporar un Alumno a un Acta` requiere una Acta válida y suficientemente preparada. `CU-009` proporciona el contexto general previo, pero no ejecuta la incorporación individual.

### 17.2. Plantilla y relaciones UML

La utilización opcional de Plantilla se mantiene como variante interna de `CU-009`.

No se establece en esta versión:

* `<<include>> Crear Acta desde Plantilla`;
* `<<extend>> Crear Acta desde Plantilla`;
* ni un CU independiente para creación directa.

La separación solo deberá reconsiderarse si aparece posteriormente un objetivo de actor suficientemente autónomo y reutilizable.

### 17.3. Otros casos posteriores

Los casos relativos a incorporación de alumnos, prácticas, Examen, planificación, economía, cambio de titulación, traslado y cierre utilizarán el contexto del Acta cuando corresponda, sin quedar absorbidos por `CU-009`.

---

## 18. Correspondencia UML canónica

### 18.0. Criterio de separación canónico–implementación

Esta sección conserva la identidad, actores, asociaciones, Documentation y justificación de las representaciones UML del caso. Las instrucciones operativas de construcción pertenecen a la documentación de trabajo. Los diagramas complementan el significado funcional; su construcción no acredita implementación o ejecución de software.

---

### 18.1. Representación como Use Case

Deberá crearse o reutilizarse un único elemento UML cuyo Name será:

`Crear y preparar un Acta`

**Documentation canónica:**

> Permite al Gestor crear el contexto inicial de una nueva Acta, reunir y valorar la información pertinente para decidir sobre su realización y, cuando decide realizarla y se satisfacen las condiciones obligatorias, consolidar un contexto suficientemente preparado para los procesos posteriores.

### 18.2. Actor principal

Actor:

`Gestor`

**Documentation canónica:**

> Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación.

### 18.3. Asociación principal

Crear una asociación entre:

`Gestor` ↔ `Crear y preparar un Acta`

**Documentation canónica:**

> Representa la interacción mediante la que el Gestor estudia y prepara una posible Acta y adopta la decisión funcional sobre su realización.

La asociación no deberá interpretarse como autorización universal ni como afirmación de que toda iniciativa de Acta se origine en el Gestor.

### 18.4. No crear actores por el origen de la iniciativa

No deberán añadirse actores genéricos como `Dirección`, `Estamento`, `Organismo solicitante` u otros únicamente para representar posibles fuentes actuales o futuras del interés por realizar el Acta.

Solo deberán incorporarse cuando una fuente responsable demuestre una interacción externa real dentro del caso.

### 18.5. No crear casos de uso artificiales

No deberán crearse por ahora casos independientes denominados:

* `Estudiar viabilidad de Acta`;
* `Decidir realizar Acta`;
* `Crear Acta desde Plantilla`;
* `Crear Acta directamente`;
* o equivalentes,

porque actualmente representan partes subordinadas del objetivo funcional de `CU-009`.

Esta frontera afecta a actividades subordinadas de la preparación inicial. No excluye los objetivos independientes ya definidos en CU-100 — Valorar la rentabilidad de un Acta y CU-101 — Registrar una estimación económica de un Acta. Su existencia no impone una relación include o extend con CU-009.

---

### 18.6. Evaluación de Activity Diagram

El caso contiene numerosas decisiones, alternativas, interrupciones y convergencias: creación directa o mediante Plantilla; convocatoria concreta u horizonte; recursos determinados o previsionales; información suficiente o insuficiente; impedimento obligatorio o circunstancia de valoración; decisión positiva o negativa del Gestor; y consolidación o no consolidación.

La necesidad de Activity Diagram fue evaluada formalmente conforme a `DA-000` y resultó positiva.

Se creó:

`DA-008 — Crear y preparar un Acta`.

`DA-008` fue construido en Visual Paradigm 17, revisado visualmente, contrastado mediante XMI, sometido a su revisión formal y transversal y finalmente establecido como:

**Versión 1.0 — Consolidado.**

La existencia de `DA-008` aporta una representación complementaria del flujo, las decisiones y convergencias, pero no sustituye la responsabilidad funcional de `CU-009` ni implica automáticamente la necesidad de un Sequence Diagram.

### 18.7. Evaluación de Sequence Diagram

La necesidad de Sequence Diagram ha sido evaluada independientemente después de estabilizar `CU-009` y consolidar `DA-008`, conforme a `DS-000`.

La evaluación resulta **positiva** y justifica:

`DS-008 — Crear y preparar un Acta`.

La justificación no deriva de una correspondencia `1 CU = 1 DS` ni de la mera existencia de `DA-008`. El valor adicional esperado se encuentra en representar temporalmente la colaboración entre el `Gestor` y las responsabilidades conceptuales que aportan, contrastan o conservan información durante la preparación, haciendo visible quién solicita qué información, qué Resultados vuelven a la coordinación, cuándo interviene la decisión del Gestor y cómo se conserva la trazabilidad del Resultado.

La selección concreta de participantes, mensajes, replies y Combined Fragments fue realizada en `DS-008` conforme a `DS-000`, sin transformar mecánicamente Actions de `DA-008` en mensajes ni conceptos del dominio en lifelines.

`DS-008` fue construido en Visual Paradigm 17, revisado mediante imagen y XMI, sometido a 56 criterios formales y a revisión transversal con las fuentes vigentes, y queda establecido como:

**Versión 1.0 — Consolidado.**

Su consolidación confirma el valor de la perspectiva temporal de colaboración, pero no se reinterpreta como condición automática de validez de `CU-009`.

### 18.8. Independencia respecto del modelo estructural

Las decisiones de este caso no justifican por sí mismas nuevas clases `ViabilidadActa`, `EstudioViabilidad`, `DecisionActa`, `Rentabilidad`, `SolicitudActa` o equivalentes.

Las necesidades estructurales deberán derivarse posteriormente de responsabilidades conceptuales estables y no de cada paso del flujo.

---

## 19. Criterios de aceptación

`CU-009` deberá considerarse funcionalmente correcto cuando, al menos:

1. el Gestor esté identificado como actor principal;
2. el origen de la iniciativa permanezca abierto y extensible;
3. pueda crearse un Acta sin Plantilla;
4. una Plantilla pueda utilizarse opcionalmente sin sustituir las condiciones reales;
5. el Acta pueda existir antes de estar suficientemente preparada;
6. se determinen Titulo, Empresa, Centro principal, Normativa y demás contexto obligatorio aplicable;
7. la Configuracion se resuelva sin prevalecer sobre condiciones obligatorias;
8. puedan valorarse teoría, tiempo, Examen, prácticas, recursos y logística con el grado de concreción necesario;
9. no se exija una convocatoria concreta de Examen cuando un horizonte razonable sea suficiente;
10. una previsión de recursos no se confunda con asignación o uso efectivo;
11. una previsión de alumnos no cree `AlumnoActa`;
12. no se reduzca el número adecuado de participantes a un único valor universal;
13. la estimación económica no cree hechos económicos reales;
14. la rentabilidad positiva no sea una precondición universal;
15. el Sistema diferencie impedimentos obligatorios de circunstancias de valoración;
16. una circunstancia desfavorable no decida automáticamente por el Gestor;
17. el Gestor pueda decidir no realizar una Acta aun cuando resulte realizable;
18. el Gestor pueda decidir realizarla por un motivo pertinente aunque existan circunstancias no impeditivas desfavorables;
19. el Gestor no pueda neutralizar un verdadero impedimento obligatorio;
20. la decisión positiva solo consolide el Acta como preparada cuando el contexto obligatorio sea suficiente y coherente;
21. la decisión negativa no habilite procesos que requieran un Acta preparada;
22. la información insuficiente permita mantener un contexto pendiente sin falsear una preparación completa;
23. el histórico funcional sea interpretable aunque cambien posteriormente las fuentes generales;
24. y no se creen entidades, actores o casos de uso adicionales sin responsabilidad funcional independiente demostrada.

La comprobación de los criterios 6 y 7 incluye aplicabilidad por Empresa, dato exclusivo deshabilitado, obligación independiente, false/cero informados, ausencia admisible y dato inválido; ninguna de estas distinciones acredita por sí sola una prueba ejecutada.

---

## 20. Cuestiones abiertas y estado funcional

CU-009 mantiene su identidad y estado Consolidado. El origen de la iniciativa permanece abierto; el Gestor conserva la decisión dentro de los límites obligatorios. Acta existente, preparación pendiente, decisión de no realizar y Acta preparada conservan significados diferentes.

La configuración central determina disponibilidad y valores permitidos; las decisiones estructurales o técnicas se documentan en sus fuentes responsables. No se deducen de este caso nuevas clases, estados, servicios, tablas o casos de uso genéricos. Los criterios de aceptación de §19 no son resultados de ejecución.

### 20.1. Accesos a las fuentes incluidas

- [PRC-000 — Marco y catálogo](../../04-procesos/PRC-000-Marco-y-Catalogo-de-Procesos.md).
- [PRC-002 — Crear y preparar un Acta](../../04-procesos/PRC-002-Crear-y-Preparar-un-Acta.md).
- [PRC-003 — Incorporar un Alumno a un Acta](../../04-procesos/PRC-003-Incorporar-un-Alumno-a-un-Acta.md).
- [RF-000 — Requisitos funcionales](../../03-requisitos/RF-000-Marco-y-Catalogo-de-Requisitos-Funcionales.md).
- [DOM-002 — Reglas de negocio](../../02-dominio/DOM-002-Reglas-Negocio-Dominio.md).
- [DOM-003 — Modelo conceptual](../../02-dominio/DOM-003-Modelo-Conceptual-Dominio.md).

---

## 22. Previsión inicial de lugar de examen — 2026-11-22

El catálogo de lugares se amplía según las necesidades de las Actas y las participaciones y permite reutilizar identidades. No se exige precargar todos los lugares ni mantener una relación exhaustiva de sedes por convocatoria. La convocatoria y el lugar previstos del Acta son opcionales y modificables por el Gestor sin historial obligatorio de sus previsiones anteriores. Cada participación conserva su convocatoria y lugar propios; cambiar la previsión no los modifica, y otra convocatoria real se registra como otra participación sin borrar la anterior ni sus Resultados. La validez de un lugar para una convocatoria se comprueba con la información oficial o evidencia pertinente; no se deduce de su mera presencia en el catálogo. Lugar físico y Administración convocante no son equivalentes. No se reconoce automáticamente un aprobado parcial por coincidencia de lugar o territorio.

La selección se integra en la valoración de Examen de §7.3, sin nueva identidad de Acta ni obligación de fijar una convocatoria o sede ficticias. CU-061 mantiene después la previsión; CU-064 registra lugares cuando resulta necesario. No se añade include/extend por esa relación funcional.
