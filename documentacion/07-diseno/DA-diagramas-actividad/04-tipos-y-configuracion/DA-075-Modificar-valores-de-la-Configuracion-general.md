# DA-075 — Modificar valores de la Configuracion general

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-075 — Modificar valores de la Configuracion general.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-075 — Modificar valores de la Configuracion general |
| **Identificador** | DA-075 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-19 |
| **Última revisión** | 2026-10-20 |
| **Descripción** | Representa el mantenimiento de valores de la Configuracion general existente, separando autorización, suficiencia, propuesta conjunta, compatibilidad, alcance directo y por fallback, efectos admisibles, equivalencia, confirmación, revalidación y conservación, sin modificar perfiles específicos, nodos comunes o hechos históricos. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · DOM-004 · CU-022 · CU-023 · CU-052 · CU-053 · CU-054 · CU-076 · DA-075 |
| **Dependencias** | RF-CFG-001/002/004/005/006/009 · RN-CFG-001/002/007/008/009/010/015 · RN-ORG-004 · RN-SEG-001/002 · RN-AUD-001/002/003 · DOM-003 §§7.10–7.12/12.1–12.3/12.5.2/12.5.7 · DOM-004 §§10.5–10.6/14/15 |
| **Palabras clave** | Configuracion general, valores por defecto, alcance compartido, fallback, origen, propuesta conjunta, histórico |

