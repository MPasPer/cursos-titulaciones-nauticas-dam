# DA-024 — Registrar un Pago

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-024 — Registrar un Pago.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-024 — Registrar un Pago |
| **Identificador** | DA-024 |
| **Versión** | 1.2 |
| **Estado** | Consolidado |
| **Coordinación de Configuracion** | Cerrada — XMI, imágenes y revisión compatible conformes |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-05 |
| **Última revisión** | 2026-11-14 |
| **Descripción** | Representa el registro de un Pago mediante controles de autorización, suficiencia y validez, conservación de su situación de comprobación y tratamiento del movimiento contable interno cuando corresponda, antes de comunicar el registro o su impedimento. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · PRC-015 · RF-000 · DOM-002 · DOM-003 · CU-025 · DA-024 |
| **Dependencias** | PRC-015 §§7.2/7.20–7.23/8.12–8.16/8.23–8.29/9.7–9.9 · RF-ECO-001/002/002A · RN-ECO-001/002/002A/011 · DOM-003 §§11.5–11.7 |
| **Palabras clave** | Pago, acreditación, circuito económico, ApunteContable, histórico |

**Situación vigente — 2026-11-14:** coordinación de Configuracion en pagos cerrada: dos nombres y trece comentarios confirmados mediante fav(2).xmi; **45 descripciones conformes en texto/HTML**, conexiones y guardas conservadas. Imágenes DA-023/024 aportadas conformes, con decisiones completas y ramas legibles. CU-024/CU-025 **1.4 Consolidados**; DA-023 fuente **1.3**, guía **1.2**; DA-024 y guía **1.2 Consolidados**. Sin modificaciones adicionales de Visual Paradigm. Siguiente: IVA/gastos fijos en valoración y estimación, y delimitación del registro de combustible. Inventario §26.659; plan §185.

## Índice

