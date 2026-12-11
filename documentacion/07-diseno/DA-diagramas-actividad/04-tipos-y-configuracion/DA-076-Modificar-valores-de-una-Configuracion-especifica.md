# DA-076 — Modificar valores de una Configuracion específica

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-076 — Modificar valores de una Configuracion específica.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-076 — Modificar valores de una Configuracion específica |
| **Identificador** | DA-076 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-20 |
| **Última revisión** | 2026-10-20 |
| **Descripción** | Representa el cambio de valores permitidos de un perfil específico existente, separando autorización, contexto, propuesta, compatibilidad, alcance compartido, resolución de origen y efectos, equivalencia, confirmación, revalidación y conservación, sin mantener opciones de Tipo ni modificar general, asignaciones o hechos efectivos. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-022 · CU-023 · CU-052 · CU-076 · CU-077 · DA-076 |
| **Dependencias** | RF-CFG-001/002/004 · RN-CFG-001/002/007/008 · RN-ORG-004 · RN-SEG-001/002 · RN-AUD-001/002/003 · DOM-003 §§7.10–7.12/12.1–12.3 |
| **Palabras clave** | Configuracion específica, valores propios, valores heredados, fallback, alcance compartido, por defecto, histórico |

---

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Correspondencia y estado](#4-correspondencia-y-estado)
  - [4.1. Cierre material mediante imagen y XMI](#41-cierre-material-mediante-imagen-y-xmi)
- [5. Revisión formal y global y primera consolidación](#5-revisión-formal-y-global-y-primera-consolidación)

---

## 1. Alcance y particiones

Nivel funcional o conceptual derivado de [CU-077](../../../05-casos-uso/CU-09-tipos-configuracion/CU-077-Modificar-valores-de-una-Configuracion-especifica.md).

**Documentation exacta del diagrama:**

> Representa el cambio de valores permitidos de un perfil específico existente, separando autorización, contexto, propuesta, compatibilidad, alcance compartido, resolución de origen y efectos, equivalencia, confirmación, revalidación y conservación, sin mantener opciones de Tipo ni modificar general, asignaciones o hechos efectivos.

**Partición Administrador del Sistema — Documentation exacta:**

> Representa a quien solicita y precisa una propuesta acotada de valores específicos, confirma o no confirma contenido y alcance compartido y recibe el resultado bajo autorización administrativa específica.

**Partición Sistema — Documentation exacta:**

> Representa identificación del perfil específico, recuperación de contenido propio y general pertinente, valoración de reglas, referencias y garantías, alcance compartido, origen y efectos, revalidación, aplicación permitida y conservación histórica.

## 2. Nodos y recorrido canónico

Referencias auxiliares fuera de nombres y Documentation UML.

| Referencia | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Administrador del Sistema · Initial Node | Inicio | Inicia una actuación administrativa de modificación de valores permitidos de un perfil específico existente, diferenciada de particularizar opciones de Tipo. | N02 — Solicitar modificación de valores específicos |
| N02 | Administrador del Sistema · Action | Solicitar modificación de valores específicos | Solicita un cambio acotado de valores funcionales de una Configuracion específica, sin pedir aquí mantenimiento de opciones de Tipo, creación de perfiles o cambio de asignaciones. | N03 — Identificar perfil específico y ámbito solicitado |
| N03 | Sistema · Action | Identificar perfil específico y ámbito solicitado | Identifica inequívocamente el perfil existente y los usos de los valores solicitados, sin inferir carácter específico por desconocimiento ni confundirlo con general 1. | N04 — ¿Está autorizada la modificación del perfil específico? |
| N04 | Sistema · Decision Node | ¿Está autorizada la modificación del perfil específico? | Comprueba autorización administrativa específica para iniciar la actuación; la identidad del Administrador no concede facultad universal ni acredita todavía todo el alcance real de la propuesta. | [sí] N05 — Recuperar valores propios y general pertinente; [no] N29 — Reunir impedimentos del cambio específico |
| N05 | Sistema · Action | Recuperar valores propios y general pertinente | Recupera contenido propio, presencia o ausencia, origen, valores generales pertinentes, significado, reglas y referencias necesarias para valorar el cambio, sin duplicar toda general en el perfil. | N06 — ¿Es suficiente el contexto de los valores específicos? |
| N06 | Sistema · Decision Node | ¿Es suficiente el contexto de los valores específicos? | Comprueba perfil específico y contexto esencial suficiente de valores, reglas, referencias y origen para valorar la propuesta; falta o ambigüedad esencial impide aplicar sin inventar contenidos. | [sí] N07 — Precisar propuesta de valores del perfil específico; [no] N29 — Reunir impedimentos del cambio específico |
| N07 | Administrador del Sistema · Action | Precisar propuesta de valores del perfil específico | Precisa introducción, modificación o retirada de valores permitidos, usos, fundamento y alcance pretendido como propuesta coherente; no convierte en editable toda propiedad ni incorpora mantenimiento de selección de Tipo. | N08 — Valorar reglas y garantías de los valores específicos |
| N08 | Sistema · Action | Valorar reglas y garantías de los valores específicos | Valora conjuntamente significado, variación permitida, referencias y condiciones cruzadas. Habilitación requiere admisión expresa; referencias por defecto no crean hechos. Si interviene Rol por defecto exige existencia, aptitud y garantía conforme a sus reglas, sin permisos directos o migración masiva. La particularización de opciones de Tipo permanece fuera de este objetivo. | N09 — ¿Es compatible la propuesta de valores específicos? |
| N09 | Sistema · Decision Node | ¿Es compatible la propuesta de valores específicos? | Comprueba que la propuesta corresponde a valores dentro de este objetivo y satisface reglas y garantías esenciales, sin mantener anclajes, modos, restricciones, prioridades o propuestas de opciones de Tipo ni aplicar sólo partes aceptables de un conjunto incompatible. | [sí] N10 — Identificar Empresas y usos que comparten el perfil; [no] N29 — Reunir impedimentos del cambio específico |
| N10 | Sistema · Action | Identificar Empresas y usos que comparten el perfil | Identifica las Empresas que usan el perfil y sus usos y dependencias afectados; la solicitud desde una Empresa no produce efecto exclusivo ni permite aislarlo creando otro perfil o reasignando Empresas automáticamente. | N11 — Resolver origen y efectos de la propuesta específica |
| N11 | Sistema · Action | Resolver origen y efectos de la propuesta específica | Valora contenido expreso válido del perfil y general para ausentes, incluida retirada de contenido propio, dependencias y autorización del alcance real. Falso o cero válidos no son ausencia; retirada puede recuperar general sin deshabilitar. Fallback no repara contradicciones y referencia configurada no materializa hechos. | N12 — ¿Son admisibles los efectos y el alcance del perfil? |
| N12 | Sistema · Decision Node | ¿Son admisibles los efectos y el alcance del perfil? | Comprueba efectos conjuntos sustentados, alcance compartido autorizado y garantías preservables. Falta esencial, dependencia incompatible o necesidad de una actuación externa aún no satisfecha impide aplicar como si el conjunto fuera viable o completo. | [sí] N13 — ¿Ya están conservados los valores específicos equivalentes?; [no] N29 — Reunir impedimentos del cambio específico |
| N13 | Sistema · Decision Node | ¿Ya están conservados los valores específicos equivalentes? | Compara perfil, usos, contenido y presencia o ausencia, significado, referencias, reglas, origen, fundamento y alcance completos. Valor expreso igual al general o retirada de ese expreso no son equivalencia automática aunque coincida el resultado efectivo actual. | [sí] N14 — Conservar trazabilidad de valores específicos equivalentes; [no] N15 — Presentar propuesta y origen de los valores específicos |
| N14 | Sistema · Action | Conservar trazabilidad de valores específicos equivalentes | Conserva solicitud y referencia anterior completa verificada como equivalente, con fundamento, origen y alcance, sin modificación ficticia o copia indiscriminada de valores generales. | N23 — Reunir valores específicos modificados o equivalentes |
| N15 | Sistema · Action | Presentar propuesta y origen de los valores específicos | Presenta referencia y propuesta concreta, diferencias de contenido propio o ausencia, origen heredado y efectos conocidos sobre Empresas y usos compartidos antes de confirmar, sin aplicar todavía. | N16 — Confirmar o no confirmar propuesta de valores específicos |
| N16 | Administrador del Sistema · Action | Confirmar o no confirmar propuesta de valores específicos | Expresa confirmación o no confirmación del conjunto y alcance presentados; la respuesta no aplica valores ni elude reglas, obligaciones o autorización. | N17 — ¿Se confirma la propuesta de valores específicos? |
| N17 | Administrador del Sistema · Decision Node | ¿Se confirma la propuesta de valores específicos? | Distingue confirmación explícita de la propuesta concreta de no confirmación dentro de la actuación actual, sin espera indefinida o aprobación de otro Actor inventado. | [sí] N18 — Revalidar perfil, general pertinente y alcance; [no] N27 — Conservar no confirmación del cambio específico |
| N18 | Sistema · Action | Revalidar perfil, general pertinente y alcance | Tras confirmar y antes de aplicar revalida perfil, valores, general pertinente, referencias, reglas, dependencias, asignaciones y autorización del alcance real. Cambio relevante o indeterminación esencial impide aplicar sin sobrescribir, ampliar o sustituir silenciosamente la propuesta. | N19 — ¿Sigue siendo admisible el cambio de valores específicos? |
| N19 | Sistema · Decision Node | ¿Sigue siendo admisible el cambio de valores específicos? | Comprueba continuidad de referencia, reglas, origen, efectos y alcance confirmado; pérdida de sustento impide esa aplicación sin modificar la propuesta de forma implícita. | [sí] N20 — Aplicar conjunto permitido de valores específicos; [no] N29 — Reunir impedimentos del cambio específico |
| N20 | Sistema · Action | Aplicar conjunto permitido de valores específicos | Aplica únicamente el conjunto particular confirmado y aún admisible en el perfil, sin modificar general, selección de opciones de Tipo, asignaciones de Empresa, nodos comunes o relaciones funcionales efectivas. | N21 — Conservar valores propios, origen y fundamento |
| N21 | Sistema · Action | Conservar valores propios, origen y fundamento | Conserva contenido resultante, presencia o ausencia, referencias, origen, fundamento y alcance pertinentes; no confunde propuesta o aplicación con conservación completa. | N22 — Conservar histórico de los valores específicos |
| N22 | Sistema · Action | Conservar histórico de los valores específicos | Conserva valores o referencias necesarios para interpretar hechos anteriores y condiciones del cambio, independientes de Auditoria y de resolver hoy general o perfil, sin reescribir asignaciones históricas o exigir copia íntegra de perfiles. | N23 — Reunir valores específicos modificados o equivalentes |
| N23 | Sistema · Merge Node | Reunir valores específicos modificados o equivalentes | Reúne como alternativas sin concurrencia la situación modificada y la equivalente antes de comprobar conservación exigible del alcance. | N24 — ¿Se ha conservado el alcance específico exigible? |
| N24 | Sistema · Decision Node | ¿Se ha conservado el alcance específico exigible? | Comprueba contenido o equivalencia, presencia o ausencia, referencias, origen, fundamento, alcance e histórico o trazabilidad exigibles; parcialidad, fallo o indeterminación esenciales no acreditan cambio completo. | [sí] N25 — Comunicar valores específicos y alcance conservados; [no] N26 — Comunicar límites de conservación de valores específicos |
| N25 | Sistema · Action | Comunicar valores específicos y alcance conservados | Comunica contenido modificado o equivalente y alcance realmente conservados, sin afirmar exclusividad inexistente, cambio de asignación de Empresa, concesión de permisos o materialización automática de referencias. | N32 — Fin |
| N26 | Sistema · Action | Comunicar límites de conservación de valores específicos | Comunica alcance conocido y límites esenciales sin afirmar completitud, ausencia absoluta de efectos, rollback o reparación automática. | N32 — Fin |
| N27 | Sistema · Action | Conservar no confirmación del cambio específico | Conserva respuesta y trazabilidad permitidas de no confirmación sin ejecutar la propuesta, borrar contenido previo o tratarla como reversión de una actuación aplicada. | N28 — Comunicar cambio específico no confirmado |
| N28 | Sistema · Action | Comunicar cambio específico no confirmado | Comunica que la propuesta no se confirmó y no se ejecuta en esta actuación, sin confundirlo con impedimento o fallo de conservación. | N32 — Fin |
| N29 | Sistema · Merge Node | Reunir impedimentos del cambio específico | Reúne falta de autorización o contexto esencial, propuesta fuera de alcance o incompatible, efectos inadmisibles y pérdida de sustento tras confirmar como alternativas previas a aplicación. | N30 — Conservar motivo del cambio específico impedido |
| N30 | Sistema · Action | Conservar motivo del cambio específico impedido | Conserva motivo y trazabilidad permitidos sin aplicar el conjunto solicitado, crear otro perfil o reparar de forma ficticia valores, reglas o garantías desconocidos. | N31 — Comunicar cambio específico impedido |
| N31 | Sistema · Action | Comunicar cambio específico impedido | Comunica impedimento y límites permitidos sin atribuir cambios no comprobados ni presentar el perfil compartido como exclusivo de una Empresa. | N32 — Fin |
| N32 | Sistema · Activity Final Node | Fin | Finaliza con valores específicos y alcance conservados, límites de conservación, propuesta no confirmada o cambio impedido, sin extender resultado a otros objetivos. | Sin salida |

## 3. Decisiones y convergencias

Ocho decisiones: autorización N04, suficiencia N06, compatibilidad N09, efectos/alcance N12, equivalencia N13, confirmación N17, continuidad N19 y conservación N24. N10 identifica Empresas y usos; N11 resuelve origen y efectos. No hay rama excluyente propio/heredado: una propuesta puede contener valores de ambos orígenes y dependencias conjuntas.

Administrador del Sistema contiene N01/N02/N07/N16/N17. Sistema contiene los otros 27 nodos; N15 presenta, N18/N19 revalidan y N20 aplica. N23 reúne N14/N22. N29 recibe cinco impedimentos de N04/N06/N09/N12/N19. No confirmación N27/N28. Comunicaciones N25/N26/N28/N31 llegan al mismo Fin N32. Cada Action una entrada y una salida; Inicio sin entrada y Fin sin salida. Sin Fork/Join, bucle, concurrencia o espera.

32 nodos, dos particiones, 39 Control Flows y 16 guardas sí/no; flujos sin nombre. No nodos por parámetro, Empresa o perfil compartido. El objetivo no mantiene selección de opciones de Tipo de CU-052.

## 4. Correspondencia y estado

**Primera consolidación 2026-10-20 (§26.274):** CU-077, DA-076 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida (§26.273), contraste material cerrado (§26.272) y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27/28/43). DA: 43 criterios, 40 conformes y tres no aplicables (17/26/36). Veinte criterios específicos y 17 aspectos de gobierno conformes. Guía CU 0.1 En elaboración con revisión documental completada y materialización/contraste en futura vista temática pendientes. DS evaluado sin nuevo identificador.


### 4.1. Cierre material mediante imagen y XMI

**Cierre material 2026-10-20 (§26.272):** leídas correctamente la imagen DA-076 — Modificar valores de una Configuracion específica.jpg y fav(7).xmi. Confirmados 32 nodos, dos particiones, 39 Control Flows, ocho decisiones, dos Merge y 16 guardas. Nombres, tipos, Documentation de diagrama, ambas particiones y los 32 nodos, pertenencias, extremos semánticos/gráficos y guardas coinciden con fuente y guía, sin diferencias pendientes.

Confirmadas las cuatro conexiones terminales sin nombre y sin guarda desde Comunicar valores específicos y alcance conservados (25), Comunicar límites de conservación de valores específicos (26), Comunicar cambio específico no confirmado (28) y Comunicar cambio específico impedido (31) al Fin existente (32). No faltan conexiones ni se han añadido nodos o relaciones funcionales duplicados.

N01/N02/N07/N16/N17 pertenecen realmente a Administrador del Sistema; los otros 27 nodos a Sistema. N10 identifica Empresas y usos compartidos; N11 resuelve origen y efectos sin bifurcación excluyente propio/heredado. N15 presenta, N18/N19 revalidan y N20 aplica. Merge N23 recibe N14/N22 y N29 los cinco impedimentos N04/N06/N09/N12/N19. No confirmación N27/N28 diferenciada de impedimento. Acciones con una entrada y una salida, Inicio sin entrada y Fin sin salida; sin Fork/Join, bucle o espera futura.

Imagen legible con nombres completos, guardas visibles, cruces diferenciados de conexiones y recorridos finales identificables. No se detectan ajustes gráficos, estructurales o de Documentation pendientes. No se modifica la fuente para acomodar la herramienta: el modelo entregado coincide con lo previsto.

CU-077, DA-076 y guía DA conservan 0.1 En elaboración. Pendientes revisión formal/global con fuentes vigentes, fase En revisión y primera consolidación. Guía CU con materialización/contraste en futura vista temática pendiente independiente. DS reevaluado sin nueva colaboración temporal adicional suficientemente definida, sin nuevo identificador. CU-052/DA-051 mantiene su alcance y sus elementos; este contraste no lo amplía ni revisa automáticamente otros diagramas del XMI completo.


**Fase En revisión 2026-10-20 (§26.273):** 0.1 En revisión antes de primera consolidación conforme a ARQ-000 §21.18. Contraste material cerrado §26.272; se abre revisión formal/global de la unidad, fuentes, guías, referencias y fronteras. Registros previos conservan estados históricos; guía CU sigue En elaboración con materialización futura independiente. CU-052/DA-051 no se modifican.


## 5. Revisión formal y global y primera consolidación

**Primera consolidación 2026-10-20 (§26.274):** CU-077, DA-076 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida (§26.273), contraste material cerrado (§26.272) y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27/28/43). DA: 43 criterios, 40 conformes y tres no aplicables (17/26/36). Veinte criterios específicos y 17 aspectos de gobierno conformes. Guía CU 0.1 En elaboración con revisión documental completada y materialización/contraste en futura vista temática pendientes. DS evaluado sin nuevo identificador.

Fuentes y matrices de 20 criterios específicos y 17 aspectos de gobierno en CU-077 §10. Evaluación actual de los 43 criterios literales de DA-000 §19 con evidencia material §4.1.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Origen propio/heredado, alcance compartido, confirmación y conservación justifican el diagrama. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 enlaza CU-077 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | Cabecera y CU §7 identifican fuentes RF/RN/DOM y marcos responsables. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | Fuentes vigentes prevalecen; no se reactiva la ampliación histórica retirada de DA-051. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Sin clases técnicas ni representación física incompatible con las fuentes. |
| 7 | las actividades tienen un significado claro; | Conforme | Acciones distinguen recuperar, valorar, identificar usos, resolver efectos, aplicar y conservar. |
| 8 | la granularidad resulta coherente; | Conforme | 32 nodos; N10 identifica alcance y N11 resuelve origen/efectos sin nodo por Empresa o valor. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | Documentation de los 32 nodos, diagrama y particiones contrastada con fav(7).xmi. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía coloca Documentation junto a cada elemento durante su creación. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Ocho decisiones: autorización, contexto, compatibilidad, efectos, equivalencia, confirmación, revalidación y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU §2 y RF-CFG-001/002/004, RN-CFG y RN-SEG justifican controles sin inventar configurabilidad. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | 16 guardas sí/no concordantes con las decisiones y extremos materiales. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | N01–N32 son referencias documentales; nombres y Documentation expresan significado funcional. |
| 15 | las alternativas relevantes están representadas; | Conforme | Equivalencia, no confirmación, impedimento y conservación limitada representados. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | N23 reúne N14/N22; N29 recibe cinco impedimentos N04/N06/N09/N12/N19. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin Fork/Join ni concurrencia definidos que evaluar. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Merge reúne alternativas; cuatro comunicaciones alcanzan Fin sin sincronización ficticia. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | Sin concurrencia o técnica transaccional anticipadas. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | Administrador posee N01/N02/N07/N16/N17; Sistema los otros 27 nodos, comprobado en XMI. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Particiones funcionales no imponen clases o componentes. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Guías exigen reutilizar conceptos existentes; sin duplicación del Use Case de CU-052. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | Empresa y Configuracion no se convierten en Actores ni servicios inventados. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | N29 reúne impedimentos; N26 comunica conservación limitada sin proclamar éxito completo. |
| 25 | las cancelaciones se diferencian de los fallos; | Conforme | N27/N28 conservan y comunican no confirmación, distinta de impedimento o fallo. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | Sin interrupción definida; finalización ordinaria desde cuatro comunicaciones. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | N25/N26/N28/N31 derivan del recorrido seguido y conservación comprobada. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Solicitud, propuesta y confirmación no equivalen a contenido completamente conservado. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | N05/N07/N13/N20/N24 separan contexto, propuesta, equivalencia, aplicación y resultado efectivo. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Límites no prueban rollback ni borran hechos válidos; se conserva lo conocido. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin bloqueo, transacción, copia íntegra, migración de Usuarios o implementación anticipada. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | CU §7 e inventario trazan fuentes, fronteras y evaluación DS; no PRC inventado. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | Guía con tipo, nombre, partición, posición, Documentation y extremos/guardas cuando existen ambos nodos. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | 32 pasos secuenciales por bloques y comprobaciones; cierre material §4.1. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen legible, nombres completos, guardas visibles y cruces distinguibles de conexiones. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | Sin notas UML que evaluar; comportamiento representado por nodos y flujos. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | fav(7).xmi contrasta tipos, textos, pertenencias y extremos semánticos/gráficos. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Imagen revisada junto al XMI; revisión no limitada a contadores. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente, guía y modelo coinciden sin diferencias materiales pendientes. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | §4.1 identifica imagen y fav(7).xmi con hashes y alcance de contraste DA-076. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Hace visibles origen, alcance, controles y resultados de una propuesta conjunta. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-076 estable y localizable en 04-tipos-y-configuracion, con CU-077 como fuente. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario reflejan Consolidado; 76 DA, siete en tipos/configuración y diez grupos. |

Fuente y guía 1.0 Consolidados: 32 nodos, dos particiones, 39 Control Flows, ocho decisiones, dos Merge y 16 guardas. Sin correcciones UML adicionales o diferencias pendientes. Los estados y pendientes anteriores quedan sustituidos por este cierre, conservados como histórico.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
