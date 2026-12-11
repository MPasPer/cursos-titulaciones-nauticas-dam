# DA-067 — Asignar un Permiso a un Rol

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-067 — Asignar un Permiso a un Rol.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-067 — Asignar un Permiso a un Rol |
| **Identificador** | DA-067 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Ángel Pastora Pereila |
| **Fecha de creación** | 2026-10-16 |
| **Última revisión** | 2026-10-17 |
| **Descripción** | Representa una asignación manual de Permiso a Rol con facultad específica de concesión, identificación de sujetos y contexto, admisibilidad y equivalencia, propuesta confirmada y revalidada y conservación de PermisoRol e histórico, diferenciando no confirmación, impedimento y límites. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · ARQ-000 · DOM-001 · DOM-002 · DOM-003 · RF-000 · PRC-016 · DC-001 · CU-001 · CU-002 · CU-003 · CU-004 · CU-005 · CU-023 · CU-052 · CU-066 · CU-067 · CU-068 · DA-067 |
| **Dependencias** | RF-SEG-001/002 · RN-SEG-001/002/003/004/005 · DOM-003 §§12.9/12.10/12.11 · PRC-016 §§3.5/8.22–8.25/9.6–9.9/8.44–8.47 · RF-CAL-001/006 · RN-CAL-001/002 · RN-AUD-001/002/003/004 · RF-CFG-005/RN-CFG-009 cuando Tipo proceda |
| **Palabras clave** | PermisoRol, Rol, Permiso, concesión, ámbito, vigencia, confirmación, histórico |


**Actualización terminológica 2026-10-16:** se utiliza «por defecto» para los valores de Configuracion. El UsuarioRol del Rol por defecto se mantiene diferenciado de la referencia configurada; Configuracion puede aportar valores por defecto para sus distintos ámbitos responsables. La corrección conserva reglas, participantes, orden, tipos, extremos y estructura de los diagramas, y actualiza nombres, guardas y Documentation cuando contenían la denominación anterior. Los cierres materiales previos acreditan la redacción exportada en aquel momento; la nueva rotulación y Documentation de DA-066 requieren traslado al modelo y recontraste antes de afirmar coincidencia exacta actual. DS-018 sigue 0.1 En elaboración y su construcción continúa con la guía corregida. DA-067 sigue 0.1 En elaboración; su paso de valoración de efectos usa ya «Rol por defecto». No se añade un DS de CU-068 ni se inicia diseño técnico de Configuracion.

**Cierre material 2026-10-17:** DA-067 — Asignar un Permiso a un Rol, imagen y fav(1).xmi conformes: 31 nodos, dos particiones, 38 Control Flows y dieciséis guardas. Nombres, tipos, pertenencias, extremos y Documentation coinciden con fuente y guía. Sin correcciones materiales pendientes. CU-068, DA-067 y sus guías mantienen 0.1 En elaboración; pendientes revisión formal/global y fase En revisión antes de primera consolidación (§26.204).

**Fase de revisión formal iniciada 2026-10-17:** 0.1 — En revisión. Contraste material cerrado en §26.204; se revisan globalmente fuentes, semántica, trazabilidad, estructura y normas conforme a ARQ-000 §21.18 antes de la primera consolidación. Los estados fechados anteriores se conservan como antecedentes.

**Primera consolidación 2026-10-17:** CU-068, DA-067 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36). Guía CU **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste temáticos pendientes. No se añade DS de CU-068 (§26.205).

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

Nivel funcional o conceptual derivado de [CU-068](../../../05-casos-uso/CU-01-seguridad-acceso/CU-068-Asignar-un-Permiso-a-un-Rol.md). Una asignación manual de PermisoRol, no administración completa de PRC-016.

**Documentation exacta del diagrama:**

> Representa una asignación manual de Permiso a Rol con facultad específica de concesión, identificación de sujetos y contexto, admisibilidad y equivalencia, propuesta confirmada y revalidada y conservación de PermisoRol e histórico, diferenciando no confirmación, impedimento y límites.

**Partición Administrador del Sistema — Documentation exacta:**

