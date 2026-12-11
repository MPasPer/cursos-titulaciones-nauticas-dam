# DA-060 — Mantener la convocatoria y el lugar de Examen previstos de un Acta

**Ajuste documental — 22/11/2026.** Las reglas de planificación y catálogo de lugares de esta revisión sustituyen las exigencias anteriores incompatibles. Los registros de revisión previos se conservan como evidencia histórica, no como verificación del ajuste actual. Construcción y contraste de los cambios en Visual Paradigm pendientes; se conserva el estado de la base ya consolidada.

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-060 — Mantener la convocatoria y el lugar de Examen previstos de un Acta |
| **Identificador** | DA-060 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-15 |
| **Última revisión** | 2026-11-22 |
| **Descripción** | Representa el mantenimiento de la convocatoria y el lugar de Examen previstos de un Acta, diferenciando autorización, previsión o ausencia conocidas, correspondencia y admisibilidad, equivalencia, confirmación, revalidación y conservación independiente de las participaciones individuales. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-009 · CU-010 · CU-016 · CU-048 · CU-061 · DA-060 |
| **Dependencias** | RF-EVA-006 · RN-EVA-009 · DOM-003 §§8.24/8.25 · RN-SEG-001 · RN-AUD-001/002/003 · RF-EVA-001/005 y RN-EVA-006/007/010 contextuales · RF-CFG-005/RN-CFG-009 cuando Tipo proceda |
| **Palabras clave** | Acta, convocatoria prevista, TituloConvocatoriaExamen, planificación, previsión opcional, participación efectiva, confirmación, histórico |

---

## Índice


