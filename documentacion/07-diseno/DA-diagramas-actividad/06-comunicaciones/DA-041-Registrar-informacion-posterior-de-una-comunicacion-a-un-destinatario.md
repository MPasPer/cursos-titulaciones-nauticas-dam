# DA-041 — Registrar información posterior de una comunicación a un destinatario

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-041 — Registrar información posterior de una comunicación a un destinatario |
| **Identificador** | DA-041 |
| **Versión** | 1.1 |
| **Estado** | En revisión |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-09 |
| **Última revisión** | 2026-11-19 |
| **Descripción** | Representa identificación, validación e incorporación de información posterior de una comunicación individual, diferenciando registro nuevo, información ya conservada, límites de conservación e impedimentos sin inferir entrega, lectura o confirmación. El recorrido solicitado corresponde al Gestor autorizado en el ámbito de gestión pertinente. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · PRC-014 · RF-000 · DOM-002 · DOM-003 · CU-035 · CU-036 · CU-037 · CU-038 · CU-039 · CU-040 · CU-041 · CU-042 · DA-041 |
| **Dependencias** | PRC-014 §§7.6/8.31–8.37/9.25–9.28 · RF-NOT-005 · RN-NOT-005/009/011 · DOM-003 §§10.10–10.11 · RN-SEG-001 · RN-AUD-001/002/003 |
| **Palabras clave** | información posterior, entrega, lectura, confirmación, destinatario, evidencia, histórico, Tipo |

---

**Contraste material — 2026-11-19:** imagen y elementos del diagrama comprobados con `cursos(9).xmi` y la guía actualizada, sin diferencias que requieran corrección. Se conserva el estado funcional de la ficha; las instrucciones de cambio y registros posteriores describen sus antecedentes.