> Representa a quien solicita, precisa y confirma o no confirma una asignación manual de Permiso a Rol bajo responsabilidad administrativa y facultad específicas para el alcance propuesto.

**Partición Sistema — Documentation exacta:**

> Representa identificación de Rol, Permiso y contexto, valoración de facultad y admisibilidad, equivalencia, presentación y revalidación de propuesta y conservación de PermisoRol e histórico sin conceder capacidades universales o modificar UsuarioRol.

## 2. Nodos y recorrido canónico

N01–N31 referencias auxiliares fuera de nombres/Documentation. Control Flows sin nombre, guardas sólo en salidas de Decision Nodes.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Administrador del Sistema · Initial Node | Inicio | Inicia una solicitud manual de asignación de Permiso a Rol bajo contexto administrativo verificable. | N02 — Solicitar asignación de Permiso a Rol |
| N02 | Administrador del Sistema · Action | Solicitar asignación de Permiso a Rol | Solicita incorporar un Permiso existente a un Rol existente sin crear sujetos, asignar Roles a Usuarios o ejecutar operaciones protegidas. | N03 — Identificar Rol, Permiso y contexto de concesión |
| N03 | Sistema · Action | Identificar Rol, Permiso y contexto de concesión | Identifica sujetos, necesidad y alcance propuestos para comprobar facultad de concesión sin presumirla por el nombre administrativo o la posesión del Permiso. | N04 — ¿Está autorizada la concesión en su alcance? |
| N04 | Sistema · Decision Node | ¿Está autorizada la concesión en su alcance? | Comprueba facultad del actor para conceder este Permiso al Rol y contexto concretos; ausencia, indeterminación o regla esencial desconocida impide sin presumir delegación universal. | [sí] N05 — Precisar condiciones, ámbito y vigencia de concesión; [no] N28 — Reunir impedimentos de concesión |
| N05 | Administrador del Sistema · Action | Precisar condiciones, ámbito y vigencia de concesión | Precisa Rol, Permiso, necesidad, ámbito, Estado, vigencia, Fechas y origen pertinentes, diferenciando ausencia conocida de información esencial desconocida. | N06 — Recuperar sujetos, reglas y PermisoRol previos |
| N06 | Sistema · Action | Recuperar sujetos, reglas y PermisoRol previos | Recupera Rol, Permiso, condiciones, reglas y asignaciones anteriores en el alcance permitido sin revelar datos ajenos o eludir mantenimiento mediante otra alta. | N07 — ¿Es suficiente el contexto de concesión? |
| N07 | Sistema · Decision Node | ¿Es suficiente el contexto de concesión? | Comprueba información esencial de sujetos, necesidad, facultad, ámbito, condiciones y temporalidad para valorar la propuesta sin inventar Permisos o reglas. | [sí] N08 — Contrastar identidades y significado de Rol y Permiso; [no] N28 — Reunir impedimentos de concesión |
| N08 | Sistema · Action | Contrastar identidades y significado de Rol y Permiso | Contrasta Rol y Permiso inequívocos y su significado de seguridad, sin convertir funciones del dominio o etiquetas de Tipo en capacidades nuevas. | N09 — ¿Son inequívocos el Rol y el Permiso de seguridad? |
| N09 | Sistema · Decision Node | ¿Son inequívocos el Rol y el Permiso de seguridad? | Comprueba correspondencia de sujetos y capacidad concreta; nombre coincidente, función académica u operativa o etiqueta no acreditan identidad y significado. | [sí] N10 — Valorar admisibilidad, alcance y efectos de concesión; [no] N28 — Reunir impedimentos de concesión |
| N10 | Sistema · Action | Valorar admisibilidad, alcance y efectos de concesión | Valora sujetos, facultad, condiciones, antecedentes y efectos conocidos sobre capacidades derivadas del Rol, incluido su uso como Rol por defecto configurado cuando corresponda, sin deducir acceso universal de los Usuarios. | N11 — ¿Es admisible la asignación de Permiso propuesta? |
| N11 | Sistema · Decision Node | ¿Es admisible la asignación de Permiso propuesta? | Distingue propuesta conjunta permitida de incompatibilidad, información esencial indeterminada o mantenimiento ajeno, sin usar confirmación futura para suplir falta de facultad. | [sí] N12 — ¿Existe un PermisoRol equivalente completo y aplicable?; [no] N28 — Reunir impedimentos de concesión |
| N12 | Sistema · Decision Node | ¿Existe un PermisoRol equivalente completo y aplicable? | Comprueba Rol, Permiso, ámbito, vigencia, Estado y contexto efectivamente conservados; no permite duplicidad funcional ni equivalencia basada sólo en nombres o antecedentes históricos. | [sí] N13 — Conservar trazabilidad de PermisoRol equivalente; [no] N14 — Presentar propuesta, alcance y efectos conocidos |
| N13 | Sistema · Action | Conservar trazabilidad de PermisoRol equivalente | Conserva reconocimiento de equivalencia completa en alcance permitido sin crear relación redundante, reactivar, ampliar condiciones o alterar significado del Permiso. | N22 — Reunir PermisoRol nuevo o equivalente |
| N14 | Sistema · Action | Presentar propuesta, alcance y efectos conocidos | Presenta Rol, Permiso, condiciones, alcance y efectos conocidos de la concesión con sus límites, sin afirmar que todos los Usuarios obtendrán capacidad en cualquier contexto. | N15 — Confirmar o no confirmar la concesión propuesta |
| N15 | Administrador del Sistema · Action | Confirmar o no confirmar la concesión propuesta | Expresa confirmación o no confirmación de la propuesta concreta presentada, sin aceptar cambios esenciales silenciosos ni subsanar regla o facultad ausentes. | N16 — ¿Confirma la concesión propuesta? |
| N16 | Administrador del Sistema · Decision Node | ¿Confirma la concesión propuesta? | Distingue confirmación expresa de no confirmación voluntaria previa a crear PermisoRol, sin representar fallo, retirada o reversión de una relación ya conservada. | [sí] N17 — Revalidar propuesta y facultad antes de conceder; [no] N26 — Conservar decisión de no conceder |
| N17 | Sistema · Action | Revalidar propuesta y facultad antes de conceder | Revalida Rol, Permiso, reglas, condiciones, efectos conocidos, propuesta confirmada, facultad de concesión y antecedentes actuales antes de crear sin sobrescribir cambios intervenidos. | N18 — ¿Sigue siendo admisible crear el PermisoRol confirmado? |
| N18 | Sistema · Decision Node | ¿Sigue siendo admisible crear el PermisoRol confirmado? | Comprueba continuidad del conjunto confirmado; cambio esencial, pérdida de facultad, equivalente surgido o indeterminación impide la propuesta anterior sin duplicar o ampliar alcance. | [sí] N19 — Registrar nueva asignación PermisoRol; [no] N28 — Reunir impedimentos de concesión |
| N19 | Sistema · Action | Registrar nueva asignación PermisoRol | Registra una asignación nueva admisible entre exactamente un Rol y un Permiso con alcance confirmado, sin crear sujetos, copiar Permisos a Usuarios o modificar UsuarioRol. | N20 — Conservar condiciones, origen y trazabilidad de concesión |
| N20 | Sistema · Action | Conservar condiciones, origen y trazabilidad de concesión | Conserva condiciones, ámbito, Estado, vigencia, Fechas funcionales, origen y actor o asignador exigibles sin presentar solicitud o recepción como conservación completa. | N21 — Preservar el histórico funcional de PermisoRol |
| N21 | Sistema · Action | Preservar el histórico funcional de PermisoRol | Preserva información para interpretar qué Permisos correspondían al Rol en su contexto anterior, independientemente de Auditoria y sin reconstruir el pasado desde el Estado actual. | N22 — Reunir PermisoRol nuevo o equivalente |
| N22 | Sistema · Merge Node | Reunir PermisoRol nuevo o equivalente | Reúne asignación nueva o equivalente completo como alternativas sin concurrencia antes de comprobar conservación exigible. | N23 — ¿Se ha conservado el alcance exigible de PermisoRol? |
| N23 | Sistema · Decision Node | ¿Se ha conservado el alcance exigible de PermisoRol? | Comprueba asignación o equivalente y condiciones, Fechas, origen, asignador e histórico o trazabilidad exigibles, diferenciando completitud de fallo, parcialidad o indeterminación esenciales. | [sí] N24 — Comunicar concesión y alcance conservados; [no] N25 — Comunicar límites de conservación de concesión |
| N24 | Sistema · Action | Comunicar concesión y alcance conservados | Comunica PermisoRol nuevo o equivalente y alcance efectivamente conservados sin atribuir autorización universal, habilitación funcional, sesión o validez de operaciones futuras. | N31 — Fin |
| N25 | Sistema · Action | Comunicar límites de conservación de concesión | Comunica hechos conocidos y límites esenciales sin afirmar resultado completo, ausencia absoluta de efectos o reversión y reparación automáticas. | N31 — Fin |
| N26 | Sistema · Action | Conservar decisión de no conceder | Conserva no confirmación y trazabilidad permitidas sin crear PermisoRol por la propuesta ni retirar o modificar relaciones anteriores. | N27 — Comunicar concesión no confirmada |
| N27 | Sistema · Action | Comunicar concesión no confirmada | Comunica que la propuesta nueva no se aplicó por no confirmación previa, sin confundirlo con fallo, retirada de Permisos o reversión posterior. | N31 — Fin |
| N28 | Sistema · Merge Node | Reunir impedimentos de concesión | Reúne falta de facultad, contexto insuficiente, sujetos ambiguos, propuesta inadmisible o pérdida de sustento antes de crear como alternativas previas a la concesión. | N29 — Conservar motivo de concesión impedida |
| N29 | Sistema · Action | Conservar motivo de concesión impedida | Conserva motivo y trazabilidad permitidos sin crear sujetos o relaciones ficticias, reactivar, ampliar, duplicar o reparar asignaciones anteriores. | N30 — Comunicar concesión impedida |
| N30 | Sistema · Action | Comunicar concesión impedida | Comunica impedimento y límites permitidos sin revelar datos ajenos ni atribuir una asignación o capacidades no conservadas. | N31 — Fin |
| N31 | Sistema · Activity Final Node | Fin | Finaliza con PermisoRol nuevo o equivalente conservado, límites, propuesta no confirmada o concesión impedida, sin extender el resultado a autorización o acceso universales. | Sin salida |

