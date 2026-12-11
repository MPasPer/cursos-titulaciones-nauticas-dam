# DA-023 — Aplicar un Pago a una ObligacionEconomica

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-023 — Aplicar un Pago a una ObligacionEconomica.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-023 — Aplicar un Pago a una ObligacionEconomica |
| **Identificador** | DA-023 |
| **Versión** | 1.3 |
| **Estado** | Consolidado |
| **Coordinación de Configuracion** | Cerrada — XMI, imágenes y revisión compatible conformes |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-05 |
| **Última revisión** | 2026-11-14 |
| **Descripción** | Representa una aplicación propuesta de un Pago existente a una ObligacionEconomica mediante autorización, suficiencia de contexto y validez económica antes de conservar la aplicación, interpretar sus efectos y comunicar el resultado o el impedimento. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · PRC-015 · RF-000 · DOM-002 · DOM-003 · CU-024 · DA-023 |
| **Dependencias** | PRC-015 §§1.3–1.5/7.4–7.7/8.17–8.22 · RF-ECO-004/005 · RN-ECO-005/006/007 · DOM-003 §§11.5/11.5.1 |
| **Palabras clave** | Pago, ObligacionEconomica, PagoObligacion, importe aplicado, histórico |

**Situación vigente — 2026-11-14:** coordinación de Configuracion en pagos cerrada: dos nombres y trece comentarios confirmados mediante fav(2).xmi; **45 descripciones conformes en texto/HTML**, conexiones y guardas conservadas. Imágenes DA-023/024 aportadas conformes, con decisiones completas y ramas legibles. CU-024/CU-025 **1.4 Consolidados**; DA-023 fuente **1.3**, guía **1.2**; DA-024 y guía **1.2 Consolidados**. Sin modificaciones adicionales de Visual Paradigm. Siguiente: IVA/gastos fijos en valoración y estimación, y delimitación del registro de combustible. Inventario §26.659; plan §185.

## Índice

