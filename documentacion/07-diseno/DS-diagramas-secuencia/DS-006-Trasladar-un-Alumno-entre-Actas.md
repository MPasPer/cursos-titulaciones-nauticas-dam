# DS-006 — Trasladar un Alumno entre Actas

[Imagen del diagrama](<../imagenes/diagramas-secuencia/DS-006 — Trasladar un Alumno entre Actas.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| ----------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Documento** | Trasladar un Alumno entre Actas |
| **Identificador** | `DS-006` |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-09-08 |
| **Última revisión** | 2026-09-09 |
| **Descripción** | Define la representación mediante Sequence Diagram de la colaboración temporal necesaria para trasladar un Alumno desde un Acta de origen hasta un Acta de destino diferente, conservando la participación histórica de origen, creando una nueva participación de destino y manteniendo la relación trazable entre ambas. |
| **Documentos relacionados** | `DS-000`, `CU-006`, `PRC-008`, `DA-005`, `RF-ALU-002`, `RN-ALU-004`, `RN-ALU-005` |
| **Dependencias** | Fuentes funcionales y conceptuales vigentes relativas al traslado de un Alumno entre Actas |
| **Palabras clave** | UML, secuencia, traslado, Alumno, Acta, AlumnoActa, AlumnoActaTraslado, antecedentes, reconocimiento, trazabilidad, Resultado |

---

## Índice

1. [Propósito](#1-propósito)
2. [Identificación del diagrama](#2-identificación-del-diagrama)
3. [Alcance](#3-alcance)
4. [Fuentes y trazabilidad](#4-fuentes-y-trazabilidad)
5. [Nivel de representación](#5-nivel-de-representación)
6. [Participantes](#6-participantes)
7. [Interacción principal](#7-interacción-principal)
8. [Alternativas y excepciones](#8-alternativas-y-excepciones)
9. [Decisiones de modelado](#9-decisiones-de-modelado)
10. [Planificación estructural del Sequence Diagram](#10-definición-canónica-para-la-reconstrucción)
11. [Relación con la implementación en Visual Paradigm 17](DS-006-Trasladar-un-Alumno-entre-Actas.md)
12. [Estado de la materialización](#12-estado-de-la-materialización)
13. [Correspondencia con el modelo](#13-correspondencia-con-el-modelo)
14. [Criterios de validación](#14-criterios-de-validación)
15. [Cuestiones abiertas y estado](#15-cuestiones-abiertas-y-estado)

---

## 1. Propósito

Definir la representación mediante Sequence Diagram de las interacciones conceptuales necesarias para materializar temporalmente:

`CU-006 — Trasladar un Alumno entre Actas`.

El diagrama deberá permitir comprender especialmente:

* cómo inicia el `Gestor` la solicitud de traslado;
* qué responsabilidad conceptual recibe y coordina el objetivo funcional;
* cómo se identifica suficientemente el Alumno y su participación de origen;
* cómo se identifica el Acta de destino;
* cómo se comprueba que origen y destino corresponden a Actas diferentes;
* cómo se determina que la actuación solicitada constituye realmente un traslado entre Actas;
* cómo se comprueban las condiciones y la autorización necesarias;
* cómo se mantiene conservado el `AlumnoActa` de origen;
* cómo se crea conceptualmente un nuevo `AlumnoActa` de destino;
* cómo se establece la relación histórica entre ambas participaciones mediante `AlumnoActaTraslado`;
* cómo se comprueba la coherencia entre origen y destino;
* cómo se identifican y evalúan temporalmente los antecedentes potencialmente aprovechables;
* cómo se utilizan, cuando resulte necesario, Resultados proporcionados por responsabilidades funcionales especializadas;
* cómo se tratan de forma diferenciada las consecuencias documentales, económicas y académicas;
* cómo se determina la efectividad del traslado;
* cómo se realiza posteriormente la comprobación de coherencia global;
* cómo se conserva la trazabilidad e histórico funcional;
* cómo se determina el Resultado del recorrido;
* y cómo conoce finalmente el `Gestor` si el traslado ha sido realizado o no realizado.

La finalidad específica de `DS-006` será mostrar:

**la colaboración temporal entre responsabilidades conceptuales necesaria para producir un traslado válido, individual, contextualizado y trazable del mismo Alumno entre dos Actas diferentes.**

`DS-006` no sustituirá a:

* `CU-006`, como fuente principal del objetivo funcional y de la interacción con el actor;
* `PRC-008`, como fuente del proceso funcional amplio;
* `DA-005`, como representación principal de actividades, decisiones, convergencias y recorridos;
* los requisitos funcionales relacionados;
* las reglas de negocio relacionadas;
* el modelo de dominio;
* la arquitectura;
* ni el futuro diseño técnico.

La correspondencia con estas fuentes deberá mantenerse por:

**significado funcional**

y no mediante transformaciones mecánicas del tipo:

`paso de CU → mensaje`

`Action de DA → mensaje`

`Decision Node → Combined Fragment`

`Merge Node → reply`

o:

`entidad de dominio → lifeline`.

---

### 1.1. Justificación del Sequence Diagram

La necesidad de:

`DS-006 — Trasladar un Alumno entre Actas`

ha sido evaluada de forma independiente conforme a:

`DS-000 — Marco de diagramas de secuencia`.

La evaluación concluye que:

**el Sequence Diagram resulta necesario.**

La justificación no deriva automáticamente de la existencia de:

* `CU-006`;
* `PRC-008`;
* ni `DA-005`.

El valor adicional del Sequence Diagram procede de la necesidad de comprender temporalmente:

* la colaboración entre varias responsabilidades conceptuales;
* el orden significativo de las interacciones;
* la producción secuencial de hechos funcionales distintos;
* la utilización condicionada de Resultados especializados;
* el tratamiento repetitivo de antecedentes;
* las alternativas que modifican la continuidad del recorrido;
* la diferencia temporal entre efectividad y comprobación global;
* la conservación posterior de trazabilidad;
* y la devolución del Resultado al actor.

En particular, resulta relevante conservar el orden:

`crear participación de destino`

→

`crear relación de traslado`

→

`tratar antecedentes y condiciones del destino`

→

`determinar efectividad`

→

`comprobar coherencia global`

→

`conservar trazabilidad`

→

`determinar Resultado`

→

`devolver Resultado al Gestor`.

Por tanto:

**evaluación independiente de DS = positiva**.

---

### 1.2. Valor diferencial respecto de DA-005

`DA-005`

representa principalmente:

* actividades;
* decisiones;
* alternativas;
* ciclos;
* convergencias;
* responsabilidades mediante particiones;
* y Resultados funcionales.

`DS-006`

deberá representar principalmente:

* participantes;
* mensajes;
* replies conceptuales cuando aporten claridad;
* orden temporal;
* colaboración;
* Combined Fragments;
* Interaction Operands;
* guardas;
* y activaciones cuando ayuden a comprender la responsabilidad temporal.

No existirá correspondencia obligatoria uno a uno entre los elementos de ambos diagramas.

En particular:

`Gestor | Sistema`

como particiones de `DA-005`

no determinan automáticamente las lifelines de `DS-006`.

Las responsabilidades internas que resulten necesarias deberán identificarse por el valor temporal que aporten a la interacción.

---

### 1.3. Invariante nuclear

Todo recorrido representado por `DS-006` deberá respetar el principio:

**el traslado conserva el AlumnoActa de origen, crea un nuevo AlumnoActa de destino y mantiene la relación histórica entre ambas participaciones mediante AlumnoActaTraslado.**

Por tanto, ninguna interacción deberá implicar conceptualmente:

* modificar el Acta del `AlumnoActa` de origen para convertirlo en destino;
* destruir la participación histórica;
* reutilizar la misma participación como si cambiara simplemente de Acta;
* copiar indiscriminadamente los hechos del origen;
* reconocer automáticamente antecedentes;
* considerar automáticamente válidos en destino los Documentos del origen;
* copiar automáticamente la situación académica;
* trasladar automáticamente consecuencias económicas históricas;
* ni utilizar `Auditoria` como sustituto del histórico funcional.

---

## 2. Identificación del diagrama

| Campo | Valor |
| ----------------------------------------- | ------------------------------------------------------------------------------ |
| **Documento** | `DS-006 — Trasladar un Alumno entre Actas` |
| **Tipo** | UML Sequence Diagram |
| **Nivel** | Conceptual o de análisis |
| **Actor principal** | `Gestor` |
| **Sujeto funcional afectado** | `Alumno` |
| **Requisito nuclear** | `RF-ALU-002 — Gestionar un traslado entre Actas conservando su trazabilidad` |
| **Reglas nucleares** | `RN-ALU-004`, `RN-ALU-005` |
| **Representación en Visual Paradigm 17** | Construida y estabilizada |
| **Contraste XMI** | Realizado satisfactoriamente |
| **Evaluación de necesidad** | Positiva |

---

### 2.1. Elemento funcional principal

La fuente funcional principal del Sequence Diagram será:

`CU-006 — Trasladar un Alumno entre Actas`.

El diagrama deberá mantener la perspectiva del objetivo perseguido por:

`Gestor`.

No deberá convertir el recorrido completo de `PRC-008` en una secuencia exhaustiva si existen partes que no aportan valor a la colaboración temporal propia del caso de uso.

---

### 2.2. Actor principal

El actor funcional principal es:

`Gestor`.

Su presencia como participante de la interacción estará justificada porque:

* inicia el objetivo;
* proporciona la información o contexto necesario para solicitar el traslado;
* y recibe finalmente el Resultado funcional correspondiente.

La condición de `Gestor` no implica:

* autorización universal;
* validez automática de la solicitud;
* capacidad para alterar reglas;
* ni capacidad para sustituir responsabilidades especializadas.

Deberán mantenerse diferenciados:

**actor funcional**

de:

**identidad de acceso**

y de:

**autorización efectiva para la actuación concreta**.

---

### 2.3. Alumno afectado

El:

`Alumno`

constituye el sujeto funcional afectado por el traslado.

No deberá convertirse automáticamente en lifeline porque:

* su participación cambie de contexto;
* existan antecedentes asociados;
* existan Documentos;
* existan consecuencias económicas;
* o resulte académicamente afectado.

La incorporación de una lifeline `Alumno` únicamente estaría justificada si una fuente responsable demostrara una interacción externa necesaria del propio Alumno dentro del objetivo de `CU-006`.

En el estado actual:

**Alumno = sujeto funcional, no participante externo universalmente necesario.**

---

### 2.4. Resultado funcional

El Resultado satisfactorio deberá expresar una situación en la que:

* el `AlumnoActa` de origen permanece conservado;
* existe un nuevo `AlumnoActa` de destino;
* ambas participaciones corresponden al mismo Alumno;
* corresponden a Actas diferentes;
* existe `AlumnoActaTraslado` relacionándolas;
* los antecedentes se han tratado conforme a sus condiciones reales;
* los Resultados especializados necesarios han sido utilizados;
* las consecuencias del destino permanecen diferenciadas de las del origen;
* el traslado ha podido determinarse efectivo;
* se ha comprobado posteriormente su coherencia global;
* se conserva trazabilidad suficiente;
* y el `Gestor` conoce el Resultado alcanzado.

El Resultado alternativo será:

`Traslado no realizado`.

Este Resultado no deberá interpretarse automáticamente como:

* error técnico;
* excepción de infraestructura;
* rollback;
* fallo de persistencia;
* ni incidencia.

---

### 2.5. Frontera con otros objetivos funcionales

`DS-006` deberá mantener diferenciados del traslado:

* incorporación ordinaria de un Alumno a un Acta;
* reconocimiento de antecedentes como objetivo independiente;
* acreditación mediante evidencia;
* gestión documental completa;
* gestión económica completa;
* determinación completa de la situación académica;
* cambio de titulación;
* Auditoria;
* comunicación independiente;
* y cualquier Desplazamiento físico o logístico.

Estos comportamientos podrán:

* proporcionar un Resultado;
* ser requeridos;
* condicionar el traslado;
* o resultar relacionados temporalmente

sin quedar absorbidos automáticamente dentro del Sequence Diagram.

---

## 3. Alcance

### 3.1. Incluido

`DS-006` deberá permitir representar temporalmente, con la granularidad necesaria:

1. inicio de la solicitud por el `Gestor`;
2. recepción y coordinación funcional del traslado;
3. identificación suficiente del Alumno y de la participación de origen;
4. identificación del Acta de destino;
5. comprobación del contexto necesario;
6. comprobación de que origen y destino corresponden a Actas diferentes;
7. determinación de la naturaleza funcional de la actuación;
8. determinación de la causa y circunstancias cuando corresponda;
9. comprobación de condiciones y autorización;
10. conservación funcional del `AlumnoActa` de origen;
11. creación conceptual del nuevo `AlumnoActa` de destino;
12. creación conceptual de `AlumnoActaTraslado`;
13. comprobación de coherencia entre origen y destino;
14. identificación de antecedentes potencialmente aprovechables;
15. evaluación individual de los antecedentes;
16. comprobación de validez;
17. comprobación de aplicabilidad;
18. reconocimiento cuando resulte necesario;
19. conservación del efecto y procedencia del antecedente;
20. repetición mientras existan antecedentes pendientes;
21. tratamiento documental adicional cuando resulte necesario;
22. evaluación del Resultado documental cuando constituya condición necesaria;
23. obtención del Resultado económico aplicable cuando existan consecuencias;
24. determinación de condiciones propias del contexto de destino;
25. obtención o utilización del Resultado relativo a la situación académica cuando corresponda;
26. determinación de efectividad del traslado;
27. comprobación posterior de coherencia global;
28. conservación de trazabilidad e histórico funcional;
29. determinación del Resultado realizado o no realizado;
30. y conocimiento del Resultado por el `Gestor`.

La representación temporal podrá condensar varios pasos cuando:

* correspondan a una misma responsabilidad;
* no exista una colaboración relevante que mostrar;
* y su separación no aporte valor al Sequence Diagram.

---

### 3.2. No incluido

`DS-006` no deberá desarrollar internamente y de forma completa:

* incorporación ordinaria de Alumnos;
* reconocimiento como proceso autónomo;
* acreditación completa mediante evidencia;
* validación documental completa;
* gestión económica;
* contabilidad;
* determinación completa de la situación académica;
* cambio de titulación;
* Auditoria;
* comunicaciones independientes;
* gestión de incidencias técnicas;
* autenticación;
* persistencia;
* transacciones;
* ni infraestructura.

Cuando alguno de estos ámbitos deba intervenir, `DS-006` deberá representar únicamente:

* la responsabilidad conceptual relevante;
* la solicitud o utilización del Resultado necesario;
* el Resultado devuelto cuando aporte claridad;
* y su efecto temporal sobre el traslado.

---

### 3.3. Límite respecto de implementación

El diagrama no deberá incorporar como participantes por mera anticipación:

* controladores;
* servicios;
* repositorios;
* tablas;
* base de datos;
* API;
* endpoints;
* middleware;
* DTO;
* eventos de framework;
* colas;
* componentes Laravel;
* componentes Android;
* componentes Java;
* ni elementos equivalentes.

Tampoco deberá utilizar mensajes como:

* `insert()`;
* `update()`;
* `save()`;
* `commit()`;
* `rollback()`;
* peticiones HTTP;
* consultas SQL;
* ni llamadas de métodos técnicas

salvo que una futura evolución documental lleve expresamente el Sequence Diagram a un nivel de diseño distinto.

---

### 3.4. Frontera con la creación de AlumnoActa

La creación de:

`AlumnoActa de destino`

forma parte del traslado.

No deberá reinterpretarse como si `DS-006` estuviera ejecutando el proceso completo de:

**incorporación ordinaria de un Alumno a un Acta**.

La secuencia deberá conservar el significado:

`crear nueva participación como consecuencia del traslado`.

---

### 3.5. Frontera con el reconocimiento

Un antecedente puede ser:

* identificado;
* válido;
* aplicable;
* y aun así necesitar reconocimiento.

Por tanto:

`antecedente aplicable`

no equivale automáticamente a:

`antecedente utilizable`.

Cuando se requiera reconocimiento, el Sequence Diagram podrá mostrar la colaboración con la responsabilidad conceptual correspondiente.

El Resultado del reconocimiento deberá mantenerse separado de:

`AlumnoActaTraslado`.

---

### 3.6. Frontera documental

La existencia de un Documento procedente del origen no implica automáticamente:

* vigencia;
* suficiencia;
* aplicabilidad;
* ni capacidad para acreditar una condición del destino.

Cuando sea necesario deberá utilizarse temporalmente el Resultado de la responsabilidad documental correspondiente.

`DS-006` no desarrollará el proceso documental completo.

---

### 3.7. Frontera económica

Un traslado puede:

* no producir consecuencias económicas;
* o producir alguna consecuencia que deba resolverse mediante el ámbito económico responsable.

La ausencia de consecuencias económicas constituye un recorrido ordinario válido.

Los hechos económicos del origen no deberán modificarse para simular el contexto de destino.

---

### 3.8. Frontera con la situación académica

La situación académica del:

`AlumnoActa de destino`

deberá determinarse conforme al contexto propio del destino cuando corresponda.

No deberá copiarse automáticamente la situación del origen.

Además:

`situación académica favorable`

no equivale a:

`traslado efectivo`

y:

`situación académica no favorable`

no equivale automáticamente a:

`traslado no realizado`.

---

### 3.9. Frontera con el cambio de titulación

Cuando la actuación corresponda realmente a:

`cambio de titulación`

no deberá continuar dentro de la secuencia propia del traslado entre Actas.

`AlumnoActaTraslado`

no deberá utilizarse para ocultar un comportamiento conceptualmente diferente.

---

### 3.10. Frontera con Auditoria

`Auditoria`

podrá conservar evidencia de acciones relevantes.

No sustituirá:

* `AlumnoActaTraslado`;
* motivo;
* Fechas;
* Estado cuando corresponda;
* antecedentes;
* reconocimientos;
* Documentos;
* consecuencias;
* ni demás información necesaria para reconstruir el histórico funcional.

---

### 3.11. Frontera con comunicación

El conocimiento ordinario del Resultado por:

`Gestor`

forma parte de la interacción actor-Sistema.

No deberá convertirse automáticamente en:

* `Notificacion`;
* correo;
* SMS;
* comunicación push;
* ni ejecución de un proceso independiente de comunicación.

Solo se incorporará una responsabilidad conceptual de comunicación si una fuente responsable justifica una comunicación adicional diferenciada.

---

## 4. Fuentes y trazabilidad

### 4.1. Fuente funcional principal

La fuente funcional principal de `DS-006` es:

`CU-006 — Trasladar un Alumno entre Actas`.

`CU-006` conserva la responsabilidad sobre:

* objetivo;
* actor principal;
* sujeto funcional;
* alcance;
* precondiciones;
* flujo principal;
* alternativas;
* postcondiciones;
* Resultados;
* requisitos relacionados;
* reglas relacionadas;
* procesos relacionados;
* conceptos;
* y criterios de aceptación.

`DS-006` no deberá redefinir estos elementos.

Su responsabilidad será representar temporalmente la colaboración necesaria para materializarlos.

---

### 4.2. Proceso principal

El proceso principal relacionado es:

`PRC-008 — Trasladar un Alumno entre Actas`.

`PRC-008` aporta especialmente:

* significado funcional del traslado;
* conservación del origen;
* creación del destino;
* creación de `AlumnoActaTraslado`;
* tratamiento de antecedentes;
* condiciones del destino;
* efectividad;
* comprobación global;
* y conservación del histórico funcional.

El Sequence Diagram no deberá reproducir todos los pasos del proceso cuando no correspondan a interacciones temporales relevantes.

---

### 4.3. Activity Diagram relacionado

La fuente gráfica complementaria principal es:

`DA-005 — Trasladar un Alumno entre Actas`.

`DA-005` aporta contraste sobre:

* actividades;
* decisiones;
* ciclo de antecedentes;
* tratamientos condicionados;
* Resultados;
* orden entre efectividad y coherencia global;
* y terminaciones.

La correspondencia deberá realizarse por significado.

No deberán trasladarse mecánicamente:

`Activity Partition → lifeline`

`Action → mensaje`

`Decision Node → Combined Fragment`

`Merge Node → reply`

`Control Flow → mensaje`

ni:

`Activity Final → mensaje final`.

---

### 4.4. Requisito nuclear

El requisito funcional nuclear es:

`RF-ALU-002 — Gestionar un traslado entre Actas conservando su trazabilidad`.

Deberá conservarse como referencia principal de capacidad funcional.

`DS-006` no redefinirá el requisito.

---

### 4.5. Reglas nucleares

Las reglas nucleares son:

`RN-ALU-004`

y:

`RN-ALU-005`.

Estas reglas sostienen conceptualmente:

* conservación de la participación de origen;
* creación diferenciada de la participación de destino;
* y mantenimiento de la relación histórica del traslado.

Las guardas y alternativas del Sequence Diagram deberán permanecer compatibles con estas reglas.

---

### 4.6. Requisitos y reglas complementarios

Podrán resultar aplicables los demás requisitos y reglas identificados por:

* `CU-006`;
* `PRC-008`;
* y las fuentes responsables de antecedentes, reconocimiento, documentación, economía, situación académica, autorización y trazabilidad.

Su aparición en `DS-006` deberá limitarse a aquello que afecte realmente a la interacción representada.

La simple existencia de un requisito o regla relacionada no obliga a:

* crear una lifeline;
* crear un mensaje;
* crear un Combined Fragment;
* ni añadir un operando.

---

### 4.7. Modelo de dominio

Los conceptos de dominio utilizados deberán conservar su significado vigente.

Resultan especialmente relevantes:

* `Alumno`;
* `Acta`;
* `AlumnoActa`;
* `AlumnoActaTraslado`;
* antecedente;
* Practica;
* Resultado;
* Requisito;
* Prerrequisito;
* Documento;
* Fecha;
* Estado;
* Normativa;
* Pago;
* `ObligacionEconomica`;
* `ApunteContable`;
* y `Auditoria`.

La presencia conceptual de estos elementos no implica que deban convertirse en participantes.

Una lifeline representa:

**una responsabilidad temporal dentro de la interacción**,

no una enumeración de entidades del dominio.

---

### 4.8. Marco de Sequence Diagrams

`DS-000 — Marco de diagramas de secuencia`

es la fuente normativa principal de la familia.

`DS-006` deberá respetar especialmente sus criterios relativos a:

* justificación del diagrama;
* nivel conceptual o de análisis;
* selección de participantes;
* mensajes;
* replies conceptuales;
* Combined Fragments;
* Interaction Operands;
* guardas;
* estructuras repetitivas;
* activaciones;
* notas UML;
* Documentation;
* construcción progresiva en Visual Paradigm 17;
* contraste mediante XMI;
* y mantenimiento de trazabilidad.

---

### 4.9. Jerarquía de responsabilidad documental

Cuando exista una aparente discrepancia deberá determinarse primero qué fuente posee la responsabilidad correspondiente.

Como criterio general:

`RN`

→ condiciones y restricciones de negocio;

`RF`

→ capacidades funcionales;

`PRC-008`

→ proceso funcional amplio;

`CU-006`

→ objetivo funcional perseguido por el actor;

`DA-005`

→ actividades, decisiones y recorridos;

`DS-006`

→ colaboración e interacción temporal;

`DOM`

→ significado conceptual;

`ARQ`

→ arquitectura;

y futuras fuentes de diseño

→ estructura técnica cuando corresponda.

`DS-006` no deberá resolver silenciosamente una contradicción modificando el significado funcional.

---

### 4.10. Trazabilidad mínima

La cadena principal de trazabilidad será:

`RN-ALU-004 / RN-ALU-005`

→

`RF-ALU-002`

→

`PRC-008`

→

`CU-006`

→

`DA-005`

→

`DS-006`.

Esta cadena no representa dependencia jerárquica simple entre documentos.

Representa una sucesión de perspectivas complementarias sobre el mismo ámbito funcional.

---

## 5. Nivel de representación

### 5.1. Nivel seleccionado

`DS-006` se elaborará en nivel:

**conceptual o de análisis**.

Este nivel resulta adecuado porque:

* el comportamiento funcional está suficientemente definido para analizar la interacción;
* todavía no existe una solución técnica definitiva que deba imponerse;
* resulta necesario delimitar responsabilidades conceptuales;
* debe comprenderse el orden temporal;
* existen alternativas y repetición funcional significativa;
* y el diagrama podrá servir posteriormente como apoyo para el diseño.

---

### 5.2. Qué representa este nivel

En este nivel podrán representarse:

* actor funcional;
* responsabilidades conceptuales;
* solicitudes;
* comprobaciones;
* decisiones;
* Resultados;
* colaboración;
* orden temporal;
* replies conceptuales;
* Combined Fragments;
* guardas;
* repetición;
* y trazabilidad.

Una lifeline podrá representar una responsabilidad conceptual aunque no exista actualmente:

* clase;
* interfaz;
* componente;
* servicio;
* módulo;
* controlador;
* ni otro elemento técnico con el mismo nombre.

---

### 5.3. Qué no representa este nivel

El Sequence Diagram no deberá definir todavía:

* clases de implementación;
* servicios definitivos;
* controladores;
* repositorios;
* adaptadores;
* API;
* endpoints;
* tablas;
* transacciones;
* mecanismos de persistencia;
* estructuras de framework;
* hilos;
* procesos de Sistema Operativo;
* ni protocolos de infraestructura.

Tampoco deberá inferirse que:

`mensaje conceptual`

equivale a:

`método futuro`.

---

### 5.4. Granularidad

La granularidad deberá permitir comprender:

* quién solicita;
* quién coordina;
* qué responsabilidades especializadas intervienen;
* qué Resultados intercambian;
* en qué orden;
* bajo qué condiciones;
* qué interacciones pueden repetirse;
* y cómo se alcanza el Resultado final.

No será necesario representar un mensaje distinto para cada frase o paso textual de:

* `CU-006`;
* `PRC-008`;
* o `DA-005`.

Deberán agruparse aquellos comportamientos internos que no aporten una interacción diferenciada.

---

### 5.5. Participantes conceptuales

La selección definitiva de participantes se realizará en §6.

Cada participante deberá cumplir al menos una función temporal identificable dentro de la interacción.

No deberá incorporarse una lifeline únicamente porque exista:

* una entidad;
* un concepto;
* un Resultado;
* una regla;
* un requisito;
* una tabla futura;
* o una Action equivalente en `DA-005`.

Especialmente:

`AlumnoActa`

y:

`AlumnoActaTraslado`

no deberán convertirse automáticamente en lifelines solo porque sean creados o relacionados durante el traslado.

Primero deberá determinarse qué:

**responsabilidad conceptual**

produce, mantiene o utiliza dichos hechos dentro de la interacción.

---

### 5.6. Independencia respecto del diseño futuro

Las lifelines que finalmente se definan podrán materializarse posteriormente mediante:

* una clase;
* varias clases;
* un servicio;
* varios servicios;
* un componente;
* varios componentes;
* o cualquier estructura técnica justificada.

La futura arquitectura podrá:

* agrupar responsabilidades;
* separarlas;
* renombrarlas;
* o distribuirlas de otro modo

sin invalidar automáticamente el significado conceptual de:

`DS-006`.

---

### 5.7. Orden temporal como responsabilidad propia del DS

`DS-006` deberá conservar especialmente el orden:

`solicitud`

→

`validación del contexto`

→

`preparación estructural del traslado`

→

`tratamiento de antecedentes`

→

`tratamientos condicionados del destino`

→

`determinación de efectividad`

→

`comprobación de coherencia global`

→

`trazabilidad`

→

`Resultado`.

Este orden no deberá reinterpretarse automáticamente como:

* transacción técnica;
* flujo de métodos;
* unidad de persistencia;
* ni secuencia de llamadas de implementación.

Representa:

**orden funcional de la colaboración conceptual**.

---

### 5.8. Resultado del nivel seleccionado

Con el nivel establecido, `DS-006` deberá poder responder:

* qué responsabilidades temporales participan;
* qué interacción inicia el `Gestor`;
* qué responsabilidad coordina el traslado;
* qué responsabilidades especializadas deben colaborar;
* qué Resultados devuelven;
* qué partes son alternativas;
* qué parte se repite para múltiples antecedentes;
* cómo se distingue un traslado realizado de uno no realizado;
* y cómo se mantiene la trazabilidad funcional

sin adoptar todavía ninguna solución técnica concreta.

---

## 6. Participantes

### 6.1. Criterio general de selección

Los participantes de:

`DS-006 — Trasladar un Alumno entre Actas`

deberán representar:

**responsabilidades temporales necesarias para comprender la colaboración funcional del traslado**.

No deberán seleccionarse mediante correspondencia mecánica con:

* entidades;
* clases futuras;
* tablas;
* Actions de `DA-005`;
* procesos completos relacionados;
* requisitos;
* reglas;
* ni conceptos que únicamente transporten información.

La selección deberá responder a la pregunta:

**¿Existe una responsabilidad diferenciada que intercambia información o Resultados con otra responsabilidad y cuya presencia aporta claridad temporal al Sequence Diagram?**

Conforme a este criterio, se propone para `DS-006` la siguiente estructura conceptual:

1. `Gestor`;
2. `Traslado entre Actas`;
3. `Autorización`;
4. `Reconocimiento de antecedentes`;
5. `Gestión documental`;
6. `Gestión económica`;
7. `Situación académica`;
8. `Trazabilidad`.

La selección mantiene:

* una responsabilidad coordinadora central;
* responsabilidades especializadas únicamente cuando aportan interacción diferenciada;
* ausencia de participantes puramente informativos;
* ausencia de entidades utilizadas como lifelines;
* y ausencia de componentes técnicos no definidos.

---

### 6.2. P01 — `Gestor`

**Tipo**

Actor UML.

**Responsabilidad**

Iniciar la solicitud funcional de traslado y conocer el Resultado finalmente alcanzado.

El:

`Gestor`

constituye el actor principal de:

`CU-006`.

Su interacción principal dentro de `DS-006` será:

`solicitar traslado`

y posteriormente:

`conocer Resultado`.

No deberá asumir temporalmente las responsabilidades internas de:

* comprobar reglas;
* determinar autorización efectiva;
* reconocer antecedentes;
* validar Documentos;
* determinar consecuencias económicas;
* determinar situación académica;
* conservar trazabilidad;
* ni decidir técnicamente cómo se materializan los hechos del traslado.

**Documentation canónica**

`Representa al actor funcional que inicia la solicitud de traslado de un Alumno entre Actas y recibe el Resultado finalmente alcanzado, sin implicar por sí mismo autorización universal ni responsabilidad sobre las decisiones internas necesarias para realizar el traslado.`

---

### 6.3. P02 — `Traslado entre Actas`

**Tipo**

Responsabilidad conceptual.

**Responsabilidad**

Coordinar temporalmente el objetivo funcional completo de trasladar un Alumno desde una participación de origen hasta una participación diferenciada de destino.

Será la responsabilidad central de:

`DS-006`.

Deberá coordinar, según corresponda:

* recepción de la solicitud;
* identificación suficiente del contexto;
* comprobación de que origen y destino corresponden a Actas diferentes;
* determinación de que la actuación constituye un traslado;
* determinación de causa y circunstancias relevantes;
* solicitud de autorización cuando resulte necesaria;
* conservación conceptual del `AlumnoActa` de origen;
* creación conceptual del nuevo `AlumnoActa` de destino;
* creación conceptual de `AlumnoActaTraslado`;
* comprobación de coherencia entre origen y destino;
* identificación y evaluación de antecedentes;
* utilización de Resultados especializados;
* determinación de condiciones del destino;
* determinación de efectividad;
* comprobación posterior de coherencia global;
* solicitud de conservación de trazabilidad;
* determinación del Resultado funcional;
* y devolución de dicho Resultado al `Gestor`.

Esta lifeline no representa:

* clase;
* servicio;
* controlador;
* caso de uso ejecutable;
* proceso BPMN;
* ni componente técnico.

Representa:

**la responsabilidad temporal coordinadora del traslado dentro del Sequence Diagram conceptual.**

**Documentation canónica**

`Representa la responsabilidad conceptual que coordina temporalmente el traslado de un Alumno entre dos Actas diferentes, conservando la participación de origen, creando la participación de destino, manteniendo su relación histórica y coordinando las responsabilidades especializadas necesarias hasta determinar el Resultado funcional.`

---

### 6.4. P03 — `Autorización`

**Tipo**

Responsabilidad conceptual.

**Responsabilidad**

Determinar, cuando corresponda, si existe autorización efectiva suficiente para continuar con la actuación concreta.

Su participación deberá mantenerse diferenciada de:

`Gestor`

porque:

**ser Gestor ≠ estar autorizado automáticamente para cualquier traslado**.

La responsabilidad podrá utilizar información relativa a:

* identidad funcional;
* contexto;
* actuación solicitada;
* ámbito;
* y demás condiciones justificadas por las fuentes responsables.

`DS-006` no deberá representar internamente:

* autenticación;
* credenciales;
* roles técnicos;
* middleware;
* tokens;
* permisos de framework;
* ni mecanismos concretos de control de acceso.

La interacción deberá limitarse conceptualmente a:

`solicitar comprobación de autorización`

→

`Resultado de autorización`.

Cuando la autorización no permita continuar, el recorrido podrá desembocar en:

`Traslado no realizado`.

**Documentation canónica**

`Representa la responsabilidad conceptual que determina, cuando resulte necesario, si existe autorización efectiva suficiente para realizar la actuación concreta de traslado, manteniendo diferenciadas la identidad funcional del Gestor y la autorización aplicable.`

---

### 6.5. P04 — `Reconocimiento de antecedentes`

**Tipo**

Responsabilidad conceptual.

**Responsabilidad**

Proporcionar el Resultado funcional necesario cuando un antecedente válido y aplicable necesite reconocimiento para producir efectos en el destino.

Su participación será:

**condicionada**.

No todo traslado requiere esta lifeline en todos sus recorridos.

Tampoco todo antecedente:

* existe;
* resulta válido;
* resulta aplicable;
* ni requiere reconocimiento.

La responsabilidad coordinadora:

`Traslado entre Actas`

podrá determinar:

* existencia de antecedentes;
* validez;
* aplicabilidad;
* y necesidad de reconocimiento

hasta el punto en que deba utilizarse el comportamiento especializado.

Cuando resulte necesario:

`Traslado entre Actas`

→ solicita el reconocimiento necesario

→ `Reconocimiento de antecedentes`

→ devuelve el Resultado correspondiente.

`Reconocimiento de antecedentes` no deberá:

* crear `AlumnoActaTraslado`;
* modificar el antecedente original;
* duplicar una Practica;
* crear automáticamente un nuevo Resultado académico;
* ni determinar toda la situación académica del destino.

**Documentation canónica**

`Representa la responsabilidad conceptual que proporciona el Resultado de reconocimiento cuando un antecedente válido y aplicable necesita ser reconocido para producir efectos en el contexto de destino, conservando su procedencia y sin modificar el antecedente original.`

---

### 6.6. P05 — `Gestión documental`

**Tipo**

Responsabilidad conceptual.

**Responsabilidad**

Proporcionar el Resultado funcional necesario cuando una condición del destino requiera comprobación, acreditación o validación documental adicional.

Su participación será:

**condicionada**.

No deberá intervenir únicamente porque exista un Documento en el origen.

La interacción estará justificada cuando deba determinarse si una condición documental o de evidencia resulta suficientemente satisfecha para continuar.

Conceptualmente podrá representarse:

`Traslado entre Actas`

→ solicita tratamiento documental aplicable

→ `Gestión documental`

→ devuelve Resultado documental.

El Resultado podrá permitir:

* continuar;
* o concluir que no puede continuarse con el traslado.

La responsabilidad no deberá interpretarse automáticamente como:

* repositorio documental;
* gestor de archivos;
* almacenamiento;
* firma electrónica;
* sistema de ficheros;
* servicio externo;
* ni tabla de Documentos.

**Documentation canónica**

`Representa la responsabilidad conceptual que proporciona el Resultado documental necesario para determinar si una condición de acreditación, evidencia, vigencia o suficiencia aplicable al contexto de destino se encuentra satisfecha, sin asumir que un Documento del origen continúe siendo automáticamente válido.`

---

### 6.7. P06 — `Gestión económica`

**Tipo**

Responsabilidad conceptual.

**Responsabilidad**

Proporcionar el Resultado funcional correspondiente cuando el traslado produzca consecuencias económicas que deban ser tratadas.

Su participación será:

**condicionada**.

La ausencia de consecuencias económicas no constituye error y no requiere interacción con esta lifeline.

Cuando existan consecuencias podrá representarse:

`Traslado entre Actas`

→ solicita tratamiento económico aplicable

→ `Gestión económica`

→ devuelve Resultado económico.

`DS-006` no deberá desarrollar internamente:

* Pago;
* devolución;
* compensación;
* diferencia;
* `ObligacionEconomica`;
* `ApunteContable`;
* contabilidad;
* ni persistencia económica.

Tampoco deberá modificar hechos económicos históricos del origen para adaptarlos al destino.

**Documentation canónica**

`Representa la responsabilidad conceptual que proporciona el Resultado económico aplicable cuando el traslado produce consecuencias económicas, manteniendo diferenciados los nuevos efectos del contexto de destino respecto de los hechos económicos históricos del origen.`

---

### 6.8. P07 — `Situación académica`

**Tipo**

Responsabilidad conceptual.

**Responsabilidad**

Proporcionar, cuando corresponda, el Resultado de la determinación de la situación académica propia del nuevo:

`AlumnoActa de destino`.

Su participación será:

**condicionada**.

La creación del nuevo `AlumnoActa` no implica que siempre deba representarse una interacción explícita con esta responsabilidad si el recorrido concreto no necesita determinar adicionalmente su situación académica.

Cuando resulte necesario podrá representarse:

`Traslado entre Actas`

→ solicita determinación de situación académica

→ `Situación académica`

→ devuelve Resultado de situación académica.

Esta responsabilidad no deberá:

* copiar la situación académica del origen;
* determinar la efectividad del traslado;
* determinar la coherencia global del traslado;
* reconocer antecedentes;
* ni sustituir a la responsabilidad coordinadora.

En particular:

`Resultado de situación académica`

≠

`Resultado del traslado`.

**Documentation canónica**

`Representa la responsabilidad conceptual que determina, cuando resulte necesario, la situación académica correspondiente al AlumnoActa de destino conforme a sus condiciones reales, sin copiar automáticamente la situación académica de la participación de origen ni determinar por sí misma la efectividad del traslado.`

---

### 6.9. P08 — `Trazabilidad`

**Tipo**

Responsabilidad conceptual.

**Responsabilidad**

Conservar la trazabilidad e histórico funcional suficiente una vez que el recorrido del traslado haya alcanzado las condiciones necesarias.

Su intervención deberá permitir conservar conceptualmente la relación entre:

* Alumno;
* `AlumnoActa` de origen;
* `AlumnoActa` de destino;
* Actas implicadas;
* `AlumnoActaTraslado`;
* motivo;
* Fechas;
* Estado cuando corresponda;
* antecedentes considerados;
* elementos aprovechados;
* reconocimientos;
* Documentos;
* consecuencias;
* y demás circunstancias funcionales relevantes.

La responsabilidad:

`Trazabilidad`

no deberá interpretarse como:

`Auditoria`.

Tampoco deberá determinar:

* validez del traslado;
* autorización;
* reconocimiento;
* consecuencias económicas;
* situación académica;
* ni Resultado final.

Su función será conservar suficientemente el histórico funcional producido por las responsabilidades correspondientes.

**Documentation canónica**

`Representa la responsabilidad conceptual que conserva la trazabilidad e histórico funcional necesarios para reconstruir el traslado realizado y sus circunstancias relevantes, sin sustituir dicho histórico mediante Auditoria ni alterar el Resultado funcional alcanzado.`

---

### 6.10. Ausencia de lifeline `Alumno`

No se incorpora:

`Alumno`

como participante.

El Alumno constituye:

**sujeto funcional afectado**.

No existe actualmente una interacción externa universalmente necesaria mediante la que el propio Alumno:

* solicite;
* autorice;
* responda;
* confirme;
* rechace;
* ni reciba obligatoriamente una comunicación

dentro del objetivo representado por:

`CU-006`.

La eventual aparición futura de dicha interacción obligaría a revisar esta decisión.

---

### 6.11. Ausencia de lifelines `Acta`, `AlumnoActa` y `AlumnoActaTraslado`

No se incorporan como participantes:

* `Acta`;
* `AlumnoActa`;
* `AlumnoActaTraslado`.

Estos conceptos son esenciales para el significado del traslado.

Sin embargo, dentro del nivel conceptual de `DS-006` representan:

* información;
* hechos funcionales;
* participaciones;
* relaciones;
* y contexto del dominio,

no responsabilidades temporales diferenciadas.

La creación conceptual de:

`AlumnoActa de destino`

y:

`AlumnoActaTraslado`

será expresada mediante mensajes o Resultados asociados a:

`Traslado entre Actas`.

Esto no implica que la propia responsabilidad coordinadora deba persistir técnicamente dichas entidades.

---

### 6.12. Ausencia de lifeline `Antecedente`

No se incorpora:

`Antecedente`

como participante.

El antecedente constituye información funcional sometida a:

* identificación;
* validez;
* aplicabilidad;
* reconocimiento cuando corresponda;
* utilización;
* y conservación de procedencia.

La repetición del tratamiento de antecedentes deberá representarse mediante estructura temporal:

`loop`

cuando resulte adecuada.

No mediante una lifeline independiente.

---

### 6.13. Ausencia de lifeline `Documento`

No se incorpora:

`Documento`

como participante.

El Documento constituye un concepto funcional utilizado por:

`Gestión documental`

cuando corresponda.

La interacción deberá mantenerse entre responsabilidades.

No entre:

`responsabilidad → entidad pasiva`.

---

### 6.14. Ausencia de lifeline `Resultado`

No se incorpora:

`Resultado`

como participante.

Los Resultados deberán representarse mediante:

* contenido de mensajes;
* replies conceptuales;
* condiciones;
* guardas;
* operandos;
* y, cuando resulte útil, notas UML.

No deberán convertirse en lifelines únicamente porque sean necesarios para decidir la continuidad.

---

### 6.15. Ausencia de lifeline `Auditoria`

No se incorpora:

`Auditoria`

como participante del recorrido principal.

La fuente funcional establece que:

**Auditoria no sustituye el histórico funcional**.

La responsabilidad utilizada por `DS-006` para esta finalidad será:

`Trazabilidad`.

La incorporación futura de una interacción específica de Auditoria solo estaría justificada si una fuente responsable exigiera representar temporalmente una actuación diferenciada que no pudiera quedar suficientemente expresada mediante la responsabilidad de trazabilidad.

---

### 6.16. Ausencia inicial de `Comunicación`

No se incorpora inicialmente una lifeline:

`Comunicación`.

El Resultado ordinario del traslado se devolverá directamente desde:

`Traslado entre Actas`

a:

`Gestor`.

Este intercambio representa:

**interacción ordinaria actor-Sistema**.

No representa por sí mismo:

* `Notificacion`;
* correo electrónico;
* SMS;
* push;
* comunicación independiente;
* ni ejecución de `PRC-014`.

La responsabilidad `Comunicación` únicamente deberá incorporarse si durante el análisis posterior aparece una comunicación adicional diferenciada y respaldada por una fuente funcional responsable.

---

### 6.17. Participantes técnicos excluidos

No deberán incorporarse en el nivel actual:

* interfaz gráfica;
* pantalla;
* formulario;
* cliente;
* servidor;
* API;
* endpoint;
* controlador;
* servicio de aplicación;
* repositorio;
* ORM;
* base de datos;
* tabla `alumno_acta`;
* tabla `alumno_acta_traslado`;
* gestor de transacciones;
* cola;
* middleware;
* framework;
* Laravel;
* Android;
* Java;
* ni cualquier otro elemento técnico no definido por una fuente responsable.

---

### 6.18. Inventario material de participantes

La selección conceptual definitivamente materializada en el Sequence Diagram queda formada por:

| Nº | Participante | Tipo | Responsabilidad principal | Participación |
| ----: | ---------------------------------- | ---------------------------- | ------------------------------------------------------------------- | ------------------------------------- |
| P01 | `Gestor` | Actor UML | Iniciar la solicitud y conocer el Resultado | Necesaria |
| P02 | `Traslado entre Actas` | Responsabilidad conceptual | Coordinar temporalmente el objetivo completo | Necesaria |
| P03 | `Autorización` | Responsabilidad conceptual | Determinar autorización efectiva cuando corresponda | Condicionada |
| P04 | `Reconocimiento de antecedentes` | Responsabilidad conceptual | Proporcionar Resultado de reconocimiento cuando resulte necesario | Condicionada |
| P05 | `Gestión documental` | Responsabilidad conceptual | Proporcionar Resultado documental aplicable | Condicionada |
| P06 | `Gestión económica` | Responsabilidad conceptual | Proporcionar Resultado económico aplicable | Condicionada |
| P07 | `Situación académica` | Responsabilidad conceptual | Determinar la situación académica del destino cuando corresponda | Condicionada |
| P08 | `Trazabilidad` | Responsabilidad conceptual | Conservar trazabilidad e histórico funcional | Necesaria en el recorrido realizado |

La construcción material y el contraste XMI final confirman:

**8 lifelines**.

No se ha identificado necesidad de añadir ni eliminar participantes.

La selección mantiene diferenciados:

* actor funcional;
* responsabilidad coordinadora;
* responsabilidades especializadas;
* sujeto funcional;
* entidades del dominio;
* y elementos técnicos de implementación.

No deberá añadirse o eliminarse una lifeline únicamente para mejorar visualmente la distribución del diagrama.

---

### 6.19. Orden definitivo izquierda → derecha

El orden material vigente es:

`Gestor`

→ `Traslado entre Actas`

→ `Autorización`

→ `Reconocimiento de antecedentes`

→ `Gestión documental`

→ `Gestión económica`

→ `Situación académica`

→ `Trazabilidad`.

Este orden conserva:

* actor a la izquierda;
* coordinación inmediatamente después;
* responsabilidades de comprobación y tratamiento intermedio en la zona central;
* y trazabilidad hacia la derecha como responsabilidad posterior al núcleo funcional.

El orden expresa:

**disposición de lectura**.

No expresa:

* dependencia arquitectónica;
* jerarquía;
* orden de implementación;
* composición;
* ni flujo obligatorio por todas las lifelines.

La revisión visual global ha confirmado que esta distribución resulta suficientemente clara y no requiere reorganización.

---

### 6.20. Validación del inventario definitivo

La construcción material y el contraste XMI permiten confirmar que:

1. cada lifeline realiza una interacción temporal diferenciada;
2. ninguna lifeline existe únicamente porque haya un concepto homónimo en el dominio;
3. las responsabilidades condicionadas participan únicamente en los operandos que corresponden;
4. el ciclo de antecedentes se representa sin crear participantes artificiales;
5. `Traslado entre Actas` conserva la coordinación sin absorber las responsabilidades especializadas;
6. las responsabilidades especializadas no reproducen internamente sus procesos completos;
7. `Trazabilidad` permanece diferenciada de `Auditoria`;
8. el Resultado final se devuelve directamente al `Gestor`;
9. no resulta necesaria una lifeline `Comunicación` para el Resultado ordinario;
10. no se han introducido elementos técnicos no justificados;
11. las ocho lifelines conservan Documentation;
12. `Gestor` permanece sin activación propia;
13. las siete responsabilidades conceptuales restantes mantienen las activaciones justificadas por su responsabilidad temporal;
14. la nota UML funcional se relaciona inequívocamente con la responsabilidad coordinadora;
15. y el XMI confirma materialmente la selección y estructura previstas.

Por tanto:

**el inventario de participantes queda estabilizado para la representación material actual de DS-006.**

Esta estabilización no implica todavía:

* revisión formal completada;
* Versión 1.0;
* ni estado Consolidado.

---

## 7. Interacción principal

### 7.1. Criterio general

La interacción principal de:

`DS-006 — Trasladar un Alumno entre Actas`

representará la colaboración temporal entre:

`Gestor`

→ `Traslado entre Actas`

→ responsabilidades conceptuales especializadas cuando correspondan

→ `Trazabilidad`

→ `Gestor`.

La secuencia no deberá interpretarse como una cadena rígida en la que:

* todas las lifelines deban participar;
* todas las interacciones deban ejecutarse siempre;
* cada paso textual del caso de uso deba convertirse en un mensaje;
* ni cada decisión de `DA-005` deba producir automáticamente un Combined Fragment.

La responsabilidad:

`Traslado entre Actas`

coordinará el recorrido.

Las demás responsabilidades participarán únicamente cuando exista una necesidad funcional suficientemente justificada.

---

### 7.2. Inicio de la interacción

El recorrido comienza mediante:

`Gestor`

→ `Traslado entre Actas`

con el mensaje conceptual:

`Solicitar traslado de Alumno entre Actas`.

El mensaje deberá proporcionar o permitir determinar suficientemente el contexto necesario para identificar:

* Alumno;
* participación de origen;
* Acta de origen;
* Acta de destino;
* y demás circunstancias necesarias para evaluar la solicitud.

No deberá interpretarse como:

* petición HTTP;
* envío de formulario;
* comando técnico;
* DTO;
* llamada de método;
* ni operación de persistencia.

Representa exclusivamente:

**la iniciación funcional del objetivo por el Gestor.**

---

### 7.3. M01 — Solicitud de traslado

**Origen**

`Gestor`

**Destino**

`Traslado entre Actas`

**Mensaje conceptual**

`Solicitar traslado de Alumno entre Actas`

**Significado**

Inicia la actuación mediante la que el Gestor persigue trasladar al mismo Alumno desde su participación en un Acta de origen hacia una participación diferenciada en otra Acta.

**Resultado esperado**

La responsabilidad coordinadora dispone del contexto inicial necesario para comenzar a evaluar la solicitud.

---

### 7.4. Identificación y comprobación inicial del contexto

Después de recibir la solicitud:

`Traslado entre Actas`

deberá determinar suficientemente:

* Alumno;
* `AlumnoActa` de origen;
* Acta de origen;
* Acta de destino;
* existencia del contexto necesario;
* diferencia entre las Actas;
* y naturaleza funcional de la actuación.

Estas actuaciones pertenecen a la propia responsabilidad coordinadora.

Por tanto, no justifican crear lifelines independientes para:

* Alumno;
* Acta;
* `AlumnoActa`;
* contexto;
* ni validación inicial.

Podrán representarse mediante uno o varios:

**self-messages conceptuales**

cuando ello aporte claridad temporal.

---

### 7.5. M02 — Identificar contexto del traslado

**Origen**

`Traslado entre Actas`

**Destino**

`Traslado entre Actas`

**Tipo conceptual**

Self-message.

**Mensaje**

`Identificar contexto del traslado`

**Significado**

Determina suficientemente el Alumno, la participación de origen y el Acta de destino necesarios para evaluar la solicitud.

No implica:

* consulta SQL;
* carga de entidades;
* búsqueda en repositorio;
* ni operación técnica de recuperación.

---

### 7.6. Comprobación de Actas diferentes

Una vez identificado el contexto deberá comprobarse:

`Acta de origen ≠ Acta de destino`.

Cuando ambas coincidan:

**la actuación no constituye un traslado entre Actas.**

No deberá:

* modificarse el origen;
* crearse un destino artificial;
* ni crearse `AlumnoActaTraslado`.

El recorrido deberá producir:

`Traslado no realizado`.

La comprobación podrá permanecer dentro de la responsabilidad:

`Traslado entre Actas`.

---

### 7.7. M03 — Determinar naturaleza funcional de la actuación

**Origen**

`Traslado entre Actas`

**Destino**

`Traslado entre Actas`

**Tipo conceptual**

Self-message.

**Mensaje**

`Determinar naturaleza funcional de la actuación`

**Significado**

Determina si la solicitud corresponde realmente a:

`traslado entre Actas`

o a otro comportamiento funcional.

Deberán distinguirse especialmente:

* traslado entre Actas;
* cambio de titulación;
* otra actuación;
* y actuación en la que origen y destino no resultan diferentes.

La clasificación no deberá crear artificialmente interacciones con otros procesos cuando el recorrido de `DS-006` deba simplemente finalizar.

---

### 7.8. Determinación de causa y circunstancias

Cuando la actuación haya sido identificada como un traslado válido para continuar deberá determinarse, cuando corresponda:

* causa;
* motivo;
* Fechas funcionales;
* Estado;
* observaciones;
* y demás circunstancias relevantes.

Estas circunstancias constituyen información funcional.

No justifican lifelines independientes.

Podrá utilizarse el self-message:

`Determinar causa y circunstancias del traslado`.

---

### 7.9. M04 — Determinar causa y circunstancias del traslado

**Origen**

`Traslado entre Actas`

**Destino**

`Traslado entre Actas`

**Tipo conceptual**

Self-message.

**Mensaje**

`Determinar causa y circunstancias del traslado`

**Significado**

Determina la información funcional necesaria para interpretar correctamente el traslado y conservar posteriormente su trazabilidad.

No implica que todos los traslados deban utilizar exactamente:

* la misma Fecha;
* el mismo Estado;
* el mismo Documento;
* ni las mismas circunstancias.

---

### 7.10. Autorización condicionada

Cuando la actuación requiera comprobar autorización efectiva deberá intervenir:

`Autorización`.

La interacción conceptual será:

`Traslado entre Actas`

→ `Autorización`

con el mensaje:

`Determinar autorización efectiva para el traslado`.

La responsabilidad devolverá:

`Resultado de autorización`.

La autorización deberá mantenerse diferenciada de:

* identidad del Gestor;
* existencia del Gestor;
* y validez estructural del traslado.

---

### 7.11. M05 — Determinar autorización efectiva

**Origen**

`Traslado entre Actas`

**Destino**

`Autorización`

**Mensaje conceptual**

`Determinar autorización efectiva para el traslado`

**Condición**

Solo cuando resulte necesaria.

**Significado**

Solicita determinar si el contexto y la actuación concreta disponen de autorización suficiente para continuar.

---

### 7.12. R05 — Resultado de autorización

**Origen**

`Autorización`

**Destino**

`Traslado entre Actas`

**Tipo**

Reply conceptual.

**Resultado**

`Resultado de autorización`

El Resultado deberá permitir distinguir suficientemente:

* autorización que permite continuar;
* autorización que no permite continuar.

No deberá introducirse aquí un catálogo técnico de:

* permisos;
* roles;
* códigos;
* errores;
* ni estados de autenticación.

Cuando no pueda continuarse:

`Traslado no realizado`.

---

### 7.13. Núcleo estructural del traslado

Una vez satisfechas las condiciones necesarias para continuar, la responsabilidad:

`Traslado entre Actas`

deberá conservar conceptualmente el núcleo funcional:

`conservar origen`

→

`crear destino`

→

`crear AlumnoActaTraslado`.

El orden resulta significativo.

No deberá representarse:

`crear destino`

sin conservar el significado histórico del origen.

Tampoco deberá representarse:

`AlumnoActaTraslado`

como sustituto de:

* `AlumnoActa` de destino;
* reconocimiento;
* Auditoria;
* ni modificación de la participación de origen.

---

### 7.14. M06 — Conservar AlumnoActa de origen

**Origen**

`Traslado entre Actas`

**Destino**

`Traslado entre Actas`

**Tipo conceptual**

Self-message.

**Mensaje**

`Conservar AlumnoActa de origen`

**Significado**

Mantiene la participación histórica del Alumno en el Acta de origen sin modificarla retroactivamente para convertirla en participación de destino.

---

### 7.15. M07 — Crear nuevo AlumnoActa de destino

**Origen**

`Traslado entre Actas`

**Destino**

`Traslado entre Actas`

**Tipo conceptual**

Self-message.

**Mensaje**

`Crear nuevo AlumnoActa de destino`

**Significado**

Establece una nueva participación académica del mismo Alumno en el Acta de destino como consecuencia del traslado.

No representa:

* incorporación ordinaria independiente;
* copia del `AlumnoActa` de origen;
* ni modificación del origen.

---

### 7.16. M08 — Crear AlumnoActaTraslado

**Origen**

`Traslado entre Actas`

**Destino**

`Traslado entre Actas`

**Tipo conceptual**

Self-message.

**Mensaje**

`Crear AlumnoActaTraslado`

**Significado**

Establece la relación histórica entre:

* `AlumnoActa` de origen;
* y `AlumnoActa` de destino.

Deberá permitir conservar las circunstancias relevantes cuando corresponda.

No equivale a:

`reconocimiento de antecedentes`.

---

### 7.17. M09 — Comprobar coherencia entre origen y destino

Después de crear la estructura conceptual del traslado deberá comprobarse su coherencia.

**Origen**

`Traslado entre Actas`

**Destino**

`Traslado entre Actas`

**Tipo conceptual**

Self-message.

**Mensaje**

`Comprobar coherencia entre origen y destino`

La comprobación deberá mantener al menos:

* mismo Alumno;
* participaciones diferentes;
* Actas diferentes;
* origen conservado;
* destino diferenciado;
* y relación histórica correcta.

Si la estructura no resulta coherente:

`Traslado no realizado`.

No deberá intentarse resolver la incoherencia mediante modificación retroactiva del origen.

---

### 7.18. Identificación de antecedentes

Una vez establecida una estructura coherente podrá determinarse si existen:

`antecedentes potencialmente aprovechables`.

La identificación de antecedentes permanecerá dentro de:

`Traslado entre Actas`.

No deberá utilizarse todavía:

`Reconocimiento de antecedentes`

simplemente para localizar antecedentes.

La responsabilidad especializada solo intervendrá cuando un antecedente:

1. resulte válido;
2. resulte aplicable;
3. y necesite reconocimiento para producir efectos.

---

### 7.19. M10 — Identificar antecedentes potencialmente aprovechables

**Origen**

`Traslado entre Actas`

**Destino**

`Traslado entre Actas`

**Tipo conceptual**

Self-message.

**Mensaje**

`Identificar antecedentes potencialmente aprovechables`

**Resultado conceptual**

Puede determinarse:

* que no existen antecedentes;
* o que existen uno o varios antecedentes que deben evaluarse individualmente.

La ausencia de antecedentes:

* no constituye error;
* no constituye excepción;
* y no impide automáticamente el traslado.

---

### 7.20. Repetición del tratamiento de antecedentes

Cuando existan varios antecedentes deberá utilizarse una estructura repetitiva conceptual.

La representación prevista será:

`loop`

con una condición funcional equivalente a:

`[quedan antecedentes por evaluar]`.

Cada iteración deberá representar:

* selección de un antecedente pendiente;
* comprobación de validez;
* comprobación de aplicabilidad;
* determinación de necesidad de reconocimiento;
* utilización del Resultado de reconocimiento cuando corresponda;
* y conservación del efecto y procedencia cuando el antecedente produzca realmente efectos.

No deberá interpretarse el `loop` como:

* bucle técnico;
* iteración de colección;
* sentencia `for`;
* `while`;
* algoritmo;
* ni mecanismo concreto de implementación.

Representa:

**repetición funcional del tratamiento individual de antecedentes.**

---

### 7.21. M11 — Seleccionar antecedente pendiente

**Origen**

`Traslado entre Actas`

**Destino**

`Traslado entre Actas`

**Tipo conceptual**

Self-message dentro del `loop`.

**Mensaje**

`Seleccionar antecedente pendiente`

El mensaje representa únicamente el comienzo de la evaluación individual de un antecedente todavía no tratado.

---

### 7.22. M12 — Comprobar validez y aplicabilidad del antecedente

**Origen**

`Traslado entre Actas`

**Destino**

`Traslado entre Actas`

**Tipo conceptual**

Self-message.

**Mensaje**

`Comprobar validez y aplicabilidad del antecedente`

Conceptualmente deberán mantenerse diferenciados:

`antecedente válido`

de:

`antecedente aplicable`.

Un antecedente no válido o no aplicable:

* no deberá producir efectos en destino;
* no deberá reconocerse implícitamente;
* y no deberá impedir necesariamente que se evalúen los demás antecedentes.

---

### 7.23. Reconocimiento condicionado del antecedente

Cuando un antecedente:

* sea válido;
* sea aplicable;
* y requiera reconocimiento,

intervendrá:

`Reconocimiento de antecedentes`.

La interacción será:

`Traslado entre Actas`

→ `Reconocimiento de antecedentes`

→ `Resultado de reconocimiento`.

No deberá reproducirse dentro de `DS-006` el proceso completo:

`PRC-005 — Reconocer antecedentes académicos`.

---

### 7.24. M13 — Obtener Resultado del reconocimiento

**Origen**

`Traslado entre Actas`

**Destino**

`Reconocimiento de antecedentes`

**Mensaje conceptual**

`Obtener Resultado del reconocimiento`

**Condición**

`[requiere reconocimiento]`.

**Significado**

Solicita el Resultado funcional necesario para determinar si el antecedente puede producir efectos en el contexto de destino.

---

### 7.25. R13 — Resultado del reconocimiento

**Origen**

`Reconocimiento de antecedentes`

**Destino**

`Traslado entre Actas`

**Tipo**

Reply conceptual.

**Resultado**

`Resultado del reconocimiento`

Deberá permitir distinguir suficientemente:

* reconocimiento que permite utilizar el antecedente;
* reconocimiento que no permite utilizarlo.

No deberá confundirse con:

* `AlumnoActaTraslado`;
* creación del destino;
* nuevo Resultado académico;
* ni modificación del antecedente original.

---

### 7.26. Conservación del efecto y procedencia

Cuando un antecedente pueda producir efectivamente un efecto en destino deberá conservarse:

* qué antecedente lo origina;
* cuál ha sido su tratamiento;
* si ha requerido reconocimiento;
* cuál ha sido el Resultado;
* y qué efecto produce realmente.

Podrá representarse mediante:

`Conservar efecto y procedencia del antecedente`.

Esta interacción permanecerá como responsabilidad interna de:

`Traslado entre Actas`

sin crear una lifeline independiente de:

`Procedencia`

o:

`Antecedente`.

---

### 7.27. M14 — Conservar efecto y procedencia del antecedente

**Origen**

`Traslado entre Actas`

**Destino**

`Traslado entre Actas`

**Tipo conceptual**

Self-message.

**Mensaje**

`Conservar efecto y procedencia del antecedente`

**Condición**

Solo cuando el antecedente produzca un efecto utilizable en destino.

El mensaje no implica:

* copiar el antecedente;
* modificarlo;
* duplicarlo;
* ni convertirlo en un hecho nuevo del mismo tipo.

---

### 7.28. Finalización del loop de antecedentes

Una vez tratado un antecedente deberá determinarse si:

`[quedan antecedentes por evaluar]`.

Cuando queden antecedentes:

**se inicia una nueva iteración**.

Cuando no queden:

**continúa el recorrido del traslado**.

La terminación del `loop` no deberá interpretarse como:

* reconocimiento global de todos los antecedentes;
* utilización de todos ellos;
* ni existencia obligatoria de algún antecedente aprovechado.

---

### 7.29. Tratamiento documental condicionado

Después del tratamiento de antecedentes podrá resultar necesario obtener un:

`Resultado documental aplicable`.

La responsabilidad:

`Gestión documental`

participará únicamente cuando exista una condición documental o de evidencia que deba evaluarse específicamente.

La interacción conceptual será:

`Traslado entre Actas`

→ `Gestión documental`

→ `Resultado documental`.

---

### 7.30. M15 — Obtener Resultado documental aplicable

**Origen**

`Traslado entre Actas`

**Destino**

`Gestión documental`

**Mensaje conceptual**

`Obtener Resultado documental aplicable`

**Condición**

`[requiere tratamiento documental]`.

**Significado**

Solicita el Resultado necesario para determinar si una condición documental, de vigencia, suficiencia o evidencia puede considerarse satisfecha en el contexto de destino.

---

### 7.31. R15 — Resultado documental aplicable

**Origen**

`Gestión documental`

**Destino**

`Traslado entre Actas`

**Tipo**

Reply conceptual.

**Resultado**

`Resultado documental aplicable`

El Resultado deberá permitir determinar si:

* la condición documental permite continuar;
* o no permite continuar.

Cuando no permita continuar:

`Traslado no realizado`.

No deberá interpretarse automáticamente como:

* error del Documento;
* fallo técnico;
* ni incidencia.

---

### 7.32. Consecuencias económicas condicionadas

Cuando el traslado produzca consecuencias económicas deberá intervenir:

`Gestión económica`.

La ausencia de consecuencias económicas permitirá continuar sin interacción con dicha lifeline.

Cuando existan:

`Traslado entre Actas`

→ `Gestión económica`

→ `Resultado económico aplicable`.

El Sequence Diagram no deberá desarrollar el proceso económico interno.

---

### 7.33. M16 — Obtener Resultado económico aplicable

**Origen**

`Traslado entre Actas`

**Destino**

`Gestión económica`

**Mensaje conceptual**

`Obtener Resultado económico aplicable`

**Condición**

`[con consecuencias económicas]`.

**Significado**

Solicita el tratamiento funcional de las consecuencias económicas derivadas del nuevo contexto.

---

### 7.34. R16 — Resultado económico aplicable

**Origen**

`Gestión económica`

**Destino**

`Traslado entre Actas`

**Tipo**

Reply conceptual.

**Resultado**

`Resultado económico aplicable`

El Resultado representa el efecto funcional determinado por el ámbito económico.

No implica que `DS-006` deba representar:

* Pago;
* devolución;
* compensación;
* contabilidad;
* ni `ApunteContable`.

---

### 7.35. Condiciones del contexto de destino

Una vez tratados los antecedentes y consecuencias condicionadas deberá determinarse el contexto funcional propio del:

`AlumnoActa de destino`.

Podrá utilizarse el self-message:

`Determinar condiciones aplicables al AlumnoActa de destino`.

Esta responsabilidad permanece en:

`Traslado entre Actas`.

La determinación no deberá copiar automáticamente las condiciones del origen.

---

### 7.36. M17 — Determinar condiciones aplicables al AlumnoActa de destino

**Origen**

`Traslado entre Actas`

**Destino**

`Traslado entre Actas`

**Tipo conceptual**

Self-message.

**Mensaje**

`Determinar condiciones aplicables al AlumnoActa de destino`

**Significado**

Establece qué condiciones funcionales deben considerarse realmente en el nuevo contexto antes de determinar, cuando corresponda, su situación académica.

---

### 7.37. Situación académica condicionada

Cuando resulte necesario deberá intervenir:

`Situación académica`.

La interacción será:

`Traslado entre Actas`

→ `Situación académica`

→ `Resultado de situación académica del destino`.

No deberá desarrollarse dentro de `DS-006` el proceso completo de:

`PRC-007`.

---

### 7.38. M18 — Obtener Resultado de situación académica del destino

**Origen**

`Traslado entre Actas`

**Destino**

`Situación académica`

**Mensaje conceptual**

`Obtener Resultado de situación académica del destino`

**Condición**

`[debe determinarse]`.

---

### 7.39. R18 — Resultado de situación académica del destino

**Origen**

`Situación académica`

**Destino**

`Traslado entre Actas`

**Tipo**

Reply conceptual.

**Resultado**

`Resultado de situación académica del destino`

Este Resultado deberá permanecer diferenciado de:

`Resultado del traslado`.

Una situación académica no favorable no implica automáticamente:

`Traslado no realizado`.

---

### 7.40. Determinación de efectividad

Después de completar los tratamientos funcionales necesarios deberá determinarse:

`efectividad del traslado`.

La responsabilidad corresponde a:

`Traslado entre Actas`.

Podrá representarse mediante:

`Determinar efectividad del traslado`.

Este punto debe conservar expresamente el orden vigente:

**efectividad antes de coherencia global**.

---

### 7.41. M19 — Determinar efectividad del traslado

**Origen**

`Traslado entre Actas`

**Destino**

`Traslado entre Actas`

**Tipo conceptual**

Self-message.

**Mensaje**

`Determinar efectividad del traslado`

El Resultado conceptual permitirá distinguir:

* `[realizado]`;
* `[no realizado]`.

Cuando resulte:

`[no realizado]`

el recorrido deberá producir finalmente:

`Traslado no realizado`.

Cuando resulte:

`[realizado]`

todavía deberá comprobarse:

**coherencia global**.

---

### 7.42. Comprobación global posterior

La determinación:

`[realizado]`

no concluye todavía el recorrido.

Después deberá ejecutarse:

`Comprobar coherencia global del traslado`.

La comprobación considerará conjuntamente, cuando corresponda:

* Alumno;
* origen;
* destino;
* Actas;
* `AlumnoActaTraslado`;
* Fechas;
* motivo;
* Estado;
* antecedentes;
* elementos aprovechados;
* reconocimientos;
* Documentos;
* consecuencias económicas;
* situación académica;
* y demás circunstancias relevantes.

---

### 7.43. M20 — Comprobar coherencia global del traslado

**Origen**

`Traslado entre Actas`

**Destino**

`Traslado entre Actas`

**Tipo conceptual**

Self-message.

**Mensaje**

`Comprobar coherencia global del traslado`

El Resultado permitirá distinguir:

* `[coherente]`;
* `[no coherente]`.

Cuando resulte:

`[no coherente]`

el recorrido deberá finalizar como:

`Traslado no realizado`.

Cuando resulte:

`[coherente]`

podrá conservarse la trazabilidad del traslado realizado.

---

### 7.44. Conservación de trazabilidad

Solo después del recorrido que permite considerar el traslado:

* efectivo;
* y globalmente coherente

deberá solicitarse a:

`Trazabilidad`

la conservación del histórico funcional correspondiente.

La interacción será:

`Traslado entre Actas`

→ `Trazabilidad`

con el mensaje:

`Conservar trazabilidad e histórico funcional`.

---

### 7.45. M21 — Conservar trazabilidad e histórico funcional

**Origen**

`Traslado entre Actas`

**Destino**

`Trazabilidad`

**Mensaje conceptual**

`Conservar trazabilidad e histórico funcional`

**Significado**

Solicita conservar suficiente información funcional para reconstruir el traslado y sus circunstancias relevantes.

No representa:

* auditoría técnica;
* log;
* registro de aplicación;
* ni persistencia concreta.

---

### 7.46. R21 — Trazabilidad conservada

Podrá utilizarse un reply conceptual:

`Trazabilidad conservada`

solo si durante la construcción aporta claridad respecto de la finalización de la responsabilidad temporal de:

`Trazabilidad`.

No deberá incorporarse obligatoriamente si el mensaje de solicitud y la activación correspondiente permiten comprender suficientemente la interacción.

Por tanto:

**reply R21 = inicialmente opcional**.

---

### 7.47. Determinación del Resultado realizado

Una vez conservada la trazabilidad necesaria:

`Traslado entre Actas`

podrá determinar:

`Resultado de traslado realizado`.

Este Resultado deberá mantenerse diferenciado del:

`Resultado de situación académica`.

También deberá mantenerse separado de:

* Resultado documental;
* Resultado económico;
* Resultado de autorización;
* y Resultado de reconocimiento.

---

### 7.48. M22 — Determinar Resultado de traslado realizado

**Origen**

`Traslado entre Actas`

**Destino**

`Traslado entre Actas`

**Tipo conceptual**

Self-message.

**Mensaje**

`Determinar Resultado de traslado realizado`

**Significado**

Establece el Resultado funcional satisfactorio una vez completado el recorrido necesario del traslado.

---

### 7.49. Resultado realizado para el Gestor

El recorrido satisfactorio finalizará temporalmente mediante:

`Traslado entre Actas`

→ `Gestor`

con un reply o mensaje de Resultado conceptual equivalente a:

`Resultado de traslado realizado`.

El intercambio representa:

**conocimiento ordinario del Resultado por el actor**.

No representa:

* `Notificacion`;
* comunicación independiente;
* correo;
* SMS;
* ni proceso de comunicación.

---

### 7.50. R22 — Resultado de traslado realizado

**Origen**

`Traslado entre Actas`

**Destino**

`Gestor`

**Tipo**

Reply conceptual.

**Resultado**

`Resultado de traslado realizado`

El Resultado permite al Gestor conocer que el objetivo ha producido un traslado efectivo, coherente y trazable.

---

### 7.51. Resultado de traslado no realizado

Las ramas en las que no pueda completarse correctamente el traslado deberán producir:

`Traslado no realizado`.

Entre ellas podrán encontrarse:

* contexto insuficiente;
* origen y destino coincidentes;
* actuación que no constituye traslado;
* cambio de titulación;
* condiciones que no permiten continuar;
* autorización insuficiente;
* incoherencia entre origen y destino;
* Resultado documental que no permite continuar;
* traslado no efectivo;
* o incoherencia global.

Estas causas deberán conservarse diferenciadas conceptualmente.

Sin embargo, dentro del alcance de `DS-006` comparten:

**Resultado de traslado no realizado**.

---

### 7.52. M23 — Determinar Resultado de traslado no realizado

Cuando un recorrido alcance una condición que impida completar el traslado, la responsabilidad:

`Traslado entre Actas`

deberá determinar conceptualmente:

`Resultado de traslado no realizado`.

La interacción no implica automáticamente:

* rollback;
* restauración técnica;
* eliminación de datos;
* compensación;
* excepción;
* incidencia;
* ni fallo de infraestructura.

---

### 7.53. R23 — Resultado de traslado no realizado

**Origen**

`Traslado entre Actas`

**Destino**

`Gestor`

**Tipo**

Reply conceptual.

**Resultado**

`Resultado de traslado no realizado`

El Resultado permitirá al Gestor conocer que la solicitud no ha producido un traslado correctamente completado dentro del alcance funcional del caso.

No deberá convertirse por sí mismo en una comunicación independiente.

---

### 7.54. Ausencia de Resultado indeterminado

La interacción principal no introduce actualmente un tercer Resultado:

`indeterminado`.

Los Resultados funcionales del recorrido serán:

* `Traslado realizado`;
* `Traslado no realizado`.

La existencia de comprobaciones intermedias o responsabilidades condicionadas no justifica crear un tercer Resultado final sin una fuente funcional que lo establezca.

---

### 7.55. Resumen temporal del recorrido satisfactorio

El recorrido satisfactorio puede expresarse conceptualmente como:

`Gestor`

→ `Traslado entre Actas`

`Solicitar traslado de Alumno entre Actas`

→

`Identificar contexto del traslado`

→

`Determinar naturaleza funcional de la actuación`

→

`Determinar causa y circunstancias del traslado`

→

cuando corresponda:

`Autorización`

→

`Conservar AlumnoActa de origen`

→

`Crear nuevo AlumnoActa de destino`

→

`Crear AlumnoActaTraslado`

→

`Comprobar coherencia entre origen y destino`

→

`Identificar antecedentes potencialmente aprovechables`

→

`loop [quedan antecedentes por evaluar]`

→

evaluar antecedente

→

cuando corresponda:

`Reconocimiento de antecedentes`

→

conservar efecto y procedencia

→

fin del `loop`

→

cuando corresponda:

`Gestión documental`

→

cuando corresponda:

`Gestión económica`

→

`Determinar condiciones aplicables al AlumnoActa de destino`

→

cuando corresponda:

`Situación académica`

→

`Determinar efectividad del traslado`

→

`[realizado]`

→

`Comprobar coherencia global del traslado`

→

`[coherente]`

→

`Trazabilidad`

→

`Determinar Resultado de traslado realizado`

→

`Gestor`.

Este resumen deberá utilizarse como:

**referencia funcional para planificar la estructura temporal**.

No deberá utilizarse todavía como una orden automática para crear mensajes en Visual Paradigm.

---

### 7.56. Inventario funcional estabilizado de mensajes y replies

La interacción material construida mantiene los siguientes mensajes y replies conceptuales como inventario funcional de referencia:

| ID | Origen | Destino | Mensaje / Resultado | Tipo |
| ----- | ---------------------------------- | ---------------------------------- | -------------------------------------------------------------- | --------------------------- |
| M01 | `Gestor` | `Traslado entre Actas` | `Solicitar traslado de Alumno entre Actas` | Mensaje |
| M02 | `Traslado entre Actas` | `Traslado entre Actas` | `Identificar contexto del traslado` | Self-message |
| M03 | `Traslado entre Actas` | `Traslado entre Actas` | `Determinar naturaleza funcional de la actuación` | Self-message |
| M04 | `Traslado entre Actas` | `Traslado entre Actas` | `Determinar causa y circunstancias del traslado` | Self-message |
| M05 | `Traslado entre Actas` | `Autorización` | `Determinar autorización efectiva para el traslado` | Mensaje condicionado |
| R05 | `Autorización` | `Traslado entre Actas` | `Resultado de autorización` | Reply conceptual |
| M06 | `Traslado entre Actas` | `Traslado entre Actas` | `Conservar AlumnoActa de origen` | Self-message |
| M07 | `Traslado entre Actas` | `Traslado entre Actas` | `Crear nuevo AlumnoActa de destino` | Self-message |
| M08 | `Traslado entre Actas` | `Traslado entre Actas` | `Crear AlumnoActaTraslado` | Self-message |
| M09 | `Traslado entre Actas` | `Traslado entre Actas` | `Comprobar coherencia entre origen y destino` | Self-message |
| M10 | `Traslado entre Actas` | `Traslado entre Actas` | `Identificar antecedentes potencialmente aprovechables` | Self-message |
| M11 | `Traslado entre Actas` | `Traslado entre Actas` | `Seleccionar antecedente pendiente` | Self-message |
| M12 | `Traslado entre Actas` | `Traslado entre Actas` | `Comprobar validez y aplicabilidad del antecedente` | Self-message |
| M13 | `Traslado entre Actas` | `Reconocimiento de antecedentes` | `Obtener Resultado del reconocimiento` | Mensaje condicionado |
| R13 | `Reconocimiento de antecedentes` | `Traslado entre Actas` | `Resultado del reconocimiento` | Reply conceptual |
| M14 | `Traslado entre Actas` | `Traslado entre Actas` | `Conservar efecto y procedencia del antecedente` | Self-message condicionado |
| M15 | `Traslado entre Actas` | `Gestión documental` | `Obtener Resultado documental aplicable` | Mensaje condicionado |
| R15 | `Gestión documental` | `Traslado entre Actas` | `Resultado documental aplicable` | Reply conceptual |
| M16 | `Traslado entre Actas` | `Gestión económica` | `Obtener Resultado económico aplicable` | Mensaje condicionado |
| R16 | `Gestión económica` | `Traslado entre Actas` | `Resultado económico aplicable` | Reply conceptual |
| M17 | `Traslado entre Actas` | `Traslado entre Actas` | `Determinar condiciones aplicables al AlumnoActa de destino` | Self-message |
| M18 | `Traslado entre Actas` | `Situación académica` | `Obtener Resultado de situación académica del destino` | Mensaje condicionado |
| R18 | `Situación académica` | `Traslado entre Actas` | `Resultado de situación académica del destino` | Reply conceptual |
| M19 | `Traslado entre Actas` | `Traslado entre Actas` | `Determinar efectividad del traslado` | Self-message |
| M20 | `Traslado entre Actas` | `Traslado entre Actas` | `Comprobar coherencia global del traslado` | Self-message |
| M21 | `Traslado entre Actas` | `Trazabilidad` | `Conservar trazabilidad e histórico funcional` | Mensaje |
| R21 | `Trazabilidad` | `Traslado entre Actas` | `Trazabilidad conservada` | Reply conceptual |
| M22 | `Traslado entre Actas` | `Traslado entre Actas` | `Determinar Resultado de traslado realizado` | Self-message |
| R22 | `Traslado entre Actas` | `Gestor` | `Resultado de traslado realizado` | Reply conceptual |
| M23 | `Traslado entre Actas` | `Traslado entre Actas` | `Determinar Resultado de traslado no realizado` | Self-message terminal |
| R23 | `Traslado entre Actas` | `Gestor` | `Resultado de traslado no realizado` | Reply conceptual terminal |

Este inventario expresa:

**tipos funcionales de mensaje y relaciones temporales**, no necesariamente una única aparición material de cada nombre.

La representación material contiene además:

* dos apariciones intencionales de M14;
* nueve instancias terminales de M23;
* nueve instancias terminales de R23;
* y un único R21 definitivamente incorporado.

El contraste XMI final confirma:

**49 mensajes materiales**.

R21 deja de considerarse:

* opcional;
* provisional;
* pendiente de evaluación;
* o pendiente de materialización.

Su incorporación se encuentra justificada por el cierre temporal de la responsabilidad `Trazabilidad` antes de la determinación del Resultado final.

---

### 7.57. Validación de la interacción principal

La construcción material, revisión visual y contraste XMI permiten confirmar que:

1. ningún mensaje reproduce innecesariamente un paso textual sin interacción significativa;
2. los self-messages representan responsabilidades internas relevantes para comprender el orden temporal;
3. `Autorización` participa únicamente cuando corresponde;
4. `Reconocimiento de antecedentes` participa únicamente para antecedentes válidos, aplicables y que requieren reconocimiento;
5. el `loop` no implica que todos los antecedentes produzcan efectos;
6. `Gestión documental` se utiliza únicamente cuando existe tratamiento documental necesario;
7. `Gestión económica` participa únicamente cuando existen consecuencias económicas;
8. `Situación académica` no determina la efectividad del traslado;
9. la efectividad se determina antes de la coherencia global;
10. `Trazabilidad` no sustituye a `Auditoria`;
11. R21 cierra conceptualmente la responsabilidad temporal de `Trazabilidad`;
12. el Resultado realizado y el no realizado permanecen diferenciados;
13. ambos Resultados son conocidos por el `Gestor`;
14. no se introduce una `Comunicación` independiente para el Resultado ordinario;
15. no se incorporan participantes técnicos;
16. la interacción conserva el invariante nuclear de origen, destino y `AlumnoActaTraslado`;
17. las nueve terminaciones negativas se encuentran materialmente contenidas en sus `break`;
18. existe un único cierre positivo;
19. la secuencia final conserva `efectividad → coherencia global → trazabilidad → Resultado`;
20. y los 49 mensajes conservan Documentation.

Por tanto:

**la interacción principal queda materialmente estabilizada.**

---

## 8. Alternativas y excepciones

### 8.1. Criterio general

`DS-006 — Trasladar un Alumno entre Actas`

deberá utilizar Combined Fragments únicamente cuando aporten claridad temporal real sobre:

* recorridos alternativos;
* participación condicionada de responsabilidades;
* repetición significativa;
* y obtención diferenciada de Resultados.

No deberá crearse un Combined Fragment automáticamente por cada:

* Decision Node de `DA-005`;
* condición textual de `CU-006`;
* regla de negocio;
* respuesta conceptual;
* ni posibilidad lógica interna de una responsabilidad.

La estructura deberá mantener un equilibrio entre:

**fidelidad funcional**

y:

**legibilidad temporal**.

---

### 8.2. Tipos de Combined Fragment inicialmente previstos

La representación podrá necesitar principalmente:

* `alt`;
* `opt`;
* `loop`.

No se identifica inicialmente necesidad de:

* `par`;
* `break`;
* `critical`;
* `neg`;
* `assert`;
* `strict`;
* `seq`;
* ni otros operadores UML especializados.

La utilización final de cualquier operador deberá confirmarse durante la planificación estructural.

---

### 8.3. Estructura alternativa principal

La interacción completa deberá permitir distinguir al menos dos Resultados finales:

* `Traslado realizado`;
* `Traslado no realizado`.

Sin embargo, no se recomienda construir un único:

`alt`

que abarque prácticamente todo el Sequence Diagram con dos operandos gigantes:

`[traslado realizado]`

y:

`[traslado no realizado]`.

Una estructura de ese tipo ocultaría:

* las causas reales que modifican el recorrido;
* las responsabilidades condicionadas;
* el loop de antecedentes;
* y el momento temporal en que una condición impide continuar.

La diferenciación entre Resultado realizado y no realizado deberá surgir de la estructura temporal de los fragmentos necesarios.

---

### 8.4. Contexto suficiente

Después de:

`Identificar contexto del traslado`

deberá poder distinguirse conceptualmente:

* `[contexto suficiente]`;
* `[contexto insuficiente]`.

Cuando exista:

`[contexto suficiente]`

podrá continuar la evaluación del traslado.

Cuando exista:

`[contexto insuficiente]`

el recorrido deberá conducir a:

`Determinar Resultado de traslado no realizado`

→

`Resultado de traslado no realizado`

→ `Gestor`.

Esta alternativa podrá representarse mediante:

`alt`.

**Operando 1**

`[contexto suficiente]`

→ continúa.

**Operando 2**

`[contexto insuficiente]`

→ Resultado no realizado.

No deberá introducirse una excepción técnica para cada dato ausente.

---

### 8.5. Actas diferentes

Una vez identificado suficientemente el contexto deberá poder distinguirse:

* `[Actas diferentes]`;
* `[misma Acta]`.

Cuando:

`[misma Acta]`

la actuación no constituye un traslado entre Actas.

El recorrido deberá conducir a:

`Traslado no realizado`.

Esta diferenciación podrá formar parte del mismo bloque estructural inicial si durante la construcción ello mejora la legibilidad.

No será obligatorio crear un Combined Fragment independiente exclusivamente para esta comprobación.

---

### 8.6. Naturaleza funcional de la actuación

La secuencia deberá distinguir:

* `[traslado entre Actas]`;
* `[cambio de titulación]`;
* `[otra actuación]`.

Solo:

`[traslado entre Actas]`

deberá continuar por el núcleo de `DS-006`.

Cuando resulte:

`[cambio de titulación]`

el recorrido propio de `DS-006` deberá finalizar como:

`Traslado no realizado`

dentro del alcance del diagrama.

Esto no significa que:

**el cambio de titulación haya fallado**.

Significa únicamente que:

**la actuación no pertenece al objetivo funcional representado por DS-006**.

Cuando resulte:

`[otra actuación]`

deberá aplicarse el mismo criterio de frontera.

No deberá inventarse qué otro proceso se ejecuta salvo que una fuente responsable lo determine expresamente.

---

### 8.7. Agrupación de las comprobaciones iniciales

Durante la planificación estructural deberá evaluarse si las comprobaciones:

* contexto suficiente;
* Actas diferentes;
* naturaleza funcional;
* condiciones para continuar

resultan más legibles mediante:

**varios `alt` consecutivos**

o mediante:

**una estructura anidada suficientemente clara**.

No deberá utilizarse una estructura excesivamente anidada si dificulta:

* lectura;
* creación en Visual Paradigm;
* revisión mediante XMI;
* o mantenimiento posterior.

La prioridad será conservar:

**significado funcional + pertenencia estructural clara**.

---

### 8.8. Autorización condicionada

La participación de:

`Autorización`

deberá representarse únicamente:

`[cuando resulte necesaria]`.

La estructura más apropiada será inicialmente:

`opt`

con una guarda equivalente a:

`[requiere autorización]`.

Dentro del `opt`:

`Traslado entre Actas`

→ `Autorización`

`Determinar autorización efectiva para el traslado`

→

`Resultado de autorización`.

El Resultado de autorización deberá permitir posteriormente decidir si:

* `[puede continuar]`;
* `[no puede continuar]`.

La ausencia de necesidad de autorización adicional no deberá interpretarse como:

`autorizado = true`.

Significa únicamente que:

**no resulta necesaria una interacción específica con la responsabilidad Autorización dentro de ese recorrido**.

---

### 8.9. Resultado de autorización

Cuando se haya obtenido un:

`Resultado de autorización`

deberá distinguirse:

* `[puede continuar]`;
* `[no puede continuar]`.

La rama:

`[no puede continuar]`

deberá conducir al Resultado:

`Traslado no realizado`.

La rama:

`[puede continuar]`

deberá permitir entrar en el núcleo estructural:

`conservar origen → crear destino → crear AlumnoActaTraslado`.

Durante la planificación deberá determinarse si esta decisión queda:

* dentro de un `alt` posterior al `opt`;
* o integrada estructuralmente de otra forma equivalente.

No deberá asumirse que:

`opt [requiere autorización]`

pueda por sí solo representar el Resultado negativo.

---

### 8.10. Coherencia entre origen y destino

Después de:

`Comprobar coherencia entre origen y destino`

deberá distinguirse:

* `[coherencia correcta]`;
* `[incoherencia]`.

Cuando exista:

`[coherencia correcta]`

podrá continuarse hacia antecedentes y condiciones del destino.

Cuando exista:

`[incoherencia]`

el recorrido deberá conducir a:

`Traslado no realizado`.

La rama negativa no deberá producir:

* corrección retroactiva del origen;
* eliminación de la participación de destino;
* recreación automática;
* rollback técnico;
* ni compensación inventada.

---

### 8.11. Existencia de antecedentes

Después de:

`Identificar antecedentes potencialmente aprovechables`

deberá distinguirse:

* `[existen antecedentes]`;
* `[no existen antecedentes]`.

Cuando:

`[no existen antecedentes]`

el traslado deberá continuar directamente hacia los tratamientos y condiciones propias del destino.

La ausencia de antecedentes:

* no constituye error;
* no constituye excepción;
* no constituye Resultado negativo;
* y no impide por sí misma continuar.

Cuando:

`[existen antecedentes]`

deberá iniciarse el tratamiento repetitivo.

---

### 8.12. Loop de antecedentes

El tratamiento individual de antecedentes se representará mediante:

`loop`.

**Guarda funcional inicial**

`[quedan antecedentes por evaluar]`.

Dentro del `loop` deberán quedar conceptualmente:

1. `Seleccionar antecedente pendiente`;
2. comprobar validez;
3. comprobar aplicabilidad;
4. determinar necesidad de reconocimiento;
5. obtener Resultado de reconocimiento cuando corresponda;
6. conservar efecto y procedencia cuando el antecedente produzca efectos;
7. y continuar con un nuevo antecedente cuando queden elementos pendientes.

El `loop` no deberá significar:

* que existe siempre al menos un antecedente;
* que todos son válidos;
* que todos son aplicables;
* que todos requieren reconocimiento;
* ni que todos producen efectos.

---

### 8.13. Validez del antecedente

Dentro del `loop` deberá distinguirse:

* `[antecedente válido]`;
* `[antecedente no válido]`.

Cuando resulte:

`[antecedente no válido]`

la iteración deberá finalizar sin producir efecto en destino.

Después deberá poder evaluarse el siguiente antecedente.

No deberá producir:

`Traslado no realizado`

por el mero hecho de que un antecedente individual no sea válido.

---

### 8.14. Aplicabilidad del antecedente

Cuando el antecedente sea válido deberá distinguirse:

* `[antecedente aplicable]`;
* `[antecedente no aplicable]`.

Cuando:

`[antecedente no aplicable]`

la iteración deberá finalizar sin producir efecto en destino.

Después deberá continuarse con el siguiente antecedente cuando exista.

La falta de aplicabilidad de un antecedente individual tampoco constituye por sí misma:

`Traslado no realizado`.

---

### 8.15. Necesidad de reconocimiento

Cuando un antecedente sea válido y aplicable deberá distinguirse:

* `[requiere reconocimiento]`;
* `[no requiere reconocimiento]`.

Cuando:

`[no requiere reconocimiento]`

podrá continuarse directamente hacia:

`Conservar efecto y procedencia del antecedente`.

Cuando:

`[requiere reconocimiento]`

deberá intervenir:

`Reconocimiento de antecedentes`.

Esta decisión deberá quedar dentro del:

`loop`.

---

### 8.16. Resultado del reconocimiento

Después de:

`Resultado del reconocimiento`

deberá distinguirse:

* `[permite utilización]`;
* `[no permite utilización]`.

Cuando:

`[permite utilización]`

deberá ejecutarse:

`Conservar efecto y procedencia del antecedente`.

Cuando:

`[no permite utilización]`

la iteración deberá finalizar sin utilizar dicho antecedente.

En ambos casos deberá poder continuarse con otros antecedentes cuando queden pendientes.

Un reconocimiento no favorable de un antecedente individual:

**no deberá convertir automáticamente todo el traslado en no realizado**.

---

### 8.17. Estructura interna del loop

La planificación deberá evitar un anidamiento innecesariamente profundo dentro del `loop`.

La estructura conceptual deberá conservar las distinciones:

`válido`

→ `aplicable`

→ `requiere reconocimiento`

→ `permite utilización`

pero podrá organizarse gráficamente mediante:

* Combined Fragments anidados;
* operandos consecutivos;
* o una combinación equivalente

siempre que no se pierda significado funcional.

La solución final deberá comprobarse mediante XMI si el anidamiento resulta complejo.

---

### 8.18. Salida del loop

Cuando:

`[no quedan antecedentes]`

el recorrido deberá abandonar el `loop`.

Después deberá continuar hacia:

* tratamiento documental cuando corresponda;
* consecuencias económicas cuando existan;
* condiciones del destino;
* y situación académica cuando corresponda.

No deberá requerirse ningún Merge UML equivalente a los Merge Nodes utilizados en `DA-005`.

El cierre del `loop` es suficiente para expresar la continuidad temporal.

---

### 8.19. Tratamiento documental opcional

La participación de:

`Gestión documental`

deberá representarse mediante comportamiento condicionado.

Inicialmente se prevé:

`opt`

con guarda:

`[requiere tratamiento documental]`.

Dentro:

`Traslado entre Actas`

→ `Gestión documental`

`Obtener Resultado documental aplicable`

→

`Resultado documental aplicable`.

La ausencia de tratamiento documental adicional permitirá continuar directamente.

---

### 8.20. Resultado documental

Cuando exista tratamiento documental deberá distinguirse:

* `[permite continuar]`;
* `[no permite continuar]`.

Cuando:

`[permite continuar]`

el flujo continuará hacia los tratamientos posteriores.

Cuando:

`[no permite continuar]`

el recorrido deberá producir:

`Traslado no realizado`.

Esta decisión deberá representarse temporalmente porque:

**el Resultado de otra responsabilidad modifica la continuidad del traslado**.

---

### 8.21. Consecuencias económicas opcionales

La participación de:

`Gestión económica`

deberá representarse mediante:

`opt`

con guarda:

`[con consecuencias económicas]`.

Dentro:

`Traslado entre Actas`

→ `Gestión económica`

`Obtener Resultado económico aplicable`

→

`Resultado económico aplicable`.

Cuando:

`[sin consecuencias económicas]`

no deberá representarse una interacción artificial con `Gestión económica`.

La ausencia de consecuencias constituye el recorrido ordinario sin participación de dicha lifeline.

---

### 8.22. Resultado económico

El:

`Resultado económico aplicable`

no se utilizará inicialmente como condición para:

`Traslado realizado / no realizado`

salvo que una fuente funcional establezca expresamente que un Resultado económico concreto impide la efectividad del traslado.

En el estado documental actual, las fuentes justifican:

* existencia condicionada de consecuencias económicas;
* tratamiento separado;
* y conservación de su Resultado,

pero no justifican inventar una guarda universal:

`[resultado económico favorable] / [resultado económico desfavorable]`.

Por tanto:

**no se introduce inicialmente un `alt` económico adicional**.

---

### 8.23. Situación académica opcional

La participación de:

`Situación académica`

deberá representarse mediante:

`opt`

con guarda:

`[debe determinarse]`.

Dentro:

`Traslado entre Actas`

→ `Situación académica`

`Obtener Resultado de situación académica del destino`

→

`Resultado de situación académica del destino`.

Cuando:

`[no resulta necesario]`

el recorrido deberá continuar sin interacción con dicha lifeline.

---

### 8.24. Resultado de situación académica

El:

`Resultado de situación académica del destino`

no deberá convertirse automáticamente en un:

`alt`

de:

`favorable / no favorable`

para decidir la efectividad del traslado.

Las fuentes mantienen diferenciados:

`Resultado de situación académica`

y:

`Resultado del traslado`.

Por tanto:

**situación académica no favorable ≠ traslado no realizado**.

Solo deberá introducirse una alternativa adicional si una fuente funcional futura define explícitamente una condición concreta que afecte al traslado.

---

### 8.25. Determinación de efectividad

Después de los tratamientos necesarios deberá ejecutarse:

`Determinar efectividad del traslado`.

El Resultado deberá distinguir:

* `[realizado]`;
* `[no realizado]`.

Esta decisión sí deberá representarse mediante:

`alt`

porque modifica de forma decisiva el recorrido temporal.

**Operando `[realizado]`**

→ `Comprobar coherencia global del traslado`.

**Operando `[no realizado]`**

→ `Determinar Resultado de traslado no realizado`

→ `Resultado de traslado no realizado`

→ `Gestor`.

---

### 8.26. Coherencia global posterior

Dentro del recorrido:

`[realizado]`

deberá ejecutarse:

`Comprobar coherencia global del traslado`.

Después deberá distinguirse:

* `[coherente]`;
* `[no coherente]`.

Cuando:

`[coherente]`

podrá continuarse hacia:

`Trazabilidad`.

Cuando:

`[no coherente]`

deberá determinarse:

`Traslado no realizado`.

La estructura deberá conservar el orden:

`efectividad`

→

`coherencia global`.

No deberá invertirse.

---

### 8.27. Trazabilidad del recorrido realizado

Cuando el traslado haya resultado:

* `[realizado]`;
* y `[coherente]`

deberá ejecutarse:

`Conservar trazabilidad e histórico funcional`.

No se prevé inicialmente un:

`opt`

para esta interacción dentro del recorrido realizado.

La trazabilidad constituye una responsabilidad necesaria del Resultado positivo conforme al modelo funcional vigente.

---

### 8.28. Ausencia de fragmento específico de Auditoria

No se utilizará inicialmente un:

`opt [requiere Auditoria]`

ni un participante:

`Auditoria`.

La conservación del histórico funcional estará representada mediante:

`Trazabilidad`.

Si posteriormente una fuente responsable exige una interacción autónoma con Auditoria deberá revisarse el diagrama.

---

### 8.29. Ausencia de fragmento de comunicación ordinaria

No se utilizará:

`opt [comunicar Resultado]`

para representar el conocimiento ordinario del Resultado por:

`Gestor`.

Los replies:

* `Resultado de traslado realizado`;
* `Resultado de traslado no realizado`

forman parte del cierre normal de la interacción actor-Sistema.

Solo una comunicación adicional diferenciada justificaría:

* nuevo participante;
* nuevo `opt`;
* o nuevo Combined Fragment.

---

### 8.30. Ausencia de cancelación

No se identifica actualmente una alternativa funcional universal de:

`cancelación del traslado`

que deba representarse en `DS-006`.

Aunque puedan existir Fechas o circunstancias que incluyan una cancelación en otros contextos, las fuentes utilizadas para el comportamiento nuclear de `CU-006` no justifican actualmente introducir:

* mensaje `Cancelar traslado`;
* Combined Fragment de cancelación;
* actor adicional;
* ni Resultado final específico de cancelación.

Si una fuente funcional consolidada lo establece posteriormente deberá revisarse esta decisión.

---

### 8.31. Ausencia de reintento técnico

No se representarán recorridos de:

* reintento;
* retry;
* reconexión;
* repetición por error;
* rollback;
* compensación técnica;
* recuperación de persistencia;
* ni repetición automática.

La única repetición actualmente justificada es:

**la evaluación funcional de antecedentes**.

---

### 8.32. Ausencia de concurrencia

No se identifica actualmente necesidad de:

`par`.

Los tratamientos:

* documental;
* económico;
* académico;
* reconocimiento;
* trazabilidad

no deberán representarse como concurrentes únicamente porque conceptualmente puedan ser independientes.

El orden temporal deberá mantenerse conforme al comportamiento funcional vigente.

No se introducirá concurrencia sin una fuente que la justifique.

---

### 8.33. Corredor conceptual de Resultado no realizado

Las diferentes alternativas negativas podrán converger conceptualmente hacia:

`Determinar Resultado de traslado no realizado`.

No será necesario crear un Combined Fragment final común que vuelva a enumerar todas las causas.

Las causas deberán conservarse mediante:

* sus guardas;
* el contexto estructural del Combined Fragment;
* y la Documentation correspondiente.

El Resultado común será:

`Traslado no realizado`.

Esto no implica que todas las causas tengan el mismo significado.

---

### 8.34. Causas inicialmente identificadas de Resultado no realizado

Dentro del alcance actual podrán producir:

`Traslado no realizado`

al menos:

1. `[contexto insuficiente]`;
2. `[misma Acta]`;
3. `[cambio de titulación]`;
4. `[otra actuación]`;
5. `[no puede continuar]`;
6. `[incoherencia]`;
7. `[no permite continuar]` del tratamiento documental;
8. `[no realizado]` de la determinación de efectividad;
9. `[no coherente]` de la comprobación global.

No deberán añadirse nuevas causas únicamente para completar simétricamente la representación.

---

### 8.35. Situaciones que no producen por sí mismas Resultado no realizado

No deberán conducir automáticamente a:

`Traslado no realizado`

las situaciones:

* `[no existen antecedentes]`;
* `[antecedente no válido]`;
* `[antecedente no aplicable]`;
* `[no requiere reconocimiento]`;
* `[no permite utilización]` de un antecedente individual;
* `[sin consecuencias económicas]`;
* `[no resulta necesario]` determinar adicionalmente situación académica;
* ni una situación académica no favorable por sí sola.

Estas condiciones representan:

* alternativas ordinarias;
* ausencia de necesidad;
* o Resultado individual de un tratamiento subordinado.

No equivalen al Resultado global del traslado.

---

### 8.36. Estructura material definitiva de Combined Fragments

La representación construida utiliza exactamente:

**19 Combined Fragments**.

La estructura material vigente es:

1. `break — Contexto insuficiente`
    * guarda `[contexto insuficiente]`;

2. `break — Origen y destino coincidentes`
    * guarda `[misma Acta]`;

3. `break — Cambio de titulación`
    * guarda `[cambio de titulación]`;

4. `break — Otra actuación`
    * guarda `[otra actuación]`;

5. `opt — Autorización del traslado`
    * guarda `[requiere autorización]`;

6. `break — Autorización insuficiente`
    * guarda `[no puede continuar]`;
    * anidado dentro de `opt — Autorización del traslado`;

7. `break — Incoherencia entre origen y destino`
    * guarda `[incoherencia]`;

8. `opt — Tratamiento de antecedentes`
    * guarda `[existen antecedentes]`;

9. `loop — Evaluación individual de antecedentes`
    * guarda `[quedan antecedentes por evaluar]`;
    * anidado dentro de `opt — Tratamiento de antecedentes`;

10. `opt — Antecedente válido`
    * guarda `[antecedente válido]`;

11. `opt — Antecedente aplicable`
    * guarda `[antecedente aplicable]`;

12. `alt — Necesidad de reconocimiento`
    * `[requiere reconocimiento]`;
    * `[no requiere reconocimiento]`;

13. `alt — Resultado del reconocimiento`
    * `[permite utilización]`;
    * `[no permite utilización]`;

14. `opt — Tratamiento documental`
    * guarda `[requiere tratamiento documental]`;

15. `break — Resultado documental insuficiente`
    * guarda `[no permite continuar]`;
    * anidado dentro de `opt — Tratamiento documental`;

16. `opt — Consecuencias económicas`
    * guarda `[con consecuencias económicas]`;

17. `opt — Situación académica del destino`
    * guarda `[debe determinarse]`;

18. `break — Traslado no efectivo`
    * guarda `[no realizado]`;

19. `break — Incoherencia global`
    * guarda `[no coherente]`.

La distribución por operador es:

* 9 `break`;
* 7 `opt`;
* 1 `loop`;
* 2 `alt`.

Total:

**19 Combined Fragments.**

Los nombres funcionales anteriores son los nombres utilizados en Visual Paradigm.

Los identificadores auxiliares `CFxx` utilizados durante fases de planificación no forman parte de la nomenclatura UML definitiva.

---

### 8.37. Anidamiento material definitivo del tratamiento de antecedentes

El tratamiento de antecedentes queda estructurado como:

`opt — Tratamiento de antecedentes`

↓

`loop — Evaluación individual de antecedentes`

↓

`opt — Antecedente válido`

↓

`opt — Antecedente aplicable`

↓

`alt — Necesidad de reconocimiento`

y, dentro del operando:

`[requiere reconocimiento]`

↓

`alt — Resultado del reconocimiento`.

Los operandos de:

`alt — Necesidad de reconocimiento`

son:

* `[requiere reconocimiento]`;
* `[no requiere reconocimiento]`.

Los operandos de:

`alt — Resultado del reconocimiento`

son:

* `[permite utilización]`;
* `[no permite utilización]`.

La construcción material ha confirmado que este nivel de anidamiento puede mantenerse legible y estructuralmente correcto.

Por tanto:

**no resulta necesaria una simplificación adicional.**

---

### 8.38. Tratamiento de validez, aplicabilidad y reconocimiento

La representación definitiva no utiliza un `alt` completo para:

* antecedente válido / no válido;
* antecedente aplicable / no aplicable.

Utiliza:

`opt — Antecedente válido`

y, dentro de este:

`opt — Antecedente aplicable`.

La ausencia de entrada en dichos `opt` expresa respectivamente:

* antecedente no válido;
* antecedente no aplicable.

No se crean operandos complementarios vacíos únicamente para expresar esas ausencias.

Cuando el antecedente es válido y aplicable se distingue además:

`alt — Necesidad de reconocimiento`.

Cuando requiere reconocimiento se evalúa:

`alt — Resultado del reconocimiento`.

El operando:

`[no permite utilización]`

permanece intencionadamente sin mensajes adicionales.

No deberá añadirse un mensaje de descarte, fallo o confirmación artificial.

---

### 8.39. Inventario material definitivo de guardas

La representación material contiene exactamente las siguientes 21 guardas:

1. `[contexto insuficiente]`;
2. `[misma Acta]`;
3. `[cambio de titulación]`;
4. `[otra actuación]`;
5. `[requiere autorización]`;
6. `[no puede continuar]`;
7. `[incoherencia]`;
8. `[existen antecedentes]`;
9. `[quedan antecedentes por evaluar]`;
10. `[antecedente válido]`;
11. `[antecedente aplicable]`;
12. `[requiere reconocimiento]`;
13. `[no requiere reconocimiento]`;
14. `[permite utilización]`;
15. `[no permite utilización]`;
16. `[requiere tratamiento documental]`;
17. `[no permite continuar]`;
18. `[con consecuencias económicas]`;
19. `[debe determinarse]`;
20. `[no realizado]`;
21. `[no coherente]`.

No se materializan explícitamente guardas complementarias como:

* `[contexto suficiente]`;
* `[Actas diferentes]`;
* `[traslado entre Actas]`;
* `[puede continuar]`;
* `[coherencia correcta]`;
* `[no existen antecedentes]`;
* `[antecedente no válido]`;
* `[antecedente no aplicable]`;
* `[permite continuar]` del tratamiento documental;
* `[sin consecuencias económicas]`;
* `[no resulta necesario]`;
* `[realizado]`;
* `[coherente]`.

La continuidad ordinaria de la interacción expresa suficientemente dichos recorridos cuando el `break` u `opt` correspondiente no se activa.

---

### 8.40. Guardas ausentes deliberadamente

Tampoco se incorporan guardas como:

* `[resultado económico favorable]`;
* `[resultado económico desfavorable]`;
* `[situación académica favorable]`;
* `[situación académica no favorable]`;
* `[trazabilidad correcta]`;
* `[trazabilidad incorrecta]`;
* `[auditoría correcta]`;
* `[comunicación correcta]`.

Las fuentes actuales no justifican que dichas clasificaciones determinen universalmente la continuidad del traslado.

No deberán añadirse guardas técnicas como:

* `[true]`;
* `[false]`;
* `[OK]`;
* `[error]`;
* códigos;
* excepciones;
* ni estados de implementación.

---

### 8.41. Excepciones funcionales frente a errores técnicos

Las alternativas descritas en este apartado son:

**alternativas, condiciones o terminaciones funcionales**.

No deberán reinterpretarse automáticamente como errores técnicos.

Por ejemplo:

`[misma Acta]`

no equivale a:

`error de base de datos`.

`[no puede continuar]`

no equivale a:

`HTTP 403`.

`[no permite continuar]`

no equivale a:

`excepción documental`.

`[no coherente]`

no equivale a:

`rollback`.

El Sequence Diagram permanece en nivel conceptual o de análisis.

---

### 8.42. Incidencias técnicas

No se representan:

* caída del Sistema;
* timeout;
* error de red;
* indisponibilidad de base de datos;
* error de persistencia;
* excepción de aplicación;
* fallo de servicio externo;
* ni otras incidencias técnicas.

Estas situaciones no se encuentran justificadas por las fuentes funcionales utilizadas para `DS-006`.

La construcción material no ha introducido ninguna de ellas.

---

### 8.43. Resultado definitivo del modelado de alternativas

La representación material confirma que:

* las comprobaciones iniciales que terminan el objetivo se representan mediante `break`;
* la autorización es condicionada mediante `opt`;
* la autorización insuficiente termina mediante un `break` anidado;
* el tratamiento de antecedentes utiliza `opt` y `loop`;
* validez y aplicabilidad se representan mediante `opt` anidados;
* reconocimiento utiliza dos `alt` únicamente donde existen alternativas mutuamente excluyentes con tratamiento propio;
* documentación es condicionada y puede impedir continuar;
* economía es condicionada;
* situación académica es condicionada;
* la falta de efectividad termina mediante `break`;
* la incoherencia global termina mediante `break`;
* trazabilidad pertenece únicamente al recorrido realizado y globalmente coherente;
* R21 cierra la responsabilidad temporal de `Trazabilidad`;
* ambos Resultados finales permanecen diferenciados;
* existen nueve terminaciones negativas;
* existe un único recorrido positivo final;
* no existe Resultado indeterminado;
* no existe cancelación universal;
* no existe concurrencia;
* y no se representan incidencias técnicas no justificadas.

La construcción y el contraste XMI confirman:

* 19 Combined Fragments;
* 21 Interaction Operands;
* 21 guardas;
* pertenencia estructural correcta;
* y ausencia de fragments accidentales.

Por tanto:

**la estructura de alternativas y excepciones queda materialmente estabilizada.**

---

## 9. Decisiones de modelado

### 9.1. Nivel definitivo de representación

`DS-006 — Trasladar un Alumno entre Actas`

se representará como:

**Sequence Diagram conceptual o de análisis**.

El diagrama mostrará:

* actor funcional;
* responsabilidades conceptuales;
* colaboración temporal;
* mensajes conceptuales;
* replies conceptuales cuando aporten claridad;
* self-messages relevantes;
* Combined Fragments;
* Interaction Operands;
* guardas funcionales;
* repetición de antecedentes;
* activaciones conceptuales cuando resulten útiles;
* y Resultados funcionales.

No representará:

* clases técnicas;
* métodos;
* servicios de aplicación;
* controladores;
* repositorios;
* tablas;
* endpoints;
* protocolos;
* mecanismos de persistencia;
* transacciones;
* ni decisiones de implementación.

---

### 9.2. Responsabilidad coordinadora

Se mantiene como responsabilidad coordinadora:

`Traslado entre Actas`.

Esta lifeline centralizará temporalmente:

* recepción de la solicitud;
* evaluación del contexto;
* coordinación de responsabilidades especializadas;
* mantenimiento del invariante origen-destino;
* evaluación de antecedentes;
* determinación de condiciones del destino;
* determinación de efectividad;
* comprobación de coherencia global;
* determinación del Resultado;
* y devolución del Resultado al `Gestor`.

Esta concentración no significa que:

`Traslado entre Actas`

sea una futura clase o servicio único.

Representa únicamente:

**la responsabilidad temporal que coordina el comportamiento dentro del nivel conceptual del diagrama**.

---

### 9.3. Participantes definitivos para la planificación

Se mantienen para la planificación:

1. `Gestor`;
2. `Traslado entre Actas`;
3. `Autorización`;
4. `Reconocimiento de antecedentes`;
5. `Gestión documental`;
6. `Gestión económica`;
7. `Situación académica`;
8. `Trazabilidad`.

No se incorpora inicialmente ninguna lifeline adicional.

En particular, permanecen fuera:

* `Alumno`;
* `Acta`;
* `AlumnoActa`;
* `AlumnoActaTraslado`;
* `Antecedente`;
* `Documento`;
* `Resultado`;
* `Auditoria`;
* `Comunicación`;
* y participantes técnicos.

---

### 9.4. Orden inicial de lifelines

La disposición inicial izquierda → derecha será:

`Gestor`

→ `Traslado entre Actas`

→ `Autorización`

→ `Reconocimiento de antecedentes`

→ `Gestión documental`

→ `Gestión económica`

→ `Situación académica`

→ `Trazabilidad`.

Este orden se utilizará como punto de partida para Visual Paradigm 17.

Podrá ajustarse espacialmente si durante la construcción:

* se producen cruces innecesarios;
* los fragmentos quedan excesivamente anchos;
* las guardas pierden legibilidad;
* o una pequeña reordenación mejora claramente la lectura.

No deberá modificarse el significado funcional para mejorar la estética.

---

### 9.5. Uso de self-messages

Se utilizarán self-messages únicamente para actuaciones internas de:

`Traslado entre Actas`

que resulten temporalmente significativas.

Inicialmente se consideran justificadas:

* `Identificar contexto del traslado`;
* `Determinar naturaleza funcional de la actuación`;
* `Determinar causa y circunstancias del traslado`;
* `Conservar AlumnoActa de origen`;
* `Crear nuevo AlumnoActa de destino`;
* `Crear AlumnoActaTraslado`;
* `Comprobar coherencia entre origen y destino`;
* `Identificar antecedentes potencialmente aprovechables`;
* `Seleccionar antecedente pendiente`;
* `Comprobar validez y aplicabilidad del antecedente`;
* `Conservar efecto y procedencia del antecedente`;
* `Determinar condiciones aplicables al AlumnoActa de destino`;
* `Determinar efectividad del traslado`;
* `Comprobar coherencia global del traslado`;
* `Determinar Resultado de traslado realizado`;
* y `Determinar Resultado de traslado no realizado`.

La lista podrá simplificarse durante la construcción si varios self-messages consecutivos producen ruido visual sin aportar información temporal adicional.

No deberán eliminarse aquellos cuya ausencia haga perder:

* orden;
* frontera funcional;
* significado de una guarda;
* o comprensión de un Resultado.

---

### 9.6. Creación conceptual frente a creación de lifeline

Los mensajes:

`Crear nuevo AlumnoActa de destino`

y:

`Crear AlumnoActaTraslado`

no se representarán inicialmente como:

**Create Message UML dirigido a una nueva lifeline**.

La razón es que:

* `AlumnoActa`;
* y `AlumnoActaTraslado`

no han sido seleccionados como participantes temporales del Sequence Diagram.

Se representarán como:

**self-messages conceptuales de la responsabilidad coordinadora**.

Esto expresa la producción del hecho funcional sin convertir una entidad de dominio en participante únicamente para mostrar su creación.

---

### 9.7. Replies conceptuales

Los replies se utilizarán cuando una responsabilidad especializada deba devolver un Resultado cuya existencia modifica o completa el recorrido.

Se consideran inicialmente justificados:

* `R05 — Resultado de autorización`;
* `R13 — Resultado del reconocimiento`;
* `R15 — Resultado documental aplicable`;
* `R16 — Resultado económico aplicable`;
* `R18 — Resultado de situación académica del destino`;
* `R22 — Resultado de traslado realizado`;
* `R23 — Resultado de traslado no realizado`.

`R21 — Trazabilidad conservada`

permanece:

**opcional durante la construcción**.

Solo se incorporará si mejora la comprensión de la finalización de la responsabilidad temporal de:

`Trazabilidad`.

---

### 9.8. Semántica de los replies

Los replies conceptuales no deberán interpretarse automáticamente como:

* valores devueltos por métodos;
* respuestas HTTP;
* objetos DTO;
* eventos;
* callbacks;
* mensajes de cola;
* ni respuestas síncronas de implementación.

Expresan:

**la devolución conceptual de un Resultado desde una responsabilidad hacia otra**.

---

### 9.9. Resultado final como reply al actor

Los Resultados:

* `Resultado de traslado realizado`;
* `Resultado de traslado no realizado`

se representan como replies conceptuales desde:

`Traslado entre Actas`

hacia:

`Gestor`.

Esta decisión expresa que:

1. el `Gestor` inicia la interacción;
2. la responsabilidad coordinadora desarrolla el recorrido;
3. se determina finalmente un Resultado funcional;
4. y el actor conoce dicho Resultado.

No se introduce una lifeline:

`Comunicación`

para esta interacción ordinaria.

La representación material contiene:

* un único `Resultado de traslado realizado`;
* nueve instancias de `Resultado de traslado no realizado`, cada una dentro de su `break` terminal correspondiente.

La multiplicidad material de los Resultados negativos no modifica su significado funcional común.

---

### 9.10. Combined Fragments definitivos

La representación material utiliza exactamente:

**19 Combined Fragments**.

Su distribución es:

* 9 `break`;
* 7 `opt`;
* 1 `loop`;
* 2 `alt`.

La selección definitiva responde a cuatro funciones UML distintas:

* `break` para recorridos que terminan la interacción propia de DS-006;
* `opt` para tratamientos condicionados cuya ausencia permite continuar;
* `loop` para la evaluación repetida de antecedentes;
* `alt` únicamente para alternativas mutuamente excluyentes que requieren operandos propios.

No se utilizan:

* `par`;
* `critical`;
* `neg`;
* `assert`;
* `strict`;
* `seq`;
* ni otros operadores no justificados.

La estructura material detallada se mantiene en §8.36.

---

### 9.11. Simplificación definitiva de las comprobaciones iniciales

Las comprobaciones de:

* contexto;
* Actas diferentes;
* naturaleza funcional;
* y posibilidad de continuar

no se representan mediante una sucesión de `alt` completos.

Las condiciones que terminan definitivamente DS-006 se materializan mediante:

* `break — Contexto insuficiente`;
* `break — Origen y destino coincidentes`;
* `break — Cambio de titulación`;
* `break — Otra actuación`;
* y, dentro del tratamiento condicionado de autorización, `break — Autorización insuficiente`.

Cuando ninguno de dichos `break` se activa, la interacción continúa ordinariamente.

Esta estructura evita crear operandos positivos vacíos para:

* `[contexto suficiente]`;
* `[Actas diferentes]`;
* `[traslado entre Actas]`;
* `[puede continuar]`.

Las causas negativas permanecen reconstruibles mediante:

* nombre funcional del fragmento;
* guarda;
* Documentation;
* posición temporal;
* y Resultado terminal.

---

### 9.12. Criterio de anidamiento aplicado

Un Combined Fragment se anida dentro de otro únicamente cuando existe dependencia funcional real entre ambos recorridos.

La representación material aplica este criterio especialmente en:

`opt — Autorización del traslado`
→ `break — Autorización insuficiente`;

`opt — Tratamiento de antecedentes`
→ `loop — Evaluación individual de antecedentes`
→ `opt — Antecedente válido`
→ `opt — Antecedente aplicable`
→ `alt — Necesidad de reconocimiento`
→ `alt — Resultado del reconocimiento`;

y:

`opt — Tratamiento documental`
→ `break — Resultado documental insuficiente`.

El anidamiento no se utiliza:

* únicamente para ahorrar espacio;
* para reproducir literalmente el árbol de decisiones de DA-005;
* ni para agrupar elementos sin dependencia semántica.

La pertenencia estructural ha sido comprobada mediante XMI.

---

### 9.13. Loop de antecedentes como estructura nuclear

El:

`loop — Evaluación individual de antecedentes`

con la guarda:

`[quedan antecedentes por evaluar]`

constituye una estructura material necesaria.

Representa una característica temporal significativa:

**pueden existir varios antecedentes y cada uno debe ser evaluado individualmente**.

No se sustituye por:

* repetición manual de mensajes;
* varias copias del mismo bloque;
* una nota textual;
* ni un único mensaje que oculte completamente la evaluación individual.

---

### 9.14. Entrada al loop

El `loop` pertenece a:

`opt — Tratamiento de antecedentes`

con la guarda:

`[existen antecedentes]`.

Cuando no existen antecedentes, el `opt` no se ejecuta y la interacción continúa hacia los tratamientos posteriores.

No resulta necesario materializar una guarda:

`[no existen antecedentes]`.

La ausencia de entrada en el `opt` expresa suficientemente dicho recorrido.

---

### 9.15. Guarda del loop

La guarda material es:

`[quedan antecedentes por evaluar]`.

Esta guarda expresa la condición funcional del ciclo sin introducir:

* índices;
* contadores;
* tamaño de colección;
* posición;
* iteradores;
* ni variables técnicas.

No se utilizan expresiones como:

* `[i < antecedentes.size()]`;
* `[hasNext()]`;
* `[count > 0]`;
* ni equivalentes técnicos.

---

### 9.16. Validez y aplicabilidad dentro del loop

El mensaje material:

`Comprobar validez y aplicabilidad del antecedente`

se mantiene como un único self-message para evitar ruido visual.

Esta compactación no fusiona las dos condiciones funcionales.

La representación las mantiene diferenciadas mediante:

`opt — Antecedente válido`

con la guarda:

`[antecedente válido]`

y, dentro de este:

`opt — Antecedente aplicable`

con la guarda:

`[antecedente aplicable]`.

Cuando no se activa el primer `opt`, el antecedente no continúa hacia aplicabilidad.

Cuando no se activa el segundo, no continúa hacia reconocimiento o conservación de efecto.

No se requieren operandos complementarios:

* `[antecedente no válido]`;
* `[antecedente no aplicable]`.

La estructura material y su pertenencia han sido verificadas mediante XMI.

---

### 9.17. Reconocimiento dentro del loop

`Reconocimiento de antecedentes`

solo deberá participar dentro del recorrido en que:

* el antecedente sea válido;
* sea aplicable;
* y requiera reconocimiento.

Por tanto, cualquier mensaje dirigido a dicha lifeline deberá pertenecer estructuralmente al operando correspondiente.

La revisión mediante XMI deberá comprobar especialmente esta pertenencia.

---

### 9.18. Antecedente sin reconocimiento

Cuando un antecedente:

* sea válido;
* sea aplicable;
* y `[no requiere reconocimiento]`

deberá poder alcanzar:

`Conservar efecto y procedencia del antecedente`

sin interacción con:

`Reconocimiento de antecedentes`.

No deberá añadirse un reply ficticio:

`Reconocimiento no necesario`.

---

### 9.19. Reconocimiento que no permite utilización

Cuando:

`Resultado del reconocimiento`

determine:

`[no permite utilización]`

la iteración deberá continuar hacia su finalización sin:

`Conservar efecto y procedencia del antecedente`

como antecedente utilizado.

Después podrá comenzar otra iteración si:

`[quedan antecedentes por evaluar]`.

Esta rama:

**no produce por sí misma Traslado no realizado**.

---

### 9.20. Tratamiento documental

`Gestión documental`

se mantiene como responsabilidad condicionada.

Su interacción deberá quedar dentro de una estructura equivalente a:

`opt [requiere tratamiento documental]`.

Cuando intervenga, su Resultado sí podrá modificar la continuidad:

* `[permite continuar]`;
* `[no permite continuar]`.

Por ello deberá conservarse temporalmente la decisión posterior al reply documental.

---

### 9.21. Gestión económica

`Gestión económica`

se mantiene como responsabilidad condicionada mediante una estructura equivalente a:

`opt [con consecuencias económicas]`.

No se incorporará inicialmente una alternativa posterior basada en:

* Resultado favorable;
* Resultado desfavorable;
* Pago correcto;
* Pago incorrecto;
* deuda;
* saldo;
* ni otra clasificación no establecida por las fuentes.

El Resultado económico se incorpora porque existe una colaboración funcional diferenciada.

No porque determine universalmente el Resultado del traslado.

---

### 9.22. Situación académica

`Situación académica`

se mantiene como responsabilidad condicionada mediante una estructura equivalente a:

`opt [debe determinarse]`.

Su reply:

`Resultado de situación académica del destino`

no deberá convertirse en:

`Resultado del traslado`.

Tampoco deberá introducirse una alternativa:

`[situación favorable] / [situación desfavorable]`

sin respaldo documental expreso.

---

### 9.23. Orden final obligatorio del recorrido positivo

La representación material conserva el siguiente orden:

`Determinar condiciones aplicables al AlumnoActa de destino`

↓

cuando corresponda:

`Obtener Resultado de situación académica del destino`

↓

`Resultado de situación académica del destino`

↓

`Determinar efectividad del traslado`

↓

`break — Traslado no efectivo`

↓

`Comprobar coherencia global del traslado`

↓

`break — Incoherencia global`

↓

`Conservar trazabilidad e histórico funcional`

↓

`Trazabilidad conservada`

↓

`Determinar Resultado de traslado realizado`

↓

`Resultado de traslado realizado` al `Gestor`.

Este orden constituye una restricción funcional de la representación vigente.

No deberá modificarse por conveniencia gráfica.

---

### 9.24. Efectividad antes de coherencia global

Se mantiene expresamente:

**efectividad → coherencia global**.

No:

**coherencia global → efectividad**.

Primero se determina si el recorrido ha producido efectivamente un traslado.

Cuando el traslado resulta:

`[no realizado]`

se activa:

`break — Traslado no efectivo`.

Cuando dicho `break` no se activa, se comprueba:

`Comprobar coherencia global del traslado`.

Si posteriormente resulta:

`[no coherente]`

se activa:

`break — Incoherencia global`.

Solo cuando tampoco se activa este segundo `break` puede alcanzarse:

`Trazabilidad`.

---

### 9.25. Resultados negativos materialmente independientes

Las nueve terminaciones negativas contienen cada una su propia instancia de:

`Determinar Resultado de traslado no realizado`

seguida de:

`Resultado de traslado no realizado`

hacia:

`Gestor`.

Esta repetición material es deliberada.

Permite conservar para cada terminación:

* causa;
* punto temporal;
* guarda;
* pertenencia estructural;
* Documentation;
* y cierre inequívoco de la interacción.

No se utiliza un mecanismo técnico o artificial de convergencia.

Las nueve parejas han sido comprobadas mediante XMI dentro de sus respectivos Interaction Operands.

---

### 9.26. Ausencia de Merge Node

El Sequence Diagram no utiliza:

* Initial Node;
* Decision Node;
* Merge Node;
* Activity Final;
* ni otros nodos propios del Activity Diagram

para reproducir la estructura de `DA-005`.

La continuidad temporal se expresa mediante:

* ausencia de activación de determinados fragmentos;
* cierre de operandos;
* Combined Fragments;
* y continuidad ordinaria de la interacción.

---

### 9.27. Terminación de ramas negativas

Toda rama que alcanza definitivamente:

`Resultado de traslado no realizado`

finaliza la interacción propia de DS-006 y no continúa por el recorrido positivo.

La construcción material utiliza para ello nueve:

`break`.

Cada `break` contiene:

1. su condición funcional;
2. `Determinar Resultado de traslado no realizado`;
3. `Resultado de traslado no realizado` hacia el Gestor.

La estructura impide interpretar visualmente que una terminación negativa continúe después hacia:

* creación de destino;
* antecedentes;
* efectividad;
* coherencia global;
* trazabilidad;
* o Resultado realizado.

---

### 9.28. Uso definitivo de `break`

`break` queda adoptado como operador UML para las condiciones que terminan completamente la interacción propia de DS-006.

Se utilizan exactamente nueve:

1. `Contexto insuficiente`;
2. `Origen y destino coincidentes`;
3. `Cambio de titulación`;
4. `Otra actuación`;
5. `Autorización insuficiente`;
6. `Incoherencia entre origen y destino`;
7. `Resultado documental insuficiente`;
8. `Traslado no efectivo`;
9. `Incoherencia global`.

Su utilización no pretende imitar un:

`Activity Final`.

Expresa que, cuando se cumple la guarda correspondiente, el resto de la interacción representada por DS-006 no continúa.

---

### 9.29. Activación principal

`Traslado entre Actas`

mantiene una activación conceptual principal desde la recepción de:

`Solicitar traslado de Alumno entre Actas`

hasta la devolución del Resultado correspondiente al:

`Gestor`.

La activación representa:

**mantenimiento de la responsabilidad coordinadora durante la interacción**.

No representa:

* método en ejecución;
* hilo;
* transacción;
* bloqueo;
* sesión;
* ni duración física.

---

### 9.30. Activaciones de responsabilidades especializadas

La representación utiliza activaciones breves sobre:

* `Autorización`;
* `Reconocimiento de antecedentes`;
* `Gestión documental`;
* `Gestión económica`;
* `Situación académica`;
* `Trazabilidad`.

Cada activación expresa únicamente el periodo conceptual delimitado por la solicitud recibida y su reply correspondiente.

Las parejas son:

* M05 → R05 para `Autorización`;
* M13 → R13 para `Reconocimiento de antecedentes`;
* M15 → R15 para `Gestión documental`;
* M16 → R16 para `Gestión económica`;
* M18 → R18 para `Situación académica`;
* M21 → R21 para `Trazabilidad`.

No permanecen activas artificialmente durante partes del recorrido en las que no participan.

---

### 9.31. Activación y loop de reconocimiento

`Reconocimiento de antecedentes`

puede intervenir en distintas iteraciones del:

`loop — Evaluación individual de antecedentes`

cuando distintos antecedentes requieran reconocimiento.

Cada intervención mantiene conceptualmente:

M13

↓

R13.

Esto representa:

**participaciones temporales repetibles de la misma responsabilidad conceptual**.

No implica:

* múltiples servicios;
* múltiples componentes;
* múltiples instancias técnicas;
* ni creación repetida de objetos.

---

### 9.32. Activaciones y self-messages

Los self-messages de:

`Traslado entre Actas`

pertenecen a su responsabilidad coordinadora principal.

No representan nuevas responsabilidades independientes.

Aunque Visual Paradigm pueda expresar gráficamente pequeñas extensiones asociadas a determinados self-messages, no deberán interpretarse como:

* nuevas instancias;
* operaciones técnicas independientes;
* nuevas lifelines;
* ni llamadas de implementación.

La semántica vigente continúa siendo:

**una única responsabilidad coordinadora principal**.

---

### 9.33. Activación de `Gestor`

`Gestor`

no utiliza activación propia.

El actor:

* inicia la interacción;
* y recibe el Resultado terminal.

No deberá sugerirse que permanece ejecutando una responsabilidad interna durante el tratamiento realizado por el Sistema.

---

### 9.34. Activación de `Trazabilidad`

`Trazabilidad`

se activa mediante:

M21
`Conservar trazabilidad e histórico funcional`

y finaliza conceptualmente mediante:

R21
`Trazabilidad conservada`.

R21 forma parte definitivamente de la representación.

La activación no deberá prolongarse hasta:

* M22;
* R22;
* ni el final gráfico del diagrama.

---

### 9.35. Mensajes síncronos conceptuales

Los mensajes dirigidos a responsabilidades especializadas utilizan notación síncrona conceptual cuando el Resultado correspondiente es necesario para continuar temporalmente el recorrido.

Esto se aplica a:

* autorización;
* reconocimiento;
* tratamiento documental;
* gestión económica;
* situación académica;
* trazabilidad.

La notación:

**no establece una arquitectura síncrona de implementación**.

Expresa dependencia temporal conceptual.

---

### 9.36. Mensajes asíncronos

DS-006 no utiliza mensajes asíncronos.

Las fuentes vigentes no justifican:

* eventos;
* colas;
* procesamiento diferido;
* callbacks;
* publicación/suscripción;
* ni comunicación desacoplada.

La ausencia de mensajería asíncrona es una decisión del nivel conceptual actual, no una prohibición de futuras decisiones arquitectónicas responsables.

---

### 9.37. Replies visibles

Los replies conceptuales visibles y materialmente justificados son:

* R05 — `Resultado de autorización`;
* R13 — `Resultado del reconocimiento`;
* R15 — `Resultado documental aplicable`;
* R16 — `Resultado económico aplicable`;
* R18 — `Resultado de situación académica del destino`;
* R21 — `Trazabilidad conservada`;
* R22 — `Resultado de traslado realizado`;
* y las nueve instancias de R23 — `Resultado de traslado no realizado`.

Cada reply expresa una respuesta conceptual directa o un Resultado terminal.

No implica:

* retorno de método;
* valor técnico;
* protocolo;
* ni operación bloqueante.

R21 ya no se considera opcional.

---

### 9.38. Nombres de mensajes

Los mensajes deberán utilizar:

* lenguaje funcional;
* verbos suficientemente claros;
* conceptos del dominio;
* y la terminología vigente.

No deberán utilizar:

* nombres de métodos;
* firmas;
* paréntesis vacíos;
* tipos de retorno;
* parámetros técnicos;
* prefijos de capa;
* ni nomenclatura de implementación.

Ejemplo correcto:

`Obtener Resultado documental aplicable`

No:

`documentService.validateDocument()`.

---

### 9.39. Parámetros de mensajes

No se incorporarán inicialmente listas formales de parámetros en las etiquetas de los mensajes.

La información necesaria podrá quedar expresada mediante:

* nombre funcional;
* contexto del fragmento;
* guarda;
* Documentation;
* o nota UML cuando sea realmente necesaria.

Esto evita convertir el Sequence Diagram conceptual en una especificación de operaciones técnicas.

---

### 9.40. Numeración visual de mensajes

La numeración:

`M01`, `M02`, `R05`, etc.

pertenece al documento Markdown como mecanismo de identificación y revisión.

No deberá incorporarse automáticamente al nombre visible de cada mensaje en Visual Paradigm.

El mensaje visible podrá ser simplemente:

`Solicitar traslado de Alumno entre Actas`.

La numeración podrá repetirse en la guía específica de implementación cuando facilite la correspondencia entre la fuente canónica y su materialización Visual Paradigm/XMI.

---

### 9.41. Guardas

Las guardas deberán expresar:

**condiciones funcionales**.

Se mantendrán breves y suficientemente inequívocas.

Ejemplos:

`[contexto suficiente]`

`[misma Acta]`

`[requiere reconocimiento]`

`[no permite utilización]`

`[realizado]`

`[no coherente]`.

No deberán incorporar lógica de implementación.

---

### 9.42. Guardas complementarias

Cuando un `alt` tenga dos operandos conceptualmente complementarios se preferirá nombrar ambos explícitamente cuando ello mejore la revisión.

Por ejemplo:

`[realizado]`

y:

`[no realizado]`.

No deberá utilizarse automáticamente:

`[else]`

si ello hace perder la condición funcional real.

`[else]` solo deberá utilizarse si la semántica del fragmento queda inequívoca y la normativa vigente lo permite.

---

### 9.43. Guardas de `opt`

En un:

`opt`

se utilizará únicamente la condición positiva que justifica la participación.

Ejemplos:

`[requiere autorización]`

`[requiere tratamiento documental]`

`[con consecuencias económicas]`

`[debe determinarse]`.

No será necesario crear un segundo operando negativo.

---

### 9.44. `Documentation` canónica de elementos

Las lifelines, mensajes funcionalmente relevantes, Combined Fragments e Interaction Operands deberán disponer de `Documentation` canónica suficiente para explicar su responsabilidad, alcance, significado funcional y restricciones relevantes.

Las descripciones exactas forman parte de la definición canónica cuando expresan significado UML o funcional. La acción de copiarlas en Visual Paradigm, el momento concreto de introducción y las comprobaciones inmediatas pertenecen a `DS-006-Implementacion-Visual-Paradigm.md`.

La `Documentation` no deberá reducirse a repetir el operador UML ni introducir semántica técnica inexistente en las fuentes responsables.

---

### 9.48. Nota UML funcional

DS-006 utiliza una única nota UML funcional.

Su contenido visible es:

`El traslado conserva íntegramente el AlumnoActa de origen, crea un nuevo AlumnoActa de destino y mantiene la relación histórica entre ambas participaciones mediante AlumnoActaTraslado. No deberá realizarse modificando retroactivamente el Acta asociada a la participación de origen.`

La nota se justifica porque el invariante que expresa:

* afecta transversalmente a toda la interacción;
* resulta esencial para distinguir traslado de modificación retroactiva;
* y no queda suficientemente destacado mediante la lectura aislada de M06, M07 y M08.

No se incorporan notas adicionales para:

* fragments;
* activaciones;
* R21;
* Resultados;
* loop;
* ni responsabilidades especializadas.

La Documentation propia de cada elemento continúa siendo el mecanismo principal de documentación detallada.

Visual Paradigm 17 asocia materialmente el Anchor de la nota a la activación correspondiente a:

`Traslado entre Actas`

cuando se intenta vincularlo a dicha lifeline.

Este comportamiento material de la herramienta ha sido comprobado y se acepta porque la relación funcional continúa siendo inequívoca.

No constituye una incidencia pendiente.

---

### 9.49. Invariante nuclear

Toda la representación deberá conservar:

**mismo Alumno + AlumnoActa de origen conservado + nuevo AlumnoActa de destino + Actas diferentes + relación histórica mediante AlumnoActaTraslado**.

Ninguna simplificación visual podrá sugerir:

* movimiento físico del mismo `AlumnoActa`;
* cambio de su Acta;
* eliminación del origen;
* sustitución del origen por el destino;
* ni equivalencia entre traslado y reconocimiento.

---

### 9.50. Frontera con cambio de titulación

La rama:

`[cambio de titulación]`

deberá mostrar únicamente que:

**el objetivo no continúa como traslado entre Actas dentro de DS-006**.

No deberá representar internamente:

`PRC-009`.

Tampoco deberá denominarse:

`error`.

---

### 9.51. Frontera con reconocimiento

`DS-006` mostrará:

* solicitud del Resultado de reconocimiento;
* y utilización de dicho Resultado.

No desarrollará internamente el proceso completo de reconocimiento.

Esto conserva la frontera entre:

`traslado`

y:

`reconocimiento`.

---

### 9.52. Frontera con gestión documental

`DS-006` mostrará:

* solicitud del Resultado documental;
* reply correspondiente;
* y efecto del Resultado sobre la continuidad.

No desarrollará internamente:

* acreditación;
* validación;
* vigencia;
* custodia;
* ni gestión completa del Documento.

---

### 9.53. Frontera con gestión económica

`DS-006` mostrará:

* solicitud del Resultado económico;
* y Resultado correspondiente.

No desarrollará internamente:

* obligación;
* Pago;
* devolución;
* compensación;
* ni contabilidad.

---

### 9.54. Frontera con situación académica

`DS-006` mostrará:

* solicitud de determinación cuando corresponda;
* y Resultado de situación académica del destino.

No desarrollará internamente todo el comportamiento de determinación académica.

---

### 9.55. Frontera con trazabilidad y Auditoria

`Trazabilidad`

representará conservación del histórico funcional del traslado.

No representará:

`Auditoria`.

La eventual Auditoria de actuaciones podrá existir como comportamiento relacionado, pero no sustituye:

* origen;
* destino;
* relación histórica;
* procedencia;
* Fechas;
* motivo;
* ni demás hechos funcionales propios del traslado.

---

### 9.56. Resultado funcional frente a comunicación

El reply al:

`Gestor`

representa:

**conocimiento del Resultado de la interacción**.

No deberá interpretarse como creación de:

* `Notificacion`;
* comunicación persistente;
* correo;
* SMS;
* push;
* ni ejecución automática de un proceso de comunicaciones.

---

### 9.57. Resultado funcional frente a incidencia

`Traslado no realizado`

constituye:

**Resultado funcional posible**.

No constituye automáticamente:

* incidencia;
* excepción;
* error técnico;
* fallo;
* ni anomalía del Sistema.

La causa concreta deberá mantenerse mediante la estructura funcional correspondiente.

---

### 9.58. Ausencia de Resultado indeterminado

Se mantiene la decisión de no introducir:

`Resultado indeterminado`.

La interacción finalizará dentro del alcance actual como:

* `Traslado realizado`;
* o `Traslado no realizado`.

No se añadirá un tercer Resultado para resolver dificultades de modelado.

---

### 9.59. Relación con DA-005

`DA-005` constituye una fuente de contraste especialmente relevante para:

* orden funcional;
* decisiones;
* repetición de antecedentes;
* recorridos positivos y negativos;
* efectividad;
* coherencia global;
* trazabilidad;
* y Resultados.

Sin embargo:

**DS-006 no reproducirá literalmente DA-005**.

La correspondencia deberá conservar el significado adaptándolo a:

**interacción temporal entre participantes**.

---

### 9.60. Correspondencia de la materialización

La estructura definida en §9 deberá poder contrastarse con su materialización sin alterar su significado funcional. La materialización deberá conservar participantes, operadores, operandos, guardas, pertenencia y orden relativo de los mensajes, anidamiento del `loop`, replies y demás decisiones UML canónicas.

Los procedimientos de construcción progresiva, división por bloques, revisiones intermedias, checkpoints XMI y criterios materiales de estabilización se conservan en `DS-006-Implementacion-Visual-Paradigm.md` y se gobiernan por `NOM-004`.

Ante una discrepancia deberá identificarse primero la fuente responsable y la estructura canónica prevista; no se modificará la semántica para adaptarla a una estructura accidental de la herramienta.

---

## 10. Definición canónica para la reconstrucción

La reconstrucción de `DS-006` deberá conservar las decisiones estabilizadas en los apartados anteriores: ocho participantes, responsabilidades diferenciadas, interacción principal, Resultados, Combined Fragments, operandos, guardas, `loop` de antecedentes, mensajes y replies, orden entre efectividad, coherencia global y trazabilidad, y `Documentation` canónica.

La guía `DS-006-Implementacion-Visual-Paradigm.md` conserva el procedimiento autocontenido de construcción por bloques, incorporación de elementos, comprobaciones intermedias, documentación material, revisión visual, checkpoints XMI y estabilización.

Este apartado no prescribe operaciones de Visual Paradigm. Su finalidad es fijar qué significado y estructura deben sobrevivir a cualquier materialización.

## 11. Implementación en Visual Paradigm 17

La construcción material de este Sequence Diagram se mantiene en la capa de implementación:

`DS-006-Implementacion-Visual-Paradigm.md` (referencia de trabajo: `../../../implementacion/visual-paradigm/diagramas-secuencia/DS-006-Implementacion-Visual-Paradigm.md`)

`DS-006` conserva la definición canónica de participantes, mensajes, replies, Combined Fragments, guardas, responsabilidades, orden lógico, trazabilidad y `Documentation` que corresponda. La guía enlazada y `NOM-004` conservan el procedimiento concreto de materialización, revisión visual, contraste XMI y exportaciones.

El modelo editable, las imágenes y el XMI son materializaciones y evidencias de contraste; no constituyen fuentes canónicas independientes.

## 12. Estado de la materialización

### 12.1. Evidencia material vigente

`DS-006 — Trasladar un Alumno entre Actas` dispone de una materialización consolidada como UML Sequence Diagram de nivel conceptual o de análisis.

Durante su construcción se realizaron revisiones visuales y estructurales, contrastes XMI y comprobaciones de participantes, mensajes, replies, Combined Fragments, operandos, guardas, activaciones y nota UML. Estos datos se conservan como evidencia histórica de la materialización; el procedimiento y los inventarios materiales detallados permanecen en la guía específica de implementación.

### 12.2. Autoridad

La fuente canónica continúa siendo `DS-006` junto con sus fuentes responsables. La representación editable, las imágenes y el XMI demuestran y permiten contrastar su materialización, pero no redefinen el significado funcional o UML.

La identificación canónica del diagrama es:

`DS-006 — Trasladar un Alumno entre Actas`

La guía de implementación conserva las comprobaciones materiales y variantes de nombre que deban evitarse al reconstruirlo.

---

## 13. Correspondencia con el modelo

### 13.1. Principio general

DS-006 constituye una representación dinámica.

No define por sí mismo:

* nuevas entidades;
* nuevas clases;
* nuevas asociaciones;
* nuevos atributos;
* nuevas tablas;
* nuevas claves;
* nuevos servicios;
* ni nueva arquitectura.

Su finalidad es representar temporalmente:

**cómo colaboran responsabilidades funcionales para alcanzar el Resultado del traslado entre Actas.**

---

### 13.2. Correspondencia principal

La cadena funcional principal es:

`RF-ALU-002`

+ `RN-ALU-004`
+ `RN-ALU-005`

↓

`PRC-008 — Trasladar un Alumno entre Actas`

↓

`CU-006 — Trasladar un Alumno entre Actas`

↓

`DA-005 — Trasladar un Alumno entre Actas`

↓

`DS-006 — Trasladar un Alumno entre Actas`.

Esta cadena expresa:

**continuidad documental y trazabilidad funcional**.

No implica que DS-006 posea autoridad superior a sus fuentes.

---

### 13.3. Invariante de origen y destino

La representación conserva:

**mismo Alumno + AlumnoActa de origen conservado + nuevo AlumnoActa de destino + Actas diferentes + relación histórica mediante AlumnoActaTraslado.**

No representa:

* modificación del Acta del AlumnoActa de origen;
* sustitución del origen;
* eliminación del origen;
* movimiento físico del mismo AlumnoActa;
* ni reinterpretación retroactiva de la participación histórica.

---

### 13.4. `Alumno`

`Alumno` permanece como:

**sujeto funcional afectado**.

No se ha convertido en lifeline porque las fuentes actuales no requieren una interacción externa directa del propio Alumno dentro del objetivo representado por DS-006.

La ausencia de lifeline no elimina su centralidad en el dominio.

---

### 13.5. `Acta`

Las Actas de origen y destino forman parte del contexto funcional del traslado.

No se representan como lifelines porque:

* no actúan como participantes temporales;
* son elementos del dominio;
* y su existencia no justifica por sí misma una responsabilidad dinámica.

---

### 13.6. `AlumnoActa`

DS-006 conserva la distinción entre:

* `AlumnoActa` de origen;
* nuevo `AlumnoActa` de destino.

La representación temporal expresa los hechos mediante self-messages del coordinador sin convertir automáticamente cada participación en lifeline.

---

### 13.7. `AlumnoActaTraslado`

`AlumnoActaTraslado`

representa la relación histórica entre ambas participaciones.

DS-006 expresa funcionalmente su creación mediante:

`Crear AlumnoActaTraslado`.

El mensaje no implica todavía:

* `INSERT`;
* tabla física;
* ORM;
* constructor;
* repositorio;
* ni operación técnica concreta.

---

### 13.8. Antecedentes

Los antecedentes del origen pueden resultar:

* potencialmente aprovechables;
* válidos;
* aplicables;
* sujetos o no a reconocimiento;
* utilizables o no utilizables.

DS-006 no representa:

**transferencia automática de antecedentes**.

El loop conserva la evaluación individual.

---

### 13.9. Reconocimiento

Traslado y reconocimiento permanecen diferenciados.

DS-006 únicamente utiliza:

`Reconocimiento de antecedentes`

como responsabilidad conceptual cuando resulta necesario obtener un Resultado de reconocimiento.

No desarrolla el proceso completo de reconocimiento.

---

### 13.10. Documentos

Los Documentos del origen no se consideran automáticamente:

* vigentes;
* suficientes;
* aplicables;
* ni válidos

para el contexto de destino.

`Gestión documental`

aporta únicamente el Resultado funcional necesario cuando corresponde.

---

### 13.11. Economía

Los hechos económicos históricos del origen permanecen diferenciados de las consecuencias económicas del destino.

`Gestión económica`

no copia ni transforma automáticamente:

* Pago;
* obligaciones;
* saldo;
* devolución;
* ni otros hechos económicos históricos.

---

### 13.12. Situación académica

La situación académica del destino deberá determinarse conforme a:

**las condiciones reales del nuevo AlumnoActa**.

No se copia automáticamente desde el origen.

El Resultado académico no equivale a:

`Resultado del traslado`.

---

### 13.13. Efectividad

La efectividad se determina después de las condiciones y tratamientos aplicables.

DS-006 mantiene:

`Determinar efectividad del traslado`

antes de:

`Comprobar coherencia global del traslado`.

Esta secuencia corresponde con el orden funcional consolidado durante el análisis de `PRC-008` y `DA-005`.

---

### 13.14. Coherencia global

La comprobación global se realiza después de haber podido determinar inicialmente el traslado como efectivo.

Su finalidad es verificar conjuntamente la coherencia de los hechos funcionales relevantes.

No representa:

* commit;
* validación técnica;
* integridad SQL;
* rollback;
* ni transacción.

---

### 13.15. Trazabilidad

`Trazabilidad`

representa:

**conservación del histórico funcional suficiente para reconstruir el traslado.**

No representa:

`Auditoria`.

Tampoco representa automáticamente:

* logging;
* journal;
* historial técnico;
* log de aplicación;
* ni registro de infraestructura.

---

### 13.16. Resultado

DS-006 distingue:

* `Traslado realizado`;
* `Traslado no realizado`.

No introduce:

`Resultado indeterminado`.

Los Resultados describen la conclusión funcional dentro del alcance del Sequence Diagram.

---

### 13.17. Comunicación del Resultado

El Resultado conocido por:

`Gestor`

constituye una interacción actor–Sistema ordinaria.

No implica automáticamente la creación de:

* `Notificacion`;
* email;
* SMS;
* push;
* Documento;
* ni proceso independiente de comunicación.

---

### 13.18. Correspondencia con DA-005

DS-006 conserva de DA-005:

* orden funcional;
* tratamiento repetitivo de antecedentes;
* separación entre Resultados especializados;
* efectividad;
* coherencia global;
* trazabilidad;
* Resultados finales.

No reproduce literalmente:

* Decision Nodes;
* Merge Nodes;
* Activity Final;
* ni cada bifurcación del Activity Diagram.

La correspondencia es:

**semántica y temporal, no gráfica uno-a-uno.**

---

### 13.19. Correspondencia con CU-006

DS-006 representa temporalmente el objetivo funcional de:

`CU-006 — Trasladar un Alumno entre Actas`.

No amplía el alcance del caso de uso con:

* nuevos actores;
* nuevos objetivos;
* nuevas comunicaciones;
* nuevas incidencias técnicas;
* ni nuevos procesos funcionales independientes.

Las precisiones funcionales descubiertas durante la construcción de DS-006 que afectaban a la descripción del caso de uso han sido:

**propagadas y contrastadas con CU-006.**

La propagación ha mantenido el nivel propio de cada representación y no ha trasladado mecánicamente hacia CU-006:

* mensajes;
* replies;
* activaciones;
* Combined Fragments;
* lifelines;
* ni otras construcciones específicas de Sequence Diagram.

`CU-006 — Trasladar un Alumno entre Actas`

se encuentra:

**Versión 1.0 — Consolidado.**

Por tanto:

**DS-006 → CU-006 = correspondencia funcional y propagación satisfactorias.**

---

### 13.20. Correspondencia material actual

En el estado consolidado:

* la necesidad de DS-006 ha sido evaluada positivamente;
* el Markdown ha sido desarrollado;
* el Sequence Diagram ha sido construido en Visual Paradigm 17;
* el XMI ha sido exportado y contrastado;
* la representación visual ha sido revisada;
* las activaciones han sido normalizadas;
* R21 ha sido decidido e incorporado;
* la nota UML ha sido incorporada;
* la construcción material se encuentra estabilizada;
* la propagación pertinente hacia `DA-005` ha sido realizada;
* la propagación pertinente hacia `CU-006` ha sido realizada;
* `CU-006` se encuentra consolidado;
* `DA-005` se encuentra consolidado;
* la revisión formal de DS-006 ha sido completada satisfactoriamente;
* los 160 criterios han sido evaluados satisfactoriamente;
* la revisión global ha sido completada;
* la revisión transversal final ha sido completada;
* el inventario de la familia DS ha sido actualizado;
* y el núcleo funcional compartido permanece coherente entre las representaciones relacionadas.

El contraste realizado mantiene especialmente:

* conservación del `AlumnoActa` de origen;
* creación independiente del `AlumnoActa` de destino;
* relación histórica mediante `AlumnoActaTraslado`;
* mismo Alumno en origen y destino;
* Actas diferentes;
* separación entre traslado y cambio de titulación;
* separación entre traslado y reconocimiento;
* evaluación individual de antecedentes;
* tratamiento condicionado del reconocimiento;
* diferenciación de consecuencias documentales, económicas y académicas;
* determinación de la efectividad antes de la coherencia global;
* conservación de trazabilidad después de comprobar la coherencia global;
* determinación posterior del Resultado;
* existencia únicamente de `Traslado realizado` y `Traslado no realizado`;
* y conocimiento ordinario del Resultado por el `Gestor`.

La correspondencia:

`CU-006 ↔ DA-005 ↔ DS-006`

no implica correspondencia UML uno a uno.

En particular:

* una Action no deberá convertirse automáticamente en mensaje;
* una Decision Node no deberá convertirse automáticamente en Combined Fragment;
* una partición no deberá convertirse automáticamente en lifeline;
* un Control Flow no deberá convertirse automáticamente en mensaje;
* y un reply propio del Sequence Diagram no exige una Action equivalente en el Activity Diagram.

Por ello:

`R21 — Trazabilidad conservada`

permanece correctamente como reply conceptual de DS-006 sin requerir una Action equivalente en DA-005.

No se identifica una discrepancia funcional o material conocida que obligue a:

* reabrir Visual Paradigm;
* modificar el XMI;
* modificar la estructura temporal;
* crear un nuevo participante;
* crear un nuevo Resultado;
* crear un nuevo RF;
* crear una nueva RN;
* ni crear un nuevo proceso.

La revisión formal ha obtenido:

**160/160 criterios satisfechos.**

La revisión global y transversal final ha resultado:

**satisfactoria.**

Por tanto:

**correspondencia material = satisfactoria.**

**correspondencia funcional = satisfactoria.**

**revisión formal = satisfactoria.**

**revisión global = satisfactoria.**

**revisión transversal = satisfactoria.**

**DS-006 = Versión 1.0 — Consolidado.**

---

## 14. Criterios de validación

`DS-006 — Trasladar un Alumno entre Actas`

podrá considerarse correctamente representado cuando se compruebe, como mínimo, que:

### 14.1. Identificación, nivel y fuentes — criterios 1–20

1. el diagrama se identifica inequívocamente como `DS-006 — Trasladar un Alumno entre Actas`;
2. el tipo UML es `Sequence Diagram`;
3. el nivel permanece como conceptual o de análisis;
4. `CU-006` continúa siendo la fuente funcional principal;
5. `PRC-008` conserva su papel como proceso responsable de referencia;
6. `DA-005` se utiliza como representación dinámica complementaria sin copiarse mecánicamente;
7. se mantiene trazabilidad con `RF-ALU-002`;
8. se mantiene trazabilidad con `RN-ALU-004`;
9. se mantiene trazabilidad con `RN-ALU-005`;
10. `DS-000` continúa gobernando la representación;
11. `NOM-001` se respeta en identificación documental;
12. `NOM-002` se respeta en nomenclatura UML;
13. el término principal utilizado es `traslado entre Actas`;
14. el traslado entre Actas no se confunde con `PRC-012 — Gestionar un Desplazamiento`;
15. el diagrama no introduce decisiones arquitectónicas no consolidadas;
16. el diagrama no introduce tecnologías concretas;
17. no se introducen mecanismos de persistencia;
18. no se introducen operaciones de código;
19. no se introducen detalles de API;
20. y la representación permanece subordinada a las fuentes funcionales.

### 14.2. Participantes — criterios 21–40

21. existen exactamente ocho lifelines funcionales previstas;
22. `Gestor` constituye el actor principal;
23. `Gestor` inicia la interacción;
24. `Gestor` recibe el Resultado terminal;
25. `Traslado entre Actas` representa la responsabilidad coordinadora;
26. `Autorización` representa una responsabilidad diferenciada;
27. `Reconocimiento de antecedentes` representa una responsabilidad diferenciada;
28. `Gestión documental` representa una responsabilidad diferenciada;
29. `Gestión económica` representa una responsabilidad diferenciada;
30. `Situación académica` representa una responsabilidad diferenciada;
31. `Trazabilidad` representa una responsabilidad diferenciada;
32. `Alumno` no se convierte automáticamente en lifeline;
33. `Acta` no se convierte automáticamente en lifeline;
34. `AlumnoActa` no se convierte automáticamente en lifeline;
35. `AlumnoActaTraslado` no se convierte automáticamente en lifeline;
36. `Documento` no se convierte automáticamente en lifeline;
37. `Resultado` no se convierte automáticamente en lifeline;
38. `Auditoria` no se convierte automáticamente en lifeline;
39. no existe una lifeline técnica genérica `Sistema` adicional;
40. y no se han introducido participantes accidentales.

### 14.3. Invariante del traslado — criterios 41–60

41. el Alumno permanece siendo el mismo sujeto funcional;
42. el AlumnoActa de origen se conserva;
43. el origen no se modifica retroactivamente;
44. se crea conceptualmente un nuevo AlumnoActa de destino;
45. origen y destino corresponden a Actas diferentes;
46. se mantiene relación histórica mediante AlumnoActaTraslado;
47. el traslado no se representa cambiando el Acta de la participación de origen;
48. el traslado no elimina el AlumnoActa de origen;
49. el traslado no sustituye el origen por el destino;
50. el traslado no equivale a cambio de titulación;
51. el traslado no equivale a reconocimiento;
52. el traslado no equivale a copia automática de antecedentes;
53. el traslado no equivale a copia automática documental;
54. el traslado no equivale a traslado automático de pagos;
55. el traslado no copia automáticamente la situación académica;
56. M06 expresa conservación del origen;
57. M07 expresa creación funcional de nueva participación de destino;
58. M08 expresa creación funcional de la relación histórica;
59. M09 comprueba coherencia entre origen y destino;
60. y la nota UML conserva explícitamente este invariante.

### 14.4. Estructura de control — criterios 61–80

61. existen exactamente 19 Combined Fragments;
62. existen exactamente 9 `break`;
63. existen exactamente 7 `opt`;
64. existe exactamente 1 `loop`;
65. existen exactamente 2 `alt`;
66. no se utiliza `par` sin concurrencia justificada;
67. no se utiliza `critical`;
68. no se utiliza `neg`;
69. no se utiliza `assert`;
70. no se utiliza `strict`;
71. no se utiliza `seq`;
72. `break — Contexto insuficiente` se encuentra en la posición funcional correcta;
73. `break — Origen y destino coincidentes` se encuentra en la posición funcional correcta;
74. `break — Cambio de titulación` se encuentra en la posición funcional correcta;
75. `break — Otra actuación` se encuentra en la posición funcional correcta;
76. `opt — Autorización del traslado` contiene el tratamiento autorizado;
77. `break — Autorización insuficiente` está anidado correctamente;
78. `break — Incoherencia entre origen y destino` aparece después de M09;
79. `break — Resultado documental insuficiente` pertenece al tratamiento documental;
80. y los `break` terminales impiden una falsa continuación hacia el recorrido positivo.

### 14.5. Antecedentes — criterios 81–100

81. M10 identifica antecedentes potencialmente aprovechables;
82. M10 se encuentra fuera del loop;
83. `opt — Tratamiento de antecedentes` utiliza `[existen antecedentes]`;
84. el loop solo pertenece al tratamiento cuando existen antecedentes;
85. el loop utiliza `[quedan antecedentes por evaluar]`;
86. M11 selecciona un antecedente pendiente;
87. M12 comprueba validez y aplicabilidad;
88. validez y aplicabilidad permanecen conceptualmente diferenciadas;
89. `opt — Antecedente válido` utiliza la guarda correcta;
90. `opt — Antecedente aplicable` se encuentra anidado dentro del antecedente válido;
91. el antecedente no válido no produce automáticamente Traslado no realizado;
92. el antecedente no aplicable no produce automáticamente Traslado no realizado;
93. reconocimiento solo se ejecuta para antecedente válido y aplicable;
94. `alt — Necesidad de reconocimiento` contiene dos operandos;
95. `[requiere reconocimiento]` contiene M13/R13;
96. `[no requiere reconocimiento]` permite conservar efecto y procedencia sin reconocimiento;
97. `alt — Resultado del reconocimiento` diferencia utilización y no utilización;
98. `[no permite utilización]` no contiene mensajes artificiales de relleno;
99. existen dos apariciones intencionales de M14;
100. y la repetición del tratamiento de antecedentes no implica múltiples instancias técnicas.

### 14.6. Responsabilidades especializadas — criterios 101–120

101. autorización solo participa cuando corresponde;
102. M05 solicita autorización efectiva;
103. R05 devuelve Resultado de autorización;
104. autorización insuficiente puede terminar la interacción;
105. reconocimiento no desarrolla internamente todo su proceso;
106. M13 solicita el Resultado de reconocimiento;
107. R13 constituye la respuesta conceptual correspondiente;
108. documentación solo participa cuando se requiere tratamiento documental;
109. M15 solicita Resultado documental aplicable;
110. R15 devuelve dicho Resultado;
111. el Resultado documental puede impedir continuar;
112. gestión económica solo participa cuando existen consecuencias económicas;
113. M16 solicita Resultado económico aplicable;
114. R16 devuelve dicho Resultado;
115. el Resultado económico no equivale al Resultado del traslado;
116. situación académica solo participa cuando debe determinarse;
117. M18 solicita Resultado académico del destino;
118. R18 devuelve dicho Resultado;
119. situación académica no determina por sí misma la efectividad;
120. y las responsabilidades especializadas no absorben competencias entre sí.

### 14.7. Cierre funcional — criterios 121–140

121. M17 determina condiciones aplicables al AlumnoActa de destino;
122. M18/R18, cuando corresponden, preceden a M19;
123. M19 determina la efectividad del traslado;
124. `[no realizado]` activa `break — Traslado no efectivo`;
125. el recorrido no efectivo produce Traslado no realizado;
126. M20 se ejecuta después de haber superado la terminación no efectiva;
127. M20 comprueba coherencia global;
128. `[no coherente]` activa `break — Incoherencia global`;
129. la incoherencia global produce Traslado no realizado;
130. M21 solo se alcanza después de efectividad y coherencia global;
131. M21 solicita conservar trazabilidad e histórico funcional;
132. R21 existe materialmente;
133. R21 se dirige desde Trazabilidad hacia Traslado entre Actas;
134. R21 precede a M22;
135. M22 determina el Resultado de traslado realizado;
136. R22 devuelve el Resultado realizado al Gestor;
137. existe un único Resultado positivo final;
138. no existe Resultado indeterminado;
139. el orden se mantiene como efectividad → coherencia global → trazabilidad → Resultado;
140. y ninguna rama negativa continúa accidentalmente hacia trazabilidad.

### 14.8. Terminaciones negativas — criterios 141–160

141. existen nueve terminaciones negativas;
142. cada terminación contiene su propia instancia de `Determinar Resultado de traslado no realizado`;
143. cada terminación contiene su propio reply `Resultado de traslado no realizado`;
144. la pareja de contexto insuficiente pertenece a su operando;
145. la pareja de misma Acta pertenece a su operando;
146. la pareja de cambio de titulación pertenece a su operando;
147. la pareja de otra actuación pertenece a su operando;
148. la pareja de autorización insuficiente pertenece a su operando;
149. la pareja de incoherencia origen-destino pertenece a su operando;
150. la pareja documental insuficiente pertenece a su operando;
151. la pareja de traslado no efectivo pertenece a su operando;
152. la pareja de incoherencia global pertenece a su operando;
153. ninguna instancia terminal negativa queda accidentalmente en la interacción principal;
154. todas las terminaciones utilizan el mismo Resultado funcional común;
155. la causa concreta permanece distinguible mediante fragmento y guarda;
156. cambio de titulación no se presenta como error;
157. otra actuación no se presenta como error;
158. Resultado documental insuficiente no se presenta como excepción técnica;
159. incoherencia global no implica rollback técnico;
160. y Traslado no realizado permanece diferenciado de incidencia o fallo técnico.

### 14.9. Aplicación de los criterios

Los 160 criterios anteriores constituyen la lista de control específica de:

`DS-006 — Trasladar un Alumno entre Actas`.

La revisión formal ha sido realizada completamente en cuatro bloques:

1. `criterios 1–40`;
2. `criterios 41–80`;
3. `criterios 81–120`;
4. `criterios 121–160`.

La revisión se ha realizado combinando:

* comprobación del documento `DS-006`;
* contraste con la representación material vigente;
* contraste con XMI cuando el criterio posee dimensión estructural;
* y contraste simultáneo con las fuentes responsables vigentes cuando el criterio posee dimensión funcional, documental o normativa.

Se han contrastado especialmente:

* `ARQ-000`;
* `NOM-001`;
* `NOM-002`;
* `DOM-002`;
* `DOM-003`;
* `RF-000`, especialmente `RF-ALU-002`;
* las RN vigentes relacionadas, especialmente `RN-ALU-004` y `RN-ALU-005`;
* `PRC-008`;
* los procesos relacionados utilizados como responsabilidades funcionales;
* `CU-006`;
* `DA-005`;
* y `DS-000`.

Los resultados obtenidos son:

**criterios 1–40 = 40/40 satisfechos.**

**criterios 41–80 = 40/40 satisfechos.**

**criterios 81–120 = 40/40 satisfechos.**

**criterios 121–160 = 40/40 satisfechos.**

El resultado total de la revisión formal es:

**criterios evaluados = 160.**

**criterios satisfechos = 160.**

**criterios que requieren corrección = 0.**

**criterios no aplicables = 0.**

Por tanto:

**resultado formal = 160/160 criterios satisfechos.**

La revisión no ha identificado:

* nueva necesidad de RF;
* nueva necesidad de RN;
* nueva necesidad de proceso;
* nueva necesidad de actor;
* nueva necesidad de Resultado;
* contradicción funcional con las fuentes responsables vigentes;
* desviación material conocida entre la fuente canónica y su materialización Visual Paradigm/XMI;
* ni una corrección que obligue a reabrir Visual Paradigm.

La revisión formal confirma especialmente:

* conservación del mismo Alumno;
* conservación íntegra del `AlumnoActa` de origen;
* creación independiente del nuevo `AlumnoActa` de destino;
* relación histórica mediante `AlumnoActaTraslado`;
* Actas de origen y destino diferentes;
* separación entre traslado y cambio de titulación;
* separación entre traslado y reconocimiento;
* evaluación individual de antecedentes;
* diferenciación entre validez, aplicabilidad y reconocimiento;
* conservación de efecto y procedencia cuando corresponde;
* participación condicionada de responsabilidades especializadas;
* tratamiento documental condicionado;
* consecuencias económicas diferenciadas;
* situación académica propia del destino;
* determinación de efectividad antes de coherencia global;
* conservación de trazabilidad después de la coherencia global;
* cierre temporal de `Trazabilidad` mediante R21;
* determinación posterior del Resultado;
* un único Resultado positivo `Traslado realizado`;
* un único Resultado negativo común `Traslado no realizado`;
* ausencia de Resultado indeterminado;
* nueve terminaciones negativas materialmente independientes;
* y conocimiento ordinario del Resultado por el `Gestor`.

Después de la revisión formal se ha realizado además la revisión global y transversal final, sin identificar una incidencia bloqueante.

Por tanto:

**revisión formal = satisfactoria.**

**revisión global = satisfactoria.**

**revisión transversal = satisfactoria.**

**resultado final de revisión = satisfactorio.**

---

### 14.10. Forma prevista de revisión

La revisión formal podrá realizarse en cuatro bloques:

* criterios 1–40;
* criterios 41–80;
* criterios 81–120;
* criterios 121–160.

Cada criterio deberá clasificarse como:

* satisfecho;
* requiere corrección;
* no aplicable, únicamente si existe justificación expresa.

No deberá darse por satisfecho un criterio únicamente porque otro criterio relacionado haya resultado correcto.

---

### 14.11. Revisión material y revisión documental

La revisión deberá diferenciar:

**criterios materiales**

de:

**criterios documentales o funcionales**.

Los primeros podrán comprobarse mediante:

* Visual Paradigm;
* XMI;
* imagen;
* estructura material.

Los segundos requerirán contraste con:

* PRC-008;
* CU-006;
* DA-005;
* RF;
* RN;
* DOM;
* NOM;
* ARQ;
* y DS-000 cuando corresponda.

---

## 15. Cuestiones abiertas y estado

### 15.1. Estado material

La representación UML de DS-006 se encuentra:

**construida y materialmente estabilizada.**

Se han completado:

* participantes;
* fragments;
* operandos;
* guardas;
* mensajes;
* replies;
* activaciones;
* R21;
* nota UML;
* revisión visual;
* y contraste XMI.

No existe actualmente una corrección conocida pendiente en Visual Paradigm.

---

### 15.2. Cuestiones UML abiertas

No permanecen actualmente cuestiones UML materiales abiertas respecto de:

* número de lifelines;
* selección de participantes;
* operadores;
* Combined Fragments;
* guardas;
* loop;
* R21;
* activaciones;
* nota UML;
* ni orden final.

Una nueva modificación del diagrama deberá justificarse mediante una desviación concreta descubierta durante la normalización o revisión posterior.

---

### 15.3. Cuestiones funcionales abiertas

La revisión formal, global y transversal no ha identificado una nueva regla funcional que exija crear:

* un nuevo RF;
* una nueva RN;
* un nuevo actor;
* un nuevo Resultado;
* ni un nuevo proceso.

El núcleo funcional representado permanece respaldado por:

* DOM;
* RN;
* RF;
* `PRC-008`;
* `CU-006`;
* `DA-005`;
* `DS-000`;
* NOM;
* y ARQ.

No se identifica actualmente una cuestión funcional abierta que obligue a reabrir la construcción material de DS-006.

Por tanto:

**cuestiones funcionales bloqueantes = ninguna conocida.**

---

### 15.4. Propagación realizada hacia DA-005

Las precisiones estabilizadas durante la construcción de DS-006 han sido contrastadas con:

`DA-005 — Trasladar un Alumno entre Actas`.

La propagación realizada confirma especialmente en DA-005:

* cierre explícito de trazabilidad antes de determinar el Resultado;
* diferenciación entre efectividad y coherencia global;
* mantenimiento del invariante origen–destino;
* ausencia de Resultado indeterminado;
* diferenciación entre Resultado funcional y comunicación;
* y conocimiento ordinario del Resultado por el `Gestor`.

La propagación no ha exigido incorporar a DA-005 elementos propios de Sequence Diagram como:

* replies;
* activaciones;
* Combined Fragments;
* lifelines;
* ni cierres temporales propios de la colaboración.

En particular:

`R21 — Trazabilidad conservada`

permanece como elemento temporal propio de DS-006 y no exige una Action equivalente en DA-005.

`DA-005 — Trasladar un Alumno entre Actas`

se encuentra:

**Versión 1.0 — Consolidado.**

Por tanto:

**DS-006 → DA-005 = propagación realizada y contrastada.**

**modificación estructural adicional del Activity Diagram = no necesaria.**

---

### 15.5. Propagación realizada hacia CU-006

Las precisiones funcionales estabilizadas durante la construcción conjunta de DA-005 y DS-006 han sido propagadas hacia:

`CU-006 — Trasladar un Alumno entre Actas`.

CU-006 expresa de forma coherente:

* conservación del `AlumnoActa` de origen;
* creación del nuevo `AlumnoActa` de destino;
* relación histórica mediante `AlumnoActaTraslado`;
* separación entre traslado y reconocimiento;
* separación entre origen y consecuencias del destino;
* tratamiento individual de antecedentes;
* orden `efectividad → coherencia global → trazabilidad → Resultado`;
* conservación de trazabilidad;
* existencia únicamente de `Traslado realizado` y `Traslado no realizado`;
* conocimiento ordinario del Resultado por el `Gestor`;
* y ausencia de una comunicación independiente obligatoria.

La propagación se ha mantenido en el nivel propio de CU.

No se han trasladado mecánicamente a CU-006:

* mensajes;
* replies;
* activaciones;
* Combined Fragments;
* lifelines;
* ni otras construcciones específicas de Sequence Diagram.

`CU-006 — Trasladar un Alumno entre Actas`

se encuentra:

**Versión 1.0 — Consolidado.**

Por tanto:

**DS-006 / DA-005 → CU-006 = propagación realizada y contrastada.**

---

### 15.6. Revisión formal completada

La revisión formal de:

**160 criterios**

ha sido realizada completamente.

El resultado es:

**160/160 criterios satisfechos.**

No se han identificado:

* criterios que requieran corrección;
* criterios no aplicables;
* nuevas necesidades de RF;
* nuevas necesidades de RN;
* nuevos actores;
* nuevos Resultados;
* nuevos procesos;
* ni desviaciones materiales conocidas que obliguen a reabrir Visual Paradigm.

La revisión ha combinado:

* comprobación documental;
* comprobación funcional;
* contraste con las fuentes responsables vigentes;
* revisión de la representación material;
* y contraste XMI cuando correspondía.

Por tanto:

**revisión formal = satisfactoria.**

---

### 15.7. Revisión global y transversal final completada

Después de completar la revisión formal se ha realizado la revisión global y transversal final.

La revisión ha comprendido:

* coherencia interna entre §§1–15;
* residuos documentales;
* correspondencia de la materialización Visual Paradigm/XMI con la fuente canónica;
* referencias;
* trazabilidad;
* estados documentales;
* nomenclatura;
* coherencia con las fuentes responsables vigentes;
* coherencia transversal con `CU-006` y `DA-005`;
* inventario de la familia DS;
* y ausencia de cuestiones funcionales o UML abiertas.

El contraste ha mantenido la cadena:

`DOM / RN`
→ `RF`
→ `PRC-008`
→ `CU-006`
→ `DA-005 / DS-006`

sin contradicción funcional conocida.

Se ha comprobado especialmente:

* `RN-ALU-004`;
* `RN-ALU-005`;
* `RF-ALU-002`;
* los RF y RN directos relacionados;
* `PRC-008`;
* `CU-006`;
* `DA-005`;
* `DS-000`;
* `NOM-001`;
* `NOM-002`;
* y `ARQ-000`.

También se ha comprobado que:

* DS-006 figura en el inventario de la familia DS;
* la representación material continúa estabilizada;
* el XMI mantiene correspondencia suficiente;
* R21 permanece correctamente incorporado;
* las nueve terminaciones negativas permanecen diferenciadas;
* no existe Resultado indeterminado;
* y no se ha identificado una nueva corrección que obligue a reabrir Visual Paradigm.

Las referencias históricas de la guía específica de implementación que describen estados anteriores de construcción se conservan deliberadamente como histórico del proceso y no se interpretan como estado documental vigente.

Por tanto:

**revisión global = satisfactoria.**

**revisión transversal final = satisfactoria.**

**cuestiones bloqueantes = ninguna conocida.**

---

### 15.8. Estado documental vigente

Después de completar satisfactoriamente:

* construcción material;
* estabilización de la estructura temporal;
* contraste visual;
* contraste XMI;
* normalización material;
* normalización documental;
* propagación hacia DA-005;
* propagación hacia CU-006;
* contraste funcional del núcleo compartido;
* comprobación de ausencia de nuevas necesidades RF/RN;
* comprobación de ausencia de cuestiones UML materiales abiertas;
* revisión formal de los 160 criterios;
* revisión global;
* revisión transversal final;
* comprobación del inventario de la familia DS;
* y eliminación de los residuos documentales incompatibles con el estado alcanzado,

DS-006 queda establecido como:

**Versión 1.0 — Consolidado.**

La consolidación no convierte el documento ni la representación en inmutables.

Cualquier evolución posterior deberá evaluar únicamente las fuentes y representaciones realmente afectadas y conservar:

* trazabilidad;
* coherencia funcional;
* coherencia UML;
* correspondencia documental;
* e histórico suficiente de las decisiones relevantes.

---

### 15.9. Resultado de las revisiones

Los resultados finales son:

**revisión formal = satisfactoria.**

**160/160 criterios satisfechos.**

**revisión global = satisfactoria.**

**revisión transversal = satisfactoria.**

**correspondencia de la materialización Visual Paradigm/XMI con la fuente canónica = satisfactoria.**

**propagación hacia CU-006 = completada.**

**propagación hacia DA-005 = completada.**

**inventario de la familia DS = actualizado.**

**cuestiones funcionales bloqueantes = 0.**

**cuestiones UML bloqueantes = 0.**

Por tanto:

**resultado global de revisión = satisfactorio.**

---

### 15.10. Consolidación

Después de completar satisfactoriamente las condiciones de revisión y cierre documental:

`DS-006 — Trasladar un Alumno entre Actas`

queda establecido como:

**Versión 1.0 — Consolidado.**

La consolidación confirma especialmente que:

* el mismo Alumno se conserva entre origen y destino;
* el `AlumnoActa` de origen se conserva íntegramente;
* se crea un nuevo `AlumnoActa` de destino;
* ambos se relacionan mediante `AlumnoActaTraslado`;
* origen y destino pertenecen a Actas diferentes;
* traslado no equivale a cambio de titulación;
* traslado no equivale a reconocimiento;
* los antecedentes se evalúan individualmente;
* reconocimiento se utiliza únicamente cuando corresponde;
* las responsabilidades documentales, económicas y académicas permanecen diferenciadas;
* la efectividad se determina antes de la coherencia global;
* la trazabilidad se conserva después de comprobar la coherencia global;
* R21 cierra temporalmente la responsabilidad `Trazabilidad`;
* el Resultado se determina posteriormente;
* únicamente existen `Traslado realizado` y `Traslado no realizado` como Resultados finales;
* las nueve terminaciones negativas permanecen estructuralmente diferenciadas;
* el `Gestor` conoce el Resultado mediante interacción ordinaria;
* `Auditoria` no sustituye el histórico funcional;
* y la representación permanece a nivel conceptual o de análisis.

---

### 15.11. Estado final

El estado documental vigente de:

`DS-006 — Trasladar un Alumno entre Actas`

es:

**Versión 1.0 — Consolidado.**

No permanece actualmente una actuación pendiente propia del ciclo de elaboración, construcción, revisión o consolidación de DS-006.

Una modificación posterior deberá iniciarse únicamente cuando aparezca:

* una nueva necesidad funcional;
* una modificación de una fuente responsable;
* una incidencia real;
* una corrección UML;
* o una evolución documental que afecte expresamente a DS-006.

Hasta entonces:

**DS-006 queda cerrado dentro de su ciclo documental actual.**

---

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