## 3. Decisiones, convergencias y fronteras

31 nodos, dos particiones, 38 Control Flows, ocho decisiones, dos Merge y dieciséis guardas. Administrador del Sistema contiene 1/2/5/15/16; Sistema restantes. Cada Action una entrada y una salida, decisiones una entrada y dos salidas sí/no. Inicio sin entrada, Fin sin salida y cuatro entradas. Sólo decisiones llevan guardas; precisión hacia recuperación y recuperación hacia suficiencia sin guarda.

Valoración N10 contempla efectos conocidos de la concesión sin acceso universal inferido; presentación N14 antes de confirmación N15/N16. Revalidación N17/N18 antes de registro N19. Merge N22 reúne equivalente N13 y nueva relación con histórico N21. Comprobación N23 conduce a comunicación completa N24 o límites N25. No confirmación N16 [no] → N26 → N27. Merge N28 reúne cinco impedimentos desde N04/N07/N09/N11/N18; N29/N30 conserva/comunica motivo. Las comunicaciones N24/N25/N27/N30 alcanzan Fin N31. Sin Fork/Join, espera, bucle, cancelación o interrupción definidos.

Facultad para conceder distinta de poseer Permiso; Rol por defecto configurado no autoriza cualquier concesión ni este alta cambia UsuarioRol. Equivalencia contextual no se reduce a pareja técnica. Otros Roles pueden compartir el mismo Permiso sin duplicarlo como concepto. Parcialidad o fallo esencial no acredita resultado completo o rollback; histórico funcional independiente de Auditoria.

