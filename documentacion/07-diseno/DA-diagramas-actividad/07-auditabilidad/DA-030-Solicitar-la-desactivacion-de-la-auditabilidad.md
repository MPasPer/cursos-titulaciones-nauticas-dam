# DA-030 — Solicitar la desactivación de la auditabilidad

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-030 — Solicitar la desactivación de la auditabilidad.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-030 — Solicitar la desactivación de la auditabilidad |
| **Identificador** | DA-030 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-06 |
| **Última revisión** | 2026-10-06 |
| **Descripción** | Representa el registro protegido de una solicitud de desactivación de auditabilidad mediante comprobaciones de autorización, contexto y admisibilidad, conservación de la solicitud y su trazabilidad y mantenimiento de la auditabilidad efectiva, con comunicación del resultado o impedimento. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-031 · DA-030 |
| **Dependencias** | RF-AUD-007/002 · RN-AUD-012/013/014/018/019/020 · RN-CFG-001/008 · DOM-003 §§12.13/12.15–12.16 |
| **Palabras clave** | auditabilidad, solicitud, desactivación diferida, Administrador del Sistema, Auditoria, Configuracion, periodo de seguridad, refrendo, histórico |

---

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Estado y correspondencia material](#4-estado-y-correspondencia-material)
- [5. Revisión formal](#5-revisión-formal)

---

## 1. Alcance y particiones

Nivel funcional o conceptual derivado de [CU-031](../../../05-casos-uso/CU-13-auditoria/CU-031-Solicitar-la-desactivacion-de-la-auditabilidad.md). No representa el refrendo posterior, la espera técnica o la desactivación efectiva.

**Documentation exacta del diagrama:**

> Representa el registro protegido de una solicitud de desactivación de auditabilidad mediante comprobaciones de autorización, contexto y admisibilidad, conservación de la solicitud y su trazabilidad y mantenimiento de la auditabilidad efectiva, con comunicación del resultado o impedimento.

**Partición Administrador del Sistema — Documentation exacta:**

> Representa a quien solicita y fundamenta una desactivación diferida de auditabilidad bajo contexto administrativo y autorización efectiva específicos.

**Partición Sistema — Documentation exacta:**

> Representa identificación y controles de solicitud, conservación de su condición pendiente y trazabilidad protegida, mantenimiento de auditabilidad efectiva y comunicación del resultado.

## 2. Nodos y recorrido canónico

Las referencias auxiliares son documentales y no se incorporan a nombres ni Documentation. Cada salida incluye nombre de destino.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Administrador del Sistema · Initial Node | Inicio | Inicia una actuación administrativa para solicitar desactivación diferida de auditabilidad. | N02 — Solicitar desactivación diferida de auditabilidad |
| N02 | Administrador del Sistema · Action | Solicitar desactivación diferida de auditabilidad | Solicita iniciar una desactivación diferida de auditabilidad e identifica el elemento o ámbito pretendido, sin ejecutar el cambio efectivo. | N03 — Identificar ámbito de auditabilidad solicitado |
| N03 | Sistema · Action | Identificar ámbito de auditabilidad solicitado | Identifica el elemento o ámbito y contexto administrativo necesarios para valorar la solicitud de desactivación. | N04 — ¿Está autorizada la solicitud de desactivación? |
| N04 | Sistema · Decision Node | ¿Está autorizada la solicitud de desactivación? | Comprueba autorización efectiva específica del Administrador para el ámbito y actuación solicitados, sin presumir permiso universal. | [sí] N05 — Recuperar auditabilidad y antecedentes; [no] N15 — Reunir impedimentos de solicitud |
| N05 | Sistema · Action | Recuperar auditabilidad y antecedentes | Recupera auditabilidad efectiva, reglas responsables y solicitudes o cambios anteriores relevantes, preservando su significado y protección. | N06 — ¿Es suficiente el contexto de desactivación? |
| N06 | Sistema · Decision Node | ¿Es suficiente el contexto de desactivación? | Determina si ámbito, auditabilidad previa, antecedentes y reglas imprescindibles permiten valorar e interpretar la solicitud sin suprimir la protección temporal. | [sí] N07 — Precisar alcance y fundamentos de solicitud; [no] N15 — Reunir impedimentos de solicitud |
| N07 | Administrador del Sistema · Action | Precisar alcance y fundamentos de solicitud | Precisa alcance y fundamentos de la desactivación pretendida, manteniendo diferenciada la solicitud del refrendo y cambio efectivos. | N08 — Validar solicitud de desactivación diferida |
| N08 | Sistema · Action | Validar solicitud de desactivación diferida | Valida ámbito previamente auditable y configurable, límites superiores, protección temporal, compatibilidad de antecedentes y conservación íntegra del conjunto exigible. | N09 — ¿Es admisible la solicitud de desactivación? |
| N09 | Sistema · Decision Node | ¿Es admisible la solicitud de desactivación? | Determina si la solicitud puede registrarse como válida sin incumplir obligaciones superiores, sortear protección temporal o crear un intervalo sin trazabilidad. | [sí] N10 — Registrar solicitud inicial pendiente; [no] N15 — Reunir impedimentos de solicitud |
| N10 | Sistema · Action | Registrar solicitud inicial pendiente | Registra una solicitud inicial de desactivación distinguible y pendiente, con contenido e identidad funcional suficientes, sin refrendarla ni hacer efectiva la desactivación. | N11 — Conservar fundamentos y condiciones de protección |
| N11 | Sistema · Action | Conservar fundamentos y condiciones de protección | Conserva fundamentos, ámbito y condiciones responsables del periodo de seguridad y refrendo posterior, sin inventar duración o mecanismo técnico ni presentar el periodo pendiente como nulo. | N12 — Mantener auditabilidad efectiva del ámbito |
| N12 | Sistema · Action | Mantener auditabilidad efectiva del ámbito | Mantiene auditable el elemento o ámbito mientras la solicitud no haya sido válidamente refrendada y hecha efectiva, sin reducción silenciosa de trazabilidad. | N13 — Conservar trazabilidad protegida de solicitud |
| N13 | Sistema · Action | Conservar trazabilidad protegida de solicitud | Conserva qué se solicitó, cuándo, sobre qué ámbito y qué Administrador intervino, sin permitir que la política impida su propia trazabilidad ni modificar Auditorias anteriores. | N14 — Comunicar solicitud registrada y pendiente |
| N14 | Sistema · Action | Comunicar solicitud registrada y pendiente | Comunica solicitud registrada y pendiente de actuación posterior, aclarando auditabilidad activa y ausencia de refrendo o desactivación efectiva. | N18 — Fin |
| N15 | Sistema · Merge Node | Reunir impedimentos de solicitud | Reúne alternativamente falta de autorización, contexto insuficiente o solicitud inadmisible antes de concluir sin registro válido. | N16 — Conservar motivo de solicitud no registrada |
| N16 | Sistema · Action | Conservar motivo de solicitud no registrada | Conserva motivo y trazabilidad exigible de la solicitud no registrada, sin cancelar antecedentes ni reducir auditabilidad efectiva. | N17 — Comunicar solicitud no registrada |
| N17 | Sistema · Action | Comunicar solicitud no registrada | Comunica impedimento y alcance permitido de información sin afirmar registro válido, refrendo o desactivación efectiva. | N18 — Fin |
| N18 | Sistema · Activity Final Node | Fin | Finaliza con solicitud registrada y pendiente o solicitud no registrada, manteniendo auditabilidad efectiva e histórico. | Sin salida |

## 3. Decisiones y convergencias

Tres decisiones previas: autorización, suficiencia y admisibilidad. Sus negativas confluyen en Reunir impedimentos de solicitud, un Merge Node de alternativas con una salida; no es un Join ni hay concurrencia. Cada Action tiene una entrada. Inicio no tiene entrada y Fin no tiene salida.

Registrar solicitud y conservar conjunto exigible se interpretan como resultado funcional íntegro, sin prescribir transacciones o conservación parcial técnica. Mantener auditabilidad efectiva expresa un invariante del recorrido y del pendiente, no una reactivación de auditabilidad que se hubiese apagado antes. La solicitud nunca desactiva para volver a activar después.

Solicitud registrada no equivale a cambio aplicado; solicitud no registrada no equivale a cancelar otra solicitud. No se representa espera dentro del diagrama ni se pasa al refrendo por expirar un temporizador. Incidencias posteriores de comunicación no revierten por sí solas una solicitud íntegramente conservada ni reducen la protección; fallos esenciales no se anuncian como éxito.

## 4. Estado y correspondencia material

1.0 Consolidado tras fase persistida 0.1 En revisión y revisión global.

Contraste material cerrado 2026-10-06 mediante imagen DA-030 — Solicitar la desactivación de la auditabilidad.jpg y fav(2).xmi: 18 nodos, dos particiones, 20 Control Flows, tres Decision Nodes y un Merge Node. Nombres, tipos, Documentation del diagrama, particiones y nodos, pertenencias, extremos y guardas conformes, sin diferencias. Cada Action tiene una entrada; Inicio no tiene entrada y Fin no tiene salida. Imagen revisada y modelo interno contrastado, sin correcciones pendientes en Visual Paradigm. El nuevo XMI sustituye el pendiente por ausencia de DA-030 del archivo fav(1).xmi anterior.

CU-031 y guía DA también 1.0 Consolidados; guía CU con materialización futura pendiente. DS evaluado sin nuevo identificador.

## 5. Revisión formal

Fuentes vigentes comprobadas: CU-000 §25 (1.0), DA-000 §19 (1.0), DS-000 §5, RF-000 (0.9 En revisión), DOM-002 (0.9 En revisión), DOM-003 (1.2 Consolidado), ARQ-000 §21.18, NOM-001 §14.4, NOM-002 (1.0) y NOM-004 §§8–10 (1.1). Esta revisión no consolida las fuentes que permanecen En revisión.

RF-AUD-007 y RN-AUD-012/013/014/018/019/020 respaldan responsabilidad administrativa, solicitud inicial separada de refrendo, periodo prudencial, protección mantenida y conservación histórica. RN-CFG-001/008 impiden convertir obligaciones superiores en opcionales. DOM-003 §§12.13/12.15–12.16 separa solicitud funcional y Auditoria, mantiene clasificaciones Tipo y excluye recursión obligatoria. Duración, granularidad y mecanismo de refrendo siguen pendientes de diseño, sin equivaler a periodo cero o desactivación automática.

Evaluados **43 criterios de DA-000 §19: 39 conformes y cuatro no aplicables** (17, 25, 26 y 36). Los criterios 37, 39 y 40, inicialmente pendientes, se completaron con fav(2).xmi. Revisión visual mediante imagen y estructural mediante XMI, con alcance de evidencia diferenciado.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme documentalmente | Controles previos, conservación protegida e impedimentos justifican el diagrama. |
| 2 | dispone de una fuente principal identificada; | Conforme documentalmente | §1 identifica CU-031 como fuente principal con enlace relativo. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme documentalmente | Dependencias y CU §7 identifican fuentes directas RF/RN y contexto DOM/configuración; no fuerzan PRC. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme documentalmente | Fuentes activas utilizadas; no se incorpora comportamiento histórico automáticamente. |
| 5 | su nivel de representación está declarado; | Conforme documentalmente | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme documentalmente | Sin clases técnicas, representación de Configuracion, temporizadores o mecanismo de refrendo decididos prematuramente. |
| 7 | las actividades tienen un significado claro; | Conforme documentalmente | Nombres distinguen solicitud, autorización, fundamentos, conservación pendiente y comunicación. |
| 8 | la granularidad resulta coherente; | Conforme documentalmente | 18 nodos suficientes para tres controles y dos resultados; no se crea un nodo por clasificación Tipo. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | Tabla §2 y guía contienen Documentation exacta de todos los nodos; modelo interno conforme mediante fav(2).xmi. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme documentalmente | Guía incluye Documentation junto a cada paso, en orden de creación. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme documentalmente | Tres decisiones reales: autorización, suficiencia y admisibilidad. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme documentalmente | CU-031 §§3–5 y RF-AUD-007/RN-AUD responsables justifican las tres condiciones. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | Seis guardas sí/no en extremos correctos, documentadas y confirmadas en imagen y fav(2).xmi. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme documentalmente | Nombres y Documentation humanos; N01–N18 solo referencias auxiliares de tabla. |
| 15 | las alternativas relevantes están representadas; | Conforme documentalmente | Tres negativas y recorrido de solicitud registrada pendiente representados sin aplicar desactivación. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme documentalmente | Un Merge Node reúne alternativamente los tres impedimentos, con una salida. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | No hay concurrencia, Fork o Join que deban evaluarse. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme documentalmente | Merge expresa alternativas y no sincronización. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme documentalmente | Recorrido secuencial conceptual sin paralelismo técnico ni espera impuesta. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | Administrador solicita y precisa fundamentos; Sistema controla y conserva. Particiones y pertenencias confirmadas en imagen y fav(2).xmi. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme documentalmente | Particiones representan responsabilidades, no clases o componentes. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme documentalmente | Guía reutiliza Actor canónico en futura vista CU; partición administrativa no crea otro Actor. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme documentalmente | No inventa segundo administrador, servicios, temporizador o clases de política/solicitud. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme documentalmente | Falta de autorización, contexto insuficiente e inadmisibilidad convergen a solicitud no registrada. |
| 25 | las cancelaciones se diferencian de los fallos; | No aplicable | Cancelación de solicitud previa fuera del alcance; no registrada no equivale a cancelar otra solicitud. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | No hay interrupción definida en esta actuación; Fin expresa terminación ordinaria con uno de dos resultados. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme documentalmente | Dos resultados interpretables: registrada pendiente o no registrada, siempre con auditabilidad mantenida. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme documentalmente | Solicitud propuesta no se considera válida hasta controles y conservación íntegra. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme documentalmente | §3: intento y solicitud pendiente no alteran auditabilidad efectiva; mantenerla es invariante, no reactivación. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme documentalmente | §3 y CU §5 distinguen incidencia posterior de comunicación del resultado conservado; fallo esencial no se anuncia como éxito. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme documentalmente | No prescribe transacción, rollback, temporizador, persistencia o implementación técnica. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme documentalmente | Trazabilidad suficiente con CU-031/RF/RN/DOM y marcos; no se fuerza PRC, ADR o DS. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme documentalmente | Guía de 18 pasos contiene tipo, partición, nombre, Documentation y conexiones por ambos nombres junto al elemento. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme documentalmente | Guía ordena controles, fundamentación, registro protegido, impedimento y final en creación secuencial. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme documentalmente | Imagen revisada: recorridos y convergencia legibles, cruces diferenciados mediante saltos. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | Sin notas UML; las responsabilidades funcionales se expresan mediante nodos y flujos. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | fav(2).xmi incluye DA-030; contrastados 18 nodos, dos particiones y 20 flujos con sus propiedades, sin diferencias. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme documentalmente | Imagen revisada de forma independiente; XMI no sustituye la revisión visual. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente, guía y modelo interno coinciden en nombres, tipos, Documentation, pertenencias, extremos y guardas; imagen visual conforme. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen DA-030 y fav(2).xmi identificados y contrastados frente a fuente y guía; exportación anterior insuficiente sustituida. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme documentalmente | Aporta claridad sobre controles, protección mantenida y convergencia de impedimentos respecto del texto. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme documentalmente | DA-030 y título estables; enlaces a fuente y guía permiten localizar la unidad. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario reflejan Consolidado, revisión global y contraste material cerrado. |

Revisión global completada: las fuentes vigentes, nombres, Documentation y recorrido permanecen coherentes; referencias y guía verificadas. Primera consolidación 1.0 y contraste material completo cerrados, sin cambios requeridos en Visual Paradigm.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
