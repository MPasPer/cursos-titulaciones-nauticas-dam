# DA-000 — Marco de diagramas de actividad

| Campo                       | Valor                                                                                                           |
| --------------------------- |-----------------------------------------------------------------------------------------------------------------|
| **Documento**               | Marco de diagramas de actividad                                                                                 |
| **Identificador**           | `DA-000`                                                                                                        |
| **Versión** | 1.1 |
| **Estado**                  | Consolidado                                                                                                     |
| **Autor**                   | Miguel Angel Pastora Pereila                                                                                    |
| **Fecha de creación**       | 2026-08-26                                                                                                      |
| **Última revisión** | 2026-11-16 |
| **Descripción**             | Establece el marco documental, conceptual y de trazabilidad aplicable a los diagramas de actividad del Sistema. |
| **Documentos relacionados** | `ARQ-000`, `NOM-001`, `NOM-002`, `NOM-004`, `CU-000`, `DS-000`                                                             |
| **Dependencias**            | Marco documental y convenciones UML vigentes                                                                    |
| **Palabras clave**          | UML, actividad, flujo, decisión, bifurcación, concurrencia, trazabilidad, diseño                                |

---

## Índice

1. [1. Propósito](#1-propósito)
2. [2. Responsabilidad de la familia DA](#2-responsabilidad-de-la-familia-da)
3. [3. Alcance](#3-alcance)
4. [4. Fuentes de un diagrama de actividad](#4-fuentes-de-un-diagrama-de-actividad)
5. [5. Criterios para crear un DA](#5-criterios-para-crear-un-da)
6. [6. Niveles de representación](#6-niveles-de-representación)
7. [7. Actividades y acciones](#7-actividades-y-acciones)
8. [8. Nodos iniciales y finales](#8-nodos-iniciales-y-finales)
9. [9. Decisiones y convergencias](#9-decisiones-y-convergencias)
10. [10. Bifurcaciones, sincronización y concurrencia](#10-bifurcaciones-sincronización-y-concurrencia)
11. [11. Particiones y responsabilidades](#11-particiones-y-responsabilidades)
12. [12. Flujos alternativos, interrupciones y excepciones](#12-flujos-alternativos-interrupciones-y-excepciones)
13. [13. Trazabilidad](#13-trazabilidad)
14. [14. Relación con otras familias documentales](#14-relación-con-otras-familias-documentales)
15. [15. Correspondencia entre fuente canónica y materialización UML](#15-correspondencia-entre-fuente-canónica-y-materialización-uml)
16. [16. Estructura de los documentos DA](#16-estructura-de-los-documentos-da)
17. [17. Inventario de diagramas](#17-inventario-de-diagramas)
18. [18. Evolución y mantenimiento](#18-evolución-y-mantenimiento)
19. [19. Criterios de calidad](#19-criterios-de-calidad)
20. [20. Estado del marco](#20-estado-del-marco)

Accesos específicos: [correspondencia canónica](#15-correspondencia-entre-fuente-canónica-y-materialización-uml) y [43 criterios de calidad](#19-criterios-de-calidad).

---

## 1. Propósito

Establecer el marco común aplicable a los documentos de la familia `DA — Diagramas de actividad`.

Este documento define los criterios necesarios para determinar:

* cuándo resulta útil crear un diagrama de actividad;
* qué fuentes deberán justificarlo;
* qué nivel de representación deberá utilizar;
* cómo deberán representarse actividades, decisiones, bifurcaciones y convergencias;
* cómo deberán tratarse concurrencia, interrupciones, excepciones y finales;
* cuándo resulta útil utilizar particiones de actividad;
* cómo deberá mantenerse la trazabilidad con la documentación funcional, arquitectónica y de diseño;
* qué responsabilidades pertenecen al documento `DA`;
* y qué decisiones deberán permanecer en otras fuentes documentales.

`DA-000` no constituye un inventario de diagramas.

El inventario navegable de la familia deberá mantenerse en el `README.md` correspondiente.

Tampoco sustituye las convenciones UML definidas en `NOM-002`.

---

## 2. Responsabilidad de la familia DA

La familia `DA` documenta mediante UML flujos de actividad relevantes del Sistema.

Un documento `DA` deberá permitir comprender, cuando corresponda:

* cómo comienza un comportamiento;
* qué actividades o acciones se realizan;
* en qué orden lógico se producen;
* qué decisiones modifican el recorrido;
* qué recorridos alternativos pueden existir;
* dónde convergen recorridos diferentes;
* cuándo varias actividades pueden ejecutarse en paralelo;
* cuándo deben sincronizarse;
* qué responsabilidades intervienen;
* qué interrupciones o excepciones pueden modificar el flujo;
* y cómo finaliza el comportamiento.

La familia `DA` no deberá utilizarse para decidir por sí misma:

* qué requisitos funcionales deben existir;
* qué reglas de negocio son válidas;
* qué conceptos forman parte del dominio;
* qué casos de uso necesita el Sistema;
* qué procesos funcionales deben existir;
* qué arquitectura debe adoptarse;
* ni qué implementación técnica debe realizarse.

Estas decisiones deberán proceder de las fuentes responsables.

El diagrama de actividad representa y desarrolla un comportamiento previamente justificado; no deberá convertirse en una fuente independiente que invente funcionalidad.

---

## 3. Alcance

### 3.1. Incluye

La familia `DA` podrá documentar:

* actividades;
* acciones;
* nodos iniciales;
* nodos finales;
* decisiones;
* convergencias;
* bifurcaciones;
* sincronizaciones;
* concurrencia;
* flujos de control;
* recorridos alternativos;
* interrupciones;
* excepciones;
* responsabilidades mediante particiones cuando aporten claridad;
* y otros elementos UML necesarios para comprender correctamente un flujo.

Un documento `DA` podrá representar:

* un caso de uso;
* parte de un caso de uso;
* un proceso;
* parte de un proceso;
* un comportamiento transversal;
* o cualquier otro recorrido suficientemente definido cuya representación mediante actividad aporte valor.

### 3.2. No incluye por defecto

Un documento `DA` no deberá definir por sí mismo:

* requisitos nuevos;
* reglas de negocio nuevas;
* actores no justificados;
* entidades de dominio nuevas;
* clases técnicas no justificadas;
* servicios inventados únicamente para completar el diagrama;
* pantallas;
* endpoints;
* controladores;
* tablas;
* tecnologías;
* frameworks;
* transacciones;
* mecanismos de persistencia;
* ni decisiones de implementación.

Cuando durante la elaboración de un `DA` se detecte la necesidad de alguno de estos elementos, deberá revisarse primero la fuente documental responsable.

El diagrama podrá reflejar posteriormente la decisión una vez que esta haya sido suficientemente justificada.

### 3.3. Diferencia respecto de un diagrama de secuencia

Un `DA` no deberá utilizarse como sustituto de un `DS` cuando la cuestión principal sea comprender la colaboración temporal entre participantes.

Como criterio general:

* `DA` representa principalmente flujo, decisiones, bifurcaciones, concurrencia y recorridos;
* `DS` representa principalmente participantes, mensajes, colaboración y orden temporal de interacciones.

Ambos diagramas podrán coexistir cuando aporten perspectivas complementarias sobre un mismo comportamiento.

---

## 4. Fuentes de un diagrama de actividad

Todo documento `DA` deberá poder justificar su existencia y contenido mediante una o varias fuentes vigentes.

Podrán constituir fuentes, entre otras:

* casos de uso `CU`;
* procesos `PRC`;
* requisitos funcionales `RF`;
* reglas de negocio;
* documentación de dominio `DOM`;
* arquitectura `ARQ`;
* decisiones `ADR`;
* diagramas de secuencia relacionados;
* documentación de diseño previamente consolidada;
* y otras fuentes responsables cuando resulten necesarias para comprender el comportamiento representado.

La fuente principal dependerá del objetivo concreto del diagrama.

Cuando un `DA` derive principalmente de un caso de uso, deberá mantener trazabilidad explícita hacia dicho `CU`.

Cuando derive de un proceso, deberá identificarse el `PRC` correspondiente como fuente principal cuando proceda.

Cuando represente un comportamiento transversal, deberá identificarse igualmente la fuente principal que justifique dicho recorrido.

### 4.1. Responsabilidad de las fuentes

Las fuentes utilizadas por un `DA` conservarán su propia responsabilidad documental.

Como criterio general:

* un `CU` podrá definir el objetivo funcional, actor, precondiciones, flujo, alternativas, excepciones, postcondiciones y Resultados;
* un `PRC` podrá definir un proceso funcional y sus responsabilidades;
* los `RF` podrán justificar capacidades y comportamientos exigidos;
* las reglas de negocio podrán justificar condiciones, restricciones, decisiones y guardas;
* `DOM` conservará el significado de los conceptos utilizados;
* `ARQ` y `ADR` podrán justificar responsabilidades, fronteras o decisiones arquitectónicas;
* y un `DS` relacionado podrá aportar una perspectiva complementaria sobre colaboración temporal.

El Activity Diagram deberá representar únicamente las consecuencias necesarias de dichas decisiones.

No deberá convertirse en una segunda fuente responsable de su definición.

Por tanto:

**elemento de una fuente ≠ elemento UML obligatorio en el Activity Diagram**

En particular:

* una frase de un caso de uso no implica automáticamente una `Action`;
* una alternativa textual no implica automáticamente un `Decision Node`;
* una responsabilidad funcional no implica automáticamente una `Activity Partition`;
* un Resultado no implica automáticamente un `Activity Final` independiente;
* y la existencia de varios comportamientos relacionados no obliga a representarlos dentro del mismo `DA`.

La representación deberá responder al significado del flujo y no a una transformación mecánica de sus fuentes.

### 4.2. Documentación anterior como fuente de apoyo

El proyecto dispone de documentación correspondiente a versiones anteriores que podrá utilizarse como fuente de apoyo y contraste durante la elaboración o revisión de documentos `DA`.

Dicha documentación podrá resultar útil para recuperar o contrastar, entre otros:

* actividades previamente identificadas;
* decisiones;
* recorridos;
* bifurcaciones;
* convergencias;
* responsabilidades;
* particiones;
* excepciones;
* Resultados;
* diagramas;
* decisiones de modelado;
* estructuras utilizadas anteriormente;
* y experiencia previa de construcción en Visual Paradigm.

La documentación anterior no constituirá una fuente canónica del modelo activo.

Su contenido deberá contrastarse siempre con las fuentes vigentes responsables del comportamiento representado.

Por tanto, ningún elemento procedente exclusivamente de la documentación anterior deberá trasladarse automáticamente a un `DA` activo.

Cuando exista contradicción entre:

* documentación activa vigente;
* y documentación anterior,

prevalecerá la fuente vigente responsable, salvo que la revisión de dicha fuente determine expresamente que debe modificarse.

La documentación anterior podrá servir especialmente para:

* detectar información que pudiera haberse perdido durante la reconstrucción documental;
* localizar comportamientos o decisiones que deban volver a evaluarse;
* comparar soluciones de modelado;
* anticipar dificultades de representación;
* recuperar experiencia anterior de construcción;
* y evitar repetir análisis que continúen siendo válidos.

Deberá mantenerse:

**documentación anterior = fuente de apoyo y contraste**

y no:

**documentación anterior = autoridad funcional vigente**.

---

## 5. Criterios para crear un DA

No deberá crearse un diagrama de actividad para cada caso de uso, proceso o requisito.

La creación de un `DA` estará justificada cuando la representación gráfica del flujo aporte claridad suficiente respecto de la especificación textual existente.

Podrá resultar especialmente útil cuando exista:

* un número significativo de decisiones;
* varios recorridos alternativos;
* convergencia de recorridos;
* bifurcaciones;
* concurrencia;
* sincronización;
* interrupciones;
* tratamiento de excepciones;
* responsabilidades diferenciadas dentro del flujo;
* estados intermedios cuya comprensión dependa del recorrido;
* o dificultad para comprender el comportamiento únicamente mediante texto.

No deberá crearse un `DA` únicamente:

* porque exista un `CU`;
* porque exista un `PRC`;
* para mantener una correspondencia numérica;
* para aumentar el volumen documental;
* porque existiera un diagrama equivalente en documentación histórica;
* ni porque la herramienta permita generarlo.

La decisión deberá basarse en el valor que aporte para:

* comprender;
* analizar;
* validar;
* diseñar;
* comunicar;
* o mantener

el comportamiento representado.

No existe correspondencia obligatoria:

`1 CU = 1 DA`

ni:

`1 PRC = 1 DA`

Un elemento funcional podrá:

* no disponer de ningún `DA`;
* disponer de uno;
* o justificar varios diagramas cuando existan recorridos suficientemente diferenciados.

Un `DA` podrá asimismo representar un comportamiento transversal relacionado con varios elementos cuando exista una necesidad documental suficientemente definida.

---

## 6. Niveles de representación

Los documentos `DA` podrán elaborarse con diferentes niveles de representación según la madurez del análisis y del diseño.

El nivel utilizado deberá identificarse expresamente dentro del documento y deberá ser coherente con las fuentes disponibles.

No deberá mezclarse en un mismo diagrama información perteneciente a niveles diferentes sin una justificación clara.

### 6.1. Nivel funcional o conceptual

Un `DA` funcional o conceptual representa:

* actividades funcionales;
* decisiones;
* recorridos;
* resultados;
* responsabilidades;
* excepciones;
* y continuidad del comportamiento.

Todo ello sin comprometer todavía una solución técnica concreta.

En este nivel se utilizarán denominaciones orientadas al comportamiento, por ejemplo:

* solicitar cierre de sesión;
* comprobar operaciones pendientes;
* advertir al Usuario;
* resolver la operación pendiente;
* finalizar contexto autenticado;
* registrar trazabilidad.

No deberán utilizarse por defecto denominaciones técnicas como:

* invocar controlador;
* ejecutar `commit`;
* realizar `rollback`;
* llamar endpoint;
* persistir mediante ORM;
* iniciar servicio;
* o procesar callback.

Este nivel será especialmente apropiado cuando:

* el caso de uso o proceso esté suficientemente consolidado;
* todavía no exista diseño técnico definitivo;
* se necesite comprender decisiones y recorridos;
* o se quiera preparar posteriormente el modelado detallado en Visual Paradigm 17.

### 6.2. Nivel de diseño

Un `DA` de diseño podrá representar actividades asociadas a responsabilidades o elementos previamente definidos por el modelo de diseño.

Podrá incluir, cuando estén justificados:

* responsabilidades de diseño;
* subsistemas;
* componentes;
* clases;
* interfaces;
* servicios de diseño;
* adaptadores;
* o mecanismos arquitectónicos definidos.

El diagrama deberá mantener trazabilidad hacia las fuentes que justifiquen dichos elementos.

No deberá utilizarse el `DA` para introducir silenciosamente elementos de diseño nuevos.

Si durante su elaboración surge la necesidad de una nueva responsabilidad estructural, deberá revisarse primero la fuente de diseño correspondiente.

### 6.3. Nivel técnico

Un `DA` técnico podrá representar actividades ligadas a una arquitectura o tecnología concreta cuando dichas decisiones ya hayan sido adoptadas.

Podrá incluir, cuando corresponda:

* transacciones;
* mecanismos de persistencia;
* sincronización;
* colas;
* reintentos;
* llamadas remotas;
* endpoints;
* procesos técnicos;
* almacenamiento local;
* mecanismos de recuperación;
* u otras actividades técnicas reales.

Este nivel no deberá utilizarse mientras dichas decisiones permanezcan abiertas.

La existencia futura de:

* Laravel;
* Android;
* Java;
* APIs;
* almacenamiento offline;
* transacciones;
* `commit`;
* `rollback`;
* sincronización;
* u otras tecnologías

no deberá anticiparse dentro de un `DA` funcional.

### 6.4. Evolución entre niveles

Un mismo comportamiento podrá disponer de representaciones diferentes a medida que evolucione el diseño.

La evolución habitual podrá ser:

* `DA` funcional o conceptual;
* `DA` de diseño;
* `DA` técnico.

Cada nivel podrá conservar valor propio:

* el funcional explica el recorrido y sus decisiones;
* el de diseño explica la distribución de responsabilidades;
* el técnico explica la realización concreta.

Cuando diferentes niveles merezcan conservarse de forma independiente, deberán utilizar documentos `DA` diferentes.

No deberá transformarse silenciosamente un diagrama funcional consolidado en uno técnico cuando ello altere sustancialmente su responsabilidad documental.

---

## 7. Actividades y acciones

### 7.1. Principio general

Las actividades y acciones representadas en un `DA` deberán describir comportamiento relevante para comprender el flujo.

Su denominación deberá expresar con claridad:

- qué se realiza;
- sobre qué elemento cuando resulte necesario;
- y con qué intención funcional.

No deberán incorporarse acciones únicamente para reproducir cada frase de la documentación fuente.

El nivel de detalle deberá ser coherente con el propósito y nivel de representación del diagrama.

### 7.2. Denominación

Las acciones deberán utilizar denominaciones orientadas al comportamiento.

Como criterio general se utilizará una construcción verbal que permita comprender directamente la actuación representada.

Por ejemplo:

- solicitar cierre de sesión;
- comprobar operaciones pendientes;
- advertir al `Usuario`;
- cancelar el cierre;
- finalizar el contexto autenticado;
- registrar trazabilidad.

Deberán evitarse denominaciones excesivamente genéricas como:

- procesar;
- gestionar;
- comprobar;
- ejecutar;
- continuar;

cuando no permitan conocer qué comportamiento se está representando.

También deberán evitarse detalles técnicos incompatibles con el nivel del diagrama.

### 7.3. Granularidad

Las acciones deberán mantener una granularidad suficientemente homogénea dentro del mismo diagrama.

No deberá representarse simultáneamente, sin una justificación clara:

- una actividad funcional de alto nivel;
- junto con operaciones técnicas internas de muy bajo nivel.

Por ejemplo, en un `DA` funcional no resultaría coherente representar conjuntamente:

- validar la solicitud de cierre;
- abrir conexión;
- ejecutar consulta SQL;
- confirmar transacción;
- finalizar sesión.

La granularidad deberá responder al objetivo concreto del diagrama.

### 7.4. Responsabilidad

Toda acción deberá corresponder a una responsabilidad funcional, conceptual, de diseño o técnica coherente con el nivel declarado.

Cuando resulte necesario identificar quién realiza una acción, deberá utilizarse la representación UML correspondiente, especialmente mediante particiones de actividad cuando aporten claridad.

La responsabilidad no deberá deducirse únicamente del nombre técnico de una futura clase o servicio no consolidado.

### 7.5. Acciones compuestas

Cuando una acción represente un comportamiento suficientemente complejo que disponga de desarrollo propio, podrá mantenerse como una acción de nivel superior y referenciar el elemento responsable correspondiente.

No será necesario expandir dentro de un único `DA` todos los detalles de comportamientos relacionados.

Esta separación deberá utilizarse cuando ayude a:

- mantener la legibilidad;
- evitar duplicidad;
- preservar responsabilidades documentales;
- o reutilizar comportamientos ya definidos.

---

## 8. Nodos iniciales y finales

### 8.1. Nodo inicial

El nodo inicial deberá representar el punto desde el que comienza el flujo modelado por el diagrama.

Su existencia no deberá interpretarse necesariamente como inicio absoluto de un proceso de negocio completo.

El significado concreto dependerá del alcance del `DA`.

Por ejemplo, un diagrama asociado a un caso de uso podrá comenzar cuando:

- el actor inicia el caso;
- se produce el hecho desencadenante;
- o se alcanza la situación definida como comienzo del comportamiento representado.

### 8.2. Inicio y precondiciones

Las precondiciones no deberán representarse automáticamente como acciones anteriores al nodo inicial.

Cuando una condición deba cumplirse antes de iniciar el comportamiento, deberá mantenerse como precondición en la fuente responsable y podrá documentarse en el `DA` mediante trazabilidad o una nota cuando resulte necesario.

Solo deberá incorporarse como parte del flujo cuando comprobar dicha condición constituya realmente una actividad del comportamiento representado.

### 8.3. Orígenes independientes

Un mismo diagrama podrá representar varios recorridos con orígenes funcionalmente independientes cuando todos formen parte del comportamiento delimitado por el `DA`.

Cuando dos recorridos puedan comenzar por hechos desencadenantes diferentes, no deberán conectarse artificialmente entre sí únicamente para disponer de un único origen gráfico.

Podrán utilizarse varios nodos iniciales cuando ello permita representar correctamente dichos orígenes independientes.

Por ejemplo, dentro de un mismo comportamiento podrán existir:

- una actuación iniciada voluntariamente por un actor;
- una actuación iniciada por el Sistema;
- y una interrupción no controlada

sin que ninguna de ellas constituya necesariamente consecuencia de las anteriores.

La utilización de varios nodos iniciales deberá responder al significado funcional del comportamiento y no únicamente a una preferencia de disposición gráfica.

### 8.4. Final de actividad

El nodo final de actividad deberá utilizarse cuando finalice completamente el comportamiento representado por el `DA`.

Un mismo diagrama podrá disponer de varios recorridos que alcancen uno o varios finales cuando resulte necesario distinguir resultados diferentes.

La existencia de varios finales deberá responder a diferencias relevantes del comportamiento y no únicamente a preferencias gráficas.

### 8.5. Final de flujo

Cuando resulte necesario finalizar únicamente un recorrido concreto sin finalizar toda la actividad, podrá utilizarse el nodo final de flujo conforme a UML.

Deberá mantenerse claramente diferenciado del final de actividad.

No deberá utilizarse un nodo final de flujo cuando el significado real sea que toda la actividad ha terminado.

### 8.6. Resultados finales

Cuando diferentes recorridos produzcan Resultados funcionales distintos, el diagrama deberá permitir comprender dicha diferencia.

No será obligatorio crear un nodo final independiente para cada valor de `Resultado` si el recorrido ya permite distinguirlos claramente.

La representación deberá priorizar:

- claridad;
- significado funcional;
- y ausencia de complejidad gráfica innecesaria.

---

## 9. Decisiones y convergencias

### 9.1. Nodo de decisión

Se utilizará un nodo de decisión cuando el flujo pueda continuar por recorridos alternativos en función de una condición.

Las alternativas deberán derivarse de las fuentes funcionales o de diseño vigentes.

El `DA` no deberá inventar decisiones únicamente para facilitar la disposición gráfica.

### 9.2. Guardas

Las salidas de una decisión deberán utilizar guardas cuando resulte necesario identificar la condición que permite seguir cada recorrido.

Las guardas deberán ser:

- comprensibles;
- mutuamente coherentes;
- adecuadas al nivel del diagrama;
- y trazables con el comportamiento definido.

En un nivel funcional se preferirán condiciones como:

- `[existen operaciones pendientes]`;
- `[no existen operaciones pendientes]`;
- `[Usuario cancela el cierre]`;
- `[puede continuar el cierre]`.

No deberán utilizarse por defecto expresiones técnicas como:

- `[pendingOperations.size() > 0]`;
- `[status == 3]`;
- `[responseCode == 200]`;

cuando dichas decisiones técnicas no formen parte del nivel representado.

### 9.3. Cobertura de alternativas

Las salidas de una decisión deberán cubrir correctamente los recorridos relevantes.

Cuando resulte útil podrá utilizarse una guarda equivalente a:

`[else]`

para representar el recorrido restante.

No deberá utilizarse `[else]` cuando oculte una condición funcional importante que deba quedar expresamente documentada.

### 9.4. Decisiones del actor y condiciones funcionales

Deberá mantenerse diferenciada una decisión voluntaria realizada por un actor de una condición funcional que determine la continuidad del flujo.

Por ejemplo:

`[Usuario cancela el cierre]`

no tendrá necesariamente el mismo significado que:

`[no puede continuar el cierre]`

La primera expresa una decisión del actor.

La segunda expresa una condición resultante del comportamiento.

Aunque ambos recorridos puedan alcanzar posteriormente el mismo Resultado funcional, no deberán hacerse pasar por una misma acción cuando ello atribuya incorrectamente al actor una decisión que no ha realizado.

La convergencia podrá producirse posteriormente cuando ambos recorridos hayan alcanzado realmente una situación funcional equivalente.

### 9.5. Convergencia

Se utilizará un nodo de convergencia cuando varios recorridos alternativos deban reunirse antes de continuar mediante un flujo común.

La convergencia no deberá confundirse con una sincronización de recorridos concurrentes.

Una convergencia reúne alternativas de las que normalmente se habrá seguido una.

Una sincronización reúne recorridos que pueden haberse ejecutado concurrentemente.

### 9.6. Decisiones encadenadas

Podrán utilizarse varias decisiones sucesivas cuando el comportamiento lo requiera.

Cuando un número elevado de decisiones encadenadas dificulte la lectura deberá evaluarse si resulta más adecuado:

- reorganizar el flujo;
- dividir el diagrama;
- extraer un comportamiento relacionado;
- o mantener parte del detalle en la documentación textual.

El objetivo será representar el comportamiento con claridad, no trasladar mecánicamente toda su complejidad a un único diagrama.

---

## 10. Bifurcaciones, sincronización y concurrencia

### 10.1. Bifurcación

Se utilizará un nodo de bifurcación cuando un flujo deba dividirse en varios recorridos que puedan ejecutarse de forma concurrente.

La bifurcación no deberá utilizarse para representar alternativas mutuamente excluyentes.

Para alternativas deberá utilizarse un nodo de decisión.

### 10.2. Sincronización

Se utilizará un nodo de sincronización cuando resulte necesario esperar a que varios recorridos concurrentes alcancen un punto determinado antes de continuar.

La necesidad de sincronización deberá estar justificada por el comportamiento representado.

No deberá incorporarse únicamente porque varias acciones aparezcan visualmente próximas.

### 10.3. Concurrencia funcional

Un `DA` funcional podrá representar concurrencia cuando esta forme parte del comportamiento relevante con independencia de la implementación concreta.

La concurrencia funcional deberá mantenerse diferenciada de decisiones técnicas como:

- uso de hilos;
- procesos;
- tareas asíncronas;
- colas;
- workers;
- coroutines;
- o mecanismos equivalentes.

Estas decisiones únicamente deberán aparecer cuando el nivel técnico del diagrama las justifique.

### 10.4. Independencia de recorridos

Cuando dos actividades puedan producirse sin requerir un orden funcional entre ellas, podrá representarse dicha independencia mediante concurrencia si ello aporta claridad.

No será obligatorio representar como concurrentes todas las actividades cuyo orden sea irrelevante.

La notación deberá utilizarse cuando ayude realmente a comprender el comportamiento.

### 10.5. Fallos en recorridos concurrentes

Cuando un fallo en uno de los recorridos concurrentes pueda afectar:

- a los demás recorridos;
- a su sincronización;
- al Resultado;
- o a la continuidad de la actividad,

el diagrama deberá representar dicho efecto cuando sea relevante para su propósito.

Los mecanismos técnicos concretos de cancelación, compensación, transacción o recuperación deberán permanecer fuera de un `DA` funcional salvo que hayan sido previamente definidos por las fuentes responsables.

---

## 11. Particiones y responsabilidades

### 11.1. Propósito

Las particiones de actividad podrán utilizarse para indicar qué actor, responsabilidad, elemento o ámbito realiza determinadas acciones.

Su utilización deberá aportar claridad sobre la distribución del comportamiento.

No será obligatorio utilizar particiones en todos los diagramas.

### 11.2. Particiones funcionales

En un `DA` funcional podrán utilizarse particiones correspondientes a:

- actores;
- `Sistema`;
- responsabilidades funcionales;
- sistemas externos;
- u otros ámbitos suficientemente justificados.

Por ejemplo, un flujo podrá diferenciar acciones realizadas por:

- `Usuario`;
- `Sistema`.

Cuando esta separación resulte suficiente, no deberán introducirse responsabilidades internas adicionales únicamente para aumentar el detalle.

### 11.3. Particiones de diseño

En un `DA` de diseño podrán utilizarse particiones asociadas a:

- componentes;
- subsistemas;
- clases;
- servicios de diseño;
- u otros elementos previamente definidos.

Dichas particiones deberán mantener trazabilidad con el modelo correspondiente.

### 11.4. Particiones técnicas

En un `DA` técnico podrán utilizarse particiones correspondientes a elementos concretos de la solución cuando hayan sido adoptados.

No deberán anticiparse:

- aplicaciones;
- servidores;
- servicios;
- dispositivos;
- procesos;
- frameworks;
- ni componentes técnicos

en un diagrama funcional.

### 11.5. Actores y Roles

La existencia de diferentes Roles o Permisos no deberá producir automáticamente particiones diferentes.

Cuando varias capacidades funcionales actúen bajo un mismo actor relevante para el comportamiento, deberá utilizarse dicho actor general.

Por ejemplo, si:

- `Gestor`;
- `Administrador del Sistema`;
- `Alumno`;
- `Instructor`;

realizan una actividad únicamente en su condición de `Usuario`, podrá utilizarse la partición:

`Usuario`

cuando resulte funcionalmente correcta.

### 11.6. Cambio de responsabilidad

Cuando el flujo pase de una partición a otra deberá quedar claro qué responsabilidad recibe el control de la actividad.

No será necesario representar mensajes entre particiones como si se tratara de un diagrama de secuencia.

El `DA` deberá centrarse en el flujo de actividad.

Cuando resulte necesario analizar los mensajes concretos entre participantes deberá evaluarse la creación o consulta del `DS` correspondiente.

### 11.7. Correspondencia con actores UML canónicos

Cuando una Activity Partition utilice la denominación de un actor funcional confirmado, dicha partición representará su responsabilidad dentro de la actividad, pero seguirá siendo un elemento diferente del Actor UML canónico.

Por tanto:

`Actor UML Gestor`

no equivale a:

`Activity Partition Gestor`.

El Actor UML canónico se mantendrá en el paquete común:

`Actores`

conforme a `NOM-002`.

La Activity Partition deberá:

* reutilizar la denominación canónica cuando represente exactamente el mismo actor funcional;
* disponer de `Documentation` específica de su responsabilidad dentro del Activity Diagram;
* y mantener trazabilidad documental suficiente con las fuentes que justifican al actor.

No deberá mantenerse ni crearse únicamente para expresar esa correspondencia:

* otro Actor UML para el Activity Diagram;
* una generalización artificial;
* una asociación Actor–Activity Partition;
* una relación `Traceability`;
* una relación denominada `Representa`;
* ni otro conector UML artificial.

Por tanto, cuando durante la normalización de un DA existente aparezca una referencia interna `Representa` utilizada exclusivamente para vincular una Activity Partition con un Actor, dicha referencia deberá retirarse y **no sustituirse por `Traceability`**.

La correspondencia entre Actor y Activity Partition se conserva mediante:

* identidad semántica;
* denominación estable;
* `Documentation` contextual;
* y trazabilidad documental.

## 12. Flujos alternativos, interrupciones y excepciones

### 12.1. Flujos alternativos

Los recorridos alternativos deberán representarse cuando resulten relevantes para comprender el comportamiento.

Podrán originarse, entre otros motivos, por:

- decisiones del actor;
- reglas de negocio;
- condiciones funcionales;
- ausencia de información;
- resultados diferentes;
- o situaciones excepcionales previstas.

No será necesario representar todos los recorridos posibles si algunos no aportan valor al objetivo del diagrama.

### 12.2. Cancelación

Cuando el actor pueda cancelar voluntariamente una actuación, el diagrama deberá representar:

- en qué punto puede hacerlo;
- qué recorrido sigue la cancelación;
- y cuál es la situación funcional resultante,

cuando dichos aspectos sean relevantes.

La cancelación no deberá interpretarse automáticamente como:

- error;
- fallo;
- reversión;
- ni Resultado negativo.

Su significado deberá proceder de la fuente funcional correspondiente.

### 12.3. Interrupción

Una interrupción deberá representarse cuando pueda impedir que el flujo alcance su final ordinario y dicha situación resulte relevante.

Deberá distinguirse entre:

- cancelación voluntaria;
- interrupción funcional;
- fallo del Sistema;
- y terminación ordinaria.

### 12.4. Excepciones

Las excepciones deberán representarse cuando modifiquen de forma significativa:

- el recorrido;
- el Resultado;
- la continuidad;
- la responsabilidad;
- la recuperación posterior;
- la trazabilidad;
- o la comunicación.

No será necesario incorporar cada fallo técnico imaginable.

### 12.5. Fallos técnicos

En un `DA` funcional los fallos técnicos deberán representarse por su efecto funcional cuando resulte necesario.

Por ejemplo:

- no puede garantizarse la operación;
- no puede determinarse una situación válida;
- la operación queda interrumpida;
- se requiere tratamiento posterior.

No deberán incorporarse automáticamente:

- excepciones de programación;
- códigos HTTP;
- errores SQL;
- errores de framework;
- timeouts concretos;
- ni códigos internos.

Estos elementos podrán aparecer posteriormente en un `DA` técnico cuando exista una necesidad justificada.

### 12.6. Recuperación posterior

Cuando una interrupción pueda requerir recuperación posterior, el `DA` deberá representar únicamente la responsabilidad que corresponda a su alcance.

No deberá asumir automáticamente que:

- `Auditoria` recupera la operación;
- toda operación utiliza `rollback`;
- existe una transacción concreta;
- la recuperación es automática;
- o existe un mecanismo técnico determinado.

Si la recuperación constituye un comportamiento suficientemente complejo o independiente, deberá evaluarse su documentación mediante:

- otro caso de uso;
- un proceso;
- otro `DA`;
- un `DS`;
- arquitectura;
- diseño;
- o la fuente que resulte responsable.

### 12.7. Convergencia tras una excepción

Diferentes excepciones podrán converger posteriormente en un recorrido común cuando produzcan la misma situación funcional.

No deberán fusionarse cuando sea necesario conservar diferencias relevantes de:

- Resultado;
- responsabilidad;
- trazabilidad;
- comunicación;
- o recuperación.

### 12.8. Estado funcional y fallos transversales

Cuando una responsabilidad transversal falle después de haberse producido un cambio funcional que pueda determinarse de forma fiable, ambos Resultados deberán mantenerse diferenciados.

Por ejemplo, si una actuación funcional ha finalizado correctamente pero posteriormente falla:

- su trazabilidad;
- su comunicación;
- su notificación;
- u otra responsabilidad transversal,

el fallo posterior no deberá reinterpretar automáticamente el estado funcional previamente alcanzado.

El diagrama deberá permitir distinguir, cuando resulte relevante:

- el estado real del comportamiento principal;
- el Resultado de la responsabilidad transversal;
- y la incidencia derivada de su fallo.

Los recorridos solo deberán converger cuando produzcan una situación funcional realmente equivalente.

---

## 13. Trazabilidad

### 13.1. Principio general

Todo documento `DA` deberá identificar las fuentes que justifican el comportamiento representado.

La trazabilidad deberá permitir conocer:

- por qué existe el diagrama;
- qué comportamiento representa;
- cuál es su fuente principal;
- qué reglas justifican sus decisiones;
- qué requisitos condicionan el recorrido;
- y qué elementos de diseño sustentan sus responsabilidades cuando corresponda.

### 13.2. Fuente principal

Cada documento `DA` deberá identificar al menos una fuente principal.

Podrá tratarse, por ejemplo, de:

- un `CU`;
- un `PRC`;
- un `RF`;
- una decisión arquitectónica;
- o cualquier otra fuente suficientemente definida.

Cuando existan varias fuentes relevantes deberán diferenciarse:

- fuente principal;
- fuentes directas;
- fuentes contextuales.

### 13.3. Trazabilidad de decisiones

Las decisiones significativas representadas en el diagrama deberán poder relacionarse con:

- reglas de negocio;
- requisitos funcionales;
- condiciones del caso de uso;
- procesos;
- arquitectura;
- o diseño vigente.

El nodo de decisión no deberá convertirse en la única fuente que define una condición funcional relevante.

### 13.4. Trazabilidad de actividades

Las actividades relevantes deberán corresponder a comportamiento ya definido o suficientemente justificado.

Cuando una actividad revele una responsabilidad funcional no documentada, deberá revisarse primero la fuente correspondiente.

### 13.5. Trazabilidad de excepciones

Las excepciones significativas deberán poder relacionarse con la fuente que justifica:

- su existencia;
- su efecto funcional;
- su Resultado;
- o su tratamiento posterior.

No deberán inventarse excepciones únicamente para hacer que el diagrama parezca exhaustivo.

### 13.6. Correspondencia con la materialización UML

El documento `DA` define la unidad conceptual canónica y el diagrama correspondiente materializado en Visual Paradigm deberá representarla de forma trazable y coherente.

El documento Markdown conservará principalmente:

- contexto;
- propósito;
- fuentes;
- alcance;
- nivel de representación;
- trazabilidad;
- decisiones documentales;
- y observaciones necesarias.

Visual Paradigm conservará la representación UML.

Ambos deberán mantenerse coordinados y no convertirse en fuentes independientes con comportamientos divergentes.

---

## 14. Relación con otras familias documentales

### 14.1. Relación con `CU`

Un caso de uso podrá constituir la fuente principal de un `DA`.

El diagrama deberá representar el flujo del comportamiento definido en el caso de uso sin modificar silenciosamente:

- su objetivo;
- sus precondiciones;
- sus postcondiciones;
- sus alternativas;
- ni sus Resultados.

Si durante la elaboración del `DA` aparece una contradicción funcional, deberá revisarse primero el `CU` o la fuente responsable.

### 14.2. Relación con `PRC`

Un proceso podrá constituir la fuente principal de un `DA`.

Los diagramas de actividad podrán resultar especialmente útiles para procesos que presenten:

- numerosas decisiones;
- bifurcaciones;
- concurrencia;
- recorridos alternativos;
- o responsabilidades diferenciadas.

El `DA` no sustituirá al `PRC` como fuente funcional del proceso.

### 14.3. Relación con `RF`

Los requisitos funcionales podrán justificar:

- actividades;
- decisiones;
- recorridos;
- excepciones;
- y Resultados.

El `DA` deberá representar su efecto cuando resulte necesario sin sustituir al requisito como fuente normativa.

### 14.4. Relación con reglas de negocio

Las reglas de negocio podrán condicionar:

- guardas;
- decisiones;
- continuidad;
- excepciones;
- bifurcaciones;
- convergencias;
- y Resultados.

El diagrama deberá representar su consecuencia dinámica sin redefinir la regla.

### 14.5. Relación con `DOM`

La documentación del dominio proporciona los conceptos y significado funcional utilizados por las actividades.

La aparición de un concepto del dominio dentro de una acción no implica automáticamente que deba convertirse en:

- partición;
- participante;
- clase técnica;
- ni nuevo elemento UML estructural.

### 14.6. Relación con `ARQ`

La arquitectura podrá establecer:

- responsabilidades;
- fronteras;
- sistemas externos;
- restricciones;
- mecanismos transversales;
- comportamiento offline;
- recuperación;
- sincronización;
- u otras condiciones

que afecten al flujo representado.

El `DA` deberá respetar las decisiones arquitectónicas vigentes sin anticipar su implementación.

### 14.7. Relación con `ADR`

Una decisión arquitectónica podrá justificar actividades, restricciones o recorridos representados posteriormente en un `DA`.

Cuando resulte necesario comprender el fundamento de dicha representación deberá mantenerse trazabilidad hacia el `ADR` correspondiente.

### 14.8. Relación con `DS`

Los documentos `DA` y `DS` podrán representar perspectivas complementarias del mismo comportamiento.

Como criterio general:

- `DA` representa flujo, actividades, decisiones, bifurcaciones, concurrencia y recorridos;
- `DS` representa participantes, mensajes, colaboración y orden temporal.

No deberán duplicarse literalmente.

Cuando una cuestión detectada en un `DA` dependa principalmente de comprender la colaboración entre participantes, deberá evaluarse en el `DS` correspondiente.

Cuando una cuestión detectada en un `DS` dependa principalmente de comprender decisiones y recorridos globales, podrá resultar útil un `DA`.

### 14.9. Relación entre documentos `DA`

Un comportamiento complejo podrá dividirse en varios documentos `DA` cuando ello mejore su comprensión.

Los diagramas resultantes deberán mantener:

- responsabilidades claras;
- alcance diferenciado;
- trazabilidad entre ellos cuando corresponda;
- y ausencia de duplicidad innecesaria.

No deberá fragmentarse un comportamiento sencillo únicamente para aumentar el número de documentos.

---

## 15. Correspondencia entre fuente canónica y materialización UML

### 15.1. Principio general

La semántica UML y los criterios canónicos de esta familia permanecen bajo este marco y `NOM-002`. Las instrucciones exclusivamente operativas para materializarlos en Visual Paradigm quedan gobernadas por `NOM-004 — Implementación del modelo UML en Visual Paradigm`.


Visual Paradigm 17 será la herramienta de modelado utilizada para mantener la representación UML de los diagramas de actividad del proyecto.

Cada documento `DA` deberá corresponderse con un diagrama identificable dentro del modelo cuando dicho diagrama haya sido creado.

La materialización mantenida en Visual Paradigm deberá permanecer coordinada con la fuente canónica.

El documento `DA` conservará la definición canónica, el contexto documental y la justificación del diagrama.

Visual Paradigm conservará su materialización UML; esa materialización no adquiere autoridad semántica independiente.

### 15.2. Nombre del diagrama

El nombre visible del diagrama en Visual Paradigm deberá permitir identificar de forma inequívoca el documento `DA` correspondiente.

Se utilizará como criterio general:

`DA-NNN — Título`

Por ejemplo:

`DA-001 — Cerrar sesión`

El identificador deberá conservarse aunque posteriormente cambie de forma no sustancial el título humano del diagrama.

No deberá utilizarse únicamente:

`Cerrar sesión`

si ello dificulta mantener una identificación ordenada y estable entre un número creciente de diagramas.

### 15.3. Reutilización de elementos del modelo

Cuando una partición, actor, clase, componente u otro elemento represente un elemento UML ya existente en el modelo, deberá reutilizarse dicho elemento siempre que represente realmente el mismo concepto.

No deberán crearse duplicados únicamente para utilizarlos dentro de un nuevo diagrama de actividad.

La creación de una nueva vista no deberá implicar la creación innecesaria de nuevos elementos conceptuales.

### 15.4. Elementos funcionales y conceptuales

Cuando un `DA` funcional necesite representar una responsabilidad que todavía no disponga de un elemento estructural definitivo en el modelo, deberá utilizarse una representación coherente con el nivel conceptual del diagrama.

Dicha representación no deberá interpretarse automáticamente como decisión de crear posteriormente:

- una clase;
- un servicio;
- una interfaz;
- un componente;
- ni otro elemento técnico concreto.

Cuando el diseño posterior asigne esa responsabilidad a elementos definitivos, el diagrama podrá evolucionar o podrá crearse una representación de diseño diferenciada.

### 15.5. Particiones

Las particiones deberán utilizarse únicamente cuando ayuden a comprender qué actor, responsabilidad, sistema o elemento realiza determinadas acciones.

No deberán añadirse particiones únicamente para reproducir la estructura de clases o paquetes del modelo.

Cuando una partición corresponda a un actor UML existente deberá reutilizarse el actor correspondiente.

Cuando represente una responsabilidad conceptual deberá quedar suficientemente claro que no constituye necesariamente una clase o componente definitivo.

### 15.6. Decisiones y guardas

Los nodos de decisión y sus guardas deberán mantenerse coherentes con las reglas y condiciones funcionales vigentes.

Las guardas deberán expresarse con lenguaje adecuado al nivel del diagrama.

En un `DA` funcional deberán evitarse expresiones técnicas o dependientes de implementación que todavía no hayan sido justificadas.

### 15.7. Bifurcaciones y sincronizaciones

Los nodos de bifurcación y sincronización deberán utilizarse conforme al significado UML correspondiente.

No deberán emplearse como recurso puramente gráfico para distribuir mejor las líneas del diagrama.

La concurrencia representada deberá corresponder a una necesidad real del comportamiento.

### 15.8. Notas y comentarios

Podrán utilizarse notas UML cuando aporten información necesaria para interpretar correctamente el diagrama.

Las notas no deberán utilizarse para trasladar al diagrama grandes cantidades de contenido que pertenecen al documento Markdown.

Cuando una explicación necesite:

- contexto;
- justificación;
- referencias documentales;
- discusión de alternativas;
- o información extensa,

deberá mantenerse preferentemente en el documento `DA`.

### 15.9. Paquetes y organización

Los diagramas `DA` deberán organizarse dentro del modelo de forma que puedan localizarse y mantenerse fácilmente.

En la organización vigente de Visual Paradigm 17, los Activity Diagram se agruparán bajo el paquete común:

`DiagramasActividad`

conforme a `NOM-002`.

No deberá crearse una jerarquía de paquetes diferente para cada diagrama cuando no exista una necesidad real.

La ubicación en `DiagramasActividad` no sustituye el identificador documental `DA-NNN`, no convierte el paquete en un módulo de implementación y no altera la responsabilidad funcional de cada diagrama.

### 15.10. Autoridad canónica y materialización

El documento `DA` y sus fuentes responsables conservan la autoridad sobre el significado funcional y UML del Activity Diagram: propósito, alcance, nivel, trazabilidad, actividades, decisiones, guardas, responsabilidades, convergencias, finales, Resultados y descripciones canónicas.

Visual Paradigm 17 mantiene una materialización editable de esas decisiones. El diagrama gráfico, las imágenes exportadas y el XMI son representaciones o evidencias de contraste y no constituyen fuentes canónicas independientes.

Cuando exista una discrepancia entre una materialización y la documentación canónica vigente, deberá determinarse primero la fuente responsable de la decisión. La corrección se realizará en esa fuente cuando proceda y después se propagará a las materializaciones afectadas; no se resolverá silenciosamente modificando únicamente el dibujo o el XMI.

### 15.11. XMI como evidencia estructural

El XMI podrá utilizarse como evidencia auxiliar para contrastar que la materialización conserva los elementos y relaciones definidos por la fuente canónica. No constituye una fuente funcional o UML independiente ni sustituye la revisión semántica o visual.

Las operaciones concretas de exportación, inspección, diagnóstico de serialización y comprobación mediante XMI pertenecen a `NOM-004` y, cuando sean específicas de un diagrama, a su guía de implementación.

Ante una discrepancia deberá determinarse primero la fuente responsable y distinguirse entre error canónico, error de materialización y particularidad de serialización antes de propagar cualquier corrección.

### 15.12. Construcción progresiva como criterio de materialización

La complejidad del Activity Diagram deberá poder materializarse progresivamente sin alterar su definición canónica. El documento `DA` conservará el propósito, nivel, responsabilidades, recorrido, decisiones, guardas, convergencias, ciclos, concurrencia cuando exista, excepciones, finales, Resultados, notas necesarias y `Documentation` canónica.

El orden concreto de creación de elementos, la construcción por bloques, las paradas de revisión, la revisión visual, los checkpoints y el contraste XMI pertenecen a la guía específica de implementación. La guía podrá organizar esos pasos para reducir errores y facilitar la reconstrucción, pero no podrá introducir ni eliminar decisiones UML o funcionales por conveniencia de la herramienta.

La construcción progresiva deberá respetar siempre:

* la autoridad de las fuentes responsables y del `DA` canónico;
* la conservación del significado de cada elemento;
* la ausencia de simplificaciones materiales que alteren recorridos o Resultados;
* la repetición controlada de la `Documentation` canónica cuando facilite la construcción;
* y la propagación de cualquier cambio semántico desde su fuente responsable hacia la guía y la materialización.

### 15.13. `Documentation` canónica y guía autocontenida

Los elementos UML relevantes deberán disponer de la `Documentation` canónica necesaria para expresar su significado. Esa descripción pertenece al documento `DA` y no a la herramienta utilizada para materializarla.

La guía específica de implementación deberá repetir de forma controlada, junto al paso material correspondiente y cuando resulte aplicable, el tipo UML, nombre, partición, `Documentation` canónica, entradas, salidas, guardas, convergencias, recomendaciones de disposición y comprobaciones necesarias. La repetición tiene finalidad operativa y no transfiere autoridad semántica a la guía ni a Visual Paradigm.

No deberá introducirse documentación artificial en elementos cuyo significado UML sea inequívoco y no requiera descripción adicional.

### 15.14. Revisión incremental de la materialización

Los diagramas suficientemente complejos podrán materializarse y revisarse por bloques funcionales para detectar tempranamente errores de construcción. La definición de esos bloques, los puntos de parada, las comprobaciones locales y el orden de revisión pertenecen a la guía específica de implementación.

La revisión incremental deberá comprobar que la materialización conserva las decisiones canónicas y no deberá utilizarse para introducir cambios funcionales o UML sin revisar primero la fuente responsable.

## 16. Estructura de los documentos DA

### 16.1. Principio general

Los documentos ordinarios de la familia `DA` deberán mantener una estructura suficientemente homogénea para facilitar:

- creación;
- revisión;
- comparación;
- trazabilidad;
- mantenimiento;
- y evolución.

La estructura común no deberá obligar a incluir apartados vacíos o artificiales cuando no resulten aplicables.

### 16.2. Cabecera documental

Todo documento `DA` deberá incluir la cabecera documental definida por las normas vigentes.

Deberá identificar, como mínimo cuando corresponda:

- documento;
- identificador;
- versión;
- estado;
- autor;
- fecha de creación;
- última revisión;
- descripción;
- documentos relacionados;
- dependencias;
- y palabras clave.

### 16.3. Información mínima específica

Además de la cabecera documental general, un documento `DA` deberá permitir identificar:

- título del diagrama;
- nivel de representación;
- propósito;
- fuente principal;
- fuentes relacionadas;
- actividades principales;
- decisiones relevantes;
- recorridos alternativos;
- excepciones e interrupciones;
- responsabilidades o particiones cuando existan;
- trazabilidad;
- correspondencia con la materialización UML;
- y estado del diagrama.

### 16.4. Estructura orientativa

Los documentos ordinarios `DA` podrán utilizar como estructura de referencia:

1. Propósito.
2. Identificación del diagrama.
3. Alcance.
4. Fuentes y trazabilidad.
5. Nivel de representación.
6. Actividades principales.
7. Decisiones y recorridos.
8. Particiones y responsabilidades.
9. Excepciones e interrupciones.
10. Decisiones de modelado.
11. Correspondencia con la materialización UML.
12. Correspondencia con el modelo.
13. Criterios de validación.
14. Cuestiones abiertas y estado.

Esta estructura será orientativa y podrá adaptarse cuando la naturaleza concreta del diagrama lo justifique.

No deberán eliminarse elementos necesarios para comprender o mantener correctamente el diagrama únicamente para conservar una numeración uniforme.

### 16.5. Identificación del diagrama

La sección de identificación deberá permitir conocer, como mínimo:

- identificador `DA`;
- nombre del diagrama;
- tipo UML;
- nivel de representación;
- elemento o comportamiento principal relacionado;
- y estado de creación en Visual Paradigm 17.

Podrá utilizarse una tabla para mantener esta información de forma uniforme.

### 16.6. Descripción textual del flujo

El documento `DA` no deberá convertirse en una duplicación textual completa del diagrama.

La descripción textual deberá utilizarse para:

* aclarar el recorrido;
* justificar decisiones;
* explicar guardas;
* identificar responsabilidades;
* describir interrupciones significativas;
* conservar Resultados funcionales;
* y facilitar la creación o revisión del diagrama.

No será necesario describir individualmente todos los `Control Flow` cuando su significado resulte evidente en la representación UML.

Esta regla no deberá interpretarse como autorización para omitir de la guía específica de implementación la información necesaria para crear correctamente los elementos del diagrama.

Deberá distinguirse entre:

**descripción funcional del diagrama**

y:

**guía específica de implementación**.

La primera evitará duplicidad innecesaria.

La segunda, físicamente separada del documento canónico, deberá proporcionar la información suficiente para construir y documentar la representación sin búsquedas repetitivas en otros apartados.

### 16.7. Correspondencia con el modelo

Cuando el diagrama haya sido incorporado a Visual Paradigm 17, el documento deberá permitir conocer que existe dicha representación.

Cuando todavía no haya sido creado, deberá indicarse expresamente.

El estado documental del archivo `DA` y la existencia material del diagrama en Visual Paradigm son aspectos relacionados pero diferentes.

Un documento podrá encontrarse en elaboración mientras se construye su diagrama correspondiente.

Cuando exista representación UML deberá mantenerse la siguiente cadena de autoridad y contraste:

`fuentes responsables → DA canónico → guía específica de implementación → Activity Diagram materializado → XMI / exportaciones como evidencias`

La materialización deberá permanecer trazable y coherente con la fuente canónica. El XMI y las exportaciones no constituirán fuentes funcionales o UML independientes.

### 16.8. Guía específica de implementación

La documentación de trabajo conserva las instrucciones específicas de construcción o reconstrucción en Visual Paradigm, separadas de la fuente canónica y de esta selección de entrega. Su repetición controlada de nombres, relaciones, guardas y Documentation sirve a la construcción y no adquiere autoridad semántica.

La fuente DA conserva toda la información UML necesaria para definir el diagrama. Una referencia auxiliar no sustituye el nombre funcional de un elemento; las conexiones deben identificar origen, destino y guarda cuando corresponda. Las guías de trabajo ofrecen esa información y la Documentation junto al paso pertinente, sin obligar a utilizar códigos como diccionario operativo.

Las instrucciones útiles permanecen en las fuentes de trabajo. Que una guía no forme parte del entregable no elimina decisiones, restricciones o descripciones canónicas necesarias para interpretar el diagrama.

---

### 16.9. Separación de responsabilidades con `NOM-004`

Permanecen bajo responsabilidad de `DA-000` y de cada `DA-*` la semántica de los Activity Diagram, la selección y significado de acciones, decisiones, guardas, convergencias, bifurcaciones, sincronizaciones, particiones, interrupciones, finales, Resultados, nombres y descripciones canónicas.

Quedan bajo `NOM-004` las reglas operativas transversales de Visual Paradigm. Las instrucciones concretas de materialización de cada diagrama se conservan en su guía específica de implementación.

El campo `Documentation` de Visual Paradigm materializa una descripción canónica; la descripción no se vuelve dependiente de herramienta por copiarse a dicho campo.

La revisión deberá distinguir expresamente:

* corrección funcional y UML del `DA`;
* correspondencia de la materialización con la fuente canónica;
* revisión visual;
* contraste estructural mediante XMI cuando se utilice;
* y ausencia de decisiones semánticas introducidas únicamente desde la herramienta.

---

## 17. Inventario de diagramas

### 17.1. Responsabilidad del `README.md`

El inventario navegable de la familia `DA` deberá mantenerse en:

`README.md`

dentro de la carpeta correspondiente a los diagramas de actividad.

`DA-000` no deberá convertirse en el inventario operativo de la familia.

### 17.2. Contenido del inventario

El inventario deberá permitir identificar de forma rápida, como mínimo:

- identificador;
- nombre del diagrama;
- elemento principal relacionado;
- descripción breve;
- estado;
- y enlace al documento.

Podrá utilizarse como estructura:

| ID | Diagrama | Elemento relacionado | Descripción breve | Estado | Documento |
|---|---|---|---|---|---|

### 17.3. Incorporación de nuevos diagramas

Cuando se cree un nuevo documento `DA`, deberá añadirse al inventario correspondiente.

La incorporación deberá realizarse sin necesidad de modificar `DA-000`, salvo que el nuevo diagrama revele una necesidad de cambiar el marco general de la familia.

### 17.4. Numeración

La numeración `DA-NNN` será propia de la familia.

No deberá depender de la numeración de:

- `CU`;
- `PRC`;
- `RF`;
- `ADR`;
- `DS`;
- ni ninguna otra familia.

Por tanto, la coincidencia numérica entre elementos de diferentes familias no implicará relación normativa.

La relación deberá mantenerse mediante trazabilidad explícita.

### 17.5. Orden del inventario

Como criterio general, el inventario deberá mantenerse ordenado por identificador `DA`.

Este orden permitirá localizar los diagramas de forma estable independientemente de cambios posteriores en sus títulos.

---

## 18. Evolución y mantenimiento

### 18.1. Evolución del comportamiento

Cuando cambie una fuente funcional o de diseño relacionada con un `DA`, deberá evaluarse si el diagrama continúa siendo válido.

No todo cambio documental obligará a modificar el diagrama.

Deberá actualizarse cuando el cambio afecte a elementos representados, como:

- actividades;
- decisiones;
- guardas;
- recorridos;
- bifurcaciones;
- sincronizaciones;
- responsabilidades;
- excepciones;
- interrupciones;
- o Resultados.

### 18.2. Cambio de nivel

Cuando un comportamiento pase de análisis funcional a diseño o implementación, deberá decidirse si:

- el documento existente puede evolucionar sin alterar su responsabilidad;
- debe crearse una nueva versión;
- o resulta más correcto crear otro documento `DA` para representar un nivel diferente.

No deberá transformarse silenciosamente un diagrama funcional consolidado en un diagrama técnico cuando ello elimine información útil o cambie sustancialmente su significado.

### 18.3. Cambios en responsabilidades

Cuando una responsabilidad conceptual sea asignada posteriormente a elementos de diseño concretos, deberá evaluarse la representación correspondiente.

No será obligatorio eliminar el diagrama funcional si continúa aportando valor.

El diagrama de diseño podrá coexistir con él cuando represente una perspectiva suficientemente diferenciada.

### 18.4. Cambios tecnológicos

La sustitución o incorporación de una tecnología no deberá obligar automáticamente a modificar un `DA` funcional.

Los diagramas técnicos sí deberán revisarse cuando el cambio afecte directamente a sus actividades, particiones o mecanismos representados.

### 18.5. Documentación anterior e histórica

La documentación correspondiente a versiones anteriores del proyecto podrá utilizarse como fuente de apoyo y contraste conforme a los criterios establecidos en este marco.

No deberá considerarse automáticamente vigente ni equivalente a la documentación activa.

Cuando aporte información potencialmente relevante deberá contrastarse con las fuentes responsables actuales antes de incorporarla al modelo activo.

Del mismo modo, los documentos `DA` que posteriormente sean sustituidos podrán conservarse como documentación histórica cuando resulte necesario mantener:

* trazabilidad;
* evolución del diseño;
* decisiones anteriores;
* experiencia de modelado;
* o capacidad de comparación.

Cuando un diagrama histórico sea sustituido por un `DA` activo deberá evitarse que ambos puedan interpretarse como fuentes equivalentes del diseño vigente.

La conservación histórica no otorgará vigencia funcional al documento sustituido.

### 18.6. Eliminación o sustitución

Cuando un diagrama deje de resultar válido deberá aplicarse el tratamiento documental establecido por las normas vigentes.

No deberá reutilizarse su identificador para representar un comportamiento diferente.

La trazabilidad histórica deberá conservarse cuando resulte necesaria.

La sustitución de un `DA` deberá provocar además la revisión de:

* enlaces;
* inventario de la familia;
* referencias documentales;
* diagramas relacionados;
* y demás artefactos cuya interpretación pueda depender del documento sustituido.

La existencia de una versión anterior conservada como referencia no deberá impedir localizar de forma inequívoca cuál es el documento activo vigente.

---

## 19. Criterios de calidad

Un documento `DA` y su diagrama asociado deberán considerarse de calidad suficiente cuando cumplan, según corresponda, los siguientes criterios:

1. existe una necesidad real que justifica el diagrama;
2. dispone de una fuente principal identificada;
3. las fuentes directas y contextuales relevantes están identificadas;
4. cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables;
5. su nivel de representación está declarado;
6. el nivel utilizado es coherente con la madurez de las fuentes;
7. las actividades tienen un significado claro;
8. la granularidad resulta coherente;
9. cada acción relevante dispone de la documentación necesaria para interpretar su significado;
10. la documentación requerida por un elemento se incorpora preferentemente durante su creación;
11. las decisiones representan condiciones reales del comportamiento;
12. las decisiones están justificadas por fuentes responsables;
13. las guardas expresan condiciones semánticas y comprensibles;
14. no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional;
15. las alternativas relevantes están representadas;
16. los `Merge Node` representan convergencia de alternativas;
17. los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real;
18. las convergencias se diferencian correctamente de las sincronizaciones;
19. la concurrencia no anticipa mecanismos técnicos de implementación;
20. las particiones aportan claridad sobre responsabilidades;
21. las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes;
22. los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto;
23. no se inventan actores, clases, servicios o componentes sin justificación;
24. las excepciones significativas están correctamente representadas;
25. las cancelaciones se diferencian de los fallos;
26. las interrupciones se diferencian de la finalización ordinaria;
27. los Resultados funcionales pueden derivarse del recorrido seguido;
28. un intento de actuación no se interpreta automáticamente como Resultado satisfactorio;
29. cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación;
30. los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado;
31. no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama;
32. la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente;
33. la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica;
34. los diagramas complejos se construyen y revisan progresivamente por bloques;
35. la revisión visual permite seguir los recorridos sin ambigüedades relevantes;
36. las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente;
37. el XMI se utiliza como comprobación estructural cuando aporta valor;
38. la revisión mediante XMI no sustituye la revisión visual;
39. la fuente canónica y el diagrama UML materializado representan el mismo comportamiento;
40. la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica;
41. el diagrama aporta claridad adicional respecto de la especificación textual;
42. su identificador y nombre permiten localizarlo de forma estable;
43. y el inventario de la familia refleja correctamente su existencia y estado.

Un diagrama visualmente completo no deberá considerarse correcto si contradice las fuentes funcionales, de dominio, arquitectónicas o de diseño vigentes.

Del mismo modo, un diagrama sencillo podrá considerarse suficiente cuando represente con claridad el comportamiento relevante sin introducir complejidad innecesaria.

La complejidad gráfica no constituye por sí misma un criterio de calidad.

La calidad deberá medirse principalmente por:

* corrección semántica;
* trazabilidad;
* claridad;
* mantenibilidad;
* correspondencia documental;
* y capacidad de revisión.

---

## 20. Estado del marco

### 20.1. Decisiones establecidas

Este marco establece como criterios generales de la familia `DA`:

* los diagramas de actividad deberán crearse únicamente cuando aporten valor;
* no existirá correspondencia obligatoria entre `CU`, `PRC` y `DA`;
* tampoco existirá transformación uno a uno obligatoria entre elementos de una fuente y elementos UML del Activity Diagram;
* la numeración `DA` será independiente;
* `DA-000` actuará como documento marco y no como inventario;
* el inventario corresponderá al `README.md`;
* los diagramas podrán pertenecer a nivel funcional o conceptual, de diseño o técnico;
* el nivel deberá identificarse expresamente;
* las actividades deberán mantener una granularidad coherente;
* las decisiones deberán representar condiciones reales y justificadas;
* las guardas deberán expresar condiciones semánticas y comprensibles;
* los identificadores auxiliares artificiales deberán evitarse cuando pueda utilizarse directamente el significado funcional;
* las convergencias deberán diferenciarse de las sincronizaciones;
* las bifurcaciones y sincronizaciones deberán utilizarse conforme a su significado UML;
* la concurrencia no deberá anticipar mecanismos técnicos;
* las particiones deberán utilizarse únicamente cuando aporten claridad sobre responsabilidades;
* las responsabilidades conceptuales no implicarán automáticamente clases o componentes;
* los actores y elementos UML existentes deberán reutilizarse cuando corresponda;
* las excepciones e interrupciones deberán derivarse de fuentes vigentes;
* la cancelación deberá mantenerse diferenciada del fallo cuando funcionalmente corresponda;
* un intento de actuación no deberá interpretarse automáticamente como Resultado satisfactorio;
* el estado efectivo deberá mantenerse diferenciado del intento, Resultado funcional, trazabilidad e incidencia cuando corresponda;
* los fallos transversales posteriores no deberán reinterpretar automáticamente el Resultado funcional alcanzado;
* la documentación anterior o histórica podrá utilizarse como fuente de apoyo y contraste, pero no constituirá autoridad funcional vigente ni justificará por sí sola la incorporación de elementos al modelo activo;
* los diagramas deberán construirse preferentemente de forma progresiva;
* los diagramas complejos deberán revisarse por bloques durante su construcción;
* los elementos UML relevantes deberán documentarse durante su creación;
* las guías de construcción deberán proporcionar junto a cada elemento la información y documentación necesarias para crearlo sin búsquedas documentales repetitivas;
* las notas UML deberán complementar y no sustituir el comportamiento estructural;
* la fuente canónica conservará significado, estructura UML, contexto y trazabilidad;
* las guías específicas de implementación conservarán los pasos de construcción y comprobación propios de la herramienta;
* el XMI y las exportaciones podrán utilizarse como mecanismos de contraste estructural y evidencia, sin convertirse en fuentes semánticas independientes;
* y toda materialización deberá mantenerse trazable a la fuente canónica correspondiente.

### 20.2. Validación práctica del marco

Los criterios del marco se aplican según el alcance y nivel de cada diagrama. Una solución particular no se convierte automáticamente en regla de familia. Sólo una necesidad transversal justificada modifica DA-000 o la norma responsable.

La selección documental no repite ni amplía los contrastes materiales realizados sobre otros diagramas. Cada comprobación deberá identificar fuente, versión, artefacto y límites propios.

---

### 20.3. Relación práctica con la familia `DS`

Activity Diagram y Sequence Diagram pueden representar perspectivas complementarias del mismo comportamiento, con evaluación independiente de su utilidad.

Como criterio consolidado:

`DA`

representa principalmente:

**flujo, actividades, decisiones, alternativas, ciclos, convergencias, concurrencia y Resultados**

mientras que:

`DS`

representa principalmente:

**participantes, responsabilidades dinámicas, mensajes, colaboración y orden temporal**.

La existencia de ambas representaciones no implica que:

* una partición deba convertirse en lifeline;
* una acción deba convertirse en mensaje;
* un `Decision Node` deba convertirse en Combined Fragment;
* un `Merge Node` deba disponer de equivalente explícito;
* ni una condición funcional deba convertirse en participante.

La relación deberá mantenerse mediante significado y trazabilidad, no mediante correspondencia gráfica obligatoria.

### 20.4. Revisión del marco

La elaboración y mantenimiento de los diagramas de la familia podrá revelar nuevas necesidades de ajuste en este documento.

Cualquier modificación deberá responder a una necesidad general de la familia y no únicamente a una particularidad de un diagrama concreto.

Las reglas específicas de un único `DA` deberán permanecer en dicho documento cuando no tengan valor transversal.

Antes de incorporar una nueva regla al marco deberá comprobarse que:

* puede aplicarse a más de un comportamiento;
* no introduce una decisión funcional que corresponda a otra fuente;
* no depende accidentalmente de una limitación concreta de Visual Paradigm;
* no convierte una solución gráfica particular en una regla general;
* y mejora la creación, comprensión, revisión o mantenimiento de los Activity Diagram.

### 20.5. Estado documental

DA-000 mantiene **1.1 — Consolidado**. Es un marco de familia, no un diagrama funcional ni un inventario de representaciones creadas. Los 43 criterios de §19 se aplican según alcance; su presencia no es un resultado de prueba ni acredita revisión material de todos los DA.

Las correcciones o ampliaciones mantienen la serie 1.x y se propagan por impacto real. Estado documental, existencia del diagrama, coherencia semántica, revisión visual, contraste XMI y ejecución de software son hechos distintos.



Fuentes y navegación del conjunto:

- [Índice de esta familia](README.md).
- [DS-000 — Marco complementario](../DS-diagramas-secuencia/DS-000-Marco-Diagramas-Secuencia.md).
- [CU-000 — Marco de casos de uso](../../05-casos-uso/CU-00-indices/CU-000-Marco-General-Casos-de-Uso.md).
- [NOM-001 — Nomenclatura documental](../../01-nomenclatura/NOM-001-Nomenclatura-Documental.md).
- [NOM-002 — Nomenclatura UML](../../01-nomenclatura/NOM-002-Nomenclatura-de-Diseno-y-UML.md).
- [ARQ-000 — Gobierno documental](../../00-gobierno/ARQ-000-Marco-Documentacion-Gobierno-Arquitectura.md).
- [Índice de diseño](../README.md).

---

