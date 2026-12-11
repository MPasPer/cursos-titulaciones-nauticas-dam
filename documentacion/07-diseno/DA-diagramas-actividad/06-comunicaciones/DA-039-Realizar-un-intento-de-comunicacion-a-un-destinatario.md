# DA-039 — Realizar un intento de comunicación a un destinatario

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-039 — Realizar un intento de comunicación a un destinatario |
| **Identificador** | DA-039 |
| **Versión** | 1.2 |
| **Estado** | En revisión |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-08 |
| **Última revisión** | 2026-11-19 |
| **Descripción** | Representa preparación, validación y realización de un intento individual de comunicación, interpretación de su información y conservación histórica, diferenciando impedimento previo e incertidumbre sin fabricar entrega. El recorrido solicitado corresponde al Gestor autorizado en el ámbito de gestión pertinente. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · PRC-014 · RF-000 · DOM-002 · DOM-003 · CU-035 · CU-036 · CU-037 · CU-038 · CU-039 · CU-040 · CU-041 · CU-042 · DA-039 · DS-017 |
| **Dependencias** | PRC-014 §§7.6/8.23–8.30/9.24–9.32 · RF-NOT-003/004/005 · RN-NOT-003/005/006/009/010/011 · DOM-003 §§10.10–10.12 · RN-SEG-001 · RN-AUD-001/002/003 |
| **Palabras clave** | intento, comunicación, destinatario, canal efectivo, destino, histórico, incertidumbre, Tipo |

---

**Contraste material — 2026-11-19:** imagen y elementos del diagrama comprobados con `cursos(9).xmi` y la guía actualizada, sin diferencias que requieran corrección. Se conserva el estado funcional de la ficha; las instrucciones de cambio y registros posteriores describen sus antecedentes.

