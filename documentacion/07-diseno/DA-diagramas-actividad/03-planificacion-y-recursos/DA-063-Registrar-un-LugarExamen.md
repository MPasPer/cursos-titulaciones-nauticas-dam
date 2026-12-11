# DA-063 — Registrar un LugarExamen

**Ajuste documental — 22/11/2026.** Las reglas de planificación y catálogo de lugares de esta revisión sustituyen las exigencias anteriores incompatibles. Los registros de revisión previos se conservan como evidencia histórica, no como verificación del ajuste actual. Se conserva el estado de la base; no se acredita una nueva ejecución SQL ni una revisión material del modelo.

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-063 — Registrar un LugarExamen |
| **Identificador** | DA-063 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-15 |
| **Última revisión** | 2026-11-22 |
| **Descripción** | Representa el registro de un lugar de examen, diferenciando autorización, suficiencia, identidad funcional, admisibilidad, equivalencia, revalidación y conservación de información e histórico, sin certificar su adecuación para cualquier actividad o asignarlo a una convocatoria o alumno. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · DOM-001 · DOM-002 · DOM-003 · RF-000 · CU-016 · CU-055 · CU-056 · CU-057 · CU-058 · CU-062 · CU-063 · CU-064 · DA-063 |
| **Dependencias** | DOM-001 LugarExamen/§5.6 · DOM-003 §§8.27/9.13 · RN-CEN-004/006 · RF-CEN-005/RN-CEN-005 como frontera de adecuación contextual · RN-SEG-001 · RN-AUD-001/002/003 · RF-CFG-005/RN-CFG-009 cuando Tipo proceda |
| **Palabras clave** | LugarExamen, identidad funcional, localización, reutilización, equivalencia, alcance, histórico |

---

## Índice