- [Ajuste de previsión e independencia — 2026-11-22](#ajuste-de-previsión-e-independencia--2026-11-22)
- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Estado y correspondencia material](#4-estado-y-correspondencia-material)
  - [4.1. Revisión material y ajuste visual pendiente](#41-revisión-material-y-ajuste-visual-pendiente)
  - [4.2. Ajuste visual confirmado y cierre material](#42-ajuste-visual-confirmado-y-cierre-material)
- [5. Revisión formal, global y primera consolidación](#5-revisión-formal-global-y-primera-consolidación)

---

## 1. Alcance y particiones

Nivel funcional o conceptual derivado de [CU-061](../../../05-casos-uso/CU-05-actas/CU-061-Mantener-la-convocatoria-de-Examen-prevista-de-un-Acta.md).

**Documentation exacta del diagrama:**

> Representa el mantenimiento de la convocatoria y el lugar de Examen previstos de un Acta, diferenciando autorización, previsión o ausencia conocidas, correspondencia y admisibilidad, equivalencia, confirmación, revalidación y conservación independiente de las participaciones individuales.

**Partición Gestor — Documentation exacta:**

> Representa a quien solicita y precisa mantenimiento de la convocatoria y el lugar de Examen previstos de un Acta y confirma o no confirma esa propuesta bajo responsabilidad de gestión y autorización específicas.

**Partición Sistema — Documentation exacta:**

> Representa identificación y recuperación de previsión o ausencia conocidas, valoración de correspondencia y efectos, presentación y revalidación de propuesta, mantenimiento de singularidad y conservación de la previsión actual y protección de participaciones efectivas, sin historial obligatorio de previsiones anteriores.

## 2. Nodos y recorrido canónico

Referencias auxiliares documentales fuera de nombres y Documentation.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Inicia mantenimiento de la convocatoria y el lugar previstos de un Acta bajo contexto de gestión verificable. | N02 — Solicitar mantenimiento de la previsión de examen |
| N02 | Gestor · Action | Solicitar mantenimiento de la previsión de examen | Solicita establecer, cambiar o retirar la convocatoria prevista, el lugar previsto o ambos, sin registrar participación individual o modificar condiciones oficiales. | N03 — Identificar Acta y ámbito de actuación |
| N03 | Sistema · Action | Identificar Acta y ámbito de actuación | Identifica Acta, necesidad y ámbito para comprobar facultad específica de mantenimiento sin asumir Examen o previsión obligatorios. | N04 — ¿Está autorizado el mantenimiento de la previsión? |
| N04 | Sistema · Decision Node | ¿Está autorizado el mantenimiento de la previsión? | Distingue autorización efectiva sobre Acta, actuación, alcance y selección de convocatoria cuando corresponda de ausencia o indeterminación, sin permiso universal. | [sí] N05 — Recuperar previsión o ausencia y contexto de Examen; [no] N26 — Reunir impedimentos de mantenimiento de la previsión |
| N05 | Sistema · Action | Recuperar previsión o ausencia y contexto de Examen | Recupera la convocatoria y el lugar previstos actuales o sus ausencias conocidas, Titulo, reglas y contexto. Consultar el valor actual antes de cambiarlo no exige conservar un historial de previsiones anteriores. | N06 — ¿Es suficiente el contexto de previsión de Examen? |
| N06 | Sistema · Decision Node | ¿Es suficiente el contexto de previsión de Examen? | Comprueba Acta, Titulo, previsión o ausencia y reglas esenciales interpretables, sin inferir ausencia por falta de datos o reparar referencias contradictorias. | [sí] N07 — Precisar propuesta de previsión de examen; [no] N26 — Reunir impedimentos de mantenimiento de la previsión |
| N07 | Gestor · Action | Precisar propuesta de previsión de examen | Precisa qué componentes se mantienen, cambian o retiran: convocatoria, lugar o ambos. Reutiliza identidades existentes; si hace falta registrar un lugar nuevo, se realiza el objetivo de registro correspondiente sin inventar una sede. | N08 — Valorar correspondencia y efectos de la previsión |
| N08 | Sistema · Action | Valorar correspondencia y efectos de la previsión | Valora convocatoria, Titulo y lugar propuestos, finalidad temporal, información oficial pertinente y efectos. No exige un catálogo exhaustivo de sedes ni equipara previsión con participación. | N09 — ¿Es admisible la propuesta de previsión de examen? |
| N09 | Sistema · Decision Node | ¿Es admisible la propuesta de previsión de examen? | Comprueba una propuesta sustentada con como máximo una convocatoria y un lugar previstos. Si ambos se conocen, comprueba su coherencia con la información pertinente; no altera condiciones oficiales. | [sí] N10 — ¿Ya está conservada la previsión o ausencia equivalente?; [no] N26 — Reunir impedimentos de mantenimiento de la previsión |
| N10 | Sistema · Decision Node | ¿Ya está conservada la previsión o ausencia equivalente? | Comprueba misma Acta, convocatoria y lugar previstos o ausencias conocidas y alcance actual de la propuesta. Un cambio de lugar también constituye una diferencia aunque la convocatoria permanezca igual. | [sí] N11 — Conservar trazabilidad de previsión equivalente; [no] N12 — Presentar propuesta y efectos de planificación |
| N11 | Sistema · Action | Conservar trazabilidad de previsión equivalente | Conserva solicitud y previsión o ausencia equivalente completas sin duplicación, reactivación de antecedentes o cambio ficticio. | N20 — Reunir previsión nueva o equivalente |
| N12 | Sistema · Action | Presentar propuesta y efectos de planificación | Presenta previsión anterior, resultado propuesto, diferencias, efectos y alcance pertinentes sin afirmar aplicación o conservación completadas. | N13 — Confirmar o no confirmar la previsión propuesta |
| N13 | Gestor · Action | Confirmar o no confirmar la previsión propuesta | Confirma o no confirma la propuesta concreta de previsión o retirada presentada, sin eludir reglas o ampliar silenciosamente el mantenimiento. | N14 — ¿Se confirma la propuesta de previsión de examen? |
| N14 | Gestor · Decision Node | ¿Se confirma la propuesta de previsión de examen? | Distingue confirmación voluntaria de no confirmación previa, sin confundir esta última con fallo, impedimento o reversión de cambios aplicados. | [sí] N15 — Revalidar Acta, convocatoria, lugar y propuesta; [no] N24 — Conservar no confirmación de previsión propuesta |
| N15 | Sistema · Action | Revalidar Acta, convocatoria, lugar y propuesta | Antes de aplicar, comprueba Acta, convocatoria y lugar actuales y propuestos, reglas, autorización y alcance, sin sobrescribir cambios intervenidos. | N16 — ¿Sigue siendo admisible la previsión confirmada? |
| N16 | Sistema · Decision Node | ¿Sigue siendo admisible la previsión confirmada? | Comprueba continuidad del conjunto confirmado; cambio esencial, aparición de equivalente o indeterminación impide aplicar condiciones anteriores sin duplicar, ampliar o sobrescribir. | [sí] N17 — Aplicar mantenimiento permitido de la previsión; [no] N26 — Reunir impedimentos de mantenimiento de la previsión |
| N17 | Sistema · Action | Aplicar mantenimiento permitido de la previsión | Aplica sólo los componentes confirmados y todavía admisibles: convocatoria prevista, lugar previsto o ambos. Mantiene los componentes no incluidos en el cambio y no modifica participaciones ni condiciones oficiales. | N18 — Conservar previsión o ausencia resultantes y fundamento |
| N18 | Sistema · Action | Conservar previsión o ausencia resultantes y fundamento | Conserva convocatoria y lugar previstos resultantes o sus ausencias conocidas, con el fundamento y alcance actuales pertinentes. No exige conservar las previsiones anteriores. | N19 — Preservar participaciones y resultados existentes |
| N19 | Sistema · Action | Preservar participaciones y resultados existentes | Mantiene independientes las participaciones existentes, sus convocatorias, lugares y Resultados. Cambiar la previsión del Acta no los modifica ni exige guardar la previsión anterior. | N20 — Reunir previsión nueva o equivalente |
| N20 | Sistema · Merge Node | Reunir previsión nueva o equivalente | Reúne mantenimiento nuevo o equivalente como alternativas sin concurrencia antes de comprobar conservación exigible. | N21 — ¿Se ha conservado el alcance exigible de la previsión? |
| N21 | Sistema · Decision Node | ¿Se ha conservado el alcance exigible de la previsión? | Comprueba la previsión actual resultante y su alcance, diferenciando completitud de fallo o indeterminación. La ausencia de historial de previsiones anteriores no es un fallo de conservación. | [sí] N22 — Comunicar previsión y alcance conservados; [no] N23 — Comunicar límites de conservación de la previsión |
| N22 | Sistema · Action | Comunicar previsión y alcance conservados | Comunica convocatoria y lugar previstos resultantes o sus ausencias conocidas y alcance realmente conservado, sin atribuir inscripción, presentación o Resultado. | N29 — Fin |
| N23 | Sistema · Action | Comunicar límites de conservación de la previsión | Comunica alcance conocido y límites esenciales sin afirmar mantenimiento completo, ausencia absoluta de efectos, rollback o reparación automática. | N29 — Fin |
| N24 | Sistema · Action | Conservar no confirmación de previsión propuesta | Conserva no confirmación voluntaria y trazabilidad exigible sin aplicar propuesta ni revertir previsión anterior válida. | N25 — Comunicar previsión propuesta no confirmada |
| N25 | Sistema · Action | Comunicar previsión propuesta no confirmada | Comunica propuesta no confirmada y situación previa conservada, diferenciando ausencia de aplicación de fallo, impedimento o cancelación posterior. | N29 — Fin |
| N26 | Sistema · Merge Node | Reunir impedimentos de mantenimiento de la previsión | Reúne falta de autorización, contexto insuficiente, propuesta inadmisible o pérdida de sustento tras confirmación como alternativas previas a aplicación. | N27 — Conservar motivo de mantenimiento de previsión impedido |
| N27 | Sistema · Action | Conservar motivo de mantenimiento de previsión impedido | Conserva motivo y trazabilidad permitidos sin reparar referencias, crear convocatorias o aplicar propuesta impedida automáticamente. | N28 — Comunicar mantenimiento de previsión impedido |
| N28 | Sistema · Action | Comunicar mantenimiento de previsión impedido | Comunica impedimento y límites permitidos sin atribuir previsión nueva conservada, participación individual o cambios oficiales no realizados. | N29 — Fin |
| N29 | Sistema · Activity Final Node | Fin | Finaliza con previsión o ausencia y alcance conservados, límites, propuesta no confirmada o mantenimiento impedido sin extender resultado a otros objetivos. | Sin salida |

## 3. Decisiones y convergencias

Siete decisiones: autorización, suficiencia de previsión/ausencia conocidas, admisibilidad conjunta y correspondencia, equivalencia completa, confirmación, continuidad antes de aplicar y conservación exigible. Confirmación en Gestor; controles y conservación en Sistema. Previsión opcional y singular, independiente de participación individual.

Gestor contiene Inicio/solicitud/propuesta 1/2/7 y confirmación 13/14; Sistema restantes. Revalidación 15/16 antes de aplicación 17. Merge 20 recibe equivalente/nuevo desde 11/19; Merge 26 cuatro impedimentos desde 4/6/9/16. No confirmación 14 conduce a 24/25, distinta de impedimento/fallo. Cuatro comunicaciones 22/23/25/28 llegan a Fin 29. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sin Fork/Join, bucle, espera o interrupción.

## 4. Estado y correspondencia material

**Primera consolidación 2026-10-15:** CU-061, DA-060 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36); criterio 25 conforme por no confirmación voluntaria diferenciada de fallos. Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste de Use Case y Association en futura vista temática pendientes. DS evaluado sin nuevo identificador. Otros mantenimientos de Acta/convocatorias y ajustes de otros diagramas conservan fronteras y seguimiento independientes.


### 4.1. Revisión material y ajuste visual pendiente

**Revisión material 2026-10-15:** imagen DA-060 — Mantener la convocatoria de Examen prevista de un Acta.jpg y fav(3).xmi de esta entrega. El contraste XMI completo no presenta diferencias: 29 nodos, dos particiones, 35 Control Flows, siete Decision Nodes, dos Merge Nodes y catorce guardas. Nombres internos, tipos, Documentation de diagrama/particiones/todos los nodos, pertenencias, extremos y guardas coinciden con fuente y guía. Flujos sin nombre, sin elementos adicionales o duplicados. No hay omisiones de Documentation, incluidos decisiones y Merge.

**Único ajuste pendiente, visual:** ampliar el ancho o alto de Action Conservar motivo de mantenimiento de previsión impedido, paso 27, partición Sistema, hasta mostrar el nombre completo. En la imagen aparece recortado con puntos suspensivos. Conservar nombre interno y Documentation, correctos en XMI. Mantener entrada desde Reunir impedimentos de mantenimiento de la previsión y salida hacia Comunicar mantenimiento de previsión impedido, sin nombre ni guarda. No se requiere cambio funcional, textual o estructural.

Gestor contiene 1/2/7/13/14; Sistema restantes, por pertenencia real XMI y distribución visual. Revalidación 15/16 anterior a aplicación 17. Merge 20 recibe equivalente/nuevo desde 11/19 y Merge 26 cuatro impedimentos desde 4/6/9/16. No confirmación 14 conduce a 24/25, separada de impedimento y fallo. Cuatro comunicaciones 22/23/25/28 llegan a Fin 29. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sólo decisiones llevan salidas guardadas; recuperación hacia suficiencia sin guarda. Sin Fork/Join, bucle, espera o interrupción. Resto de distribución, nombres, guardas y recorridos legible; los flujos convergen en los Merge documentados.

Se mantiene previsión opcional y singular, ausencia conocida distinta de desconocimiento, correspondencia con Titulo, equivalencia, confirmación/revalidación y conservación efectiva diferenciadas. No se alteran convocatoria oficial, participaciones individuales, lugares efectivos o Resultados al mantener la previsión; histórico independiente de Auditoria.

Contraste estructural y textual XMI cerrado. Revisión material completa abierta únicamente hasta confirmar con imagen actualizada el nombre íntegro del paso 27. Si sólo cambia tamaño del nodo, basta imagen nueva; no se exige repetir exportación XMI ya conforme. Si se modifican nombres, Documentation, pertenencias o conexiones, recontrastar también XMI actualizado. Adjuntos recibidos sin modificación; sufijos automáticos no constituyen errores documentales.

CU, fuente DA y guía DA mantienen 0.1 En elaboración; pendientes revisión formal/global, fase En revisión y primera consolidación posteriores al cierre material. Guía CU con materialización futura independiente. DS evaluado sin nuevo identificador; este ajuste gráfico no añade colaboración temporal. Cierres anteriores, rutas CU-05/DA02 y otros ajustes terminológicos conservan seguimiento propio; contraste limitado a este DA, no al resto de diagramas de la exportación.


### 4.2. Ajuste visual confirmado y cierre material

**Ajuste visual confirmado y contraste material cerrado 2026-10-15:** imagen DA-060 — Mantener la convocatoria de Examen prevista de un Acta(1).jpg de esta entrega. La Action Conservar motivo de mantenimiento de previsión impedido, paso 27, Sistema, muestra el nombre íntegro, sin puntos suspensivos. Distribución y recorridos visibles conservados. Queda resuelto el único pendiente de la revisión anterior.

Se conserva el contraste completo de fav(3).xmi de la entrega anterior: 29 nodos, dos particiones, 35 Control Flows, siete Decision Nodes, dos Merge Nodes y catorce guardas. Nombres internos, tipos, Documentation de diagrama/particiones/todos los nodos, pertenencias, extremos y guardas conformes con fuente/guía; flujos sin nombre, sin elementos adicionales o duplicados. La presente entrega sólo aporta imagen: no se afirma recepción de un nuevo XMI ni se repite exportación para acreditar un cambio de tamaño gráfico. La imagen confirma la corrección visual; la evidencia XMI previa sustenta estructura y textos internos.

Gestor contiene 1/2/7/13/14; Sistema restantes. Revalidación 15/16 antes de aplicación 17. Merge 20 recibe 11/19; Merge 26 cuatro impedimentos desde 4/6/9/16. No confirmación 14 conduce a 24/25, separada de fallo/impedimento. Cuatro comunicaciones 22/23/25/28 llegan a Fin 29. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sólo decisiones tienen salidas guardadas; recuperación hacia suficiencia sin guarda. Sin Fork/Join, bucle, espera o interrupción. Nombres completos visibles, guardas y recorridos legibles; convergencias en los Merge documentados.

Se mantiene previsión opcional/singular, ausencia conocida distinta de desconocimiento, correspondencia con Titulo, equivalencia, confirmación/revalidación y conservación efectiva diferenciadas. No se alteran convocatoria oficial, participaciones individuales, lugares efectivos o Resultados; histórico independiente de Auditoria.

Sin correcciones pendientes en Visual Paradigm para este DA. CU, fuente DA y guía DA permanecen 0.1 En elaboración; pendientes revisión formal/global, fase En revisión persistida y primera consolidación. Guía CU con materialización futura independiente. DS evaluado sin nuevo identificador. Cierres anteriores, rutas CU-05/DA02 y otros ajustes terminológicos conservan seguimiento propio. Este cierre sustituye el pendiente visual de §26.164 y no extiende conformidad a otros diagramas de la exportación. Adjuntos conservados sin modificación; sufijos automáticos no constituyen errores documentales.


**Cierre formal 2026-10-15:** fase En revisión completada; 1.0 Consolidado. Registros anteriores reflejan etapas previas sustituidas por este cierre.


## 5. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-15 según CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §§14.4/14.5, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. Fase 0.1 En revisión persistida antes de primera consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuentes/guías/modelo, referencias, enlaces/rutas, dependencias, terminología, ejemplos, fechas, estados, trazabilidad y pendientes. Criterios literales con evidencia individual; revisión documental distinta de materialización futura del CU.

RF-EVA-006/RN-EVA-009 y DOM-003 §§8.24/8.25 fundamentan directamente previsión de planificación opcional/singular por Acta. Acta tiene cero o una TituloConvocatoriaExamen prevista; una convocatoria puede ser prevista por múltiples Actas. Convocatoria oficial corresponde a un único Titulo y no es mera Fecha de calendario. RN-EVA-006/010 delimita participación individual y LugarExamen efectivo, independientes de previsión. RF-EVA-005/RN-EVA-007 contextual para condiciones oficiales pertinentes, no para imponer todos los requisitos de inscripción individual a una previsión. RF-EVA-001 recuerda que no todos los Titulos requieren Examen. CU concreta solicitud/propuesta/confirmación/revalidación y controles ordinarios, sin atribuir a fuentes un Actor expreso o procedimiento detallado que no establecen ni inventar PRC específico.

Gestor canónico según CU-000 §9.5 bis bajo autorización efectiva RN-SEG-001 sobre Acta, actuación, alcance y selección de convocatoria cuando corresponda, incluidas Empresas/contextos pertinentes. Identidad de acceso, papel funcional y autorización separados. Consultar convocatoria no autoriza modificar cualquier Acta o actuar entre Empresas. Sin Administrador obligatorio, segundo aprobador o autoservicio inventados. Acta, Titulo y convocatoria sujetos; organismo competente fuente de condiciones oficiales sin interacción externa directa en este objetivo. Falta de autorización o regla esencial desconocida impide mantenimiento ordinario sin política ficticia.

Una propuesta acotada de establecimiento, cambio o retirada en Acta existente. Convocatoria candidata existente e inequívoca cuando proceda y correspondiente a Titulo/Examen y contexto real. No alta masiva, creación de convocatoria ficticia, fusión, reparación de referencias contradictorias o borrado de sujetos. Ausencia conocida legítima distinta de desconocimiento, referencia no interpretada o multiplicidad contradictoria; no imponer previsión por existir Acta o Alumnos. Retirada no elimina Acta, convocatoria, participaciones o Resultados ni exige sustituta. Si no se identifica candidata adecuada, conservar ausencia sólo cuando conocida y admisible, sin borrar previsión válida anterior para continuar. Previsión o ausencia no acredita preparación global suficiente.

Revisada granularidad frente a CU-009/016/048/010. CU-009 incluye consideración inicial de convocatoria adecuada u horizonte compatible al preparar nueva Acta; no se extrae ese paso como invocación obligatoria. CU-061 responde a mantenimiento autónomo posterior de referencia de un Acta existente. CU-016 conserva participación individual en AlumnoActaConvocatoria y usa previsión como contexto, no como resultado de su mantenimiento. CU-048 adapta condiciones organizativas/adicionales dentro del margen permitido; su amplitud textual no demuestra cobertura específica de RF-EVA-006. Este caso conserva referencia prevista sin cambiar mínimos, condiciones generales/concretas o Normativa. Peticiones que también adapten condiciones o reprogramen mantienen objetivos/control propios; no se ejecutan automáticamente o crean include/extend por compartir contexto. No se modifica alcance de los casos consolidados.

Recuperar Acta, Titulo/Examen, previsión o ausencia, candidata cuando proceda, fundamento/alcance y reglas/contexto pertinentes. Nombre, año o Fecha coincidentes no prueban identidad. Valorar correspondencia, finalidad temporal, ámbito, Normativa, planificación y condiciones oficiales cuando afecten selección; componente esencial incompatible/desconocido impide conjunto sin aplicar sólo partes aceptables. Plazo de inscripción cerrado no invalida automáticamente hechos históricos ni autoriza una previsión incompatible: finalidad, momento y reglas reales determinan interpretación. Sin elección automática de siguiente convocatoria, horizonte numérico universal o inscripción de todos los Alumnos. Cierre/Estado del Acta se valora con reglas reales, sin reapertura automática ni prohibición absoluta inventada de toda evolución. Indeterminación esencial representa impedimento explícito, no permiso provisional.

Tipo sólo para clasificaciones existentes que afecten contexto, sin clasificación obligatoria de vínculo o clase artificial ActaConvocatoriaPrevista. RF-CFG-005/RN-CFG-009 exige significado/apartado general, rama/anclaje, agrupadores/hojas y otras opciones admitidas por contexto. Extensiones compatibles por catálogo/reglas sin código por opción, sin lista cerrada, profundidad universal o capacidad nueva por etiqueta. Etiquetas pueden repetirse en ramas distintas con identidad contextual, sin duplicar opción del mismo ámbito. Nodo disponible no demuestra admisibilidad universal. No administrar Tipo o completar políticas ausentes dentro de este mantenimiento.

Equivalencia completa por misma Acta, misma convocatoria prevista o ausencia conocida y condiciones/fundamento/alcance realmente conservados. Nombre, año, Fecha o antecedente retirado/histórico/desconocido no demuestra equivalencia actual ni reactiva previsión. Conservar trazabilidad sin duplicar, cambiar ficticiamente o reparar silenciosamente. Propuesta nueva admisible presentada con referencia anterior, resultado, diferencias, efectos y alcance. Gestor confirma o no confirma esa propuesta concreta. No confirmación previa distinta de fallo/impedimento y de cancelación posterior, sin revertir previsión válida anterior.

Revalidar Acta, referencia previa/propuesta, convocatoria, correspondencia, reglas, autorización y alcance antes de aplicar. Cambio esencial, aparición de equivalente o indeterminación impide propuesta anterior sin sobrescribir, duplicar o ampliar silenciosamente. Otra propuesta requiere valoración y confirmación propias; sin bucle, espera, bloqueo, transacción, rollback o reintento técnico impuestos. Aplicación limitada al mantenimiento confirmado y todavía admisible, con cero o una previsión, sin estados intermedios técnicos o borrado general.

Propuesta, confirmación, aplicación y conservación efectiva diferenciadas. Conservar previsión o ausencia conocida, fundamento/alcance e histórico/trazabilidad exigibles. Parcialidad/fallo/indeterminación esencial no acredita completitud, ausencia absoluta de efectos o reversión; comunicar límites no satisface obligación esencial ausente. Conservar lo válido conocido e identificar otras actuaciones sin ejecutarlas. Fallo transversal de comunicación no borra previsión válida ni reinterpreta pasado. Histórico funcional RN-AUD-001/002 independiente de activación de Auditoria; RN-AUD-003 aporta trazabilidad de acciones relevantes. Valores/referencias suficientes sin copia/versionado íntegros universales.

Mantener previsión no modifica convocatoria oficial, sus condiciones o Fechas de Examen, ni AlumnoActaConvocatoria pasadas/presentes, inscripciones, admisiones, presentación, lugares asignados/efectivos, Resultados o situación académica. No transfiere participaciones ni realiza comunicaciones, reprogramaciones o cobros automáticamente. No Fecha independiente contradictoria con convocatoria o periodo universal de vínculo; información temporal sólo según necesidad, con naturaleza/precisión/fundamento pertinentes. Previsión actual no prueba lo previsto o realizado antes. Alta/edición de convocatoria, preparación global, adaptación de condiciones, reprogramación, participación, Resultados y demás mantenimiento conservan sus fronteras. Cierres anteriores y estados de fuentes preservados.

DA-060 y guía mantienen 29 pasos y 35 conexiones al existir ambos extremos con nombre completo y código sólo auxiliar fuera de textos UML; Documentation junto a diagrama, particiones y cada nodo, incluidas decisiones y Merge. Siete decisiones, dos Merge y cuatro comunicaciones terminales. No confirmación voluntaria diferenciada de fallo: criterio DA 25 conforme. Sin concurrencia de ejecución, interrupciones o notas UML: criterios 17/26/36 no aplicables. XMI inicial completo conforme, única incidencia visual de nombre recortado en paso 27 resuelta con imagen nueva. No se exige nueva exportación XMI por cambio de tamaño ni se afirma recepción de otra. Revisión visual y estructural independientes; registro anterior se conserva como antecedente, sin cambios semánticos para acomodar herramienta.

DS reevaluado según DS-000 §§5/6.1: contexto, propuesta/confirmación, revalidación y conservación suficientemente ordenados en DA, sin colaboración temporal adicional suficientemente definida que aporte claridad ahora. No inventar agenda, proveedor o servicio de convocatorias para lifelines; ausencia de sistema externo no excluye DS. Reevaluar ante mensajes relevantes entre responsabilidades. Sin nuevo identificador. Guía CU revisada documentalmente: Actor Gestor, Use Case, Association y Documentation coincidentes; materialización/contraste futuros en vista temática útil permanecen pendientes sin acreditarlos. No UCD individual aislado.

Rutas verificadas: CU-05-actas, DA 02-gestion-academica y guías por tipo. Índices/panel coordinados: 60 DA en diez grupos, veinte en gestión académica. Carpetas existentes, sin renumeración o cambios de paquetes/modelos UML. Terminología vigente preservada, sin códigos internos en textos funcionales. Contraste limitado a este DA, sin declarar actualizados otros diagramas del XMI o ajustes terminológicos independientes. Sin agrupamientos, clases, datos o implementación y ningún pendiente esencial que impida comprender el objetivo delimitado. Evolución posterior conserva identidad, trazabilidad y responsabilidad documental.

Contraste material cerrado 2026-10-15 con imagen DA-060 — Mantener la convocatoria de Examen prevista de un Acta(1).jpg y fav(3).xmi de la entrega anterior: 29 nodos, dos particiones, 35 Control Flows, siete decisiones, dos Merge y catorce guardas. Nombres internos, tipos, Documentation de diagrama/particiones/todos los nodos, pertenencias, extremos y guardas conformes desde el primer XMI. La imagen nueva confirma nombre del paso 27 íntegro y recorridos conservados; no se afirma recepción de XMI nuevo. Gestor contiene 1/2/7/13/14; Sistema restantes. Revalidación 15/16 antes de aplicar 17; Merge 20 recibe 11/19 y Merge 26 cuatro impedimentos de 4/6/9/16. No confirmación 14 lleva a 24/25; cuatro comunicaciones 22/23/25/28 llegan a Fin 29. Cada Action una entrada, Inicio ninguna y Fin sin salida. Sólo decisiones tienen guardas; recuperación hacia suficiencia sin guarda. Flujos sin nombre, sin diferencias, duplicados o elementos adicionales. Sin Fork/Join, bucle, espera o interrupción. Sin correcciones materiales pendientes en Visual Paradigm para este DA.

Este cierre sustituye estados y pendientes anteriores de la unidad; ajuste gráfico y corrección permanecen como antecedentes. Sin nuevas correcciones o reconstrucción del diagrama.

Evaluados **43 criterios: 40 conformes y tres no aplicables**.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Referencia opcional/singular, correspondencia, confirmación/revalidación y conservación justifican DA. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 identifica CU-061 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | CU-061 §7 diferencia RF-EVA-006/RN-EVA-009/DOM directas y EVA/CFG contextuales. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | Fuentes vigentes contrastadas; ninguna construcción histórica importada automáticamente. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Nivel coherente con relación conceptual de previsión, sin clase de vínculo o persistencia impuestas. |
| 7 | las actividades tienen un significado claro; | Conforme | Acciones distinguen propuesta, valoración, confirmación, aplicación y conservación. |
| 8 | la granularidad resulta coherente; | Conforme | 29 nodos; sin acción por campo o CU por modalidad de mantenimiento. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | Documentation de todos los nodos, decisiones y Merge conforme desde fav(3).xmi inicial. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía proporciona Documentation exacta junto a cada elemento al crearlo. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Siete decisiones: autorización, suficiencia, admisibilidad, equivalencia, confirmación, continuidad y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU-061 §2 concreta controles desde RF-EVA-006/RN-EVA-009/DOM-003 §§8.24/8.25 y SEG/AUD. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | Catorce guardas sí/no conformes; recuperación hacia suficiencia sin guarda. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | Nombres y Documentation comprensibles sin códigos auxiliares. |
| 15 | las alternativas relevantes están representadas; | Conforme | Nuevo/equivalente, no confirmación, impedimento y conservación limitada representados. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | Merge 20 recibe 11/19 y Merge 26 cuatro impedimentos de 4/6/9/16. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin Fork/Join: no concurrencia definida que evaluar. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Merge como convergencias de alternativas sin sincronización. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | Sin concurrencia de ejecución ni mecanismos técnicos derivados de la planificación temporal. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | Gestor contiene 1/2/7/13/14; Sistema restantes, confirmado visualmente y en XMI. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Particiones conceptuales no imponen clases o servicios. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Gestor canónico reutilizado en guía; sin Actor específico del mantenimiento. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | Acta, Titulo y convocatoria sujetos; organismo fuente sin interacción directa, sin servicios o clases inventados. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Falta de autorización, contexto insuficiente, propuesta inadmisible o cambio previo representados. |
| 25 | las cancelaciones se diferencian de los fallos; | Conforme | No confirmación 14→24/25 distinta de fallo/impedimento y sin revertir relación previa. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | Sin interrupción definida; cuatro comunicaciones llegan a Fin ordinario. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Cuatro resultados derivados de admisibilidad, confirmación y conservación comprobada. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Confirmación/aplicación no acredita previsión completamente conservada o participación individual. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | Previsión propuesta, aplicación y referencia/ausencia realmente conservadas diferenciadas. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Fallo de conservación/comunicación no borra lo válido ni reinterpreta histórico. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin bloqueo, repositorio, transacción o rollback impuestos. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | CU/RF/RN/DOM trazables; DS evaluado y sin PRC específico inventado. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | 29 pasos con Documentation junto al elemento y 35 conexiones con nombres completos de extremos. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Guía progresiva por contexto/propuesta, confirmación/revalidación y conservación/convergencias. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen corregida legible; paso 27 muestra nombre íntegro y los recorridos conservan convergencias documentadas. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | Sin notas UML que evaluar. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | fav(3).xmi confirma nombres, tipos, textos, pertenencias, extremos y guardas sin diferencias. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Imagen nueva confirma ajuste gráfico del paso 27; revisión visual independiente de XMI previo conforme. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente/modelo coincidentes: 29 nodos, dos particiones y 35 flujos. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen inicial/fav(3).xmi y segunda imagen trazadas en fuente §§4.1/4.2 y guía §§3.1/3.2. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Aclara referencia opcional, correspondencia y conservación sin inferir inscripción, participación o Resultado. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-060 estable en 02-gestion-academica, con identidad y nombre propios. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA/inventario coordinados: 60 DA en diez grupos, veinte en gestión académica. |

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.

## Ajuste de previsión e independencia — 2026-11-22

El catálogo de lugares se amplía según las necesidades de las Actas y las participaciones y permite reutilizar identidades. No se exige precargar todos los lugares ni mantener una relación exhaustiva de sedes por convocatoria. La convocatoria y el lugar previstos del Acta son opcionales y modificables por el Gestor sin historial obligatorio de sus previsiones anteriores. Cada participación conserva su convocatoria y lugar propios; cambiar la previsión no los modifica, y otra convocatoria real se registra como otra participación sin borrar la anterior ni sus Resultados. La validez de un lugar para una convocatoria se comprueba con la información oficial o evidencia pertinente; no se deduce de su mera presencia en el catálogo. Lugar físico y Administración convocante no son equivalentes. No se reconoce automáticamente un aprobado parcial por coincidencia de lugar o territorio.

Se mantienen los 29 nodos, dos particiones, 35 flujos y guardas del recorrido. Cambian nombre visible del diagrama, nombres localizados y Documentation, que figuran junto a los elementos en el recorrido/guía. N19 pasa a proteger participaciones y Resultados; no exige historial de previsiones. Los registros de contraste previos no validan esta modificación. XMI/JPG actualizados pendientes.