[Ver imagen vigente](<../../imagenes/diagramas-actividad/DA-039 — Realizar un intento de comunicación a un destinatario.jpg>).

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Estado y correspondencia material](#4-estado-y-correspondencia-material)
- [5. Revisión formal de la unidad](#5-revisión-formal-de-la-unidad)

- [6. Revisión global y primera consolidación](#6-revisión-global-y-primera-consolidación)
- [7. Precisión compatible del reintento solicitado](#7-precisión-compatible-del-reintento-solicitado)

---

## 1. Alcance y particiones

Este diagrama representa el recorrido solicitado por el Gestor autorizado. La automatización existente mediante PlantillaNotificacion, Recordatorio y reglas conserva las indicaciones del Gestor y las condiciones vigentes; no exige una nueva solicitud humana por cada ejecución automática autorizada. El Sistema no se representa como Actor externo de sí mismo. Este ajuste no declara contrastada una nueva variante automática ni introduce repetición por incertidumbre.

Nivel funcional o conceptual derivado de [CU-040](../../../05-casos-uso/CU-12-notificaciones/CU-040-Realizar-un-intento-de-comunicacion-a-un-destinatario.md).

**Documentation exacta del diagrama:**

> Representa preparación, validación y realización de un intento individual de comunicación, interpretación de su información y conservación histórica, diferenciando impedimento previo e incertidumbre sin fabricar entrega. El recorrido solicitado corresponde al Gestor autorizado en el ámbito de gestión pertinente.

**Partición Gestor — Documentation exacta:**

> Representa al Gestor que solicita y recibe resultado de una actuación individual de comunicación bajo identidad de acceso y autorización específicas.

**Partición Sistema — Documentation exacta:**

> Representa resolución de condiciones, realización e interpretación del intento y conservación de información y límites sin fabricar entrega o repetir automáticamente.

## 2. Nodos y recorrido canónico

Referencias auxiliares solo documentales; nombres y Documentation independientes.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Inicia una solicitud de actuación individual de comunicación para una Notificacion y destinatario identificables. | N02 — Solicitar intento individual de comunicación |
| N02 | Gestor · Action | Solicitar intento individual de comunicación | Solicita realizar una actuación individual sin acreditar condiciones, realización o entrega. | N03 — Identificar comunicación individual y ámbito |
| N03 | Sistema · Action | Identificar comunicación individual y ámbito | Identifica Notificacion, contexto de destinatario y ámbito necesarios para comprobar autorización específica. | N04 — ¿Está autorizado el intento solicitado? |
| N04 | Sistema · Decision Node | ¿Está autorizado el intento solicitado? | Comprueba autorización efectiva para la actuación individual dentro del ámbito identificado. | [sí] N05 — Recuperar contexto y condiciones del intento; [no] N21 — Reunir impedimentos previos al intento |
| N05 | Sistema · Action | Recuperar contexto y condiciones del intento | Recupera contexto vigente y antecedentes comunes e individuales necesarios para interpretar condiciones sin inventar destinatarios. | N06 — ¿Es suficiente el contexto del intento? |
| N06 | Sistema · Decision Node | ¿Es suficiente el contexto del intento? | Determina si existen antecedentes esenciales para resolver condiciones admisibles sin fabricar datos o hechos. | [sí] N07 — Resolver canal efectivo y destino; [no] N21 — Reunir impedimentos previos al intento |
| N07 | Sistema · Action | Resolver canal efectivo y destino | Resuelve canal efectivo, destino concreto y condiciones aplicables mediante reglas, preferencias, Configuracion y hojas admisibles de Tipo. | N08 — Validar condiciones actuales del intento |
| N08 | Sistema · Action | Validar condiciones actuales del intento | Valida destinatario, contenido, canal, destino y demás condiciones obligatorias y alcance vigente antes de realizar. | N09 — ¿Es admisible realizar el intento? |
| N09 | Sistema · Decision Node | ¿Es admisible realizar el intento? | Determina si están resueltas las condiciones esenciales actuales para efectuar la actuación individual. | [sí] N10 — Realizar intento de comunicación; [no] N21 — Reunir impedimentos previos al intento |
| N10 | Sistema · Action | Realizar intento de comunicación | Realiza una actuación individual mediante canal y destino resueltos sin inferir entrega o autorizar reintento automático. | N11 — Obtener información disponible del intento |
| N11 | Sistema · Action | Obtener información disponible del intento | Obtiene información disponible sobre realización, envío, fallo, entrega u otra situación sin exigir evidencia inexistente. | N12 — ¿Es suficiente la información sobre la realización? |
| N12 | Sistema · Decision Node | ¿Es suficiente la información sobre la realización? | Distingue hechos sustentados de información insuficiente para determinar qué ocurrió tras invocar realización. | [sí] N13 — Interpretar hechos conocidos del intento; [no] N14 — Identificar incertidumbre sobre la realización |
| N13 | Sistema · Action | Interpretar hechos conocidos del intento | Interpreta hechos conocidos, causas relevantes y alcance de envío o entrega acreditados sin inferir lectura o confirmación. | N15 — Reunir información interpretable del intento |
| N14 | Sistema · Action | Identificar incertidumbre sobre la realización | Identifica qué permanece incierto sin afirmar ausencia de intento o repetir automáticamente una actuación que pudo ocurrir. | N15 — Reunir información interpretable del intento |
| N15 | Sistema · Merge Node | Reunir información interpretable del intento | Reúne interpretación de hechos conocidos o incertidumbre como alternativas previas a conservar información, sin concurrencia. | N16 — Conservar información y situación individual |
| N16 | Sistema · Action | Conservar información y situación individual | Conserva información conocida o incierta y situación individual conforme a reglas, sin fabricar entrega o resultado final. | N17 — Conservar histórico y trazabilidad del intento |
| N17 | Sistema · Action | Conservar histórico y trazabilidad del intento | Conserva antecedentes, canal, destino y Fechas pertinentes cuando consten y trazabilidad exigibles sin sobrescribir hechos anteriores. | N18 — ¿Es suficiente la conservación de información? |
| N18 | Sistema · Decision Node | ¿Es suficiente la conservación de información? | Determina si se conservó información esencial del alcance conocido o incierto sin equiparar suficiencia con entrega. | [sí] N19 — Comunicar información del intento conservada; [no] N20 — Comunicar límites de conservación del intento |
| N19 | Sistema · Action | Comunicar información del intento conservada | Comunica información conservada y límites de conocimiento sin acreditar realización o entrega cuando permanezcan inciertas. | N24 — Fin |
| N20 | Sistema · Action | Comunicar límites de conservación del intento | Comunica fallo, parcialidad o indeterminación esencial de conservación sin borrar hechos válidos o repetir realización. | N24 — Fin |
| N21 | Sistema · Merge Node | Reunir impedimentos previos al intento | Reúne falta de autorización, contexto insuficiente o condiciones inadmisibles antes de invocar realización, sin concurrencia. | N22 — Conservar motivo de impedimento previo |
| N22 | Sistema · Action | Conservar motivo de impedimento previo | Conserva motivo y trazabilidad exigibles del impedimento previo sin registrar un intento realizado ficticiamente. | N23 — Comunicar intento no realizado por impedimento |
| N23 | Sistema · Action | Comunicar intento no realizado por impedimento | Comunica impedimento previo y alcance permitido sin confundirlo con realización incierta o intento fallido efectivamente realizado. | N24 — Fin |
| N24 | Sistema · Activity Final Node | Fin | Finaliza con información conservada, límites esenciales de conservación o impedimento previo, sin reintento automático. | Sin salida |

## 3. Decisiones y convergencias

La particularización de ejecución de reintento solicitado se conserva en CU-040 §2. No representa un bucle dentro de esta solicitud. En DA-039, Recuperar contexto y condiciones del intento recupera antecedentes; Resolver canal efectivo y destino resuelve la combinación admisible; Validar condiciones actuales del intento y ¿Es admisible realizar el intento? incluyen condiciones actuales de repetición y detención; Realizar intento de comunicación invoca una sola actuación nueva; Conservar información y situación individual y Conservar histórico y trazabilidad del intento preservan su información separada. No se requiere nodo adicional.

En DS-017, resolver condiciones actuales del intento y devolver condiciones y admisibilidad incluyen la particularización pertinente antes del fragmento Condiciones del intento. Sólo [condiciones admisibles] invoca realizar intento individual una vez; interpretar y conservar información individual mantiene histórico de actuaciones diferenciado. Replies actuales conservan sus llamadas y no acreditan entrega o permiso futuro. No se requiere lifeline, fragmento, guarda o mensaje adicional. Las responsabilidades conceptuales existentes conservan su significado.

Cinco decisiones: autorización, contexto suficiente, condiciones admisibles, información de realización y suficiencia de conservación. Tres impedimentos iniciales confluyen en Reunir impedimentos previos al intento. Interpretación conocida e incertidumbre confluyen en Reunir información interpretable del intento antes de conservar. Ambos son Merge, no Join.

Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. Tres comunicaciones finales distinguen información conservada, límites esenciales de conservación e impedimento previo. Información conservada puede expresar incertidumbre y no acredita realización o entrega. La información suficiente sobre realización puede acreditar fallo de comunicación; no es una pregunta de entrega correcta.

Conservación fallida, parcial o indeterminada tras invocar realización sigue CU-040 §§2/5/6; no vuelve al impedimento previo ni permite repetir la actuación. No se representa loop, espera de evidencia futura o mecanismo técnico. Incidencia posterior al informar no elimina hechos válidos. Estado individual y general diferenciados conforme a reglas; no se sustituye histórico por resultado vigente. DS-017 detalla colaboración temporal sin equivalencia uno a uno con nodos.

## 4. Estado y correspondencia material

**Situación vigente — 2026-11-19:** En revisión. Especificación y guía armonizadas; aplicar únicamente los cambios de la guía conjunta y aportar XMI y JPG actualizados. Los contrastes siguientes son antecedentes de la versión anterior y no acreditan estos cambios. Se conserva la topología y la precisión compatible del reintento cuando corresponda.

### Antecedentes de contraste y consolidación


**Primera consolidación 2026-10-09:** CU-040, DA-039, DS-017 y guías DA/DS 1.0 Consolidados tras fase persistida 0.1 En revisión, revisión documental, contrastes materiales cerrados y revisión global. CU: 48 criterios, 45 conformes y tres no aplicables; DA: 43 criterios, 39 conformes y cuatro no aplicables; DS: 45 criterios, 44 conformes y uno no aplicable. DA-039: contraste cerrado con imagen revisada y fav(3).xmi, 24 nodos, dos particiones, 28 flujos, cinco decisiones y dos Merge, sin diferencias. DS-017: imagen revisada y fav(6).xmi confirman cinco participantes, tres alt anidados, seis guardas y 17 mensajes (siete síncronos y diez replies), con extremos de los pasos 8 y 9 corregidos y sin diferencias restantes. Nombres, tipos, Documentation, pertenencias y extremos conformes; imagen y XMI complementarios. Guía CU 0.1 En elaboración con revisión documental completada; únicamente materialización/contraste del Use Case y Association en futura vista temática pendientes. No hay cambios adicionales que trasladar a Visual Paradigm.

## 5. Revisión formal de la unidad

Fuentes vigentes contrastadas: CU-000 §25, DA-000 §19, DS-000 §§5/6.1/17, PRC-014 §§7.6/8.23–8.27/8.31–8.35/9.24–9.33, RF-000 (0.9 En revisión), DOM-002 (0.9 En revisión), DOM-003 (1.3 Consolidado), ARQ-000 §21.18, NOM-001 §14.4, NOM-002 y NOM-004. Las fuentes En revisión no se consolidan por esta evaluación.

RF-NOT-003 y RN-NOT-003/010 sustentan resolución de canal efectivo/destino y condiciones aplicables; preferencias personales y Configuracion respetan disponibilidad, restricciones y obligaciones. RF-NOT-005 y RN-NOT-005/009 conservan información e histórico individuales. RN-NOT-006 y RF-NOT-004 mantienen dependencias actuales del origen sin modificar otros objetivos automáticamente. DOM-003 §§10.10–10.12 conserva clasificación/estado general e individual diferenciados y canal/resultado opcionales según contexto; antes de realizar, canal efectivo obligatorio resuelto. No se fabrica destinatario o Resultado final.

PRC-014 separa envío, entrega, lectura y confirmación y prohíbe inferir entrega desde inicio o ausencia de error. Una actuación realizada que falla puede quedar correctamente registrada; información incierta conservada no demuestra realización. Fallo esencial de conservación posterior no borra hecho válido, vuelve al impedimento previo o autoriza repetición. Reintentos y hechos posteriores conservan tratamientos por delimitar. RN-SEG-001 y RN-AUD-001/002/003 sustentan autorización específica, histórico y trazabilidad. Tipo conserva apartados/hojas extensibles; un canal clasificatorio nuevo no incorpora automáticamente soporte técnico.

La colaboración del DS es conceptual y no impone proveedor universal, clase técnica, Timer, cola, bloqueo o rollback. Sus replies devuelven llamadas concretas; la información disponible de Realización de comunicación no representa entrega o respuesta futura del destinatario. CU previos conservan fronteras, sin include/extend obligatorio. No se detecta modificación necesaria de nombres o Documentation UML.

Evaluados **43 criterios de DA-000 §19: 39 conformes y cuatro no aplicables** (17, 25, 26 y 36).

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Controles previos y distinción entre hechos/incertidumbre y conservación justifican DA. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 identifica CU-040 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | CU §7 identifica procesos, RF/RN, dominio y marcos. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | Fuentes vigentes, sin traslado histórico automático. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Sin mecanismos de infraestructura anticipados. |
| 7 | las actividades tienen un significado claro; | Conforme | Acciones separan condiciones, realización, información y conservación. |
| 8 | la granularidad resulta coherente; | Conforme | 24 nodos; no uno por cada canal, causa o destinatario. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | Documentation de nodos, particiones y diagrama conforme en fav(3).xmi. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía incorpora Documentation exacta durante creación de elemento. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Cinco decisiones de autorización, contexto, admisibilidad, información y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU §§2–5 y PRC-014 respaldan condiciones. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | Diez guardas sí/no completas y semánticas. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | Nombres/Documentation independientes de códigos auxiliares. |
| 15 | las alternativas relevantes están representadas; | Conforme | Interpretación de hechos y de incertidumbre confluyen antes de conservar; tres resultados finales. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | Dos Merge: impedimentos previos e información interpretable; sin éxito ficticio de parciales. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin Fork/Join o concurrencia representados. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Merge alternativos, no sincronización. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | No se anticipa bloqueo o concurrencia técnica. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | Usuario solicita; Sistema resuelve, realiza y conserva; partición Usuario corregida y confirmada. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Particiones funcionales no implican clases. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Guía CU prevé Usuario canónico; partición contextual conforme al modelo. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | Sin Actor externo o proveedor inventado. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Impedimentos previos y límites posteriores diferenciados; parcialidad explícita en CU §5. |
| 25 | las cancelaciones se diferencian de los fallos; | No aplicable | No aplica cancelación dentro del recorrido; cancelación vigente solo impide intento. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | Sin interrupción definida; Fin ordinario. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Información conservada, límites e impedimento derivables de tres recorridos. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Realización invocada o información suficiente no implican entrega o éxito ficticio. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | Estado individual y hechos realizados diferenciados del intento y del conocimiento disponible. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Fallo posterior no borra hecho realizado ni vuelve al impedimento previo. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin Timer, cola, transacción o rollback impuestos. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | Trazabilidad CU/PRC/RF/RN/DOM suficiente; DS justificado sin uno a uno. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | Guía: 24 pasos y 28 conexiones con Documentation y extremos por nombre. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Construcción secuencial con extremos disponibles y bloques funcionales. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen legible con ramas conocidas/inciertas y resultados diferenciados. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | Sin notas UML que evaluar. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | XMI corregido confirma 24 nodos, dos particiones y 28 flujos sin diferencias. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Imagen previa y nueva exportación complementarias. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente, guía y material DA representan mismo comportamiento. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen DA-039 y fav(3).xmi identificados en cierre material. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Aclara antes/después de realizar y diferencia conservación de evidencia de entrega. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-039 y nombre estables y localizables. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice e inventario reflejan Consolidado 1.0 y contraste cerrado. |

Documentación y contraste DA conformes; no requiere cambios de Visual Paradigm.

## 6. Revisión global y primera consolidación

Revisión global completada el 2026-10-09 conforme a ARQ-000 §21.18 y NOM-001 §14.4, después de la fase diferenciada En revisión persistida. Comprobados propósito, alcance, estructura, coherencia interna y entre CU/DA/DS/guías, terminología, fuentes, dependencias, trazabilidad, enlaces y rutas, pendientes, estado, versión y fecha. Los 136 criterios literales y sus evidencias individuales se conservan: 128 conformes y ocho no aplicables, sin pendientes esenciales del objetivo delimitado.

Se mantiene el objetivo de un intento individual: autorización y condiciones actuales antes de realizar, canal efectivo y destino admisibles, interpretación de hechos conocidos o incertidumbre, conservación individual e histórico, y comunicación del alcance real. DA distingue impedimento previo de límites posteriores; DS conserva esa semántica mediante colaboración entre condiciones, realización e información histórica, sin correspondencia uno a uno con los nodos. Su Usuario deriva del Actor canónico existente, identificado en la transición del XMI; no hay un segundo Actor Usuario. Reply devuelve una llamada concreta, sin acreditar entrega por ausencia de error o desde la respuesta de realización.

RF-NOT-003/005, RN-NOT-003/005/009/010/011, DOM-003 §§10.10–10.12 y PRC-014 sustentan canal, contexto individual, estados, información y antecedentes. RF-NOT-004/RN-NOT-006 mantienen dependencias del origen y fronteras con CU-035/036/037/038/039; no se impone include/extend ni modificación automática de esos objetivos. Estado general e individual, envío/entrega/lectura/confirmación y resultado de intento/final permanecen diferenciados. Una ejecución fallida puede quedar correctamente conservada; conservar incertidumbre no demuestra ejecución. Fallo de conservación posterior no borra hechos ni autoriza repetición.

RN-SEG-001 y RN-AUD-001/002/003 conservan autorización específica, histórico funcional y trazabilidad. Tipo mantiene apartados semánticos diferenciados y hojas seleccionables ampliables sin código por opción compatible; nueva hoja de canal no aporta soporte técnico automáticamente. No se inventan clases técnicas, proveedor universal, Timer, cola, bloqueo o rollback. Reintentos y recepción de hechos posteriores conservan sus tratamientos por delimitar, sin introducir bucle automático o espera indefinida.

RF-000 y DOM-002 conservan su estado En revisión; este cierre no los consolida. DOM-003 conserva 1.3 Consolidado. Las fuentes y cierres anteriores no se reabren. No se declara cubierta toda comunicación ni RF-NOT-004 completo. La vista CU pendiente es materialización futura documentada y no un pendiente esencial del objetivo textual. El siguiente trabajo se seleccionará desde el inventario lógico y las fuentes vigentes antes de crear otro CU y valorar sus DA/DS. No se inicia agrupamiento UCD, clases, datos o implementación.

DA-039: contraste cerrado con imagen revisada y fav(3).xmi, 24 nodos, dos particiones, 28 flujos, cinco decisiones y dos Merge, sin diferencias. DS-017: imagen revisada y fav(6).xmi confirman cinco participantes, tres alt anidados, seis guardas y 17 mensajes (siete síncronos y diez replies), con extremos de los pasos 8 y 9 corregidos y sin diferencias restantes. Nombres, tipos, Documentation, pertenencias y extremos conformes; imagen y XMI complementarios.

No cambia comportamiento, nombres ni Documentation UML. Se actualizan referencias de estado desfasadas, navegación, versiones e inventarios.

## 7. Precisión compatible del reintento solicitado

**Precisión compatible 2026-10-09:** CU-040, DA-039, DS-017 y guías DA/DS pasan a 1.1 y mantienen Consolidado conforme a NOM-001 §14.5. La ejecución solicitada de un reintento se representa como una nueva actuación individual de CU-040, con condiciones actuales revalidadas e información propia separada históricamente. CU-041 conserva evaluación de procedencia sin ejecutar; CU-042 conserva información posterior sin otro intento. No se crea CU, DA o DS adicional ni se añade loop, participante, mensaje o nodo. Nombres y Documentation UML se conservan. Guía CU 0.1 En elaboración con revisión documental completada, pendiente únicamente de futura vista temática. El contraste de cobertura de ejecución solicitada queda cerrado en inventario §26.78; no se declara cubierta programación o ejecución automática de reintentos.

Revisión de impacto completada contra PRC-014 §§8.28–8.30/9.29–9.32, RF-NOT-003/005, RN-NOT-003/005/009/010/011, DOM-003 §§10.10–10.12, CU-041/042, NOM-001 §§14.5/14.6, ARQ-000 §21.18, CU-000 §25, DA-000 §19, DS-000 §§5/6.1/17 y NOM-002/004. Se precisa un recorrido ya contenido en resolución y validación de condiciones de la actuación individual, sin cambiar objetivo, Actor, disparador o resultados. Cambios compatibles: estado Consolidado conservado y versión menor 1.1; no se repite el ciclo de primera consolidación.

Impacto CU: granularidad y duplicación (criterios 7–10), condiciones/alternativas y resultados (12–17), fuentes y dominio (18–21), relaciones y límites (26–31), propagación/estado/terminología/pendientes (42–48). Impacto DA: condiciones/guardas (11–15), responsabilidades y resultados (20–30), fuente/guía/modelo/inventario (32–43). Impacto DS: admisibilidad antes de realización, participantes, orden, operandos y replies, información disponible e histórico, correspondencia entre fuente y guía. No cambia aplicabilidad de los criterios previos; tablas y evidencias de primera consolidación se conservan como registro histórico, complementadas por esta revisión de impacto.

Se compararon tablas canónicas de nodos y mensajes, citas de Documentation, nombres, guardas, extremos y pasos de creación con las copias anteriores a esta precisión: permanecen idénticos. Los contrastes materiales previos siguen aplicables a esa estructura (DA-039: 24 nodos y 28 flujos; DS-017: cinco participantes, tres alt y 17 mensajes, siete síncronos y diez replies). No se afirma una nueva exportación o nueva revisión material. Enlaces relativos y coordinación de índices e inventario comprobados. Los cierres históricos que indicaban tratamiento por delimitar quedan actualizados por esta precisión para la ejecución solicitada; demás objetivos mantienen fronteras. No se crean clases o implementación técnica.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.

**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
