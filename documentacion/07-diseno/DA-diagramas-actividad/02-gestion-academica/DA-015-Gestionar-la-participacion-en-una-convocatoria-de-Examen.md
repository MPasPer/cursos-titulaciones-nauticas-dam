# DA-015 — Gestionar la participación en una convocatoria de Examen

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-015 — Gestionar la participación en una convocatoria de Examen.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-015 — Gestionar la participación en una convocatoria de Examen |
| **Identificador** | `DA-015` |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-09-29 |
| **Última revisión** | 2026-09-29 |
| **Descripción** | Define las decisiones y recorridos de gestión de una participación individual en una convocatoria de Examen. |
| **Documentos relacionados** | `CU-016` · `PRC-006` · `DA-000` · `RF-000` · `DOM-003` · `DS-015` |
| **Dependencias** | `CU-016` · `PRC-006` · `DA-000` |
| **Palabras clave** | AlumnoActa, convocatoria, participación, decisión, actividad, histórico |

---

## Índice

1. [Propósito y frontera](#1-propósito-y-frontera)
2. [Construcción secuencial del flujo canónico](#2-construcción-secuencial-del-flujo-canónico)
3. [Ramas y objetos que requieren atención](#3-ramas-y-objetos-que-requieren-atención)
4. [Revisión](#4-revisión)
5. [Revisión documental final](#5-revisión-documental-final)

---

## 1. Propósito y frontera

Representar desde la solicitud del Gestor hasta el desenlace la selección de convocatoria efectiva, las comprobaciones, la constitución o actualización de la participación y la conservación de hechos realmente producidos. El diagrama no ejecuta el Examen ni registra su Resultado académico. La admisión y la presentación no se presuponen en una inscripción inicial.

**Nivel de representación:** funcional o conceptual. Las acciones y particiones expresan responsabilidades del recorrido, sin comprometer clases, servicios ni operaciones técnicas.

**Particiones:** `Gestor` y `Sistema`. Los objetos del dominio y el organismo competente no son particiones humanas nuevas. La falta de autorización se diferencia de la invalidez funcional.

**Documentation canónica del diagrama:** Representa la gestión de una participación individual en la convocatoria oficial de Examen efectivamente utilizada, desde la solicitud y las comprobaciones aplicables hasta la conservación de hechos administrativos o la comunicación del impedimento, sin inferir Resultado académico.

**Documentation de `Gestor`:** Representa la intervención funcional de quien solicita y confirma la gestión de una participación individual dentro de su ámbito de autorización efectiva.

**Documentation de `Sistema`:** Representa las comprobaciones de acceso y validez, la conservación de la participación y la comunicación del desenlace, sin sustituir los hechos administrativos por Resultados académicos.

## 2. Construcción secuencial del flujo canónico

La tabla fija el orden de creación: cada salida conduce al paso citado; las ramas de rechazo se reservan hasta `N18`, y el éxito continúa en `N17`. Los identificadores son referencias de construcción, **no nombres ni Documentation de nodos**. La descripción de cada nodo se copia sin prefijo de código interno.

| Paso | Partición y nodo UML | Nombre visible | Documentation del nodo | Salida |
| --- | --- | --- | --- | --- |
| N01 | Inicio | Inicio | Comienza la actuación para gestionar una participación individual en una convocatoria de Examen. | N02 |
| N02 | Gestor · Acción | Solicitar gestión de participación | El Gestor identifica el AlumnoActa y solicita constituir o actualizar su participación en una convocatoria concreta. | N03 |
| N03 | Sistema · Acción | Recuperar contexto académico y convocatorias | El Sistema identifica el Titulo y Examen aplicables, las convocatorias posibles, la previsión del Acta y las participaciones anteriores. | N04 |
| N04 | Gestor · Acción | Indicar convocatoria y hechos | El Gestor indica la convocatoria efectivamente utilizada y los hechos de participación que desea conservar en esta actuación. | N05 |
| N05 | Sistema · Decisión | ¿Está autorizada la actuación? | Comprueba la autorización efectiva para gestionar esta participación sin confundirla con la validez de sus condiciones académicas. | [sí] N06; [no] N18 |
| N06 | Sistema · Decisión | ¿Es aplicable el Examen y válida la convocatoria? | Comprueba la correspondencia con el Titulo, la vigencia, el ámbito y la Normativa de la convocatoria elegida; la previsión del Acta no obliga a usarla. | [sí] N07; [no] N18 |
| N07 | Sistema · Acción | Comprobar condiciones de la actuación | Comprueba las Fechas, Plazos, condiciones administrativas, Documentos, tasa y lugares que sean exigibles para el hecho solicitado. | N08 |
| N08 | Sistema · Decisión | ¿Se satisfacen las condiciones exigibles? | Decide si el hecho concreto puede conservarse conforme a las condiciones aplicables sin imponer hechos futuros todavía inexistentes. | [sí] N09; [no] N18 |
| N09 | Sistema · Acción | Buscar participación equivalente | Localiza una participación anterior del mismo AlumnoActa en la convocatoria efectiva para evitar duplicar el mismo hecho. | N10 |
| N10 | Sistema · Decisión | ¿Existe esa participación? | Distingue una evolución del registro ya existente de una participación nueva; otra convocatoria conserva su propio recorrido. | [existe] N11; [ausente] N12 |
| N11 | Sistema · Acción | Recuperar participación existente | Recupera la participación y su histórico para incorporar únicamente hechos posteriores válidos, sin sobrescribir la procedencia anterior. | N13 |
| N12 | Sistema · Acción | Preparar nueva participación | Prepara la relación individual con la convocatoria efectiva sin copiar automáticamente la previsión del Acta a otros alumnos. | N13 |
| N13 | Sistema · Unión | Reunir recorridos de participación | Reúne la participación ya existente y la preparación de una nueva antes de comprobar los hechos indicados. | N14 |
| N14 | Sistema · Decisión | ¿Son coherentes los hechos indicados? | Comprueba por separado inscripción, admisión, presentación, no presentación, incidencia, fechas y lugar, sin deducir Resultado académico de ellos. | [sí] N15; [no] N18 |
| N15 | Gestor · Acción | Confirmar actuación | El Gestor confirma los datos verificados y el hecho administrativo concreto que procede conservar. | N16 |
| N16 | Sistema · Acción | Conservar participación y contexto | Constituye o actualiza AlumnoActaConvocatoria y conserva los hechos comprobados, su contexto temporal, documental y territorial y el histórico funcional. | N17 |
| N17 | Sistema · Acción | Comunicar participación gestionada | Comunica la convocatoria efectiva y la situación administrativa registrada sin afirmar que exista Resultado académico, superación u obtención del Titulo. | N20 |
| N18 | Sistema · Unión | Reunir impedimentos | Reúne recorridos alternativos que impiden consolidar el hecho solicitado para comunicar la causa correspondiente sin sincronizar actividades concurrentes. | N19 |
| N19 | Sistema · Acción | Comunicar impedimento | Comunica la falta de autorización o la condición incumplida sin consolidar un hecho inválido ni alterar una participación anterior válida. | N20 |
| N20 | Fin | Fin | Concluye la actuación conservando el desenlace y la trazabilidad que resulte exigible. | — |

El nodo de unión `N13` recibe exclusivamente las dos ramas alternativas de `N10` y entrega un único flujo a `N14`. `N18` recibe las salidas negativas de `N05`, `N06`, `N08` y `N14`. El éxito y el impedimento desembocan por separado en el final; no se reúnen antes de comunicar el desenlace.

Las guardas `[sí]`, `[no]`, `[existe]` y `[ausente]` se sitúan en los flujos salientes de las decisiones, nunca en el nombre de la acción siguiente. `N13` y `N18` son nodos de unión (`Merge Node`), no barras de sincronización (`Join Node`).

## 3. Ramas y objetos que requieren atención

| Variante | Ubicación | Regla representada |
| --- | --- | --- |
| Convocatoria distinta de la prevista | N06–N12 | La selección individual válida prevalece; la previsión del Acta no crea participaciones automáticas. |
| Inscripción sin admisión todavía | N07, N14, N16 | Solo se conserva la inscripción ocurrida. |
| Admisión provisional, definitiva o no admisión | N14, N16 | Se registra la situación respaldada por su fuente sin derivar Resultado. |
| Lugar asignado y lugar efectivo distintos | N07, N14, N16 | Ambos hechos se mantienen cuando sean relevantes y válidos. |
| Presentación o no presentación | N14, N16 | Se conserva el hecho correspondiente sin crear un Resultado artificial. |
| Repetición en otra convocatoria | N09–N12 | Se constituye otra participación y se preserva la anterior. |
| Incidencia o condición incumplida | N07–N08 o N14–N19 | Se impide el hecho incompatible; los hechos anteriores válidos permanecen. |

No se representa una supuesta ejecución simultánea de inscripción, admisión y presentación. Las actualizaciones sucesivas recorren el mismo objetivo en distintos momentos. Tampoco se prescribe una estructura de clases, pantalla o servicio.

## 4. Revisión

El DA se justifica por decisiones de autorización, aplicabilidad, condiciones, duplicación y coherencia, así como por el resultado de rechazo distinto del éxito. Su contenido es canónico y sirve para crear el elemento `Activity Diagram` en orden secuencial. La guía específica de Visual Paradigm presenta cada paso con sus conexiones y `Documentation`.

La primera imagen y `fav(20260929-120613).xmi` revelaron que `Indicar convocatoria y hechos` estaba en la partición `Sistema`. La imagen corregida `DA-015 — Gestionar la participación en una convocatoria de Examen(1).jpg` y `fav(20260929-131151).xmi` confirman su traslado a `Gestor`. El contraste actual verifica los 20 nodos, sus nombres y descripciones, las dos particiones, los 24 flujos y las guardas de las cinco decisiones. La vista gráfica confirma la lectura de los recorridos y que las dos convergencias son uniones de alternativas, sin barras de concurrencia. La revisión frente a `DA-000 §19`, `NOM-002`, `NOM-004`, `CU-016` y `PRC-006` no revela otra discrepancia material en este alcance.

El contraste material de DA-015 queda cerrado. **Estado documental: 1.0 — Consolidado**, tras cerrar la revisión documental del caso y del recorrido, además del contraste material ya registrado.


## 5. Revisión documental final

Revisión cerrada el 2026-09-29 conforme a los 43 criterios de `DA-000 §19`, CU-016 consolidado, PRC-006, RF-EVA-004/005/006, RN-EVA-005/006/007/009/010, NOM-001, NOM-002, NOM-004 y la separación de fuentes de ARQ-000.

| Criterios | Comprobación y resultado |
| --- | --- |
| 1–6 | Necesidad de representar decisiones y alternativas justificada, fuentes identificadas y nivel funcional declarado. |
| 7–15 | Acciones, condiciones, guardas, documentación y alternativas coherentes con el hecho solicitado; no se impone admisión o presentación en una inscripción inicial. |
| 16–23 | Dos Merge Nodes reúnen alternativas; no hay concurrencia inventada. Gestor y Sistema son responsabilidades, no clases técnicas. |
| 24–30 | Rechazo de autorización e incompatibilidad funcional diferenciados. Hechos anteriores válidos preservados; intento de modificación distinto del hecho conservado. No se añade una cancelación obligatoria sin fuente funcional. |
| 31–34 | Sin decisiones técnicas prematuras; guía secuencial con extremos y Documentation exacta de cada nodo, trazada a la fuente. |
| 35–40 | Contraste conjunto de imagen corregida y XMI: 20 nodos, dos particiones, 24 flujos, nombres, descripciones y guardas; corrección de partición cerrada. |
| 41–43 | El diagrama aporta claridad respecto del CU, conserva su identidad y figura en el índice de familia. |

No se detectan discrepancias documentales bloqueantes. La revisión no modifica nombres, Documentation ni conexiones ya contrastadas en Visual Paradigm. **Resultado: 1.0 — Consolidado.**

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
