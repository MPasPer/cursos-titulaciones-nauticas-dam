# DA-042 — Determinar el Resultado final de una comunicación a un destinatario

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-042 — Determinar el Resultado final de una comunicación a un destinatario.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-042 — Determinar el Resultado final de una comunicación a un destinatario |
| **Identificador** | DA-042 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-09 |
| **Última revisión** | 2026-10-09 |
| **Descripción** | Representa comprobación de conclusión y suficiencia de información, determinación del Resultado final individual y conservación de su alcance, diferenciando recorrido abierto, conocimiento insuficiente e impedimentos sin fabricar hechos. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · PRC-014 · RF-000 · DOM-002 · DOM-003 · CU-035 · CU-036 · CU-037 · CU-038 · CU-039 · CU-040 · CU-041 · CU-042 · CU-043 · DA-042 |
| **Dependencias** | PRC-014 §§7.6/8.34–8.37/9.33–9.35 · RF-NOT-005/007 · RN-NOT-005/009/011 · DOM-003 §§10.10–10.11 · RN-SEG-001 · RN-AUD-001/002/003 |
| **Palabras clave** | Resultado final, destinatario, conclusión, fundamentos, incertidumbre, histórico, Tipo |

---

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Estado y correspondencia material](#4-estado-y-correspondencia-material)
- [5. Revisión formal, global y primera consolidación](#5-revisión-formal-global-y-primera-consolidación)

---

## 1. Alcance y particiones

Nivel funcional o conceptual derivado de [CU-043](../../../05-casos-uso/CU-12-notificaciones/CU-043-Determinar-el-Resultado-final-de-una-comunicacion-a-un-destinatario.md).

**Documentation exacta del diagrama:**

> Representa comprobación de conclusión y suficiencia de información, determinación del Resultado final individual y conservación de su alcance, diferenciando recorrido abierto, conocimiento insuficiente e impedimentos sin fabricar hechos.

**Partición Usuario — Documentation exacta:**

> Representa a quien solicita y recibe alcance de determinación individual bajo identidad de acceso y autorización específicas.

**Partición Sistema — Documentation exacta:**

> Representa valoración de conclusión, Resultado y límites, conservación de información individual e histórico sin realizar otra comunicación.

## 2. Nodos y recorrido canónico

Referencias auxiliares solo documentales; nombres y Documentation independientes.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Usuario · Initial Node | Inicio | Inicia una solicitud de determinación del Resultado final de una comunicación individual identificable. | N02 — Solicitar determinación del Resultado final individual |
| N02 | Usuario · Action | Solicitar determinación del Resultado final individual | Solicita una determinación individual sin acreditar por la solicitud conclusión del recorrido, hechos o Resultado final. | N03 — Identificar comunicación individual y ámbito |
| N03 | Sistema · Action | Identificar comunicación individual y ámbito | Identifica comunicación, contexto individual y ámbito necesarios para comprobar autorización de determinación. | N04 — ¿Está autorizada la determinación solicitada? |
| N04 | Sistema · Decision Node | ¿Está autorizada la determinación solicitada? | Comprueba autorización efectiva para determinar y conservar información individual dentro del ámbito identificado. | [sí] N05 — Recuperar antecedentes y reglas de comunicación; [no] N23 — Reunir impedimentos previos a determinar |
| N05 | Sistema · Action | Recuperar antecedentes y reglas de comunicación | Recupera contexto individual, antecedentes y reglas pertinentes sin reinterpretar hechos históricos desde datos cambiados. | N06 — ¿Es suficiente el contexto de determinación? |
| N06 | Sistema · Decision Node | ¿Es suficiente el contexto de determinación? | Comprueba contexto esencial identificable para valorar recorrido y conocimiento, sin exigir todavía Resultado final determinable. | [sí] N07 — Valorar hechos y reglas de conclusión; [no] N23 — Reunir impedimentos previos a determinar |
| N07 | Sistema · Action | Valorar hechos y reglas de conclusión | Valora hechos y reglas pertinentes para establecer conclusión o continuidad del recorrido sin forzar cierre o exigir todos los hechos en todos los canales. | N08 — ¿Puede establecerse si el recorrido ha concluido? |
| N08 | Sistema · Decision Node | ¿Puede establecerse si el recorrido ha concluido? | Distingue conocimiento suficiente de conclusión o continuidad frente a información insuficiente para establecer cualquiera de ellas. | [sí] N09 — ¿Ha concluido el recorrido individual?; [no] N13 — Precisar límites de conocimiento de conclusión |
| N09 | Sistema · Decision Node | ¿Ha concluido el recorrido individual? | Distingue conclusión sustentada de recorrido todavía abierto después de comprobar suficiencia de conocimiento. | [sí] N10 — Valorar hechos y reglas del Resultado final; [no] N12 — Precisar alcance del recorrido todavía abierto |
| N10 | Sistema · Action | Valorar hechos y reglas del Resultado final | Valora hechos pertinentes del recorrido concluido, incluidos antecedentes individuales, sin inferir Resultado sólo desde último intento o estado. | N11 — ¿Puede determinarse el Resultado final? |
| N11 | Sistema · Decision Node | ¿Puede determinarse el Resultado final? | Comprueba fundamento suficiente y valor admisible según reglas, diferenciando Resultado de alcance incierto permitido de mero conocimiento insuficiente. | [sí] N14 — Determinar Resultado final y fundamentos; [no] N15 — Precisar límites de determinación del Resultado |
| N12 | Sistema · Action | Precisar alcance del recorrido todavía abierto | Precisa continuidad sustentada del recorrido y sus fundamentos sin producir nuevo Resultado final o borrar información anterior válida. | N16 — Reunir determinación y alcance individual |
| N13 | Sistema · Action | Precisar límites de conocimiento de conclusión | Precisa información que falta para establecer conclusión o continuidad sin afirmar ninguna por defecto. | N16 — Reunir determinación y alcance individual |
| N14 | Sistema · Action | Determinar Resultado final y fundamentos | Determina valor individual admisible y fundamentos sustentados, diferenciando novedad real de determinación ya conservada con el mismo alcance. | N16 — Reunir determinación y alcance individual |
| N15 | Sistema · Action | Precisar límites de determinación del Resultado | Precisa qué no puede afirmarse del Resultado de un recorrido concluido sin inventar valor o sobrescribir hechos históricos. | N16 — Reunir determinación y alcance individual |
| N16 | Sistema · Merge Node | Reunir determinación y alcance individual | Reúne Resultado sustentado, recorrido abierto o límites de conclusión o Resultado como alternativas antes de conservar, sin concurrencia. | N17 — Conservar alcance y fundamentos de determinación |
| N17 | Sistema · Action | Conservar alcance y fundamentos de determinación | Conserva alcance y fundamentos exigibles sin fabricar Resultado cuando sólo se conoce continuidad o límites y sin duplicar hechos ya conservados. | N18 — Actualizar información individual según reglas |
| N18 | Sistema · Action | Actualizar información individual según reglas | Actualiza información individual exigible según determinación sustentada, preservando valores anteriores válidos y diferencias entre hecho, estado y Resultado. | N19 — Conservar histórico y trazabilidad de determinación |
| N19 | Sistema · Action | Conservar histórico y trazabilidad de determinación | Conserva antecedentes, fundamentos, Fechas pertinentes e histórico y trazabilidad exigibles sin borrar interpretación de determinaciones anteriores. | N20 — ¿Es suficiente la conservación de determinación? |
| N20 | Sistema · Decision Node | ¿Es suficiente la conservación de determinación? | Comprueba conservación esencial de alcance, consecuencias individuales e histórico sin equiparar información completa con existencia de un Resultado final. | [sí] N21 — Comunicar determinación y alcance conservados; [no] N22 — Comunicar límites de conservación de determinación |
| N21 | Sistema · Action | Comunicar determinación y alcance conservados | Comunica Resultado sustentado, continuidad o límites de conocimiento realmente conservados, diferenciando información nueva y anterior verificada. | N26 — Fin |
| N22 | Sistema · Action | Comunicar límites de conservación de determinación | Comunica fallo, parcialidad o indeterminación esencial de conservación sin borrar información válida o efectuar otra actuación de comunicación. | N26 — Fin |
| N23 | Sistema · Merge Node | Reunir impedimentos previos a determinar | Reúne falta de autorización o contexto esencial insuficiente antes de valorar recorrido, sin concurrencia. | N24 — Conservar motivo de impedimento de determinación |
| N24 | Sistema · Action | Conservar motivo de impedimento de determinación | Conserva motivo y trazabilidad exigibles dentro del alcance permitido sin determinar un Resultado ficticio o acceder a información no autorizada. | N25 — Comunicar determinación impedida |
| N25 | Sistema · Action | Comunicar determinación impedida | Comunica impedimento y límites permitidos sin afirmar ausencia de hechos externos o presentar falta de evaluación como Resultado final. | N26 — Fin |
| N26 | Sistema · Activity Final Node | Fin | Finaliza con determinación y alcance conservados, límites esenciales de conservación o impedimento, sin concluir artificialmente el recorrido o realizar otro intento. | Sin salida |

## 3. Decisiones y convergencias

Seis decisiones: autorización, contexto esencial, posibilidad de establecer conclusión, recorrido concluido, posibilidad de determinar Resultado y conservación. La pregunta sobre conclusión sólo sigue después de comprobar si puede establecerse; [no] de esa comprobación es conocimiento insuficiente, distinto de recorrido suficientemente conocido como abierto. Resultado sólo se valora después de conclusión acreditada. Un valor final de alcance incierto admitido y sustentado pertenece a determinación posible; no equivale al [no] de ¿Puede determinarse el Resultado final?.

Cuatro alcances confluyen en Reunir determinación y alcance individual: Resultado sustentado, recorrido abierto, límites de conclusión y límites de Resultado. Dos impedimentos previos confluyen en Reunir impedimentos previos a determinar. Ambos son Merge, no Join. Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. Tres comunicaciones finales distinguen alcance conservado, límites esenciales de conservación e impedimento. La primera mantiene diferenciados los cuatro alcances que recibe.

Conservar información completa sobre continuidad o límites no acredita nuevo Resultado final. Actualizar información individual según reglas preserva valores anteriores válidos y contexto histórico; no equipara estado general e individual. Determinación ya conservada no inventa otro hecho. CU-043 gobierna novedad, fundamentos, Fechas y Tipo extensible. No se realiza otro intento, fuerza conclusión o espera indefinidamente evidencia futura. DS evaluado sin colaboración temporal adicional confirmada, sin nuevo identificador.

## 4. Estado y correspondencia material

**Primera consolidación 2026-10-09:** CU-043, DA-042 y guía DA 1.0 Consolidados tras fase persistida En revisión, revisión formal/global y contraste material cerrado. CU: 48 criterios, 45 conformes y tres no aplicables. DA: 43 criterios, 39 conformes y cuatro no aplicables. XMI corregido confirma 26 nodos, dos particiones y 31 flujos; Documentation del Merge subsanada. Imagen previa revisada como complemento visual. Sin cambios adicionales necesarios en Visual Paradigm. Guía CU 0.1 En elaboración con revisión documental completada y materialización futura pendiente. DS evaluado sin nuevo identificador.

Contraste material cerrado 2026-10-09 mediante fav(20261009-163254).xmi: 26 nodos, dos particiones, 31 Control Flows sin nombre, seis Decision Nodes, dos Merge Nodes y doce guardas. Nombres, tipos, pertenencias, extremos y Documentation de diagrama, particiones y nodos conformes. Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. Cuatro alcances confluyen antes de conservación; dos impedimentos previos confluyen al otro Merge. Tres comunicaciones finales alcanzan Fin. Imagen DA-042 — Determinar el Resultado final de una comunicación a un destinatario.jpg revisada junto a fav(10).xmi; la Documentation inicialmente vacía del Merge Reunir determinación y alcance individual quedó subsanada en el XMI actualizado. No se afirma disponer de imagen posterior. La revisión visual previa y el contraste estructural son complementarios; sin cambios adicionales necesarios en Visual Paradigm.

## 5. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-09 conforme a CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §14.4, NOM-002 y NOM-004. La fase 0.1 En revisión quedó persistida antes de primera consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuente/DA/guías, referencias, enlaces y rutas relativas, dependencias, terminología, pendientes, estado, versión, fecha y trazabilidad. Criterios literales y evidencias individuales se conservan a continuación.

PRC-014 §§8.34/9.33 fundamenta Resultado final individual cuando el recorrido correspondiente haya concluido, considerando canal, destino, intentos, errores, reintentos, entrega, lectura, confirmación y demás hechos pertinentes. RF-NOT-005, RN-NOT-005/009 y DOM-003 §10.11 aportan contexto y conservación individual. Usuario se deriva de actuaciones autorizadas de PRC-014 §7.6; la solicitud manual es una derivación expresamente declarada, sin atribuir al proceso una interfaz literal o intervención externa no confirmada.

Solicitud finalizada, último intento devuelto y último estado no prueban conclusión del recorrido. El contexto esencial debe ser identificable, pero las lagunas de conocimiento no se confunden con imposibilidad de identificarlo. Se distinguen conclusión sustentada, recorrido todavía abierto y desconocimiento suficiente para no afirmar ninguno. No se inventa un máximo universal, una causa única de cierre, campo de cierre o botón para forzarlo. Las reglas responsables pueden diferir según obligaciones, plazos y capacidades del canal; cuando falten fundamentos esenciales se conserva el límite, sin decidir por defecto.

Ante conclusión sustentada se valora significado del Resultado con hechos pertinentes del recorrido, sin reducirlo al último intento. Entrega, lectura y confirmación conservan significado propio y no se exigen universalmente juntas. Ausencia de dato no prueba ausencia de hecho; fallo de un intento no prueba entrega ni fallo final automático. Un valor de alcance incierto sólo se determina si una regla lo admite y los fundamentos son suficientes; no se inventa una hoja universal indeterminado para rellenar resultado opcional.

Estado individual exactamente un Tipo, resultado opcional clasificado mediante Tipo y estado general de Notificacion permanecen diferenciados. Tipo mantiene apartados semánticos y hojas admisibles diferenciados, extensibles sin código por cada opción futura compatible. Una nueva etiqueta de canal no implementa capacidad técnica; una etiqueta nueva de Resultado no aporta por sí sola reglas de interpretación nuevas. No se crea entidad obligatoria ResultadoFinal, Resultado, Dictamen o Cierre.

Conservar alcance y fundamentos, información individual exigible e histórico constituye el conjunto esencial comprobado antes de comunicar conservación suficiente. Un límite de conocimiento completamente conservado no acredita Resultado final, pero puede ser información íntegra sobre lo que se sabe. Fallo, parcialidad o indeterminación esencial se comunica con alcance real sin borrar información válida. Una reiteración del mismo fundamento y alcance no produce hecho ficticio; nuevo contexto relevante no se descarta por coincidir la etiqueta. Un resultado anterior sólo se comunica con el alcance realmente verificado, sin presentarlo como recién comprobado si no pudo verificarse.

RN-SEG-001 exige autorización específica. RN-AUD-001/002/003 y PRC-014 §§8.36–8.37/9.35 preservan fundamentos, hechos, canal/destino utilizados, Fechas pertinentes e interpretación histórica. Las Fechas funcionales conservan precisión conocida y significados diferenciados cuando importen, sin sustituirse obligatoriamente por tiempo técnico. Cambios actuales de contactos, preferencias, Plantilla, reglas, Tipo o Configuracion no reinterpretan los hechos previos. Cancelar pendiente no borra actuación anterior ni equivale universalmente al mismo Resultado final. Información posterior legítima puede justificar otra valoración sin borrar qué se determinó antes y con qué conocimiento; final no significa histórico inmutable o sobrescritura silenciosa.

CU-040 1.1 realiza actuación inicial o reintento solicitado; CU-041 evalúa procedencia y CU-042 registra conocimiento posterior. CU-043 utiliza antecedentes disponibles sin ejecutar otro intento, registrar por sí mismo hecho externo nuevo o imponer llamadas include/extend. Agregación conserva candidato propio conforme a PRC-014 §§8.35/9.34: deriva de resultados individuales sin sustituirlos, sin convertir éxito o fallo de uno en totalidad. RF-NOT-007, RN-NOT-011 y DOM-003 §10.10 no definen algoritmo agregado obligatorio. No se declara cerrado todo PRC-014 ni la coordinación automática de reintentos.

DA-042 aclara autorización, contexto, conocimiento de conclusión, recorrido concluido, Resultado y conservación. Guía de 26 pasos con Documentation junto al elemento y conexiones cuando existen extremos, nombrados por significado funcional. DS evaluado conforme a DS-000 §§5/6.1: sin colaboración temporal adicional confirmada que justifique otro diagrama en esta solicitud. No se realiza canal, incorpora participante externo o mantiene espera abierta desde envío. No se reserva identificador; reevaluar si automatización, colaboración externa o diseño aporta interacciones relevantes. Cierres previos permanecen.

RF-000 0.9 En revisión, DOM-002 0.9 En revisión y DOM-003 1.3 Consolidado conservan estados propios. No quedan pendientes esenciales del objetivo delimitado: la concreción futura de opciones y reglas compatibles no se presenta como algoritmo universal ya definido. Guía CU conserva únicamente materialización/contraste en futura vista temática; no se acredita creación del Use Case ni se inicia agrupamiento UCD, clases, datos o implementación.

Contraste material cerrado 2026-10-09 mediante fav(20261009-163254).xmi: 26 nodos, dos particiones, 31 Control Flows sin nombre, seis Decision Nodes, dos Merge Nodes y doce guardas. Nombres, tipos, pertenencias, extremos y Documentation de diagrama, particiones y nodos conformes. Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. Cuatro alcances confluyen antes de conservación; dos impedimentos previos confluyen al otro Merge. Tres comunicaciones finales alcanzan Fin. Imagen DA-042 — Determinar el Resultado final de una comunicación a un destinatario.jpg revisada junto a fav(10).xmi; la Documentation inicialmente vacía del Merge Reunir determinación y alcance individual quedó subsanada en el XMI actualizado. No se afirma disponer de imagen posterior. La revisión visual previa y el contraste estructural son complementarios; sin cambios adicionales necesarios en Visual Paradigm.

Esta revisión conserva comportamiento, Actor, nombres, Documentation y conexiones; añade criterios, evidencias, cierre y estados coordinados.
Evaluados **43 criterios de DA-000 §19: 39 conformes y cuatro no aplicables** (17, 25, 26 y 36).

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Conocimiento de conclusión, cuatro alcances y conservación justifican el DA. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 identifica CU-043 como fuente principal mediante enlace relativo. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | CU-043 §7 identifica aportaciones de PRC/RF/RN/DOM; marcos declarados en cabecera. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | Sin traslado automático desde diagramas históricos; validado contra fuentes vigentes. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Nivel compatible con análisis actual, sin diseño técnico anticipado. |
| 7 | las actividades tienen un significado claro; | Conforme | Acciones distinguen valorar conclusión, valorar Resultado, precisar alcances y conservar. |
| 8 | la granularidad resulta coherente; | Conforme | 26 nodos; no nodo por cada hecho, canal o clase de resultado. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | Documentation de diagrama, particiones y nodos conforme en XMI corregido. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía incorpora Documentation exacta junto a cada paso de creación. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Seis decisiones reales: autorización, contexto, conocimiento, conclusión, Resultado y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU-043 §§2/5 y PRC-014 §§8.34/9.33 sustentan controles y límites. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | Doce guardas sí/no completas; no confunden desconocimiento de conclusión con recorrido abierto. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | Nombres y Documentation independientes de códigos auxiliares N01–N26. |
| 15 | las alternativas relevantes están representadas; | Conforme | Resultado sustentado, apertura y dos límites de conocimiento diferenciados. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | Dos Merge: cuatro alcances antes de conservar y dos impedimentos previos. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin Fork/Join ni concurrencia que evaluar. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Merge de alternativas, sin sincronización concurrente; finalización ordinaria común. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | No impone mecanismos técnicos de concurrencia, bloqueo o transacción. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | Usuario solicita; Sistema valora, conserva y comunica; pertenencias XMI conformes. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Particiones funcionales no implican componentes o clases concretos. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Partición contextual Usuario diferenciada del Actor canónico reutilizable en CU. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | No crea proveedor externo, Actor destinatario o clase ResultadoFinal obligatorios. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Impedimentos y límites esenciales de conservación diferenciados del alcance conocido. |
| 25 | las cancelaciones se diferencian de los fallos; | No aplicable | Sin cancelación representada: una cancelación previa sólo puede aportar contexto, no Resultado universal. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | Sin interrupción definida; los tres recorridos finales terminan ordinariamente. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Tres comunicaciones finales distinguen alcance conservado, conservación limitada e impedimento. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Solicitud finalizada o determinación calculada no acredita conclusión ni conservación satisfactoria. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | Conservación esencial comprobada; estado individual, Resultado y hechos no se equiparan. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Fallo de informar/conservar no elimina información válida ni reinterpreta determinación histórica. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin cola, Timer, callback, rollback ni infraestructura anticipada. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | Trazabilidad CU/PRC/RF/RN/DOM suficiente; DS evaluado sin nuevo identificador. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | Guía secuencial de 26 pasos, 31 conexiones, Documentation y extremos nombrados. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Bloques de contexto/conclusión y determinación/conservación; conexiones cuando existen extremos. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen ya revisada: alcances y tres finales trazables; XMI confirma tramos compartidos. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | No existen notas UML que evaluar. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | XMI corregido confirma 26 nodos, dos particiones y 31 flujos sin diferencias. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | XMI complementa imagen previa; no se afirma disponer de nueva imagen posterior. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Modelo material conforme tras subsanar Documentation del Merge del paso 16. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen DA-042 y fav(10)/fav(20261009-163254).xmi identificados en cierre material. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Aclara conocimiento antes de conclusión y Resultado antes de conservación. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-042 y nombre estables y localizables en fuente, guía e índice. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario coordinados con 1.0 Consolidado y contraste cerrado. |

Revisión global cerrada. Se conservan nombres, tipos, Documentation, particiones y conexiones.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