---

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Correspondencia y estado](#4-correspondencia-y-estado)
  - [4.1. Revisión material y conexiones terminales pendientes](#41-revisión-material-y-conexiones-terminales-pendientes)
  - [4.2. Cierre material tras completar conexiones](#42-cierre-material-tras-completar-conexiones)
- [5. Revisión formal y global y primera consolidación](#5-revisión-formal-y-global-y-primera-consolidación)

---

## 1. Alcance y particiones

Nivel funcional o conceptual derivado de [CU-076](../../../05-casos-uso/CU-09-tipos-configuracion/CU-076-Modificar-valores-de-la-Configuracion-general.md).

**Documentation exacta del diagrama:**

> Representa el mantenimiento de valores de la Configuracion general existente, separando autorización, suficiencia, propuesta conjunta, compatibilidad, alcance directo y por fallback, efectos admisibles, equivalencia, confirmación, revalidación y conservación, sin modificar perfiles específicos, nodos comunes o hechos históricos.

**Partición Administrador del Sistema — Documentation exacta:**

> Representa a quien solicita y precisa el cambio de valores generales, confirma o no confirma la propuesta y su alcance real y recibe el resultado bajo autorización administrativa específica.

**Partición Sistema — Documentation exacta:**

> Representa identificación de la general existente, recuperación de reglas y referencias, valoración conjunta, identificación del alcance directo y por fallback, resolución de efectos, revalidación, aplicación permitida y conservación de valores e histórico.

## 2. Nodos y recorrido canónico

Referencias auxiliares fuera de nombres y Documentation UML.

| Referencia | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Administrador del Sistema · Initial Node | Inicio | Inicia una actuación administrativa de mantenimiento de valores de la Configuracion general existente bajo contexto verificable. | N02 — Solicitar modificación de valores generales |
| N02 | Administrador del Sistema · Action | Solicitar modificación de valores generales | Solicita un cambio acotado de valores funcionales de la Configuracion general, sin crear perfiles, modificar asignaciones o administrar nodos de Tipo. | N03 — Identificar Configuracion general y ámbito solicitado |
| N03 | Sistema · Action | Identificar Configuracion general y ámbito solicitado | Identifica inequívocamente la Configuracion general existente de código 1 y el ámbito funcional solicitado; una ausencia o identidad ambigua no autoriza crear otra general. | N04 — ¿Está autorizada la actuación sobre valores generales? |
| N04 | Sistema · Decision Node | ¿Está autorizada la actuación sobre valores generales? | Comprueba autorización administrativa específica para iniciar el mantenimiento solicitado; la identidad administrativa no concede permiso universal ni acredita todavía el alcance real de la propuesta. | [sí] N05 — Recuperar valores, reglas y referencias generales; [no] N29 — Reunir impedimentos del cambio general |
| N05 | Sistema · Action | Recuperar valores, reglas y referencias generales | Recupera contenido general vigente, significado y condiciones de variación de los valores, referencias y obligaciones pertinentes y contexto necesario para resolver sus efectos, sin convertir toda propiedad en configurable. | N06 — ¿Es suficiente el contexto de los valores generales? |
| N06 | Sistema · Decision Node | ¿Es suficiente el contexto de los valores generales? | Comprueba existencia de la general y suficiencia esencial de contenido, significado, reglas y referencias para valorar la propuesta. Una falta esencial impide aplicar sin inventar valores o políticas. | [sí] N07 — Precisar propuesta conjunta de valores generales; [no] N29 — Reunir impedimentos del cambio general |
| N07 | Administrador del Sistema · Action | Precisar propuesta conjunta de valores generales | Precisa los valores permitidos que propone introducir, modificar o retirar, su uso, fundamento y alcance pretendido, sin editar libremente cualquier propiedad o exigir cambios en todos los ámbitos. | N08 — Valorar compatibilidad de los valores propuestos |
| N08 | Sistema · Action | Valorar compatibilidad de los valores propuestos | Valora conjuntamente significado, referencias y condiciones de variación. Si interviene selección de Tipo comprueba anclaje, función contextual, modo, pertenencia y opciones; si interviene habilitación exige admisión expresa del ámbito. Si interviene Rol por defecto exige existencia, aptitud y preservación de su garantía sin migración masiva o permisos directos. | N09 — ¿Es compatible la propuesta con las reglas de los valores? |
| N09 | Sistema · Decision Node | ¿Es compatible la propuesta con las reglas de los valores? | Comprueba que todos los componentes esenciales de la propuesta son permitidos y coherentes, sin reducir obligaciones, habilitar opciones inválidas o aplicar sólo partes aceptables de un conjunto incompatible. | [sí] N10 — Identificar alcance directo y por fallback; [no] N29 — Reunir impedimentos del cambio general |
| N10 | Sistema · Action | Identificar alcance directo y por fallback | Identifica Empresas que usan directamente la general y perfiles específicos que consultan valores ausentes, con sus usos y dependencias pertinentes. Un valor expreso puede evitar ese efecto concreto sin aislar el perfil de otras dependencias de la propuesta; alcance esencial desconocido no se presenta como completo. | N11 — Resolver efectos conjuntos de los valores generales |
| N11 | Sistema · Action | Resolver efectos conjuntos de los valores generales | Valora el efecto conjunto sobre los usos identificados y la autorización del alcance real, conservando precedencia de valores expresos válidos de perfiles específicos y general para ausentes. Falso o cero válidos no son ausencia; la general no tiene una general superior. Retirada no inventa sustituto y referencias por defecto no crean hechos o asignaciones efectivas. | N12 — ¿Son admisibles los efectos y el alcance general? |
| N12 | Sistema · Decision Node | ¿Son admisibles los efectos y el alcance general? | Comprueba efectos conjuntos sustentados, alcance real autorizado y garantías de los usos afectados; una ausencia esencial, dependencia incompatible o garantía no preservable impide aplicar sin presentar el cambio común como exclusivo de una Empresa. | [sí] N13 — ¿Ya están conservados los valores generales equivalentes?; [no] N29 — Reunir impedimentos del cambio general |
| N13 | Sistema · Decision Node | ¿Ya están conservados los valores generales equivalentes? | Compara contenido, presencia o ausencia, significado, referencias, reglas, fundamento y alcance pertinentes. Igual etiqueta o valor efectivo observado en una Empresa no prueba equivalencia completa. | [sí] N14 — Conservar trazabilidad de valores generales equivalentes; [no] N15 — Presentar propuesta y efectos de los valores generales |
| N14 | Sistema · Action | Conservar trazabilidad de valores generales equivalentes | Conserva solicitud y referencia anterior completa verificada como equivalente, con fundamento y alcance pertinentes, sin modificación ficticia o duplicación indiscriminada de valores. | N23 — Reunir valores generales modificados o equivalentes |
| N15 | Sistema · Action | Presentar propuesta y efectos de los valores generales | Presenta referencia y propuesta conjunta, diferencias, efectos conocidos y alcance directo y por fallback para confirmar ese cambio concreto, sin aplicarlo ni afirmar materialización automática de valores por defecto. | N16 — Confirmar o no confirmar cambio de valores generales |
| N16 | Administrador del Sistema · Action | Confirmar o no confirmar cambio de valores generales | Expresa confirmación o no confirmación de la propuesta y alcance presentados; la respuesta no aplica valores ni elude obligaciones, política o autorización. | N17 — ¿Se confirma la propuesta de valores generales? |
| N17 | Administrador del Sistema · Decision Node | ¿Se confirma la propuesta de valores generales? | Distingue confirmación explícita de la propuesta concreta de no confirmación durante la actuación actual, sin espera indefinida ni aprobación de otro Actor inventado. | [sí] N18 — Revalidar valores generales y alcance confirmado; [no] N27 — Conservar no confirmación del cambio general |
| N18 | Sistema · Action | Revalidar valores generales y alcance confirmado | Tras confirmar y antes de aplicar, revalida general, contenido y referencias, reglas, asignaciones y valores específicos pertinentes, efectos y autorización del alcance real. Un cambio relevante impide aplicar lo confirmado sin sustituir la propuesta o sobrescribir cambios intervenidos. | N19 — ¿Sigue siendo admisible el cambio confirmado? |
| N19 | Sistema · Decision Node | ¿Sigue siendo admisible el cambio confirmado? | Comprueba continuidad del sustento y alcance de la propuesta confirmada; cambio relevante o indeterminación esencial impide esa aplicación sin ampliarla silenciosamente. | [sí] N20 — Aplicar conjunto permitido de valores generales; [no] N29 — Reunir impedimentos del cambio general |
| N20 | Sistema · Action | Aplicar conjunto permitido de valores generales | Aplica únicamente el conjunto confirmado y aún admisible en la general existente, sin alterar perfiles específicos, asignaciones de Empresa, nodos comunes o relaciones funcionales efectivas. | N21 — Conservar valores generales y fundamento del cambio |
| N21 | Sistema · Action | Conservar valores generales y fundamento del cambio | Conserva contenido resultante, presencia o ausencia, referencias, origen, fundamento y alcance pertinentes, sin confundir propuesta, aplicación y conservación completa. | N22 — Conservar significado histórico de los valores generales |
| N22 | Sistema · Action | Conservar significado histórico de los valores generales | Conserva valores o referencias necesarios para interpretar hechos anteriores y condiciones del cambio, independientes de Auditoria y de la resolución actual, sin reescribir asignaciones históricas o exigir copia íntegra de perfiles. | N23 — Reunir valores generales modificados o equivalentes |
| N23 | Sistema · Merge Node | Reunir valores generales modificados o equivalentes | Reúne como alternativas sin concurrencia la situación modificada y la equivalente antes de comprobar su conservación exigible. | N24 — ¿Se ha conservado el alcance general exigible? |
| N24 | Sistema · Decision Node | ¿Se ha conservado el alcance general exigible? | Comprueba conservación de contenido o equivalencia, referencias, fundamento, alcance e histórico o trazabilidad exigibles; parcialidad, fallo o indeterminación esenciales no acreditan un cambio completo. | [sí] N25 — Comunicar valores generales y alcance conservados; [no] N26 — Comunicar límites de conservación de valores generales |
| N25 | Sistema · Action | Comunicar valores generales y alcance conservados | Comunica contenido modificado o equivalente y alcance realmente conservados, sin afirmar cambio de perfil de las Empresas, materialización automática de referencias o concesión de permisos. | N32 — Fin |
| N26 | Sistema · Action | Comunicar límites de conservación de valores generales | Comunica alcance conocido y límites esenciales sin afirmar completitud, ausencia absoluta de efectos, rollback o reparación automática. | N32 — Fin |
| N27 | Sistema · Action | Conservar no confirmación del cambio general | Conserva respuesta y trazabilidad permitidas de no confirmación sin ejecutar esa propuesta, borrar contenido previo o tratarla como reversión de un cambio aplicado. | N28 — Comunicar cambio general no confirmado |
| N28 | Sistema · Action | Comunicar cambio general no confirmado | Comunica que la propuesta no se confirmó y no se ejecuta en esta actuación, diferenciando esa respuesta de un impedimento o fallo de conservación. | N32 — Fin |
| N29 | Sistema · Merge Node | Reunir impedimentos del cambio general | Reúne falta de autorización o contexto esencial, incompatibilidad de valores, efectos o alcance inadmisibles y pérdida de sustento tras confirmar como alternativas previas a aplicación. | N30 — Conservar motivo del cambio general impedido |
| N30 | Sistema · Action | Conservar motivo del cambio general impedido | Conserva motivo y trazabilidad permitidos sin aplicar la propuesta, crear otra general o reparar de forma ficticia valores, referencias o garantías desconocidos. | N31 — Comunicar cambio general impedido |
| N31 | Sistema · Action | Comunicar cambio general impedido | Comunica impedimento y límites permitidos sin atribuir cambios no comprobados o efectos exclusivamente empresariales a un origen compartido. | N32 — Fin |
| N32 | Sistema · Activity Final Node | Fin | Finaliza con valores generales y alcance conservados, límites de conservación, propuesta no confirmada o cambio impedido, sin extender el resultado a otros objetivos. | Sin salida |

## 3. Decisiones y convergencias

Ocho decisiones: autorización N04, suficiencia N06, compatibilidad N09, efectos/alcance N12, equivalencia N13, confirmación N17, continuidad de admisibilidad N19 y conservación N24. N10 identifica alcance directo y por fallback; N11 resuelve sus efectos conjuntos; no hay bifurcación única general/específica porque una misma propuesta puede afectar simultáneamente a ambos usos.

Administrador del Sistema contiene N01/N02/N07/N16/N17. Sistema contiene el resto; N15 presenta, N18/N19 revalidan y N20 aplica. N23 reúne alternativas N14/N22; N29 recibe impedimentos desde N04/N06/N09/N12/N19. No confirmación sigue N27/N28. N25/N26/N28/N31 llegan al mismo Fin N32. Cada Action tiene una entrada y una salida; Inicio ninguna entrada y Fin ninguna salida. Sin Fork/Join, bucle, concurrencia o espera futura.

32 nodos, dos particiones, 39 Control Flows y 16 guardas sí/no. Los flujos carecen de nombre. No se crean nodos por Empresa, propiedad, tipo de valor o familia del catálogo. La general es fuente de resolución, no Actor ni participante técnico nuevo.

## 4. Correspondencia y estado

**Primera consolidación 2026-10-20 (§26.266):** CU-076, DA-075 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida (§26.265), contraste material cerrado (§26.264) y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27/28/43). DA: 43 criterios, 40 conformes y tres no aplicables (17/26/36). Veinte criterios específicos y 17 aspectos de gobierno conformes. Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste en futura vista temática pendientes. DS evaluado sin nuevo identificador.


### 4.1. Revisión material y conexiones terminales pendientes

**Revisión material 2026-10-20 (§26.263):** leídas correctamente la imagen DA-075 — Modificar valores de la Configuracion general.jpg y fav(5).xmi. Confirmados 32 nodos, dos particiones, ocho decisiones, dos Merge y 16 guardas. Nombres, tipos, Documentation de diagrama, particiones y todos los nodos, pertenencias y los 36 flujos existentes con sus extremos/guardas coinciden con la fuente. Faltan tres de los 39 Control Flows previstos; no hay flujos adicionales o elementos funcionales duplicados.

| Paso de origen | Origen por nombre | Destino | Guarda |
| --- | --- | --- | --- |
| 26 | Comunicar límites de conservación de valores generales | Paso 32 — Fin | Sin guarda |
| 28 | Comunicar cambio general no confirmado | Paso 32 — Fin | Sin guarda |
| 31 | Comunicar cambio general impedido | Paso 32 — Fin | Sin guarda |

Crear los tres como Control Flow sin nombre y sin guarda hacia el Fin existente. Conservar el flujo desde Comunicar valores generales y alcance conservados (paso 25). No crear otro Fin, Merge, Fork o Join; son comunicaciones alternativas que alcanzan el mismo Activity Final Node. Las conexiones ya figuran en la fuente y el paso 32 de la guía: no se cambia el recorrido canónico para acomodar su omisión material.

N01/N02/N07/N16/N17 pertenecen realmente a Administrador del Sistema, además de estar dentro de su franja gráfica; presentación N15, revalidación N18/N19 y aplicación N20 pertenecen a Sistema. Alcance directo/por fallback N10 y efectos conjuntos N11 conservan orden. N23 reúne N14/N22; N29 reúne los cinco impedimentos N04/N06/N09/N12/N19. No confirmación N27/N28 correcta. Las otras tres comunicaciones carecen de salida por las conexiones omitidas.

Documentation del diagrama coincide al leer su representación HTML exportada por Visual Paradigm, aunque su atributo resumido documentation esté vacío; no se considera ausencia funcional ni se pide reescribir ese texto. Los restantes textos, incluidas particiones y los 32 nodos, coinciden con la fuente. La imagen permite leer nombres, guardas y recorridos y diferencia cruces de conexiones; no se identifican otros ajustes gráficos o de contenido necesarios.

Tras añadir las conexiones, deben existir 39 flujos y cuatro llegadas al Fin. Aportar imagen y XMI actualizados para contrastar los extremos nuevos y la conservación del resto del modelo. Contraste material todavía abierto; no se acredita cierre con la entrega actual. Fuentes y guías siguen 0.1 En elaboración. Pendientes revisión formal/global, fase En revisión y primera consolidación; futura materialización temática CU independiente. DS evaluado sin nuevo identificador.


### 4.2. Cierre material tras completar conexiones

**Cierre material 2026-10-20 (§26.264):** contrastados la imagen DA-075 — Modificar valores de la Configuracion general(1).jpg y fav(6).xmi. Confirmados 32 nodos, dos particiones, 39 Control Flows, ocho decisiones, dos Merge y 16 guardas. Nombres, tipos, Documentation de diagrama, ambas particiones y todos los nodos, pertenencias, extremos semánticos/gráficos y guardas coinciden con fuente y guía, sin diferencias pendientes.

Confirmados los Control Flows sin nombre ni guarda desde Comunicar límites de conservación de valores generales (26), Comunicar cambio general no confirmado (28) y Comunicar cambio general impedido (31) al Fin existente (32). Se conserva la conexión desde Comunicar valores generales y alcance conservados (25). Las cuatro comunicaciones alcanzan el mismo Activity Final Node; no se han añadido nodos o convergencias.

N01/N02/N07/N16/N17 pertenecen realmente a Administrador del Sistema; los otros 27 nodos a Sistema. N10 identifica alcance directo y por fallback y N11 resuelve efectos conjuntos. N15 presenta, N18/N19 revalidan y N20 aplica. Merge N23 recibe N14/N22; N29 recibe cinco impedimentos de N04/N06/N09/N12/N19. No confirmación N27/N28 diferenciada de impedimento. Acciones con una entrada y una salida, Inicio sin entrada y Fin sin salida. Sin Fork/Join, bucle o espera futura.

La Documentation del diagrama coincide en su representación HTML exportada; un atributo resumido vacío no se considera ausencia del texto. Imagen legible, nombres completos, guardas visibles, cruces diferenciados de conexiones y cuatro recorridos finales identificables. Sin otros ajustes materiales o gráficos necesarios. Los sufijos de los adjuntos no se consideran errores documentales.

Este cierre sustituye los pendientes materiales de la revisión anterior; se conserva su registro histórico. CU-076, DA-075 y guía DA permanecen 0.1 En elaboración. Pendientes revisión formal/global con fuentes vigentes, fase En revisión y primera consolidación. Guía CU con materialización/contraste en futura vista temática pendiente independiente. DS reevaluado sin nuevo identificador; las conexiones completan la finalización ya prevista, sin nueva colaboración temporal.


**Fase En revisión 2026-10-20 (§26.265):** 0.1 En revisión antes de primera consolidación conforme a ARQ-000 §21.18. Contraste material cerrado en §26.264; comienza revisión formal/global de coherencia, claridad, trazabilidad, referencias y compatibilidad con fuentes actuales. Registros anteriores conservan sus estados históricos; guía CU sigue En elaboración con materialización futura independiente.


## 5. Revisión formal y global y primera consolidación

**Primera consolidación 2026-10-20 (§26.266):** CU-076, DA-075 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida (§26.265), contraste material cerrado (§26.264) y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27/28/43). DA: 43 criterios, 40 conformes y tres no aplicables (17/26/36). Veinte criterios específicos y 17 aspectos de gobierno conformes. Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste en futura vista temática pendientes. DS evaluado sin nuevo identificador.

Fuentes, revisión específica de 20 criterios y 17 aspectos globales en CU-076 §10. Evaluados los 43 criterios literales de DA-000 §19 para esta unidad, con evidencia material actual de §4.2.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Alcance directo y por fallback, efectos conjuntos y resultados justifican diagrama. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 enlaza CU-076 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | Cabecera y CU §7 identifican RF/RN/DOM y marcos responsables. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | Fuentes actuales prevalecen sobre esquema histórico; sin traslado automático de diseño antiguo. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Sin representación física o clases técnicas; nivel coherente con análisis disponible. |
| 7 | las actividades tienen un significado claro; | Conforme | Acciones diferencian recuperar, proponer, valorar, identificar alcance, resolver, aplicar y conservar. |
| 8 | la granularidad resulta coherente; | Conforme | 32 nodos; N10 identifica alcance y N11 resuelve efectos sin nodo por perfil o parámetro. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | Los 32 nodos tienen Documentation exacta conforme en fav(6).xmi (§4.2). |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía proporciona Documentation junto a cada elemento al crearlo y comprobaciones inmediatas. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Ocho decisiones reales: autorización, suficiencia, compatibilidad, efectos, equivalencia, confirmación, continuidad y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU §2 y RF-CFG-001/002/004/005/006/009 justifican controles sin inventar facultades configurables. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | 16 guardas sí/no concordantes con decisiones y extremos en XMI. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | N01–N32 auxiliares fuera de nombres y Documentation; etiquetas funcionales comprensibles. |
| 15 | las alternativas relevantes están representadas; | Conforme | Novedad/equivalencia, no confirmación, impedimento y conservación limitada representados. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | N23 reúne N14/N22; N29 cinco impedimentos desde N04/N06/N09/N12/N19. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin Fork/Join o concurrencia definida que evaluar. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Merge reúne alternativas; cuatro comunicaciones llegan a Fin, sin Join ficticio. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | Sin concurrencia o técnica transaccional anticipadas. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | N01/N02/N07/N16/N17 realmente en Administrador del Sistema; demás en Sistema. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Particiones funcionales no imponen clases, servicios ni componentes. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Mismos elementos se reutilizan; guía exige reutilización de Actor y otras vistas. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | Sin Actor Empresa/Configuracion ni responsabilidades técnicas inventadas. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Falta esencial, incompatibilidad y pérdida de sustento van a N29; conservación limitada a N26. |
| 25 | las cancelaciones se diferencian de los fallos; | Conforme | No confirmación N27/N28 diferenciada de fallos e impedimentos; no reversión de cambio aplicado. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | No interrupción definida; finalización ordinaria desde cuatro comunicaciones. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | N25/N26/N28/N31 resultan de recorrido y conservación efectivamente comprobados. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Solicitud, propuesta y confirmación no equivalen a cambio completo. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | N05/N07/N13/N20/N24 distinguen referencia, propuesta, aplicación y situación conservada. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Límites comunicados no prueban rollback ni borran hechos válidos; información conocida se conserva. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin algoritmo físico, bloqueo, transacción, copia íntegra de perfiles o migración de Usuarios impuestos. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | CU §7 e inventario trazan fuentes; PRC no inventado y DS evaluado. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | Guía: tipo, nombre, partición, posición, Documentation y flujos con extremos/guardas junto al paso. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Construcción secuencial por bloques; revisión inicial y corrección final registradas. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen (1) legible, nombres completos, guardas visibles y cuatro llegadas a Fin, con cruces diferenciados. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | Sin notas UML que evaluar; comportamiento está en nodos y flujos. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | fav(6).xmi comprueba tipos, textos, pertenencias, extremos semánticos/gráficos y guardas. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Imagen (1) revisada junto al XMI; contraste no limitado a contadores. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente, guía y modelo coinciden tras completar tres conexiones omitidas; §4.2. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen inicial/fav(5).xmi y corregida/fav(6).xmi identificados en §§4.1–4.2. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Aclara alcance y resolución de efectos como acciones sucesivas, además de confirmación y resultados. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-075 estable y localizable en 04-tipos-y-configuracion; distinto identificador CU. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario reflejan Consolidado; 75 DA en diez grupos, seis en tipos/configuración. |

Fuente y guía 1.0 Consolidados; 32 nodos, dos particiones, 39 Control Flows, ocho decisiones, dos Merge y 16 guardas. Sin correcciones materiales pendientes. Las fases anteriores permanecen como histórico sustituido por este cierre; no se reconstruye diagrama por registrar su revisión. Futura vista CU independiente.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
