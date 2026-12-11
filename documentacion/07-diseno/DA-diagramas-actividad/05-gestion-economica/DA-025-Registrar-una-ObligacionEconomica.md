# DA-025 — Registrar una ObligacionEconomica

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-025 — Registrar una ObligacionEconomica.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-025 — Registrar una ObligacionEconomica |
| **Identificador** | DA-025 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-05 |
| **Última revisión** | 2026-10-05 |
| **Descripción** | Representa el registro de una obligación económica mediante controles de autorización, suficiencia y validez, conservación de sus condiciones y Fechas y tratamiento contable interno cuando corresponda, antes de comunicar el registro o su impedimento. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · PRC-015 · RF-000 · DOM-002 · DOM-003 · CU-026 · DA-025 |
| **Dependencias** | PRC-015 §§8.1–8.11/8.25–8.29 · RF-ECO-001/002/002A/003/005 · RN-ECO-001/002/002A/003/004/005/007/008 · DOM-003 §§11/11.1/11.2/11.6/11.7 |
| **Palabras clave** | ObligacionEconomica, origen, condiciones económicas, Fecha, Tipo, ApunteContable, histórico |

## Índice

- [1. Propósito, alcance y fuentes](#1-propósito-alcance-y-fuentes)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Estado y correspondencia material](#4-estado-y-correspondencia-material)
- [5. Revisión global y primera consolidación](#5-revisión-global-y-primera-consolidación)

---

## 1. Propósito, alcance y fuentes

Nivel funcional o conceptual. Tipo UML: Activity Diagram. Fuente principal [CU-026](../../../05-casos-uso/CU-10-economia/CU-026-Registrar-una-ObligacionEconomica.md). PRC-015 §§8.1–8.11/8.25–8.29 sustenta registro y consecuencia contable condicionada; RF/RN/DOM y seguridad, clasificación e histórico conforme al CU. No representa modificar o anular obligaciones, registrar Pagos ni modificar el hecho originador.

**Documentation exacta del diagrama:**

> Representa el registro de una obligación económica mediante controles de autorización, suficiencia y validez, conservación de sus condiciones y Fechas y tratamiento contable interno cuando corresponda, antes de comunicar el registro o su impedimento.

**Documentation exacta de la partición Gestor:**

> Representa a quien solicita y precisa el registro de una obligación económica bajo contexto de gestión y autorización efectiva específicos.

**Documentation exacta de la partición Sistema:**

> Representa comprobación del origen, reglas y condiciones, registro de la obligación y sus Fechas, tratamiento contable correspondiente, histórico y comunicación del resultado o impedimento.

## 2. Nodos y recorrido canónico

Referencias auxiliares solo para trazabilidad documental, sin incorporarlas a nombres ni Documentation. Cada salida indica el nombre del destino.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Comienza una solicitud de registro de una obligación económica bajo contexto de gestión. | N02 — Solicitar registro de obligación económica |
| N02 | Gestor · Action | Solicitar registro de obligación económica | Gestor solicita conservar una obligación económica e identifica el ámbito y su origen funcional informado. | N03 — Identificar ámbito y origen de la obligación |
| N03 | Sistema · Action | Identificar ámbito y origen de la obligación | Identifica el contexto mínimo y referencia al origen para comprobar acceso sin dar por determinada o registrada la obligación. | N04 — ¿Está autorizado el registro? |
| N04 | Sistema · Decision Node | ¿Está autorizado el registro? | Comprueba autorización efectiva para registrar en este ámbito sin deducir permisos universales de la condición de Gestor. | [sí] N05 — Precisar propuesta de obligación económica; [no] N18 — Reunir impedimentos del registro |
| N05 | Gestor · Action | Precisar propuesta de obligación económica | Gestor aporta origen, naturaleza o concepto, obligado, destinatario, importe o condición económica, Fechas, vencimiento y demás datos cuando corresponda; no todos son obligatorios en cualquier contexto. | N06 — Recuperar antecedentes y condiciones económicas |
| N06 | Sistema · Action | Recuperar antecedentes y condiciones económicas | Recupera hecho originador, reglas, contexto, registros anteriores y necesidad contable; si exige movimiento interno obtiene datos, fundamento y causantes para conservarlo sin duplicidad. | N07 — ¿Es suficiente el contexto del registro? |
| N07 | Sistema · Decision Node | ¿Es suficiente el contexto del registro? | Comprueba que origen, reglas, datos y condiciones permiten valorar la obligación y sus consecuencias; no reemplaza un importe exigible desconocido por cero o aproximación. | [sí] N08 — Valorar obligación y consecuencias económicas; [no] N18 — Reunir impedimentos del registro |
| N08 | Sistema · Action | Valorar obligación y consecuencias económicas | Valora fundamento, naturaleza, participantes, condiciones, Fechas, ámbito autorizado de la propuesta, duplicidad, contabilidad e histórico, distinguiendo precio y tasa sin alterar el hecho originador. | N09 — ¿Es válido el registro propuesto? |
| N09 | Sistema · Decision Node | ¿Es válido el registro propuesto? | Comprueba que obligación y consecuencias exigibles son válidas y conservables; una condición sin importe solo se admite si las reglas permiten determinarla suficientemente. | [sí] N10 — Registrar ObligacionEconomica con identidad propia; [no] N18 — Reunir impedimentos del registro |
| N10 | Sistema · Action | Registrar ObligacionEconomica con identidad propia | Conserva la obligación, su origen y relaciones exigibles sin crear Pago ni PagoObligacion ni deducir satisfacción o cambio académico. | N11 — Conservar condiciones y Fechas de la obligación |
| N11 | Sistema · Action | Conservar condiciones y Fechas de la obligación | Conserva condiciones, Fechas y su significado mediante Tipo, fundamento y situación interpretable desde hechos aplicables, sin declarar satisfacción por un Estado elegido o el mero registro. | N12 — ¿Requiere registro contable interno? |
| N12 | Sistema · Decision Node | ¿Requiere registro contable interno? | Determina sobre el contexto ya valorado si el hecho exige movimiento económico interno; registrar una obligación o tasa oficial no genera automáticamente ApunteContable. | [sí] N13 — Registrar o vincular movimiento interno correspondiente; [no] N14 — Conservar fundamento de ausencia de movimiento interno |
| N13 | Sistema · Action | Registrar o vincular movimiento interno correspondiente | Conserva el ApunteContable exigible o vincula el ya existente del mismo hecho sin duplicarlo ni alterar antecedentes; conserva datos, naturaleza, concepto y al menos un ApunteCausante, con exactamente uno principal. | N15 — Reunir tratamiento contable del registro |
| N14 | Sistema · Action | Conservar fundamento de ausencia de movimiento interno | Conserva por qué no corresponde ApunteContable y la información pertinente, sin inventar ingreso, caja, Pago o movimiento interno. | N15 — Reunir tratamiento contable del registro |
| N15 | Sistema · Merge Node | Reunir tratamiento contable del registro | Reúne movimiento interno correspondiente o ausencia justificada antes del histórico completo; son alternativas y no recorridos concurrentes. | N16 — Conservar trazabilidad del registro |
| N16 | Sistema · Action | Conservar trazabilidad del registro | Conserva origen, referencias, participantes, contexto, fundamento, autor y resultado de obligación y tratamiento contable sin depender exclusivamente de Auditoria para interpretar el histórico. | N17 — Comunicar obligación económica registrada |
| N17 | Sistema · Action | Comunicar obligación económica registrada | Informa del registro, condiciones y alcance conocido sin afirmar Pago, aplicación, satisfacción completa ni cambio académico por el mero registro. | N21 — Fin |
| N18 | Sistema · Merge Node | Reunir impedimentos del registro | Reúne autorización denegada, contexto insuficiente o registro inválido sin sincronizarlos ni crear la obligación propuesta. | N19 — Conservar motivo de registro no realizado |
| N19 | Sistema · Action | Conservar motivo de registro no realizado | Conserva cuando corresponda motivo y contexto dentro del acceso permitido, sin inventar obligación ni movimiento económico. | N20 — Comunicar registro no realizado |
| N20 | Sistema · Action | Comunicar registro no realizado | Comunica el impedimento y que la obligación propuesta no se ha registrado; no modifica automáticamente otra obligación ni ejecuta ajuste, devolución o anulación. | N21 — Fin |
| N21 | Sistema · Activity Final Node | Fin | Finaliza la actuación con obligación registrada o registro no realizado y conserva el significado del resultado comunicado. | Sin salida |

## 3. Decisiones y convergencias

Cuatro decisiones con guardas [sí]/[no]. Acceso, suficiencia y validez preceden al registro; incluyen origen y datos/fundamento contable necesarios cuando exigibles. La alternativa contable aplica el contexto ya valorado: obligación no equivale automáticamente a movimiento, Pago o satisfacción.

Dos Merge Nodes reúnen tratamiento contable e impedimentos. No hay concurrencia ni Fork/Join. Cada Action tiene una entrada; Inicio no tiene entrada y Fin recibe dos resultados sin salida. El registro sin importe solo se admite bajo reglas suficientes; no es una vía para suplir información imprescindible desconocida. No se prescriben transacciones, reversión técnica ni borrado histórico.

## 4. Estado y correspondencia material

1.0 Consolidado tras fase persistida 0.1 En revisión y revisión global 2026-10-05. Definición y realización: **21 nodos, dos particiones, 24 Control Flows, cuatro Decision Nodes y dos Merge Nodes**. Imagen DA-025 — Registrar una ObligacionEconomica.jpg y fav(6).xmi contrastados: nombres, tipos, Documentation del diagrama, particiones y nodos, pertenencias, extremos y guardas conformes. Cada Action tiene una entrada; Inicio no tiene entrada y Fin no tiene salida. Las tres negativas previas convergen en Reunir impedimentos del registro y las alternativas contables en Reunir tratamiento contable del registro.

Sin diferencias, correcciones materiales pendientes ni cambios necesarios en Visual Paradigm. CU-026 y guía DA también 1.0 Consolidados; guía CU pendiente únicamente de materialización y contraste en futura vista temática. DS evaluado sin nuevo identificador.

## 5. Revisión global y primera consolidación

Fuentes vigentes comprobadas: CU-000 §25 (1.0, revisión guardada 8), DA-000 §19 (1.0, 13), DS-000 §5, PRC-015 (1.1 Consolidado, 3), RF-000 (0.9 En revisión, 25), DOM-002 (0.9 En revisión, 28), DOM-003 (1.2 Consolidado, 38), ARQ-000 §21.18 (1.1 En revisión, 3), NOM-001 §§13/14.4 (1.3, 4), NOM-002 (1.0, 6) y NOM-004 §§8–10 (1.1, 7). Las fuentes En revisión conservan su estado; el cierre de esta unidad no las consolida.

PRC-015 §§8.1–8.11 aporta origen, naturaleza, participantes, importe o condición, Fechas y registro; §§8.25–8.29 aporta efecto contable condicionado. DOM-003 §§11/11.1/11.2/11.6/11.7 delimita obligación, participación académica, precio/tasa, ApunteContable y causantes. RF-ECO-001/002/002A/003/004/005 y RN-ECO-001/002/002A/003/004/005/006/007/008 conservan distinciones, clasificación, histórico y consecuencias; no se atribuye a RF-ECO-001 un procedimiento íntegro de registro manual. Seguridad, Auditoria y extensión de Tipo conforme a CU-026 §7 y sus fuentes responsables. La naturaleza de obligación apoyada en Tipo procede de PRC-015 §8.5, sin afirmar que RF-ECO-002A contenga su catálogo completo.

Evaluados individualmente **43 criterios de DA-000 §19: 39 conformes y cuatro no aplicables** (17, 25, 26 y 36). No se añaden concurrencia, cancelación, interrupción o notas para forzar aplicabilidad.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Controles previos y alternativa contable justifican claridad adicional. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 identifica CU-026 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | PRC-015, RF/RN/DOM y seguridad, clasificación e histórico identificados en DA y CU. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | No se incorpora comportamiento de fuentes históricas antiguas. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual y Activity Diagram. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Representa comportamiento funcional con fuentes suficientes, sin solución técnica anticipada. |
| 7 | las actividades tienen un significado claro; | Conforme | 21 nombres legibles y Documentation funcional propia de cada nodo. |
| 8 | la granularidad resulta coherente; | Conforme | Granularidad de controles, registro, condiciones/Fechas, contabilidad, histórico y resultados. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | fav(6).xmi confirma Documentation exacta de acciones y restantes nodos. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía incluye Documentation junto a cada elemento y el material recibido coincide. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Autorización, suficiencia, validez y necesidad contable representan condiciones reales. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | PRC-015 y RF/RN sustentan condiciones económicas; seguridad sustenta autorización. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | Guardas [sí]/[no] semánticas en extremos correctos, contrastadas con imagen y XMI. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | Sin códigos auxiliares en nombres o Documentation; N solo es referencia documental de la tabla. |
| 15 | las alternativas relevantes están representadas; | Conforme | Tratamiento contable interno o ausencia justificada y tres impedimentos representados. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | Dos Merge Nodes reúnen alternativas contables e impedimentos con una salida cada uno. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin concurrencia: no hay Fork ni Join. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Merge alternativo distinto de sincronización; cada Action tiene una entrada. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | Sin concurrencia o mecanismos técnicos anticipados. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | Gestor solicita y precisa; Sistema comprueba, registra, conserva y comunica. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Particiones representan responsabilidades, no clases o componentes. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Gestor conserva nombre canónico; la partición describe actuación concreta sin redefinir Actor. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | No se inventan actores externos por obligado, destinatario, administración o recurso del contexto. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Acceso denegado, contexto insuficiente y registro inválido confluyen y comunican no registro. |
| 25 | las cancelaciones se diferencian de los fallos; | No aplicable | Sin cancelación funcional definida dentro del registro; anular otra obligación queda fuera. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | Sin interrupción definida; Fin cierra dos resultados ordinarios alternativos. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Resultado registrado o no realizado derivado de las ramas; efecto contable exigible conservado. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Solicitud y propuesta no equivalen a obligación registrada ni a satisfacción. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | Propuesta distinta de hecho conservado; el impedimento no crea obligación ni modifica una anterior. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | No se añaden ramas transversales que reviertan el resultado; no se anuncia completo omitiendo consecuencias exigibles. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin transacciones, rollback, clases, bases de datos o algoritmos técnicos. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | CU-026 §7 y DA §1 trazan origen, condiciones, contabilidad, seguridad, clasificación e histórico. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | Guía secuencial aporta tipo, partición, nombre, Documentation y extremos por nombre junto a cada paso. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Guía §3 permite comprobación por seis bloques; contraste material registrado antes del cierre formal. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen legible con guardas, tres negativas al Merge y dos alternativas contables diferenciadas. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | Sin notas UML; comportamiento expresado mediante nodos y flujos. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | XMI confirma 21 nodos, dos particiones, 24 flujos, cuatro decisiones y dos Merge Nodes, sin diferencias. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Inspección visual complementada por contraste estructural; XMI no sustituye imagen. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente, guía y modelo coinciden en nombres, Documentation, tipos, pertenencias, extremos y guardas. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen DA-025 y fav(6).xmi identificados como evidencia de realización de la fuente. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Aclara controles previos, condiciones y Fechas, consecuencia contable y resultados finales. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-025 y Registrar una ObligacionEconomica estables; numeración independiente de CU-026. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario coordinados a Consolidado y relacionados con CU-026. |

La revisión formal mantiene íntegramente nombres, tipos, descripciones, particiones, flujos y guardas ya construidos y contrastados. No requiere reconstruir el diagrama.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
