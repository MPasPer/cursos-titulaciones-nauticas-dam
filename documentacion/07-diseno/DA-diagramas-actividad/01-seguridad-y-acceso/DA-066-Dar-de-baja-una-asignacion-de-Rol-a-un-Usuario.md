# DA-066 — Dar de baja una asignación de Rol a un Usuario

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-066 — Dar de baja una asignación de Rol a un Usuario.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-066 — Dar de baja una asignación de Rol a un Usuario |
| **Identificador** | DA-066 |
| **Versión** | 1.2 |
| **Estado** | Consolidado |
| **Autor** | Miguel Ángel Pastora Pereila |
| **Fecha de creación** | 2026-10-16 |
| **Última revisión** | 2026-10-17 |
| **Descripción** | Representa la baja manual de un UsuarioRol concreto, con comprobación del Rol por defecto configurado, confirmación y revalidación, conservación o establecimiento efectivo de su asignación antes de completar la baja e histórico, distinguiendo equivalencia, no confirmación, impedimento y límites de conservación. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · ARQ-000 · DOM-001 · DOM-002 · DOM-003 · RF-000 · PRC-016 · DC-001 · CU-066 · CU-067 · DA-066 · DS-018 |
| **Dependencias** | RF-SEG-001/002 · RN-SEG-001/002/003/004/005 · DOM-003 §§12.1/12.3/12.9 · PRC-016 §§8.17/8.20/9.5 · RF-CAL-001/006 · RN-AUD-001/002/003/004 · RF-CFG-005/RN-CFG-009 cuando Tipo proceda |
| **Palabras clave** | UsuarioRol, Rol por defecto, Configuracion, baja, ámbito, vigencia, histórico |


**Actualización terminológica 2026-10-16:** se utiliza «por defecto» para los valores de Configuracion. El UsuarioRol del Rol por defecto se mantiene diferenciado de la referencia configurada; Configuracion puede aportar valores por defecto para sus distintos ámbitos responsables. La corrección conserva reglas, participantes, orden, tipos, extremos y estructura de los diagramas, y actualiza nombres, guardas y Documentation cuando contenían la denominación anterior. Los cierres materiales previos acreditan la redacción exportada en aquel momento; la nueva rotulación y Documentation de DA-066 requieren traslado al modelo y recontraste antes de afirmar coincidencia exacta actual. DS-018 sigue 0.1 En elaboración y su construcción continúa con la guía corregida. DA-067 sigue 0.1 En elaboración; su paso de valoración de efectos usa ya «Rol por defecto». No se añade un DS de CU-068 ni se inicia diseño técnico de Configuracion.

**Cierre editorial 2026-10-17:** imagen DA-066 — Dar de baja una asignación de Rol a un Usuario(1).jpg y fav(2).xmi conformes. Confirmados los once nombres y las veintiocho Documentation actualizados con la terminología por defecto. Coinciden 35 nodos, dos particiones, 44 flujos y veinte guardas; sin diferencias pendientes. CU-067, DA-066 y guía DA mantienen 1.2 Consolidados. Este cierre sustituye el pendiente de §26.206; la lista de guía §3.5 queda como antecedente cumplimentado (§26.207).

