# DA-018 — Definir y mantener las condiciones de obtención de un Titulo

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-018 — Definir y mantener las condiciones de obtención de un Titulo.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-018 — Definir y mantener las condiciones de obtención de un Titulo |
| **Identificador** | `DA-018` |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-09-30 |
| **Última revisión** | 2026-09-30 |
| **Descripción** | Define el recorrido de condiciones generales y la preservación histórica. |
| **Documentos relacionados** | `CU-019` · `DA-000` · `PRC-001` · `RF-000` · `DOM-002` · `DOM-003` |
| **Dependencias** | `CU-019` · `DA-000` |
| **Palabras clave** | Titulo, condiciones, actividad, mínimos, vigencia, histórico |

---

## Índice

- [1. Propósito y frontera](#1-propósito-y-frontera)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones, convergencias y trazabilidad](#3-decisiones-convergencias-y-trazabilidad)
- [4. Revisión y estado](#4-revisión-y-estado)

---

## 1. Propósito y frontera

Representar el establecimiento o revisión de condiciones generales de obtención de un Titulo, con alternativas de contexto inicial o previo y exigencia de Examen. No representa cumplimiento individual, preparación de un Acta ni otorgamiento del Titulo.

**Nivel:** funcional o conceptual. **Particiones:** Gestor y Sistema. Los códigos de paso son auxiliares de lectura y construcción, fuera de nombres y Documentation UML.

**Documentation del diagrama:** Representa la definición inicial o revisión de condiciones generales de obtención de un Titulo, comprobando fuentes, Examen exigible, coherencia, mínimos y preservación del contexto histórico antes de conservar el conjunto.

**Documentation de Gestor:** Representa a quien solicita, define y confirma las condiciones generales del Titulo bajo autorización efectiva.

**Documentation de Sistema:** Representa las comprobaciones y la conservación de condiciones generales y su evolución sin modificar automáticamente contextos históricos.

## 2. Nodos y recorrido canónico

| Paso | Partición y tipo | Nombre visible | Documentation exacta | Salida |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Comienza la definición o revisión de las condiciones generales de obtención de un Titulo. | N02 |
| N02 | Gestor · Action | Solicitar definición o revisión | El Gestor identifica el Titulo y solicita establecer o revisar sus condiciones generales dentro de su ámbito de autorización efectiva. | N03 |
| N03 | Sistema · Action | Recuperar Titulo y contexto | Recupera el Titulo y la información contextual necesaria para identificar las condiciones generales y su evolución previa, cuando exista. | N04 |
| N04 | Sistema · Decision Node | ¿Está autorizada la actuación? | Comprueba la autorización efectiva para definir o revisar las condiciones generales del Titulo en el contexto indicado. | [sí] N05; [no] N23 |
| N05 | Gestor · Action | Aportar fuentes y aplicación | El Gestor identifica las fuentes que justifican las condiciones y el cambio, cuando exista, e indica su vigencia y ámbito de aplicación necesarios. | N06 |
| N06 | Sistema · Decision Node | ¿Son suficientes las fuentes y el contexto? | Comprueba que las fuentes, la vigencia y el ámbito permiten interpretar las condiciones y que la definición inicial o revisión solicitada corresponde al contexto recuperado. | [sí] N07; [no] N23 |
| N07 | Sistema · Decision Node | ¿Qué actuación se necesita? | Distingue la definición inicial del conjunto y la revisión de condiciones generales ya existentes. | [definición inicial] N08; [revisión] N09 |
| N08 | Sistema · Action | Preparar definición inicial | Prepara el contexto de definición inicial sin atribuir condiciones idénticas a todos los Títulos ni crear exigencias sin fundamento. | N10 |
| N09 | Sistema · Action | Recuperar condiciones anteriores | Recupera las condiciones generales anteriores y sus referencias de aplicación para preparar una evolución interpretable sin sustituir contextos históricos. | N10 |
| N10 | Sistema · Merge Node | Reunir contextos de definición | Reúne las alternativas de definición inicial y revisión antes de establecer el conjunto propuesto. | N11 |
| N11 | Gestor · Action | Definir condiciones aplicables | El Gestor define los requisitos, prerrequisitos con su momento de exigencia, formación, prácticas y demás condiciones realmente aplicables, distinguiendo obligaciones mínimas y aspectos cuya variación esté permitida. | N12 |
| N12 | Sistema · Decision Node | ¿Se exige Examen? | Distingue si el Examen forma parte de las condiciones justificadas de obtención del Titulo. | [sí] N13; [no] N14 |
| N13 | Gestor · Action | Definir exigencia y estructura de Examen | El Gestor define las condiciones generales de Examen y los módulos o materias únicamente cuando sean necesarios, sin registrar convocatorias ni Resultados individuales. | N15 |
| N14 | Sistema · Action | Preparar conjunto sin exigencia de Examen | Prepara el conjunto propuesto sin una exigencia artificial de Examen, preservando las condiciones anteriores y sus contextos históricos cuando existan. | N15 |
| N15 | Sistema · Merge Node | Reunir condiciones de evaluación | Reúne las alternativas con y sin exigencia de Examen antes de comprobar el conjunto de condiciones. | N16 |
| N16 | Sistema · Action | Comprobar coherencia y mínimos | Comprueba suficiencia y compatibilidad del conjunto, pertenencia de sus condiciones, vigencia y ámbito, respeto de obligaciones y mínimos y variación permitida. | N17 |
| N17 | Sistema · Decision Node | ¿Es válido el conjunto? | Determina si el conjunto es interpretable y coherente con las fuentes aplicables sin contradicciones ni reducción de obligaciones o mínimos exigibles. | [sí] N18; [no] N23 |
| N18 | Sistema · Decision Node | ¿Se conserva el contexto histórico? | Comprueba que puede conservarse la relación entre condiciones anteriores y propuestas sin modificar automáticamente condiciones de Actas ni hechos históricos. | [sí] N19; [no] N23 |
| N19 | Sistema · Action | Presentar condiciones verificadas | Presenta al Gestor el conjunto comprobado, las fuentes, la aplicación y la evolución respecto de condiciones anteriores cuando corresponda. | N20 |
| N20 | Gestor · Action | Confirmar condiciones | El Gestor confirma el conjunto verificado y su aplicación para conservarlo como condiciones generales del Titulo. | N21 |
| N21 | Sistema · Action | Conservar condiciones y evolución | Conserva las condiciones generales, sus fuentes, vigencia y ámbito y la evolución necesaria, manteniendo interpretable el contexto de Actas y hechos anteriores. | N22 |
| N22 | Sistema · Action | Comunicar condiciones conservadas | Comunica el conjunto general conservado y su aplicación sin afirmar cumplimiento individual, crear un Acta ni otorgar el Titulo. | N25 |
| N23 | Sistema · Merge Node | Reunir impedimentos | Reúne los rechazos de autorización, fuentes o contexto, validez del conjunto y preservación histórica como alternativas sin concurrencia. | N24 |
| N24 | Sistema · Action | Comunicar impedimento | Comunica por qué no puede conservarse un conjunto válido y preserva las condiciones y antecedentes existentes. | N25 |
| N25 | Sistema · Activity Final Node | Fin | Concluye la actuación con condiciones generales conservadas o impedimento comunicado. | — |

## 3. Decisiones, convergencias y trazabilidad

Seis Decision Nodes distinguen autorización, fuentes/contexto, modalidad, exigencia de Examen, validez y preservación histórica. Tres Merge Nodes reúnen definición inicial/revisión, evaluación con/sin Examen y cuatro impedimentos alternativos. No existe concurrencia y no se utilizan Join Nodes.

La definición de categorías no requiere un recorrido separado por cada tipo de condición: «Definir condiciones aplicables» incorpora solo las justificadas, con los prerrequisitos y sus momentos de exigencia y prácticas pertinentes. La rama de Examen se explicita porque determina si debe prepararse estructura evaluativa. Una revisión sin Examen no elimina automáticamente hechos históricos producidos con condiciones anteriores.

Fuentes: CU-019; PRC-001 §§8–10; RF-TIT-001/002/003; RN-TIT-001/002/003/004; RN-NOR-001/002/003/004/006/008; DOM-003 §§6.1/6.2/6.9 y §§8.16–8.18. La evolución conserva fuentes, vigencia y ámbito sin imponer una técnica de versionado.

## 4. Revisión y estado

**Contraste material cerrado el 2026-09-30:** se han revisado la imagen de DA-018 y `fav(1).xmi`, exportación adjunta correspondiente a este contraste. Coinciden los 25 nodos, sus tipos, nombres y Documentation, las dos particiones con sus pertenencias y descripciones y los 30 Control Flows con sus extremos y guardas. También coincide la Documentation del diagrama. El XMI confirma seis Decision Nodes y tres Merge Nodes; las cuatro ramas de impedimento convergen como alternativas sin concurrencia.

La revisión visual permite seguir definición inicial y revisión, Examen exigible o no exigible, comprobación de validez, preservación histórica y confirmación. Los cruces de líneas están diferenciados de las conexiones y no introducen convergencias adicionales. No se requieren cambios en Visual Paradigm para cerrar el contraste actual.

**Revisión documental formal de 2026-09-30 — DA-000 §19:** evaluados los 43 criterios según su aplicabilidad.

| Criterios | Evidencia y dictamen |
| --- | --- |
| 1–8 | Necesidad real por modalidad, Examen y límites de aplicación; CU-019 como fuente principal con PRC, RF, RN y DOM identificados. Nivel funcional o conceptual y granularidad coherentes. Conforme; no se activa comportamiento histórico. |
| 9–15 | Documentation exacta en los 25 nodos; seis decisiones justificadas y guardas comprensibles. Definición inicial, revisión, Examen exigible y rechazo representados, sin códigos internos en nombres o descripciones UML. Conforme. |
| 16–23 | Tres Merge Nodes reúnen alternativas; no hay concurrencia ni Join/Fork. Particiones Gestor/Sistema expresan responsabilidades y no crean componentes técnicos o actores nuevos. Conforme; sincronización concurrente no aplicable. |
| 24–30 | Cuatro rechazos preservan el contexto anterior. Confirmación y conservación se diferencian del intento; comunicación solo después de conservar. No existe cancelación, interrupción o fallo transversal específico confirmado que justifique inventar otra rama. Conforme al alcance actual. |
| 31–34 | No se anticipa almacenamiento o versionado físico; fuentes trazadas. Guía secuencial con tipo, partición, nombre, Documentation y extremos por nombre en cada paso. Conforme. |
| 35–40 | Imagen revisada y XMI estructural contrastado: 25 nodos, dos particiones, 30 flujos, seis decisiones y tres Merge Nodes coinciden. Cruces diferenciados de conexiones; no se necesitan notas para sustituir comportamiento. Conforme. |
| 41–43 | El diagrama aclara contextos inicial y previo, Examen y preservación histórica; identidad estable e inventario actualizado. Conforme. |

La comprobación «¿Se conserva el contexto histórico?» expresa la viabilidad de conservar el contexto al registrar el conjunto, no una modificación ya realizada. En definición inicial no exige un antecedente ficticio; en revisión preserva las condiciones históricas de Actas y hechos anteriores. Esta interpretación corresponde a CU-019 y a las fuentes citadas, sin modificar nodos, Documentation ni conexiones.

Revisión transversal conforme a NOM-001, NOM-002, NOM-004 y ARQ-000: metadatos e índice completos, fuente canónica diferenciada de guía técnica, términos funcionales y ausencia de clases o mecanismos técnicos inventados. No se confirma un DS adicional por mera correspondencia numérica.

**Estado: 1.0 — Consolidado.** Revisión documental y contraste material cerrados; no se requieren cambios en Visual Paradigm.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
