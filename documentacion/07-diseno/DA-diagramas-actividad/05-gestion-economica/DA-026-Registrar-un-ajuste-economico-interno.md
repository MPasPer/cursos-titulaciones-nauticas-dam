# DA-026 — Registrar un ajuste económico interno

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-026 — Registrar un ajuste económico interno.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-026 — Registrar un ajuste económico interno |
| **Identificador** | DA-026 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-05 |
| **Última revisión** | 2026-10-05 |
| **Descripción** | Representa el registro de un ajuste económico interno mediante controles de autorización, suficiencia y validez, creación de un nuevo movimiento y conservación de causantes y antecedentes, antes de interpretar su efecto y comunicar el resultado o impedimento. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · PRC-015 · RF-000 · DOM-002 · DOM-003 · CU-027 · DA-026 |
| **Dependencias** | RF-ECO-006/001/002/002A/005 · RN-ECO-008/001/002/002A/007 · PRC-015 §§1.9/8.25–8.33/8.36 · DOM-003 §§11.6/11.7/11.7.1 |
| **Palabras clave** | ajuste económico interno, ApunteContable, ApunteCausante, antecedentes, Fecha, Tipo, histórico |

## Índice

- [1. Propósito, alcance y fuentes](#1-propósito-alcance-y-fuentes)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Estado y correspondencia material](#4-estado-y-correspondencia-material)
- [5. Revisión global y primera consolidación](#5-revisión-global-y-primera-consolidación)

---

## 1. Propósito, alcance y fuentes

Nivel funcional o conceptual. Tipo UML: Activity Diagram. Fuente principal [CU-027](../../../05-casos-uso/CU-10-economia/CU-027-Registrar-un-ajuste-economico-interno.md). RF-ECO-006, RN-ECO-008 y PRC-015 §§1.9/8.33/8.36 sustentan ajuste y conservación de antecedentes; RF/RN/DOM y seguridad, clasificación e histórico conforme al CU. No representa ejecución bancaria ni toda devolución, compensación o corrección externa.

**Documentation exacta del diagrama:**

> Representa el registro de un ajuste económico interno mediante controles de autorización, suficiencia y validez, creación de un nuevo movimiento y conservación de causantes y antecedentes, antes de interpretar su efecto y comunicar el resultado o impedimento.

**Documentation exacta de la partición Gestor:**

> Representa a quien solicita y precisa un ajuste económico interno bajo contexto de gestión y autorización efectiva específicos.

**Documentation exacta de la partición Sistema:**

> Representa comprobación de antecedentes y reglas, registro del nuevo movimiento y causantes, conservación histórica, interpretación económica posterior y comunicación del resultado o impedimento.

## 2. Nodos y recorrido canónico

Referencias auxiliares solo para trazabilidad documental, sin incorporarlas a nombres ni Documentation. Cada salida indica el nombre del destino.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Comienza una solicitud de registro de un ajuste económico interno bajo contexto de gestión. | N02 — Solicitar registro de ajuste interno |
| N02 | Gestor · Action | Solicitar registro de ajuste interno | Gestor solicita conservar un ajuste económico interno e identifica el ámbito y la situación anterior que lo motiva. | N03 — Identificar ámbito y antecedentes del ajuste |
| N03 | Sistema · Action | Identificar ámbito y antecedentes del ajuste | Identifica contexto mínimo y referencias a antecedentes para comprobar acceso sin dar por autorizado, determinado o registrado el ajuste. | N04 — ¿Está autorizado el ajuste? |
| N04 | Sistema · Decision Node | ¿Está autorizado el ajuste? | Comprueba autorización efectiva para registrar un ajuste interno en este ámbito sin atribuir permisos universales a Gestor. | [sí] N05 — Precisar propuesta de ajuste interno; [no] N15 — Reunir impedimentos del ajuste |
| N05 | Gestor · Action | Precisar propuesta de ajuste interno | Gestor aporta motivo, hechos afectados, importe, Fecha, naturaleza y concepto, finalidad, contexto y causantes pertinentes del nuevo movimiento. | N06 — Recuperar antecedentes y reglas del ajuste |
| N06 | Sistema · Action | Recuperar antecedentes y reglas del ajuste | Recupera hechos anteriores, ajustes ya conservados y reglas para determinar el movimiento, sus relaciones históricas necesarias y causantes sin sustituir antecedentes. | N07 — ¿Es suficiente el contexto del ajuste? |
| N07 | Sistema · Decision Node | ¿Es suficiente el contexto del ajuste? | Comprueba suficiencia de antecedentes, reglas, importe, Fecha y datos imprescindibles para valorar el nuevo ajuste completo, sin inventar datos o fundamento. | [sí] N08 — Valorar ajuste y efecto interno; [no] N15 — Reunir impedimentos del ajuste |
| N08 | Sistema · Action | Valorar ajuste y efecto interno | Valora necesidad de corrección, ámbito autorizado de la propuesta, compatibilidad, importe, Fecha, efecto interno, duplicidad, causantes e histórico sin reescribir hechos anteriores. | N09 — ¿Es válido el ajuste propuesto? |
| N09 | Sistema · Decision Node | ¿Es válido el ajuste propuesto? | Comprueba que el nuevo movimiento interno, sus causantes y relaciones históricas exigibles son válidos y conservables; una propuesta duplicada o sin efecto interno no se registra. | [sí] N10 — Registrar nuevo movimiento de ajuste interno; [no] N15 — Reunir impedimentos del ajuste |
| N10 | Sistema · Action | Registrar nuevo movimiento de ajuste interno | Conserva un nuevo ApunteContable con identidad propia, naturaleza, concepto, importe, Fecha, finalidad y datos exigibles para representar el ajuste, sin reutilizar ni reescribir el antecedente. | N11 — Conservar causantes y relación con antecedentes |
| N11 | Sistema · Action | Conservar causantes y relación con antecedentes | Conserva al menos un ApunteCausante y exactamente uno principal, con los contextos pertinentes y relaciones necesarias para explicar qué hechos se corrigen o afectan, sin duplicar el movimiento. | N12 — Conservar trazabilidad del ajuste |
| N12 | Sistema · Action | Conservar trazabilidad del ajuste | Conserva origen, motivo, contexto, autor, referencias, importe, Fecha y resultado del nuevo ajuste sin depender exclusivamente de Auditoria para interpretar el histórico. | N13 — Determinar situación económica posterior |
| N13 | Sistema · Action | Determinar situación económica posterior | Interpreta situación económica desde el conjunto completo de hechos aplicables, incluidos antecedentes y ajuste, y conserva efecto conocido o límites sin revertir un ajuste válido ni cambiar automáticamente situación académica. | N14 — Comunicar ajuste interno registrado |
| N14 | Sistema · Action | Comunicar ajuste interno registrado | Informa del ajuste registrado y efecto conocido o límites sin afirmar devolución material, transferencia, compensación ejecutada, Pago o satisfacción por el mero registro. | N18 — Fin |
| N15 | Sistema · Merge Node | Reunir impedimentos del ajuste | Reúne autorización denegada, contexto insuficiente o ajuste inválido sin sincronizarlos ni registrar movimiento o modificar antecedentes. | N16 — Conservar motivo de ajuste no registrado |
| N16 | Sistema · Action | Conservar motivo de ajuste no registrado | Conserva cuando corresponda motivo y contexto dentro del acceso permitido, sin inventar ajuste ni alterar el hecho histórico. | N17 — Comunicar ajuste no registrado |
| N17 | Sistema · Action | Comunicar ajuste no registrado | Comunica impedimento y que la propuesta no se ha registrado, sin ejecutar automáticamente corrección, devolución o compensación. | N18 — Fin |
| N18 | Sistema · Activity Final Node | Fin | Finaliza la actuación con ajuste interno registrado o no registrado y conserva el significado del resultado comunicado. | Sin salida |

## 3. Decisiones y convergencias

Tres decisiones con guardas [sí]/[no] comprueban autorización, contexto y validez antes del nuevo movimiento. El efecto interno pertenece al alcance y se valida antes del registro; no se añade alternativa de movimiento externo dentro del mismo caso.

Reunir impedimentos del ajuste es Merge de tres alternativas con una salida. No Fork/Join ni concurrencia. Cada Action tiene una entrada; Inicio no tiene entrada y Fin recibe dos resultados sin salida. La interpretación posterior puede comunicar efecto conocido y límites sin borrar ni revertir un ajuste válido. Esto no permite registrar ajustes cuyos datos o efectos imprescindibles estén indeterminados. No se prescriben transacciones, rollback o borrado histórico.

## 4. Estado y correspondencia material

1.0 Consolidado tras fase persistida 0.1 En revisión y revisión global 2026-10-05.

Imagen DA-026 — Registrar un ajuste económico interno.jpg y fav(7).xmi contrastados: 18 nodos, dos particiones, 20 Control Flows, tres Decision Nodes y un Merge Node, sin diferencias en nombres, tipos, Documentation del diagrama, particiones y nodos, pertenencias, extremos y guardas. Cada Action tiene una entrada; Inicio no tiene entrada y Fin no tiene salida. Los tres impedimentos confluyen en Reunir impedimentos del ajuste. Revisión visual conforme, con cruces diferenciados mediante saltos de línea.

Sin diferencias, correcciones materiales pendientes ni cambios necesarios en Visual Paradigm. CU-027 y guía DA también 1.0 Consolidados; guía CU pendiente únicamente de materialización y contraste en futura vista temática. DS evaluado sin nuevo identificador.

## 5. Revisión global y primera consolidación

Fuentes vigentes comprobadas: CU-000 §25 (1.0, revisión guardada 8), DA-000 §19 (1.0, 13), DS-000 §5, PRC-015 (1.1 Consolidado, 3), RF-000 (0.9 En revisión, 25), DOM-002 (0.9 En revisión, 28), DOM-003 (1.2 Consolidado, 38), ARQ-000 §21.18 (1.1 En revisión, 3), NOM-001 §§13/14.4 (1.3, 4), NOM-002 (1.0, 6) y NOM-004 §§8–10 (1.1, 7). Las fuentes En revisión conservan su estado; el cierre de esta unidad no las consolida.

RF-ECO-006 y RN-ECO-008 sustentan explícitamente ajustes y conservación de antecedentes. PRC-015 §§1.9/8.33 y DOM-003 §11.6 requieren nuevos hechos y movimientos cuando corresponde efecto interno, sin reescritura; RF-ECO-001/002, PRC-015 §§8.25–8.32 y DOM-003 §§11.6/11.7 sustentan ApunteContable y causantes pertinentes. RF-ECO-005, RN-ECO-006/007 y PRC-015 §8.36 sustentan interpretar nuevamente el conjunto de hechos económicos, sin equivalencia automática con situación académica. PRC-015 §§8.34/8.35 conserva las fronteras de devolución y compensación. Clasificaciones diferenciadas y extensibles mediante Tipo conforme a RF-ECO-002A, RN-ECO-002A y DOM-003 §11.7.1; autorización e histórico conforme a fuentes responsables de CU-027 §7.

Evaluados individualmente **43 criterios de DA-000 §19: 39 conformes y cuatro no aplicables** (17, 25, 26 y 36). No se añaden concurrencia, cancelación, interrupción o notas para forzar aplicabilidad.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Controles previos, convergencia de impedimentos e interpretación posterior justifican claridad adicional. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 identifica CU-027 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | RF-ECO-006, PRC-015, RN/DOM, seguridad, clasificación e histórico identificados en DA y CU. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | No se incorpora comportamiento antiguo como autoridad; fuentes funcionales vigentes responsables. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual y Activity Diagram. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Representación funcional sustentada, sin solución técnica anticipada. |
| 7 | las actividades tienen un significado claro; | Conforme | 18 nombres legibles y Documentation propia funcional de cada nodo. |
| 8 | la granularidad resulta coherente; | Conforme | Granularidad de controles, movimiento nuevo, causantes, trazabilidad, interpretación y resultados. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | fav(7).xmi confirma Documentation exacta de acciones y restantes nodos. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía sitúa Documentation junto a cada elemento durante construcción; material recibido conforme. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Autorización, suficiencia del contexto y validez de la propuesta son condiciones funcionales reales. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | RF-ECO-006/RN-ECO-008 y PRC-015 sustentan ajuste válido e histórico; seguridad sustenta autorización. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | Guardas [sí]/[no] comprensibles y en extremos correctos, contrastadas con imagen y XMI. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | Sin códigos auxiliares en nombres o Documentation; N solo referencia documental de tabla. |
| 15 | las alternativas relevantes están representadas; | Conforme | Tres impedimentos previos, registro válido e interpretación con límites representados sin reversión implícita. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | Reunir impedimentos del ajuste es un Merge Node de tres alternativas y una salida. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin concurrencia: no hay Fork ni Join. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Merge reúne alternativas, no sincroniza; cada Action tiene una entrada. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | Sin concurrencia ni mecanismos técnicos anticipados. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | Gestor solicita y precisa; Sistema controla, registra, conserva, interpreta y comunica. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Particiones representan responsabilidades, no clases ni componentes. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Gestor mantiene nombre canónico; partición explica actuación concreta sin redefinir Actor. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | No se inventan actores por antecedentes, Pagos, obligados o ejecución bancaria fuera del alcance. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Denegación, contexto insuficiente y ajuste inválido confluyen y comunican no registro. |
| 25 | las cancelaciones se diferencian de los fallos; | No aplicable | Sin cancelación funcional definida dentro de este registro; no se inventa reparación automática. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | Sin interrupción definida; Fin cierra resultados ordinarios alternativos. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Ajuste registrado o no registrado derivado de las ramas; alcance económico comunicado. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Solicitud y propuesta no equivalen a movimiento registrado, devolución o satisfacción. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | Propuesta distinta de nuevo hecho conservado; impedimento no modifica antecedentes. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Límites del análisis posterior no revierten ajuste válido; falta de elementos imprescindibles impide declarar registro completo. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin transacciones, rollback, persistencia, clases técnicas o algoritmos prescritos. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | CU-027 §7 y DA §1 trazan ajuste, causantes, antecedentes, autorización, Tipo e histórico. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | Guía secuencial aporta tipo, partición, nombre, Documentation y extremos con sus nombres en cada paso. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Guía §3 permite revisión por bloques; contraste material documentado antes de cierre formal. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen legible; tres negativas convergen en Merge y los cruces se distinguen mediante saltos de línea. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | Sin notas UML; comportamiento expresado mediante nodos y flujos. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | XMI confirma 18 nodos, dos particiones, 20 flujos, tres decisiones y un Merge, sin diferencias. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Revisión visual complementada por contraste estructural; XMI no sustituye imagen. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente, guía y modelo coinciden en nombres, Documentation, tipos, pertenencias, extremos y guardas. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen DA-026 y fav(7).xmi identificados como evidencia de materialización de la fuente. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Aclara controles previos, creación del nuevo hecho, conservación de antecedentes e interpretación posterior. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-026 y Registrar un ajuste económico interno estables; numeración independiente de CU-027. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario coordinados a Consolidado y relacionados con CU-027. |

La revisión mantiene íntegramente nombres, tipos, descripciones, particiones, flujos y guardas ya construidos y contrastados. No requiere reconstruir el diagrama.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