---

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones, convergencias y fronteras](#3-decisiones-convergencias-y-fronteras)
- [4. Estado y comprobación para construcción](#4-estado-y-comprobación-para-construcción)
  - [4.1. Revisión visual y contraste XMI](#41-revisión-visual-y-contraste-xmi)
  - [4.2. Corrección y cierre material](#42-corrección-y-cierre-material)
- [5. Revisión formal y global y primera consolidación](#5-revisión-formal-y-global-y-primera-consolidación)
  - [5.1. Criterios de DA-000 §19](#51-criterios-de-da-000-19)
- [6. Incorporación del derivado DS-018](#6-incorporación-del-derivado-ds-018)
- [7. Recontraste editorial de la materialización](#7-recontraste-editorial-de-la-materialización)
- [8. Cierre editorial de la materialización](#8-cierre-editorial-de-la-materialización)

---

## 1. Alcance y particiones

Derivado de [CU-067](../../../05-casos-uso/CU-01-seguridad-acceso/CU-067-Dar-de-baja-una-asignacion-de-Rol-a-un-Usuario.md). Una baja manual concreta con garantía de la asignación por defecto efectiva; no administración completa de seguridad.

**Documentation exacta del diagrama:**

> Representa la baja manual de un UsuarioRol concreto, con comprobación del Rol por defecto configurado, confirmación y revalidación, conservación o establecimiento efectivo de su asignación antes de completar la baja e histórico, distinguiendo equivalencia, no confirmación, impedimento y límites de conservación.

**Partición Administrador del Sistema — Documentation exacta:**

> Representa a quien solicita, precisa y confirma o no confirma una baja manual de UsuarioRol, incluida la garantía de la asignación por defecto necesaria, bajo responsabilidad administrativa y autorización específicas.

**Partición Sistema — Documentation exacta:**

> Representa identificación y valoración de la asignación, resolución del Rol por defecto configurado, comprobación y garantía de su asignación efectiva, revalidación, baja y conservación histórica, sin sustituir relaciones de seguridad por valores de Configuracion.

## 2. Nodos y recorrido canónico

Referencias N01–N35 sólo auxiliares; fuera de nombres y Documentation. Control Flows sin nombre; sólo decisiones llevan guardas.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Administrador del Sistema · Initial Node | Inicio | Inicia una solicitud administrativa manual de baja de una asignación concreta de Rol a un Usuario. | N02 — Solicitar baja de una asignación de Rol |
| N02 | Administrador del Sistema · Action | Solicitar baja de una asignación de Rol | Solicita la baja de un UsuarioRol concreto sin eliminar Usuario, Rol, Permiso o todas las asignaciones del destinatario. | N03 — Identificar asignación y contexto de baja |
| N03 | Sistema · Action | Identificar asignación y contexto de baja | Identifica asignación, sujetos y alcance necesarios para comprobar facultad específica de baja sin deducir autoridad universal del nombre del actor. | N04 — ¿Está autorizada la baja en su alcance? |
| N04 | Sistema · Decision Node | ¿Está autorizada la baja en su alcance? | Comprueba facultad del actor para la baja concreta y su alcance; ausencia, indeterminación o regla esencial desconocida impide sin presumir jerarquía o delegación. | [sí] N05 — Precisar motivo, condiciones y efecto de la baja; [no] N32 — Reunir impedimentos previos de baja |
| N05 | Administrador del Sistema · Action | Precisar motivo, condiciones y efecto de la baja | Precisa asignación, motivo cuando corresponda, Fecha y efecto temporal admitidos y contexto pertinente, sin imponer baja inmediata o retroactividad universales. | N06 — Recuperar asignaciones y Configuracion aplicable |
| N06 | Sistema · Action | Recuperar asignaciones y Configuracion aplicable | Recupera UsuarioRol, Usuario, Rol, otras asignaciones, reglas e información de Configuracion en el alcance permitido sin revelar datos ajenos o presumir ámbito global. | N07 — ¿Es suficiente e inequívoco el contexto de baja? |
| N07 | Sistema · Decision Node | ¿Es suficiente e inequívoco el contexto de baja? | Comprueba identidad de la asignación, sujetos, necesidad, condiciones, información temporal y reglas esenciales para valorar la baja sin seleccionar sólo por nombre de Rol. | [sí] N08 — Resolver el Rol por defecto indicado en Configuracion; [no] N32 — Reunir impedimentos previos de baja |
| N08 | Sistema · Action | Resolver el Rol por defecto indicado en Configuracion | Resuelve el Rol por defecto conforme a la Configuracion aplicable y su precedencia, diferenciando el valor de referencia de una asignación UsuarioRol efectiva. | N09 — ¿Es válido e interpretable el Rol por defecto configurado? |
| N09 | Sistema · Decision Node | ¿Es válido e interpretable el Rol por defecto configurado? | Comprueba referencia inequívoca a un Rol existente y válido con condiciones interpretables para el Rol por defecto de acceso; ausencia o invalidez impide sin inventar Rol o Permisos. | [sí] N10 — Valorar baja y garantía de la asignación por defecto; [no] N32 — Reunir impedimentos previos de baja |
| N10 | Sistema · Action | Valorar baja y garantía de la asignación por defecto | Valora efecto de la baja, asignaciones aplicables restantes y conservación o establecimiento necesario del Rol por defecto configurado, con facultad y condiciones admitidas para el conjunto. | N11 — ¿Es admisible la baja con la asignación por defecto garantizada? |
| N11 | Sistema · Decision Node | ¿Es admisible la baja con la asignación por defecto garantizada? | Comprueba viabilidad conjunta de baja y Rol por defecto efectivo sin retirar la propia cobertura de la asignación por defecto necesaria, conceder Roles discrecionales o repetir una baja histórica incompleta como nueva. | [sí] N12 — ¿Existe una baja equivalente completa ya conservada?; [no] N32 — Reunir impedimentos previos de baja |
| N12 | Sistema · Decision Node | ¿Existe una baja equivalente completa ya conservada? | Comprueba misma asignación, efectos, condiciones, trazabilidad e histórico exigibles y Rol por defecto actualmente garantizado; una baja anterior parcial o de otro alcance no basta. | [sí] N13 — Conservar trazabilidad de baja equivalente; [no] N14 — Presentar propuesta de baja y asignación por defecto |
| N13 | Sistema · Action | Conservar trazabilidad de baja equivalente | Conserva reconocimiento de baja equivalente completa y garantía de la asignación por defecto ya efectiva sin repetir la actuación, alterar Fechas o simular un nuevo establecimiento del Rol por defecto. | N25 — Reunir baja aplicada o equivalente |
| N14 | Sistema · Action | Presentar propuesta de baja y asignación por defecto | Presenta asignación afectada, efectos temporales, Rol por defecto que se conserva o debe establecerse y límites conocidos antes de confirmar la propuesta conjunta. | N15 — Confirmar o no confirmar la baja propuesta |
| N15 | Administrador del Sistema · Action | Confirmar o no confirmar la baja propuesta | Expresa confirmación o no confirmación de la baja y de la garantía de la asignación por defecto necesaria presentadas, sin admitir cambios esenciales silenciosos o subsanar falta de facultad. | N16 — ¿Confirma la propuesta conjunta? |
| N16 | Administrador del Sistema · Decision Node | ¿Confirma la propuesta conjunta? | Distingue confirmación expresa de no confirmación voluntaria antes de modificar asignaciones, sin representar fallo o reversión de una baja ya aplicada. | [sí] N17 — Revalidar baja, Configuracion y facultad actuales; [no] N30 — Conservar decisión de no efectuar la baja |
| N17 | Sistema · Action | Revalidar baja, Configuracion y facultad actuales | Revalida asignación, sujetos, Configuracion, Rol por defecto, otras asignaciones, condiciones temporales, propuesta confirmada y facultad de baja y establecimiento de la asignación por defecto cuando proceda. | N18 — ¿Sigue siendo admisible aplicar la propuesta confirmada? |
| N18 | Sistema · Decision Node | ¿Sigue siendo admisible aplicar la propuesta confirmada? | Comprueba continuidad del conjunto confirmado; cambio esencial, pérdida de facultad, Rol por defecto distinto o indeterminación impide la propuesta anterior sin ampliar efectos o sustituirla silenciosamente. | [sí] N19 — ¿Está garantizada la asignación por defecto aplicable?; [no] N32 — Reunir impedimentos previos de baja |
| N19 | Sistema · Decision Node | ¿Está garantizada la asignación por defecto aplicable? | Comprueba UsuarioRol por defecto efectivamente conservado y activo, con ámbito y vigencia aplicables tras la baja prevista; relación histórica, futura o valor configurado no bastan. | [sí] N22 — Reunir asignación por defecto existente o establecida; [no] N20 — Establecer y conservar la asignación por defecto necesaria |
| N20 | Sistema · Action | Establecer y conservar la asignación por defecto necesaria | Establece mediante UsuarioRol el Rol por defecto existente indicado en Configuracion cuando sea necesario y esté autorizado, conservando Estado activo, ámbito, vigencia, origen, Fechas y trazabilidad exigibles sin crear Roles. | N21 — ¿Está garantizada la asignación por defecto y sigue siendo válida la baja? |
| N21 | Sistema · Decision Node | ¿Está garantizada la asignación por defecto y sigue siendo válida la baja? | Comprueba Rol por defecto efectivo y conservación exigible y continuidad de facultad, asignación y propuesta antes de la baja; parcialidad, fallo o cambio esencial conduce a límites sin aplicar la baja prevista. | [sí] N22 — Reunir asignación por defecto existente o establecida; [no] N28 — Reunir límites tras posibles efectos |
| N22 | Sistema · Merge Node | Reunir asignación por defecto existente o establecida | Reúne garantía de la asignación por defecto existente o efectivamente establecida como alternativas sin concurrencia antes de aplicar la baja concreta. | N23 — Dar de baja la asignación confirmada |
| N23 | Sistema · Action | Dar de baja la asignación confirmada | Aplica la baja sólo al UsuarioRol confirmado con garantía de la asignación por defecto efectiva y condiciones aún admisibles, sin eliminación física, retirada masiva, cambio de credenciales o cierre de sesión. | N24 — Conservar efectos e histórico de la actuación |
| N24 | Sistema · Action | Conservar efectos e histórico de la actuación | Conserva situación anterior y posterior, Fechas, efecto, causa cuando proceda, origen y actor de la baja y del establecimiento de la asignación por defecto si lo hubo; Auditoria complementa sin sustituir histórico. | N25 — Reunir baja aplicada o equivalente |
| N25 | Sistema · Merge Node | Reunir baja aplicada o equivalente | Reúne baja aplicada o equivalente completo como alternativas antes de comprobar alcance, garantía de la asignación por defecto e histórico efectivamente conservados. | N26 — ¿Se han conservado la baja y la asignación por defecto exigibles? |
| N26 | Sistema · Decision Node | ¿Se han conservado la baja y la asignación por defecto exigibles? | Comprueba baja o equivalencia, Rol por defecto activo y aplicable y condiciones, origen, actor, Fechas e histórico exigibles, sin confundir intento o parcialidad esencial con completitud. | [sí] N27 — Comunicar baja y asignación por defecto conservadas; [no] N28 — Reunir límites tras posibles efectos |
| N27 | Sistema · Action | Comunicar baja y asignación por defecto conservadas | Comunica baja nueva o equivalente, alcance y Rol por defecto efectivos sin afirmar pérdida universal de capacidades, autenticación asegurada o modificación de autorizaciones históricas. | N35 — Fin |
| N28 | Sistema · Merge Node | Reunir límites tras posibles efectos | Reúne garantía de la asignación por defecto no acreditada tras su establecimiento o conservación conjunta incompleta después de la baja, sin afirmar ausencia de efectos ni convertirlos en impedimentos previos. | N29 — Comunicar alcance conocido y límites de conservación |
| N29 | Sistema · Action | Comunicar alcance conocido y límites de conservación | Comunica hechos conocidos y límites, incluida asignación por defecto que pudiera haberse conservado sin completar la baja, sin afirmar ausencia de efectos, éxito íntegro o reversión automáticos. | N35 — Fin |
| N30 | Sistema · Action | Conservar decisión de no efectuar la baja | Conserva no confirmación y trazabilidad permitidas sin dar de baja ni establecer una nueva asignación por defecto por esta propuesta. | N31 — Comunicar baja no confirmada |
| N31 | Sistema · Action | Comunicar baja no confirmada | Comunica que la propuesta conjunta no se aplicó por no confirmación previa, distinguiéndola de impedimento, fallo o reversión posterior. | N35 — Fin |
| N32 | Sistema · Merge Node | Reunir impedimentos previos de baja | Reúne falta de facultad, contexto insuficiente, Rol por defecto configurado inválido, inadmisibilidad conjunta o pérdida de sustento antes de modificar asignaciones. | N33 — Conservar motivo de baja impedida |
| N33 | Sistema · Action | Conservar motivo de baja impedida | Conserva motivo y trazabilidad permitidos sin aplicar la propuesta ni inventar Roles, asignaciones, permisos, cambios de ámbito o reparación automática. | N34 — Comunicar baja impedida |
| N34 | Sistema · Action | Comunicar baja impedida | Comunica impedimento y límites permitidos sin revelar datos ajenos ni atribuir baja o garantía de la asignación por defecto que no se hayan conservado. | N35 — Fin |
| N35 | Sistema · Activity Final Node | Fin | Finaliza con baja nueva o equivalente y Rol por defecto conservados, límites de conservación, propuesta no confirmada o baja impedida, sin extender el resultado a autenticación o permisos universales. | Sin salida |

## 3. Decisiones, convergencias y fronteras

35 nodos, dos particiones, 44 Control Flows, diez decisiones, cuatro Merge y veinte guardas. Administrador del Sistema contiene 1/2/5/15/16; Sistema restantes. Inicio sin entrada, cada Action con una entrada y una salida, cada decisión una entrada y dos salidas sí/no; Fin recibe cuatro flujos y no tiene salida. Sólo decisiones con guardas. Sin Fork/Join, espera, bucle, cancelación o interrupción definidos.

Propuesta 14, confirmación 15/16 y revalidación 17/18 antes de cualquier modificación. Rol por defecto ya válido 19 → 22; Rol por defecto necesario 19 → 20 → 21 → 22. Merge 22 recibe 19/21 antes de baja 23. Fallo, parcialidad o cambio esencial tras establecer Rol por defecto: 21 [no] → Merge 28 → comunicación 29, sin ejecutar 23 ni afirmar ausencia de efectos. Merge 25 recibe equivalente 13 y baja con histórico 24. Comprobación conjunta 26 conduce a comunicación completa 27 o Merge de límites 28. No confirmación 16 → 30 → 31. Merge 32 recibe cinco impedimentos previos desde 4/7/9/11/18; 33/34 conserva/comunica motivo. Merge 28 recibe 21/26; unifica sólo límites tras posibles efectos sin concurrencia. Comunicaciones 27/29/31/34 llegan explícitamente a Fin 35.

La retirada de la propia cobertura de la asignación por defecto sin alternativa asignación por defecto válida se impide en valoración/revalidación; no se crea el Rol por defecto para darlo de baja inmediatamente. Referencia de Configuracion distinta de UsuarioRol efectivo y de PermisoRol. Otros Roles no se retiran y pueden mantener capacidades coincidentes. No confundir autorización derivada del Rol por defecto con autenticación, habilitación o validez funcional. Fechas, origen, actor e histórico de baja y Rol por defecto necesario conservados sin Auditoria sustitutiva o rollback impuesto.

## 4. Estado y comprobación para construcción

**Primera consolidación 2026-10-16:** CU-067, DA-066 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36). Guía CU **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste temáticos pendientes. Sin correcciones pendientes en DA-066 ni nuevo DS (§26.196).

### 4.1. Revisión visual y contraste XMI

**Entrega revisada 2026-10-16:** DA-066 — Dar de baja una asignación de Rol a un Usuario.jpg y fav(9).xmi. La imagen está disponible y se ha abierto y revisado; el mensaje inicial de ruta ausente no constituye un defecto del diagrama. Adjuntos conservados sin modificaciones.

**Conforme:** 35 nodos, dos particiones, 44 Control Flows en modelo y representación, diez Decision Nodes, cuatro Merge Nodes y veinte guardas. Nombres, tipos, pertenencias, extremos y guardas coinciden con fuente/guía. Documentation de diagrama, particiones y todos los nodos coincidente salvo la diferencia puntual de N17. Sin flujos funcionales adicionales, omitidos o con nombre. Administrador del Sistema contiene Inicio/solicitud/precisión/confirmación/decisión de confirmación 1/2/5/15/16; Sistema restantes.

**Única corrección pendiente en Visual Paradigm:**

| Elemento | Campo | Texto actual | Corrección |
| --- | --- | --- | --- |
| N17 — Revalidar baja, Configuracion y facultad actuales | Documentation | Empieza «Reválida asignación…» | Debe empezar «Revalida asignación…», sin tilde |

Documentation exacta completa, ya correcta en fuente §2 y guía paso 17:

> Revalida asignación, sujetos, Configuracion, Rol por defecto, otras asignaciones, condiciones temporales, propuesta confirmada y facultad de baja y establecimiento de la asignación por defecto cuando proceda.

No cambia el nombre del nodo, sus conexiones ni la regla funcional. Corregir el campo Documentation del elemento UML y conservar la modificación en el modelo editable. Un nuevo XMI permitirá confirmar la coincidencia exacta; no hace falta otra imagen si no cambia la representación. El sufijo automático del archivo XMI no se trata como error de nomenclatura.

**Orden funcional contrastado:** propuesta 14, confirmación 15/16 y revalidación 17/18 antes de modificar asignaciones. Garantía de la asignación por defecto ya efectiva 19 [sí] → Merge 22; establecimiento necesario 19 [no] → 20 → 21 [sí] → 22, antes de baja 23. Fallo, parcialidad o cambio esencial tras establecer Rol por defecto: 21 [no] → Merge 28 → comunicación 29, sin continuar a baja ni atribuir ausencia de efectos. Merge 25 reúne equivalente 13 y baja con histórico 24; comprobación 26 deriva a resultado 27 o límites 28/29. No confirmación 16 [no] → 30 → 31. Merge 32 reúne cinco impedimentos previos desde 4/7/9/11/18 antes de 33/34. Las cuatro comunicaciones llegan al mismo Fin, sin nombre ni guarda:

| Origen | Destino |
| --- | --- |
| N27 — Comunicar baja y asignación por defecto conservadas | N35 — Fin |
| N29 — Comunicar alcance conocido y límites de conservación | N35 — Fin |
| N31 — Comunicar baja no confirmada | N35 — Fin |
| N34 — Comunicar baja impedida | N35 — Fin |

Cada Action tiene una entrada y una salida; decisiones una entrada y dos salidas sí/no, Merge múltiples alternativas y una salida. Inicio sin entrada, Fin sin salida. Todos los nodos alcanzables desde Inicio y con continuación a Fin en el grafo canónico. Sin Fork/Join, bucle, espera, cancelación o interrupción definidos. Configuracion aporta referencia, mientras UsuarioRol conserva la garantía efectiva; no se transforma en permiso directo, autenticación garantizada o pérdida universal de capacidades tras la baja. La retirada de la propia cobertura de la asignación por defecto imprescindible se impide por admisibilidad/revalidación, sin crearla para retirarla inmediatamente.

**Revisión visual independiente:** textos íntegros, veinte guardas visibles, particiones y recorridos legibles. Cruces diferenciados de convergencias mediante saltos/trazado; ramas de garantía existente/establecida y de límites posteriores identificables. Confirmación en partición administrativa; cuatro salidas de comunicación hacia Fin presentes. Sin recortes, conexiones o ajustes gráficos pendientes. El contraste XMI no sustituye esta revisión visual.

**Estado:** 0.1 En elaboración. Pendiente únicamente corregir y recontrastar la Documentation de N17 para cerrar el material. Después revisión formal/global y fase En revisión guardada antes de primera consolidación. Materialización/contraste de guía CU en futura vista temática independientes; sin nuevo DS. Conformidad limitada a DA-066, no a los demás diagramas contenidos en el XMI. Pausa de DC-031 y resto de objetivos PRC-016 mantenidos.

### 4.2. Corrección y cierre material

**Cierre material 2026-10-16 con fav(10).xmi.** La Documentation de N17 — Revalidar baja, Configuracion y facultad actuales comienza ahora «Revalida», sin tilde, y coincide íntegramente con la tabla canónica y el paso 17 de la guía. La única diferencia de §26.194 queda resuelta.

Recontrastado el conjunto de DA-066, no sólo N17: **35 nodos, dos particiones, 44 Control Flows, diez Decision Nodes, cuatro Merge Nodes y veinte guardas**. Nombres, tipos, Documentation de diagrama/particiones/todos los nodos, pertenencias, extremos y guardas conformes. Sin conexiones omitidas o adicionales ni nombres en Control Flows. Cada Action una entrada y salida, decisiones una entrada y dos salidas sí/no; Inicio sin entrada y Fin sin salida. Los cuatro flujos terminales N27/N29/N31/N34 → N35 siguen presentes.

Confirmación N15/N16 y revalidación N17/N18 preceden a cualquier modificación. N19 distingue asignación por defecto ya efectiva de establecimiento necesario N20; N21 comprueba garantía y continuidad de baja antes de Merge N22 y baja N23. La salida N21 [no] conduce a Merge de límites N28 y comunicación N29, sin baja prevista ni afirmación de ausencia absoluta de efectos. Equivalente N13 y baja con histórico N24 confluyen en N25; N26 comprueba conservación conjunta. No confirmación N30/N31 e impedimentos previos N32/N33/N34 mantienen recorridos separados. La garantía del Rol por defecto configurado requiere UsuarioRol efectivo y no sustituye la cadena de autorización ni acredita acceso irrestricto.

**Evidencia visual:** se conserva la revisión independiente de DA-066 — Dar de baja una asignación de Rol a un Usuario.jpg documentada en §4.1 de la fuente y §3.1 de la guía. La comparación entre fav(9).xmi y fav(10).xmi confirma los mismos 123 elementos de representación y sus atributos sin cambios; la corrección es textual en Documentation. No se requiere otra imagen. Textos íntegros, veinte guardas visibles, saltos/cruces diferenciados de convergencias y comunicaciones terminales ya revisados; sin ajustes gráficos pendientes.

**Estado:** contraste material cerrado, sin consolidación todavía. Fuente CU/DA y guías conservan 0.1 En elaboración; siguiente fase revisión formal/global con fuentes vigentes y fase En revisión guardada antes de primera consolidación. Guía CU mantiene futura materialización/contraste temáticos independientes. DS evaluado sin nuevo identificador; pausa DC-031 y otros objetivos de PRC-016 conservados. El cierre se limita a DA-066, no acredita otros diagramas del XMI. Adjuntos conservados sin modificaciones. Los antecedentes con la diferencia pendiente se mantienen como historial y quedan sustituidos por este cierre.

## 5. Revisión formal y global y primera consolidación

Revisión formal y global completada el 2026-10-16 conforme a CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §14.4, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. CU-067, DA-066 y guía DA se guardaron previamente en 0.1 En revisión; el cierre material no se utilizó como sustituto de esa fase. Criterios literales con evidencia individual en las matrices de esta unidad.

Comprobados propósito, alcance, estructura, coherencia interna y CU/DA/guías, fuentes responsables, referencias, rutas/enlaces afectados, dependencias, terminología, ejemplos, pendientes, fechas, versiones, estados y trazabilidad. La revisión documental de la guía CU no acredita su materialización futura. Los estados anteriores conservados en las revisiones materiales son antecedentes, sustituidos operativamente por este cierre.

**Fuentes vigentes:** DOM-001 1.3, DOM-003 1.5 y PRC-016 1.1 incorporan la decisión del usuario sobre Rol por defecto (§26.192). RN-SEG-002 y RF-SEG-001 recogen expresamente asignación inicial y garantía de la asignación por defecto en bajas; RF-SEG-002/RN-SEG-005 y PRC-016 §§8.43/8.45–8.47 exigen trazabilidad e histórico. RF-000 y DOM-002 conservan 0.9 En revisión: consolidar esta unidad no consolida esos documentos. DC-001 conserva Usuario 1 — 1..* UsuarioRol y Rol 1 — 0..* UsuarioRol; cada relación exactamente un Usuario y un Rol, sin relación directa duplicada ni cambio de clase ordinaria.

**Unidad y responsabilidad:** una baja manual concreta, con Rol por defecto necesario como garantía de su resultado; no macrogestión de PRC-016. Administrador del Sistema atribuido expresamente en CU según CU-000 §9.5 bis por actuación sensible; no nombre de Rol técnico ni facultad universal. Usuario actor/destinatario/asignador diferenciados; destinatario sin Actor secundario si no interactúa. Facultades cubren baja, sujetos, ámbito y establecimiento de la asignación por defecto cuando proceda. Coincidencia de actor/destinatario requiere reglas aplicables, sin permiso o prohibición universal, delegación, último administrador o segundo aprobador inventados.

**Identidad, Configuracion y Rol por defecto:** asignación inequívoca, no selección sólo por nombre o pareja nominal. Configuracion resuelve Rol de referencia existente y válido, según precedencia aplicable sin alcance empresarial global supuesto. La referencia no es un UsuarioRol ni concede Permisos directamente. Rol por defecto efectivamente conservado y activo, con ámbito/vigencia aplicables, antes de completar baja. Relación histórica, caducada o sólo futura no satisface cobertura actual. Si ya existe, se conserva; si es necesario establecerlo y está autorizado, se conserva su UsuarioRol y trazabilidad antes de dar de baja. Retirar la propia cobertura de la asignación por defecto imprescindible sin alternativa asignación por defecto válida se impide; no se crea para retirarla inmediatamente. Ausencia, invalidez, información esencial indeterminada o facultad insuficiente impiden comunicar resultado completo. No se inventa Rol, capacidad universal o reparación ficticia. Cambiar valor configurado no migra masivamente Usuarios ni reescribe histórico. Alta de Usuario y asignación inicial por defecto se reconocen como regla transversal, pero su CU autónomo sigue fuera de esta baja.

**Propuesta y revalidación:** presentar baja, efectos temporales y Rol por defecto que se conserva o necesita establecerse antes de confirmación conjunta. Confirmación no subsana regla o facultad ausente; no confirmación termina antes de modificar. Revalidación N17/N18 comprueba sujetos, asignación, Configuracion, Rol por defecto, otras asignaciones, condiciones, facultad y propuesta actuales antes de cualquier modificación. Cambio esencial impide propuesta anterior, sin efectos o alcance nuevos aceptados silenciosamente. Después de intentar establecer Rol por defecto, N21 vuelve a comprobar conservación y continuidad de baja antes de N23. Fallo, parcialidad o cambio esencial conduce a N28/N29 sin baja prevista, pero sin afirmar ausencia de efectos, pues el Rol por defecto puede haberse conservado parcial o totalmente. Sin transacción, rollback, bloqueo o cola impuestos.

**Equivalencia y resultados:** baja ya conservada sólo equivalente si coinciden identidad, condiciones, efectos, trazabilidad/histórico exigibles y garantía de la asignación por defecto actual. No repetir, alterar Fechas o completar antecedentes silenciosamente. Baja anterior incompleta o distinta requiere mantenimiento responsable. N26 comprueba resultado conjunto, no sólo ejecución del intento. La baja deja de conceder mediante la relación afectada; otras asignaciones válidas pueden mantener capacidades coincidentes. No se deriva pérdida universal de permisos, desactivación Usuario, cambio de credenciales o cierre de sesión. Rol por defecto no asegura autenticación o autorización universal; habilitación de funcionalidades y validez funcional siguen separadas. Configuracion no añade un eslabón artificial a UsuarioRol → Rol → PermisoRol → Permiso.

**Temporalidad, clasificación e histórico:** efecto temporal sustentado sin baja inmediata, retroactividad, agenda, zona horaria o extremos universales inventados. Estado, vigencia, Fecha y marcas técnicas distintos. RF-CAL-001/006 y Fecha/Tipo conservan significado y precisión; RF-CFG-005/RN-CFG-009 sólo cuando clasificaciones procedan, sin ramas o niveles históricos fijos ni código por etiqueta. RN-AUD-001/002/003/004 sustenta conservación funcional: situación anterior/posterior, Fechas, efecto, causa cuando proceda, origen y actor real tanto de baja como de Rol por defecto necesario. Auditoria complementa, no sustituye UsuarioRol/histórico. Parcialidad o fallo esencial no acredita éxito, ausencia absoluta de efectos o reversión; comunicación de límites no satisface por sí sola la garantía de la asignación por defecto. Fallo de comunicación posterior no borra actuación válida. No reescribir capacidades pasadas o hechos académicos/operativos conservados.

**Contraste histórico:** 03-INVENTARIO-CLASES.md reconoce UsuarioRol, mientras Relaciones_Unificadas.md, Clase 36 — Rol §§9.1/9.2/9.4 dejó la relación Usuario–Rol pendiente. Discrepancia histórica tratada como procedencia, no regla de baja ni asignación por defecto vigente. Sin importar usuario_rol, claves, índices, rama 610100, actores o permisos antiguos. IFH/IFAR registra procedencia; la decisión actual del usuario no se atribuye al histórico ni requiere una nueva fuente externa. La unidad es comprensible con sus fuentes activas.

**DA y guía:** 35 nodos, dos particiones, 44 flujos, diez decisiones, cuatro Merge y veinte guardas coincidentes. Administrador 1/2/5/15/16; Sistema restantes. N22 reúne Rol por defecto existente/establecido; N25 baja/equivalente; N28 límites después de posibles efectos; N32 cinco impedimentos previos. Sin sincronización implícita: cada Action una entrada y salida. Comunicaciones N27/N29/N31/N34 alcanzan Fin N35. No confirmación N16/N30/N31 separada de fallo e impedimento; criterio DA 25 conforme. Sin Fork/Join, espera, bucle, cancelación o interrupción. Documentation exacta junto a diagrama, particiones y nodos; guía secuencial con extremos completos al disponer de ambos elementos. Sin nombres Fn/CF en diagrama.

**Material cerrado conservado:** imagen revisada independientemente y fav(10).xmi conforme en §26.195, DA §4.2 y guía §3.2. N17 «Revalida» ya coincide exactamente. Comparación de los 123 elementos de representación sin cambios frente a fav(9).xmi; imagen anterior válida. No se requieren nuevos adjuntos, pues la revisión formal no cambia nombres, Documentation o grafo. Conformidad limitada a DA-066, no a toda la exportación. Sufijos de archivos no son errores documentales.

**Representaciones y pendientes:** DS reevaluado según DS-000 §§5/6.1: DA explicita orden funcional de garantía/baja y límites, sin colaboración temporal adicional suficientemente definida que aporte valor ahora. Ausencia de externo no descarta DS; reevaluar ante integración, mensajes o efectos coordinados concretos. No inventar servicios, proveedores o aprobadores para justificarlo. Sin identificador DS nuevo. Vista temática CU futura con Actor/Use Case/Association canónicos reutilizados; revisión documental completada, materialización y contraste pendientes independientes. No include/extend por garantía de la asignación por defecto, compartir seguridad o antecedente temporal; CU-066 no invocación obligatoria.

Rutas CU-01-seguridad-acceso y DA 01-seguridad-y-acceso verificadas; guías por tipo sin cambio de paquetes/modelos UML. Índices: 67 CU y 66 DA, diez grupos DA y seis en seguridad/acceso. Sin pendientes esenciales de este objetivo. Alta Usuario, mantenimiento general de Roles/Permisos/PermisoRol, modificación/reactivación, baja masiva, políticas generales y resto de PRC-016 mantienen objetivos propios. DC-031 continúa pausado sin impedir usar la responsabilidad conceptual de Configuracion. No se inicia implementación Laravel/Android/Java, datos, atributos o métodos.

### 5.1. Criterios de DA-000 §19

| Nº | Criterio literal | Resultado | Evidencia |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | CU §7: orden de garantía de la asignación por defecto antes de baja y límites tras posibles efectos justifican representación. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1: CU-067 enlazado como fuente canónica. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | Cabecera/CU §7: DOM/RF/RN/PRC/DC y decisión del Rol por defecto identificados. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | CU §7: H2 contrastado como antecedente; no reglas históricas pendientes asumidas como vigentes. |
| 5 | su nivel de representación está declarado; | Conforme | Cabecera y §1: nivel funcional o conceptual de responsabilidades. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | §§1–3: sin representación técnica de Configuracion, transacción o persistencia. |
| 7 | las actividades tienen un significado claro; | Conforme | §2: 35 nodos con nombres y Documentation claros. |
| 8 | la granularidad resulta coherente; | Conforme | §§2/3: una baja; garantía necesaria explícita, sin macrogestión de seguridad. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | §2: cada Action conserva Documentation exacta junto a su nombre y responsabilidad. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía: Documentation junto a cada paso durante construcción. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | §§2/3: diez condiciones funcionales de facultad, contexto, Rol por defecto, admisibilidad, equivalencia, confirmación, revalidación y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU §§1/2/7: RN-SEG-002 y PRC-016 §8.17/8.20/9.5 sustentan Rol por defecto y baja; confirmación conjunta precisada. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | §2: veinte guardas sí/no; indeterminación esencial no se trata como conformidad. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | N01–N35 referencias auxiliares, fuera de nombres/Documentation funcionales. |
| 15 | las alternativas relevantes están representadas; | Conforme | §2: Rol por defecto existente/establecido, equivalente, no confirmación, impedimento y límites representados. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | §3: Merge N22 (N19/N21), N25 (N13/N24), N28 (N21/N26) y N32 (cinco impedimentos). |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | No concurrencia definida; sin Fork/Join. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | §3: cuatro Merge de alternativas, sin sincronización implícita de entradas en Action. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | §3: no concurrencia que anticipe mecanismo técnico. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | §§1/3: Administrador 1/2/5/15/16 y Sistema restantes. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | §1: particiones funcionales no se convierten en clases o componentes. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Guía CU paso 1: Actor canónico; partición externa no duplica Actor por vista ni crea destinatario interactivo. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | CU §7: no proveedor, servicio, directorio o segundo aprobador inventados. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | N32/N33/N34 impedimentos previos; N21 [no] y N26 [no] confluyen N28/N29 tras posibles efectos. |
| 25 | las cancelaciones se diferencian de los fallos; | Conforme | N16/N30/N31: no confirmación voluntaria previa distinta de fallo, impedimento y reversión posterior. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | No interrupción definida; N35 termina recorridos. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | N27/N29/N31/N34 comunican resultado según recorrido. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | N21/N26: intento o parcialidad de garantía/baja no acreditan resultado completo. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | N19 verifica Rol por defecto efectivo; N20 intenta establecerlo y N21 comprueba conservación antes de N23; N26 comprueba resultado conjunto. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | CU §§5.4/5.5/6 y N29: fallo no revierte efectos por suposición; comunicar límites no suple obligación de conservar la asignación por defecto. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | CU §2: sin rollback, transacción, bloqueo, cola o agenda técnicos impuestos. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | CU §7: trazabilidad PRC-016, RF/RN, DOM, DC-001 y marcos; DS evaluado. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | Guía: 35 pasos con tipo/nombre/partición/Documentation; 44 conexiones con extremos completos y guardas. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Guía bloques 1–12/13–23/24–35 y cuatro flujos finales destacados; contraste progresivo N17 corregido. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | §4.1: imagen revisada con nombres íntegros, veinte guardas, saltos/cruces y recorridos legibles. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | No notas UML que sustituyan comportamiento estructural. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | §4.2: fav(10).xmi confirma 35 nodos/44 flujos/20 guardas y Documentation N17 ya exacta. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | §§4.1/4.2: revisión visual independiente conservada y representación sin cambios en 123 elementos. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Tabla §2, guía y modelo contrastado coinciden en estructura y Documentation. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | §4.2 e inventario §26.195: entregas y cierre trazables a esta fuente. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | §3: garantía antes de baja y distinción de posibles efectos aportan claridad respecto a prosa. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | Cabecera/ruta: DA-066 estable en 01-seguridad-y-acceso. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | README DA e inventario §26.196 coordinan existencia y estado. |

## 6. Incorporación del derivado DS-018

**Reevaluación 2026-10-16:** se incorpora [DS-018 — Dar de baja una asignación de Rol a un Usuario](../../DS-diagramas-secuencia/DS-018-Dar-de-baja-una-asignacion-de-Rol-a-un-Usuario.md) con guía 0.1 En elaboración, conforme a DS-000 §§5/6.1 y acuerdo del usuario. Configuracion, asignaciones e histórico ya tienen responsabilidades conceptuales suficientes. El DS aporta coordinación temporal de garantía de la asignación por defecto antes de baja y posibles efectos de establecimiento sin baja completada. Sustituye la evaluación anterior de ausencia de colaboración adicional; ésta se conserva sólo como antecedente en el cierre 1.0. No cambia objetivo, reglas, grafo, nombres o Documentation de DA-066; su contraste material permanece cerrado. No se requiere nueva imagen/XMI del DA por esta ampliación. CU-067 y DA-066, con guía DA, evolucionan de forma compatible a 1.1 y mantienen Consolidado según NOM-001 §14.5; guía CU conserva 0.1 y futura materialización temática pendiente. DS-018 y guía nueva no se consideran consolidados por sus fuentes. CU-068/DA-067 mantiene evaluación sin DS por ahora. Pendientes propios del DS: construcción, imagen/XMI, revisión formal/global, fase En revisión y primera consolidación.


## 7. Recontraste editorial de la materialización

**Recontraste editorial 2026-10-17:** DA-066 en fav(1).xmi conserva el grafo de 35 nodos, 44 flujos y veinte guardas, pero todavía usa la terminología anterior. Pendientes 39 campos: once nombres y veinticinco Documentation de nodos, dos Documentation de particiones y una del diagrama. Lista exacta completa en guía DA-066 §3.5. CU-067, DA-066 y guía DA conservan 1.2 Consolidados como fuentes documentales; la coincidencia editorial del modelo actualizado no está acreditada (§26.206).

Contraste realizado sobre DA-066 contenido en fav(1).xmi recibido el 2026-10-17 con DA-067. Este análisis se solicita ahora como trabajo independiente; el cierre de DA-067 no acreditaba DA-066. Se han localizado los elementos por identidad y correspondencia editorial de nombres para cotejar sus campos reales, sin reemplazar o normalizar la exportación antes de comparar Documentation.

**Estructura conforme:** 35 nodos, dos particiones, 44 Control Flows en modelo y diagrama, diez decisiones, cuatro Merge y veinte guardas. Extremos, tipos y pertenencias coinciden con fuente vigente; no hay flujos omitidos, adicionales o con nombre. N17 mantiene Revalida sin tilde. No se ha detectado una variación funcional del recorrido: la discrepancia es editorial y afecta a los campos indicados en la lista de la guía.

**Pendiente material:** trasladar los once nombres y las veintiocho Documentation exactas de guía §3.5 al modelo editable. Los veinticinco nodos afectados ya figuran corregidos en fuente §2 y pasos originales de la guía. La lista reúne sólo los campos distintos de la exportación recibida. No usar sustitución global ciega: cada texto debe conservar el significado y redacción canónicos.

Después de guardar el modelo, aportar **un nuevo XMI y una imagen actualizada de DA-066**. El XMI permitirá comprobar los campos exactos y que se conserva el grafo; la imagen permitirá revisar que los nombres más largos se leen íntegros y que guardas y recorridos siguen claros. La imagen anterior corresponde a la rotulación antigua y no acredita esa legibilidad nueva. No se requiere otra revisión funcional ni se reabre la primera consolidación documental por este traslado editorial pendiente.

DS-018 y guía 1.0 Consolidados; CU-068/DA-067 y guía DA 1.0 Consolidados; guías CU conservan su pendiente temático independiente. RF-000/DOM-002 mantienen En revisión; pausa DC-031 y restantes objetivos conservados. No se modifica el XMI recibido ni se declara actualizado el proyecto editable del usuario.


## 8. Cierre editorial de la materialización

**Cierre editorial 2026-10-17:** imagen DA-066 — Dar de baja una asignación de Rol a un Usuario(1).jpg y fav(2).xmi conformes. Confirmados los once nombres y las veintiocho Documentation actualizados con la terminología por defecto. Coinciden 35 nodos, dos particiones, 44 flujos y veinte guardas; sin diferencias pendientes. CU-067, DA-066 y guía DA mantienen 1.2 Consolidados. Este cierre sustituye el pendiente de §26.206; la lista de guía §3.5 queda como antecedente cumplimentado (§26.207).

**Entrega contrastada:** imagen DA-066 — Dar de baja una asignación de Rol a un Usuario(1).jpg y fav(2).xmi recibidos el 2026-10-17. Imagen abierta y revisada independientemente pese al aviso inicial de ruta ausente. El sufijo automático de la imagen no representa error documental. Adjuntos conservados sin modificación.

**Correcciones editoriales confirmadas:** once nombres de nodos y veintiocho Documentation —veinticinco nodos, dos particiones y diagrama— coinciden con la fuente vigente y la lista exacta de guía §3.5. No se limita la comprobación a sustituir palabras: se cotejan los textos completos. N17 conserva Revalida sin tilde. No quedan diferencias de nombres o Documentation de los restantes elementos contrastados.

**Grafo conservado:** 35 nodos, dos particiones, 44 Control Flows tanto en modelo como en diagrama, diez Decision Nodes, cuatro Merge Nodes y veinte guardas. Nombres, tipos, partición de cada nodo, extremos y guardas coinciden con fuente canónica §2 y guía; sin flujos adicionales, omitidos o con nombre. Se mantienen facultad y contexto, resolución de Configuracion, admisibilidad/equivalencia, presentación y confirmación, revalidación y garantía efectiva antes de baja. La asignación por defecto existente o establecida converge antes de Dar de baja la asignación confirmada. La garantía no acreditada tras el establecimiento conduce a límites sin baja prevista ni negación de posibles efectos. No confirmación, impedimentos y límites finales conservan sus recorridos diferenciados.

**Revisión visual independiente:** nombres actualizados íntegros y legibles, incluidas decisiones y Merge con rotulación más larga; veinte guardas visibles, particiones delimitadas y cruces diferenciados de convergencias. Se siguen la alternativa equivalente, la asignación por defecto existente/establecida y las cuatro comunicaciones hacia Fin. No se detectan recortes ni ambigüedades relevantes que exijan ajustes. La imagen acredita legibilidad y el XMI acredita campos, pertenencias y conexiones; ninguno sustituye al otro.

**Estado:** coincidencia editorial actual de DA-066 acreditada y pendiente de §26.206 cerrado. CU-067, DA-066 y guía DA conservan 1.2 Consolidados; no cambian reglas, tipos, particiones, flujos o guardas ni se repite su primera consolidación formal. La lista anterior sigue siendo una copia exacta útil para reconstrucción, pero deja de ser trabajo pendiente. No se requiere otro adjunto de DA-066 mientras no cambie su modelo.

DS-018/guía y CU-068/DA-067/guía DA mantienen 1.0 Consolidados; guías CU conservan su futura materialización temática independiente. RF-000 y DOM-002 mantienen En revisión, y DC-031 sigue pausado. El cierre se limita a DA-066, sin extenderlo automáticamente al resto del XMI. Siguiente trabajo: seleccionar el próximo objetivo autónomo desde inventario, cobertura y fuentes vigentes, sin reservar identificadores por continuidad numérica.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
