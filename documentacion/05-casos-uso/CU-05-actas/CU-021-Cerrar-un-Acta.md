# CU-021 — Cerrar un Acta

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-021 — Cerrar un Acta |
| **Identificador** | `CU-021` |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-01 |
| **Última revisión** | 2026-10-03 |
| **Descripción** | Comprueba y formaliza el cierre general preservando recorrido y condiciones históricas. |
| **Documentos relacionados** | `CU-000` · `PRC-017` · `RF-000` · `DOM-002` · `DOM-003` · `DA-020` · `CU-009` · `CU-020` |
| **Dependencias** | `PRC-017` · `RF-ACT-006` · `RN-ACT-008` |
| **Palabras clave** | Acta, cierre, contexto histórico, Fecha funcional, condiciones, recorrido |

---

## Índice

- [1. Objetivo, actor y selección](#1-objetivo-actor-y-selección)
- [2. Alcance y fronteras](#2-alcance-y-fronteras)
- [3. Disparador y precondiciones](#3-disparador-y-precondiciones)
- [4. Flujo principal](#4-flujo-principal)
- [5. Alternativas](#5-alternativas)
- [6. Impedimentos y tratamiento](#6-impedimentos-y-tratamiento)
- [7. Postcondiciones](#7-postcondiciones)
- [8. Fuentes y correspondencia UML](#8-fuentes-y-correspondencia-uml)
- [9. Aceptación y estado](#9-aceptación-y-estado)
    - [9.1. Revisión documental cerrada](#91-revisión-documental-cerrada)
    - [9.2. Cierre y derivados](#92-cierre-y-derivados)

---

## 1. Objetivo, actor y selección

Cerrar un Acta cuando su recorrido general haya finalizado conforme a las condiciones históricamente aplicables y pueda conservarse contexto suficiente para interpretar el cierre.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-05-actas |
| Actor principal | Gestor bajo autorización efectiva para el cierre concreto |
| Actores secundarios | Ninguno confirmado; Acta y AlumnoActa son contexto, no actores |
| Resultado | Cierre formalizado y comunicado; cierre previo informado sin duplicación; o cierre no realizado con su motivo |

PRC-017 admite distintos orígenes; este CU delimita la solicitud manual del Gestor conforme a CU-000 §9.5 bis. No convierte otros procesos o automatismos en actores externos sin interacción confirmada. La creación/preparación pertenece a CU-009 y la determinación académica individual a CU-020.

Se compara con candidatos de Persona y contactos aún necesitados de delimitación: el cierre dispone de objetivo directo en PRC-017, RF-ACT-006 y RN-ACT-008 y de fuentes para sus decisiones. Se selecciona por cobertura y madurez, no por número ni proximidad al CU anterior.

## 2. Alcance y fronteras

Comprende autorización, identificación inequívoca, consulta del cierre previo, recuperación del contexto histórico y del recorrido real, uso de situaciones académicas necesarias, consulta económica solo ante dependencia explícita, comprobación de suficiencia/coherencia y finalización general, Fecha funcional, formalización y fundamento histórico reconstruible.

Una actividad prevista no equivale a desarrollada; una actividad no desarrollada puede estar válidamente cancelada, sustituida o no ser exigible. La ausencia de información de una funcionalidad válidamente no aplicable no constituye por sí sola una condición pendiente. Configuracion no elimina obligaciones superiores y su evolución posterior no reinterpreta el recorrido histórico.

Acta cerrada no implica que todos los AlumnoActa hayan obtenido el Titulo o completado su recorrido individual. Tampoco implica ausencia universal de deuda. Las situaciones individuales y los hechos de actividades, Resultados, traslados y reconocimientos permanecen independientes.

Quedan fuera creación/adaptación de Acta, ejecución de actividades, determinación académica completa dentro del cierre, modificaciones de hechos para permitirlo, cobros, ajustes económicos, emisión de Titulo y reapertura o cancelación posterior no definidas. No se fija clase de cierre, enumeración de Estados ni persistencia técnica.

## 3. Disparador y precondiciones

**Disparador:** el Gestor solicita comprobar y formalizar el cierre del Acta.

**Precondiciones:** existe una referencia al Acta que se pretende cerrar y una identidad/contexto de actuación verificable. La identificación inequívoca, autorización, existencia de cierre previo, suficiencia del contexto y finalización del recorrido se comprueban durante la actuación. No se exige previamente que todos los alumnos estén aptos ni que el Acta ya resulte cerrable.

## 4. Flujo principal

1. El Gestor identifica el Acta y solicita el cierre.
2. El Sistema recupera la identificación mínima, comprueba autorización y que el Acta sea inequívoca.
3. Consulta el cierre previo y su coherencia con Estado y hechos para evitar otro cierre ordinario.
4. Para un Acta sin cierre previo, recupera condiciones históricamente aplicables, configuración funcional pertinente, actividades previstas y realmente desarrolladas y sus cambios, Fechas, Resultados y demás contexto necesario.
5. Cuando las reglas lo requieran, consume la situación académica de los AlumnoActa desde su fuente responsable, sin recalcularla o modificarla dentro del cierre.
6. Cuando exista una dependencia económica explícita, consulta únicamente la información necesaria del ámbito económico; no exige pago universal.
7. Valora exigibilidad de información, incidencias y coherencia. Distingue ausencias no exigibles de insuficiencia esencial y diferencias explicables de incoherencias impeditivas.
8. Con contexto suficiente, comprueba si el recorrido general ha finalizado conforme a las condiciones aplicables.
9. Cuando procede cerrar, el Gestor indica la Fecha funcional de cierre y el Sistema comprueba su significado y coherencia con los hechos necesarios del recorrido.
10. El Sistema formaliza el cierre conservando Fecha funcional, Resultado y Estado cuando corresponda como consecuencia del cierre; conserva el contexto y el fundamento histórico requerido.
11. Comunica el cierre y su alcance, manteniendo independientes las situaciones individuales y sin emitir Títulos.

## 5. Alternativas

| ID | Recorrido |
| --- | --- |
| A1 | Cierre funcional previo coherente: informa del existente y conserva su histórico sin generar otro. |
| A2 | No se necesita situación académica para interpretar el cierre: no se exige esa consulta. |
| A3 | No existe dependencia económica explícita: no se consulta ni condiciona el cierre por pagos internos. |
| A4 | Actividad cancelada, sustituida, modificada o no exigible: interpreta el recorrido y conserva su explicación; no declara automáticamente incumplimiento. |
| A5 | Información complementaria ausente o diferencia no impeditiva: permite el cierre si las reglas y el contexto esencial lo permiten, conservando la incidencia relevante. |
| A6 | AlumnoActa con situación pendiente, desfavorable o recorrido especial: conserva su situación; no impide automáticamente el cierre general. |

## 6. Impedimentos y tratamiento

| ID | Causa y efecto |
| --- | --- |
| E1 | Falta autorización o Acta no identificable: no formaliza; comunica el impedimento sin alterar su situación funcional. |
| E2 | Estado cerrado sin cierre reconstruible o cierre funcional con Estado incompatible: trata la inconsistencia sin generar segundo cierre ni reapertura. |
| E3 | Información esencial ausente o incoherencia impeditiva: conserva el motivo y remite la resolución al ámbito responsable, sin inventar hechos. |
| E4 | Recorrido general no finalizado o condición realmente exigible que impide finalizar: cierre no realizado. |
| E5 | Fecha funcional incompatible con el recorrido: no formaliza un cierre incoherente ni altera Fechas históricas. |

Cuando corresponda, el motivo y origen de la actuación no realizada deben conservarse con acceso acorde a la autorización. No se fuerza a registrar un cierre efectivo para documentar un intento. Una actuación posterior se somete de nuevo a las comprobaciones; no se define un circuito técnico de reintentos.

## 7. Postcondiciones

En cierre realizado, puede reconstruirse Acta, condiciones aplicadas, actividades desarrolladas y sus cambios relevantes, Fecha funcional, Resultado, Estado cuando exista, contexto de AlumnoActa necesario y autor de la actuación cuando corresponda. Auditoria complementa este fundamento y no lo sustituye.

En cierre previo informado, permanece el hecho original. En impedimento, no se crea cierre efectivo ni se modifican situaciones individuales, actividades, condiciones o Fechas para producir un resultado favorable. Los cambios posteriores no reescriben silenciosamente el significado histórico.

## 8. Fuentes y correspondencia UML

| Fuente | Aplicación |
| --- | --- |
| PRC-017 §§1–4 y §§8–10 | Cierre general, contexto histórico, actividades, condiciones, Fecha, impedimentos y cierre previo |
| RF-ACT-006 | Finalización general con actividades y condiciones reconstruibles y situaciones individuales independientes |
| RN-ACT-002/003/008, RN-ALU-012 | Condiciones concretas y conservación histórica; separación del recorrido individual |
| PRC-007 y CU-020 | Situación académica como entrada; no como subproceso reconstruido en este CU |
| DOM-003 §§4.2/4.3 y §11.16 | Participaciones independientes y economía separada salvo regla explícita |
| RN-NOR-004/006, RN-CFG-002, RN-AUD-001 | Contexto histórico, mínimos obligatorios y trazabilidad |
| CU-000 §9.5 bis | Actor Gestor de gestión y control bajo autorización efectiva |

**Use Case:** Cerrar un Acta.

**Documentation exacta:** Permite al Gestor autorizado comprobar la finalización del recorrido general de un Acta y formalizar su cierre con Fecha funcional y contexto histórico, sin modificar situaciones académicas individuales ni deducir obtención del Titulo, y conservando el motivo cuando el cierre no puede realizarse.

**Actor:** reutilizar Gestor con su descripción general. **Association:** Gestor — Cerrar un Acta, sin nombre visible. **Documentation exacta:** El Gestor solicita el cierre del Acta, indica la Fecha funcional cuando procede y recibe el cierre realizado, el cierre previo existente o el impedimento dentro de su autorización efectiva.

No se confirma include o extend con CU-020 ni con casos productores de hechos: consumir información no establece esas relaciones. El Use Case y su Association se preparan para futura vista temática; no se crea UCD aislado.

**DA-020** aporta las ramas de autorización, contexto, cierre previo, consultas condicionales, suficiencia, recorrido y Fecha. **DS:** evaluado; no se crea por ahora porque esta primera delimitación no añade un intercambio temporal específico que el DA no permita comprender con suficiente claridad. Una futura colaboración detallada podrá justificarlo sin reservar identificador ni inventar servicios técnicos.

## 9. Aceptación y estado

1. El cierre pertenece al Acta identificada y consume su contexto histórico.
2. Autorización no sustituye posibilidad funcional de cierre.
3. No se duplica un cierre previo ni se inventa reapertura.
4. Planificación y ejecución permanecen diferenciadas.
5. No aplicabilidad y ausencia no exigible no equivalen a incumplimiento.
6. La suficiencia y las incidencias se valoran por su efecto real conforme a reglas.
7. Fecha funcional, Estado, Resultado e histórico permanecen diferenciados.
8. El cierre no modifica situaciones individuales ni emite Títulos o resuelve economía.

### 9.1. Revisión documental cerrada

Revisados los 48 criterios de CU-000 §25, según aplicabilidad:

| Criterios | Comprobación y resultado |
| --- | --- |
| 1–10 | Objetivo autónomo de cierre, Gestor externo bajo autorización, granularidad y frontera; sin duplicar creación del Acta ni determinación individual. Conformes. |
| 11–17 | Disparador, precondiciones, flujo ordinario, alternativas, impedimentos y postcondiciones permiten identificar los tres desenlaces. Conformes. |
| 18–25 | PRC-017, RF-ACT-006, RN-ACT-002/003/008, RN-ALU-012, RN-NOR-004/006, RN-CFG-002, RN-AUD-001 y DOM-003 respaldan contexto histórico, separación individual y consultas exigibles; histórico independiente de Auditoria y comunicación funcional. Conformes. |
| 26–34 | Relaciones funcionales separadas de include/extend, sin relaciones artificiales, tecnología prematura ni dependencia de documentación anterior. Conformes; uso histórico no necesario en esta unidad. |
| 35–42 | DA justificado y contrastado; DS evaluado sin aportación temporal adicional concreta que justifique crearlo ahora; UCD y reutilización material diferidos a futura vista temática. Documentation canónica y guía coherentes. |
| 43–48 | Identidad, nomenclatura, versión, índices y evolución coordinados. Sin cuestiones funcionales impeditivas. Los pendientes de materialización de la guía CU no impiden consolidar la especificación funcional. |

Se ha contrastado con NOM-001 §§13–14, NOM-002, NOM-004 y los principios de ARQ-000 de fuente responsable e independencia entre conocimiento funcional y herramienta.

### 9.2. Cierre y derivados

**Estado: 1.0 — Consolidado.** Revisión documental cerrada el 2026-10-03. DA-020 y su guía quedan Consolidados 1.0 con contraste material cerrado mediante imagen corregida y fav(8).xmi. La guía CU conserva 0.1 En elaboración únicamente por materialización y contraste del Use Case y Association en futura vista temática; su revisión documental está cerrada.

Guías derivadas: implementación del caso de uso (referencia de trabajo: `../../implementacion/visual-paradigm/casos-uso/CU-021-Implementacion-Visual-Paradigm.md`) y construcción de DA-020 (referencia de trabajo: `../../implementacion/visual-paradigm/diagramas-actividad/DA-020-Implementacion-Visual-Paradigm.md`). Fuentes responsables y especificación canónica mantienen la autoridad semántica.