## 4. Estado y comprobación para construcción

**Primera consolidación 2026-10-17:** CU-068, DA-067 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36). Guía CU **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste temáticos pendientes. No se añade DS de CU-068 (§26.205).

## 5. Revisión visual y cierre material

**Cierre material 2026-10-17:** DA-067 — Asignar un Permiso a un Rol, imagen y fav(1).xmi conformes: 31 nodos, dos particiones, 38 Control Flows y dieciséis guardas. Nombres, tipos, pertenencias, extremos y Documentation coinciden con fuente y guía. Sin correcciones materiales pendientes. CU-068, DA-067 y sus guías mantienen 0.1 En elaboración; pendientes revisión formal/global y fase En revisión antes de primera consolidación (§26.204).

**Entrega contrastada:** DA-067 — Asignar un Permiso a un Rol.jpg y fav(1).xmi, recibidos el 2026-10-17. Imagen abierta y revisada independientemente; el aviso inicial de ruta ausente no representa un defecto del diagrama. El sufijo automático del XMI no se considera error de nomenclatura. Adjuntos conservados sin modificación.

**Contraste estructural y documental:** 31 nodos: un Initial Node, diecinueve Actions, ocho Decision Nodes, dos Merge Nodes y un Activity Final Node; dos particiones, 38 Control Flows tanto en modelo como en representación y dieciséis guardas sí/no. Nombres, tipos, partición de cada nodo, extremos de los 38 flujos y sus guardas coinciden con fuente §2 y guía secuencial. No hay flujos omitidos, adicionales, duplicados o con nombre. Documentation del diagrama, las dos particiones y los 31 nodos conforme, incluido el nodo Valorar admisibilidad, alcance y efectos de concesión con la terminología Rol por defecto configurado.

