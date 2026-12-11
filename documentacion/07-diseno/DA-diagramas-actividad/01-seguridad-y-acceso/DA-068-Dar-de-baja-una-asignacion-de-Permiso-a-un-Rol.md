# DA-068 — Dar de baja una asignación de Permiso a un Rol

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-068 — Dar de baja una asignación de Permiso a un Rol.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-068 — Dar de baja una asignación de Permiso a un Rol |
| **Identificador** | DA-068 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Ángel Pastora Pereila |
| **Fecha de creación** | 2026-10-17 |
| **Última revisión** | 2026-10-17 |
| **Descripción** | Representa la baja manual de un PermisoRol concreto, con facultad específica, contexto e identidad, valoración de efectos y admisibilidad, equivalencia, confirmación y revalidación, conservación de la baja e histórico y salidas diferenciadas de no confirmación, impedimento y límites. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · ARQ-000 · DOM-001 · DOM-002 · DOM-003 · RF-000 · PRC-016 · DC-001 · CU-066 · CU-067 · CU-068 · CU-069 · DA-068 |
| **Dependencias** | RF-SEG-001/002 · RN-SEG-001/002/003/004/005 · DOM-003 §§12.9–12.11 · PRC-016 §§3.6/4.5/8.27/8.44–8.49/9.15/14.9 · RF-CAL-001/006 · RN-CAL-001/002 · RN-AUD-001/002/003/004 · RF-CFG-005/RN-CFG-009 cuando Tipo proceda |
| **Palabras clave** | PermisoRol, baja, Rol, Permiso, facultad, ámbito, vigencia, histórico |

**Primera consolidación 2026-10-17:** CU-069, DA-068 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36). Guía CU **0.1 — En elaboración**, con revisión documental completada y materialización/contraste temáticos futuros pendientes. Sin nuevo DS (§26.211).

**Fase de revisión formal iniciada 2026-10-17:** 0.1 — En revisión. Se conserva el cierre material de §26.210 y se revisan propósito, alcance, semántica, fuentes, trazabilidad y normas conforme a ARQ-000 §21.18 antes de decidir la primera consolidación. Las notas fechadas anteriores conservan el estado de su fase.