[Ver imagen vigente](<../../imagenes/diagramas-actividad/DA-041 — Registrar información posterior de una comunicación a un destinatario.jpg>).

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Estado y correspondencia material](#4-estado-y-correspondencia-material)
- [5. Revisión formal, global y primera consolidación](#5-revisión-formal-global-y-primera-consolidación)

---

## 1. Alcance y particiones

Este diagrama representa el recorrido solicitado por el Gestor autorizado. La automatización existente mediante PlantillaNotificacion, Recordatorio y reglas conserva las indicaciones del Gestor y las condiciones vigentes; no exige una nueva solicitud humana por cada ejecución automática autorizada. El Sistema no se representa como Actor externo de sí mismo. Este ajuste no declara contrastada una nueva variante automática ni introduce repetición por incertidumbre.

Nivel funcional o conceptual derivado de [CU-042](../../../05-casos-uso/CU-12-notificaciones/CU-042-Registrar-informacion-posterior-de-una-comunicacion-a-un-destinatario.md).

**Documentation exacta del diagrama:**

> Representa identificación, validación e incorporación de información posterior de una comunicación individual, diferenciando registro nuevo, información ya conservada, límites de conservación e impedimentos sin inferir entrega, lectura o confirmación. El recorrido solicitado corresponde al Gestor autorizado en el ámbito de gestión pertinente.

**Partición Gestor — Documentation exacta:**

> Representa al Gestor que solicita registro y precisa información posterior conocida bajo identidad de acceso y autorización específicas.

**Partición Sistema — Documentation exacta:**

> Representa identificación, validación y conservación de información posterior y sus límites sin realizar otra actuación de comunicación.

## 2. Nodos y recorrido canónico

Referencias auxiliares solo documentales; nombres y Documentation independientes.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Inicia una solicitud de registro de información conocida posteriormente sobre una comunicación individual identificable. | N02 — Solicitar registro de información posterior |
| N02 | Gestor · Action | Solicitar registro de información posterior | Solicita incorporar información posterior sin acreditar por la solicitud entrega, lectura, confirmación o nuevo intento. | N03 — Identificar comunicación individual y ámbito |
| N03 | Sistema · Action | Identificar comunicación individual y ámbito | Identifica comunicación, contexto individual y ámbito necesarios para comprobar autorización de registro. | N04 — ¿Está autorizado el registro solicitado? |
| N04 | Sistema · Decision Node | ¿Está autorizado el registro solicitado? | Comprueba autorización efectiva para registrar información posterior dentro del ámbito identificado. | [sí] N05 — Recuperar contexto y antecedentes de comunicación; [no] N20 — Reunir impedimentos del registro |
| N05 | Sistema · Action | Recuperar contexto y antecedentes de comunicación | Recupera antecedentes de actuación y conocimiento individual necesarios para atribuir información sin reinterpretarlos desde datos actuales. | N06 — ¿Es suficiente el contexto del registro? |
| N06 | Sistema · Decision Node | ¿Es suficiente el contexto del registro? | Determina si existe contexto individual e histórico suficiente para interpretar información y su atribución sin fabricar hechos. | [sí] N07 — Precisar información posterior conocida; [no] N20 — Reunir impedimentos del registro |
| N07 | Gestor · Action | Precisar información posterior conocida | Precisa información conocida, fundamentos y referencia al hecho cuando corresponda, dentro del alcance permitido. | N08 — Validar fundamento y pertinencia de información |
| N08 | Sistema · Action | Validar fundamento y pertinencia de información | Valida fundamento suficiente, atribución y coherencia del hecho, diferenciando entrega, lectura, confirmación y límites de conocimiento. | N09 — ¿Es admisible la información posterior? |
| N09 | Sistema · Decision Node | ¿Es admisible la información posterior? | Determina si puede incorporarse información sustentada y atribuible sin inferencias injustificadas o contradicción esencial sin aclarar. | [sí] N10 — ¿Está ya conservada la misma información?; [no] N20 — Reunir impedimentos del registro |
| N10 | Sistema · Decision Node | ¿Está ya conservada la misma información? | Comprueba correspondencia suficiente del mismo hecho, contexto y alcance, sin deducir duplicidad desde estado o clasificación iguales. | [sí] N11 — Conservar trazabilidad de ausencia de novedad; [no] N13 — Interpretar hecho posterior y alcance conocido |
| N11 | Sistema · Action | Conservar trazabilidad de ausencia de novedad | Conserva trazabilidad exigible de la solicitud y sus límites sin crear otro hecho o borrar información ya conservada. | N12 — Comunicar información ya conservada |
| N12 | Sistema · Action | Comunicar información ya conservada | Comunica información existente con el mismo alcance y límites de trazabilidad de la solicitud, sin acreditar un nuevo registro. | N23 — Fin |
| N13 | Sistema · Action | Interpretar hecho posterior y alcance conocido | Interpreta hechos sustentados y límites de información nueva sin fabricar otros hechos o atribuirlos a un nuevo intento. | N14 — Conservar información posterior y contexto |
| N14 | Sistema · Action | Conservar información posterior y contexto | Conserva información y fundamentos con atribución individual y contexto pertinentes, preservando qué era conocido anteriormente. | N15 — Actualizar situación individual según reglas |
| N15 | Sistema · Action | Actualizar situación individual según reglas | Actualiza información individual exigible según reglas sin equiparar hecho, estado o Resultado final ni imponer estado general igual. | N16 — Conservar antecedentes y trazabilidad del registro |
| N16 | Sistema · Action | Conservar antecedentes y trazabilidad del registro | Conserva fundamentos, Fechas pertinentes e histórico y trazabilidad exigibles sin sobrescribir intentos o conocimiento anteriores. | N17 — ¿Es suficiente la conservación del registro? |
| N17 | Sistema · Decision Node | ¿Es suficiente la conservación del registro? | Determina si se conservó el conjunto esencial de información y consecuencias individuales exigibles, sin inferir integridad desde conocimiento externo. | [sí] N18 — Comunicar registro y alcance conservados; [no] N19 — Comunicar límites de conservación del registro |
| N18 | Sistema · Action | Comunicar registro y alcance conservados | Comunica información nueva y alcance realmente conservados sin inferir entrega, lectura, confirmación o cierre de recorrido no acreditados. | N23 — Fin |
| N19 | Sistema · Action | Comunicar límites de conservación del registro | Comunica fallo, parcialidad o indeterminación esencial de conservación sin borrar información válida o efectuar otra comunicación. | N23 — Fin |
| N20 | Sistema · Merge Node | Reunir impedimentos del registro | Reúne falta de autorización, contexto insuficiente o información inadmisible como alternativas previas al registro del hecho, sin concurrencia. | N21 — Conservar motivo de impedimento del registro |
| N21 | Sistema · Action | Conservar motivo de impedimento del registro | Conserva motivo y trazabilidad exigibles dentro del alcance permitido sin registrar el hecho solicitado como acreditado. | N22 — Comunicar registro impedido |
| N22 | Sistema · Action | Comunicar registro impedido | Comunica impedimento y límites permitidos sin afirmar existencia o inexistencia del hecho fuera del Sistema. | N23 — Fin |
| N23 | Sistema · Activity Final Node | Fin | Finaliza con registro nuevo, información ya conservada, límites esenciales de conservación o impedimento, sin realizar otro intento. | Sin salida |

## 3. Decisiones y convergencias

Cinco decisiones: autorización, contexto, admisibilidad de información, información ya conservada y suficiencia de conservación. Validar fundamento, atribución y coherencia precede a comprobar novedad. Coincidencia de estado o clasificación no demuestra que sea el mismo hecho. Ausencia de novedad sigue su trazabilidad y comunicación sin incorporar otro hecho.

Tres impedimentos previos al registro confluyen en Reunir impedimentos del registro, que es Merge, no Join. Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. Precisar información posterior conocida pertenece a Gestor, no a Sistema. La validación es responsabilidad de Sistema.

Cuatro comunicaciones finales distinguen registro nuevo, información ya conservada, límites esenciales de conservación y registro impedido. Conservar conocimiento externo no acredita automáticamente registro íntegro; fallo de una consecuencia individual esencial se comunica como límite del conjunto. Ausencia de novedad comunica información ya existente y límites de trazabilidad de solicitud, sin declarar nuevo registro completo.

No realiza ni programa otro intento, espera hechos futuros o reinterpreta antecedentes desde datos cambiados. Un alcance pendiente cancelado no niega automáticamente hecho histórico posterior conocido. Estado, resultado y hechos siguen CU-042, sin fabricar Resultado final o estado agregado. DS evaluado sin colaboración temporal adicional confirmada; no se reserva identificador.

## 4. Estado y correspondencia material

**Situación vigente — 2026-11-19:** En revisión. Especificación y guía armonizadas; aplicar únicamente los cambios de la guía conjunta y aportar XMI y JPG actualizados. Los contrastes siguientes son antecedentes de la versión anterior y no acreditan estos cambios. Se conserva la topología y la precisión compatible del reintento cuando corresponda.

### Antecedentes de contraste y consolidación


**Primera consolidación 2026-10-09:** CU-042, DA-041 y guía DA 1.0 Consolidados tras fase persistida En revisión, revisión formal/global y contraste material cerrado. CU: 48 criterios, 45 conformes y tres no aplicables. DA: 43 criterios, 39 conformes y cuatro no aplicables. fav(9).xmi confirma 23 nodos, dos particiones y 27 flujos, incluida conexión final subsanada. Imagen anterior revisada como complemento visual. Sin cambios adicionales necesarios en Visual Paradigm. Guía CU 0.1 En elaboración con revisión documental completada y materialización futura pendiente. DS evaluado sin nuevo identificador.

Contraste material cerrado 2026-10-09 mediante fav(9).xmi: 23 nodos, dos particiones, 27 Control Flows, cinco Decision Nodes, un Merge Node y diez guardas. Nombres, tipos, Documentation de diagrama, particiones y nodos, pertenencias y extremos conformes. Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. Las cuatro comunicaciones finales alcanzan Fin; tres impedimentos previos confluyen al Merge. La imagen DA-041 — Registrar información posterior de una comunicación a un destinatario.jpg fue revisada junto a fav(8).xmi; la conexión final inicialmente ausente quedó subsanada en fav(9).xmi. No se afirma disponer de imagen posterior. Revisión visual y estructural complementarias; sin cambios adicionales necesarios en Visual Paradigm.

## 5. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-09 conforme a CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §14.4, NOM-002 y NOM-004. La fase 0.1 En revisión quedó persistida antes de esta consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuente/DA/guías, referencias, enlaces y rutas relativas, dependencias, terminología, pendientes, estado, versión, fecha y trazabilidad. Se conservan los criterios literales y evidencias individuales.

PRC-014 §§8.31–8.33/9.25–9.28 respalda conservación de entrega, lectura, confirmación e información pertinente conocida, con fundamento propio y sin inferencias desde generación, programación, inicio o ausencia de error. RF-NOT-005, RN-NOT-005/009/011 y DOM-003 §§10.10–10.11 aportan contexto individual, estado, resultado opcional e histórico. Usuario se deriva de actuaciones autorizadas de PRC-014 §7.6; no se atribuye interfaz literal de registro manual al proceso ni intervención externa de proveedor o destinatario no confirmada.

Referencia suficiente a comunicación individual, destinatario y actuación permite atribuir el hecho. Una actuación antes incierta puede aclararse con información posterior sustentada sin exigir certeza previa del resultado. Entrega, lectura y confirmación siguen diferenciadas, se conservan cuando corresponda y sean conocidas y no se exigen juntas para todos los canales. Información insuficiente, atribución incierta o contradicción esencial sin aclarar impide incorporar el hecho como acreditado. Error previo y entrega posterior no son automáticamente incompatibles si la referencia y cronología se sustentan.

Novedad se comprueba después de fundamento y coherencia. Información ya conservada exige correspondencia del mismo hecho, alcance y contexto, no sólo estado o clasificación iguales. Aporte adicional relevante o distinto intento no se descarta por coincidir un valor. Ausencia de novedad conserva trazabilidad exigible y comunica información existente y límites sin crear otro hecho. Conocimiento externo no acredita conservación íntegra en el Sistema. Información nueva, consecuencias individuales exigibles e histórico forman el conjunto esencial; parcialidad, fallo o indeterminación se comunica como límite sin borrar datos válidos.

Estado individual exactamente un Tipo, resultado opcional y estado general conservan sus significados diferenciados. Registrar un hecho no fabrica Resultado final de recorrido inconcluso ni agregación universal. No se crean clases Entrega, Lectura, Confirmacion, Evidencia o Resultado ni entidad persistente obligatoria. Tipo mantiene apartados semánticos y hojas admisibles diferenciados, extensibles sin código por opción compatible; una hoja de canal no incorpora capacidad técnica de conocer lectura o confirmación. Fechas funcionales pertinentes diferencian hecho, conocimiento o registro cuando lo exige su interpretación, sin precisión ficticia ni sustitución obligatoria por tiempo técnico.

RN-SEG-001 exige autorización específica para registrar, sin legitimar retrospectivamente una actuación anterior. RN-AUD-001/002/003 conserva histórico funcional y trazabilidad. Cambios actuales de contactos, preferencias, canal, plantilla o Configuracion no reinterpretan hechos anteriores. Cancelar alcance pendiente no borra una actuación anterior ni niega automáticamente conocimiento posterior válido; registrar información no reactiva envío. Fallos de comunicación o trazabilidad no eliminan información ya conservada.

CU-040 conserva realización e información disponible durante su solicitud; CU-041 evaluación de reintento. CU-042 registra conocimiento posterior sin realizar/programar otro intento o evaluar su procedencia. No impone include/extend por compartir contexto o secuencia temporal. Resultado final/agregación y ejecución de reintento frente a CU-040 mantienen cobertura por precisar fuera de este objetivo. No se declara cerrado todo PRC-014 o toda comunicación.

DA-041 aclara autorización, contexto, admisibilidad, novedad y conservación con cuatro resultados. Guía secuencial con Documentation junto a cada nodo, conexiones cuando existen extremos y nombres humanos. DS evaluado conforme a DS-000 §§5/6.1 sin colaboración temporal adicional confirmada: no hay nueva actuación de canal, participante externo confirmado o interacción adicional que justifique otro diagrama. No se reserva DS; reevaluar si registro automático, confirmación directa o diseño aporta colaboración adicional pertinente. DS-017 y cierres previos mantienen alcance y estado.

RF-000 (0.9 En revisión), DOM-002 (0.9 En revisión) y DOM-003 (1.3 Consolidado) conservan estados; este cierre no los consolida ni reabre. No quedan pendientes esenciales del registro delimitado. Guía CU mantiene únicamente materialización/contraste en futura vista temática; no se acredita creación del Use Case ni se inicia agrupamiento UCD, clases, datos o implementación.

Contraste material cerrado 2026-10-09 mediante fav(9).xmi: 23 nodos, dos particiones, 27 Control Flows, cinco Decision Nodes, un Merge Node y diez guardas. Nombres, tipos, Documentation de diagrama, particiones y nodos, pertenencias y extremos conformes. Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. Las cuatro comunicaciones finales alcanzan Fin; tres impedimentos previos confluyen al Merge. La imagen DA-041 — Registrar información posterior de una comunicación a un destinatario.jpg fue revisada junto a fav(8).xmi; la conexión final inicialmente ausente quedó subsanada en fav(9).xmi. No se afirma disponer de imagen posterior. Revisión visual y estructural complementarias; sin cambios adicionales necesarios en Visual Paradigm.

La revisión conserva comportamiento, Actor, nombres y Documentation; incorpora evidencias, cierre y estados coordinados.
Evaluados **43 criterios de DA-000 §19: 39 conformes y cuatro no aplicables** (17, 25, 26 y 36).

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Contexto, evidencia, novedad y cuatro resultados justifican DA. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 declara CU-042 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | CU-042 §7 identifica PRC/RF/RN/DOM responsables y marcos vigentes. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | Sin traslado automático de diagramas o comportamiento histórico. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Nivel compatible con madurez de fuentes, sin diseño técnico anticipado. |
| 7 | las actividades tienen un significado claro; | Conforme | Acciones separan precisar, validar, interpretar, conservar y comunicar información. |
| 8 | la granularidad resulta coherente; | Conforme | 23 nodos: no nodo por cada canal, evidencia o clase de hecho. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | Documentation de diagrama, particiones y nodos coincide en fav(9).xmi. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía incorpora Documentation exacta junto a cada creación. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Cinco decisiones: autorización, contexto, admisibilidad, novedad y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU-042 §§2/5, PRC-014 y RF/RN-NOT sustentan controles y límites. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | Diez guardas sí/no completas y funcionales, confirmadas en XMI. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | Nombres y Documentation independientes de referencias auxiliares N01–N23. |
| 15 | las alternativas relevantes están representadas; | Conforme | Registro nuevo, información repetida, límites e impedimento representados. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | Un Merge reúne tres impedimentos alternativos previos al registro del hecho. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | No representa Fork/Join ni concurrencia que evaluar. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Merge de alternativas, sin sincronización concurrente; Fin ordinario compartido. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | No impone mecanismos técnicos de bloqueo o concurrencia. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | Usuario solicita y precisa; Sistema valida y conserva; pertenencias XMI conformes. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Particiones funcionales no implican clases o servicios concretos. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Partición contextual diferenciada del Actor Usuario canónico reutilizable. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | Sin proveedor, destinatario como Actor directo o clase nueva obligatoria. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Información inadmisible y fallos esenciales de conservación diferenciados. |
| 25 | las cancelaciones se diferencian de los fallos; | No aplicable | No representa cancelar: cancelación previa sólo aporta contexto histórico según CU-042 §2. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | Sin interrupción definida: cuatro recorridos alcanzan finalización ordinaria. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Cuatro comunicaciones finales derivan de recorridos y conservación real. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Solicitar registro y conocer un hecho fuera del Sistema no acredita registro completo. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | Hecho, intento de conservar, estado individual y Resultado final diferenciados. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Fallo de registro o comunicación no borra antecedentes válidos ni realiza otro intento. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin callback, cola, Timer, proveedor universal o rollback técnico obligatorio. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | Trazabilidad CU/PRC/RF/RN/DOM suficiente; DS evaluado sin nuevo identificador. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | Guía secuencial de 23 pasos y 27 conexiones, Documentation y extremos por nombre. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Creación en orden con conexiones cuando existen extremos y comprobación por bloques. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen revisada: cuatro ramas claras; flujo final inicialmente ausente subsanado en XMI. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | No existen notas UML que evaluar. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | fav(9).xmi confirma 23 nodos, dos particiones y 27 flujos sin diferencias. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Imagen anterior y XMI complementarios; no se afirma revisión de una imagen nueva no aportada. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente, guía y material coinciden tras añadir el flujo final ya prescrito. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen DA-041 y fav(8)/fav(9).xmi identificados en cierre material y subsanación. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Aclara admisibilidad antes de novedad y cuatro resultados de registro. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-041 y título estables y localizables. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario coordinados con 1.0 Consolidado y contraste cerrado. |

Revisión global cerrada. Se conservan nombres, tipos, Documentation, particiones y conexiones.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.

**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
