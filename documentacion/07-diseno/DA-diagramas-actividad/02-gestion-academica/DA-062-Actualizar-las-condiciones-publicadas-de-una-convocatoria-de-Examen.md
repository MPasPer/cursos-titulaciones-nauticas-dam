# DA-062 — Actualizar las condiciones publicadas de una convocatoria de Examen

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-062 — Actualizar las condiciones publicadas de una convocatoria de Examen.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-062 — Actualizar las condiciones publicadas de una convocatoria de Examen |
| **Identificador** | DA-062 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-15 |
| **Última revisión** | 2026-10-15 |
| **Descripción** | Representa la valoración, confirmación, revalidación y conservación de una actualización sustentada de condiciones publicadas de convocatoria, distinguiendo naturaleza de la fuente, aplicación temporal, equivalencia, no confirmación, impedimento y límites de conservación. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-009 · CU-016 · CU-017 · CU-018 · CU-037 · CU-038 · CU-061 · CU-062 · CU-063 · DA-062 |
| **Dependencias** | RF-EVA-005 · RN-EVA-007 · DOM-003 §§8.24/8.26/8.27 · RN-SEG-001 · RN-AUD-001/002/003 · RF-EVA-001 contextual · RF-CFG-005/RN-CFG-009 cuando Tipo proceda |
| **Palabras clave** | condiciones publicadas, convocatoria, aplicación temporal, procedencia, rectificación sustentada, confirmación, histórico |

