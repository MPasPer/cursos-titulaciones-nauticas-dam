# DA-020 — Cerrar un Acta

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-020 — Cerrar un Acta.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-020 — Cerrar un Acta |
| **Identificador** | `DA-020` |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-01 |
| **Última revisión** | 2026-10-03 |
| **Descripción** | Representa condiciones de cierre, consultas condicionales y conservación histórica. |
| **Documentos relacionados** | `CU-021` · `DA-000` · `PRC-017` · `RF-000` · `DOM-002` · `DOM-003` |
| **Dependencias** | `PRC-017` · `RF-ACT-006` · `RN-ACT-008` |
| **Palabras clave** | Acta, cierre, contexto histórico, Fecha funcional, condiciones, recorrido |

---

## Índice

- [1. Propósito y nivel](#1-propósito-y-nivel)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Alternativas y convergencias](#3-alternativas-y-convergencias)
- [4. Revisión y estado](#4-revisión-y-estado)
    - [4.1. Revisión documental cerrada](#41-revisión-documental-cerrada)
    - [4.2. Evidencia material y cierre](#42-evidencia-material-y-cierre)

---

## 1. Propósito y nivel

**Nivel:** funcional o conceptual. Particiones: Gestor y Sistema. Fuente principal CU-021; PRC-017 §§1–4/8–10, RF-ACT-006 y RN-ACT-008 justifican las decisiones. No se generan hechos académicos ni se define reapertura. Códigos auxiliares fuera de nombres y Documentation UML.

**Documentation del diagrama:** Representa la comprobación y formalización del cierre general de un Acta distinguiendo autorización, cierre previo, contexto histórico, consultas realmente exigibles, suficiencia, finalización y Fecha funcional, preservando situaciones individuales e histórico.

**Documentation de Gestor:** Representa a quien solicita el cierre y aporta su Fecha funcional bajo autorización efectiva.

**Documentation de Sistema:** Representa la comprobación del recorrido y condiciones históricas, la formalización del cierre y la conservación y comunicación de su fundamento.

## 2. Nodos y recorrido canónico

| Paso | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Comienza la solicitud de cierre general de un Acta. | N02 |
| N02 | Gestor · Action | Solicitar cierre del Acta | El Gestor identifica el Acta y solicita comprobar y formalizar su cierre bajo autorización efectiva. | N03 |
| N03 | Sistema · Action | Recuperar identificación del Acta | Recupera la identificación mínima del Acta y el contexto necesario para comprobar la autorización y evitar una actuación sobre una referencia ambigua. | N04 |
| N04 | Sistema · Decision Node | ¿Está autorizada la actuación? | Comprueba la autorización efectiva para esta actuación de cierre sin sustituir la comprobación funcional del recorrido. | [sí] N05; [no] N25 |
| N05 | Sistema · Decision Node | ¿Es inequívoca la identificación del Acta? | Comprueba que puede identificarse un Acta concreta sobre la que realizar la comprobación de cierre. | [sí] N06; [no] N25 |
| N06 | Sistema · Action | Consultar cierre previo | Recupera si existe un cierre funcional anterior y su coherencia con el Estado y los hechos necesarios para interpretarlo. | N07 |
| N07 | Sistema · Decision Node | ¿Qué situación de cierre existe? | Distingue cierre previo coherente, ausencia de cierre previo e inconsistencia entre cierre, Estado e histórico; no permite un segundo cierre ordinario. | [cierre previo coherente] N08; [sin cierre previo] N09; [inconsistente] N25 |
| N08 | Sistema · Action | Comunicar cierre existente | Informa del cierre funcional previo y su contexto sin duplicarlo ni inventar reapertura o corrección posterior. | N28 |
| N09 | Sistema · Action | Recuperar condiciones y recorrido histórico | Recupera condiciones realmente aplicables, configuración funcional histórica pertinente, actividades previstas y desarrolladas, cancelaciones o sustituciones, Fechas y Resultados sin reinterpretarlos desde valores actuales. | N10 |
| N10 | Sistema · Decision Node | ¿Se necesita situación académica individual? | Determina si las reglas y el contexto exigen conocer la situación académica de los AlumnoActa para interpretar el cierre general. | [sí] N11; [no] N12 |
| N11 | Sistema · Action | Obtener situaciones académicas pertinentes | Obtiene las determinaciones individuales necesarias desde su fuente responsable sin recalcularlas dentro del cierre ni exigir que todos hayan obtenido el Titulo. | N12 |
| N12 | Sistema · Merge Node | Reunir contexto académico | Reúne las alternativas de situación académica consultada o consulta no necesaria antes de continuar con la comprobación general. | N13 |
| N13 | Sistema · Decision Node | ¿Existe dependencia económica explícita? | Comprueba si una regla concreta exige información económica para el cierre; no convierte deuda ni ausencia de gestión económica interna en impedimento universal. | [sí] N14; [no] N15 |
| N14 | Sistema · Action | Consultar condición económica exigible | Consulta únicamente la información económica requerida por la regla aplicable sin crear obligaciones, registrar pagos ni realizar ajustes. | N15 |
| N15 | Sistema · Merge Node | Reunir contexto económico | Reúne la consulta económica exigible y su omisión válida cuando no existe dependencia explícita. | N16 |
| N16 | Sistema · Action | Valorar suficiencia y coherencia | Valora información esencial y complementaria e incidencias según su efecto sobre el cierre; no confunde ausencia no exigible con insuficiencia ni diferencia explicable con incoherencia impeditiva. | N17 |
| N17 | Sistema · Decision Node | ¿Es suficiente y coherente el contexto? | Comprueba que puede interpretarse el recorrido, las actividades desarrolladas y las condiciones aplicadas sin información esencial ausente ni incoherencia que impida una decisión válida. | [sí] N18; [no] N25 |
| N18 | Sistema · Decision Node | ¿Ha finalizado el recorrido general? | Determina finalización según hechos y condiciones aplicables sin deducirla de Fecha prevista, Estado, última actividad o titulación de todos los alumnos. | [sí] N19; [no] N25 |
| N19 | Gestor · Action | Indicar Fecha funcional de cierre | El Gestor indica la Fecha en que corresponde considerar cerrado el recorrido general del Acta, diferenciándola de marcas técnicas y Fechas previstas. | N20 |
| N20 | Sistema · Action | Comprobar Fecha funcional | Comprueba el significado y la coherencia de la Fecha de cierre con los hechos necesarios del recorrido, sin alterar Fechas históricas para ocultar contradicciones. | N21 |
| N21 | Sistema · Decision Node | ¿Es coherente la Fecha de cierre? | Determina si la Fecha funcional permite formalizar el cierre de forma consistente con el recorrido comprobado. | [sí] N22; [no] N25 |
| N22 | Sistema · Action | Formalizar cierre del Acta | Formaliza el cierre válido con Fecha funcional y Resultado, actualizando Estado cuando corresponda como consecuencia del cierre y manteniendo independientes las situaciones académicas individuales. | N23 |
| N23 | Sistema · Action | Conservar contexto e histórico de cierre | Conserva o permite reconstruir condiciones aplicadas, actividades desarrolladas, cambios, contexto individual pertinente, Fecha, Resultado y autor de la actuación cuando corresponda, sin depender exclusivamente de Auditoria. | N24 |
| N24 | Sistema · Action | Comunicar cierre realizado | Comunica el cierre general y su alcance sin emitir Títulos, modificar situaciones académicas individuales ni resolver hechos económicos automáticamente. | N28 |
| N25 | Sistema · Merge Node | Reunir impedimentos de cierre | Reúne causas alternativas de falta de autorización, identificación, coherencia histórica, información, finalización o Fecha que impiden esta actuación sin sincronizarlas. | N26 |
| N26 | Sistema · Action | Conservar motivo de cierre no realizado | Conserva cuando corresponda el motivo, origen y contexto de la actuación no realizada conforme a la autorización sin crear un cierre efectivo ni modificar el recorrido. | N27 |
| N27 | Sistema · Action | Comunicar cierre no realizado | Comunica la causa por la que no se formaliza el cierre y el ámbito responsable de resolverla cuando proceda, sin inventar reapertura ni alterar hechos. | N28 |
| N28 | Sistema · Activity Final Node | Fin | Concluye la actuación con cierre realizado, cierre previo informado o cierre no realizado comunicado. | — |

## 3. Alternativas y convergencias

Tres Merge Nodes reúnen contexto académico, contexto económico e impedimentos. Las acciones tienen una sola entrada de control: no reciben directamente caminos alternativos que deban sincronizarse. No hay concurrencia, Fork ni Join. Los tres desenlaces llegan por separado al Activity Final Node.

La rama inconsistente de cierre previo incluye Estado cerrado sin cierre funcional reconstruible y cierre funcional con Estado incompatible. Se conserva el histórico y se comunica la necesidad de resolver la inconsistencia, sin producir otro cierre.

La consulta académica utiliza determinaciones desde su fuente; no ejecuta aquí todo CU-020. La consulta económica solo procede con dependencia explícita. Las incidencias no impeditivas se conservan en el contexto: no hay una política universal que obligue a resolver toda diferencia antes de cerrar.

## 4. Revisión y estado

### 4.1. Revisión documental cerrada

Revisados los 43 criterios de DA-000 §19, según aplicabilidad:

| Criterios | Comprobación y resultado |
| --- | --- |
| 1–6 | Necesidad, fuente CU-021 y fuentes de cierre identificadas; nivel funcional coherente. No se requiere documentación histórica. |
| 7–14 | Acciones, Documentation, decisiones y guardas expresan comportamiento respaldado por PRC-017 y reglas; sin códigos internos en nombres ni descripciones UML. Conformes. |
| 15–19 | Alternativas y tres Merge Nodes explícitos; acciones con entrada única, sin Fork/Join ni concurrencia artificial. Conformes. |
| 20–23 | Dos particiones funcionales; Gestor aporta Fecha, Sistema comprueba y formaliza. Sin clases, actores ni componentes inventados. Conformes. |
| 24–31 | Impedimentos y tres desenlaces diferenciados; actividades canceladas son contexto histórico, no cancelación automática de esta actuación. Sin protocolo de reapertura, cancelación manual o fallos técnicos inventados. Intento, autorización y cierre efectivo separados. |
| 32–34 | Trazabilidad suficiente y guía secuencial con Documentation y conexiones por nombre junto a cada paso; comprobación por tres bloques. Conformes. |
| 35–40 | Imagen corregida y fav(8).xmi confirman tipos, nombres, Documentation, guardas, extremos y pertenencias; diagrama y particiones documentados. Contraste material cerrado. |
| 41–43 | El DA aclara las ramas del cierre; identidad estable y estado propagado al índice e inventario. Conformes. |

Contraste transversal: CU-021, PRC-017, RF-ACT-006, RN-ACT-002/003/008, RN-ALU-012, RN-NOR-004/006, RN-CFG-002, RN-AUD-001, DOM-003, NOM-001, NOM-002, NOM-004 y principios de ARQ-000. La guía es copia operativa subordinada, no fuente funcional paralela.

### 4.2. Evidencia material y cierre

**Estado: 1.0 — Consolidado.** Revisión documental y contraste material cerrados el 2026-10-03: 28 nodos, dos particiones, 36 Control Flows, ocho Decision Nodes y tres Merge Nodes. La imagen DA-020 corregida y fav(8).xmi confirman Reunir contexto académico y Reunir contexto económico como Merge Nodes, y la pertenencia de Indicar Fecha funcional de cierre a Gestor. Las tres correcciones detectadas en fav(7).xmi están resueltas; no quedan cambios materiales pendientes.

Existe la representación Activity Diagram DA-020 — Cerrar un Acta en Visual Paradigm 17. Guía específica de construcción (referencia de trabajo: `../../../implementacion/visual-paradigm/diagramas-actividad/DA-020-Implementacion-Visual-Paradigm.md`).

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
