# DA-019 — Determinar la situación académica de un AlumnoActa

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-019 — Determinar la situación académica de un AlumnoActa.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-019 — Determinar la situación académica de un AlumnoActa |
| **Identificador** | `DA-019` |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-09-30 |
| **Última revisión** | 2026-10-01 |
| **Descripción** | Representa comprobación individual repetida y síntesis académica con límites y carácter final. |
| **Documentos relacionados** | `CU-020` · `DS-016` · `DA-000` · `PRC-007` · `RF-000` · `DOM-002` · `DOM-003` |
| **Dependencias** | `CU-020` · `DS-016` · `DA-000` |
| **Palabras clave** | actividad, AlumnoActa, aplicabilidad, síntesis, histórico |

---

## Índice

- [1. Propósito y frontera](#1-propósito-y-frontera)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Repetición, alternativas y fuentes](#3-repetición-alternativas-y-fuentes)
- [4. Revisión y estado](#4-revisión-y-estado)
- [5. Revisión documental formal](#5-revisión-documental-formal)

---

## 1. Propósito y frontera

Representar la determinación académica individual desde el conjunto de condiciones y hechos interpretables. No genera realizaciones, Resultados, reconocimientos o acreditaciones ni cierra el Acta.

**Nivel:** funcional o conceptual. **Particiones:** Gestor y Sistema. Códigos de paso auxiliares, fuera de nombres y Documentation UML.

**Documentation del diagrama:** Representa la determinación académica individual comprobando aplicabilidad y cumplimiento de las condiciones, sintetizando sus fundamentos y diferenciando situación final, situación en curso y limitaciones sin modificar hechos históricos.

**Documentation de Gestor:** Representa a quien solicita y recibe la determinación académica de una participación individual bajo autorización efectiva.

**Documentation de Sistema:** Representa la comprobación de condiciones y hechos, la síntesis académica y la conservación de sus fundamentos y limitaciones.

## 2. Nodos y recorrido canónico

| Paso | Partición y tipo | Nombre visible | Documentation exacta | Salida |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Comienza la determinación de la situación académica individual de una participación de Alumno en un Acta. | N02 |
| N02 | Gestor · Action | Solicitar determinación académica | El Gestor identifica la participación del Alumno en el Acta y solicita determinar su situación académica bajo autorización efectiva. | N03 |
| N03 | Sistema · Action | Recuperar contexto académico | Recupera la participación individual, el Acta y el Titulo y la información necesaria para interpretar el contexto académico correspondiente. | N04 |
| N04 | Sistema · Decision Node | ¿Está autorizada la actuación? | Comprueba la autorización efectiva para determinar la situación académica en el contexto individual indicado. | [sí] N05; [no] N30 |
| N05 | Sistema · Action | Identificar condiciones potenciales | Identifica las condiciones potencialmente relevantes desde las fuentes y el contexto académico e histórico, sin hacerlas exigibles automáticamente. | N06 |
| N06 | Sistema · Decision Node | ¿Es interpretable el contexto? | Comprueba que pueden identificarse la participación, el Titulo y las fuentes de condiciones necesarias para iniciar una comprobación contextual válida. | [sí] N07; [no] N30 |
| N07 | Sistema · Action | Preparar comprobación individual | Prepara la comprobación del conjunto de condiciones potenciales y su contexto temporal y normativo sin omitir categorías relevantes. | N08 |
| N08 | Sistema · Merge Node | Reunir inicio y continuación de comprobación | Reúne el comienzo de la comprobación y la continuación tras cada condición antes de decidir si quedan condiciones por comprobar. | N09 |
| N09 | Sistema · Decision Node | ¿Quedan condiciones por comprobar? | Determina si queda alguna condición del conjunto considerado cuya aplicabilidad y situación individual deban comprobarse. | [sí] N10; [no] N20 |
| N10 | Sistema · Action | Determinar aplicabilidad | Comprueba si la condición corresponde al contexto individual, considerando las reglas, Fechas, vigencia, ámbito y excepciones válidas pertinentes. | N11 |
| N11 | Sistema · Decision Node | ¿Es aplicable la condición? | Distingue condición aplicable, condición no aplicable y aplicabilidad no determinable con la información disponible. | [aplicable] N12; [no aplicable] N13; [indeterminada] N14 |
| N12 | Sistema · Action | Recuperar hechos y evidencias | Recupera los hechos válidos, Resultados, realizaciones, reconocimientos o acreditaciones que puedan justificar la condición dentro del contexto correspondiente. | N16 |
| N13 | Sistema · Action | Identificar condición no aplicable | Identifica la condición que no resulta exigible en este contexto sin tratarla como incumplida ni usarla para favorecer artificialmente la síntesis. | N18 |
| N14 | Sistema · Merge Node | Reunir límites de comprobación | Reúne la aplicabilidad indeterminada y la falta de hechos fiables como causas alternativas antes de identificar la información insuficiente o incoherente. | N15 |
| N15 | Sistema · Action | Identificar información insuficiente o incoherente | Identifica la información que impide comprobar aplicabilidad o cumplimiento, sin inventar satisfacción ni incumplimiento de la condición. | N18 |
| N16 | Sistema · Decision Node | ¿Permiten los hechos una comprobación fiable? | Comprueba correspondencia, validez, procedencia, evidencia, coherencia de Resultados y cumplimiento temporal necesarios para evaluar la condición. | [sí] N17; [no] N14 |
| N17 | Sistema · Action | Determinar cumplimiento de la condición | Determina la situación de la condición aplicable conforme a hechos válidos, diferenciando satisfacción, pendiente y no satisfacción cuando corresponda. | N18 |
| N18 | Sistema · Merge Node | Reunir comprobación de condición | Reúne como alternativas la condición evaluada, la no aplicable y la comprobación limitada por información insuficiente o incoherente. | N19 |
| N19 | Sistema · Action | Relacionar condición y fundamento | Mantiene el fundamento de la comprobación individual y las limitaciones detectadas para interpretar la síntesis sin modificar los hechos de origen. | N08 |
| N20 | Sistema · Action | Comprobar coherencia global | Comprueba conjuntamente las condiciones consideradas y su aplicación, los hechos y las limitaciones, evitando deducir la situación de una única actividad aislada. | N21 |
| N21 | Sistema · Decision Node | ¿Puede obtenerse una síntesis fiable? | Determina si la información conjunta permite una síntesis académica fiable sin omitir condiciones relevantes ni contradecir sus fundamentos. | [sí] N22; [no] N26 |
| N22 | Sistema · Action | Determinar síntesis académica | Obtiene la situación académica conjunta justificada por las condiciones comprobadas y sus hechos, diferenciando cumplimiento y condiciones pendientes o no satisfechas. | N23 |
| N23 | Sistema · Decision Node | ¿Puede considerarse situación final? | Comprueba si corresponde una determinación final o si la resolución de condiciones pendientes o de información puede modificar todavía la síntesis. | [sí] N24; [no] N25 |
| N24 | Sistema · Action | Identificar situación académica final | Identifica como final la determinación cuando las reglas y el conjunto comprobado lo permiten, sin equiparar carácter final a cumplimiento favorable u obtención del Titulo. | N27 |
| N25 | Sistema · Action | Identificar situación académica en curso | Identifica la síntesis disponible durante el recorrido como no final cuando su evolución todavía puede modificarla. | N27 |
| N26 | Sistema · Action | Delimitar síntesis parcial y limitaciones | Delimita qué puede conocerse y qué impide una conclusión global fiable, conservando las comprobaciones válidas sin declarar situación final. | N27 |
| N27 | Sistema · Merge Node | Reunir determinaciones | Reúne las alternativas de situación final, situación en curso y síntesis parcial limitada antes de conservar sus fundamentos. | N28 |
| N28 | Sistema · Action | Conservar trazabilidad e histórico | Conserva o permite reconstruir condiciones, hechos, Fechas, contexto normativo, fundamento y limitaciones necesarios, preservando determinaciones históricas cuando corresponda. | N29 |
| N29 | Sistema · Action | Comunicar determinación académica | Comunica al Gestor la determinación disponible, su carácter final o no final y las condiciones o limitaciones pertinentes, sin cerrar el Acta ni emitir el Titulo. | N32 |
| N30 | Sistema · Merge Node | Reunir impedimentos de inicio | Reúne los impedimentos de autorización o contexto que no permiten iniciar una determinación académica válida. | N31 |
| N31 | Sistema · Action | Comunicar impedimento de determinación | Comunica el impedimento de autorización o contexto sin atribuir una conclusión académica ni modificar antecedentes. | N32 |
| N32 | Sistema · Activity Final Node | Fin | Concluye la actuación con determinación académica comunicada o impedimento de inicio comunicado. | — |

## 3. Repetición, alternativas y fuentes

«Relacionar condición y fundamento» retorna a «Reunir inicio y continuación de comprobación», que conduce a «¿Quedan condiciones por comprobar?» después de cada condición, incluida la no aplicable o limitada por información. No se crea otro caso por iteración. La aplicabilidad indeterminada y el cumplimiento no comprobable llegan a la misma acción de limitación, que conserva cuál de esas causas ocurrió.

La síntesis fiable puede ser no final. El carácter final se decide por reglas y conjunto comprobado y no significa necesariamente favorable. Si falta información para una síntesis global fiable, se conserva y comunica la parte interpretable y sus límites, sin conclusión final ficticia. Los impedimentos de autorización o contexto previos a la comprobación permanecen separados de estas limitaciones académicas.

Cinco Merge Nodes reúnen el inicio y continuación del bucle, las causas alternativas de comprobación limitada, las alternativas de comprobación individual, las determinaciones y los impedimentos de inicio. No hay concurrencia, Fork ni Join. El recorrido mantiene la posibilidad de interpretar información limitada sin convertirla automáticamente en incumplimiento.

Fuentes: CU-020; PRC-007 §§2/5/8–10; RF-ALU-006; RN-ALU-012; RN-NOR-005/008; DOM-003 §§4.2/4.3, §§8.19–8.22 y §11.16. No se fija una entidad de síntesis, catálogo cerrado de Estados ni almacenamiento técnico.

## 4. Revisión y estado

La revisión formal de 2026-10-01 detecta que Identificar información insuficiente o incoherente recibía directamente dos Control Flows alternativos. Se incorpora Reunir límites de comprobación para reunirlos antes de la acción y evitar la sincronización implícita de entradas alternativas. No se modifica el comportamiento funcional de CU-020 ni la interacción de DS-016.

**Definición vigente:** 32 nodos, dos particiones, 39 Control Flows, siete decisiones y cinco Merge Nodes.

**Estado: 1.0 — Consolidado.** Revisión documental conforme a los 43 criterios de DA-000 §19 cerrada y contraste material actualizado completado el 2026-10-01 mediante imagen corregida y fav(6).xmi. Coinciden 32 nodos, dos particiones, 39 Control Flows, siete decisiones y cinco Merge Nodes, incluidos tipo, nombre y Documentation de Reunir límites de comprobación, pertenencia a Sistema y sus tres conexiones con guardas. Los restantes tipos, nombres, descripciones, pertenencias, extremos y guardas coinciden con la fuente canónica. DS-016 permanece conforme sin cambios respecto de fav(5).xmi. No se requieren correcciones adicionales en Visual Paradigm.


## 5. Revisión documental formal

Evaluados los 43 criterios de DA-000 §19 según aplicabilidad frente a CU-020, PRC-007, RF-ALU-006, RN-ALU-012, RN-NOR-005/008, DOM-003, DS-016, NOM-001, NOM-002, NOM-004 y ARQ-000.

| Criterios | Comprobación y resultado |
| --- | --- |
| 1–6 | Necesidad, fuentes, nivel y madurez coherentes: actividad funcional de determinación individual con repetición por condición. |
| 7–15 | Acciones y guardas comprensibles y documentadas; aplicabilidad y cumplimiento fiables o limitados conservan su causa y no inventan resultados. |
| 16–19 | Cinco Merge Nodes en la fuente actualizada. Corregida la omisión de convergencia antes de la acción de información insuficiente; sin Fork ni Join porque no existe concurrencia. |
| 20–23 | Gestor y Sistema separan responsabilidades sin inventar actores o clases. Gestor conserva la identidad compartida. |
| 24–30 | Impedimentos iniciales y limitaciones académicas diferenciados; intento no implica síntesis fiable. Cancelación e interrupción especial no son recorridos confirmados en este alcance. No se introduce modificación de hechos ni un fallo técnico nuevo. |
| 31–34 | Nivel independiente de tecnología y fuentes trazadas; guía lineal con Documentation y extremos completos. Construcción y comprobación por bloques. |
| 35–40 | Imagen corregida y fav(6).xmi confirman la materialización actualizada, incluido el Merge de límites y sus conexiones. La apariencia visual y el contraste estructural acreditan el mismo comportamiento que fuente y guía. |
| 41–43 | Diagrama útil para repetición, alternativas y síntesis; identidad estable e índice actualizado. Resultado de revisión: conforme documental y materialmente; Consolidado 1.0. |

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
