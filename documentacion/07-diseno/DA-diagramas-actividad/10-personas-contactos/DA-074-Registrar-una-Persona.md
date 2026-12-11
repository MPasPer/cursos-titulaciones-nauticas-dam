# DA-074 — Registrar una Persona

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-074 — Registrar una Persona.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-074 — Registrar una Persona |
| **Identificador** | DA-074 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Ángel Pastora Pereila |
| **Fecha de creación** | 2026-10-19 |
| **Última revisión** | 2026-10-19 |
| **Descripción** | Representa el registro de Persona por el Gestor, independiente o desde contexto, con comprobación de facultad, suficiencia e identidad, equivalente, propuesta confirmada y revalidada, conservación e histórico y comunicación del resultado para continuar sin dar por completada la participación de origen. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-001 · DOM-002 · DOM-003 · RF-000 · CU-058 · CU-074 · CU-075 · DA-074 |
| **Dependencias** | RN-PER-001/002 · RF-PER-001/002 · RN-SEG-004 · RN-AUD-001/002/003/004 · RF-CAL-001/006 · RN-CAL-001/002 · DOM-003 §§4.4/4.5/5.1/5.2 · Inventario §26.236 |
| **Palabras clave** | Persona, Gestor, identidad personal, alta contextual, función, histórico |

**Consolidación 2026-10-19:** CU-075, DA-074 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada y revisión formal/global. CU-075: 48 criterios, 45 conformes y tres no aplicables; DA-074: 43 criterios, 40 conformes y tres no aplicables. CU-074 **1.1 — Consolidado** tras revisión de ampliación: 48 criterios, 46 conformes y dos no aplicables. Guías CU-075/CU-074 **0.1 — En elaboración**, revisión documental completada y materialización/contraste temáticos futuros pendientes. DA-073/DS-019 y guías DA/DS conservan 1.0 Consolidado, sin cambios de modelo. RF-000/DOM-002 conservan 0.9 En revisión. Véase Inventario §26.239.