- [1. Propósito, alcance y fuentes](#1-propósito-alcance-y-fuentes)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencia](#3-decisiones-y-convergencia)
- [4. Estado y correspondencia material](#4-estado-y-correspondencia-material)
- [5. Revisión global y primera consolidación](#5-revisión-global-y-primera-consolidación)

---

## 1. Propósito, alcance y fuentes

Nivel funcional o conceptual. Tipo UML: Activity Diagram. Fuente principal [CU-024](../../../05-casos-uso/CU-10-economia/CU-024-Aplicar-un-Pago-a-una-ObligacionEconomica.md). Fuentes directas PRC-015 §§8.17–8.22, RF-ECO-004/005, RN-ECO-005/006/007 y DOM-003 §11.5.1, con seguridad, histórico y circuito económico conforme al CU. No representa registro del Pago, acreditación, movimiento de dinero ni edición de obligaciones.

**Documentation exacta del diagrama:**

> Representa una aplicación propuesta de un Pago existente a una ObligacionEconomica mediante autorización, suficiencia de contexto y validez económica antes de conservar la aplicación, interpretar sus efectos y comunicar el resultado o el impedimento.

**Documentation exacta de la partición Gestor:**

> Representa a quien solicita y precisa una aplicación de Pago bajo contexto de gestión y autorización efectiva específicos.

**Documentation exacta de la partición Sistema:**

> Representa comprobación de acceso, hechos y reglas, conservación de aplicación e histórico, interpretación económica y comunicación del resultado o impedimento.

## 2. Nodos y recorrido canónico

**Modificación confirmada — 2026-11-14:** nombre nuevo de la decisión inicial y comentarios de las filas modificadas coinciden con el XMI. Se conservan nodos, tipos, particiones, extremos y guardas; imagen conforme. Sin modificaciones adicionales de Visual Paradigm.

Las referencias auxiliares permiten trazabilidad de esta tabla; no deben incorporarse a nombres ni Documentation. Cada salida identifica también el nombre del destino.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Comienza una solicitud de aplicación de un Pago registrado a una obligación económica existente. | N02 — Solicitar aplicación de Pago |
| N02 | Gestor · Action | Solicitar aplicación de Pago | Gestor solicita aplicar un Pago existente a una ObligacionEconomica e identifica el contexto de gestión. | N03 — Identificar Pago, obligación y ámbito |
| N03 | Sistema · Action | Identificar Pago, obligación y ámbito | Identifica las referencias mínimas al Pago, obligación y ámbito para comprobar el acceso; dentro del ámbito permitido identifica la Empresa de contexto y resuelve su Configuracion efectiva para el control económico. Habilitación funcional y autorización de la aplicación son condiciones distintas. | N04 — ¿Puede iniciarse la aplicación solicitada? |
| N04 | Sistema · Decision Node | ¿Puede iniciarse la aplicación solicitada? | Comprueba por separado autorización efectiva para esta aplicación y habilitación del control económico en la Empresa de contexto. Sólo continúa si ambas son suficientes; control deshabilitado o configuración esencial ausente, inválida o no resoluble impiden el recorrido ordinario antes de pedir la propuesta específica, sin alterar hechos anteriores ni atribuir permisos universales al Gestor. | [sí] N05 — Precisar aplicación propuesta; [no] N15 — Reunir impedimentos de la aplicación |
| N05 | Gestor · Action | Precisar aplicación propuesta | Gestor precisa aplicación, importe cuando corresponda y contexto necesario sin que la propuesta implique validez, acreditación o hecho realizado. | N06 — Recuperar hechos y reglas económicas |
| N06 | Sistema · Action | Recuperar hechos y reglas económicas | Recupera Pago, obligación, acreditación o validación exigible, aplicaciones anteriores, ajustes, devoluciones, compensaciones, ámbito, reglas, configuración aplicable y antecedentes pertinentes; distingue obligado, pagador y destinatario cuando sea necesario. Contabilidad deshabilitada no vuelve inexistente un Pago externo válido ni exige crear un apunte para esta aplicación cuando su circuito no lo requiere. | N07 — ¿Es suficiente el contexto para aplicar? |
| N07 | Sistema · Decision Node | ¿Es suficiente el contexto para aplicar? | Comprueba que los hechos y reglas permiten valorar esta aplicación y determinar los importes necesarios sin inventarlos ni suponer políticas ausentes. | [sí] N08 — Valorar validez de la aplicación; [no] N15 — Reunir impedimentos de la aplicación |
| N08 | Sistema · Action | Valorar validez de la aplicación | Valora compatibilidad de Pago y obligación, ámbito de la propuesta, validación exigible, importes y aplicaciones acumuladas, duplicidad e histórico conforme a reglas responsables. Antes de conservar revalida autorización, habilitación y condiciones efectivas de Configuracion; si dejan de permitir la propuesta la aplicación no es válida. No modifica Configuracion, no vuelve a redondear importes históricos ni inventa políticas ausentes. | N09 — ¿Es válida la aplicación propuesta? |
| N09 | Sistema · Decision Node | ¿Es válida la aplicación propuesta? | Comprueba que la propuesta satisface los controles económicos y de ámbito aplicables y puede conservarse sin duplicar artificialmente un hecho ni alterar antecedentes. | [sí] N10 — Registrar aplicación de Pago; [no] N15 — Reunir impedimentos de la aplicación |
| N10 | Sistema · Action | Registrar aplicación de Pago | Conserva una PagoObligacion entre el Pago y la obligación identificados, con importe aplicado, Fecha, Estado y otra información cuando corresponda; no registra otro Pago ni genera por sí sola un ApunteContable. | N11 — Conservar fundamento histórico de la aplicación |
| N11 | Sistema · Action | Conservar fundamento histórico de la aplicación | Conserva referencias, origen, contexto, fundamento, autor y condiciones de Configuracion aplicadas cuando sean necesarias para interpretar la aplicación. No sustituye Pago u obligación por un Estado ni depende exclusivamente de Auditoria; cambios posteriores no reescriben los hechos anteriores. | N12 — Interpretar alcance económico de la aplicación |
| N12 | Sistema · Action | Interpretar alcance económico de la aplicación | Interpreta el conjunto de hechos económicos para determinar satisfacción, parcialidad, pendiente u otra situación permitida y sus límites; la falta de conclusión agregada no elimina una aplicación válida registrada. | N13 — Conservar fundamento de la interpretación económica |
| N13 | Sistema · Action | Conservar fundamento de la interpretación económica | Conserva la conclusión económica y su fundamento o límites, diferenciados de la aplicación histórica y de la situación académica, sin afirmar satisfacción por la mera existencia de un Pago. | N14 — Comunicar aplicación registrada |
| N14 | Sistema · Action | Comunicar aplicación registrada | Informa de la aplicación registrada y del alcance económico conocido o sus límites sin afirmar automáticamente satisfacción completa, movimiento contable interno ni cambio académico. | N18 — Fin |
| N15 | Sistema · Merge Node | Reunir impedimentos de la aplicación | Reúne alternativas de autorización denegada, control económico deshabilitado o configuración esencial no resoluble, contexto insuficiente o propuesta inválida, incluida revalidación desfavorable. Conserva la causa sin sincronizar recorridos ni registrar la aplicación propuesta. | N16 — Conservar motivo de aplicación no realizada |
| N16 | Sistema · Action | Conservar motivo de aplicación no realizada | Conserva cuando corresponda causa y contexto del impedimento dentro del acceso permitido sin generar hechos económicos ficticios. | N17 — Comunicar aplicación no realizada |
| N17 | Sistema · Action | Comunicar aplicación no realizada | Comunica el impedimento y que la propuesta no se ha registrado; no la transforma automáticamente en ajuste, devolución o acreditación. | N18 — Fin |
| N18 | Sistema · Activity Final Node | Fin | Finaliza la actuación con aplicación registrada o aplicación no realizada, manteniendo el significado de los hechos y del resultado comunicado. | Sin salida |

## 3. Decisiones y convergencia

Tres decisiones con [sí]/[no] semánticas y exhaustivas en su contexto. Reunir impedimentos de la aplicación es Merge Node de tres alternativas, con una salida; no es Join ni hay paralelismo. Cada Action recibe una entrada. Fin recibe los dos resultados y no tiene salida.

El contexto suficiente se refiere a valorar y registrar la aplicación propuesta. La interpretación agregada posterior puede comunicar límites sin deshacer una aplicación válida ni presentar satisfacción completa. La validez examina las sumas conforme a reglas responsables, sin introducir topes universales. Pago externo no genera por sí mismo ApunteContable. Las clasificaciones de cada elemento asociado conservan las reglas extensibles definidas en CU-024 §6.

## 4. Estado y correspondencia material

**Coordinación cerrada — 2026-11-14:** decisión inicial y 6 comentarios confirmados; 21 descripciones conformes, 20 flujos y 6 guardas conservados. Imagen aportada conforme. Sin cambio adicional de modelo. Revisión compatible y evidencia centralizadas en Inventario §26.659; los antecedentes siguientes corresponden al contraste anterior.

**Antecedente material anterior:**

1.0 Consolidado tras fase persistida 0.1 En revisión y revisión global 2026-10-05. Definición y materialización: **18 nodos, dos particiones, 20 Control Flows, tres Decision Nodes y un Merge Node**. Imagen revisada y fav(3).xmi contrastado íntegramente: nombres, tipos, Documentation del diagrama, particiones y nodos, pertenencias, extremos y guardas conformes. Nombre Inicio corregido respecto a fav(2).xmi; la etiqueta inicio de la imagen previa queda sustituida por el nombre confirmado en la exportación actualizada.

No quedan correcciones materiales pendientes ni nuevos cambios necesarios en Visual Paradigm. CU-024 y guía DA quedan 1.0 Consolidados. Guía CU conserva pendiente únicamente su contraste en futura vista temática. DS evaluado sin identificador nuevo.

## 5. Revisión global y primera consolidación

Fuentes comprobadas: CU-000 §25 (1.0), DA-000 §19 (1.0), DS-000 §5, PRC-015 (1.1 Consolidado, revisión guardada 3), RF-000 (0.9 En revisión, 25), DOM-002 (0.9 En revisión, 28), DOM-003 (1.2 Consolidado, 38), ARQ-000 §21.18 (1.1 En revisión), NOM-001 §§13/14.4 (1.3), NOM-002 (1.0) y NOM-004 (1.1). Las fuentes En revisión conservan ese estado y no se presenta una nueva consolidación de ellas.

Contrastados RF-ECO-001/002A/003/004/005, RN-ECO-002A/003/004/005/006/007/008/011, RF-CFG-003/005 y RN-CFG-005/009/011 para clasificaciones, RF-SEG-001 y RN-SEG-001/002/003, RN-AUD-001/002, DOM-003 §§11.2–11.6 y PRC-015 §§1.3–1.5/7.4–7.7/8.17–8.22. Actor conforme a CU-000 §9.5 bis. No se amplía la cobertura a registro/acreditación del Pago ni contabilidad, ajustes o gestión de obligaciones.

Evaluados individualmente **43 criterios de DA-000 §19: 39 conformes y cuatro no aplicables** (17, 25, 26 y 36). No se añaden concurrencia, cancelación, interrupción o notas sin fuente funcional.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Tres controles previos y dos resultados justifican claridad adicional. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 identifica CU-024 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | Cabecera y CU-024 §7 identifican PRC/RF/RN/DOM y seguridad e histórico pertinentes. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | Ninguna fuente histórica antigua incorpora comportamiento al DA activo. |
| 5 | su nivel de representación está declarado; | Conforme | §1: nivel funcional o conceptual, Activity Diagram. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Controles y responsabilidades funcionales, sin solución técnica prematura. |
| 7 | las actividades tienen un significado claro; | Conforme | 18 nombres legibles y descripciones propias de cada nodo. |
| 8 | la granularidad resulta coherente; | Conforme | Acciones relevantes de validación, registro, conservación, interpretación y comunicación. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | fav(3).xmi confirma Documentation exacta de los 18 nodos. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía incluye descripción junto a cada paso; incorporadas y contrastadas antes del cierre. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Autorización, contexto suficiente y validez representan condiciones reales. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | RF-SEG-001, PRC-015, RF-ECO-004 y reglas económicas sustentan controles. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | Guardas [sí]/[no] semánticas, contrastadas en extremos correctos. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | Nombres y Documentation sin códigos auxiliares; referencias de tabla solo para trazabilidad documental. |
| 15 | las alternativas relevantes están representadas; | Conforme | Negativas de tres controles y aplicación realizada representadas; parcialidad se interpreta sin falso automatismo. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | Reunir impedimentos de la aplicación es Merge de tres alternativas con una salida. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin concurrencia: no hay Fork ni Join. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Merge alternativo distinto de sincronización; cada Action tiene una entrada. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | No se anticipan concurrencia ni mecanismos técnicos. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | Gestor solicita y precisa; Sistema comprueba, conserva, interpreta y comunica. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Particiones no implican clases ni componentes técnicos. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Gestor mantiene nombre canónico; su partición describe responsabilidad sin redefinir el Actor. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | No se añaden bancos, organismos, pagadores ni servicios por conceptos del contexto. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Acceso denegado, insuficiencia e invalidez confluyen y comunican no aplicación. |
| 25 | las cancelaciones se diferencian de los fallos; | No aplicable | No hay cancelación definida en el alcance ni ramal inventado. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | No hay interrupción definida; Fin termina los dos recorridos ordinarios alternativos. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Registro y no realización se derivan de las ramas; alcance económico no equivale a hecho registrado. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Solicitar y precisar no registran la aplicación; solo Registrar aplicación de Pago lo realiza. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | Propuesta y aplicación efectiva diferenciadas; impedimento no incorpora hecho económico. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Interpretación posterior con límites no elimina aplicación válida; no hay ramal que revierta resultado por fallo transversal. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin transacciones técnicas, base de datos, clases ni algoritmo económico programado. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | CU-024 §7 y DA §1 trazan fuentes suficientes con PRC-015 y RF/RN/DOM. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | Guía proporciona tipo, partición, nombre, Documentation literal y extremos por nombre junto a cada paso. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Guía §3 comprueba seis bloques; contraste inicial y corrección de nombre realizados progresivamente. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen legible: ramas, Merge y dos resultados; etiqueta inicial corregida en XMI actualizado. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | No hay notas UML; comportamiento expresado estructuralmente con nodos y flujos. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | XMI confirma 18 nodos, dos particiones, 20 flujos, tres decisiones y un Merge, sin diferencias. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Inspección de imagen complementada con contraste estructural, no sustituida por XMI. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | DA, guía y XMI coinciden en nombres, descripciones, tipos, pertenencias, extremos y guardas. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen DA-023, fav(2).xmi y fav(3).xmi vinculados; último confirma nombre Inicio corregido. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Hace visibles tres controles previos, convergencia de impedimentos, histórico e interpretación posterior. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-023 y nombre específicos estables; numeración independiente de CU-024. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | README DA e inventario coordinados a 1.0 Consolidado; unidad CU vinculada. |

Se mantienen nombres, tipos, particiones, descripciones, flujos y guardas ya contrastados. La revisión formal no obliga a reconstruir ni modificar el diagrama.


**Ajuste terminológico 2026-10-14:** se adopta «elemento asociado» y, para procesos que utilizan información o Resultados, «proceso asociado». Cambio editorial compatible; identidad, comportamiento, autorización, multiplicidades y estados documentales conservados. Los contrastes con imágenes/XMI anteriores corresponden a los textos de la versión entonces revisada. Pendiente trasladar los nuevos nombres y Documentation a los elementos ya materializados y contrastar su correspondencia textual; para elementos aún no construidos, utilizar esta versión. No se modifican estructuras o conexiones.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