---

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones, convergencias y fronteras](#3-decisiones-convergencias-y-fronteras)
- [4. Estado y comprobación para construcción](#4-estado-y-comprobación-para-construcción)
- [5. Revisión visual y cierre material](#5-revisión-visual-y-cierre-material)
- [6. Revisión formal y global y primera consolidación](#6-revisión-formal-y-global-y-primera-consolidación)

---

## 1. Alcance y particiones

Nivel funcional o conceptual derivado de [CU-069](../../../05-casos-uso/CU-01-seguridad-acceso/CU-069-Dar-de-baja-una-asignacion-de-Permiso-a-un-Rol.md). Una baja manual de PermisoRol; resto de PRC-016 independiente.

**Documentation exacta del diagrama:**

> Representa la baja manual de un PermisoRol concreto, con facultad específica, contexto e identidad, valoración de efectos y admisibilidad, equivalencia, confirmación y revalidación, conservación de la baja e histórico y salidas diferenciadas de no confirmación, impedimento y límites.

**Partición Administrador del Sistema — Documentation exacta:**

> Representa a quien solicita, precisa y confirma o no confirma la baja manual de un PermisoRol concreto bajo responsabilidad administrativa y facultad específica para su alcance.

**Partición Sistema — Documentation exacta:**

> Representa identificación de PermisoRol, Rol, Permiso y contexto, comprobación de facultad, admisibilidad y equivalencia, presentación y revalidación de propuesta y conservación de baja e histórico, sin eliminar sujetos ni modificar UsuarioRol.

## 2. Nodos y recorrido canónico

N01–N31 son referencias auxiliares, fuera de nombres y Documentation funcionales. Control Flows sin nombre; guardas sólo en salidas de Decision Nodes.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Administrador del Sistema · Initial Node | Inicio | Inicia una solicitud manual de baja de una asignación de Permiso a Rol bajo contexto administrativo identificable. | N02 — Solicitar baja de una asignación de Permiso a Rol |
| N02 | Administrador del Sistema · Action | Solicitar baja de una asignación de Permiso a Rol | Solicita retirar un PermisoRol concreto, sin eliminar el Rol o el Permiso ni dar de baja asignaciones de Rol a Usuario. | N03 — Identificar asignación y contexto de retirada |
| N03 | Sistema · Action | Identificar asignación y contexto de retirada | Identifica PermisoRol, Rol, Permiso y alcance inicial para comprobar facultad específica de retirada sin presumirla por autenticación, posesión del Permiso o facultad de concesión. | N04 — ¿Está autorizada la retirada en su alcance? |
| N04 | Sistema · Decision Node | ¿Está autorizada la retirada en su alcance? | Comprueba facultad del actor para retirar esta asignación y alcance concretos; ausencia, indeterminación o regla esencial desconocida impide continuar sin presumir potestad universal. | [sí] N05 — Precisar motivo, condiciones y efecto de retirada; [no] N28 — Reunir impedimentos previos de retirada |
| N05 | Administrador del Sistema · Action | Precisar motivo, condiciones y efecto de retirada | Precisa relación, motivo cuando proceda, ámbito, Estado, vigencia, Fechas y efecto temporal propuestos, diferenciando ausencia conocida de información esencial desconocida. | N06 — Recuperar asignación, sujetos, reglas y antecedentes |
| N06 | Sistema · Action | Recuperar asignación, sujetos, reglas y antecedentes | Recupera contexto permitido de PermisoRol, Rol, Permiso, condiciones y antecedentes sin modificar relaciones ni revelar información ajena a la facultad disponible. | N07 — ¿Es suficiente el contexto de retirada? |
| N07 | Sistema · Decision Node | ¿Es suficiente el contexto de retirada? | Comprueba información esencial de identidad, facultad, condiciones, efecto temporal y reglas aplicables para valorar la baja sin inventar capacidades o políticas. | [sí] N08 — Contrastar identidad y situación de PermisoRol; [no] N28 — Reunir impedimentos previos de retirada |
| N08 | Sistema · Action | Contrastar identidad y situación de PermisoRol | Contrasta relación concreta y sujetos de seguridad, distinguiendo Estado, vigencia, efecto e histórico; nombres o pareja Rol–Permiso no acreditan por sí solos identidad o baja equivalente. | N09 — ¿Es inequívoca la asignación de Permiso a Rol? |
| N09 | Sistema · Decision Node | ¿Es inequívoca la asignación de Permiso a Rol? | Comprueba correspondencia de PermisoRol y sus sujetos y condiciones sin confundir funciones del dominio, etiquetas o relaciones distintas con la asignación afectada. | [sí] N10 — Valorar admisibilidad, alcance y efectos de retirada; [no] N28 — Reunir impedimentos previos de retirada |
| N10 | Sistema · Action | Valorar admisibilidad, alcance y efectos de retirada | Valora baja, facultad, condiciones y efectos conocidos sobre el Rol compartido y, cuando corresponda, su aptitud como Rol por defecto, sin inventar capacidades obligatorias, sustitución automática o pérdida universal de capacidades. | N11 — ¿Es admisible la baja de PermisoRol propuesta? |
| N11 | Sistema · Decision Node | ¿Es admisible la baja de PermisoRol propuesta? | Comprueba admisibilidad del conjunto y reglas del Rol afectado; falta de sustento esencial o mantenimiento ajeno impide, sin suplirlo mediante confirmación o un número supuesto de Permisos. | [sí] N12 — ¿Existe una baja equivalente completa conservada?; [no] N28 — Reunir impedimentos previos de retirada |
| N12 | Sistema · Decision Node | ¿Existe una baja equivalente completa conservada? | Comprueba misma relación, efecto, condiciones, contexto y conservación histórica exigible; una relación histórica o no aplicable por otro motivo no basta para reconocer baja equivalente. | [sí] N13 — Conservar trazabilidad de baja equivalente; [no] N14 — Presentar propuesta y efectos conocidos de retirada |
| N13 | Sistema · Action | Conservar trazabilidad de baja equivalente | Conserva reconocimiento de baja equivalente completa en alcance permitido sin repetir la retirada, cambiar Fechas o completar antecedentes silenciosamente. | N22 — Reunir baja nueva o equivalente |
| N14 | Sistema · Action | Presentar propuesta y efectos conocidos de retirada | Presenta PermisoRol afectado, alcance, efecto temporal y efectos conocidos con sus límites antes de confirmar, sin atribuir pérdida de toda capacidad coincidente a los Usuarios. | N15 — Confirmar o no confirmar la retirada propuesta |
| N15 | Administrador del Sistema · Action | Confirmar o no confirmar la retirada propuesta | Expresa confirmación o no confirmación de la propuesta concreta presentada sin admitir cambios esenciales silenciosos ni subsanar facultad o regla ausentes. | N16 — ¿Confirma la retirada propuesta? |
| N16 | Administrador del Sistema · Decision Node | ¿Confirma la retirada propuesta? | Distingue confirmación expresa de no confirmación voluntaria previa a aplicar la baja, sin representar fallo, reversión o reactivación de una actuación ya conservada. | [sí] N17 — Revalidar baja y facultad antes de retirar; [no] N26 — Conservar decisión de no retirar |
| N17 | Sistema · Action | Revalidar baja y facultad antes de retirar | Revalida relación, sujetos, reglas, condiciones, efecto temporal, propuesta confirmada y facultad actuales antes de aplicar, sin sobrescribir cambios intervenidos. | N18 — ¿Sigue siendo admisible la retirada confirmada? |
| N18 | Sistema · Decision Node | ¿Sigue siendo admisible la retirada confirmada? | Comprueba continuidad de la propuesta conjunta; cambio esencial, baja equivalente surgida, pérdida de facultad o indeterminación impide aplicar la propuesta anterior. | [sí] N19 — Dar de baja el PermisoRol confirmado; [no] N28 — Reunir impedimentos previos de retirada |
| N19 | Sistema · Action | Dar de baja el PermisoRol confirmado | Aplica la baja sólo a la asignación confirmada en condiciones admitidas, sin eliminación física, retirada de otras relaciones o modificación de Rol, Permiso y UsuarioRol. | N20 — Conservar efectos, condiciones y trazabilidad de baja |
| N20 | Sistema · Action | Conservar efectos, condiciones y trazabilidad de baja | Conserva situación anterior y posterior, condiciones, efecto, Fechas, motivo cuando proceda, origen y actor exigibles, sin confundir intento o recepción con conservación completa. | N21 — Preservar el histórico funcional de la asignación |
| N21 | Sistema · Action | Preservar el histórico funcional de la asignación | Preserva qué Permiso correspondía al Rol, en qué contexto y periodo y cuándo dejó de resultar válido; Auditoria complementa sin sustituir histórico ni reconstruir pasado desde el Estado actual. | N22 — Reunir baja nueva o equivalente |
| N22 | Sistema · Merge Node | Reunir baja nueva o equivalente | Reúne baja nueva con histórico o equivalente completo como alternativas sin concurrencia antes de comprobar alcance efectivamente conservado. | N23 — ¿Se ha conservado la baja con el alcance exigible? |
| N23 | Sistema · Decision Node | ¿Se ha conservado la baja con el alcance exigible? | Comprueba baja o equivalente, efecto, condiciones, Fechas, origen, actor e histórico o trazabilidad exigibles, distinguiendo completitud de parcialidad, fallo o indeterminación esenciales. | [sí] N24 — Comunicar baja y alcance conservados; [no] N25 — Comunicar alcance conocido y límites de baja |
| N24 | Sistema · Action | Comunicar baja y alcance conservados | Comunica baja nueva o equivalente y alcance efectivo sin afirmar eliminación del Permiso, retirada universal de capacidades, desactivación de Usuario o cambio de autenticación. | N31 — Fin |
| N25 | Sistema · Action | Comunicar alcance conocido y límites de baja | Comunica hechos conocidos y límites esenciales sin afirmar completitud, ausencia absoluta de efectos o reversión y reparación automáticas. | N31 — Fin |
| N26 | Sistema · Action | Conservar decisión de no retirar | Conserva no confirmación y trazabilidad permitidas sin aplicar la baja de esta propuesta ni alterar asignaciones anteriores. | N27 — Comunicar retirada no confirmada |
| N27 | Sistema · Action | Comunicar retirada no confirmada | Comunica que la propuesta de retirada no se aplicó por no confirmación previa, distinguiéndola de fallo, impedimento o reversión posterior. | N31 — Fin |
| N28 | Sistema · Merge Node | Reunir impedimentos previos de retirada | Reúne falta de facultad, contexto insuficiente, relación ambigua, propuesta inadmisible o pérdida de continuidad como alternativas anteriores a aplicar la baja. | N29 — Conservar motivo de retirada impedida |
| N29 | Sistema · Action | Conservar motivo de retirada impedida | Conserva motivo y trazabilidad permitidos sin dar de baja, ampliar, reactivar, sustituir o reparar asignaciones para eludir el impedimento. | N30 — Comunicar retirada impedida |
| N30 | Sistema · Action | Comunicar retirada impedida | Comunica impedimento y límites permitidos sin revelar datos ajenos o atribuir una baja y pérdida de capacidades no conservadas. | N31 — Fin |
| N31 | Sistema · Activity Final Node | Fin | Finaliza con baja nueva o equivalente y alcance conservados, límites, propuesta no confirmada o retirada impedida, sin extender el resultado a pérdida universal de capacidades. | Sin salida |

## 3. Decisiones, convergencias y fronteras

31 nodos, dos particiones, 38 Control Flows, ocho decisiones, dos Merge y dieciséis guardas. Administrador del Sistema contiene Inicio/solicitud/precisión/confirmación/decisión de confirmación (1/2/5/15/16); Sistema restantes. Cada Action una entrada y una salida; decisiones una entrada y dos salidas sí/no; Merge múltiples alternativas y una salida. Inicio sin entrada; Fin recibe cuatro flujos y no tiene salida. Sólo decisiones llevan guardas.

Baja equivalente 12 [sí] → 13 → Merge 22 sin aplicar 19. Nueva propuesta 12 [no] → 14 → 15/16, con confirmación antes de revalidación 17/18 y baja 19. Efectos 20 e histórico 21 antes de Merge 22 y comprobación 23; salida completa 24 o límites 25. No confirmación 16 [no] → 26 → 27. Cinco impedimentos desde 4/7/9/11/18 confluyen en Merge 28 antes de 29/30. Las comunicaciones 24/25/27/30 alcanzan explícitamente Fin 31. Sin Fork/Join, espera, bucle, cancelación o interrupción definidos.

Valorar admisibilidad, alcance y efectos de retirada incluye compatibilidad con aptitud del Rol por defecto cuando corresponda; no exige contar un número universal de Permisos, sustituir capacidades o mantener UsuarioRol mediante esta baja. Otros Roles/asignaciones pueden conservar capacidades coincidentes. Histórico funcional independiente de Auditoria; parcialidad/fallo no acredita completitud, ausencia de efectos o reversión.

## 4. Estado y comprobación para construcción

**Primera consolidación 2026-10-17:** CU-069, DA-068 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36). Guía CU **0.1 — En elaboración**, con revisión documental completada y materialización/contraste temáticos futuros pendientes. Sin nuevo DS (§26.211).

## 5. Revisión visual y cierre material

**Cierre material 2026-10-17:** DA-068 — Dar de baja una asignación de Permiso a un Rol, imagen y fav(3).xmi conformes: 31 nodos, dos particiones, 38 Control Flows y dieciséis guardas. Nombres, tipos, Documentation, pertenencias, extremos y guardas coinciden con fuente y guía. Sin correcciones materiales pendientes. CU-069, DA-068 y guías mantienen 0.1 En elaboración; pendientes revisión formal/global y fase En revisión guardada antes de primera consolidación (§26.210).

**Entrega contrastada:** DA-068 — Dar de baja una asignación de Permiso a un Rol.jpg y fav(3).xmi, recibidos el 2026-10-17. Imagen abierta y revisada independientemente pese al aviso inicial de ruta ausente. Sufijo automático del XMI no considerado error de nomenclatura. Adjuntos conservados sin modificación.

**Contraste documental y estructural:** 31 nodos —un Initial Node, diecinueve Actions, ocho Decision Nodes, dos Merge Nodes y un Activity Final Node—, dos particiones, 38 Control Flows tanto en modelo como en representación y dieciséis guardas sí/no. Nombres, tipos, pertenencia de los nodos, extremos de todos los flujos y guardas coinciden con la tabla canónica y la guía. Documentation del diagrama, las dos particiones y los 31 nodos conforme. Sin flujos omitidos, adicionales o con nombre.

Administrador del Sistema contiene Inicio, Solicitar baja de una asignación de Permiso a Rol, Precisar motivo, condiciones y efecto de retirada, Confirmar o no confirmar la retirada propuesta y ¿Confirma la retirada propuesta?; Sistema contiene los demás nodos. Guía comprobada en sus 31 pasos con Documentation exacta, tipos, particiones y las 38 conexiones. No se acredita materialización por semejanza con DA-067: se comprueba específicamente DA-068.

**Orden y recorridos:** facultad, suficiencia e identidad preceden a valoración. Baja equivalente completa conduce a Conservar trazabilidad de baja equivalente y Merge Reunir baja nueva o equivalente sin aplicar otra retirada. Nueva propuesta se presenta antes de confirmar y revalidar; sólo continuidad admisible alcanza Dar de baja el PermisoRol confirmado. Efectos, condiciones e histórico se conservan antes de reunir con la vía equivalente y comprobar alcance. No confirmación conserva decisión y comunica sin aplicar baja. Cinco impedimentos previos confluyen en Reunir impedimentos previos de retirada antes de conservar/comunicar motivo. Completitud, límites, no confirmación e impedimento alcanzan Fin con cuatro conexiones explícitas sin guarda. Sin Fork/Join, bucle, espera o interrupción definidos.

La baja afecta a una asignación concreta, no elimina el Permiso ni UsuarioRol y no prueba pérdida universal de capacidades. Valorar admisibilidad contempla la aptitud del Rol por defecto cuando corresponda conforme a reglas responsables, sin catálogo obligatorio, número universal de Permisos o sustitución automática. Conservación parcial o indeterminada conduce a hechos conocidos y límites, sin éxito ficticio o reversión supuesta. Histórico funcional independiente de Auditoria.

**Revisión visual independiente:** nombres íntegros y legibles, dieciséis guardas visibles y particiones delimitadas. Cruces diferenciados de convergencias por trazado y saltos; rama equivalente, confirmación/revalidación, cinco impedimentos, no confirmación y cuatro comunicaciones finales se siguen sin recortes ni ambigüedades relevantes. La imagen acredita legibilidad y el XMI campos y estructura; ninguno sustituye al otro. No se requieren ajustes gráficos.

**Estado:** contraste material de DA-068 cerrado. CU-069, DA-068 y guías conservan 0.1 En elaboración; revisión formal/global con fuentes vigentes y fase En revisión guardada pendientes antes de consolidar. No se requiere otra imagen o XMI de DA-068 mientras no cambie el modelo. Guía CU con materialización temática futura independiente. DS evaluado sin identificador nuevo; DC-031 sigue pausado. Cierres CU-067/DA-066/DS-018 y CU-068/DA-067 conservados. Conformidad limitada a DA-068, sin extenderla automáticamente a otros diagramas incluidos en la exportación.


## 6. Revisión formal y global y primera consolidación

**Primera consolidación 2026-10-17:** CU-069, DA-068 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36). Guía CU **0.1 — En elaboración**, con revisión documental completada y materialización/contraste temáticos futuros pendientes. Sin nuevo DS (§26.211).

**Fase diferenciada y normas:** CU-069, DA-068 y guía DA se guardaron como 0.1 En revisión antes de completar esta revisión y decidir la primera consolidación. Aplicados CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §14.4, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. El cierre material de §26.210 no sustituye la revisión global. Notas fechadas anteriores conservadas como antecedentes, sustituidas operativamente por este cierre.

**Contraste con fuentes vigentes:** DOM-001 1.4, DOM-003 1.6, PRC-016 1.2 y DC-001 sustentan conceptos y relaciones; RF-SEG-001/002 y RN-SEG-001/002/003/004/005 sustentan autorización, asignaciones y trazabilidad. RF-000 y DOM-002 conservan 0.9 En revisión, sin consolidación implícita por este derivado. PRC-016 §§3.6/4.5/8.27/9.15/14.9 define inicio, retirada e histórico. §§8.44–8.49 mantiene trazabilidad e independencia de asignaciones. DOM-003 §§12.10/12.11 y DC-001 §§7.4/7.5/8.1 conservan exactamente un Rol y un Permiso por PermisoRol, multiplicidades 0..* y clase ordinaria con asociaciones.

**Unidad, identidad y facultad:** baja administrativa manual de una relación identificada, distinta de eliminar Rol/Permiso, modificar/reactivar, gestionar todas las asignaciones o dar de baja UsuarioRol. Actor atribuido expresamente según CU-000 §9.5 bis. Poseer el Permiso, concederlo o estar autenticado no acredita facultad específica de retirada. Actor/asignador y Usuarios potencialmente afectados se distinguen. Coincidencia del Rol del actor exige reglas responsables, sin permiso/prohibición universal de autorretirada, delegación, jerarquía o segundo aprobador inventados. Relación, sujetos, ámbito, Estado, vigencia y efecto temporal identificables; nombres o pareja Rol–Permiso no sustituyen identidad.

**Efectos y Rol por defecto:** la baja deja de contribuir a través del PermisoRol afectado, sin modificar automáticamente otras asignaciones. Otras relaciones válidas pueden mantener capacidad coincidente, sin convertir por ello esta baja en fallida. No inferir eliminación del Permiso, pérdida universal de capacidades o efectos limitados ficticiamente a un Usuario elegido. Si afecta al Rol por defecto, admisibilidad y revalidación consideran su aptitud y acceso previsto conforme a RN-SEG-002 y reglas responsables. No se deduce aptitud por conservar UsuarioRol o contar Permisos, ni se inventa catálogo obligatorio, número universal, capacidad sustituta o automatismo de reparación. Falta de sustento esencial impide propuesta. CU-069 no modifica Configuracion/UsuarioRol ni reproduce la garantía de establecimiento de CU-067.

**Equivalencia, confirmación y continuidad:** baja equivalente completa exige misma relación, efecto, condiciones, contexto e histórico/trazabilidad exigibles; antecedente histórico, futuro, caducado o no aplicable por otro motivo no basta. No repetir baja, cambiar Fechas o reparar antecedentes en silencio. Nueva propuesta se presenta y confirma antes de revalidar y aplicar. No confirmación termina sin baja. Cambio esencial, equivalente surgido, pérdida de facultad o indeterminación impide propuesta anterior; una distinta exige valoración y confirmación propias. Sin bloqueo, transacción, rollback, espera, reintento o cola impuestos.

**Temporalidad, histórico y resultados:** RF-CAL-001/006 y RN-CAL-001/002 distinguen Fecha funcional de marcas técnicas; Estado, vigencia, efecto e histórico son diferentes. Sin baja inmediata, retroactividad, agenda, extremos o zona horaria universales. Tipo sólo cuando proceda por RF-CFG-005/RN-CFG-009, sin ramas históricas fijas ni etiquetas convertidas en capacidades. RN-AUD-001/002/003/004 y PRC-016 exigen situación anterior/posterior, contexto, Fechas, origen y actor real cuando corresponda. Auditoria complementa sin sustituir histórico. Parcialidad/fallo/indeterminación esenciales sólo acreditan hechos conocidos y límites; no completitud ficticia, ausencia absoluta de efectos o reversión automática. Comunicación fallida posterior no borra baja válida. No se reinterpretan autorizaciones pasadas ni hechos académicos desde Permisos actuales.

**Contraste histórico:** CU §7 identifica H2, 03-INVENTARIO-CLASES.md y Relaciones_Unificadas.md, clases 31/32/36 como apoyo relacional. La baja se sustenta en fuentes activas, sin importar unicidad técnica histórica, claves/índices, RESTRICT/SET NULL, ramas fijas o asignador nulo como dispensa de trazabilidad. DC-001 mantiene clase ordinaria sin adoptar Association Class por terminología antigua. IFH/IFAR conserva procedencia sin nueva fuente externa. No se exige consultar el histórico para comprender el caso.

**DA y guía:** 31 nodos, dos particiones, 38 flujos, ocho decisiones, dos Merge y dieciséis guardas. Administrador contiene Inicio/solicitud/precisión/confirmación/decisión; Sistema restantes. Baja equivalente y nueva convergen tras conservación; cinco impedimentos previos se reúnen antes de conservar/comunicar motivo. Cada Action una entrada/salida; decisiones una entrada y dos salidas; Merge como alternativas, sin sincronización. Cuatro comunicaciones llegan a Fin. Diez recorridos estructurales comprobados: baja nueva sólo tras presentación, confirmación y revalidación; equivalencia, no confirmación e impedimento no aplican otra baja. Sin Fork/Join, bucle, espera o interrupción. No confirmación diferenciada de fallo conforme al criterio DA 25. Documentation exacta local y conexiones de guía coincidentes.

**Material cerrado y representaciones:** imagen DA-068 y fav(3).xmi de 2026-10-17 revisados en §26.210, DA §5 y guía §4. Nombres, Documentation de diagrama/particiones/nodos, tipos, pertenencias, extremos y guardas conformes. Imagen revisada independientemente, legible y con cruces/convergencias diferenciados. Revisión formal sin cambios de campos UML ni grafo, por lo que no requiere otra imagen/XMI. Conformidad limitada a DA-068, no al resto de la exportación. Sufijos automáticos no son errores documentales.

Futura vista temática CU evaluada con Actor canónico, Use Case y Association reutilizados, sin UCD individual aislado. Revisión documental de guía CU completada con nombres/extremos/Documentation coincidentes; materialización y contraste temáticos siguen pendientes sin acreditación implícita por DA. Sin include/extend/generalización por contexto compartido o antecedencia temporal. DS evaluado según DS-000 §§5/6.1: el orden funcional resulta claro sin colaboración temporal adicional suficientemente definida ahora; reevaluable ante mensajes, integración o efectos coordinados concretos, sin inventar servicio/proveedor/aprobador. Sin identificador DS nuevo.

**Revisión global:** propósito, alcance, estructura, coherencia interna y CU/DA/guías, fuentes, dependencias, referencias, rutas/enlaces, terminología, ejemplos, pendientes, fechas, versiones, estados y trazabilidad comprobados según ARQ-000 §21.18. NOM-004 conserva fuente y guía separadas; NOM-002 mantiene identidad entre vistas. Índices e inventario actualizados. Cierres CU-067/DA-066/DS-018 y CU-068/DA-067 conservados; futuras vistas CU, resto de PRC-016 y pausa DC-031 independientes. No se inicia implementación técnica, datos, atributos o métodos.

| Nº | Criterio literal | Resultado | Evidencia |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | CU §7: condiciones y alternativas de baja, confirmación/revalidación y conservación justifican el DA. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1: CU-069 enlazado como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | Cabecera y CU §7 identifican DOM/RF/RN, PRC-016, DC-001 y normas. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | CU §7: H2 como apoyo; baja activa se sustenta en PRC-016, no en reglas técnicas históricas. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | §§1–3: sin persistencia o diseño técnico; madurez RF-000/DOM-002 En revisión preservada. |
| 7 | las actividades tienen un significado claro; | Conforme | §2: 31 nodos con nombres funcionales y Documentation exacta. |
| 8 | la granularidad resulta coherente; | Conforme | §§1–3: una baja concreta, sin macrogestión de seguridad ni objetivo por cada control. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | §2: las diecinueve Actions disponen de Documentation exacta junto a su definición. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía §2 incorpora Documentation al crear cada elemento. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | §2: ocho decisiones reales de facultad, suficiencia, identidad, admisibilidad, equivalencia, confirmación, continuidad y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU §§2/7 y PRC-016 §§3.6/4.5/8.27/9.15/14.9 sustentan baja, condiciones e histórico. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | §2: dieciséis guardas sí/no; desconocimiento esencial no se trata como conformidad. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | N01–N31 son referencias auxiliares, fuera de nombres y Documentation funcionales. |
| 15 | las alternativas relevantes están representadas; | Conforme | Baja equivalente, nueva propuesta, no confirmación, impedimentos y límites están representados. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | §3: Merge Reunir baja nueva o equivalente y Reunir impedimentos previos de retirada unen alternativas. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | No concurrencia definida ni Fork/Join. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | §3: dos Merge sin sincronización implícita ni múltiples entradas a Actions. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | No se introduce concurrencia o mecanismo técnico de baja/conservación. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | §§1/3: Administrador contiene Inicio/solicitud/precisión/confirmación/decisión; Sistema restantes. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | §1: particiones funcionales no crean clases, servicios o componentes. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Actor canónico reutilizable según guía CU; partición externa no duplica Actor por Rol o vista. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | CU §7: sin Actor de afectados, proveedor, servicio o segundo aprobador inventado. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Cinco impedimentos previos se reúnen antes de conservar/comunicar motivo; límites de conservación tienen salida propia. |
| 25 | las cancelaciones se diferencian de los fallos; | Conforme | Confirmar o no confirmar conduce a no retirada voluntaria previa, distinta de fallo, impedimento, baja aplicada o reversión. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | No interrupción definida; Fin termina ordinariamente los cuatro resultados. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Las cuatro comunicaciones finales corresponden al resultado derivado del recorrido. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Comprobación de alcance exige conservación efectiva; intento no acredita éxito. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | CU §§2/6 y nodos de conservación diferencian efecto/Estado efectivos de solicitud o intento de baja. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Límites no revierten hechos; Auditoria no sustituye histórico; fallo posterior de comunicación no borra baja válida. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | CU §2: sin transacción, rollback, bloqueo, cola, agenda o persistencia impuestos. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | CU §7: PRC-016, RF-SEG, RN-SEG/RN-AUD, DOM, DC-001, temporalidad y normas trazables; DS evaluado. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | Guía: 31 pasos con nombre, tipo, partición, Documentation y 38 conexiones con extremos y guardas locales. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Guía §1: bloques 1–12, 13–23 y 24–31, con conexiones cuando existen ambos extremos. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | §5: imagen revisada con nombres íntegros, dieciséis guardas y cruces diferenciados de convergencias. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | Sin notas UML; ningún comportamiento estructural se sustituye por anotación. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | §5: fav(3).xmi confirma 31 nodos, 38 flujos, 16 guardas, tipos, particiones y Documentation. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | §5 documenta revisión visual independiente, complementada por XMI. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente §2, guía §2 y modelo materialmente contrastado coinciden. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | §5 e inventario §26.210 identifican entrega y evidencia material; revisión formal conserva trazabilidad. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | §3 aclara baja nueva/equivalente, no confirmación, revalidación, impedimentos y límites con convergencias explícitas. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | Identificador DA-068 y ruta estable en 01-seguridad-y-acceso conforme a NOM-001. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario §26.211 reflejan DA-068 y guía 1.0 Consolidados. |

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