Administrador del Sistema contiene Inicio, Solicitar asignación de Permiso a Rol, Precisar condiciones, ámbito y vigencia de concesión, Confirmar o no confirmar la concesión propuesta y ¿Confirma la concesión propuesta?; Sistema contiene los demás nodos. Cada Action tiene una entrada y una salida; decisiones una entrada y dos salidas sí/no; Merge múltiples alternativas y una salida. Inicio sin entrada, Fin sin salida y cuatro entradas. Todos los nodos son alcanzables desde Inicio y disponen de continuación a Fin. La guía conserva la Documentation exacta junto a cada nodo y sus 38 conexiones coinciden con el grafo canónico.

**Orden funcional:** facultad, suficiencia, identidades y admisibilidad se comprueban antes de conceder. Equivalencia completa conduce a Conservar trazabilidad de PermisoRol equivalente y al Merge Reunir PermisoRol nuevo o equivalente, sin registrar una relación nueva. La propuesta se presenta antes de confirmar; revalidación y decisión de continuidad preceden a Registrar nueva asignación PermisoRol. Condiciones, origen e histórico se conservan antes de reunir la vía nueva con la equivalente y comprobar el alcance exigible. La no confirmación conserva y comunica su decisión sin crear PermisoRol. Cinco impedimentos previos confluyen en Reunir impedimentos de concesión. Las cuatro comunicaciones de resultado conservado, límites, no confirmación e impedimento alcanzan Fin mediante flujos explícitos sin guarda. No se añade Fork/Join, bucle, espera o interrupción.

**Revisión visual independiente:** nombres íntegros, dieciséis guardas visibles y particiones legibles. Cruces diferenciados de convergencias mediante saltos de línea y recorrido; rama equivalente, confirmación y revalidación, cinco impedimentos y cuatro comunicaciones finales identificables. Sin recortes o ambigüedades gráficas relevantes que exijan ajustes. La apariencia se complementa con los extremos y pertenencias comprobados por XMI.

**Límites y estado:** contraste material de DA-067 cerrado, sin consolidación todavía. CU-068, DA-067 y guías 0.1 En elaboración; siguientes revisión formal/global con fuentes vigentes y fase En revisión guardada antes de consolidar. No se requiere otro adjunto de DA-067 mientras no cambie su modelo. Materialización temática CU independiente; no se añade DS de CU-068. DS-018 y guía mantienen 1.0 Consolidados (§26.203). El recontraste editorial de DA-066 sigue independiente: esta entrega no se utiliza como acreditación automática de otros diagramas incluidos en el XMI. Pausa DC-031 mantenida.


## 6. Revisión formal y global y primera consolidación

