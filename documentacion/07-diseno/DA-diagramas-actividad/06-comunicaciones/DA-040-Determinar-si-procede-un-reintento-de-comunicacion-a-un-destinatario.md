# DA-040 — Determinar si procede un reintento de comunicación a un destinatario

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-040 — Determinar si procede un reintento de comunicación a un destinatario |
| **Identificador** | DA-040 |
| **Versión** | 1.1 |
| **Estado** | En revisión |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-09 |
| **Última revisión** | 2026-11-19 |
| **Descripción** | Representa la evaluación de antecedentes y condiciones actuales para determinar procedencia, no procedencia o indeterminación de un reintento y conservar su alcance, sin ejecutar la comunicación. El recorrido solicitado corresponde al Gestor autorizado en el ámbito de gestión pertinente. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · PRC-014 · RF-000 · DOM-002 · DOM-003 · CU-035 · CU-036 · CU-037 · CU-038 · CU-039 · CU-040 · CU-041 · DA-040 |
| **Dependencias** | PRC-014 §§7.6/8.28–8.30/9.29–9.32 · RF-NOT-003/004/005 · RN-NOT-003/005/006/009/010/011 · DOM-003 §§10.10–10.12 · RN-SEG-001 · RN-AUD-001/002/003 |
| **Palabras clave** | reintento, procedencia, fallo, destinatario, condiciones, límites, histórico, Tipo |

---

**Contraste material — 2026-11-19:** imagen y elementos del diagrama comprobados con `cursos(9).xmi` y la guía actualizada, sin diferencias que requieran corrección. Se conserva el estado funcional de la ficha; las instrucciones de cambio y registros posteriores describen sus antecedentes.

