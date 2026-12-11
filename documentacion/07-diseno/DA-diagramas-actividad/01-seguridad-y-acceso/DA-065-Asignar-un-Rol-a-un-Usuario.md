# DA-065 — Asignar un Rol a un Usuario

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-065 — Asignar un Rol a un Usuario.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-065 — Asignar un Rol a un Usuario |
| **Identificador** | DA-065 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-15 |
| **Última revisión** | 2026-10-16 |
| **Descripción** | Representa una asignación manual de Rol a Usuario mediante autorización específica, identificación de sujetos, admisibilidad, equivalencia, confirmación, revalidación y conservación de UsuarioRol, diferenciando no confirmación, impedimento y límites sin atribuir autorización universal. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · ARQ-000 · DOM-001 · DOM-002 · DOM-003 · RF-000 · PRC-016 · DC-001 · CU-001 · CU-002 · CU-003 · CU-004 · CU-005 · CU-023 · CU-031 · CU-032 · CU-033 · CU-034 · CU-052 · CU-066 · DA-065 |
| **Dependencias** | RF-SEG-001/002 · RN-SEG-001/002/003/004/005 · DOM-003 §§12.9/12.10/12.11 · PRC-016 §§8/9/14 · RF-CAL-001/006 · RN-CAL-001/002 · RN-AUD-001/002/003/004 · RF-CFG-005/RN-CFG-009 cuando Tipo proceda |
| **Palabras clave** | UsuarioRol, Usuario, Rol, seguridad, ámbito, vigencia, asignación, confirmación, histórico |