**Primera consolidación 2026-10-17:** CU-068, DA-067 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36). Guía CU **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste temáticos pendientes. No se añade DS de CU-068 (§26.205).

**Fase diferenciada:** CU-068, DA-067 y guía DA se guardaron como 0.1 En revisión antes de completar esta revisión y decidir la primera consolidación. Se aplica ARQ-000 §21.18 y NOM-001 §14.4. El cierre material de §26.204 no sustituye la revisión formal y global. Las notas fechadas anteriores conservan el estado de su respectiva fase; quedan sustituidas operativamente por este cierre.

**Fuentes vigentes contrastadas:** CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §14.4, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. DOM-001 1.4, DOM-003 1.6 y PRC-016 1.2 sustentan términos y relaciones; RF-SEG-001/002 y RN-SEG-001/002/003/004/005 sustentan autorización, asignaciones y trazabilidad. RF-000 y DOM-002 conservan 0.9 En revisión: consolidar esta unidad no cambia su estado. DC-001 §§7.4/7.5/8.1 conserva Rol 1 — 0..* PermisoRol y Permiso 1 — 0..* PermisoRol, clase ordinaria con asociaciones y exactamente un Rol y un Permiso por asignación. No se introducen relaciones directas Usuario–Permiso, capacidades sin PermisoRol o un mínimo universal de Permisos por Rol.

**Objetivo, facultad y efectos:** una concesión manual contextual de Permiso existente a Rol existente; no alta de sujetos, concesión de Rol a Usuario, retirada/reactivación o macrogestión de PRC-016. Actor administrativo atribuido expresamente por CU-068 según CU-000 §9.5 bis; la facultad específica no se deduce de autenticación, nombre de Actor o posesión del Permiso. Actor/asignador, Rol destinatario y Usuarios potencialmente afectados se distinguen. Coincidencia del Rol del actor requiere reglas responsables sin autoconcesión universal permitida/prohibida. Ámbito y efectos se valoran para el Rol compartido, sin limitar ficticiamente la concesión a un Usuario elegido, copiar Permisos o presumir acceso global. Sin jerarquía técnica, delegación o segundo aprobador inventados.

**Identidad, equivalencia y continuidad:** PRC-016 §§3.5/8.22–8.25/9.6–9.9 sustenta asignación entre sujetos inequívocos, condiciones interpretables y equivalencia contextual. No duplicidad funcional del mismo Permiso en el mismo Rol y contexto. Un Permiso en varios Roles conserva identidad y relaciones independientes. Equivalencia requiere Rol, Permiso, ámbito, Estado, vigencia y contexto efectivos; no pareja nominal, relación histórica o unicidad física heredada. No ampliar, reactivar, reparar o duplicar antecedentes silenciosamente. Propuesta nueva se presenta, confirma y revalida antes de registrar. Cambio esencial, equivalente surgido, pérdida de facultad o indeterminación impide la propuesta anterior; otra propuesta requiere su propia valoración y confirmación. No confirmación termina antes de crear y se distingue de fallo, impedimento o reversión.

**Valores por defecto y autorización:** la asignación por defecto de UsuarioRol sigue RN-SEG-002; CU-068 no modifica Configuracion ni crea, retira o sustituye UsuarioRol. Si el Rol es el Rol por defecto, siguen siendo exigibles facultad, significado y alcance de la concesión, sin catálogo cerrado o excepciones inventadas. Configuracion conserva referencias por defecto, no concede Permisos directamente. La autorización efectiva deriva de UsuarioRol → Rol → PermisoRol → Permiso y condiciones; habilitación, autenticación y validez funcional siguen diferenciadas. Funciones académicas/operativas y etiquetas Tipo no crean capacidades de seguridad.

**Temporalidad e histórico:** RF-CAL-001/006 y RN-CAL-001/002 mantienen Fecha funcional, precisión e histórico diferenciados de marcas técnicas. Estado, vigencia, existencia y efecto actual no son equivalentes; sin inicio inmediato, Estado activo, agenda, extremos o zona horaria universales. RF-CFG-005/RN-CFG-009 se aplican sólo cuando Tipo proceda. RN-AUD-001/002/003/004 y PRC-016 §§8.44–8.47 sustentan condiciones, Fechas, origen, actor/asignador e histórico funcional independientes de Auditoria. La situación actual no reinterpreta autorizaciones pasadas. Parcialidad, fallo o indeterminación esenciales conducen a límites, sin completitud ficticia, ausencia absoluta de efectos o rollback; comunicación fallida posterior no borra una asignación válida.