---

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones, convergencias y fronteras](#3-decisiones-convergencias-y-fronteras)
- [4. Estado y comprobación para construcción](#4-estado-y-comprobación-para-construcción)
- [5. Contraste material de DA-074](#5-contraste-material-de-da-074)
- [6. Revisión formal y global y primera consolidación](#6-revisión-formal-y-global-y-primera-consolidación)

---

## 1. Alcance y particiones

Nivel funcional o conceptual derivado de [CU-075](../../../05-casos-uso/CU-02-personas-contactos/CU-075-Registrar-una-Persona.md). Mismo procedimiento personal independiente o desde contexto; no crea automáticamente funciones, Usuario o seguridad.

**Documentation exacta del diagrama:**

> Representa el registro de Persona por el Gestor, independiente o desde contexto, con comprobación de facultad, suficiencia e identidad, equivalente, propuesta confirmada y revalidada, conservación e histórico y comunicación del resultado para continuar sin dar por completada la participación de origen.

**Partición Gestor — Documentation exacta:**

> Representa al Gestor que solicita y precisa la identidad personal, su origen y función prevista cuando corresponda y confirma o no confirma la propuesta bajo facultad específica.

**Partición Sistema — Documentation exacta:**

> Representa identificación del contexto, comprobación de facultad, identidad y admisibilidad, reconocimiento de equivalente, revalidación y conservación del alta e histórico, comunicando la Persona o los límites sin completar automáticamente otras actuaciones.

## 2. Nodos y recorrido canónico

Referencias auxiliares fuera de nombres/Documentation. Control Flows sin nombre, guardas sólo en salidas de decisiones.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Inicia una solicitud de alta de Persona independiente o desde un contexto de creación o mantenimiento identificable. | N02 — Solicitar registro de Persona |
| N02 | Gestor · Action | Solicitar registro de Persona | Solicita registrar una Persona física sin presumir facultad, identidad nueva o necesidad de matrícula, función de Instructor o cuenta de acceso previa. | N03 — Identificar solicitud y contexto de origen |
| N03 | Sistema · Action | Identificar solicitud y contexto de origen | Identifica actor, alcance y origen independiente o contextual; conserva la referencia y el trabajo de origen pertinente sin crear automáticamente su documento o participación. | N04 — ¿Está autorizado el registro personal? |
| N04 | Sistema · Decision Node | ¿Está autorizado el registro personal? | Comprueba facultad específica del Gestor para el alta personal y el alcance; la autorización del documento de origen no sustituye esta comprobación. | [sí] N05 — Precisar identidad y finalidad de registro; [no] N27 — Reunir impedimentos del alta personal |
| N05 | Gestor · Action | Precisar identidad y finalidad de registro | Precisa información personal suficiente, finalidad y función o participación prevista cuando proceda, sin imponer DNI, email, contacto, matrícula o cuenta universales ni confundir función con Rol de seguridad. | N06 — Recuperar identidades y reglas pertinentes |
| N06 | Sistema · Action | Recuperar identidades y reglas pertinentes | Recupera antecedentes de identidad y reglas pertinentes dentro del alcance permitido, sin revelar datos ajenos ni copiar datos personales en funciones o participaciones. | N07 — ¿Es suficiente la información de registro? |
| N07 | Sistema · Decision Node | ¿Es suficiente la información de registro? | Comprueba información esencial de identidad, legitimidad, contexto y reglas; ausencia admitida de una función o cuenta no equivale a desconocimiento esencial de identidad. | [sí] N08 — Contrastar identidad personal propuesta; [no] N27 — Reunir impedimentos del alta personal |
| N08 | Sistema · Action | Contrastar identidad personal propuesta | Contrasta correspondencia e identidades existentes; coincidencia de nombre, contacto o documento aislada no sustituye la determinación suficiente ni autoriza fusión silenciosa. | N09 — ¿Está resuelta la identidad sin conflicto? |
| N09 | Sistema · Decision Node | ¿Está resuelta la identidad sin conflicto? | Comprueba identidad inequívoca y ausencia de conflicto esencial, sin crear otra Persona para eludir una identidad dudosa o un mantenimiento pendiente. | [sí] N10 — Valorar alcance del alta personal; [no] N27 — Reunir impedimentos del alta personal |
| N10 | Sistema · Action | Valorar alcance del alta personal | Valora información, finalidad, facultad y conservación exigible; delimita identidad personal frente a función, participación y acceso, sin exigir crear esas actuaciones para registrar Persona. | N11 — ¿Es admisible el registro personal? |
| N11 | Sistema · Decision Node | ¿Es admisible el registro personal? | Comprueba admisibilidad de una identidad nueva o reconocimiento suficiente de una Persona existente sin cambios silenciosos o facultades ausentes. | [sí] N12 — ¿Existe una Persona equivalente admisible?; [no] N27 — Reunir impedimentos del alta personal |
| N12 | Sistema · Decision Node | ¿Existe una Persona equivalente admisible? | Determina si una Persona conservada corresponde inequívocamente a la identidad pretendida y puede reutilizarse en el alcance permitido; semejanza de datos no basta. | [sí] N13 — Conservar reconocimiento de Persona existente; [no] N14 — Presentar alta personal propuesta |
| N13 | Sistema · Action | Conservar reconocimiento de Persona existente | Conserva reconocimiento suficiente de la identidad existente para esta solicitud sin duplicar, modificar, fusionar o asignarle funciones o acceso. | N21 — Reunir identidad nueva o existente |
| N14 | Sistema · Action | Presentar alta personal propuesta | Presenta identidad, información personal, finalidad, alcance y origen pertinente, distinguiendo funciones previstas de actuaciones realmente incluidas, para confirmación expresa de una nueva alta. | N15 — Confirmar o no confirmar el alta personal |
| N15 | Gestor · Action | Confirmar o no confirmar el alta personal | Expresa confirmación o no confirmación del alta propuesta sin subsanar facultad, identidad o reglas esenciales ausentes. | N16 — ¿Confirma el alta personal? |
| N16 | Gestor · Decision Node | ¿Confirma el alta personal? | Distingue confirmación expresa de no confirmación voluntaria previa a registrar; no representa fallo o reversión posterior. | [sí] N17 — Revalidar identidad y propuesta de alta; [no] N25 — Conservar decisión de no dar de alta |
| N17 | Sistema · Action | Revalidar identidad y propuesta de alta | Revalida facultad, identidad, información, reglas, equivalencia y alcance inmediatamente antes de registrar; comprueba contexto de origen cuando condicione la propuesta sin sobrescribir cambios. | N18 — ¿Conserva validez el alta confirmada? |
| N18 | Sistema · Decision Node | ¿Conserva validez el alta confirmada? | Comprueba continuidad de la propuesta; cambio esencial, identidad equivalente surgida, conflicto o indeterminación impide aplicar la propuesta anterior sin adaptarla silenciosamente. | [sí] N19 — Registrar identidad personal común; [no] N27 — Reunir impedimentos del alta personal |
| N19 | Sistema · Action | Registrar identidad personal común | Conserva una nueva Persona con la información personal común admitida y su identidad inequívoca, sin crear automáticamente Alumno, Instructor, Usuario, Rol o participación en otro documento. | N20 — Conservar fundamento e histórico personal |
| N20 | Sistema · Action | Conservar fundamento e histórico personal | Conserva identidad, información admitida, finalidad, alcance, origen, actor, Fechas y resultado exigibles, preservando interpretación histórica independiente de Auditoria y sin reconstruir antecedentes desde datos actuales. | N21 — Reunir identidad nueva o existente |
| N21 | Sistema · Merge Node | Reunir identidad nueva o existente | Reúne alta nueva con histórico o reconocimiento suficiente de Persona existente como alternativas antes de comprobar conservación exigible, sin concurrencia. | N22 — ¿Está conservado el resultado personal exigible? |
| N22 | Sistema · Decision Node | ¿Está conservado el resultado personal exigible? | Comprueba identidad personal y fundamento e histórico exigibles antes de comunicar resultado completo; distingue conservación suficiente de parcialidad, fallo o indeterminación. | [sí] N23 — Comunicar Persona identificada y continuidad; [no] N24 — Comunicar hechos y límites del alta personal |
| N23 | Sistema · Action | Comunicar Persona identificada y continuidad | Comunica identidad nueva o existente admisible y alcance conservado; si hay origen, aporta la referencia para continuar y revalidar su actuación sin afirmar documento, participación o vínculo completados. | N30 — Fin |
| N24 | Sistema · Action | Comunicar hechos y límites del alta personal | Comunica hechos conocidos y límites sin Persona nueva completa ficticia, ausencia absoluta de efectos o rollback supuestos; no completar origen a partir de un resultado incierto. | N30 — Fin |
| N25 | Sistema · Action | Conservar decisión de no dar de alta | Conserva no confirmación y trazabilidad permitidas sin registrar Persona nueva por esta propuesta ni borrar el trabajo previo del contexto de origen. | N26 — Comunicar alta personal no confirmada |
| N26 | Sistema · Action | Comunicar alta personal no confirmada | Comunica no aplicación de la propuesta por decisión voluntaria, manteniendo identificable el origen para decidir su continuación sin una Persona nueva ficticia. | N30 — Fin |
| N27 | Sistema · Merge Node | Reunir impedimentos del alta personal | Reúne falta de facultad, insuficiencia, identidad en conflicto, inadmisibilidad o pérdida de continuidad como alternativas previas al registro, sin concurrencia. | N28 — Conservar motivo de alta personal impedida |
| N28 | Sistema · Action | Conservar motivo de alta personal impedida | Conserva motivo y trazabilidad permitidos sin crear identidad duplicada, fusionar Personas o alterar funciones, permisos o documentos para eludir el impedimento. | N29 — Comunicar alta personal impedida |
| N29 | Sistema · Action | Comunicar alta personal impedida | Comunica impedimento y límites permitidos sin revelar información ajena ni dar por creada Persona o completada la actuación de origen. | N30 — Fin |
| N30 | Sistema · Activity Final Node | Fin | Finaliza con Persona nueva o existente suficientemente conservada, límites, no confirmación o impedimento, manteniendo diferenciadas identidad, función y seguridad y el estado real del trabajo de origen. | Sin salida |

## 3. Decisiones, convergencias y fronteras

30 nodos: 18 Actions, ocho Decision Nodes, dos Merge, un Initial Node y un Activity Final Node. Dos particiones, 37 Control Flows y 16 guardas sí/no. Gestor contiene Inicio, solicitud, precisión, confirmación y su decisión (1/2/5/15/16); Sistema el resto. Actions con una entrada/salida; decisiones con una entrada/dos salidas guardadas; convergencias mediante Merge, sin sincronización. Inicio sin entrada y Fin con cuatro entradas/sin salida. Diez caminos estructurales, todos los nodos alcanzables con continuación a Fin; sin Fork/Join, bucle, espera o interrupción.

Equivalente desde decisión 12 [sí] → reconocimiento 13 → Merge 21; no ejecuta registro 19. Alta nueva 12 [no] → propuesta 14 → confirmación 15/16 → revalidación 17/18 → registro 19 → histórico 20 → Merge 21. Completitud 22 conduce a resultado completo 23 o límites 24. No confirmación 16 [no] → 25/26. Impedimentos desde 4/7/9/11/18 → Merge 27 → 28/29. Cuatro comunicaciones 23/24/26/29 → Fin 30. Referencia al origen identificada en 3 y retorno explicado en resultados: no requiere una bifurcación artificial por cada documento. Función prevista en 5 no equivale a constituirla ni conceder un Rol.

## 4. Estado y comprobación para construcción

**Consolidación 2026-10-19:** CU-075, DA-074 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada y revisión formal/global. CU-075: 48 criterios, 45 conformes y tres no aplicables; DA-074: 43 criterios, 40 conformes y tres no aplicables. CU-074 **1.1 — Consolidado** tras revisión de ampliación: 48 criterios, 46 conformes y dos no aplicables. Guías CU-075/CU-074 **0.1 — En elaboración**, revisión documental completada y materialización/contraste temáticos futuros pendientes. DA-073/DS-019 y guías DA/DS conservan 1.0 Consolidado, sin cambios de modelo. RF-000/DOM-002 conservan 0.9 En revisión. Véase Inventario §26.239.

Revisión y evidencia en la sección final de este documento. Las notas previas son antecedentes, sin pendientes operativos incompatibles con este cierre.

## 5. Contraste material de DA-074

**Cierre material 2026-10-19:** DA-074 — Registrar una Persona, imagen y fav(20261019-140046).xmi conformes: 30 nodos, dos particiones, 37 Control Flows y 16 guardas, sin diferencias en nombres, tipos, Documentation, pertenencias, extremos o guardas. Sin correcciones pendientes en Visual Paradigm. CU-075, DA-074 y guías mantienen 0.1 En elaboración; pendientes revisión formal/global y fase En revisión guardada antes de primera consolidación (§26.238). CU-074 1.1 En elaboración mantiene pendiente revisión documental de su ampliación; DA-073/DS-019 conservan sus cierres independientes.

**Entrega:** DA-074 — Registrar una Persona.jpg y fav(20261019-140046).xmi recibidos el 2026-10-19. Imagen local abierta e inspeccionada independientemente pese al aviso de ruta ausente. Adjuntos conservados sin modificación. Conformidad limitada a DA-074; no acredita los demás diagramas contenidos en el XMI.

**Contraste estructural:** 30 nodos: 18 Actions, ocho Decision Nodes, dos Merge, Initial y Activity Final; dos particiones Gestor/Sistema, 37 flujos tanto en modelo como representación y 16 guardas sí/no. Correspondencia completa con tabla canónica y guía: nombres, tipos UML, Documentation de diagrama/particiones/nodos, pertenencias y extremos. Multiconjunto de conexiones idéntico al previsto, sin duplicadas, omitidas, adicionales o con nombre; guardas sólo en decisiones. Actions con una entrada/salida; decisiones una entrada y dos salidas guardadas; Merge con entradas alternativas y una salida. Inicio sin entrada, Fin con cuatro entradas/sin salida.

**Responsabilidades y recorrido:** Gestor contiene Inicio/solicitud/precisión/confirmación y su decisión (1/2/5/15/16), Sistema restantes. Contexto de origen identificado antes de facultad, identidad y admisibilidad. Equivalente 12 [sí] → 13 → Merge 21 sin registrar; alta nueva 12 [no] → 14/15/16 → revalidación 17/18 → registro 19 e histórico 20 → Merge 21. Completitud 22 conduce a 23 o límites 24; no confirmación 16 [no] → 25/26. Impedimentos 4/7/9/11/18 → Merge 27 → 28/29. Comunicaciones 23/24/26/29 → Fin 30. Diez caminos documentados, todos los nodos alcanzables con continuación a Fin; sin concurrencia, bucle, espera o interrupción. Función prevista no se convierte en Rol ni en participación completada; retorno comunica identidad real y obliga a revalidar el origen.

**Revisión visual independiente:** particiones delimitadas, nombres completos legibles, guardas visibles y recorrido principal identificable. Saltos distinguen cruces de convergencias; la rama de identidad existente rodea la nueva alta hasta el Merge propio, sin concurrencia aparente. No confirmación y columna de impedimentos separadas del registro. Cuatro resultados diferenciados llegan a Fin. Sin nombres recortados, conexiones ambiguas o ajustes visuales pendientes. El XMI complementa esta inspección, no la sustituye.

**Estado:** contraste material de DA-074 cerrado. No se requiere nueva imagen o XMI mientras no cambie el modelo. Pendiente revisión formal/global de CU-075/DA-074 y guías con fase En revisión guardada antes de consolidación; revisar también ampliación documental CU-074/guía, con sus límites propios. Futura vista temática CU pendiente y DS evaluado sin nuevo identificador. Fuentes normativas siguen 0.9 En revisión; no se inicia implementación ni se reabre material de otros diagramas.


## 6. Revisión formal y global y primera consolidación

**Consolidación 2026-10-19:** CU-075, DA-074 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada y revisión formal/global. CU-075: 48 criterios, 45 conformes y tres no aplicables; DA-074: 43 criterios, 40 conformes y tres no aplicables. CU-074 **1.1 — Consolidado** tras revisión de ampliación: 48 criterios, 46 conformes y dos no aplicables. Guías CU-075/CU-074 **0.1 — En elaboración**, revisión documental completada y materialización/contraste temáticos futuros pendientes. DA-073/DS-019 y guías DA/DS conservan 1.0 Consolidado, sin cambios de modelo. RF-000/DOM-002 conservan 0.9 En revisión. Véase Inventario §26.239.

**Normas y fase:** aplicados CU-000 §25, DA-000 §19, DS-000 §§5/6.1 para decisión de no crear un nuevo DS, ARQ-000 §21.18, NOM-001 §14.4/14.5, NOM-002 §§24.8/24.9 y reglas de Actor/Activity Partition, NOM-004 §§9/10. Guardadas fases 0.1 En revisión de CU-075/DA-074/guía DA y 1.1 En revisión de CU-074 antes de decidir consolidación. Guías CU con ciclo de futura materialización independiente. Matrices literales por criterio con evidencia, no acreditación de vistas CU aún no construidas.

**Fuentes, objetivo y Actor:** RN-PER-001/002 y RF-PER-001/002 formalizan la decisión directa del responsable funcional (§26.236). Objetivo de identidad personal autónomo, Gestor bajo facultad específica; alta independiente o desde documentos participantes reutiliza identidad/capacidad y conserva trabajo de origen. DOM-001 Persona y DOM-003 §§4.4/4.5/5.1/5.2 mantienen persona física, información común y especializaciones/participaciones propias. Usuario opcional 0..1 en ambos extremos. CU-058 contacto y CU-074 cuenta conservan objetivos distintos. No PRC de otro ámbito presentado como procedimiento completo personal.

**Identidad, funciones y seguridad:** información suficiente conforme a reglas responsables, sin documento, email, sexo, contacto o cuenta universales impuestos. Identidad ambigua o condición esencial desconocida impide; coincidencia de nombre/contacto no prueba identidad ni autoriza fusión, corrección o duplicación. Equivalente requiere Persona existente inequívoca y admisible en alcance sin mantenimiento silencioso. El Gestor determina la función pertinente en su procedimiento responsable; no se crea automáticamente toda especialización o participación por registrar Persona. RN-SEG-004 mantiene Rol de seguridad para Usuario/UsuarioRol y no para función de Persona. Gestor no adquiere facultad universal de cuentas o asignaciones por el alta personal.

**Propuesta, efectos y continuidad:** alta nueva con presentación, confirmación y revalidación de facultad, identidad/equivalencia, reglas y alcance. Cambio esencial impide propuesta anterior; no confirmación no registra. Conservación de identidad, información admitida, finalidad/fundamento, contexto/origen, actor y Fechas/histórico exigibles antes de resultado completo. RN-AUD-001/002/003/004 mantiene histórico independiente de Auditoria y origen real; RF-CAL-001/006 y RN-CAL-001/002 distinguen Fecha funcional y marca técnica, naturaleza/precisión y multiplicidad pertinentes. Tipo sólo cuando proceda, sin ramas fijas o unicidad general. Parcialidad o indeterminación comunica hechos/límites sin éxito ficticio, ausencia absoluta de efectos o rollback supuesto; fallo posterior de comunicación no elimina alta válida.

Desde contexto, resultado devuelve identidad identificable para continuar y revalidar documento, vínculo, función o participación según sus propias reglas. No equivale a haberlos completado. Cancelación del origen no elimina automáticamente identidad reutilizable conservada. No CU distinto por punto de entrada, include/extend forzado, interfaz, transacción o clase técnica inventados. La pauta transversal de RF-000 §7.7 se aplica a elementos participantes con fuente propia y facultades, no a cualquier concepto desde cualquier documento.

**Ampliación CU-074:** §13, frontera y paso 2 admiten iniciar CU-075 por Gestor autorizado y volver con Persona realmente conservada; no se presupone que Administrador y Gestor sean el mismo Actor ni que una facultad implique la otra. Comprobar identidad, vínculo opcional singular y nueva continuidad de propuesta/garantía de Usuario. Cancelación/impedimento/límites personales no crean vínculo ficticio; continuar sin Persona sólo como propuesta propia admitida, sin adaptar silenciosamente lo confirmado. Usuario válido conserva asignación inicial efectiva del Rol por defecto según RN-SEG-002/RF-SEG-001, sin fase estable de cuenta sin Rol ni capacidad directa desde Configuracion.

Revisado impacto según criterio CU 43: CU-074 y guía CU/índice/inventario actualizados. DA-073 y DS-019 y sus guías se conservan byte a byte respecto al inicio de esta revisión: siguen comprobando Persona existente si se propone; no pretenden representar el alta personal complementaria externa. Nombres, Documentation, extremos, guardas, participantes y operandos exactos inalterados. Sus cierres previos conservan alcance, no se extienden a un recorrido nuevo no dibujado; no es necesaria nueva exportación por la ampliación de frontera. Tampoco se añade Gestor a sus diagramas por inferencia. Use Case/Association y Actor canónicos de CU-074 compatibles, sin cambio de textos exactos.

**DA-074, construcción y material:** 30 nodos, dos particiones, 37 flujos y 16 guardas; 18 Actions, ocho decisiones, dos Merge, Initial y Activity Final. Diez caminos comprobados, nodos alcanzables con continuación a Fin; alta sólo tras presentación, confirmación y revalidación; equivalente sin alta y cuatro resultados diferenciados. Sin Fork/Join, bucle, espera o interrupción. Fuente/guía coinciden: 30 pasos con tipo/nombre/partición/posición y Documentation íntegra local, 37 flujos con extremos/guardas cuando existen ambos nodos. Actor Gestor general reutilizado y partición contextual diferenciada según NOM-002; sin conexiones artificiales Actor–Partition.

Imagen DA-074 — Registrar una Persona.jpg inspeccionada independientemente y fav(20261019-140046).xmi contrastado en §26.238: nombres, tipos, Documentation, pertenencias, extremos y guardas sin diferencias. Legibilidad, cruces/convergencias, rama equivalente, no confirmación, impedimentos y cuatro finales conformes. Cierre material de esa entrega mantenido, sin modificar campos UML; no se requieren nuevos adjuntos. No se extiende revisión material a otros diagramas del XMI.

**DS, UCD y guías:** DA aporta representación suficiente del alcance actual; no colaboración temporal adicional confirmada que justifique DS nuevo según DS-000 §§5/6.1. No se descarta por ausencia de externo; no se inventan lifelines o servicios para fabricarlo. Futura vista temática CU evaluará objetivos y asociaciones sin duplicar Actor/Use Case o forzar include/extend. Guías CU mantienen propiedades y Documentation exacta compatibles con fuentes; revisión documental cerrada sin afirmar materialización temática. DA construido no acredita por sí solo Use Case/Association de esa vista.

**Histórico y gobierno:** H2, inventario de clases y Relaciones_Unificadas.md Clase 33 §§6.1–6.5, apoyo contrastado. No importar personas jurídicas, documento/sexo obligatorios, códigos Tipo, servicios, métodos, unicidades técnicas, FK/índices/constraints del histórico. Inventarios de fuentes conservan procedencia sin nueva fuente externa; la decisión funcional nueva está trazada en §26.236 y formalizada en RN/RF-PER. RF-000/DOM-002 siguen 0.9 En revisión sin consolidación global implícita. Revisión actual comprensible sin consultar el histórico.

Comprobados propósito, alcance, estructura, coherencia interna/transversal, fuentes, referencias, enlaces/rutas, dependencias, términos, ejemplos, pendientes, cabeceras, fecha, versiones/estados y trazabilidad según ARQ-000 §21.18. Sin pendiente esencial de estos objetivos; detalle futuro de datos/identificación no se convierte en política inventada. Pausa DC-031, implementación, atributos/métodos/datos y otros objetivos independientes. Índices e inventario reflejan decisiones actuales; notas fechadas previas permanecen como antecedentes y quedan sustituidas operativamente por este cierre.

| Nº | Criterio literal | Resultado | Evidencia y alcance |
| ---: | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | CU §7: decisiones de alta personal y retorno justifican DA propio. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 enlaza CU-075 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | Cabecera y CU §7 identifican RN/RF-PER, dominio, reglas contextuales y normas. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | CU §7: H2 apoyo, sin importar personas jurídicas o validaciones técnicas históricas. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | §§1–3: nivel funcional sin clases técnicas; RF-000/DOM-002 En revisión conservan su estado. |
| 7 | las actividades tienen un significado claro; | Conforme | §2: nombres humanos y Documentation exacta de los 30 nodos. |
| 8 | la granularidad resulta coherente; | Conforme | §§1–3: identidad personal común, con frontera de funciones, participaciones, Usuario y seguridad. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | §2: 18 Actions con significado y Documentation propios. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía §2: Documentation íntegra local junto a cada paso de construcción. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | §2: ocho decisiones reales de facultad, suficiencia, identidad, admisibilidad, equivalente, confirmación, continuidad y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU §§2/7 y RN/RF-PER sustentan identidad, alta confirmada/revalidada y retorno válido. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | §2: 16 guardas sí/no; desconocimiento esencial no acredita cumplimiento. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | N01–N30 sólo referencias auxiliares, fuera de nombres y Documentation funcionales. |
| 15 | las alternativas relevantes están representadas; | Conforme | §3: equivalente, no confirmación, impedimentos y límites representados; origen independiente/contextual distinguido semánticamente. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | §3: Merge 21 para nueva/existente y Merge 27 para impedimentos, como alternativas. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplica | Sin concurrencia definida ni Fork/Join. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | §3: Merge no sincroniza; Actions con entrada única. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | §3 y CU §2: sin concurrencia técnica, transacción o rollback impuestos. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | §1: Gestor contiene Inicio, solicitud, precisión, confirmación y decisión; Sistema restantes. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | §1: particiones funcionales, sin clases o componentes implícitos. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Gestor mantiene identidad conceptual canónica; partición tiene Documentation contextual propia conforme a NOM-002. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | CU §7: sin Actor por Persona no interactiva, documento, servicio o proveedor inventado. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Cinco impedimentos previos a Merge 27 y hechos/límites tras intento separados. |
| 25 | las cancelaciones se diferencian de los fallos; | Conforme | No confirmación 16 [no] → 25/26; distinta de fallo e impedimento, sin registro. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplica | Sin interrupción definida; Fin es terminación ordinaria de cuatro resultados. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Cuatro comunicaciones finales coherentes con recorrido y estado real de identidad/origen. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Completitud tras registro/histórico o equivalente suficiente; intento no prueba éxito. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | CU §§2/6: identidad conservada distinta de propuesta, función prevista o participación completada. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | CU §§2/6: fallo de comunicación no elimina alta válida; Auditoria no sustituye histórico ni límites prueban rollback. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | CU §2: sin almacenamiento, mecanismo de retorno, interfaz o transacción impuestos. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | CU §7: RN/RF-PER y reglas contextuales trazables con alcance propio; no PRC artificial. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | Guía §2: 30 pasos con tipo, nombre, partición, posición y Documentation, 37 conexiones locales completas. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Guía §1: bloques 1–12, 13–22 y 23–30; flujos creados con ambos extremos existentes. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | §5: imagen revisada independientemente, nombres/guardas legibles y cruces diferenciados. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplica | Sin notas UML; condiciones y alternativas estructuralmente representadas. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | §5: XMI confirma 30 nodos, dos particiones, 37 flujos, 16 guardas y Documentation exacta. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | §5: inspección visual independiente complementada por XMI. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | §2, guía §2 e imagen/XMI representan el mismo comportamiento sin diferencias. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | §5 e inventario §26.238 identifican entregas y cierre material limitado a DA-074. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | §3: diagrama aclara equivalente, confirmación/revalidación, cuatro resultados y continuidad sin participación automática. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-074 y ruta 10-personas-contactos estables conforme a NOM-001. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario §26.239 reflejan DA-074 y guía DA 1.0 Consolidados. |

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