- [1. Propósito, alcance y fuentes](#1-propósito-alcance-y-fuentes)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Estado y correspondencia material](#4-estado-y-correspondencia-material)
- [5. Revisión global y primera consolidación](#5-revisión-global-y-primera-consolidación)

---

## 1. Propósito, alcance y fuentes

Nivel funcional o conceptual. Tipo UML: Activity Diagram. Fuente principal [CU-025](../../../05-casos-uso/CU-10-economia/CU-025-Registrar-un-Pago.md). PRC-015 §§8.12–8.16/8.23–8.29/9.7–9.9, RF-ECO-001/002, RN-ECO-001/002/011 y DOM-003 §§11.5–11.7 sustentan registro y tratamiento contable; seguridad, clasificación e histórico conforme al CU. No representa pago material, aplicación a obligaciones ni procedimiento especializado de acreditación.

**Documentation exacta del diagrama:**

> Representa el registro de un Pago mediante controles de autorización, suficiencia y validez, conservación de su situación de comprobación y tratamiento del movimiento contable interno cuando corresponda, antes de comunicar el registro o su impedimento.

**Documentation exacta de la partición Gestor:**

> Representa a quien solicita y precisa el registro de un Pago bajo contexto de gestión y autorización efectiva específicos.

**Documentation exacta de la partición Sistema:**

> Representa comprobación del hecho, datos y reglas, registro del Pago y su situación de comprobación, tratamiento contable correspondiente, histórico y comunicación del resultado o impedimento.

## 2. Nodos y recorrido canónico

**Modificación confirmada — 2026-11-14:** nombre nuevo de la decisión inicial y comentarios de las filas modificadas coinciden con el XMI. Se conservan nodos, tipos, particiones, extremos y guardas; imagen conforme. Sin modificaciones adicionales de Visual Paradigm.

Referencias auxiliares solo para trazabilidad documental, sin incorporarlas a nombres ni Documentation. Las salidas indican el nombre del destino.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Comienza una solicitud de registro de información correspondiente a un Pago bajo un contexto de gestión. | N02 — Solicitar registro de Pago |
| N02 | Gestor · Action | Solicitar registro de Pago | Gestor solicita conservar un Pago producido o cuya acreditación deba registrarse e identifica el ámbito y hecho informado. | N03 — Identificar ámbito y hecho informado |
| N03 | Sistema · Action | Identificar ámbito y hecho informado | Identifica contexto mínimo y referencia al hecho informado para comprobar el acceso sin dar por confirmado o registrado el Pago; dentro del ámbito permitido identifica la Empresa y resuelve su Configuracion efectiva para el control económico. Habilitación funcional y autorización del registro se comprueban por separado. | N04 — ¿Puede iniciarse el registro solicitado? |
| N04 | Sistema · Decision Node | ¿Puede iniciarse el registro solicitado? | Comprueba por separado autorización efectiva del registro y habilitación del control económico en la Empresa de contexto. Sólo continúa si ambas son suficientes; control deshabilitado o configuración esencial ausente, inválida o no resoluble impiden el recorrido ordinario antes de pedir los datos específicos, sin borrar antecedentes ni deducir permisos universales de la condición de Gestor. | [sí] N05 — Precisar información del Pago; [no] N18 — Reunir impedimentos del registro |
| N05 | Gestor · Action | Precisar información del Pago | Gestor aporta importe, Fecha funcional, forma de pago, obligado, pagador, destinatario, referencia, evidencia y otra información según corresponda; no todos los datos son obligatorios en todo contexto. | N06 — Recuperar antecedentes y reglas del registro |
| N06 | Sistema · Action | Recuperar antecedentes y reglas del registro | Recupera posibles registros del mismo hecho, reglas, contexto económico, configuración aplicable, acreditación y necesidad contable. Determina si la propuesta exige movimiento interno con independencia de la mera habilitación contable; en ese caso obtiene datos, fundamento y causantes necesarios sin duplicidad. Contabilidad deshabilitada no suprime una consecuencia imprescindible del registro. | N07 — ¿Es suficiente el contexto del registro? |
| N07 | Sistema · Decision Node | ¿Es suficiente el contexto del registro? | Comprueba que puede valorar el Pago y sus consecuencias con datos y reglas suficientes; ausencia de obligación previa no impide un Pago independiente cuando el recorrido lo admite. | [sí] N08 — Valorar el registro y sus consecuencias; [no] N18 — Reunir impedimentos del registro |
| N08 | Sistema · Action | Valorar el registro y sus consecuencias | Valora hecho, ámbito autorizado, datos, acreditación exigible o registro pendiente expresamente permitido, duplicidad, consecuencia contable e histórico. Antes de conservar revalida autorización, habilitación y Configuracion efectivas. Si la propuesta exige registro contable y la función está deshabilitada o no puede resolverse su condición esencial, el registro completo no es válido y se impide antes de crear el Pago; no omite el apunte ni cambia Configuracion para continuar. | N09 — ¿Es válido el registro propuesto? |
| N09 | Sistema · Decision Node | ¿Es válido el registro propuesto? | Comprueba que el registro y sus consecuencias exigibles son válidos y conservables; una acreditación pendiente solo se admite bajo reglas expresas y sin presentarla como validación completa. | [sí] N10 — Registrar Pago con identidad propia; [no] N18 — Reunir impedimentos del registro |
| N10 | Sistema · Action | Registrar Pago con identidad propia | Conserva el Pago y la información exigible sin crear obligación o PagoObligacion ni deducir satisfacción completa o cambio académico. | N11 — Conservar situación de comprobación del Pago |
| N11 | Sistema · Action | Conservar situación de comprobación del Pago | Conserva situación de validación, fundamento y referencias o evidencias pertinentes, diferenciando información declarada, acreditación y hecho registrado sin resolver artificialmente el procedimiento especializado de acreditación. | N12 — ¿Requiere registro contable interno? |
| N12 | Sistema · Decision Node | ¿Requiere registro contable interno? | Determina conforme al contexto ya valorado si el hecho exige movimiento económico interno; un Pago externo no implica por sí solo ausencia o existencia de efecto contable interno. | [sí] N13 — Registrar o vincular movimiento interno correspondiente; [no] N14 — Conservar fundamento de ausencia de movimiento interno |
| N13 | Sistema · Action | Registrar o vincular movimiento interno correspondiente | Conserva el ApunteContable exigible o vincula el ya existente del mismo hecho sin duplicarlo ni alterar antecedentes; conserva naturaleza, concepto, datos y al menos un ApunteCausante, con exactamente uno principal. | N15 — Reunir tratamiento contable del registro |
| N14 | Sistema · Action | Conservar fundamento de ausencia de movimiento interno | Conserva contexto externo o fundamento de que el hecho no requiere ApunteContable y la información pertinente, sin inventar caja, ingreso o movimiento interno. Contabilidad deshabilitada no constituye por sí sola ese fundamento ni convierte una consecuencia contable exigible en ausencia de movimiento. | N15 — Reunir tratamiento contable del registro |
| N15 | Sistema · Merge Node | Reunir tratamiento contable del registro | Reúne las alternativas de movimiento interno correspondiente o ausencia justificada antes de conservar la trazabilidad completa; no sincroniza recorridos excluyentes. | N16 — Conservar trazabilidad del registro |
| N16 | Sistema · Action | Conservar trazabilidad del registro | Conserva relaciones, contexto, origen, fundamento, autor, condiciones de Configuracion aplicadas cuando sean necesarias y resultado del registro y de su tratamiento contable. No depende exclusivamente de Auditoria ni reescribe hechos previos por cambios posteriores de configuración. | N17 — Comunicar Pago registrado |
| N17 | Sistema · Action | Comunicar Pago registrado | Informa del registro, situación de comprobación y alcance contable conocidos sin afirmar acreditación completa, aplicación a obligaciones, satisfacción total o cambio académico por el mero registro. | N21 — Fin |
| N18 | Sistema · Merge Node | Reunir impedimentos del registro | Reúne alternativas de autorización denegada, control económico deshabilitado o configuración esencial no resoluble, contexto insuficiente o registro inválido, incluida incompatibilidad entre consecuencia contable exigible y función deshabilitada. Conserva la causa sin sincronizar recorridos ni conservar el Pago propuesto como hecho confirmado. | N19 — Conservar motivo de registro no realizado |
| N19 | Sistema · Action | Conservar motivo de registro no realizado | Conserva cuando corresponda causa y contexto del impedimento dentro del acceso permitido sin inventar Pago ni movimiento económico. | N20 — Comunicar registro no realizado |
| N20 | Sistema · Action | Comunicar registro no realizado | Comunica el impedimento y que la propuesta no se ha registrado; no la transforma automáticamente en acreditación, corrección, devolución o ajuste. | N21 — Fin |
| N21 | Sistema · Activity Final Node | Fin | Finaliza la actuación con Pago registrado o registro no realizado y conserva el significado del resultado comunicado. | Sin salida |

## 3. Decisiones y convergencias

Cuatro decisiones con [sí]/[no] semánticas. La alternativa contable se resuelve sobre contexto ya comprobado: no se considera que todo Pago registrado o externo tenga un efecto interno automático. Los datos y fundamento necesarios para la consecuencia exigible se validan antes del registro.

Reunir tratamiento contable del registro es Merge de movimiento interno o ausencia justificada. Reunir impedimentos del registro es Merge de acceso, suficiencia o validez rechazados. No Join ni Fork; no existe concurrencia. Cada Action tiene una entrada y Fin recibe dos resultados sin salida. No se prescriben transacciones, reversión técnica ni borrado histórico.

La situación de comprobación se conserva como información exigible, sin crear artificialmente ramas para cada Estado ni resolver el recorrido especializado de acreditación. Un pendiente solo se admite cuando reglas responsables permiten conservar el registro y determinar sus consecuencias. No se convierte en hecho acreditado para usos que exijan validación completa.

## 4. Estado y correspondencia material

**Coordinación cerrada — 2026-11-14:** decisión inicial y 7 comentarios confirmados; 24 descripciones conformes, 24 flujos y 8 guardas conservados. Imagen aportada conforme. Sin cambio adicional de modelo. Revisión compatible y evidencia centralizadas en Inventario §26.659; los antecedentes siguientes corresponden al contraste anterior.

**Antecedente material anterior:**

1.0 Consolidado tras fase persistida 0.1 En revisión y revisión global 2026-10-05. Definición y realización: **21 nodos, dos particiones, 24 Control Flows, cuatro Decision Nodes y dos Merge Nodes**. Imagen DA-024 — Registrar un Pago.jpg y fav(5).xmi contrastados: nombres, tipos, Documentation del diagrama, particiones y nodos, pertenencias, extremos y guardas conformes. Cada Action tiene una entrada; Inicio no tiene entrada y Fin no tiene salida. Las guardas negativas de los tres controles confluyen en Reunir impedimentos del registro; las alternativas contables confluyen en Reunir tratamiento contable del registro.

No hay diferencias, correcciones materiales pendientes ni cambios necesarios en Visual Paradigm. CU-025 y guía DA también 1.0 Consolidados; guía CU pendiente únicamente de materialización y contraste en futura vista temática. DS evaluado sin nuevo identificador.

## 5. Revisión global y primera consolidación

Fuentes vigentes comprobadas: CU-000 §25 (1.0, revisión guardada 8), DA-000 §19 (1.0, 13), DS-000 §5, PRC-015 (1.1 Consolidado, 3), RF-000 (0.9 En revisión, 25), DOM-002 (0.9 En revisión, 28), DOM-003 (1.2 Consolidado, 38), ARQ-000 §21.18 (1.1 En revisión, 3), NOM-001 §§13/14.4 (1.3, 4), NOM-002 (1.0, 6) y NOM-004 §§8–10 (1.1, 7). Las fuentes En revisión mantienen ese estado; este cierre no las consolida.

Contrastados PRC-015 §§8.12–8.16/8.23–8.29/9.7–9.9 y DOM-003 §§11.5–11.7 para registro, comprobación y consecuencia contable; RF-ECO-001/002/002A y RN-ECO-001/002/002A/011 para circuito interno y causantes. RN-ECO-005/006/007/008 y RF-ECO-003/004/005 preservan fronteras de aplicación, satisfacción, tasas, histórico y dimensión académica. Seguridad, Auditoria y clasificación extensible conforme a las fuentes referenciadas en CU-025 §7. La ausencia de un RF que describa íntegramente el registro no se sustituye atribuyendo ese contenido a RF-ECO-001: PRC-015 es la fuente directa.

Evaluados individualmente **43 criterios de DA-000 §19: 39 conformes y cuatro no aplicables** (17, 25, 26 y 36). No se inventan concurrencia, cancelación, interrupción o notas para forzar aplicabilidad.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Cuatro decisiones, dos convergencias y alternativa contable aportan claridad adicional. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 identifica CU-025 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | §1 y cabecera identifican PRC-015, RF, RN y DOM; seguridad, histórico y clasificación trazados desde CU. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | No se incorpora comportamiento de documentación histórica antigua. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual y Activity Diagram. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Representa comportamiento y responsabilidades sin anticipar solución técnica. |
| 7 | las actividades tienen un significado claro; | Conforme | 21 nombres legibles y descripciones propias de cada elemento. |
| 8 | la granularidad resulta coherente; | Conforme | Controles, registro, comprobación, consecuencia contable, histórico y comunicación al nivel del objetivo. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | fav(5).xmi confirma Documentation de las acciones y restantes nodos conforme a la fuente. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía incorpora Documentation exacta junto a cada paso; material recibido conforme. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Autorización, suficiencia, validez y necesidad contable son condiciones funcionales reales. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | PRC-015 y RF/RN económicas sustentan registro y condición contable; seguridad sustenta autorización. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | Guardas [sí]/[no] en extremos correctos, contrastadas con el XMI y la imagen. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | Nombres y Documentation sin códigos auxiliares; referencias N de la tabla son solo trazabilidad documental. |
| 15 | las alternativas relevantes están representadas; | Conforme | Movimiento interno o ausencia justificada y tres impedimentos representados; pendiente admitido se conserva sin falsear acreditación. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | Dos Merge Nodes reúnen alternativas contables e impedimentos con una salida cada uno. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin concurrencia: no hay Fork ni Join. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Convergencia alternativa distinta de sincronización; cada Action tiene una entrada. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | Sin concurrencia ni mecanismos técnicos anticipados. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | Gestor solicita y precisa; Sistema comprueba, registra, conserva y comunica. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Particiones representan responsabilidades y no clases o componentes. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Nombre Gestor canónico; su partición documenta actuación concreta sin redefinir Actor. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | No se inventan bancos, pagadores, organismos, servicios ni clases por aparecer en el contexto. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Tres impedimentos confluyen y comunican registro no realizado sin inventar Pago ni movimiento. |
| 25 | las cancelaciones se diferencian de los fallos; | No aplicable | Sin cancelación funcional definida en el alcance; no se añade ramal artificial. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | Sin interrupción definida; Fin termina dos resultados ordinarios alternativos. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Registro realizado o no realizado se deriva de las ramas; consecuencia contable se conserva cuando exigible. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Solicitud o declaración no equivale a Pago confirmado ni registro realizado. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | Situación de comprobación y hecho conservado distintos; pendiente solo bajo reglas expresas y con límites de uso. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Trazabilidad y comunicación no introducen ramas que reviertan un registro válido; no se anuncia completo si omite efecto contable exigible. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin transacciones, rollback, clases técnicas ni algoritmos económicos. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | CU-025 §7 y DA §1 trazan fuentes de registro, contabilidad, seguridad, clasificación e histórico. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | Guía aporta tipo, partición, nombre, Documentation y conexiones por nombres al crear cada destino. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Guía §3 permite revisión por seis bloques; contraste material registrado antes del cierre formal. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen legible: tres negativas convergen y alternativa contable diferenciada con guardas y flechas. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | Sin notas UML; comportamiento representado por nodos, decisiones y flujos. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | XMI confirma 21 nodos, dos particiones, 24 flujos, cuatro decisiones y dos Merge Nodes, sin diferencias. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Imagen inspeccionada junto al contraste estructural; el XMI no sustituye revisión visual. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente, guía y XMI coinciden en nombres, descripciones, tipos, pertenencias, extremos y guardas. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen DA-024 y fav(5).xmi identificados como evidencias de la realización de la fuente canónica. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Hace visibles controles previos, consecuencia contable condicionada y sus dos resultados finales. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-024 y Registrar un Pago estables; numeración independiente de CU-025. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario coordinados a Consolidado y vinculados con CU-025. |

Se mantiene íntegramente el recorrido ya construido y contrastado; la revisión formal no requiere reconstruir el diagrama.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