---

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones, convergencias y fronteras](#3-decisiones-convergencias-y-fronteras)
- [4. Estado y comprobación para construcción](#4-estado-y-comprobación-para-construcción)
  - [4.1. Revisión visual y cierre material](#41-revisión-visual-y-cierre-material)
- [5. Revisión formal y global y primera consolidación](#5-revisión-formal-y-global-y-primera-consolidación)
  - [5.1. Criterios de DA-000 §19](#51-criterios-de-da-000-19)

---

## 1. Alcance y particiones

Nivel funcional o conceptual derivado de [CU-066](../../../05-casos-uso/CU-01-seguridad-acceso/CU-066-Asignar-un-Rol-a-un-Usuario.md). Una propuesta manual acotada sobre Usuario/Rol existentes; no administración completa de PRC-016.

**Documentation exacta del diagrama:**

> Representa una asignación manual de Rol a Usuario mediante autorización específica, identificación de sujetos, admisibilidad, equivalencia, confirmación, revalidación y conservación de UsuarioRol, diferenciando no confirmación, impedimento y límites sin atribuir autorización universal.

**Partición Administrador del Sistema — Documentation exacta:**

> Representa a quien solicita, precisa y confirma o no confirma una asignación manual de Rol a un Usuario bajo responsabilidad administrativa y autorización específicas para el alcance propuesto.

**Partición Sistema — Documentation exacta:**

> Representa identificación de sujetos y contexto, comprobación de facultad de asignación, suficiencia, correspondencia, admisibilidad y equivalencia, presentación y revalidación de propuesta y conservación de UsuarioRol e histórico sin conceder capacidades universales.

## 2. Nodos y recorrido canónico

Referencias auxiliares documentales fuera de nombres y Documentation funcionales. Control Flows sin nombre; sólo salidas de Decision Nodes tienen guarda.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Administrador del Sistema · Initial Node | Inicio | Inicia una solicitud manual de asignación de Rol a un Usuario bajo contexto administrativo verificable. | N02 — Solicitar asignación de Rol a Usuario |
| N02 | Administrador del Sistema · Action | Solicitar asignación de Rol a Usuario | Solicita asignar un Rol existente a un Usuario existente en un alcance propuesto, sin crear sujetos, modificar credenciales o ejecutar operaciones del destinatario. | N03 — Identificar Usuario, Rol y contexto de asignación |
| N03 | Sistema · Action | Identificar Usuario, Rol y contexto de asignación | Identifica sujetos, necesidad y alcance propuestos para comprobar facultad específica de concesión, sin deducir potestad universal del nombre del actor. | N04 — ¿Está autorizada esta asignación en su alcance? |
| N04 | Sistema · Decision Node | ¿Está autorizada esta asignación en su alcance? | Comprueba facultad del actor para conceder este Rol al Usuario y alcance concretos; ausencia, indeterminación o regla esencial desconocida impide sin presumir delegación universal. | [sí] N05 — Precisar condiciones, ámbito y vigencia de asignación; [no] N28 — Reunir impedimentos de asignación |
| N05 | Administrador del Sistema · Action | Precisar condiciones, ámbito y vigencia de asignación | Precisa Usuario destinatario, Rol, ámbito, vigencia, Estado, origen y condiciones pertinentes, diferenciando omisión conocida de información esencial desconocida. | N06 — Recuperar sujetos, reglas y asignaciones previas |
| N06 | Sistema · Action | Recuperar sujetos, reglas y asignaciones previas | Recupera Usuario, Rol, condiciones, reglas y asignaciones anteriores en el alcance permitido, sin revelar información ajena o suplir reglas desconocidas con permisos supuestos. | N07 — ¿Es suficiente el contexto de asignación? |
| N07 | Sistema · Decision Node | ¿Es suficiente el contexto de asignación? | Comprueba información esencial de sujetos, necesidad, condiciones, ámbito, temporalidad y fundamento para valorar la propuesta conjunta sin crear identidades o políticas ficticias. | [sí] N08 — Contrastar sujetos y naturaleza de seguridad del Rol; [no] N28 — Reunir impedimentos de asignación |
| N08 | Sistema · Action | Contrastar sujetos y naturaleza de seguridad del Rol | Contrasta identidades de Usuario y Rol y su significado de seguridad, distinguiendo destinatario, asignador y actor y evitando convertir funciones del dominio en Roles. | N09 — ¿Son inequívocos los sujetos y el Rol de seguridad? |
| N09 | Sistema · Decision Node | ¿Son inequívocos los sujetos y el Rol de seguridad? | Comprueba correspondencia inequívoca de Usuario, Rol y función de seguridad; nombre coincidente o función académica u operativa no acredita esa correspondencia. | [sí] N10 — Valorar admisibilidad conjunta de la asignación; [no] N28 — Reunir impedimentos de asignación |
| N10 | Sistema · Action | Valorar admisibilidad conjunta de la asignación | Valora propuesta, facultad, sujetos, ámbito, vigencia, Estado, origen y antecedentes como asignación nueva o equivalente, sin eludir mantenimiento o confundir autorización con habilitación funcional. | N11 — ¿Es admisible la asignación propuesta? |
| N11 | Sistema · Decision Node | ¿Es admisible la asignación propuesta? | Distingue propuesta conjunta permitida de incompatibilidad, falta de sustento o mantenimiento ajeno; no interpreta confirmación futura como subsanación de reglas o facultad ausentes. | [sí] N12 — ¿Existe una asignación equivalente completa y aplicable?; [no] N28 — Reunir impedimentos de asignación |
| N12 | Sistema · Decision Node | ¿Existe una asignación equivalente completa y aplicable? | Comprueba Usuario, Rol, necesidad, ámbito, vigencia, Estado y contexto realmente conservados; una relación histórica o pareja nominal no demuestra equivalencia aplicable. | [sí] N13 — Conservar trazabilidad de asignación equivalente; [no] N14 — Presentar propuesta y alcance de asignación |
| N13 | Sistema · Action | Conservar trazabilidad de asignación equivalente | Conserva solicitud y equivalencia completas en el alcance permitido sin crear redundancia, reactivar antecedentes o ampliar condiciones de la asignación existente. | N22 — Reunir asignación nueva o equivalente |
| N14 | Sistema · Action | Presentar propuesta y alcance de asignación | Presenta Usuario destinatario, Rol, condiciones, ámbito, vigencia y alcance propuestos de forma interpretable antes de solicitar confirmación de la nueva asignación. | N15 — Confirmar o no confirmar la asignación propuesta |
| N15 | Administrador del Sistema · Action | Confirmar o no confirmar la asignación propuesta | Expresa confirmación o no confirmación de la propuesta concreta presentada, sin subsanar falta de autorización o admitir silenciosamente un alcance distinto. | N16 — ¿Confirma la asignación propuesta? |
| N16 | Administrador del Sistema · Decision Node | ¿Confirma la asignación propuesta? | Distingue confirmación expresa de no confirmación voluntaria previa; no representa fallo, cancelación o reversión de una asignación ya creada. | [sí] N17 — Revalidar propuesta y facultad antes de asignar; [no] N26 — Conservar decisión de no asignar |
| N17 | Sistema · Action | Revalidar propuesta y facultad antes de asignar | Comprueba sujetos, Rol, condiciones, reglas, propuesta confirmada, facultad de concesión y asignaciones previas actuales antes de crear, sin sobrescribir cambios intervenidos. | N18 — ¿Sigue siendo admisible crear la asignación confirmada? |
| N18 | Sistema · Decision Node | ¿Sigue siendo admisible crear la asignación confirmada? | Comprueba continuidad de la propuesta confirmada; cambio esencial, pérdida de facultad, indeterminación o equivalente surgido impide aplicar la propuesta anterior sin duplicar o ampliar alcance. | [sí] N19 — Registrar nueva asignación UsuarioRol; [no] N28 — Reunir impedimentos de asignación |
| N19 | Sistema · Action | Registrar nueva asignación UsuarioRol | Registra una asignación nueva admisible para exactamente un Usuario y un Rol, con el alcance confirmado, sin modificar Roles, Permisos, PermisoRol, credenciales o sesiones. | N20 — Conservar condiciones, origen y trazabilidad de asignación |
| N20 | Sistema · Action | Conservar condiciones, origen y trazabilidad de asignación | Conserva condiciones, ámbito, vigencia, Estado, Fechas funcionales, origen y Usuario asignador o actor exigibles sin presentar recepción de datos como conservación completa. | N21 — Preservar el histórico funcional de seguridad |
| N21 | Sistema · Action | Preservar el histórico funcional de seguridad | Preserva información necesaria para interpretar asignaciones y autorización históricas independientemente de Auditoria, sin reescribir actuaciones anteriores desde el Estado actual. | N22 — Reunir asignación nueva o equivalente |
| N22 | Sistema · Merge Node | Reunir asignación nueva o equivalente | Reúne nueva asignación o equivalente completo como alternativas sin concurrencia antes de comprobar conservación exigible. | N23 — ¿Se ha conservado el alcance exigible de la asignación? |
| N23 | Sistema · Decision Node | ¿Se ha conservado el alcance exigible de la asignación? | Comprueba UsuarioRol o equivalente y condiciones, origen, asignador, Fechas e histórico o trazabilidad exigibles, distinguiendo completitud de parcialidad, fallo o indeterminación esenciales. | [sí] N24 — Comunicar asignación y alcance conservados; [no] N25 — Comunicar límites de conservación de asignación |
| N24 | Sistema · Action | Comunicar asignación y alcance conservados | Comunica asignación nueva o equivalente y alcance realmente conservados sin afirmar permiso universal, acceso inmediato, funcionalidad habilitada o validez de operaciones futuras. | N31 — Fin |
| N25 | Sistema · Action | Comunicar límites de conservación de asignación | Comunica alcance conocido y límites esenciales sin afirmar completitud, ausencia absoluta de efectos, reversión o reparación automáticas. | N31 — Fin |
| N26 | Sistema · Action | Conservar decisión de no asignar | Conserva no confirmación y motivo o trazabilidad permitidos sin crear UsuarioRol por la propuesta ni modificar o retirar asignaciones anteriores. | N27 — Comunicar asignación no confirmada |
| N27 | Sistema · Action | Comunicar asignación no confirmada | Comunica que la propuesta nueva no se aplicó por no confirmación previa, sin confundirlo con fallo, retirada de Roles existentes o reversión posterior. | N31 — Fin |
| N28 | Sistema · Merge Node | Reunir impedimentos de asignación | Reúne falta de facultad, insuficiencia, sujetos ambiguos, propuesta inadmisible o pérdida de sustento antes de crear como alternativas previas a la asignación. | N29 — Conservar motivo de asignación impedida |
| N29 | Sistema · Action | Conservar motivo de asignación impedida | Conserva motivo y trazabilidad permitidos sin crear sujetos o asignaciones ficticios ni modificar, reactivar, duplicar o reparar relaciones existentes. | N30 — Comunicar asignación impedida |
| N30 | Sistema · Action | Comunicar asignación impedida | Comunica impedimento y límites permitidos sin revelar datos ajenos ni atribuir asignación, facultad o capacidades no conservadas. | N31 — Fin |
| N31 | Sistema · Activity Final Node | Fin | Finaliza con asignación nueva o equivalente conservada, límites de conservación, propuesta no confirmada o asignación impedida, sin extender el resultado a autorización universal. | Sin salida |

## 3. Decisiones, convergencias y fronteras

Ocho decisiones: facultad específica, suficiencia, sujetos/naturaleza de seguridad, admisibilidad conjunta, equivalencia, confirmación, continuidad antes de crear y conservación. Administrador del Sistema contiene Inicio/solicitud/precisión/confirmación/decisión de confirmación 1/2/5/15/16; Sistema restantes. Partición externa no convierte Usuario destinatario en Actor interactivo.

Propuesta nueva se presenta 14 y confirma o no confirma 15/16. Equivalente completo 13 no crea una asignación ficticia ni requiere confirmar una nueva creación inexistente. Revalidación 17/18 precede registro 19. Merge 22 recibe equivalente/nuevo desde 13/21; Merge 28 reúne cinco impedimentos desde 4/7/9/11/18. No confirmación 16 → 26 → 27 separada de impedimento y fallo/limitación de conservación. Comunicaciones 24/25/27/30 llegan a Fin 31; cuatro conexiones terminales explícitas. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sin Fork/Join, bucle, espera, cancelación o interrupción definidos.

Una asignación conserva Usuario/Rol y condiciones; no concede autorización universal, habilita funcionalidad, valida una operación, crea sesión o cambia credenciales. Ámbito/vigencia/Estado e histórico conservan significado contextual. No modificación o reactivación silenciosa, delegación/autoasignación universal o reparación de sujetos. Fuente CU §§2/7 mantiene RN-SEG-002 y multiplicidades DC-001, frontera con PermisoRol y pausa de Configuracion. Revisión global posterior no debe convertir un intento o parcialidad esencial en asignación completa o reversión automática.

## 4. Estado y comprobación para construcción

**0.1 — En elaboración.** Grafo documental previsto y ahora contrastado: 31 nodos, dos particiones, 38 Control Flows, ocho Decision Nodes, dos Merge Nodes y dieciséis guardas. Todos los nodos alcanzables desde Inicio y todos los recorridos con salida terminal en la definición canónica. Tabla, guía y modelo material coincidentes según §4.1.

**Primera consolidación 2026-10-16:** CU-066, DA-065 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36); no confirmación previa diferenciada de fallos en criterio 25. Guía CU **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste pendientes. Sin correcciones materiales pendientes en DA-065 ni nuevo DS.

### 4.1. Revisión visual y cierre material

**Contraste material cerrado 2026-10-16:** imagen DA-065 — Asignar un Rol a un Usuario.jpg y fav(8).xmi de esta entrega. La imagen ha podido abrirse y revisarse pese al aviso inicial de copia local; ese aviso no constituye defecto documental o del diagrama.

Contraste completo: **31 nodos, dos particiones, 38 Control Flows, ocho Decision Nodes, dos Merge Nodes y dieciséis guardas**, conformes con fuente y guía. Nombres, tipos de representación, Documentation exacta de diagrama/particiones/todos los nodos, pertenencias, extremos y guardas coinciden. Flujos sin nombre, sin conexiones o nodos funcionales adicionales o duplicados. No se han detectado diferencias pendientes.

Administrador del Sistema contiene Inicio/solicitud/precisión/confirmación/decisión de confirmación 1/2/5/15/16; Sistema restantes. Presentación 14, confirmación 15/16 y revalidación 17/18 antes de registro 19. Merge 22 recibe equivalente/nuevo desde 13/21; Merge 28 cinco impedimentos desde 4/7/9/11/18. No confirmación 16 → 26 → 27 diferenciada de impedimento/fallo y límites de conservación. Las cuatro comunicaciones llegan al mismo Fin, sin nombre ni guarda en esos flujos:

| Origen | Destino |
| --- | --- |
| N24 — Comunicar asignación y alcance conservados | N31 — Fin |
| N25 — Comunicar límites de conservación de asignación | N31 — Fin |
| N27 — Comunicar asignación no confirmada | N31 — Fin |
| N30 — Comunicar asignación impedida | N31 — Fin |

Cada Action tiene una entrada y una salida, Inicio sin entrada y Fin sin salida. Sólo salidas de decisiones tienen guarda; precisión hacia recuperación y recuperación hacia suficiencia sin guarda. Todos los recorridos canónicos están completos. Sin Fork/Join, bucle, espera, cancelación o interrupción definidos.

**Revisión visual independiente:** nombres íntegros, dieciséis guardas visibles y recorridos legibles; cruces diferenciados de convergencias mediante saltos/trazado, confirmación en partición externa y cuatro salidas de comunicación hacia Fin identificables. Sin recortes de nombres o ajustes de tamaño/conexiones pendientes. La revisión XMI no sustituye esta comprobación visual.

Se mantiene actuación manual acotada sobre Usuario/Rol existentes y facultad específica de concesión. Equivalencia no duplica/reactiva, nueva propuesta exige confirmación/revalidación y conservación efectiva se distingue de intento o parcialidad. Asignación no demuestra autorización universal, habilitación funcional, validez de operación, nueva sesión o cambio de credenciales. Histórico funcional independiente de Auditoria; no se modifican autorización pasada o actuaciones previas. No se introducen políticas de delegación/autoasignación o aprobadores ausentes.

**Estado:** CU-066, DA-065 y guías mantienen 0.1 En elaboración. Pendientes revisión formal/global, fase En revisión guardada y primera consolidación; no se confunde cierre material con consolidación. Guía CU con materialización/contraste en futura vista temática pendientes independientes. DS evaluado sin nuevo identificador. Conformidad limitada a DA-065, no a otros diagramas de la exportación. Adjuntos conservados sin modificación; sufijo automático de XMI no constituye error documental.

## 5. Revisión formal y global y primera consolidación

Revisión formal y global completada el 2026-10-16 conforme a CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §14.4, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. CU-066, DA-065 y guía DA se guardaron previamente en 0.1 En revisión; la fase queda diferenciada de la primera consolidación. Matrices de criterios literales con evidencia individual. La revisión documental del CU no se presenta como materialización futura acreditada.

Comprobados propósito, alcance, estructura, coherencia interna y entre CU/DA/guías, fuentes responsables, referencias, enlaces/rutas afectados, dependencias, terminología, ejemplos, fechas, versiones, estados, trazabilidad y pendientes. RF-SEG-001/002, RN-SEG-001/002/003/004/005, DOM-001 UsuarioRol/Rol, DOM-003 §§12.9–12.11, PRC-016 y DC-001 sustentan la relación y su gestión. RF-CAL-001/006 y RN-CAL-001/002 para Fechas; RN-AUD-001/002/003/004 para histórico y trazabilidad/origen. RF-000 y DOM-002 conservan su estado 0.9 En revisión; consolidar la unidad no modifica esos estados o cierra sus familias.

Unidad revisada: una asignación manual acotada de Rol existente a Usuario existente mediante UsuarioRol, sin macrogestión de PRC-016. Cada relación vincula exactamente un Usuario y un Rol. Varios Roles permanecen independientes y no forman Rol compuesto implícito. Alta no crea/modifica Persona, Usuario, Rol, Permiso o PermisoRol; modificación, baja, reactivación, administración masiva y provisión/primer administrador mantienen objetivos propios.

Administrador del Sistema atribuido expresamente en CU-066 según CU-000 §9.5 bis por actuación sensible, sin afirmar que PRC-016 impone ese nombre o que equivale a un Rol técnico homónimo. Usuario destinatario/asignador/actor diferenciados. Destinatario no Actor secundario sin interacción propia. Facultades de concesión para Usuario/Rol/alcance concretos, distintas de autenticación o autorización para otra operación. Falta de regla o autorización esencial impide sin permiso presumido. No se inventan jerarquía de administradores, delegación universal, segundo aprobador, excepción o prohibición universal de autoasignación; coincidencia de sujetos requiere reglas aplicables.

Identidades y naturaleza de seguridad inequívocas antes de admisibilidad. Rol no sustituye funciones académicas, profesionales u operativas; ejemplos Instructor principal, conductor o Centro principal preservan RN-SEG-004. Nombre coincidente no acredita identidad, capacidades o facultad. Ámbito sustentado sin alcance global por omisión; restricciones de UsuarioRol y PermisoRol no duplicadas artificialmente. Estado, vigencia, Fecha y existencia histórica diferenciados, sin inicio inmediato, Estado activo, extremos o zona horaria universales. Fecha/Tipo conserva naturaleza/precisión pertinentes y marcas técnicas no sustituyen temporalidad funcional. Vigencia futura no satisface una condición actual ni exige espera/agenda automática. Aplicación histórica requiere fundamento permitido, sin reconstruir autorización pasada desde información actual.

RN-SEG-002, DOM-003 §12.9 y DC-001 mantiene al menos un Rol aplicable por Usuario. No se rebaja multiplicidad o inventa reparación de sujetos. La regla no exige sustituir otro Rol al añadir uno, ni una asignación futura acredita por sí sola cumplimiento presente. Contextos iniciales/excepcionales sólo si están sustentados en su fuente responsable; no se resuelve aquí arranque del primer administrador. Bajas y retirada del último Rol se mantienen fuera y conservarán controles propios.

Equivalencia según PRC-016 §§8.15/9.3: Usuario/Rol, necesidad, ámbito, vigencia, Estado y contexto realmente conservados y aplicables. No unicidad universal por pareja nominal ni antecedente histórico convertido en equivalencia. Misma relación con información o condiciones que requieren mantenimiento no se duplica, corrige, amplía o reactiva silenciosamente. Ante equivalente completo se conserva trazabilidad sin asignación ficticia; ante propuesta realmente distinta se exige fundamento suficiente.

Propuesta nueva presentada con sujetos, condiciones y alcance interpretable antes de confirmación expresa. Confirmación no subsana incompatibilidad ni falta de facultad. No confirmación previa conserva decisión sin crear asignación y se distingue de impedimento/fallo o reversión posterior. Revalidación N17/N18 antes de registro N19 comprueba sujetos, Rol, reglas, antecedentes, propuesta confirmada, facultad y alcance actuales. Cambio esencial, equivalente surgido o indeterminación impide propuesta anterior sin sobrescribir o ampliar; otra propuesta exige valoración/confirmación propias. No bucle, espera, bloqueo, transacción o rollback técnico impuestos.

Conservar UsuarioRol no equivale a autorización positiva para toda operación: intervienen asignaciones aplicables, Roles, PermisoRol/Permiso, ámbito/vigencia/Estado y demás condiciones. Habilitación mediante Configuracion y validez funcional de la operación permanecen distintas. No insertar Configuracion como eslabón artificial de la cadena ni declarar inválida una asignación por funcionalidad deshabilitada. No se ejecutan operaciones protegidas para probar la concesión ni se crean/cambian sesión o credenciales. CU-001 a CU-005, CU-023/052 y CU-031 a CU-034 mantienen acceso/credenciales, configuración y auditabilidad; sin include/extend por compartir contexto.

Tipo sólo para clasificaciones realmente aplicables, incluidas Fecha/Estado cuando proceda según RF-CFG-005/RN-CFG-009. Significado general, rama/anclaje, agrupadores/hojas y opciones conforme a reglas aplicables al elemento asociado; no se fija catálogo, profundidad, seleccionabilidad o rama histórica universal. Añadir una etiqueta no crea Rol/Permiso o capacidad nueva. Catálogo completo, políticas generales de seguridad y estructura interna de Configuracion mantienen seguimiento independiente y pausa de DC-031.

Solicitud, confirmación, creación y conservación efectiva diferenciadas. Conservar condiciones, Fechas, origen y actor/asignador realmente exigibles. RF-SEG-002/RN-SEG-005 y PRC-016 §§8.43–8.47 conserva reconstrucción histórica; Auditoria complementa UsuarioRol e histórico y no los sustituye. Parcialidad/fallo/indeterminación esenciales no acreditan completitud, ausencia absoluta de efectos o reversión. Comunicar límites no suple obligación esencial; fallo posterior de comunicación no borra asignación válida. Asignación actual no reescribe quién estaba autorizado antes ni actuaciones históricas. Origen manual de esta unidad no absorbe actuaciones automáticas aunque PRC-016 admita otros orígenes.

Histórico H2 contrastado: 03-INVENTARIO-CLASES.md y Relaciones_Unificadas.md, Clase 36 — Rol §§9.1/9.2/9.4. Relación Usuario–Rol allí pendiente; no se presenta UsuarioRol como cierre histórico previo. No importar tabla usuario_rol, claves, índices, rama 610100, niveles fijos, actores o modelos técnicos. DOM/PRC/DC vigentes conserva autoridad; fuente histórica sólo procedencia/contraste. Caso activo comprensible sin consultar histórico.

DA y guía coinciden en 31 nodos, dos particiones, 38 flujos, ocho decisiones, dos Merge y dieciséis guardas. Administrador 1/2/5/15/16; Sistema restantes. Presentación 14, confirmación 15/16 y revalidación 17/18 antes de N19. Merge N22 recibe N13/N21 y Merge N28 cinco impedimentos; no confirmación N16 → N26 → N27. Comunicaciones N24/N25/N27/N30 alcanzan Fin N31 sin nombre/guarda. Sólo decisiones llevan guardas; precisión hacia recuperación y recuperación hacia suficiencia sin guarda. Sin Fork/Join, bucle, espera, cancelación o interrupción definidos. Documentation exacta junto a diagrama, particiones y cada nodo; conexiones con códigos auxiliares/nombres completos al existir extremos.

Se conserva contraste material de §26.189 y DA-065 §4.1: imagen DA-065 — Asignar un Rol a un Usuario.jpg y fav(8).xmi revisados independientemente, con nombres/Documentation, tipos, pertenencias, extremos y guardas conformes, sin omisiones o recortes. Cuatro conexiones terminales ya presentes en la entrega inicial. La revisión formal no cambia textos UML o comportamiento, ni exige nuevos adjuntos. Conformidad limitada a DA-065, no a todos los diagramas del XMI; sufijos automáticos no son errores.

DS reevaluado conforme a DS-000 §§5/6.1: orden de confirmación/revalidación/registro/conservación suficientemente claro en DA, sin colaboración temporal adicional suficientemente definida que aporte claridad ahora. Ausencia de sistema externo no excluye DS; reevaluar si aparecen mensajes relevantes, integración o efectos coordinados. No inventar servicio, proveedor, directorio externo o segundo aprobador para lifelines. Sin identificador nuevo. Guía CU revisada documentalmente, Actor general y Use Case/Association conformes; futura vista temática y contraste material pendientes independientes, sin UCD individual aislado o alteración prematura de vista consolidada.

Rutas CU-01-seguridad-acceso y DA 01-seguridad-y-acceso verificadas; guías por tipo. Índices coordinados: 66 CU, 65 DA, diez grupos DA y cinco en seguridad/acceso. Sin movimientos de paquetes/modelos UML por consolidación. Ningún pendiente esencial impide comprender el objetivo delimitado. Resto de PRC-016, políticas generales, provisión, materialización futura CU, ajustes terminológicos de otros diagramas y pausa DC-031 conservan seguimiento independiente. No se inicia implementación técnica.

### 5.1. Criterios de DA-000 §19

| Nº | Criterio literal | Resultado | Evidencia |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | CU §7: facultad, sujetos, admisibilidad, confirmación y conservación justifican DA. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1: CU-066 enlazado como fuente canónica. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | Cabecera y CU §7: fuentes directas/contextuales DOM/RF/RN/PRC/DC identificadas. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | CU §7: histórico H2 contrastado, sin recuperar tablas/actores/decisiones pendientes como vigentes. |
| 5 | su nivel de representación está declarado; | Conforme | §1: nivel funcional o conceptual declarado. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | §§1–3: responsabilidades funcionales; sin mecanismo técnico de autorización o persistencia. |
| 7 | las actividades tienen un significado claro; | Conforme | §2: 31 nodos con nombres y significado definidos. |
| 8 | la granularidad resulta coherente; | Conforme | §§2/3: una asignación acotada; ocho decisiones y dos convergencias pertinentes. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | §2: Documentation exacta de cada Action. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía: Documentation junto al propio elemento durante creación. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | §3: ocho condiciones reales de autorización, suficiencia, sujetos, admisibilidad, equivalencia, confirmación, continuidad y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU §§1/2/7: PRC-016 y reglas sustentan controles; confirmación/revalidación identificadas como concreción del procedimiento. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | §2: dieciséis guardas sí/no, incertidumbre esencial no afirmativa. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | N01–N31 sólo referencias auxiliares; nombres/Documentation funcionales legibles sin códigos. |
| 15 | las alternativas relevantes están representadas; | Conforme | §2: nueva, equivalente, no confirmada, impedida y limitada tienen recorrido. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | N22 reúne N13/N21 y N28 cinco impedimentos alternativos. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin concurrencia definida; no Fork/Join. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | §3: Merge de alternativas, no sincronización. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | §3: no concurrencia ni implementación técnica anticipada. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | §§1–3: Administrador 1/2/5/15/16 y Sistema restantes. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | §1: particiones expresan responsabilidad, no clases o componentes. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Guía CU paso 1 reutiliza Actor canónico; partición externa no duplica Actor ni crea destinatario interactivo. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | §1/CU §7: sin directorio externo, servicio, proveedor o aprobador inventados. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | N28/N29/N30 y N23/N25 representan impedimento y conservación incompleta. |
| 25 | las cancelaciones se diferencian de los fallos; | Conforme | N16/N26/N27: no confirmación voluntaria previa distinta de fallo, impedimento, cancelación o reversión posteriores. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | Sin interrupción funcional definida; N31 finaliza recorridos. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | N24/N25/N27/N30 identifica resultado según recorrido. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | N23 distingue asignación conservada de intento/parcialidad. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | N17/N18 antes de N19 y N23 después de conservación; intento y resultado efectivo separados. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | CU §6 y N25: fallo de comunicación no borra asignación válida; parcialidad no implica reversión. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | §§1–3: sin bloqueo, transacción, rollback o mecanismo técnico de concesión. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | CU §7: PRC-016, RF-SEG/CAL, RN, DOM y DC-001 trazables; DS evaluado. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | Guía: 31 pasos con tipo/nombre/partición/Documentation y 38 flujos con extremos completos. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Guía por bloques 1–12/13–23/24–31; cuatro conexiones finales destacadas y revisión material documentada. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | §4.1: imagen revisada, nombres íntegros, guardas y recorridos legibles. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | No notas UML que sustituyan comportamiento. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | §4.1: fav(8).xmi confirma estructura/textos, pertenencias, extremos y guardas. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | §4.1: imagen revisada independientemente; XMI no sustituye lectura visual. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Tabla §2, guía y modelo contrastado coinciden. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | §4.1/inventario §26.189: adjuntos y modelo contrastado trazables a esta fuente. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | §§2/3: secuencia, responsabilidades y salidas diferenciadas aportan claridad respecto de prosa. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | Cabecera/ruta/README: DA-065 estable en 01-seguridad-y-acceso. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | README DA e inventario §26.190 coordinan existencia, versión y estado. |

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
