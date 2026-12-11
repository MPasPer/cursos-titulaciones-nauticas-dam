# DA-028 — Registrar una compensación económica

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-028 — Registrar una compensación económica.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-028 — Registrar una compensación económica |
| **Identificador** | DA-028 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-05 |
| **Última revisión** | 2026-10-05 |
| **Descripción** | Representa el registro de una compensación económica mediante controles de autorización, suficiencia y validez, conservación del nuevo hecho y sus antecedentes, tratamiento contable interno cuando corresponda e interpretación posterior del efecto económico. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · PRC-015 · RF-000 · DOM-002 · DOM-003 · CU-029 · DA-028 |
| **Dependencias** | RF-ECO-006/001/002/002A/005 · RN-ECO-008/001/002/002A/006/007 · PRC-015 §§8.25–8.36 · DOM-003 §§11.1/11.5–11.7.1/11.14–11.16 |
| **Palabras clave** | compensación económica, antecedentes, Pago, ApunteContable, ApunteCausante, Fecha, Tipo, histórico |

## Índice

- [1. Propósito, alcance y fuentes](#1-propósito-alcance-y-fuentes)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Estado y correspondencia material](#4-estado-y-correspondencia-material)
- [5. Revisión global y primera consolidación](#5-revisión-global-y-primera-consolidación)

---

## 1. Propósito, alcance y fuentes

Nivel funcional o conceptual. Tipo UML: Activity Diagram. Fuente principal [CU-029](../../../05-casos-uso/CU-10-economia/CU-029-Registrar-una-compensacion-economica.md). RF-ECO-006, RN-ECO-008 y PRC-015 §§8.35/8.36 sustentan compensación y antecedentes; §§8.25–8.32 y DOM-003 §§11.6/11.7 sustentan tratamiento interno condicionado. Clasificación, seguridad e histórico conforme a CU-029 §7. No representa negociación de acuerdos indeterminados, política general ni ejecución bancaria.

**Documentation exacta del diagrama:**

> Representa el registro de una compensación económica mediante controles de autorización, suficiencia y validez, conservación del nuevo hecho y sus antecedentes, tratamiento contable interno cuando corresponda e interpretación posterior del efecto económico.

**Documentation exacta de la partición Gestor:**

> Representa a quien solicita y precisa una propuesta de compensación económica bajo contexto de gestión y autorización efectiva específicos.

**Documentation exacta de la partición Sistema:**

> Representa comprobación de admisibilidad, antecedentes y reglas, conservación de compensación y tratamiento interno exigible, histórico, interpretación económica posterior y comunicación del resultado o impedimento.

## 2. Nodos y recorrido canónico

Referencias auxiliares solo para trazabilidad documental; no incorporarlas a nombres ni Documentation. Cada salida indica también el nombre del destino.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Comienza una solicitud de registro de una compensación económica bajo contexto de gestión. | N02 — Solicitar registro de compensación |
| N02 | Gestor · Action | Solicitar registro de compensación | Gestor solicita conservar una compensación e identifica ámbito y hechos económicos informados que la motivan. | N03 — Identificar ámbito y antecedentes de compensación |
| N03 | Sistema · Action | Identificar ámbito y antecedentes de compensación | Identifica contexto mínimo y referencias a hechos económicos para comprobar acceso sin dar por autorizada, admitida o registrada la compensación. | N04 — ¿Está autorizado el registro de compensación? |
| N04 | Sistema · Decision Node | ¿Está autorizado el registro de compensación? | Comprueba autorización efectiva para registrar esta compensación en el ámbito correspondiente sin atribuir permisos universales a Gestor. | [sí] N05 — Precisar propuesta de compensación; [no] N18 — Reunir impedimentos de compensación |
| N05 | Gestor · Action | Precisar propuesta de compensación | Gestor aporta qué se compensa, motivo, importe, Fechas funcionales, participantes, referencias y fundamento de la propuesta. | N06 — Recuperar antecedentes y reglas de compensación |
| N06 | Sistema · Action | Recuperar antecedentes y reglas de compensación | Recupera hechos e importes pertinentes, compensaciones, devoluciones y ajustes anteriores, acuerdos exigibles y reglas aplicables sin sustituir antecedentes. | N07 — ¿Es suficiente el contexto de compensación? |
| N07 | Sistema · Decision Node | ¿Es suficiente el contexto de compensación? | Comprueba suficiencia de antecedentes, información, acuerdos exigibles, importe, Fechas y reglas para valorar la compensación y su tratamiento interno completo sin inventar datos o fundamento. | [sí] N08 — Valorar compensación y tratamiento contable; [no] N18 — Reunir impedimentos de compensación |
| N08 | Sistema · Action | Valorar compensación y tratamiento contable | Valora admisibilidad de la combinación concreta de hechos e importes, ámbito autorizado, compatibilidad, motivo, Fechas, operaciones previas, duplicidad, relaciones y efecto imprescindible; determina tratamiento interno, datos, causantes y movimiento del mismo hecho ya conservado cuando exista. | N09 — ¿Es válido el registro de compensación? |
| N09 | Sistema · Decision Node | ¿Es válido el registro de compensación? | Comprueba validez y conservación del nuevo hecho y su conjunto exigible; una intención, regla insuficiente, efecto imprescindible indeterminado o propuesta duplicada impiden registrar. | [sí] N10 — Registrar nuevo hecho de compensación; [no] N18 — Reunir impedimentos de compensación |
| N10 | Sistema · Action | Registrar nuevo hecho de compensación | Conserva una compensación económica con identidad propia, qué se compensa, motivo, importe, Fechas, efectos y relaciones necesarias sin reescribir la obligación originaria ni otros antecedentes. | N11 — ¿Requiere movimiento contable interno? |
| N11 | Sistema · Decision Node | ¿Requiere movimiento contable interno? | Consulta el tratamiento interno suficientemente determinado y validado antes del registro; distingue movimiento exigible de ausencia justificada sin decidir por la mera denominación externa. | [sí] N12 — Conservar movimiento y causantes de compensación; [no] N13 — Conservar fundamento sin movimiento interno |
| N12 | Sistema · Action | Conservar movimiento y causantes de compensación | Conserva el ApunteContable correspondiente, nuevo cuando sea necesario, con naturaleza, concepto, importe, Fechas y causantes pertinentes, al menos uno y exactamente uno principal, sin duplicar un movimiento del mismo hecho ni reutilizar el antecedente original distinto. | N14 — Reunir tratamiento contable de compensación |
| N13 | Sistema · Action | Conservar fundamento sin movimiento interno | Conserva el fundamento validado de que la compensación no requiere registro en el circuito contable interno, sin crear un movimiento artificial ni omitir una consecuencia exigible. | N14 — Reunir tratamiento contable de compensación |
| N14 | Sistema · Merge Node | Reunir tratamiento contable de compensación | Reúne alternativamente conservación de movimiento interno y ausencia justificada, sin sincronización ni ejecución de ambos tratamientos. | N15 — Conservar trazabilidad de compensación |
| N15 | Sistema · Action | Conservar trazabilidad de compensación | Conserva qué se compensa, motivo, regla aplicada, contexto, autor, referencias, datos y resultado para reconstruir el nuevo hecho y sus antecedentes, con Auditoria complementaria. | N16 — Determinar situación económica posterior |
| N16 | Sistema · Action | Determinar situación económica posterior | Interpreta la situación económica desde el conjunto de hechos aplicables, incluida la compensación, y conserva efecto conocido o límites sin revertir una compensación válida ni cambiar automáticamente situación académica. | N17 — Comunicar compensación registrada |
| N17 | Sistema · Action | Comunicar compensación registrada | Informa del registro, alcance del tratamiento interno y efecto conocido o límites, sin afirmar Pago, devolución material, transferencia o satisfacción de una obligación por el mero registro. | N21 — Fin |
| N18 | Sistema · Merge Node | Reunir impedimentos de compensación | Reúne acceso denegado, contexto insuficiente y registro inválido como alternativas sin registrar compensación ni modificar antecedentes. | N19 — Conservar motivo de compensación no registrada |
| N19 | Sistema · Action | Conservar motivo de compensación no registrada | Conserva cuando corresponda motivo y contexto dentro del acceso permitido, sin crear la compensación propuesta ni negar automáticamente hechos ocurridos fuera del Sistema. | N20 — Comunicar compensación no registrada |
| N20 | Sistema · Action | Comunicar compensación no registrada | Comunica impedimento y que el registro no se realizó, sin ejecutar negociación, transferencia, devolución o reparación automática. | N21 — Fin |
| N21 | Sistema · Activity Final Node | Fin | Finaliza la actuación con compensación registrada o no registrada y conserva el alcance del resultado comunicado. | Sin salida |

## 3. Decisiones y convergencias

Tres decisiones previas comprueban autorización, suficiencia y validez; sus negativas convergen en Reunir impedimentos de compensación. La cuarta decisión utiliza el tratamiento interno ya determinado y validado; ambas ramas convergen en Reunir tratamiento contable de compensación. No añade una valoración incierta después de anunciar un registro completo.

Ambos son Merge Nodes, no Join Nodes; no existe concurrencia, Fork o sincronización. Cada Action tiene una entrada. Inicio no tiene entrada y Fin recibe los dos resultados sin salida. Se conserva el nuevo hecho junto con todo el conjunto exigible; el orden conceptual no prescribe transacciones, rollback ni ejecución parcial técnica.

Interpretación posterior con límites no revierte compensación válida ni admite omitir información imprescindible de la compensación. No registrar en Sistema tampoco prueba que la compensación material no haya ocurrido.

## 4. Estado y correspondencia material

1.0 Consolidado tras fase persistida 0.1 En revisión y revisión global 2026-10-05.

Imagen DA-028 — Registrar una compensación económica.jpg y fav(10).xmi contrastados: 21 nodos, dos particiones, 24 Control Flows, cuatro Decision Nodes y dos Merge Nodes, sin diferencias en nombres, tipos, Documentation del diagrama, particiones y nodos, pertenencias, extremos y guardas. Cada Action tiene una entrada; Inicio no tiene entrada y Fin no tiene salida. Revisión visual conforme, con recorrido, guardas, alternativas contables y convergencias legibles.

Sin diferencias, correcciones materiales pendientes ni cambios necesarios en Visual Paradigm. CU-029 y guía DA también 1.0 Consolidados; guía CU pendiente únicamente de materialización y contraste en futura vista temática. DS evaluado sin nuevo identificador. La cuarta decisión consulta el tratamiento previamente validado, sin añadir incertidumbre imprescindible después de registrar.

## 5. Revisión global y primera consolidación

Fuentes vigentes comprobadas: CU-000 §25 (1.0, revisión guardada 8), DA-000 §19 (1.0, 13), DS-000 §5, PRC-015 (1.1 Consolidado, 3), RF-000 (0.9 En revisión, 25), DOM-002 (0.9 En revisión, 28), DOM-003 (1.2 Consolidado, 38), ARQ-000 §21.18 (1.1 En revisión, 3), NOM-001 §§13/14.4 (1.3, 4), NOM-002 (1.0, 6) y NOM-004 §§8–10 (1.1, 7). Las fuentes En revisión conservan su estado; el cierre de esta unidad no las consolida.

RF-ECO-006 y RN-ECO-008 aportan expresamente registrar compensaciones sin reescribir antecedentes. PRC-015 §8.35 exige que las reglas permitan compensar y conservar qué se compensa, por qué, importe, Fecha y efectos; DOM-003 §11.14 impide modificar retrospectivamente la obligación de origen. Se particulariza registro manual de una combinación concreta admitida, sin definir política completa ni negociación de acuerdos todavía indeterminados. RF-ECO-001/002, PRC-015 §§8.25–8.32 y DOM-003 §§11.6/11.7 sustentan consecuencia interna condicionada y causantes pertinentes, sin movimientos artificiales ni duplicación del mismo hecho. RF-ECO-005, RN-ECO-006/007, PRC-015 §8.36 y DOM-003 §§11.15/11.16 sustentan interpretación conjunta e independencia académica. Clasificaciones diferenciadas y extensibles mediante Tipo conforme a RF-ECO-002A, RN-ECO-002A y DOM-003 §11.7.1; autorización e histórico conforme a fuentes responsables de CU-029 §7.

Evaluados individualmente **43 criterios de DA-000 §19: 39 conformes y cuatro no aplicables** (17, 25, 26 y 36). No se añaden concurrencia, cancelación, interrupción o notas para forzar aplicabilidad.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Controles previos y consecuencia interna alternativa justifican claridad adicional. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 identifica CU-029 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | RF-ECO-006, PRC-015, RN/DOM, seguridad, clasificación e histórico identificados en DA y CU. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | No se incorpora comportamiento antiguo como autoridad; fuentes activas responsables. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual y Activity Diagram. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Representación funcional sustentada, sin solución técnica anticipada. |
| 7 | las actividades tienen un significado claro; | Conforme | 21 nombres legibles y Documentation funcional propia de cada nodo. |
| 8 | la granularidad resulta coherente; | Conforme | Granularidad de controles, nuevo hecho, tratamiento interno condicionado, trazabilidad, interpretación y resultados. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | fav(10).xmi confirma Documentation exacta de acciones y restantes nodos. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía sitúa Documentation junto a cada elemento durante creación; material recibido conforme. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Autorización, suficiencia, validez y necesidad de movimiento interno son condiciones reales. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | RF-ECO-006/RN-ECO-008 y PRC-015 sustentan compensación e histórico; PRC-015 §8.25 sustenta consecuencia interna. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | Guardas [sí]/[no] comprensibles en extremos correctos y conformes en imagen y fav(10).xmi. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | Sin códigos auxiliares en nombres o Documentation; N solo referencia documental de tabla. |
| 15 | las alternativas relevantes están representadas; | Conforme | Tres impedimentos previos y tratamiento interno alternativo representados, sin reversión implícita por límites posteriores. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | Dos Merge Nodes reúnen alternativas contables e impedimentos, con una salida cada uno. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin concurrencia: no hay Fork ni Join. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Merge alternativo diferente de sincronización; cada Action tiene una entrada. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | Sin concurrencia ni mecanismos técnicos anticipados. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | Gestor solicita y precisa; Sistema controla, registra, conserva, interpreta y comunica. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Particiones representan responsabilidades, no clases ni componentes. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Gestor mantiene nombre canónico; la partición explica actuación concreta sin redefinir Actor. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | No se inventan actores bancarios, destinatarios ni clase CompensacionEconomica sin fuente funcional. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Acceso denegado, contexto insuficiente y registro inválido confluyen y comunican no registro. |
| 25 | las cancelaciones se diferencian de los fallos; | No aplicable | Sin cancelación funcional definida; negociación y acuerdos todavía indeterminados quedan fuera. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | Sin interrupción definida; Fin cierra resultados ordinarios alternativos. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Registro realizado o no realizado derivado del recorrido, con alcance económico comunicado. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Intención, coexistencia de cantidades o saldo a favor no autorizan ni hacen efectiva automáticamente una compensación. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | Propuesta diferente de hecho conservado; no registro en Sistema no niega automáticamente hechos externos. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Límites globales posteriores no revierten compensación válida; elementos imprescindibles ausentes impiden registro completo. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin transacciones, rollback, persistencia o algoritmos técnicos prescritos. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | CU-029 §7 y DA §1 trazan compensación, consecuencia interna, antecedentes, seguridad, Tipo e histórico. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | Guía secuencial aporta tipo, partición, nombre, Documentation y extremos por nombre en cada paso. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Guía §3 organiza comprobación por bloques; contraste material y corrección cerrados antes del cierre formal. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen permite seguir recorrido, guardas, alternativas contables, convergencias e impedimentos sin ambigüedad relevante. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | Sin notas UML; comportamiento expresado mediante nodos y flujos. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | XMI confirma 21 nodos, dos particiones, 24 flujos, cuatro decisiones y dos Merge Nodes sin diferencias. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Revisión visual complementada por comprobación estructural; XMI no sustituye imagen. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente, guía y modelo coinciden en nombres, Documentation, tipos, pertenencias, extremos y guardas. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen DA-028 y fav(10).xmi identificados como evidencia de la materialización responsable. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Aclara admisibilidad previa, qué se compensa, efecto imprescindible, tratamiento interno condicionado y resultados finales. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-028 y Registrar una compensación económica estables, con numeración independiente de CU-029. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario coordinados a Consolidado y relacionados con CU-029. |

La revisión mantiene íntegramente nombres, tipos, descripciones, particiones, flujos y guardas ya construidos y contrastados. No requiere reconstruir el diagrama.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