[Ver imagen vigente](<../../imagenes/diagramas-actividad/DA-040 — Determinar si procede un reintento de comunicación a un destinatario.jpg>).

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Estado y correspondencia material](#4-estado-y-correspondencia-material)
- [5. Revisión formal, global y primera consolidación](#5-revisión-formal-global-y-primera-consolidación)

---

## 1. Alcance y particiones

Este diagrama representa el recorrido solicitado por el Gestor autorizado. La automatización existente mediante PlantillaNotificacion, Recordatorio y reglas conserva las indicaciones del Gestor y las condiciones vigentes; no exige una nueva solicitud humana por cada ejecución automática autorizada. El Sistema no se representa como Actor externo de sí mismo. Este ajuste no declara contrastada una nueva variante automática ni introduce repetición por incertidumbre.

Nivel funcional o conceptual derivado de [CU-041](../../../05-casos-uso/CU-12-notificaciones/CU-041-Determinar-si-procede-un-reintento-de-comunicacion-a-un-destinatario.md).

**Documentation exacta del diagrama:**

> Representa la evaluación de antecedentes y condiciones actuales para determinar procedencia, no procedencia o indeterminación de un reintento y conservar su alcance, sin ejecutar la comunicación. El recorrido solicitado corresponde al Gestor autorizado en el ámbito de gestión pertinente.

**Partición Gestor — Documentation exacta:**

> Representa al Gestor que solicita y recibe determinación de procedencia de reintento bajo identidad de acceso y autorización específicas.

**Partición Sistema — Documentation exacta:**

> Representa valoración de antecedentes y reglas, determinación de procedencia o límites y conservación de información sin ejecutar otro intento.

## 2. Nodos y recorrido canónico

Referencias auxiliares solo documentales; nombres y Documentation independientes.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Inicia una solicitud de evaluación de reintento para una comunicación individual identificable. | N02 — Solicitar evaluación de reintento |
| N02 | Gestor · Action | Solicitar evaluación de reintento | Solicita determinar si procede un nuevo intento sin acreditar fallo, permiso o ejecución. | N03 — Identificar comunicación individual y ámbito |
| N03 | Sistema · Action | Identificar comunicación individual y ámbito | Identifica Notificacion, contexto del destinatario y ámbito para comprobar autorización de evaluación. | N04 — ¿Está autorizada la evaluación solicitada? |
| N04 | Sistema · Decision Node | ¿Está autorizada la evaluación solicitada? | Comprueba autorización efectiva para evaluar la procedencia del reintento en el ámbito identificado. | [sí] N05 — Recuperar antecedentes y condiciones actuales; [no] N20 — Reunir impedimentos previos a evaluar |
| N05 | Sistema · Action | Recuperar antecedentes y condiciones actuales | Recupera intentos anteriores, información individual y reglas actuales pertinentes sin reconstruir hechos desde datos modificados. | N06 — ¿Es suficiente el contexto de evaluación? |
| N06 | Sistema · Decision Node | ¿Es suficiente el contexto de evaluación? | Determina si puede identificarse e interpretarse el contexto individual para valorar antecedentes sin inventar destinatarios. | [sí] N07 — Valorar hechos anteriores y reglas del reintento; [no] N20 — Reunir impedimentos previos a evaluar |
| N07 | Sistema · Action | Valorar hechos anteriores y reglas del reintento | Valora información del fallo, necesidad, permiso, alternativas y condiciones de detención, diferenciando hechos conocidos de incertidumbre. | N08 — ¿Puede determinarse la procedencia del reintento? |
| N08 | Sistema · Decision Node | ¿Puede determinarse la procedencia del reintento? | Determina si existen fundamentos suficientes para decidir procedencia o no procedencia sin convertir falta de datos en fallo confirmado. | [sí] N09 — Determinar procedencia según condiciones actuales; [no] N13 — Precisar indeterminación y límites de evaluación |
| N09 | Sistema · Action | Determinar procedencia según condiciones actuales | Determina necesidad o permiso de un nuevo intento y causas de detención según hechos y reglas, sin efectuar la comunicación. | N10 — ¿Procede el reintento evaluado? |
| N10 | Sistema · Decision Node | ¿Procede el reintento evaluado? | Distingue procedencia sustentada de no procedencia sustentada, después de comprobar suficiencia de información. | [sí] N11 — Precisar fundamentos y condiciones de procedencia; [no] N12 — Precisar motivo de no procedencia |
| N11 | Sistema · Action | Precisar fundamentos y condiciones de procedencia | Precisa fundamentos y condiciones admisibles del reintento evaluado sin asignar canal utilizado o permiso permanente. | N14 — Reunir determinación y alcance de evaluación |
| N12 | Sistema · Action | Precisar motivo de no procedencia | Precisa hechos y reglas que sustentan no realizar otro intento en este contexto sin borrar antecedentes o inventar entrega. | N14 — Reunir determinación y alcance de evaluación |
| N13 | Sistema · Action | Precisar indeterminación y límites de evaluación | Precisa información esencial que falta y límites de conocimiento sin afirmar procedencia o no procedencia injustificadas. | N14 — Reunir determinación y alcance de evaluación |
| N14 | Sistema · Merge Node | Reunir determinación y alcance de evaluación | Reúne procedencia, no procedencia o indeterminación como alternativas antes de conservar su alcance, sin concurrencia. | N15 — Conservar determinación y fundamentos |
| N15 | Sistema · Action | Conservar determinación y fundamentos | Conserva determinación, fundamentos, condiciones pertinentes y límites dentro de información e histórico individual exigibles sin crear un intento. | N16 — Conservar antecedentes y trazabilidad de evaluación |
| N16 | Sistema · Action | Conservar antecedentes y trazabilidad de evaluación | Conserva antecedentes, Fechas pertinentes e histórico y trazabilidad exigibles sin sobrescribir intentos o evaluaciones anteriores. | N17 — ¿Es suficiente la conservación de evaluación? |
| N17 | Sistema · Decision Node | ¿Es suficiente la conservación de evaluación? | Comprueba conservación esencial de determinación y alcance, incluida indeterminación fundamentada, sin equipararla a ejecución. | [sí] N18 — Comunicar determinación y alcance conservados; [no] N19 — Comunicar límites de conservación de evaluación |
| N18 | Sistema · Action | Comunicar determinación y alcance conservados | Comunica procedencia, no procedencia o indeterminación y sus fundamentos conservados sin realizar ni programar otro intento. | N23 — Fin |
| N19 | Sistema · Action | Comunicar límites de conservación de evaluación | Comunica fallo, parcialidad o indeterminación esencial de conservación sin borrar información válida o ejecutar la comunicación. | N23 — Fin |
| N20 | Sistema · Merge Node | Reunir impedimentos previos a evaluar | Reúne falta de autorización o contexto individual insuficiente antes de valorar procedencia, sin concurrencia. | N21 — Conservar motivo de impedimento de evaluación |
| N21 | Sistema · Action | Conservar motivo de impedimento de evaluación | Conserva motivo y trazabilidad exigibles dentro del alcance permitido, sin decisión ficticia o acceso no autorizado. | N22 — Comunicar evaluación impedida |
| N22 | Sistema · Action | Comunicar evaluación impedida | Comunica impedimento previo y límites permitidos sin presentar ausencia de evaluación como decisión de no procedencia. | N23 — Fin |
| N23 | Sistema · Activity Final Node | Fin | Finaliza con determinación y alcance conservados, límites esenciales de conservación o evaluación impedida, sin realizar reintento. | Sin salida |

## 3. Decisiones y convergencias

Cinco decisiones: autorización, contexto, posibilidad de determinar, procedencia y suficiencia de conservación. La posibilidad de determinar se comprueba antes de preguntar si procede; su [no] identifica indeterminación y no equivale a no procedencia. Un fallo conocido con causa desconocida no implica automáticamente indeterminación si las reglas permiten decidir.

Procedencia, no procedencia e indeterminación confluyen en Reunir determinación y alcance de evaluación antes de conservar. Falta de autorización y contexto insuficiente confluyen en Reunir impedimentos previos a evaluar. Ambos son Merge, no Join. Contexto no identificable impide evaluar; contexto identificable con información esencial incompleta permite conservar límites de determinación, sin decisión ficticia.

Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. Tres comunicaciones finales distinguen determinación/alcance conservados, límites esenciales de conservación y evaluación impedida. Las tres determinaciones se comunican mediante la primera salida, manteniendo sus diferencias. Conservación suficiente de indeterminación no autoriza ejecutar.

No se realiza ni programa otro intento. No hay loop o espera de hechos futuros; antecedentes y condiciones actuales se valoran sin reescribir histórico. Fallo de conservación o incidencia posterior al informar no borra información válida ni provoca comunicación. Estado individual/general y Resultado final mantienen reglas de CU-041. DS evaluado sin colaboración temporal adicional confirmada, sin nuevo identificador.

## 4. Estado y correspondencia material

**Situación vigente — 2026-11-19:** En revisión. Especificación y guía armonizadas; aplicar únicamente los cambios de la guía conjunta y aportar XMI y JPG actualizados. Los contrastes siguientes son antecedentes de la versión anterior y no acreditan estos cambios. Se conserva la topología y la precisión compatible del reintento cuando corresponda.

### Antecedentes de contraste y consolidación


**Primera consolidación 2026-10-09:** CU-041, DA-040 y guía DA 1.0 Consolidados tras fase persistida En revisión, revisión formal/global y contraste material cerrado. CU: 48 criterios, 45 conformes y tres no aplicables. DA: 43 criterios, 39 conformes y cuatro no aplicables. Imagen/fav(7).xmi confirma 23 nodos, dos particiones y 27 flujos sin diferencias. Sin cambios necesarios en Visual Paradigm. Guía CU 0.1 En elaboración con revisión documental completada y materialización futura pendiente. DS evaluado sin nuevo identificador.

Contraste material cerrado 2026-10-09 mediante imagen DA-040 — Determinar si procede un reintento de comunicación a un destinatario.jpg y fav(7).xmi: 23 nodos, dos particiones, 27 Control Flows, cinco Decision Nodes, dos Merge Nodes y diez guardas. Nombres, tipos, Documentation de diagrama, particiones y nodos, pertenencias y extremos conformes, sin diferencias. Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. Imagen legible: impedimentos previos confluyen a su Merge y procedencia, no procedencia e indeterminación al otro antes de conservar; tres comunicaciones finales alcanzan Fin. Imagen y XMI complementarios, sin sustituir estructura por apariencia. Sin cambios necesarios en Visual Paradigm.

## 5. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-09 conforme a CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §14.4, NOM-002 y NOM-004. La fase 0.1 En revisión quedó persistida antes de esta consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuente/DA/guías, referencias, enlaces y rutas relativas, dependencias, terminología, pendientes, estado, versión, fecha y trazabilidad. Las evidencias individuales se conservan sin sustituirlas por un resumen.

PRC-014 §§8.28/9.29 sustenta evaluación después de fallo; §§8.29/9.30–9.32 aporta alternativas y causas de detención. Usuario como iniciador se deriva del papel de actuaciones autorizadas en §7.6, sin atribuir una solicitud literal de interfaz o exclusividad de Gestor/Administrador. RF-NOT-003/RN-NOT-003/010 y DOM-003 §§10.11–10.12 respaldan condiciones y límites de canales/destinos, preferencias, restricciones y Configuracion. RF-NOT-005/RN-NOT-005/009 aporta información e histórico individuales, sin atribuirle un procedimiento completo de evaluación autónoma.

La evaluación no realiza/programa otro intento ni equivale a autorización permanente. Hechos suficientemente conocidos pueden sustentar procedencia o no procedencia; información esencial insuficiente permite indeterminación sin fabricar fallo confirmado. Causa exacta desconocida no bloquea siempre si las reglas permiten decidir. Contexto no identificable impide evaluar, distinto de contexto identificable con límites de conocimiento. Indeterminación suficientemente conservada constituye información completa sobre lo conocido sin permiso de repetición.

Necesidad, permiso y capacidad técnica se distinguen. No se impone número universal de intentos, espera fija, cambio obligatorio de canal o uso de canal excluido. Las causas de detención se aplican conforme a reglas y hechos pertinentes, sin universalizar entrega, confirmación, Fecha límite, máximo, cancelación o inexistencia de canal. Alternativas evaluadas no son canales/destinos utilizados y no exigen asignar un único canal efectivo de ejecución si todavía existen varias posibilidades válidas; condiciones esenciales para decidir deben resolverse o limitar la determinación.

RF-NOT-004/RN-NOT-006 conserva dependencias del origen sin modificación automática de comunicaciones. CU-035/036/037/038/039/040 mantienen fronteras; evaluación previa no crea include/extend obligatorio ni evita revalidación de condiciones y autorización antes de actuación posterior. No se crea clase Dictamen, Reintento o Resultado ni entidad nueva obligatoria. Estado y resultado individuales/general y decisión permanecen diferenciados conforme a DOM-003 §§10.10–10.11 y RN-NOT-011. No se fabrica Resultado final de recorrido pendiente.

RN-SEG-001 y RN-AUD-001/002/003 conserva autorización específica, histórico funcional y trazabilidad. Conservación fallida, parcial o indeterminada no se presenta como completa, borra antecedentes ni provoca ejecución. Cambios posteriores de contactos, plantilla, preferencias, reglas o Configuracion no reinterpretan hechos históricos. Tipo mantiene apartados semánticos y hojas admisibles diferenciados, extensibles sin código por opción compatible; nueva hoja de canal no implementa soporte técnico. Fechas funcionales conservan sus significados propios y no se sustituyen necesariamente por marca técnica.

DS evaluado conforme a DS-000 §§5/6.1: no hay ejecución del canal o colaboración temporal adicional confirmada que aporte claridad suficiente sobre el DA. Recuperación, valoración y conservación internas no justifican por sí solas lifelines. No se reserva identificador DS; reevaluar cuando ejecución posterior o diseño aporte interacción adicional. DS-017 y cierres previos mantienen alcance y estado.

RF-000 (0.9 En revisión), DOM-002 (0.9 En revisión) y DOM-003 (1.3 Consolidado) conservan sus estados; este cierre no los consolida ni reabre. No quedan pendientes esenciales del objetivo delimitado. Ejecución de reintento y hechos posteriores mantienen cobertura por delimitar; no se declara cerrado todo PRC-014 o toda comunicación. Guía CU conserva únicamente materialización/contraste en futura vista temática. No se inicia agrupamiento UCD, clases, datos o implementación.

Contraste material cerrado 2026-10-09 mediante imagen DA-040 — Determinar si procede un reintento de comunicación a un destinatario.jpg y fav(7).xmi: 23 nodos, dos particiones, 27 Control Flows, cinco Decision Nodes, dos Merge Nodes y diez guardas. Nombres, tipos, Documentation de diagrama, particiones y nodos, pertenencias y extremos conformes, sin diferencias. Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. Imagen legible: impedimentos previos confluyen a su Merge y procedencia, no procedencia e indeterminación al otro antes de conservar; tres comunicaciones finales alcanzan Fin. Imagen y XMI complementarios, sin sustituir estructura por apariencia. Sin cambios necesarios en Visual Paradigm.

La revisión conserva comportamiento, Actor y Documentation; solo incorpora evidencias, cierre y estados coordinados.
Evaluados **43 criterios de DA-000 §19: 39 conformes y cuatro no aplicables** (17, 25, 26 y 36).

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Controles y tres determinaciones diferenciadas justifican DA. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 identifica CU-041 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | CU-041 §7 identifica PRC/RF/RN/DOM y marcos responsables. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | Sin traslado histórico automático; fuentes vigentes. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Nivel compatible con fuentes sin mecanismos técnicos anticipados. |
| 7 | las actividades tienen un significado claro; | Conforme | Acciones separan valoración, determinación y conservación de información. |
| 8 | la granularidad resulta coherente; | Conforme | 23 nodos; no nodo por cada canal o causa de fallo. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | Nombres y Documentation de diagrama, particiones y nodos conformes en fav(7).xmi. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía incorpora Documentation exacta junto a cada creación. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Cinco decisiones: autorización, contexto, posibilidad de determinar, procedencia y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU-041 §§2/5 y PRC-014 respaldan condiciones y límites de evaluación. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | Diez guardas sí/no completas, funcionales y confirmadas en XMI. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | Nombres y Documentation independientes de códigos auxiliares. |
| 15 | las alternativas relevantes están representadas; | Conforme | Procedencia, no procedencia e indeterminación confluyen antes de conservar. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | Dos Merge: determinaciones y alcance, e impedimentos previos; sin concurrencia. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | No existe Fork/Join o concurrencia representada. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Merge para alternativas; no sincronizan acciones concurrentes. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | Sin política técnica de bloqueo o concurrencia impuesta. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | Usuario solicita; Sistema identifica, valora y conserva; pertenencias conformes en XMI. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Particiones funcionales no implican clases o servicios. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Partición contextual y Actor Usuario canónico diferenciados; guía CU exige reutilización. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | Sin proveedor o Actor externo inventado para evaluar. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Impedimento e indeterminación diferenciados de fallo de conservación; parcialidad explícita. |
| 25 | las cancelaciones se diferencian de los fallos; | No aplicable | No aplica cancelación; cancelación vigente solo puede sustentar no procedencia según reglas. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | Sin interrupción definida; Fin ordinario. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Determinación/alcance, límites de conservación y evaluación impedida derivan de recorridos. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Conservar indeterminación suficientemente no autoriza repetición o éxito de comunicación. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | Determinación, estado, resultado e histórico permanecen diferenciados en CU-041 §2. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Fallo de evaluación o registro no borra antecedentes ni ejecuta otro intento. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | No impone Timer, cola, transacción o rollback. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | Trazabilidad CU/PRC/RF/RN/DOM suficiente; DS evaluado sin reserva. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | Guía contiene 23 pasos, 27 conexiones, Documentation y extremos por nombre. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Conexiones trazadas cuando existen extremos; checkpoints de contexto/determinación y conservación. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen legible: indeterminación diferenciada de no procedencia y tres salidas a Fin. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | No existen notas UML que evaluar. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | fav(7).xmi confirma 23 nodos, dos particiones y 27 flujos sin diferencias. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Imagen y XMI revisados complementariamente; estructura no inferida solo de apariencia. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente, guía y material representan mismo comportamiento sin ejecución del canal. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen DA-040 y fav(7).xmi identificados en cierre material. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Aclara posibilidad de determinar antes de procedencia y conservación de alcance conocido. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-040 y nombre estables y localizables. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario coordinados con Consolidado 1.0 y contraste cerrado. |

Revisión global cerrada. Se conservan nombres, tipos, Documentation, particiones y conexiones.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.

**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