**Contraste histórico:** CU-068 §7 identifica H2: 03-INVENTARIO-CLASES.md y Relaciones_Unificadas.md, clases Permiso, PermisoRol y Rol. Se conserva como apoyo la intención relacional y se contrasta la unicidad técnica histórica con la equivalencia contextual activa. No se importan uk_permiso_rol_rol_permiso, claves, índices, reglas de borrado, ramas fijas o asignador nulo como dispensa. La denominación histórica asociativa no sustituye la representación de DC-001 como clase ordinaria. El caso se comprende desde sus fuentes activas y no necesita consultar H2 para ejecutarse o modelarse.

**DA y guía:** 31 nodos, dos particiones, 38 Control Flows, ocho decisiones, dos Merge y dieciséis guardas. Administrador contiene Inicio, solicitud, precisión, confirmación y decisión de confirmación; Sistema restantes. Equivalente y nuevo convergen en Reunir PermisoRol nuevo o equivalente; cinco impedimentos previos en Reunir impedimentos de concesión. Cada Action una entrada y una salida, decisiones una entrada y dos salidas, Merge sin sincronización. Las cuatro comunicaciones llegan explícitamente a Fin. Todos los nodos alcanzables desde Inicio y con continuación a Fin. Sin Fork/Join, bucle, espera o interrupción. La no confirmación cumple el criterio DA 25 al diferenciarse de fallo y retirada. Guía con Documentation exacta local de cada elemento y construcción de flujos al disponer de ambos extremos.

**Material cerrado:** imagen DA-067 y fav(1).xmi de 2026-10-17, revisados en §26.204, DA §5 y guía §4. Nombres, Documentation de diagrama/particiones/nodos, tipos, extremos y guardas conformes. Revisión visual independiente con nombres y guardas legibles y cruces diferenciados de convergencias. La revisión formal no cambia nombres, Documentation exacta, tipos, particiones, flujos o guardas; no requiere otra imagen ni XMI. Cierre limitado a DA-067, sin extenderlo automáticamente a otros diagramas de la exportación. Sufijo automático del adjunto no es error documental.

**Representaciones y revisión global:** futura vista temática de seguridad evaluada; no UCD individual aislado. Guía CU con Actor canónico reutilizado, Use Case Asignar un Permiso a un Rol y Association sin nombre, Documentation coincidente con CU §7. Su revisión documental no acredita materialización, que sigue pendiente. Sin include/extend/generalización por compartir contexto o por antecedencia temporal. DS evaluado según DS-000 §§5/6.1: DA aclara el orden y no hay colaboración temporal adicional suficientemente definida que aporte valor ahora; reevaluable sin inventar servicio, proveedor o aprobador. Sin identificador DS nuevo.

Comprobados propósito, alcance, estructura, coherencia interna y transversal CU/DA/guías, dependencias, referencias, enlaces y rutas, terminología, ejemplos, estados, versiones, fechas, pendientes y trazabilidad conforme a ARQ-000 §21.18. NOM-004 conserva fuente canónica y guía subordinada por separado; NOM-002 conserva identidad UML entre vistas. Índices de CU y DA e inventario actualizados. El recontraste editorial de DA-066 sigue independiente; DS-018 y su guía mantienen 1.0 Consolidados. Pausa de DC-031 y restantes objetivos de PRC-016 conservados. No se inicia implementación Laravel/Android/Java, persistencia, atributos o métodos.