- [Trazabilidad con LugarExamen y su persistencia — 2026-11-22](#trazabilidad-con-lugarexamen-y-su-persistencia--2026-11-22)
- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Estado y correspondencia material](#4-estado-y-correspondencia-material)
  - [4.1. Revisión material y ajuste pendiente](#41-revisión-material-y-ajuste-pendiente)
  - [4.2. Corrección visual confirmada y XMI pendiente](#42-corrección-visual-confirmada-y-xmi-pendiente)
  - [4.3. Contraste XMI corregido y cierre material](#43-contraste-xmi-corregido-y-cierre-material)

- [5. Revisión formal y global y primera consolidación](#5-revisión-formal-y-global-y-primera-consolidación)
  - [5.1. Criterios de DA-000 §19](#51-criterios-de-da-000-19)

---

## 1. Alcance y particiones

Nivel funcional o conceptual derivado de [CU-064](../../../05-casos-uso/CU-08-recursos-logistica/CU-064-Registrar-un-LugarExamen.md).

**Documentation exacta del diagrama:**

> Representa el registro de un lugar de examen, diferenciando autorización, suficiencia, identidad funcional, admisibilidad, equivalencia, revalidación y conservación de información e histórico, sin certificar su adecuación para cualquier actividad o asignarlo a una convocatoria o alumno.

**Partición Gestor — Documentation exacta:**

> Representa a quien solicita y precisa el registro de un lugar de examen bajo responsabilidad de gestión y autorización específicas, sin decidir aptitud universal, designación oficial o asignación a una convocatoria o alumno.

**Partición Sistema — Documentation exacta:**

> Representa identificación del ámbito, recuperación de referencias, contraste de identidad funcional, suficiencia, admisibilidad, equivalencia y revalidación, y conservación del lugar e histórico sin modificar usos o registros anteriores.

## 2. Nodos y recorrido canónico

Referencias auxiliares documentales fuera de nombres y Documentation.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Inicia registro de una identidad funcional de lugar de examen bajo contexto de gestión verificable. | N02 — Solicitar registro de lugar de examen |
| N02 | Gestor · Action | Solicitar registro de lugar de examen | Solicita conservar una identidad funcional reutilizable de lugar de examen, sin asignarla a una convocatoria o alumno ni acreditar su aptitud para cualquier actividad. | N03 — Identificar ámbito y contexto del lugar |
| N03 | Sistema · Action | Identificar ámbito y contexto del lugar | Identifica contexto y alcance real del registro para comprobar facultad específica, sin imponer titularidad, dependencia de Centro o acceso general entre Empresas. | N04 — ¿Está autorizado registrar el lugar en este ámbito? |
| N04 | Sistema · Decision Node | ¿Está autorizado registrar el lugar en este ámbito? | Distingue autorización efectiva para el registro y su alcance de ausencia o indeterminación, sin deducir permiso universal por el papel de gestión. | [sí] N05 — Precisar lugar, referencias y alcance de registro; [no] N23 — Reunir impedimentos de registro del lugar |
| N05 | Gestor · Action | Precisar lugar, referencias y alcance de registro | Precisa identidad funcional, localización o referencias significativas e información pertinente al alcance, sin exigir convocatoria o alumno previos ni afirmar adecuación universal del lugar. | N06 — Recuperar reglas, referencias y lugares existentes |
| N06 | Sistema · Action | Recuperar reglas, referencias y lugares existentes | Recupera reglas, referencias y lugares existentes en el alcance permitido, diferenciando ausencia conocida de información esencial desconocida sin revelar datos ajenos. | N07 — ¿Es suficiente el contexto de registro del lugar? |
| N07 | Sistema · Decision Node | ¿Es suficiente el contexto de registro del lugar? | Comprueba información esencial para identificar, localizar o referenciar el lugar e interpretar su función y alcance, sin imponer todos los datos conceptuales o suplir desconocimiento con suposiciones. | [sí] N08 — Contrastar identidad funcional y antecedentes del lugar; [no] N23 — Reunir impedimentos de registro del lugar |
| N08 | Sistema · Action | Contrastar identidad funcional y antecedentes del lugar | Contrasta identidad, contexto y referencias con antecedentes; diferencia homónimos, lugares en una misma localización y coincidencia física con Centro o lugar de práctica, sin fusionar funciones. | N09 — ¿Es inequívoca la identidad funcional del lugar? |
| N09 | Sistema · Decision Node | ¿Es inequívoca la identidad funcional del lugar? | Comprueba identidad funcional suficientemente distinguible; coincidencia de nombre o dirección no acredita identidad, y ambigüedad esencial impide sin crear registros ficticios. | [sí] N10 — Valorar información y alcance como alta de lugar; [no] N23 — Reunir impedimentos de registro del lugar |
| N10 | Sistema · Action | Valorar información y alcance como alta de lugar | Valora coherencia y suficiencia conjunta para alta nueva o equivalente completo, sin duplicar para completar o corregir identidad existente ni certificar condiciones de un uso concreto. | N11 — ¿Es admisible la propuesta como registro de lugar? |
| N11 | Sistema · Decision Node | ¿Es admisible la propuesta como registro de lugar? | Comprueba propuesta permitida y suficiente como alta; identidad existente que requiere mantenimiento, incompatibilidad o desconocimiento esencial impide sin duplicar, sobrescribir o acreditar aptitud universal. | [sí] N12 — ¿Ya está conservado un lugar equivalente completo?; [no] N23 — Reunir impedimentos de registro del lugar |
| N12 | Sistema · Decision Node | ¿Ya está conservado un lugar equivalente completo? | Comprueba misma identidad funcional, contexto, referencias significativas, información y alcance realmente conservados; etiqueta coincidente o antecedente incompleto no acredita equivalencia completa. | [sí] N13 — Conservar trazabilidad de lugar equivalente; [no] N14 — Revalidar lugar y alcance antes del registro |
| N13 | Sistema · Action | Conservar trazabilidad de lugar equivalente | Conserva solicitud y equivalencia completas en el alcance permitido sin duplicación, reactivación de antecedentes o asignación del lugar a usos nuevos. | N19 — Reunir lugar nuevo o equivalente |
| N14 | Sistema · Action | Revalidar lugar y alcance antes del registro | Antes de crear, comprueba identidad funcional, contexto, información y referencias, antecedentes, autorización y alcance actuales sin sobrescribir cambios intervenidos. | N15 — ¿Sigue siendo admisible crear el lugar propuesto? |
| N15 | Sistema · Decision Node | ¿Sigue siendo admisible crear el lugar propuesto? | Comprueba continuidad de propuesta nueva; aparición de equivalente, cambio esencial o indeterminación impide alta anterior sin duplicar, modificar identidad existente o ampliar alcance silenciosamente. | [sí] N16 — Registrar nueva identidad funcional de lugar de examen; [no] N23 — Reunir impedimentos de registro del lugar |
| N16 | Sistema · Action | Registrar nueva identidad funcional de lugar de examen | Registra identidad funcional nueva y reutilizable de lugar de examen, distinta de Centro y lugar de práctica, sin alta por cada convocatoria o alumno ni designación oficial de uso. | N17 — Conservar información, procedencia y alcance del lugar |
| N17 | Sistema · Action | Conservar información, procedencia y alcance del lugar | Conserva información, referencias significativas, procedencia y alcance exigibles sin presentar recepción de datos o información esencial incompleta como registro completo o aptitud universal. | N18 — Preservar identidades y usos históricos anteriores |
| N18 | Sistema · Action | Preservar identidades y usos históricos anteriores | Preserva identidades y referencias históricas exigibles independientemente de Auditoria, sin modificar lugares existentes, usos previos, convocatorias, participaciones o Resultados desde el alta actual. | N19 — Reunir lugar nuevo o equivalente |
| N19 | Sistema · Merge Node | Reunir lugar nuevo o equivalente | Reúne registro nuevo o equivalente como alternativas sin concurrencia antes de comprobar conservación exigible. | N20 — ¿Se ha conservado el alcance exigible del lugar? |
| N20 | Sistema · Decision Node | ¿Se ha conservado el alcance exigible del lugar? | Comprueba identidad funcional, información y referencias, procedencia, alcance e histórico o trazabilidad exigibles, diferenciando completitud de parcialidad, fallo o indeterminación esenciales. | [sí] N21 — Comunicar lugar y alcance conservados; [no] N22 — Comunicar límites de conservación del lugar |
| N21 | Sistema · Action | Comunicar lugar y alcance conservados | Comunica identidad nueva o equivalente y alcance realmente conservados en el contexto permitido, sin afirmar aptitud universal, autorización de uso, reserva o asignación a convocatoria o alumno. | N26 — Fin |
| N22 | Sistema · Action | Comunicar límites de conservación del lugar | Comunica alcance conocido y límites esenciales sin afirmar registro completo, ausencia absoluta de efectos, reversión o reparación automáticas. | N26 — Fin |
| N23 | Sistema · Merge Node | Reunir impedimentos de registro del lugar | Reúne falta de autorización, contexto insuficiente, identidad ambigua, propuesta inadmisible o pérdida de sustento antes de crear como alternativas previas al registro. | N24 — Conservar motivo de registro de lugar impedido |
| N24 | Sistema · Action | Conservar motivo de registro de lugar impedido | Conserva motivo y trazabilidad permitidos sin crear identidad ficticia, completar, corregir, fusionar o reparar lugares existentes ni cambiar sus usos automáticamente. | N25 — Comunicar registro de lugar impedido |
| N25 | Sistema · Action | Comunicar registro de lugar impedido | Comunica impedimento y límites permitidos sin revelar información ajena ni atribuir identidad nueva conservada, aptitud o asignación no realizadas. | N26 — Fin |
| N26 | Sistema · Activity Final Node | Fin | Finaliza con lugar nuevo o equivalente y alcance conservados, límites de conservación o registro impedido, sin extender el resultado a adecuación para una actividad o asignación de uso. | Sin salida |

## 3. Decisiones y convergencias

Siete decisiones: autorización, suficiencia, identidad funcional inequívoca, admisibilidad como alta, equivalencia completa, continuidad antes de crear y conservación exigible. No decisión de autorizar uso, asignar lugar o confirmar sustitución de información existente.

Gestor contiene Inicio/solicitud/precisión 1/2/5; Sistema restantes. Revalida 14/15 antes de registrar 16. Merge 19 recibe equivalente/nuevo desde 13/18; Merge 23 cinco impedimentos desde 4/7/9/11/15. Tres comunicaciones 21/22/25 llegan a Fin 26. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sin Fork/Join, bucle, espera, no confirmación o interrupción definidos.

## 4. Estado y correspondencia material

**Primera consolidación 2026-10-15:** CU-064, DA-063 y guía DA pasan a **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17, 25, 26 y 36). Guía CU: revisión documental completada, **0.1 — En elaboración**, con materialización/contraste en futura vista temática pendientes. Contraste material previo cerrado; sin correcciones pendientes en Visual Paradigm para DA-063 y sin nuevo DS.


### 4.1. Revisión material y ajuste pendiente

**Revisión material 2026-10-15:** imagen DA-063 — Registrar un LugarExamen.jpg y fav(3).xmi de esta entrega. Se confirman 26 nodos, dos particiones, 32 Control Flows, siete Decision Nodes y dos Merge Nodes. Nombres, tipos, Documentation exacta del diagrama/particiones/todos los nodos, pertenencias y extremos conformes. Flujos sin nombre, sin elementos adicionales o duplicados. Hay trece guardas presentes de catorce previstas: una salida de decisión carece de la guarda correspondiente.

**Única corrección pendiente en Visual Paradigm:** asignar valor de guarda sí al Control Flow existente de N09 — ¿Es inequívoca la identidad funcional del lugar? → N10 — Valorar información y alcance como alta de lugar. Es el flujo descendente que llega al paso 10; la salida no hacia N23 — Reunir impedimentos de registro del lugar ya es correcta. En Visual Paradigm introducir sí como valor, sin corchetes literales; su representación visible será [sí]. Mantener flujo sin nombre, extremos, tipo y Documentation de los nodos. No crear otro flujo ni sustituir la decisión por Merge. La guía ya establece esta guarda: no hay cambio funcional de fuente para acomodar la omisión.

La imagen confirma ausencia visible de [sí] en esa salida; resto de nombres íntegros y legibles, recorridos identificables y cruces diferenciados de convergencias por saltos. Sin recortes de nombres o ajustes de tamaño pendientes. Contraste visual independiente del interno XMI.

Gestor contiene Inicio, solicitud y precisión en 1/2/5; Sistema restantes. Revalidación 14/15 anterior a registro 16. Merge 19 recibe equivalente/nuevo desde 13/18; Merge 23 cinco impedimentos desde 4/7/9/11/15. Tres comunicaciones 21/22/25 alcanzan Fin 26, sin nombre ni guarda. Cada Action tiene una entrada, Inicio ninguna y Fin sin salida. Trece guardas restantes conformes; precisión hacia recuperación y recuperación hacia suficiencia sin guarda. Sin Fork/Join, bucle, espera, no confirmación o interrupción definidos.

Identidad funcional reutilizable diferenciada de Centro/LugarPractica y de coincidencia de nombre o dirección; alta no acredita aptitud universal, designación oficial, reserva o asignación a convocatoria/alumno. Mantenimiento de identidad existente no se elude mediante duplicación. Equivalencia, revalidación y conservación efectiva diferenciadas de solicitud y ejecución; histórico y usos anteriores preservados. La ausencia de confirmación independiente se justifica por el alcance de alta, sin sustitución de identidad ni decisión de uso.

Contraste material completo pendiente de imagen y XMI actualizados que confirmen la guarda sí del flujo indicado. Adjuntos conservados sin modificación. CU, fuente DA y guía DA mantienen 0.1 En elaboración; revisión formal/global, fase En revisión persistida y primera consolidación posteriores pendientes. Guía CU con materialización futura independiente. DS evaluado sin nuevo identificador. Rutas CU-08/DA03 y cierres anteriores conservados; conformidad limitada a este DA, no al conjunto de diagramas de la exportación. Sufijo del XMI no constituye error documental.



### 4.2. Corrección visual confirmada y XMI pendiente

**Corrección visual confirmada 2026-10-15:** DA-063 — Registrar un LugarExamen(1).jpg muestra [sí] en ¿Es inequívoca la identidad funcional del lugar? → Valorar información y alcance como alta de lugar (pasos 9 → 10). Nombres íntegros y recorridos conservados; sin ajuste visual pendiente. No se ha recibido nuevo XMI: fav(3).xmi sigue siendo la exportación anterior, donde faltaba la guarda. Pendiente únicamente exportación XMI actualizada para confirmar valor interno y cerrar contraste material; no se requiere otra imagen si el modelo no cambia. CU-064/DA-063 y guías mantienen 0.1 En elaboración; revisión formal/global posterior (§26.179).

Esta actualización sustituye la petición previa de imagen y XMI: la parte visual ya está confirmada. No se afirma recepción o conformidad de una exportación nueva. El registro de la revisión inicial se conserva como antecedente.


### 4.3. Contraste XMI corregido y cierre material

**Contraste material cerrado 2026-10-15:** fav(5).xmi de esta entrega confirma la guarda sí del Control Flow ¿Es inequívoca la identidad funcional del lugar? → Valorar información y alcance como alta de lugar (pasos 9 → 10). La imagen DA-063 — Registrar un LugarExamen(1).jpg previamente revisada muestra [sí] en esa conexión. Queda resuelto el único pendiente de §§26.178/26.179; no se afirma recepción de otra imagen.

Contraste completo de esta exportación, no sólo de la guarda corregida: 26 nodos, dos particiones, 32 Control Flows, siete Decision Nodes, dos Merge Nodes y catorce guardas conformes. Nombres, tipos, Documentation exacta de diagrama/particiones/todos los nodos, pertenencias, extremos y guardas coinciden con fuente y guía. Flujos sin nombre, sin elementos estructurales adicionales o duplicados. Imagen corregida legible, nombres íntegros, recorridos y guardas visibles y cruces diferenciados de convergencias mediante saltos. Sin correcciones pendientes en Visual Paradigm para este DA.

Gestor contiene 1/2/5; Sistema restantes. Revalidación 14/15 antes de registro 16. Merge 19 recibe equivalente/nuevo desde 13/18; Merge 23 cinco impedimentos desde 4/7/9/11/15. Tres comunicaciones 21/22/25 llegan a Fin 26, sin nombre ni guarda. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sólo salidas de decisiones tienen guardas; precisión hacia recuperación y recuperación hacia suficiencia sin guarda. Sin Fork/Join, bucle, espera, no confirmación o interrupción definidos.

Se mantiene identidad funcional reutilizable con información/alcance suficientes, distinta de Centro/LugarPractica aunque coincidan físicamente; equivalencia completa y revalidación antes de crear, sin duplicar para eludir mantenimiento. Registro no acredita aptitud universal, designación oficial, reserva o asignación de uso. Solicitud, alta y conservación efectiva diferenciadas; histórico funcional independiente de Auditoria y usos previos preservados. Ausencia de confirmación independiente justificada por alcance de alta sin sustitución de identidad ni decisión de uso.

CU, fuente DA y guía DA mantienen 0.1 En elaboración; pendientes revisión formal/global, fase En revisión persistida y primera consolidación. Guía CU con materialización futura independiente. DS evaluado sin nuevo identificador. Rutas CU-08/DA03, cierres anteriores y otros ajustes conservan seguimiento propio. Conformidad limitada a DA-063, no a otros diagramas de la exportación. Adjuntos conservados sin modificación; sufijos automáticos no son errores documentales. Este cierre sustituye los pendientes materiales anteriores.

## 5. Revisión formal y global y primera consolidación

Revisión formal y global completada el 2026-10-15 conforme a CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §14.4, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. CU-064, DA-063 y guía DA se guardaron previamente en 0.1 En revisión, diferenciando esta fase de la primera consolidación.

Se contrastaron propósito, alcance, estructura, coherencia interna y entre fuentes/guías, dominio, requisitos y reglas, referencias, rutas y enlaces afectados, terminología, fechas, versiones, estados, trazabilidad y pendientes. DOM-001 LugarExamen/§5.6, DOM-003 §§3.7/8.27/9.13 y RN-CEN-004/006 sustentan identidad reutilizable y diferenciación funcional. RF-CEN-005/RN-CEN-005 regula adecuación para actividad concreta y no se presenta como requisito expreso de alta. RN-SEG-001 y RN-AUD-001/002/003 fundamentan autorización e histórico. RF-CFG-005/RN-CFG-009 sólo cuando una clasificación proceda; sin rama o lista universal de tipos de lugar inventada.

Se conserva separación frente a CU-016/062/063 y CU-055/056/057/058: alta autónoma distinta de participación, condiciones de convocatoria y registro autónomo de Documento, relación, Enlace o contacto. No se obliga a invocar otros casos por compartir contexto. Equivalencia exige identidad, contexto, información y alcance realmente conservados; identidad existente que requiere mantenimiento no se duplica ni corrige mediante alta. Revalidación precede creación; registro no acredita aptitud universal, designación oficial, reserva o asignación. Histórico funcional independiente de Auditoria; conservación parcial no acredita completitud ni reversión automática.

El cierre material de §26.180 y DA-063 §4.3 se conserva como evidencia de la fase anterior: 26 nodos, dos particiones, 32 flujos, siete decisiones, dos Merge y catorce guardas. Esta revisión no modifica nombres, Documentation, tipos, pertenencias, extremos o guardas, ni afirma un nuevo contraste de adjuntos. Se corrigen el orden del índice de DA y su guía y la repetición del resumen de estado. Las revisiones materiales anteriores quedan como antecedentes, sustituidos en sus pendientes por §4.3 y este cierre.

DS reevaluado sin colaboración temporal adicional suficientemente definida que aporte claridad ahora; sin nuevo identificador. La ausencia de sistemas externos no excluye por sí sola un DS. Se reevaluará si aparecen mensajes relevantes entre responsabilidades. Guía CU revisada documentalmente, con Gestor y Documentation canónicos: continúa 0.1 En elaboración porque la materialización y contraste de Use Case y Association en futura vista temática útil siguen pendientes. No se acredita esa realización ni se crea UCD individual aislado.

Sin pendientes esenciales que impidan la primera consolidación del CU, DA y guía DA. El mantenimiento restante de lugares, la adecuación contextual y los usos posteriores conservan objetivos propios. Fuentes normativas mantienen sus estados actuales; no se inicia modelo de clases, datos o implementación.

### 5.1. Criterios de DA-000 §19

| Nº | Criterio literal | Resultado | Evidencia |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | CU §7: decisiones de identidad, equivalencia, revalidación y conservación justifican DA. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1: CU-064 enlazado como fuente canónica. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | Cabecera/§1 y CU §7: dominio, reglas y requisitos contextuales identificados. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | Revisión desde fuentes activas; no se utiliza histórico como autoridad. |
| 5 | su nivel de representación está declarado; | Conforme | §1: nivel funcional o conceptual declarado. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | §§1–3: responsabilidades funcionales, sin solución técnica anticipada. |
| 7 | las actividades tienen un significado claro; | Conforme | §2: 26 nodos con nombre y significado definidos. |
| 8 | la granularidad resulta coherente; | Conforme | §§2/3: acciones relevantes, siete decisiones y dos convergencias sin objetivos ajenos. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | §2: Documentation exacta de cada Action. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía: Documentation junto a cada elemento en su paso de creación. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | §§2/3: autorización, suficiencia, identidad, admisibilidad, equivalencia, continuidad y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU §§2–7 y fuentes de dominio/reglas: controles justificados sin nueva política inventada. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | §2: siete pares sí/no; no incluye indeterminación como resultado afirmativo. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | N01–N26 sólo referencias auxiliares; nombres y Documentation funcionales sin códigos. |
| 15 | las alternativas relevantes están representadas; | Conforme | §2: nuevo, equivalente, impedimento y límites tienen recorrido. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | N19 reúne N13/N18 y N23 reúne cinco impedimentos alternativos. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin concurrencia definida; no hay Fork/Join. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | §3: Merge de alternativas, sin sincronización implícita. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | §3: sin concurrencia ni mecanismo técnico impuesto. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | §1 y §2: Gestor 1/2/5; Sistema los demás nodos. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | §1: particiones expresan responsabilidades, no clases. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Guía CU paso 1 reutiliza Gestor canónico; vista CU futura pendiente independiente. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | §§1–3: sólo Gestor/Sistema; sin servicios, clases u organismos participantes inventados. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | N23/N24/N25 y N20/N22 diferencian impedimento y conservación incompleta. |
| 25 | las cancelaciones se diferencian de los fallos; | No aplicable | Sin cancelación ni no confirmación independiente definidas por CU §§4/7. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | Sin interrupción funcional definida; N26 finaliza recorridos ordinarios. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | N21/N22/N25 permiten derivar resultado según recorrido. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | N20 diferencia intento/registro y conservación exigible. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | N14/N15 antes de N16; N20 valora conservación posterior sin éxito supuesto. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | CU §6 y N22: fallo posterior no borra conservación válida ni acredita reversión. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | §§1–3: sin bloqueo, transacción, controlador o persistencia anticipados. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | Fuente CU y referencias DOM/RF/RN trazables; DS evaluado sin identificador. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | Guía: 26 pasos con tipo, nombre, partición, Documentation y 32 conexiones con extremos completos. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Guía secuencial y antecedentes §§4.1–4.3 conservan construcción y corrección progresivas. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | §4.3: contraste visual cerrado, nombres íntegros y cruces diferenciados de convergencias. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | No se utilizan notas UML como sustituto de comportamiento. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | §4.3: fav(5).xmi contrastado para estructura, textos y guardas. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | §4.3: imagen corregida y XMI constituyen comprobaciones distintas. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Tabla §2 y guía coinciden; cierre material previo conservado, sin cambio UML en esta revisión. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | §4.3: imagen corregida y fav(5).xmi identificados y subordinados a fuente. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | §§2/3: bifurcaciones, convergencias y responsabilidades más claras que sólo prosa. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | Cabecera/ruta y README: DA-063 estable en 03-planificacion-y-recursos. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | README DA e inventario §26.181 coordinan existencia, versión y estado. |

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.

## Trazabilidad con LugarExamen y su persistencia — 2026-11-22

| Persistencia | Elemento de origen | Fuente responsable |
|---|---|---|
| lugares_examen | Clase LugarExamen; perfil vigente de 25 atributos, con cinco colecciones derivadas | DC-020 §16 |
| lugares_examen_equipamientos | Asociación equipamientoDeclarado entre LugarExamen y Tipo, N:M | DC-020; no clase nueva |
| alumnos_acta_convocatorias.lugar_examen_id | Asociación lugarExamen entre AlumnoActaConvocatoria y LugarExamen | DC-020/DC-012 |
| actas.lugar_examen_previsto_id | Asociación lugarExamenPrevisto entre Acta y LugarExamen | Decisión funcional de 22/11/2026; ampliación DC-020 |

Las referencias de navegación clase–ERD y ERD–clase representan la misma correspondencia. No duplican asociaciones UML ni claves externas. CU-064 y DA-063 justifican el registro y la reutilización; CU-009 la previsión inicial; CU-061/DA-060 su mantenimiento; CU-016/PRC-006 la participación individual.

El registro autónomo y la reutilización ya forman parte del recorrido. La creación de las tablas no añade nodos o flujos, no requiere un DA por tabla ni justifica una nueva clase de equipamientos. Las características y el equipamiento declarados se conservan dentro de la información del lugar según DC-020; no certifican disponibilidad o adecuación. Las decisiones de previsión y participación corresponden a sus casos propios. No se exige un catálogo previo exhaustivo.
