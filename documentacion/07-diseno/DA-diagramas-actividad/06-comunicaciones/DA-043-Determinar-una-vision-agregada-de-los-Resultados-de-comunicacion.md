# DA-043 — Determinar una visión agregada de los Resultados de comunicación

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-043 — Determinar una visión agregada de los Resultados de comunicación.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-043 — Determinar una visión agregada de los Resultados de comunicación |
| **Identificador** | DA-043 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-09 |
| **Última revisión** | 2026-10-09 |
| **Descripción** | Representa delimitación del ámbito, valoración de cobertura y fundamentos, síntesis sustentada o límites y conservación exigible de una visión conjunta sin modificar los Resultados individuales. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · PRC-014 · RF-000 · DOM-002 · DOM-003 · CU-040 · CU-041 · CU-042 · CU-043 · CU-044 · DA-043 |
| **Dependencias** | PRC-014 §§7.6/8.35–8.37/9.34–9.35 · RF-NOT-005/007 · RN-NOT-005/009/011 · DOM-003 §§10.10–10.11 · RN-SEG-001 · RN-AUD-001/002/003 |
| **Palabras clave** | visión agregada, ámbito, cobertura, resultados individuales, fundamentos, límites, histórico, Tipo |

---

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Estado y correspondencia material](#4-estado-y-correspondencia-material)
- [5. Revisión formal, global y primera consolidación](#5-revisión-formal-global-y-primera-consolidación)

---

## 1. Alcance y particiones

Nivel funcional o conceptual derivado de [CU-044](../../../05-casos-uso/CU-12-notificaciones/CU-044-Determinar-una-vision-agregada-de-los-Resultados-de-comunicacion.md).

**Documentation exacta del diagrama:**

> Representa delimitación del ámbito, valoración de cobertura y fundamentos, síntesis sustentada o límites y conservación exigible de una visión conjunta sin modificar los Resultados individuales.

**Partición Usuario — Documentation exacta:**

> Representa a quien solicita y recibe visión conjunta dentro del ámbito autorizado, con alcance y límites explícitos.

**Partición Sistema — Documentation exacta:**

> Representa delimitación de ámbito, síntesis sustentada o límites y conservación exigible sin modificar información individual.

## 2. Nodos y recorrido canónico

Referencias auxiliares sólo documentales; nombres y Documentation independientes.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Usuario · Initial Node | Inicio | Inicia una solicitud de visión conjunta de Resultados de una Notificacion identificable. | N02 — Solicitar visión agregada de comunicación |
| N02 | Usuario · Action | Solicitar visión agregada de comunicación | Solicita una visión conjunta con ámbito y finalidad interpretables sin acreditar totalidad, éxito o conclusión de recorridos. | N03 — Identificar Notificacion y ámbito inicial |
| N03 | Sistema · Action | Identificar Notificacion y ámbito inicial | Identifica Notificacion y contexto inicial necesarios para comprobar autorización del alcance solicitado. | N04 — ¿Está autorizada la visión solicitada? |
| N04 | Sistema · Decision Node | ¿Está autorizada la visión solicitada? | Comprueba autorización efectiva para el alcance requerido sin reducirlo silenciosamente a información visible o revelar datos no autorizados. | [sí] N05 — Precisar ámbito de la visión solicitada; [no] N21 — Reunir impedimentos de la solicitud |
| N05 | Sistema · Action | Precisar ámbito de la visión solicitada | Precisa conjunto de destinatarios, finalidad y alcance temporal pertinentes, diferenciando subconjunto legítimo de totalidad de Notificacion. | N06 — ¿Es suficiente el contexto de la visión? |
| N06 | Sistema · Decision Node | ¿Es suficiente el contexto de la visión? | Comprueba ámbito esencial identificable sin exigir que todos los recorridos hayan concluido o dispongan de Resultado. | [sí] N07 — Recuperar Resultados y antecedentes individuales; [no] N21 — Reunir impedimentos de la solicitud |
| N07 | Sistema · Action | Recuperar Resultados y antecedentes individuales | Recupera información individual pertinente y sus fundamentos sin sustituir Resultados o reinterpretar hechos históricos desde datos actuales. | N08 — Valorar cobertura y reglas de síntesis |
| N08 | Sistema · Action | Valorar cobertura y reglas de síntesis | Valora cobertura, vigencia, significados y reglas para lo solicitado, sin descartar lagunas o imponer fórmula universal de agregación. | N09 — ¿Puede sustentarse la visión solicitada? |
| N09 | Sistema · Decision Node | ¿Puede sustentarse la visión solicitada? | Comprueba fundamentos suficientes para lo que la visión afirma sobre su ámbito explícito, sin exigir conclusión definitiva universal. | [sí] N10 — Determinar visión solicitada y fundamentos; [no] N11 — Valorar una visión de alcance menor |
| N10 | Sistema · Action | Determinar visión solicitada y fundamentos | Determina visión sustentada con cobertura, fundamentos y límites, sin convertir un subconjunto solicitado en totalidad o borrar diversidad individual. | N15 — Reunir visión y alcance de síntesis |
| N11 | Sistema · Action | Valorar una visión de alcance menor | Valora si un alcance menor explícito aporta información útil y admisible sin sustituir silenciosamente la finalidad solicitada. | N12 — ¿Puede sustentarse una visión de alcance menor? |
| N12 | Sistema · Decision Node | ¿Puede sustentarse una visión de alcance menor? | Comprueba utilidad, admisibilidad y fundamentos del alcance menor sin presentar sólo valores conocidos como totalidad. | [sí] N13 — Determinar visión de alcance menor y límites; [no] N14 — Precisar límites que impiden la síntesis |
| N13 | Sistema · Action | Determinar visión de alcance menor y límites | Determina visión admisible de alcance menor precisando diferencia respecto de lo solicitado, cobertura y límites de conocimiento. | N15 — Reunir visión y alcance de síntesis |
| N14 | Sistema · Action | Precisar límites que impiden la síntesis | Precisa qué no puede afirmarse y sus fundamentos sin inventar clasificación agregada, éxito o fallo total. | N15 — Reunir visión y alcance de síntesis |
| N15 | Sistema · Merge Node | Reunir visión y alcance de síntesis | Reúne visión solicitada, visión de alcance menor o límites de síntesis como alternativas antes de resolver conservación, sin concurrencia. | N16 — Precisar conservación y trazabilidad exigibles |
| N16 | Sistema · Action | Precisar conservación y trazabilidad exigibles | Precisa qué debe conservarse según reglas, sin imponer agregado persistente para toda consulta y explicitando obligaciones esenciales no interpretables. | N17 — Conservar alcance y trazabilidad exigibles |
| N17 | Sistema · Action | Conservar alcance y trazabilidad exigibles | Satisface conservación aplicable de alcance, fundamentos y trazabilidad sin alterar información individual ni duplicar hechos ante reiteración. | N18 — ¿Se cumple la conservación exigible? |
| N18 | Sistema · Decision Node | ¿Se cumple la conservación exigible? | Comprueba cumplimiento del conjunto esencial aplicable, diferenciando ausencia legítima de agregado persistente de obligación desconocida, fallo o conservación parcial. | [sí] N19 — Comunicar visión y alcance sustentados; [no] N20 — Comunicar límites de conservación de la visión |
| N19 | Sistema · Action | Comunicar visión y alcance sustentados | Comunica visión o límites conocidos con cobertura y conservación exigible satisfecha, sin presentar alcance menor como totalidad o límite como Resultado final. | N24 — Fin |
| N20 | Sistema · Action | Comunicar límites de conservación de la visión | Comunica alcance conocido y límites reales de conservación sin afirmar cumplimiento íntegro o borrar información válida. | N24 — Fin |
| N21 | Sistema · Merge Node | Reunir impedimentos de la solicitud | Reúne falta de autorización o contexto esencial insuficiente antes de recuperar información para síntesis, sin concurrencia. | N22 — Conservar motivo de impedimento de la visión |
| N22 | Sistema · Action | Conservar motivo de impedimento de la visión | Conserva motivo y trazabilidad exigibles dentro del alcance permitido sin acceder a información no autorizada o fabricar Resultado agregado. | N23 — Comunicar solicitud de visión impedida |
| N23 | Sistema · Action | Comunicar solicitud de visión impedida | Comunica impedimento y límites permitidos sin equiparar falta de evaluación con fallo de comunicación externa. | N24 — Fin |
| N24 | Sistema · Activity Final Node | Fin | Finaliza con visión o límites comunicados y conservación exigible satisfecha, límites de conservación o impedimento, sin modificar Resultados individuales. | Sin salida |

## 3. Decisiones y convergencias

Cinco decisiones: autorización, contexto esencial, visión solicitada sustentable, visión de alcance menor sustentable y conservación exigible. Visión solicitada puede expresar diversidad o límites individuales conocidos cuando eso satisfaga finalidad y reglas; no exige universalmente todos los recorridos concluidos. Cubrir todo el subconjunto solicitado no convierte esa visión en totalidad de Notificacion. La alternativa de alcance menor mantiene diferencia explícita respecto de lo solicitado.

Tres alcances confluyen a Reunir visión y alcance de síntesis: visión solicitada, visión de alcance menor y límites que impiden síntesis. Dos impedimentos previos confluyen a Reunir impedimentos de la solicitud. Son Merge, no Join; no concurrencia. Cada Action tiene una entrada, Inicio ninguna y Fin sin salida. Tres comunicaciones finales llegan a Fin.

Precisar conservación y trazabilidad exigibles no impone persistir agregado en toda consulta. Conservar alcance y trazabilidad exigibles aplica obligaciones conocidas; desconocimiento esencial de ellas impide afirmar cumplimiento en la decisión siguiente. Resultado individual, hecho y estado general se preservan. Ausencia de nuevo agregado cuando no sea exigible es compatible con cumplimiento; fallo o parcialidad esenciales tienen salida de límites.

No se determina otro Resultado individual, envía comunicación, agrega entre Notificaciones o impone fórmula universal. CU-044 gobierna cobertura, significado, vigencia, Tipo, Fechas, novedad y fronteras. DS evaluado sin colaboración temporal adicional confirmada y sin nuevo identificador.

## 4. Estado y correspondencia material

**Primera consolidación 2026-10-09:** CU-044, DA-043 y guía DA 1.0 Consolidados tras fase persistida En revisión, revisión formal/global y contraste material cerrado. CU: 48 criterios, 45 conformes y tres no aplicables. DA: 43 criterios, 39 conformes y cuatro no aplicables. XMI corregido confirma 24 nodos, dos particiones y 28 flujos; Documentation de Sistema y Fin subsanada. Imagen previa revisada como complemento visual. Sin cambios adicionales necesarios en Visual Paradigm. Guía CU 0.1 En elaboración con revisión documental completada y materialización futura pendiente. DS evaluado sin nuevo identificador.

Contraste material cerrado 2026-10-09 mediante fav(20261009-185928).xmi: 24 nodos, dos particiones, 28 Control Flows sin nombre, cinco Decision Nodes, dos Merge Nodes y diez guardas. Nombres, tipos, pertenencias, extremos y Documentation de diagrama, particiones y nodos conformes. Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. Tres alcances confluyen antes de conservación y dos impedimentos previos al otro Merge; tres comunicaciones finales alcanzan Fin. Imagen DA-043 — Determinar una visión agregada de los Resultados de comunicación.jpg revisada junto a fav(20261009-185545).xmi; Documentation de Sistema y Fin subsanada en el XMI actualizado. No se afirma disponer de imagen posterior. Revisión visual y estructural complementarias; sin cambios adicionales necesarios en Visual Paradigm.

## 5. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-09 conforme a CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §14.4, NOM-002 y NOM-004. Fase 0.1 En revisión persistida antes de primera consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuente/DA/guías, referencias, enlaces y rutas relativas, dependencias, terminología, pendientes, estado, versión, fecha y trazabilidad. Se conservan criterios literales y evidencias individuales.

PRC-014 §§8.35/9.34 respalda visión general cuando resulte necesaria, derivada de Resultados individuales sin eliminarlos o sustituirlos. Usuario se deriva de actuaciones autorizadas de §7.6; no se atribuye interfaz literal de consulta al proceso. RF-NOT-005/RN-NOT-005/009 y DOM-003 §10.11 preservan información individual; RF-NOT-007/RN-NOT-011 y DOM-003 §10.10 distingue estado general y no prescribe algoritmo agregado. Autorización específica conforme a RN-SEG-001.

Ámbito identifica una Notificacion y conjunto solicitado: totalidad o subconjunto legítimo. Cobertura completa del subconjunto no prueba totalidad de Notificacion. Solicitud no autorizada se impide sin reducir silenciosamente alcance o revelar información restringida. Contexto esencial no identificable impide valoración; lagunas dentro de ámbito identificable pueden expresarse como límites. Cada NotificacionDestinatario preserva identidad y significado, sin fusionar por Persona, canal o etiqueta.

La visión solicitada puede ser descriptiva y expresar diversidad, Resultados ausentes o límites conocidos cuando satisfaga finalidad y reglas. No exige universalmente concluir todos los recorridos o producir un único valor. Si no puede sustentarse lo solicitado, se valora alcance menor útil y admisible, con diferencia explícita; si tampoco es sustentable, se precisan límites. No presentar valores conocidos como totalidad, ausencia de Resultado como fallo o dato anterior como recién verificado. Un éxito o fallo individual no acredita totalidad. Coincidencia de etiquetas no acredita equivalencia de significado o fundamento.

No se inventa fórmula de mayoría, peor Resultado, último valor, prioridad de canal o ponderación universal. Regla esencial no interpretable se comunica como límite, sin conclusión ficticia; descripción de lo conocido sólo cuando conserva utilidad y alcance admisible. No se fuerza conclusión individual o invoca CU-043 por cada destinatario. Visión suficientemente sustentada sobre ámbito completo no equivale automáticamente a Resultado global definitivo de recorridos todavía abiertos.

Estado general, estado individual y Resultado individual permanecen diferenciados; no hay cambio automático de estado general ni sobrescritura de Resultados. Tipo conserva apartados semánticos y hojas admisibles diferenciados; eventual clasificación agregada exige justificación y apartado responsable, sin catálogo rígido, clase ResultadoAgregado o atributo nuevo obligatorio. Opciones futuras compatibles pueden añadirse sin código por hoja; una etiqueta no aporta por sí sola reglas de combinación nuevas o capacidad técnica.

Conservación y trazabilidad exigibles se precisan antes de satisfacerlas. No se impone materializar un agregado en toda consulta. Ausencia legítima de agregado persistente es compatible con obligaciones satisfechas; obligación esencial desconocida, fallo, parcialidad o indeterminación no acredita cumplimiento. Visión calculada y conservación completa son distintos. Límite de síntesis completamente conservado no acredita conclusión agregada. Reiteración del mismo ámbito, fundamento y alcance no produce otro hecho ficticio; contexto relevante nuevo no se descarta por coincidir etiqueta.

PRC-014 §§8.36–8.37/9.35, RN-AUD-001/002/003 y fuentes individuales preservan fundamentos, histórico y contexto temporal cuando corresponda. Cambios actuales de contactos, preferencias, Plantilla, Configuracion, Tipo o reglas no reinterpretan hechos anteriores. Información posterior puede fundamentar otra visión preservando interpretación anterior exigible. Fechas funcionales pertinentes conservan significado y precisión conocida mediante Fecha/Tipo, sin tiempo técnico obligatorio. Auditoria complementa información funcional; fallos al comunicar no borran lo conservado.

CU-040 realiza intento, CU-041 evalúa procedencia, CU-042 registra información posterior y CU-043 determina Resultado final individual. CU-044 utiliza antecedentes disponibles sin llamadas include/extend obligatorias, otro intento o hecho externo nuevo. Búsqueda/listado general, agregación entre Notificaciones, estadísticas, coordinación automática y edición de reglas mantienen fronteras. No se declara totalmente cubierto PRC-014.

DA-043 distingue cinco decisiones, tres alcances de síntesis y tres comunicaciones finales. Guía secuencial de 24 pasos y 28 conexiones con Documentation junto al elemento y extremos por referencia auxiliar/nombre al existir ambos. Nombres y descripciones UML no incorporan códigos internos. DS evaluado conforme a DS-000 §§5/6.1: pluralidad de destinatarios y síntesis de información disponible no confirman colaboración temporal adicional que aporte claridad sobre DA. Sin interacción nueva de canal o espera abierta desde envío; no se reserva identificador. Reevaluar ante automatización, colaboración externa o diseño pertinente.

RF-000 0.9 En revisión, DOM-002 0.9 En revisión y DOM-003 1.3 Consolidado conservan estados. No quedan pendientes esenciales del objetivo delimitado; precisión futura de reglas compatibles no se confunde con fórmula universal ya decidida. Guía CU mantiene únicamente materialización/contraste en futura vista temática; no se acredita creación del Use Case ni se inicia UCD aislado, agrupamiento, clases, datos o implementación. Cierres previos permanecen.

Contraste material cerrado 2026-10-09 mediante fav(20261009-185928).xmi: 24 nodos, dos particiones, 28 Control Flows sin nombre, cinco Decision Nodes, dos Merge Nodes y diez guardas. Nombres, tipos, pertenencias, extremos y Documentation de diagrama, particiones y nodos conformes. Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. Tres alcances confluyen antes de conservación y dos impedimentos previos al otro Merge; tres comunicaciones finales alcanzan Fin. Imagen DA-043 — Determinar una visión agregada de los Resultados de comunicación.jpg revisada junto a fav(20261009-185545).xmi; Documentation de Sistema y Fin subsanada en el XMI actualizado. No se afirma disponer de imagen posterior. Revisión visual y estructural complementarias; sin cambios adicionales necesarios en Visual Paradigm.

Esta revisión conserva comportamiento, Actor, nombres, Documentation y conexiones; añade criterios, evidencias, cierre y estados coordinados.
Evaluados **43 criterios de DA-000 §19: 39 conformes y cuatro no aplicables** (17, 25, 26 y 36).

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Ámbito, cobertura, suficiencia, alcance menor y conservación justifican DA. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 identifica CU-044 como fuente principal enlazada. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | CU-044 §7 identifica PRC/RF/RN/DOM y marcos responsables. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | Sin traslado automático de comportamiento histórico; validado con fuentes vigentes. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Nivel compatible con madurez del análisis, sin diseño técnico anticipado. |
| 7 | las actividades tienen un significado claro; | Conforme | Acciones distinguen ámbito, recuperación, valoración, síntesis y conservación. |
| 8 | la granularidad resulta coherente; | Conforme | 24 nodos; no nodo por cada destinatario, canal o etiqueta. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | Documentation del diagrama, particiones y nodos conforme en XMI actualizado. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía incorpora Documentation exacta junto a cada paso. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Cinco decisiones: autorización, contexto, visión solicitada, alcance menor y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU-044 §§2/5 y PRC-014 §§8.35/9.34 sustentan condiciones y límites. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | Diez guardas sí/no semánticas, completas y confirmadas en XMI. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | Nombres/Documentation independientes de referencias auxiliares N01–N24. |
| 15 | las alternativas relevantes están representadas; | Conforme | Visión solicitada, alcance menor y límites de síntesis representados. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | Dos Merge reúnen tres alcances o dos impedimentos alternativos. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin Fork/Join ni concurrencia que evaluar. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Merge de alternativas, sin sincronización; Fin ordinario compartido. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | Sin mecanismos técnicos de concurrencia o bloqueo impuestos. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | Usuario solicita; Sistema delimita, valora y conserva; pertenencias XMI conformes. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Particiones contextuales no convierten responsabilidades en clases o componentes. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Partición Usuario diferenciada de Actor canónico reutilizable en CU. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | No inventa proveedor, Actor destinatario, clase ResultadoAgregado o servicio técnico. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Impedimento previo y conservación parcial/fallida/indeterminada diferenciados. |
| 25 | las cancelaciones se diferencian de los fallos; | No aplicable | No representa cancelación; no altera alcance pendiente o Resultados individuales. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | Sin interrupción definida; las tres comunicaciones llegan al final ordinario. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Tres finales coherentes con alcance y obligaciones realmente satisfechas. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Solicitud o visión calculada no acredita totalidad ni conservación completa. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | Cumplimiento comprobado; estado general no cambia automáticamente por síntesis. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Fallo de informar/conservar no borra datos válidos ni reinterpreta histórico. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin callback, cola, Timer o transacción técnica obligatoria. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | Trazabilidad CU/PRC/RF/RN/DOM suficiente; DS evaluado sin nuevo identificador. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | Guía de 24 pasos y 28 conexiones, Documentation junto al nodo y extremos por código/nombre. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Bloques de ámbito/síntesis y conservación; conexiones al existir ambos extremos. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen revisada: tres alcances y finales legibles, tramos compartidos contrastados en XMI. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | No existen notas UML que evaluar. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | XMI corregido confirma 24 nodos, dos particiones y 28 flujos sin diferencias. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | XMI complementa imagen previa; no se afirma disponer de imagen posterior. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Modelo conforme tras corregir Documentation de Sistema y Fin. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen DA-043 y dos XMI identificados en cierre material y subsanación. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Aclara ámbito solicitado frente a alcance menor y conservación según exigibilidad. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-043 y título estables y localizables en fuente, guía e índice. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario coordinados con 1.0 y cierre material conforme. |

Revisión global cerrada. Se conservan nombres, tipos, Documentation, particiones y conexiones.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