| Nº | Criterio literal | Resultado | Evidencia |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | CU §7: alternativas de concesión y conservación con confirmación/revalidación justifican el DA. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 identifica y enlaza CU-068 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | Cabecera y CU §7: RF/RN, DOM, PRC-016, DC-001 y normas identificados. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | CU §7: H2 contrastado como apoyo; equivalencia contextual activa prevalece sobre unicidad física histórica. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | §§1–3: sin diseño técnico; RF-000/DOM-002 En revisión no se presentan como consolidados. |
| 7 | las actividades tienen un significado claro; | Conforme | §2: 31 nodos con nombres funcionales y Documentation exacta. |
| 8 | la granularidad resulta coherente; | Conforme | §§1–3: una concesión manual; no gobierno completo de PRC-016 ni pasos triviales como objetivos nuevos. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | §2: las diecinueve Actions disponen de Documentation exacta junto a su definición. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía §2: cada paso incorpora localmente Documentation al crear el elemento. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | §2: ocho decisiones reales de facultad, contexto, identidad, admisibilidad, equivalencia, confirmación, continuidad y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU §§2/7 y PRC-016 §§8.22–8.25/9.6–9.9 sustentan condiciones y resultado. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | §2: dieciséis guardas sí/no; indeterminación esencial no se equipara a conformidad. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | §2 y guía: N01–N31 son referencias auxiliares, fuera de nombres y Documentation funcionales. |
| 15 | las alternativas relevantes están representadas; | Conforme | Equivalente, propuesta nueva, no confirmación, impedimentos y límites están representados. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | §3: Reunir PermisoRol nuevo o equivalente y Reunir impedimentos de concesión unen alternativas. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin concurrencia definida ni Fork/Join. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | §3: dos Merge, sin sincronización implícita ni múltiples entradas a Actions. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | No se introduce concurrencia o mecanismos técnicos para conservar o comunicar. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | §§1/3: Administrador contiene Inicio/solicitud/precisión/confirmación/decisión; Sistema contiene restantes. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | §1 y guía: particiones funcionales no crean clases, controladores o servicios. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Guía CU reutiliza Actor canónico; las particiones DA no duplican Actors por vista o por Rol. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | CU §7: no Actor de Usuarios afectados, servicio de permisos, proveedor o segundo aprobador inventados. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Impedimentos previos confluyen antes de Conservar motivo; límites de conservación tienen comunicación distinta. |
| 25 | las cancelaciones se diferencian de los fallos; | Conforme | Confirmar o no confirmar y su decisión conducen a no concesión voluntaria, distinta de fallo, retirada o reversión. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | No interrupción definida; Fin es finalización ordinaria de los cuatro resultados. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | §§2/3: cuatro comunicaciones finales corresponden al recorrido y alcance conservados. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | ¿Se ha conservado el alcance exigible de PermisoRol? separa intento de completitud acreditada. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | CU §§2/6 y nodos de conservación: existencia efectiva y alcance no se deducen de solicitud o recepción. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Comunicar límites no revierte hechos; histórico independiente de Auditoria; fallo de comunicación no borra asignación válida. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | CU §2: sin bloqueo, rollback, transacción, cola, agenda o persistencia impuesta. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | Cabecera y CU §7: PRC-016, RF-SEG, RN-SEG/RN-AUD, DOM, DC-001, temporalidad y normas trazables; DS evaluado. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | Guía: 31 pasos con partición, tipo, nombre, Documentation y 38 conexiones con extremos y guardas locales. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Guía §1: bloques 1–12, 13–23 y 24–31; conexiones al disponer de ambos extremos y revisión de recorridos. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | §5: imagen abierta y revisada; nombres y guardas legibles, cruces diferenciados de convergencias. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | No notas UML; ningún comportamiento depende de texto externo a la estructura. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | §5: fav(1).xmi confirma 31 nodos, 38 flujos, 16 guardas, particiones, tipos y Documentation. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | §5 documenta revisión visual independiente, complementada por XMI. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente §2, guía §2 y modelo contrastado coinciden en semántica, estructura y Documentation. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | §5 y §26.204 identifican imagen/XMI y cierre material; revisión formal conserva dicha trazabilidad. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | §3 muestra rutas de equivalencia, propuesta nueva, impedimentos y límites con convergencias explícitas. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | Cabecera y ruta estable DA-067 en 01-seguridad-y-acceso conforme a NOM-001. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario §26.205 reflejan DA-067 y guía 1.0 Consolidados. |

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
