# DA-022 — Cambiar la Configuracion asignada a una Empresa

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-022 — Cambiar la Configuracion asignada a una Empresa.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-022 — Cambiar la Configuracion asignada a una Empresa |
| **Identificador** | DA-022 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-04 |
| **Última revisión** | 2026-10-05 |
| **Descripción** | Representa el cambio de Configuracion asignada a una Empresa mediante autorización, recuperación de contexto, resolución general o específica y validación de efectos e histórico, diferenciando cambio realizado, asignación sin cambio y cambio no realizado. |
| **Documentos relacionados** | CU-000 · DA-000 · RF-000 · DOM-002 · DOM-003 · CU-023 · DA-022 |
| **Dependencias** | RF-ORG-002 · RF-CFG-001/002 · RF-SEG-001 · RN-ORG-003/004 · RN-CFG-001/002/007/008 · DOM-003 §§7.10/7.11/12.1–12.3 |
| **Palabras clave** | Empresa, Configuracion, asignación, valores efectivos, histórico |

## Índice

- [1. Propósito, alcance y fuentes](#1-propósito-alcance-y-fuentes)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Estado y correspondencia material](#4-estado-y-correspondencia-material)
- [5. Revisión global y primera consolidación](#5-revisión-global-y-primera-consolidación)

---

## 1. Propósito, alcance y fuentes

Nivel funcional o conceptual. Tipo UML: Activity Diagram. Fuente principal [CU-023](../../../05-casos-uso/CU-09-tipos-configuracion/CU-023-Cambiar-la-Configuracion-asignada-a-una-Empresa.md). Las fuentes funcionales y límites se detallan allí; este DA no amplía el objetivo ni administra el contenido de Configuracion.

**Documentation exacta del diagrama:**

> Representa el cambio de Configuracion asignada a una Empresa mediante autorización, recuperación de contexto, resolución general o específica y validación de efectos e histórico, diferenciando cambio realizado, asignación sin cambio y cambio no realizado.

**Documentation exacta de la partición Administrador del Sistema:**

> Representa a quien solicita y precisa el cambio de Configuracion para una Empresa bajo contexto y autorización efectiva específicos.

**Documentation exacta de la partición Sistema:**

> Representa autorización, recuperación y resolución de contexto, valoración de límites e histórico y aplicación o comunicación del resultado de la asignación.

## 2. Nodos y recorrido canónico

Las referencias auxiliares sirven para trazabilidad documental; no se incorporan a los nombres visibles ni a Documentation. Las salidas indican también el nombre del destino.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Administrador del Sistema · Initial Node | Inicio | Comienza una solicitud administrativa para cambiar la Configuracion de una Empresa. | N02 — Solicitar cambio de configuración |
| N02 | Administrador del Sistema · Action | Solicitar cambio de configuración | El Administrador solicita cambiar la Configuracion de una Empresa existente e identifica su contexto administrativo. | N03 — Identificar Empresa y ámbito |
| N03 | Sistema · Action | Identificar Empresa y ámbito | Identifica la Empresa y el ámbito mínimo necesario para comprobar el acceso a la actuación. | N04 — ¿Está autorizado el cambio? |
| N04 | Sistema · Decision Node | ¿Está autorizado el cambio? | Comprueba la autorización efectiva para esta actuación sobre la Empresa sin deducir permisos universales de la condición de Administrador. | [sí] N05 — Precisar Configuracion de destino; [no] N20 — Reunir impedimentos del cambio |
| N05 | Administrador del Sistema · Action | Precisar Configuracion de destino | El Administrador propone una Configuracion existente como destino sin que la propuesta implique autorización, validez o cambio realizado. | N06 — Recuperar asignación y contexto |
| N06 | Sistema · Action | Recuperar asignación y contexto | Recupera asignación vigente, identidad y carácter general o específico de la propuesta, valores y reglas pertinentes, alcance de aplicación y antecedentes necesarios para conservar el histórico. | N07 — ¿Es suficiente el contexto? |
| N07 | Sistema · Decision Node | ¿Es suficiente el contexto? | Comprueba que Empresa, asignación, propuesta y reglas pertinentes permiten valorar el cambio; una propuesta sin carácter conocido no se considera específica por defecto. | [sí] N08 — ¿Es general la Configuracion propuesta?; [no] N20 — Reunir impedimentos del cambio |
| N08 | Sistema · Decision Node | ¿Es general la Configuracion propuesta? | Distingue la Configuracion general de una específica conforme al contexto confirmado, sin crear una segunda asignación. | [sí] N09 — Obtener valores generales pertinentes; [no] N10 — Resolver valores específicos y generales |
| N09 | Sistema · Action | Obtener valores generales pertinentes | Obtiene los valores generales necesarios para valorar la asignación propuesta y señala cualquier valor necesario que no pueda resolverse. | N11 — Reunir configuración efectiva propuesta |
| N10 | Sistema · Action | Resolver valores específicos y generales | Prioriza valores propios definidos y válidos de la Configuracion específica y completa los ausentes con la general; valores legítimos falsos o cero no se consideran ausentes y no se inventan valores necesarios. | N11 — Reunir configuración efectiva propuesta |
| N11 | Sistema · Merge Node | Reunir configuración efectiva propuesta | Reúne las alternativas de resolución general o específica antes de valorar la asignación; no sincroniza recorridos excluyentes ni crea otra Configuracion. | N12 — Valorar efectos y límites de la asignación |
| N12 | Sistema · Action | Valorar efectos y límites de la asignación | Valora ámbito y autorización de la propuesta concreta, valores efectivos, funciones expresamente configurables, mínimos normativos, alcance temporal y capacidad de conservar el fundamento histórico sin editar perfiles compartidos. | N13 — ¿Es válida la asignación propuesta? |
| N13 | Sistema · Decision Node | ¿Es válida la asignación propuesta? | Comprueba que la propuesta satisface los controles aplicables, permite resolver los valores necesarios y conserva interpretación histórica y mínimos obligatorios. | [sí] N14 — ¿Coincide con la asignación vigente?; [no] N20 — Reunir impedimentos del cambio |
| N14 | Sistema · Decision Node | ¿Coincide con la asignación vigente? | Compara la identidad de la Configuracion propuesta con la asignada; perfiles distintos con iguales valores efectivos siguen suponiendo un cambio de asignación. | [sí] N15 — Conservar fundamento de asignación sin cambio; [no] N17 — Cambiar Configuracion asignada |
| N15 | Sistema · Action | Conservar fundamento de asignación sin cambio | Conserva cuando corresponda el fundamento y contexto de la propuesta que ya coincide con la asignación vigente sin inventar una nueva revisión de asignación. | N16 — Comunicar asignación sin cambio |
| N16 | Sistema · Action | Comunicar asignación sin cambio | Informa de que la Configuracion propuesta ya está asignada a la Empresa y no se ha realizado otro cambio. | N23 — Fin |
| N17 | Sistema · Action | Cambiar Configuracion asignada | Cambia únicamente la asignación de la Empresa por la Configuracion validada, manteniendo exactamente una referencia sin editar perfiles ni cambiar asignaciones de otras Empresas. | N18 — Conservar asignación y fundamento histórico |
| N18 | Sistema · Action | Conservar asignación y fundamento histórico | Conserva contexto anterior y resultante, valores o referencias funcionales necesarios, fundamento, autor y resultado conforme a las reglas aplicables; la auditoría no sustituye la interpretación histórica. | N19 — Comunicar cambio de asignación |
| N19 | Sistema · Action | Comunicar cambio de asignación | Informa del cambio y su alcance sin equiparar configuración con autorización, cumplimiento ni hechos realizados y sin reinterpretar hechos anteriores. | N23 — Fin |
| N20 | Sistema · Merge Node | Reunir impedimentos del cambio | Reúne impedimentos alternativos de autorización, contexto o validez sin sincronizarlos ni modificar la asignación vigente. | N21 — Conservar motivo de cambio no realizado |
| N21 | Sistema · Action | Conservar motivo de cambio no realizado | Conserva cuando corresponda el motivo y contexto del impedimento dentro del acceso permitido y sin generar una asignación ficticia. | N22 — Comunicar cambio no realizado |
| N22 | Sistema · Action | Comunicar cambio no realizado | Comunica el impedimento y que se conserva la asignación anterior, sin sustituir automáticamente la propuesta por otro perfil. | N23 — Fin |
| N23 | Sistema · Activity Final Node | Fin | Finaliza la actuación con cambio de asignación, asignación sin cambio o cambio no realizado. | Sin salida |

## 3. Decisiones y convergencias

Las cinco decisiones tienen guardas [sí] y [no], excluyentes y exhaustivas en el contexto ya comprobado. Reunir configuración efectiva propuesta es Merge de resolución general/específica. Reunir impedimentos del cambio es Merge de autorización, suficiencia o validez rechazadas. No usar Join ni Fork: no existe paralelismo.

Cada Action tiene una única entrada. Fin recibe los tres resultados alternativos y no tiene salida. La coincidencia se comprueba después de la validez y compara identidad de Configuracion; no evita controles por igualdad aparente de valores. Los efectos temporales siguen las reglas funcionales pertinentes sin corte universal inventado.

## 4. Estado y correspondencia material

Versión 1.0 Consolidado tras fase persistida 0.1 En revisión y revisión global de 2026-10-05. Definición y realización: **23 nodos, dos particiones, 27 Control Flows, cinco Decision Nodes y dos Merge Nodes**. Imagen revisada y nuevo fav(1).xmi contrastado íntegramente sin diferencias, incluyendo Documentation del diagrama, particiones y nodos. La omisión de Documentation de Reunir configuración efectiva propuesta detectada en fav(10).xmi queda cerrada por la exportación actualizada.

No quedan correcciones materiales pendientes ni cambios necesarios en Visual Paradigm. CU-023 y guía DA quedan 1.0 Consolidados; guía CU conserva su pendiente material en futura vista temática. DS evaluado sin nuevo identificador.

## 5. Revisión global y primera consolidación

Fuentes contrastadas: CU-000 1.0 (revisión guardada 8), DA-000 1.0 (13), RF-000 0.9 En revisión (25), DOM-002 0.9 En revisión (28), DOM-003 1.2 Consolidado (38), ARQ-000 1.1 En revisión (3), NOM-001 1.3 (4), NOM-002 1.0 (6), NOM-004 1.1 (7) y DS-000 §5. Los estados En revisión de fuentes vigentes se mantienen y no se presenta su contenido como una consolidación nueva. Comprobados RF-ORG-002, RF-CFG-001/002, RF-SEG-001, RF-NOR-004, RN-ORG-003/004, RN-CFG-001/002/007/008, RN-NOR-006/007, RN-SEG-001/002/003 y RN-AUD-001/002, DOM-003 §§7.10/7.11/12.1–12.3, ARQ-000 §§13.7/21.18 y CU-000 §§4.5/9.5 bis.

Evaluados los **43 criterios de DA-000 §19: 39 conformes y cuatro no aplicables** (17, 25, 26 y 36). Los no aplicables no justifican añadir concurrencia, cancelación, interrupción o notas ajenas al objetivo.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Cinco decisiones, dos resoluciones y tres resultados justifican claridad adicional. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1: CU-023 identificado como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | CU-023 §7 y cabecera DA: RF/RN/DOM, seguridad, histórico y límites identificados. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | No se utiliza documentación antigua como fuente del comportamiento activo. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual y tipo Activity Diagram. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Solo responsabilidades y controles funcionales; no diseño técnico prematuro. |
| 7 | las actividades tienen un significado claro; | Conforme | §2: 23 nombres legibles y Documentation propia para cada nodo. |
| 8 | la granularidad resulta coherente; | Conforme | Una acción por responsabilidad relevante; no fragmenta valores en microacciones. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | XMI actualizado: 23 Documentation conformes, incluidas ambas convergencias. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía proporciona descripción junto a cada paso; omisión material detectada y corregida antes del cierre. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Autorización, suficiencia, general/específica, validez y coincidencia son condiciones reales. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | RF-ORG-002, RF-CFG-001/002, RF-SEG-001 y RN pertinentes sustentan decisiones. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | Guardas [sí]/[no] semánticas, exhaustivas bajo contexto previo; XMI conforme. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | Nombres y descripciones independientes de referencias auxiliares; estas solo sirven a tabla documental. |
| 15 | las alternativas relevantes están representadas; | Conforme | Resolución general/específica, sin cambio y tres impedimentos representados. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | Dos Merge Node verificados: resolución alternativa e impedimentos; no sincronización. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin concurrencia: no se usa Fork ni Join. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Convergencias alternativas con una salida; ninguna sincronización ficticia. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | No se anticipa concurrencia técnica ni orden transaccional de implementación. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | Dos particiones distinguen quien propone de quien comprueba/aplica/comunica. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Sistema y Administrador representan responsabilidades sin crear clases técnicas. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Partición con nombre canónico del actor; no duplica ni modifica Actor UML existente. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | Solo actor existente y Sistema conceptual; sin servicios ni participantes externos inventados. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Autorización denegada, contexto insuficiente y propuesta inválida confluyen en impedimento. |
| 25 | las cancelaciones se diferencian de los fallos; | No aplicable | No hay cancelación funcional definida en las fuentes ni añadida al alcance. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | No hay interrupción definida; Fin termina normalmente tres recorridos alternativos. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Tres comunicaciones representan cambio, asignación coincidente e impedimento. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Propuesta y solicitud no implican cambio; solo Cambiar Configuracion asignada lo realiza. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | Asignación vigente se mantiene al coincidir o rechazar; distinta de propuesta. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | No hay ramal posterior que revierta resultado por fallo transversal; conservación exigible se valora antes del cambio. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin base de datos, clases, mecanismos transaccionales ni mensajes técnicos. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | §1 y CU-023 §7: trazabilidad suficiente; no PRC artificial ni DS obligatorio. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | Guía: tipo, partición, nombre, Documentation y conexiones por extremos en cada paso. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Guía §3 comprueba seis bloques; dos contrastes sucesivos cerraron la omisión. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen revisada: recorridos y tres resultados legibles; cruces no cambian extremos, confirmados en XMI. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | No hay notas UML que complementen el modelo; comportamiento íntegro mediante nodos y flujos. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | XMI: 23 nodos, dos particiones, 27 flujos, cinco decisiones y dos Merge, sin diferencias. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Imagen y XMI se complementan: inspección visual y contraste estructural realizados. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Nombres, Documentation, guardas y particiones coinciden con el DA y su guía. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen DA-022, fav(10).xmi y nuevo fav(1).xmi vinculados al contraste; último resuelve descripción. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Hace visibles resolución, convergencias, coincidencia y tres resultados respecto al texto. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-022 y nombre específico estables; numeración independiente de CU-023. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | README DA e inventario actualizados a 1.0 Consolidado; unidad CU vinculada. |

No se han cambiado nombres, Documentation funcional, tipos, particiones, flujos ni guardas por la revisión formal. Se conserva el contraste material cerrado.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