---

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Estado y correspondencia material](#4-estado-y-correspondencia-material)
  - [4.1. Revisión material y ajuste visual pendiente](#41-revisión-material-y-ajuste-visual-pendiente)
  - [4.2. Ajuste visual confirmado y cierre material](#42-ajuste-visual-confirmado-y-cierre-material)
- [5. Revisión formal, global y primera consolidación](#5-revisión-formal-global-y-primera-consolidación)

---

## 1. Alcance y particiones

Nivel funcional o conceptual derivado de [CU-063](../../../05-casos-uso/CU-07-examenes/CU-063-Actualizar-las-condiciones-publicadas-de-una-convocatoria-de-Examen.md).

**Documentation exacta del diagrama:**

> Representa la valoración, confirmación, revalidación y conservación de una actualización sustentada de condiciones publicadas de convocatoria, distinguiendo naturaleza de la fuente, aplicación temporal, equivalencia, no confirmación, impedimento y límites de conservación.

**Partición Gestor — Documentation exacta:**

> Representa a quien solicita y precisa actualización interna sustentada de condiciones publicadas de una convocatoria de Examen y confirma o no confirma la propuesta bajo responsabilidad de gestión y autorización específicas.

**Partición Sistema — Documentation exacta:**

> Representa recuperación de contexto, fuentes y aplicación, valoración de propuesta y efectos, presentación y revalidación, actualización interna y conservación de condiciones e histórico sin ejecutar revisiones ajenas automáticamente.

## 2. Nodos y recorrido canónico

Referencias auxiliares documentales fuera de nombres y Documentation.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Inicia actualización sustentada de condiciones publicadas de una convocatoria de Examen bajo contexto de gestión verificable. | N02 — Solicitar actualización de condiciones de convocatoria |
| N02 | Gestor · Action | Solicitar actualización de condiciones de convocatoria | Solicita incorporar cambio publicado o rectificación sustentada de información publicada en una convocatoria existente sin emitir condiciones oficiales. | N03 — Identificar convocatoria, Titulo y ámbito de actualización |
| N03 | Sistema · Action | Identificar convocatoria, Titulo y ámbito de actualización | Identifica convocatoria y Titulo conocidos, necesidad y alcance para comprobar facultad específica sin crear convocatoria nueva o reasignar identidad. | N04 — ¿Está autorizada la actualización de condiciones? |
| N04 | Sistema · Decision Node | ¿Está autorizada la actualización de condiciones? | Distingue autorización efectiva sobre convocatoria, actuación y alcance real de ausencia o indeterminación, sin permisos universales. | [sí] N05 — Recuperar condiciones, fuentes y aplicación anteriores; [no] N26 — Reunir impedimentos de actualización de condiciones |
| N05 | Sistema · Action | Recuperar condiciones, fuentes y aplicación anteriores | Recupera identidad, condiciones anteriores pertinentes, procedencia, aplicación, histórico y contexto de usos afectados, sin sustituir pasado por condiciones actuales. | N06 — ¿Es suficiente el contexto de actualización de condiciones? |
| N06 | Sistema · Decision Node | ¿Es suficiente el contexto de actualización de condiciones? | Comprueba convocatoria y Titulo inequívocos e información anterior y referencias esenciales suficientes para interpretar cambios, sin reparar identidad ambigua o inventar datos. | [sí] N07 — Precisar propuesta, fuente y aplicación del cambio; [no] N26 — Reunir impedimentos de actualización de condiciones |
| N07 | Gestor · Action | Precisar propuesta, fuente y aplicación del cambio | Precisa condiciones anteriores y propuestas, fuente y naturaleza del cambio o rectificación, fundamento y aplicación como conjunto acotado sin decidir condiciones oficiales nuevas. | N08 — Valorar condiciones, procedencia, aplicación y efectos |
| N08 | Sistema · Action | Valorar condiciones, procedencia, aplicación y efectos | Valora correspondencia y sustento de contenido, fuente y naturaleza, aplicación temporal y coherencia conjunta, identificando revisiones ajenas sin ejecutarlas. | N09 — ¿Es admisible la propuesta de actualización de condiciones? |
| N09 | Sistema · Decision Node | ¿Es admisible la propuesta de actualización de condiciones? | Comprueba propuesta sustentada y permitida para misma convocatoria y Titulo; fuente, aplicación o componente esencial incompatible o desconocido impide sin aplicar sólo partes aceptables. | [sí] N10 — ¿Ya están conservadas condiciones y aplicación equivalentes?; [no] N26 — Reunir impedimentos de actualización de condiciones |
| N10 | Sistema · Decision Node | ¿Ya están conservadas condiciones y aplicación equivalentes? | Comprueba misma convocatoria, conjunto, fuente y fundamento, aplicación y alcance realmente conservados; igual valor o antecedente incompleto no acredita equivalencia completa. | [sí] N11 — Conservar trazabilidad de condiciones equivalentes; [no] N12 — Presentar propuesta, aplicación y efectos del cambio |
| N11 | Sistema · Action | Conservar trazabilidad de condiciones equivalentes | Conserva solicitud y equivalencia completas sin duplicación, reactivación de antecedentes o actualización ficticia. | N20 — Reunir actualización o condiciones equivalentes |
| N12 | Sistema · Action | Presentar propuesta, aplicación y efectos del cambio | Presenta diferencias, fuente y naturaleza, fundamento, aplicación y efectos pertinentes sin afirmar actualización o revisiones ajenas ya realizadas. | N13 — Confirmar o no confirmar la actualización propuesta |
| N13 | Gestor · Action | Confirmar o no confirmar la actualización propuesta | Confirma o no confirma propuesta concreta de actualización interna y alcance presentados, sin eludir fuentes, decidir condiciones oficiales o ampliar silenciosamente el cambio. | N14 — ¿Se confirma la propuesta de actualización de condiciones? |
| N14 | Gestor · Decision Node | ¿Se confirma la propuesta de actualización de condiciones? | Distingue confirmación voluntaria de no confirmación previa, sin confundir esta última con fallo, impedimento o reversión de cambios aplicados. | [sí] N15 — Revalidar convocatoria, fuentes y propuesta antes de aplicar; [no] N24 — Conservar no confirmación de actualización propuesta |
| N15 | Sistema · Action | Revalidar convocatoria, fuentes y propuesta antes de aplicar | Antes de aplicar, comprueba identidad y Titulo, condiciones anteriores, propuesta confirmada, fuentes, aplicación, reglas, autorización y alcance actuales sin sobrescribir cambios intervenidos. | N16 — ¿Sigue siendo admisible la actualización confirmada? |
| N16 | Sistema · Decision Node | ¿Sigue siendo admisible la actualización confirmada? | Comprueba continuidad del conjunto confirmado; cambio esencial, aparición de equivalente o indeterminación impide aplicar propuesta anterior sin duplicar, ampliar o sobrescribir. | [sí] N17 — Actualizar condiciones según aplicación sustentada; [no] N26 — Reunir impedimentos de actualización de condiciones |
| N17 | Sistema · Action | Actualizar condiciones según aplicación sustentada | Actualiza sólo representación interna confirmada y todavía admisible, conservando identidad y aplicación documentada sin modificar publicación oficial o afirmar efectos futuros realizados. | N18 — Conservar condiciones resultantes, fuentes y aplicación |
| N18 | Sistema · Action | Conservar condiciones resultantes, fuentes y aplicación | Conserva condiciones, procedencia y naturaleza, fundamento, aplicación, alcance y revisiones ajenas identificadas, diferenciando propuesta, actualización y conservación efectiva. | N19 — Preservar condiciones e información histórica anteriores |
| N19 | Sistema · Action | Preservar condiciones e información histórica anteriores | Preserva información anterior y lo que sustentó actuaciones previas independientemente de Auditoria, sin borrar errores o reescribir participaciones, lugares efectivos y Resultados. | N20 — Reunir actualización o condiciones equivalentes |
| N20 | Sistema · Merge Node | Reunir actualización o condiciones equivalentes | Reúne actualización nueva o equivalencia completa como alternativas sin concurrencia antes de comprobar conservación exigible. | N21 — ¿Se ha conservado el alcance exigible de la actualización? |
| N21 | Sistema · Decision Node | ¿Se ha conservado el alcance exigible de la actualización? | Comprueba identidad conservada, condiciones y fuente, naturaleza, fundamento, aplicación, alcance e histórico o trazabilidad exigibles, distinguiendo completitud de parcialidad, fallo o indeterminación esenciales. | [sí] N22 — Comunicar condiciones, aplicación y alcance conservados; [no] N23 — Comunicar límites de conservación de la actualización |
| N22 | Sistema · Action | Comunicar condiciones, aplicación y alcance conservados | Comunica condiciones y aplicación realmente conservadas y efectos ajenos identificados sin afirmar modificación oficial, revisión individual realizada o efectos futuros consumados. | N29 — Fin |
| N23 | Sistema · Action | Comunicar límites de conservación de la actualización | Comunica alcance conocido y límites esenciales sin afirmar actualización completa, ausencia absoluta de efectos, rollback o reparación automática. | N29 — Fin |
| N24 | Sistema · Action | Conservar no confirmación de actualización propuesta | Conserva no confirmación voluntaria y trazabilidad exigible sin aplicar propuesta ni revertir información anterior válida. | N25 — Comunicar actualización propuesta no confirmada |
| N25 | Sistema · Action | Comunicar actualización propuesta no confirmada | Comunica propuesta no confirmada y contexto previo conservado, diferenciando ausencia de aplicación de fallo, impedimento o cancelación posterior. | N29 — Fin |
| N26 | Sistema · Merge Node | Reunir impedimentos de actualización de condiciones | Reúne falta de autorización, contexto insuficiente, propuesta inadmisible o pérdida de sustento tras confirmación como alternativas previas a aplicación. | N27 — Conservar motivo de actualización de condiciones impedida |
| N27 | Sistema · Action | Conservar motivo de actualización de condiciones impedida | Conserva motivo y trazabilidad permitidos sin emitir condiciones oficiales, crear sujetos, reparar identidades o aplicar propuesta impedida automáticamente. | N28 — Comunicar actualización de condiciones impedida |
| N28 | Sistema · Action | Comunicar actualización de condiciones impedida | Comunica impedimento y límites permitidos sin atribuir condiciones nuevas conservadas, cambios oficiales o revisiones ajenas no realizadas. | N29 — Fin |
| N29 | Sistema · Activity Final Node | Fin | Finaliza con condiciones y aplicación y alcance conservados, límites, propuesta no confirmada o actualización impedida sin extender resultado a otros objetivos. | Sin salida |

## 3. Decisiones y convergencias

Siete decisiones: autorización, suficiencia de contexto anterior, admisibilidad conjunta de contenido/fuente/aplicación, equivalencia completa, confirmación, continuidad antes de aplicar y conservación exigible. Confirmación en Gestor; valoración y conservación en Sistema. Identidad y Titulo conservados; fuente oficial posterior distinta de rectificación de incorporación interna.

Gestor contiene Inicio/solicitud/propuesta 1/2/7 y confirmación 13/14; Sistema restantes. Revalidación 15/16 antes de aplicación 17. Merge 20 recibe equivalente/nuevo desde 11/19; Merge 26 cuatro impedimentos desde 4/6/9/16. No confirmación 14 conduce a 24/25, distinta de impedimento/fallo. Cuatro comunicaciones 22/23/25/28 llegan a Fin 29. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sin Fork/Join, bucle, espera o interrupción. Aplicación futura documentada no representa espera ni efectos futuros realizados; identificar revisiones ajenas no las ejecuta.

## 4. Estado y correspondencia material

**Primera consolidación 2026-10-15:** CU-063, DA-062 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36); criterio 25 conforme por no confirmación voluntaria diferenciada de fallos. Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste de Use Case y Association en futura vista temática pendientes. DS evaluado sin nuevo identificador. Otros mantenimientos de convocatorias y ajustes de otros diagramas conservan fronteras y seguimiento independientes.


### 4.1. Revisión material y ajuste visual pendiente

**Revisión material 2026-10-15:** imagen DA-062 — Actualizar las condiciones publicadas de una convocatoria de Examen.jpg y fav(2).xmi de esta entrega. El contraste XMI completo no presenta diferencias: 29 nodos, dos particiones, 35 Control Flows, siete Decision Nodes, dos Merge Nodes y catorce guardas. Nombres internos, tipos, Documentation de diagrama/particiones/todos los nodos, pertenencias, extremos y guardas coinciden con fuente y guía. Flujos sin nombre, sin elementos adicionales o duplicados. No hay omisiones de Documentation, incluidos decisiones y Merge.

**Único ajuste pendiente, visual:** ampliar el ancho o alto de Action Conservar motivo de actualización de condiciones impedida, paso 27, partición Sistema, hasta mostrar el nombre completo. En la imagen aparece recortado con puntos suspensivos. Conservar nombre interno y Documentation, correctos en XMI. Mantener entrada desde Reunir impedimentos de actualización de condiciones y salida hacia Comunicar actualización de condiciones impedida, sin nombre ni guarda. No se requiere cambio funcional, textual o estructural.

Gestor contiene 1/2/7/13/14; Sistema restantes, por pertenencia real XMI y distribución visual. Revalidación 15/16 anterior a aplicación 17. Merge 20 recibe equivalente/nuevo desde 11/19 y Merge 26 cuatro impedimentos desde 4/6/9/16. No confirmación 14 conduce a 24/25, separada de impedimento y fallo. Cuatro comunicaciones 22/23/25/28 llegan a Fin 29. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sólo decisiones llevan salidas guardadas; recuperación hacia suficiencia sin guarda. Sin Fork/Join, bucle, espera o interrupción. Resto de distribución, nombres, guardas y recorridos legible; cruces diferenciados de convergencias mediante saltos y convergencias en los Merge documentados.

Se mantiene identidad de convocatoria/Titulo, fuente y naturaleza del cambio, aplicación sustentada, propuesta conjunta, equivalencia, confirmación/revalidación y conservación efectiva diferenciadas. Rectificación de incorporación interna distinta de publicación oficial posterior. Aplicación futura documentada no demuestra efectos futuros realizados; identificar revisiones ajenas no las ejecuta. No se modifica publicación oficial ni se reescriben automáticamente participaciones, lugares efectivos o Resultados. Histórico independiente de Auditoria y errores anteriores preservados con su significado.

Contraste estructural y textual XMI cerrado. Revisión material completa abierta únicamente hasta confirmar con imagen actualizada el nombre íntegro del paso 27. Si sólo cambia tamaño del nodo, basta imagen nueva; no se exige repetir exportación XMI ya conforme. Si se modifican nombres, Documentation, pertenencias o conexiones, recontrastar también XMI actualizado. Adjuntos recibidos sin modificación; sufijos automáticos no constituyen errores documentales.

CU, fuente DA y guía DA mantienen 0.1 En elaboración; pendientes revisión formal/global, fase En revisión y primera consolidación posteriores al cierre material. Guía CU con materialización futura independiente. DS evaluado sin nuevo identificador; este ajuste gráfico no añade colaboración temporal. Cierres anteriores, rutas CU-07/DA02 y otros ajustes terminológicos conservan seguimiento propio; contraste limitado a este DA, no al resto de diagramas de la exportación.


### 4.2. Ajuste visual confirmado y cierre material

**Ajuste visual confirmado y contraste material cerrado 2026-10-15:** imagen DA-062 — Actualizar las condiciones publicadas de una convocatoria de Examen(1).jpg de esta entrega. La Action Conservar motivo de actualización de condiciones impedida, paso 27, Sistema, muestra el nombre íntegro, sin puntos suspensivos. Distribución y recorridos visibles conservados. Queda resuelto el único pendiente de la revisión anterior.

Se conserva el contraste completo de fav(2).xmi de la entrega anterior: 29 nodos, dos particiones, 35 Control Flows, siete Decision Nodes, dos Merge Nodes y catorce guardas. Nombres internos, tipos, Documentation de diagrama/particiones/todos los nodos, pertenencias, extremos y guardas conformes con fuente/guía; flujos sin nombre, sin elementos adicionales o duplicados. La presente entrega sólo aporta imagen: no se afirma recepción de un nuevo XMI ni se repite exportación para acreditar un cambio de tamaño gráfico. La imagen confirma la corrección visual; la evidencia XMI previa sustenta estructura y textos internos.

Gestor contiene 1/2/7/13/14; Sistema restantes. Revalidación 15/16 antes de aplicación 17. Merge 20 recibe 11/19; Merge 26 cuatro impedimentos desde 4/6/9/16. No confirmación 14 conduce a 24/25, separada de fallo/impedimento. Cuatro comunicaciones 22/23/25/28 llegan a Fin 29. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sólo decisiones tienen salidas guardadas; recuperación hacia suficiencia sin guarda. Sin Fork/Join, bucle, espera o interrupción. Nombres completos visibles, guardas y recorridos legibles; cruces diferenciados de convergencias mediante saltos y convergencias en los Merge documentados.

Se mantiene identidad de convocatoria/Titulo, fuente y naturaleza del cambio, aplicación sustentada, propuesta conjunta, equivalencia, confirmación/revalidación y conservación efectiva diferenciadas. Rectificación interna distinta de publicación oficial posterior; aplicación futura documentada no demuestra efectos futuros realizados. Efectos ajenos identificados sin ejecutar automáticamente revisiones de participaciones, lugares efectivos o Resultados. Publicación oficial e histórico funcional conservan sus responsabilidades; errores anteriores preservados con su significado independientemente de Auditoria.

Sin correcciones pendientes en Visual Paradigm para este DA. CU, fuente DA y guía DA permanecen 0.1 En elaboración; pendientes revisión formal/global, fase En revisión persistida y primera consolidación. Guía CU con materialización futura independiente. DS evaluado sin nuevo identificador. Cierres anteriores, rutas CU-07/DA02 y otros ajustes terminológicos conservan seguimiento propio. Este cierre sustituye el pendiente visual de §26.173 y no extiende conformidad a otros diagramas de la exportación. Adjuntos conservados sin modificación; sufijos automáticos no constituyen errores documentales.


**Cierre formal 2026-10-15:** fase En revisión completada; 1.0 Consolidado. Registros anteriores reflejan etapas previas sustituidas por este cierre.


## 5. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-15 según CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §§14.4/14.5, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. Fase 0.1 En revisión persistida antes de primera consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuentes/guías/modelo, referencias, enlaces/rutas, dependencias, terminología, ejemplos, fechas, estados, trazabilidad y pendientes. Criterios literales con evidencia individual; revisión documental distinta de materialización futura del CU.

RF-EVA-005/RN-EVA-007 y DOM-003 §§8.24/8.26/8.27 fundamentan conservar/aplicar condiciones publicadas y sus modificaciones, ampliaciones o concreciones en periodos/Plazos y lugares. Se mantiene identidad de TituloConvocatoriaExamen y su Titulo, distinta de datos o publicación compartidos. CU concreta propuesta, confirmación/revalidación y controles ordinarios como decisión de cobertura, sin atribuir Actor expreso o procedimiento detallado a fuentes que no lo establecen ni inventar PRC específico. Diferenciar rectificación de incorporación interna de publicación oficial posterior es trazabilidad de significado/procedencia, sin potestad normativa del Gestor o proceso universal de rectificación.

Gestor canónico según CU-000 §9.5 bis bajo autorización efectiva RN-SEG-001 para convocatoria, actuación y alcance real, incluidas Empresas/contextos pertinentes. Identidad de acceso, papel funcional y autorización diferenciados. Acceder a publicación no autoriza modificar cualquier ámbito. Organismo, Titulo, Documento, lugar y convocatoria son sujetos/fuentes sin interacción directa externa representada. Sin Administrador, segundo aprobador, autoservicio o permisos universales entre Empresas inventados. Autorización/regla esencial desconocida impide sin política ficticia.

Una propuesta conjunta acotada sobre convocatoria existente inequívoca y Titulo conocido. Cambiar Fecha/Plazo/Documento/lugar/condición no crea por sí solo nueva identidad; nombre/año/URL iguales tampoco demuestran identidad. Convocatoria realmente distinta requiere registro CU-062. Publicación que afecta a varias se interpreta para la concreta, sin actualización masiva o fusión. No reasignar Titulo, reparar identidad ambigua, emitir publicación oficial o retirar/anular globalmente convocatoria mediante edición de condiciones.

Recuperar condiciones anteriores pertinentes suficientes para interpretar cambios, fuentes y aplicación, histórico y referencias de usos afectados, nueva publicación o rectificación sustentada. Precisar qué cambia, qué se conserva y por qué. Fuente debe sustentar contenido y aplicación: no atribuir al organismo cambio que sólo corrige transcripción ni fabricar oficialidad. Identidad, fuente, significado o aplicación esenciales indeterminados impiden. Propuesta de subconjunto conserva contexto restante y coherencia global. Omitir condición en publicación posterior no la retira automáticamente; retirada/sustitución concreta requiere sustento. Lista conceptual no exige todos los campos a toda convocatoria y desconocimiento no equivale a ausencia conocida/no aplicabilidad. Componente esencial incompatible o indeterminado impide conjunto sin aplicación parcial automática.

Temporalidad conserva naturaleza, precisión y fundamento pertinentes de Fecha publicada, actuación interna, periodo/Plazo y alcance/momento de aplicación. Publicación posterior no es automáticamente aplicable desde su registro ni durante todo el pasado; tampoco se prohíbe aplicación histórica legítima con regla universal sólo futura. Fuente/reglas determinan aplicación y falta de sustento esencial impide. Representación interna puede actualizarse ahora con aplicación futura documentada, sin adelantar efecto normativo/administrativo, afirmar futuro consumado o introducir espera/agenda automática. Varios periodos/Plazos o ampliación no inscriben Alumnos. Plazo pasado no invalida por sí solo actualización histórica legítima ni demuestra apertura actual.

Rectificación de transcripción conserva diferencia entre dato incorporado y contenido oficial: no presenta error como condición que antes fuera oficialmente distinta. Preservar qué información se conservó y qué sustentó actuaciones anteriores, sin borrar errores o aparentar que siempre estuvo corregida. No atributos, doble temporalidad técnica, instante exacto, zona horaria o copia/versionado íntegros universales impuestos. Fecha/fuente actuales no reescriben significado pasado. RN-AUD-001/002 exige histórico funcional independiente de activación de Auditoria; RN-AUD-003 aporta trazabilidad de acciones relevantes mediante valores/referencias suficientes.

Lugares publicados/concretados conservan significado, fuente y aplicación. No sustituir lugar asignado/efectivo de AlumnoActaConvocatoria o previsto de Acta ni confundir Centro y LugarExamen. Cambio publicado no mueve participantes, reservas, recursos o actividad automáticamente. Cero referencias no demuestra inexistencia de lugar exigible; lugar esencial no identificado requiere objetivo responsable sin alta ficticia. DOM-003 §8.27 reserva denominación/representación de relación con contenido propio para necesidad consolidada, sin nueva clase por comodidad.

Tipo conserva descripción general, significado, rama/anclaje, agrupadores/hojas y otras opciones admitidas según RF-CFG-005/RN-CFG-009. Extensiones compatibles por catálogo/reglas sin código por opción; etiquetas entre ramas con identidad contextual sin duplicar opción del mismo ámbito. No lista cerrada universal de Estados/Plazos, profundidad fija, Tipo paralelo o capacidad nueva por etiqueta. Nodo disponible no demuestra admisibilidad universal. No administración de catálogo dentro del objetivo.

Efectos sobre previsiones de Acta, participaciones, condiciones individuales, plazos, lugares, comunicaciones o Resultados se identifican sin acreditar revisión ejecutada. No modificar automáticamente CU-061/previsión, AlumnoActaConvocatoria, inscripción/admisión/presentación, lugar efectivo, Resultados o situación académica desde condiciones actuales. Revisión legítima posterior conserva fuente, aplicación y objetivo responsable; no prohibir toda evolución ni sobrescribir histórico silenciosamente. CU-037/038 mantiene revisión/actualización de Notificacion pendiente: actualizar origen no las ejecuta automáticamente. No nuevas convocatorias, reasignaciones, recálculos o cobros por cerrar esta actuación. Identificar efectos ajenos no prueba interacción temporal con otros participantes.

Equivalencia completa exige misma convocatoria/Titulo, conjunto, fuente/fundamento, aplicación y alcance realmente conservados. Igual valor o etiqueta con nueva aplicación/procedencia relevante puede requerir actuación. Ante equivalente completo actual, conservar trazabilidad sin duplicación o cambio ficticio; antecedente retirado/incompleto/desconocido no se reactiva o repara para aparentar equivalencia. Propuesta nueva admisible presentada con diferencias, fuente/naturaleza, fundamento, aplicación y efectos. Confirmación del Gestor justificada por sustitución/concreción de información conservada, no por facultad para cambiar condiciones oficiales. No confirmación voluntaria previa distinta de fallo/impedimento o cancelación/reversión posterior. Confirmar no subsana incompatibilidad o falta de fuente/aplicación.

Revalidar identidad/Titulo, condiciones anteriores, propuesta confirmada, fuentes, aplicación, reglas, autorización y alcance antes de aplicar. Cambio esencial, aparición de equivalente o indeterminación impide propuesta anterior sin sobrescribir, duplicar o ampliar silenciosamente. Otra propuesta requiere valoración/confirmación propias; sin bucle, espera, bloqueo, transacción, rollback, aprobador adicional o reintento técnico impuestos. Aplicar sólo actualización interna confirmada y todavía admisible con identidad y aplicación documentada. Propuesta, confirmación, actualización y conservación efectiva diferenciadas. Conservar condiciones resultantes, fuente/naturaleza, fundamento, aplicación, alcance e histórico/trazabilidad exigibles.

Parcialidad/fallo/indeterminación esencial no acredita completitud, ausencia absoluta de efectos o reversión; comunicar límites no satisface obligación esencial ausente. Conservar lo válido conocido e identificar otra actuación sin ejecutarla. Incidencia de comunicación no borra actualización válida. Histórico preserva condiciones e información que sustentaron actuaciones previas. Registro CU-062, preparación CU-009, previsión CU-061, participación CU-016, Resultados/revisiones CU-017/018 y comunicaciones conservan sus objetivos. Compartir contexto no crea include/extend, Actor o potestad administrativa. Fuera cambio de identidad/Titulo, emisión/anulación global, Normativa, alta de lugares, hechos individuales, tasas/cobros, reprogramación, permisos/políticas ausentes y persistencia. Cierres anteriores y estados de fuentes conservados.

DA-062 y guía mantienen 29 pasos y 35 conexiones al existir extremos, con nombres completos y códigos sólo auxiliares fuera de textos UML; Documentation junto a diagrama, particiones y cada nodo, incluidas decisiones y Merge. Siete decisiones, dos Merge y cuatro comunicaciones terminales. No confirmación voluntaria diferenciada de fallo: criterio DA 25 conforme. Sin concurrencia de ejecución, interrupciones o notas UML: criterios 17/26/36 no aplicables. XMI inicial completo conforme; única incidencia visual de nombre recortado del paso 27 corregida con imagen nueva. No se exige exportación XMI nueva por cambio de tamaño ni se afirma haberla recibido. Revisión visual y estructural independientes; antecedentes conservados sin cambiar texto funcional para acomodar herramienta.

DS reevaluado según DS-000 §§5/6.1: contexto, propuesta/decisión, revalidación y conservación suficientemente ordenados en DA, sin colaboración temporal adicional suficientemente definida que aporte claridad ahora. No inventar portal, agenda, proveedor o servicio para lifelines; ausencia de sistema externo no excluye DS. Reevaluar ante mensajes relevantes entre responsabilidades. Sin nuevo identificador. Guía CU revisada documentalmente: Gestor, Use Case, Association y Documentation coincidentes; materialización/contraste futuros en vista temática útil pendientes sin acreditarlos. No UCD individual aislado.

Rutas verificadas: CU-07-examenes, DA 02-gestion-academica y guías por tipo. Índices/panel coordinados: 62 DA en diez grupos, veintidós en gestión académica. Carpetas existentes, sin renumeración o movimientos de paquetes/modelos UML. Terminología vigente preservada; textos UML sin códigos internos. Conformidad material limitada a este DA, sin acreditar otros diagramas de la exportación o ajustes terminológicos independientes. Sin agrupamientos, clases, datos o implementación y ningún pendiente esencial que impida comprender el objetivo delimitado. Evolución posterior conserva identidad, trazabilidad y responsabilidad documental.

Contraste material cerrado 2026-10-15 con imagen DA-062 — Actualizar las condiciones publicadas de una convocatoria de Examen(1).jpg y fav(2).xmi de la entrega anterior: 29 nodos, dos particiones, 35 Control Flows, siete decisiones, dos Merge y catorce guardas. Nombres internos, tipos, Documentation de diagrama/particiones/todos los nodos, pertenencias, extremos y guardas conformes desde el primer XMI. Imagen nueva confirma nombre del paso 27 íntegro y recorridos conservados; no se afirma recepción de XMI nuevo. Gestor contiene 1/2/7/13/14; Sistema restantes. Revalidación 15/16 antes de aplicación 17; Merge 20 recibe 11/19 y Merge 26 cuatro impedimentos desde 4/6/9/16. No confirmación 14 lleva a 24/25; cuatro comunicaciones 22/23/25/28 llegan a Fin 29. Cada Action una entrada, Inicio ninguna y Fin sin salida. Sólo decisiones tienen guardas; recuperación hacia suficiencia sin guarda. Flujos sin nombre, sin diferencias, duplicados o elementos adicionales. Nombres íntegros y recorridos legibles con cruces diferenciados de convergencias mediante saltos. Sin Fork/Join, bucle, espera o interrupción. Sin correcciones materiales pendientes en Visual Paradigm para este DA.

Este cierre sustituye estados y pendientes anteriores de la unidad; ajuste visual y corrección permanecen como antecedentes. Sin nuevas correcciones o reconstrucción del diagrama.

Evaluados **43 criterios: 40 conformes y tres no aplicables**.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Propuesta conjunta, fuente/naturaleza, aplicación y efectos, confirmación/revalidación y conservación justifican DA. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 identifica CU-063 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | CU-063 §7 identifica RF-EVA-005/RN-EVA-007/DOM directas y fuentes contextuales/fronteras. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | Fuentes vigentes contrastadas; ninguna construcción histórica importada automáticamente. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Nivel coherente con mantenimiento conceptual de convocatoria, sin persistencia o doble temporalidad técnica impuestas. |
| 7 | las actividades tienen un significado claro; | Conforme | Acciones distinguen contexto, propuesta, valoración, decisión, aplicación y conservación. |
| 8 | la granularidad resulta coherente; | Conforme | 29 nodos; sin acción por campo o periodo y sin actualización universal de Examen. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | Documentation de todos los nodos, decisiones y Merge completa en fav(2).xmi. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía proporciona Documentation exacta junto a cada elemento al crearlo. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Siete decisiones: autorización, suficiencia, admisibilidad conjunta, equivalencia, confirmación, continuidad y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU-063 §2 concreta controles desde RF-EVA-005/RN-EVA-007/DOM-003 §§8.24/8.26/8.27 y SEG/AUD. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | Catorce guardas sí/no conformes; recuperación hacia suficiencia sin guarda. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | Nombres y Documentation comprensibles sin códigos auxiliares. |
| 15 | las alternativas relevantes están representadas; | Conforme | Nuevo/equivalente, no confirmación, impedimento y conservación limitada representados. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | Merge 20 recibe 11/19; Merge 26 cuatro impedimentos desde 4/6/9/16. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin Fork/Join: no concurrencia definida que evaluar. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Merge como convergencias alternativas sin sincronización. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | Periodos y efectos sobre varios contextos no anticipan concurrencia de ejecución o mecanismos técnicos. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | Gestor contiene 1/2/7/13/14; Sistema restantes, conforme en XMI y distribución visual. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Particiones conceptuales no imponen clases o servicios. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Gestor canónico reutilizado en guía; sin Actor específico de actualización. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | Convocatoria, Titulo, Documento, lugar y organismo sujetos/fuentes, sin servicios o clases inventados. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Falta de autorización, contexto insuficiente, propuesta inadmisible o cambio previo representados. |
| 25 | las cancelaciones se diferencian de los fallos; | Conforme | No confirmación 14→24/25 distinta de fallo/impedimento y sin revertir información anterior válida. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | Sin interrupción definida; cuatro comunicaciones llegan a Fin ordinario. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Cuatro resultados derivados de admisibilidad, confirmación/revalidación y conservación comprobada. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Confirmación/actualización no acredita conservación completa o revisión ajena realizada. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | Propuesta, confirmación, actualización interna y condiciones/aplicación realmente conservadas diferenciadas. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Fallo de conservación/comunicación no borra lo válido ni reinterpreta histórico. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin agenda, espera por vigencia, bloqueo, atributos o rollback impuestos. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | CU/RF/RN/DOM trazables; DS evaluado y sin PRC específico inventado. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | 29 pasos con Documentation junto al elemento y 35 conexiones con nombres completos de extremos. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Guía progresiva por contexto/propuesta, decisión/revalidación y conservación/convergencias. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen corregida legible, paso 27 con nombre íntegro y recorridos conservados; cruces diferenciados de convergencias. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | Sin notas UML que evaluar. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | fav(2).xmi confirma nombres, tipos, textos, pertenencias, extremos y guardas sin diferencias. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Imagen nueva confirma sólo ajuste gráfico; revisión visual independiente del XMI previo conforme. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente/modelo coinciden: 29 nodos, dos particiones y 35 flujos. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen/XMI iniciales y segunda imagen trazados en fuente §§4.1/4.2 y guía §§3.1/3.2. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Aclara naturaleza/aplicación y conservación sin confundir publicación oficial, transcripción y efectos individuales. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-062 estable en 02-gestion-academica, con identidad y nombre propios. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA/inventario coordinados: 62 DA en diez grupos, veintidós en gestión académica. |

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
