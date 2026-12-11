# DA-021 — Administrar un nodo de Tipo

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-021 — Administrar un nodo de Tipo.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-021 — Administrar un nodo de Tipo |
| **Identificador** | `DA-021` |
| **Versión** | 1.1 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-03 |
| **Última revisión** | 2026-10-14 |
| **Descripción** | Representa controles administrativos sobre Tipo y comprobación diferenciada de impacto. |
| **Documentos relacionados** | `CU-000` · `DA-000` · `RF-000` · `DOM-002` · `DOM-003` · `CU-022` · `DA-021` |
| **Dependencias** | `RF-CFG-008` · `RN-CFG-013/014` · `DOM-003 §12.5.6` |
| **Palabras clave** | Tipo, administración, rama, protección, identidad, elementos asociados, histórico |

---

## Índice

- [1. Propósito, alcance y fuentes](#1-propósito-alcance-y-fuentes)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Estado y correspondencia material](#4-estado-y-correspondencia-material)
- [5. Revisión global y primera consolidación](#5-revisión-global-y-primera-consolidación)

---

## 1. Propósito, alcance y fuentes

**Nivel:** funcional o conceptual. **Tipo UML:** Activity Diagram. Fuente principal CU-022; RF-CFG-008, RN-CFG-013/014 y DOM-003 §12.5.6 justifican los controles. RF-CFG-003/005/006 y RN-CFG-005/009/010 sustentan ampliación, elemento asociado y política. Histórico conforme a RN-AUD-001/002; autorización conforme a RF-SEG-001.

Representa una actuación concreta sobre un nodo o propuesta de nuevo nodo. No representa provisión masiva, particularización por Empresa, definición de clases ni implementación del catálogo. Crear, renombrar, reordenar, activar/desactivar, mover, recodificar y eliminar se comprueban según su impacto; no se ejecutan todas sucesivamente.

**Documentation del diagrama:** Representa la administración de un nodo de Tipo mediante comprobaciones de autorización, política de rama, protección, suficiencia del contexto e impacto sobre identidad, elementos asociados e histórico antes de aplicar y comunicar una actuación permitida.

**Documentation de Administrador del Sistema:** Representa a quien solicita y precisa una actuación administrativa sobre Tipo bajo contexto y autorización efectiva específicos.

**Documentation de Sistema:** Representa la comprobación de política, protección, identidad, elementos asociados e histórico y la aplicación y comunicación de una actuación permitida.

## 2. Nodos y recorrido canónico

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Administrador del Sistema · Initial Node | Inicio | Comienza una actuación administrativa concreta sobre un nodo de Tipo. | N02 |
| N02 | Administrador del Sistema · Action | Solicitar actuación sobre Tipo | El Administrador solicita la modalidad de actuación y señala el nodo o rama a la que se refiere bajo su contexto administrativo. | N03 |
| N03 | Sistema · Action | Identificar ámbito de actuación | Recupera la referencia mínima al nodo o rama y el contexto de la modalidad solicitada para comprobar el acceso a la actuación. | N04 |
| N04 | Sistema · Decision Node | ¿Está autorizado el acceso a la actuación? | Comprueba la autorización efectiva inicial para iniciar esta actuación sin deducir permisos universales de la condición de Administrador. | [sí] N05; [no] N17 |
| N05 | Administrador del Sistema · Action | Precisar propuesta administrativa | El Administrador precisa el cambio o nodo nuevo propuesto y el contexto necesario según la modalidad, sin que la propuesta equivalga a una actuación autorizada o realizada. | N06 |
| N06 | Sistema · Action | Recuperar política y contexto del nodo | Recupera la política de rama, origen, protección, editabilidad, disponibilidad, identidad, relaciones, definición de la clasificación, campos elementos asociados, agrupadores, opciones admitidas y usos históricos pertinentes; en creación utiliza el contexto de la rama receptora. | N07 |
| N07 | Sistema · Decision Node | ¿Es suficiente el contexto para valorar la propuesta? | Comprueba que la política y los antecedentes necesarios permiten valorar la actuación sin suposiciones sobre ramas, protección, identidad o usos. | [sí] N08; [no] N17 |
| N08 | Sistema · Decision Node | ¿Permiten las reglas esta operación? | Comprueba política de rama, origen, protección y autorización específica para la modalidad y su impacto; no trata crear, renombrar, mover, recodificar o eliminar como permisos equivalentes. | [sí] N09; [no] N17 |
| N09 | Sistema · Decision Node | ¿Requiere examen ampliado de identidad o referencias? | Determina si el impacto sobre identidad, estructura, anclajes, elementos asociados o histórico exige comprobaciones ampliadas, especialmente al mover, recodificar o eliminar. | [sí] N10; [no] N11 |
| N10 | Sistema · Action | Comprobar impacto sobre identidad y referencias | Examina rama, padre, descendientes, identidad funcional, contratos y referencias pertinentes; detecta eliminación de nodos necesarios o utilizados y cambios que alteren el significado histórico. | N11 |
| N11 | Sistema · Merge Node | Reunir comprobaciones de impacto | Reúne las alternativas de examen ampliado realizado o no necesario antes de valorar la propuesta completa, sin sincronizar recorridos excluyentes. | N12 |
| N12 | Sistema · Action | Valorar validez y conservación del significado | Valora la propuesta y los fundamentos disponibles, incluyendo elementos asociados, disponibilidad, requisitos obligatorios, coherencia jerárquica y conservación del significado e histórico. En ampliaciones comprueba el significado y la rama de la nueva opción, su incorporación a selecciones futuras mediante catálogo sin cambios de código para añadirla y el efecto de nuevos descendientes sobre una hoja utilizada. | N13 |
| N13 | Sistema · Decision Node | ¿Es válida y segura la propuesta? | Comprueba que la actuación es compatible con todos los controles exigibles y no rompe referencias necesarias ni reutiliza silenciosamente un nodo con otro significado. | [sí] N14; [no] N17 |
| N14 | Sistema · Action | Aplicar actuación permitida | Realiza únicamente la propuesta válida y autorizada; una eliminación rechazada no se transforma automáticamente en desactivación ni se reescriben hechos elementos asociados. | N15 |
| N15 | Sistema · Action | Conservar fundamento e histórico de la actuación | Conserva objeto, ámbito, modalidad, contexto previo y resultante cuando sea necesario, fundamento, autor y resultado sin depender exclusivamente de Auditoria para interpretar referencias históricas. | N16 |
| N16 | Sistema · Action | Comunicar actuación realizada | Informa del resultado y alcance de la actuación sin afirmar que un nodo existente o activo sea válido para todos los elementos asociados. | N20 |
| N17 | Sistema · Merge Node | Reunir impedimentos administrativos | Reúne impedimentos alternativos de autorización, contexto, política o propuesta sin sincronizarlos y sin aplicar cambios al nodo. | N18 |
| N18 | Sistema · Action | Conservar motivo de actuación no realizada | Conserva cuando corresponda la causa y el contexto del impedimento conforme al acceso autorizado, sin crear ni modificar el nodo para simular un resultado satisfactorio. | N19 |
| N19 | Sistema · Action | Comunicar actuación no realizada | Comunica el impedimento y su ámbito de resolución cuando corresponda; una alternativa permitida requiere una nueva propuesta comprobada y no se aplica automáticamente. | N20 |
| N20 | Sistema · Activity Final Node | Fin | Concluye la actuación con resultado realizado o no realizado comunicado y su fundamento conservado cuando corresponda. | — |

## 3. Decisiones y convergencias

Cinco decisiones comprueban acceso, suficiencia, operación permitida, necesidad de examen ampliado y validez de propuesta. El examen ampliado depende del impacto real; mover, recodificar y eliminar lo justifican especialmente. Renombrar también debe comprobarse si altera significado. La rama sin examen ampliado no evita la validación común.

Reunir comprobaciones de impacto reúne caminos alternativos antes de Valorar validez y conservación del significado. Reunir impedimentos administrativos reúne los cuatro rechazos antes de conservar y comunicar su motivo. Ambos son Merge Nodes, no Actions ni Join Nodes. Cada Action recibe una sola entrada; no existe concurrencia.

Los dos desenlaces llegan separadamente al Activity Final Node. No se inventan cancelación manual, recuperación técnica ni indisponibilidad automática como sustitución de una eliminación rechazada. El término identidad funcional o recodificación no corresponde a códigos auxiliares de la documentación.

## 4. Estado y correspondencia material

**Estado: 1.0 — Consolidado.** Contraste material completado el 2026-10-04 con la imagen DA-021 — Administrar un nodo de Tipo.jpg y fav(9).xmi. Coinciden 20 nodos, dos particiones, 24 Control Flows, cinco Decision Nodes y dos Merge Nodes; tipos reconocidos en la exportación de Visual Paradigm, nombres, Documentation de todos los nodos, diagrama y particiones, pertenencias, extremos y guardas. Cada Action recibe una única entrada. Los pasos Recuperar política y contexto del nodo y Valorar validez y conservación del significado incorporan las descripciones vigentes de clasificación, elementos asociados y ampliación mediante catálogo sin cambios de código. La imagen es legible y refleja las alternativas y desenlaces previstos. No se detectan correcciones materiales necesarias. Revisión documental formal completada en §5; el contraste material y la revisión documental se mantienen como comprobaciones distintas.

Guía específica de construcción (referencia de trabajo: `../../../implementacion/visual-paradigm/diagramas-actividad/DA-021-Implementacion-Visual-Paradigm.md`). Nombres y Documentation no incluyen códigos auxiliares.

## 5. Revisión global y primera consolidación

El 2026-10-04 se registró la fase **0.1 — En revisión** y se completó la revisión global previa a **1.0 — Consolidado**, conforme a ARQ-000 §21.18 y NOM-001 §§13–14. Se revisaron los 43 criterios de DA-000 §19: 39 conformes y cuatro no aplicables justificados; no quedan criterios pendientes ni correcciones materiales necesarias.

| Criterio | Comprobación del marco | Resultado | Evidencia particular |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | §1 y CU-022 §8: decisiones administrativas aportan claridad adicional. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1: CU-022 identificado como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | §1: RF-CFG, RN-CFG, autorización e histórico diferenciados como fuentes. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | §5 y CU-022 §8: antecedente histórico contrastado, sin autoridad independiente. |
| 5 | su nivel de representación está declarado; | Conforme | §1: nivel funcional o conceptual declarado. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | §§1–3: responsabilidades funcionales sin descomposición técnica prematura. |
| 7 | las actividades tienen un significado claro; | Conforme | §2: nombres expresan acciones y condiciones reconocibles. |
| 8 | la granularidad resulta coherente; | Conforme | §§1–3: una modalidad por actuación; controles comunes y examen ampliado según impacto. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | §2: Documentation exacta de los 20 nodos; correspondencia XMI comprobada. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía pasos 01–20: descripción junto al elemento; XMI confirma su incorporación. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | §§2/3: acceso, contexto, política, impacto y validez son condiciones reales. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | §1 y CU-022 §§4–6: controles respaldados por RF/RN/DOM. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | §2 y XMI: guardas sí/no coinciden con significado y destinos. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | §2 y XMI: nombres y Documentation sin referencias auxiliares; N01–N20 solo trazabilidad documental. |
| 15 | las alternativas relevantes están representadas; | Conforme | §§2/3: rechazo, examen ampliado y ambos desenlaces representados. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | §§2/3 y XMI: dos Merge Nodes de alternativas, con tipos de Visual Paradigm comprobados. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplica | Sin concurrencia: no procede Fork ni Join y no se introduce ninguno. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | §3: convergencias excluyentes, sin sincronización. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | §§1/3: no se anticipan paralelismo ni mecanismos técnicos. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | §1 y XMI: Administrador del Sistema y Sistema con responsabilidades claras. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | §1: particiones conceptuales no asignan clases ni componentes técnicos. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | §1 y guía: nombre canónico del Administrador; Activity Partition diferenciada del Actor UML. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | §1 y XMI: únicamente responsabilidades justificadas y nodos propios del recorrido. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | §§2/3: impedimentos de acceso, contexto, política y validez representados. |
| 25 | las cancelaciones se diferencian de los fallos; | No aplica | No se confirma cancelación funcional en las fuentes de este recorrido. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplica | No se confirma interrupción independiente; Fin representa finalización ordinaria de la actuación. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | §2: aplicación y rechazo conducen a comunicación y Fin diferenciados. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | §2: solicitar y precisar no equivalen a aplicar; controles preceden al cambio. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | §2: no realizado conserva situación anterior; realizado conserva efecto y fundamento. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | CU-022 §7 y §3: no se inventa reversión por incidencia posterior de comunicación o Auditoria. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | §1: sin persistencia, algoritmos, recuperación técnica ni colaboración de componentes. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | §1 y CU-022 §8: trazabilidad suficiente; no se fuerza PRC, ADR o DS. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | Guía pasos 01–20: tipo, partición, nombre, Documentation y conexiones junto a cada elemento. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Guía §3: bloques de solicitud/política, impacto/validez y aplicación/desenlaces contrastados. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | §4: imagen del 2026-10-04 legible; recorridos, cruces, guardas y desenlaces interpretables. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplica | Sin notas UML: no se sustituye comportamiento estructural por texto auxiliar. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | §4: fav(9).xmi verifica tipos, 24 flujos, guardas, pertenencias y Documentation. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | §4: revisión de imagen realizada además del contraste estructural. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | §4: fuente, guía, imagen y XMI coinciden en comportamiento y descripciones actualizadas. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | §4: fecha y evidencias identificadas; XMI sin autoridad semántica independiente. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | §§2/3: visualiza las cinco decisiones y dos convergencias del objetivo. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | Cabecera, guía y README: DA-021 — Administrar un nodo de Tipo, identidad estable. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | README de DA actualizado con DA-021 Consolidado y cierre material/documental. |

Se contrastaron CU-022, RF-000, DOM-002, DOM-003 §§12.4–12.6, CU-000, DA-000, DS-000 §5, NOM-001, NOM-002, NOM-004 y ARQ-000. El antecedente histórico de Tipo se trata conforme al contraste documentado en CU-022 §8, sin copiar niveles o códigos antiguos como obligaciones actuales. Las guías conservan carácter derivado. Se comprobaron cabecera, índice, enlaces, fuentes, terminología, responsabilidad de particiones y correspondencia de Documentation con la imagen y el XMI ya contrastados.

La ampliación mediante catálogo queda representada en las comprobaciones de política, contexto y validez, incluyendo hojas nuevas, restricciones de elemento asociado y conservación de referencias si una hoja usada recibe descendientes. No requiere añadir nodos ni flujos al diagrama contrastado. El cierre no inicia diseño de clases, datos ni implementación.


**Ajuste terminológico 2026-10-14:** se adopta «elemento asociado» y, para procesos que utilizan información o Resultados, «proceso asociado». Cambio editorial compatible; identidad, comportamiento, autorización, multiplicidades y estados documentales conservados. Los contrastes con imágenes/XMI anteriores corresponden a los textos de la versión entonces revisada. Pendiente trasladar los nuevos nombres y Documentation a los elementos ya materializados y contrastar su correspondencia textual; para elementos aún no construidos, utilizar esta versión. No se modifican estructuras o conexiones.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
