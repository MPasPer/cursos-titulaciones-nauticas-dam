# DA-072 — Reactivar una asignación de Permiso a un Rol

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-072 — Reactivar una asignación de Permiso a un Rol.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-072 — Reactivar una asignación de Permiso a un Rol |
| **Identificador** | DA-072 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Ángel Pastora Pereila |
| **Fecha de creación** | 2026-10-18 |
| **Última revisión** | 2026-10-18 |
| **Descripción** | Representa una reactivación manual del mismo PermisoRol con baja anterior sustentada, facultad específica, procedencia y condiciones válidas, garantías y equivalencia, confirmación y revalidación, conservación del intervalo de baja y nueva situación y resultados o límites diferenciados. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · ARQ-000 · DOM-001 · DOM-002 · DOM-003 · RF-000 · PRC-016 · DC-001 · CU-066 · CU-067 · CU-068 · CU-069 · CU-070 · CU-071 · CU-072 · CU-073 · DA-072 |
| **Dependencias** | RF-SEG-001/002 · RN-SEG-001/002/003/004/005 · DOM-003 §12.11 · PRC-016 §§7.19/8.22/8.28/8.44–8.49/9.7/9.16/10.17/10.18/14.10 · RF-CAL-001/006 · RN-CAL-001/002 · RN-AUD-001/002/003/004 · RF-CFG-005/RN-CFG-009 cuando Tipo proceda |
| **Palabras clave** | PermisoRol, reactivación, baja anterior, Rol por defecto, ámbito, vigencia, histórico |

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

Nivel funcional o conceptual derivado de [CU-073](../../../05-casos-uso/CU-01-seguridad-acceso/CU-073-Reactivar-una-asignacion-de-Permiso-a-un-Rol.md). Reactivación manual del mismo PermisoRol; resto de PRC-016 independiente.

**Documentation exacta del diagrama:**

> Representa una reactivación manual del mismo PermisoRol con baja anterior sustentada, facultad específica, procedencia y condiciones válidas, garantías y equivalencia, confirmación y revalidación, conservación del intervalo de baja y nueva situación y resultados o límites diferenciados.

**Partición Administrador del Sistema — Documentation exacta:**

> Representa a quien solicita, precisa y confirma o no confirma la reactivación manual del mismo PermisoRol bajo responsabilidad administrativa y facultad específicas para sus condiciones y alcance.

**Partición Sistema — Documentation exacta:**

> Representa identificación de asignación y baja anterior, procedencia, validez renovada, garantías, equivalencia, presentación y revalidación de propuesta y conservación de reactivación e histórico, sin crear otra relación o borrar la baja previa.

## 2. Nodos y recorrido canónico

N01–N33 sólo referencias auxiliares fuera de nombres/Documentation. Control Flows sin nombre; guardas sólo en salidas de Decision Nodes.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Administrador del Sistema · Initial Node | Inicio | Inicia una solicitud manual de reactivación de un PermisoRol bajo contexto administrativo identificable. | N02 — Solicitar reactivación de una asignación de Permiso a un Rol |
| N02 | Administrador del Sistema · Action | Solicitar reactivación de una asignación de Permiso a un Rol | Solicita reactivar una asignación concreta previamente dada de baja, sin crear otro PermisoRol o sustituir el Rol y el Permiso de la relación. | N03 — Identificar asignación y contexto de reactivación |
| N03 | Sistema · Action | Identificar asignación y contexto de reactivación | Identifica PermisoRol, Rol, Permiso y alcance inicial para comprobar facultad específica de reactivación sin presumirla por autenticación, nombre administrativo o facultad de concesión, modificación o retirada. | N04 — ¿Está autorizada la reactivación en su alcance? |
| N04 | Sistema · Decision Node | ¿Está autorizada la reactivación en su alcance? | Comprueba facultad específica para reactivar la relación y condiciones propuestas; ausencia, indeterminación o regla esencial desconocida impide continuar. | [sí] N05 — Precisar condiciones resultantes y efecto de reactivación; [no] N30 — Reunir impedimentos previos de reactivación |
| N05 | Administrador del Sistema · Action | Precisar condiciones resultantes y efecto de reactivación | Precisa necesidad, motivo cuando proceda, ámbito, Estado, vigencia y efecto temporal propuestos, sin recuperar automáticamente condiciones antiguas inválidas o aceptar edición universal de campos. | N06 — Recuperar baja, situación actual y asignaciones pertinentes |
| N06 | Sistema · Action | Recuperar baja, situación actual y asignaciones pertinentes | Recupera contexto permitido de relación, baja anterior, sujetos, condiciones, reglas, histórico y asignaciones actuales pertinentes sin modificar relaciones ni revelar datos ajenos. | N07 — ¿Es suficiente el contexto de reactivación? |
| N07 | Sistema · Decision Node | ¿Es suficiente el contexto de reactivación? | Comprueba información esencial de sujetos, relación, baja anterior, propuesta, facultad, temporalidad y reglas para valorar reactivación y garantías sin inventar hechos. | [sí] N08 — Contrastar identidad y baja anterior de PermisoRol; [no] N30 — Reunir impedimentos previos de reactivación |
| N08 | Sistema · Action | Contrastar identidad y baja anterior de PermisoRol | Contrasta la misma relación, Rol y Permiso y la baja anterior sustentada; caducidad, vigencia futura, nombres o pareja nominal no prueban por sí solos identidad o baja susceptible de esta actuación. | N09 — ¿Son inequívocos la asignación y su baja anterior? |
| N09 | Sistema · Decision Node | ¿Son inequívocos la asignación y su baja anterior? | Comprueba identidad, sujetos y baja histórica interpretables sin sustituir relaciones, reconstruir una baja ficticia o tratar cualquier inaplicabilidad como baja anterior. | [no] N30 — Reunir impedimentos previos de reactivación; [sí] N10 — Determinar procedencia de reactivar el mismo PermisoRol |
| N10 | Sistema · Action | Determinar procedencia de reactivar el mismo PermisoRol | Distingue reactivación del mismo PermisoRol o su equivalente ya conservado de alta nueva, sustitución de sujetos, nueva relación funcional o mantenimiento ajeno que requiere otra actuación responsable. | N11 — ¿Corresponde reactivar la misma asignación? |
| N11 | Sistema · Decision Node | ¿Corresponde reactivar la misma asignación? | Comprueba que la actuación cabe en reactivación del PermisoRol identificado o reconocimiento de reactivación equivalente; otra naturaleza o indeterminación esencial impide esta propuesta sin ejecutar otro objetivo. | [sí] N12 — Valorar validez renovada, efectos y garantías; [no] N30 — Reunir impedimentos previos de reactivación |
| N12 | Sistema · Action | Valorar validez renovada, efectos y garantías | Valora Rol, Permiso, condiciones resultantes, reglas, facultad, temporalidad, efectos del Rol compartido, equivalencia contextual con otras asignaciones y aptitud del Rol por defecto cuando corresponda, sin duplicar, fusionar o sustituir relaciones ni modificar UsuarioRol o Configuracion para hacer admisible la propuesta. | N13 — ¿Es admisible la reactivación propuesta? |
| N13 | Sistema · Decision Node | ¿Es admisible la reactivación propuesta? | Comprueba condiciones y garantías admitidas para nueva reactivación o reconocimiento equivalente; existencia histórica, posesión del Rol o confirmación futura no suplen validez renovada o sustento esencial. | [sí] N14 — ¿Existe una reactivación equivalente completa conservada?; [no] N30 — Reunir impedimentos previos de reactivación |
| N14 | Sistema · Decision Node | ¿Existe una reactivación equivalente completa conservada? | Comprueba mismo PermisoRol, transición, condiciones resultantes, alcance, efecto e histórico de baja y reactivación exigibles; Estado activo aislado u otra relación para el mismo Permiso y Rol no acreditan equivalencia. | [sí] N15 — Conservar reconocimiento de reactivación equivalente; [no] N16 — Presentar propuesta de reactivación y efectos conocidos |
| N15 | Sistema · Action | Conservar reconocimiento de reactivación equivalente | Conserva reconocimiento de reactivación equivalente completa sin repetir transición, alterar Fechas, fusionar relaciones, ocultar baja anterior o reparar antecedentes silenciosamente. | N24 — Reunir reactivación nueva o equivalente |
| N16 | Sistema · Action | Presentar propuesta de reactivación y efectos conocidos | Presenta relación, baja anterior, condiciones resultantes, efecto temporal, garantías, alcance y límites conocidos antes de confirmar nueva reactivación, sin asegurar autenticación o acceso universal. | N17 — Confirmar o no confirmar la reactivación propuesta |
| N17 | Administrador del Sistema · Action | Confirmar o no confirmar la reactivación propuesta | Expresa confirmación o no confirmación del conjunto presentado sin subsanar regla, facultad o condición ausentes ni aceptar cambios esenciales silenciosos. | N18 — ¿Confirma la reactivación propuesta? |
| N18 | Administrador del Sistema · Decision Node | ¿Confirma la reactivación propuesta? | Distingue confirmación expresa de no confirmación voluntaria previa a aplicar la reactivación, sin representar fallo o reversión de una actuación conservada. | [sí] N19 — Revalidar baja, condiciones y facultad actuales; [no] N28 — Conservar decisión de no reactivar |
| N19 | Sistema · Action | Revalidar baja, condiciones y facultad actuales | Revalida relación, Rol, Permiso, baja y situación actuales, condiciones resultantes, reglas, garantías pertinentes, otras asignaciones, equivalencia contextual, efectos, propuesta y facultad inmediatamente antes de actuar, sin sobrescribir cambios intervenidos. | N20 — ¿Conserva validez la reactivación confirmada? |
| N20 | Sistema · Decision Node | ¿Conserva validez la reactivación confirmada? | Comprueba continuidad del conjunto confirmado; cambio esencial, equivalente surgido, conflicto funcional, pérdida de facultad o garantía o indeterminación impide la propuesta anterior sin duplicar o sustituir actuaciones. | [sí] N21 — Reactivar el PermisoRol confirmado; [no] N30 — Reunir impedimentos previos de reactivación |
| N21 | Sistema · Action | Reactivar el PermisoRol confirmado | Aplica reactivación admitida al mismo PermisoRol y sujetos con efecto confirmado, sin crear otra relación, modificar UsuarioRol o Configuracion, ni alterar automáticamente otras asignaciones. | N22 — Conservar reactivación, condiciones y responsabilidad |
| N22 | Sistema · Action | Conservar reactivación, condiciones y responsabilidad | Conserva transición, situación anterior y nueva, condiciones, efecto, Fechas, motivo pertinente, origen y actor real exigibles, sin presentar intento o recepción como conservación completa. | N23 — Preservar baja anterior e intervalo histórico |
| N23 | Sistema · Action | Preservar baja anterior e intervalo histórico | Preserva baja anterior, periodo en que la relación no fue aplicable y reactivación con su nueva situación, independientemente de Auditoria y sin reescribir el pasado como si la baja nunca hubiera ocurrido. | N24 — Reunir reactivación nueva o equivalente |
| N24 | Sistema · Merge Node | Reunir reactivación nueva o equivalente | Reúne reactivación nueva con histórico o reconocimiento equivalente completo como alternativas sin concurrencia antes de comprobar conservación exigible. | N25 — ¿Se ha conservado la reactivación exigible? |
| N25 | Sistema · Decision Node | ¿Se ha conservado la reactivación exigible? | Comprueba identidad, transición, condiciones, efecto, garantías pertinentes, Fechas, origen, actor e histórico de baja y reactivación exigibles, distinguiendo completitud de parcialidad, fallo o indeterminación. | [sí] N26 — Comunicar reactivación y alcance conservados; [no] N27 — Comunicar hechos conocidos y límites de reactivación |
| N26 | Sistema · Action | Comunicar reactivación y alcance conservados | Comunica reactivación nueva o equivalente y alcance efectivo, distinguiendo su efecto temporal de capacidad actual, sin afirmar autenticación, autorización universal o habilitación automática. | N33 — Fin |
| N27 | Sistema · Action | Comunicar hechos conocidos y límites de reactivación | Comunica efectos conocidos y límites esenciales sin afirmar completitud, ausencia absoluta de efectos o reversión y reparación automáticas. | N33 — Fin |
| N28 | Sistema · Action | Conservar decisión de no reactivar | Conserva no confirmación y trazabilidad permitidas sin aplicar la reactivación de esta propuesta ni alterar relación o baja anterior. | N29 — Comunicar reactivación no confirmada |
| N29 | Sistema · Action | Comunicar reactivación no confirmada | Comunica que la nueva propuesta no se aplicó por no confirmación previa, distinguiéndola de impedimento, fallo y reversión posterior. | N33 — Fin |
| N30 | Sistema · Merge Node | Reunir impedimentos previos de reactivación | Reúne falta de facultad, contexto insuficiente, identidad o baja ambiguas, actuación ajena, inadmisibilidad o pérdida de continuidad como alternativas anteriores a aplicar. | N31 — Conservar motivo de reactivación impedida |
| N31 | Sistema · Action | Conservar motivo de reactivación impedida | Conserva motivo y trazabilidad permitidos sin reactivar, crear o fusionar relaciones, cambiar Configuracion o reparar antecedentes para eludir el impedimento. | N32 — Comunicar reactivación impedida |
| N32 | Sistema · Action | Comunicar reactivación impedida | Comunica impedimento y límites permitidos sin revelar datos ajenos o atribuir reactivación y capacidades que no se hayan conservado. | N33 — Fin |
| N33 | Sistema · Activity Final Node | Fin | Finaliza con reactivación nueva o equivalente y alcance conservados, límites, propuesta no confirmada o reactivación impedida, sin ocultar la baja anterior o extender el resultado a acceso universal. | Sin salida |

## 3. Decisiones, convergencias y fronteras

33 nodos, dos particiones, 41 Control Flows, nueve decisiones, dos Merge y dieciocho guardas. Administrador del Sistema contiene Inicio/solicitud/precisión/confirmación/decisión (1/2/5/17/18); Sistema restantes. Cada Action una entrada/salida; decisiones una entrada y dos salidas sí/no; Merge múltiples alternativas y una salida. Inicio sin entrada; Fin recibe cuatro flujos y no tiene salida. Sólo decisiones llevan guardas.

Identidad y baja anterior 8/9 preceden a procedencia 10/11 y valoración de validez/garantías 12/13. Reactivación equivalente 14 [sí] → 15 → Merge 24 sin aplicar 21. Nueva propuesta 14 [no] → 16 → 17/18; confirmación antes de revalidación 19/20 y reactivación 21. Conservación 22 e histórico de baja/intervalo 23 antes de Merge 24 y comprobación 25; comunicación completa 26 o límites 27. No confirmación 18 [no] → 28 → 29. Seis impedimentos desde 4/7/9/11/13/20 confluyen en Merge 30 antes de 31/32. Comunicaciones 26/27/29/32 alcanzan explícitamente Fin 33. Sin Fork/Join, bucle, espera, cancelación o interrupción definidos.

Procedencia y admisibilidad permiten reconocer reactivación equivalente ya conservada del mismo PermisoRol; no obligan a que siga actualmente de baja en esa vía. Baja histórica exigible e identidad se mantienen. Estado activo aislado u otra asignación no prueban equivalencia. Condiciones resultantes, efectos del Rol compartido, equivalencia contextual y aptitud del Rol por defecto pertinente se valoran y revalidan, sin duplicar, fusionar o retirar otras relaciones ni modificar UsuarioRol o Configuracion para compensar. Conservar baja anterior e intervalo no aplicable, sin borrarlos o reconstruirlos desde valores actuales. Histórico independiente de Auditoria; parcialidad no acredita éxito o reversión.

## 4. Estado y comprobación para construcción

**Primera consolidación 2026-10-18:** CU-073, DA-072 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36). Guía CU **0.1 — En elaboración**, con revisión documental completada y materialización/contraste temáticos futuros pendientes. Sin nuevo DS (§26.228).

## 5. Revisión visual y cierre material

**Cierre material 2026-10-18:** DA-072 — Reactivar una asignación de Permiso a un Rol, imagen y fav(9).xmi conformes: 33 nodos, dos particiones, 41 Control Flows y 18 guardas. Nombres, tipos, Documentation, pertenencias, extremos y guardas coinciden con fuente y guía. Sin correcciones materiales pendientes. CU-073, DA-072 y guías mantienen 0.1 En elaboración; pendientes revisión formal/global y fase En revisión guardada antes de primera consolidación (§26.227).

**Entrega:** DA-072 — Reactivar una asignación de Permiso a un Rol.jpg y fav(9).xmi, recibidos el 2026-10-18. Imagen abierta y revisada independientemente pese al aviso inicial de ruta ausente. Adjuntos conservados sin modificación; sufijo automático no es error documental. Conformidad limitada a DA-072, no a los demás diagramas de la exportación.

**Contraste completo:** 33 nodos (20 Actions, nueve Decision Nodes, dos Merge, un Initial Node y un Activity Final Node), dos particiones, 41 Control Flows en modelo y representación y 18 guardas sí/no. Nombres, tipos, pertenencias, extremos y guardas conformes. Documentation del diagrama, dos particiones y 33 nodos coincide con fuente; sin flujos omitidos, adicionales o con nombre. Fuente y guía conservan propiedades, Documentation exacta local y conexiones completas comprobadas en sus 33 pasos.

**Orden y recorridos:** facultad y contexto antes de identidad y baja anterior; procedencia del mismo PermisoRol y validez renovada/efectos/garantías antes de equivalencia. Equivalente completo va a reconocimiento y Merge sin repetir transición. Propuesta presentada y confirmada antes de revalidación y reactivación. Conservación de cambio, efecto, responsabilidad y baja/intervalo histórico precede a comprobación de completitud; resultado o límites diferenciados. No confirmación conserva decisión/comunicación sin reactivar; seis impedimentos previos confluyen antes de motivo/comunicación. Cuatro comunicaciones alcanzan Fin mediante flujos explícitos sin nombre ni guarda.

Cada Action una entrada/salida; decisiones una entrada y dos salidas guardadas; Merge reúne alternativas sin sincronización. Inicio sin entrada; Fin cuatro entradas y sin salida. Grafo coincide con el canónico previamente comprobado: once recorridos estructurales, todos los nodos alcanzables con continuación a Fin, sin Fork/Join, bucle, espera o interrupción definidos.

Se mantiene la misma relación, Rol y Permiso, baja anterior sustentada, condiciones nuevamente válidas, efectos del Rol compartido y equivalencia contextual con otras asignaciones. Estado activo aislado u otra relación no prueba equivalente completo; éste no exige que siga actualmente de baja después de una reactivación ya conservada. No duplicar, fusionar o retirar otras relaciones ni modificar UsuarioRol o Configuracion para compensar. Aptitud y acceso previsto del Rol por defecto cuando corresponda, sin conjunto universal de Permisos. Histórico baja/intervalo/nueva situación independiente de Auditoria, sin reescribir pasado; parcialidad no acredita éxito, ausencia de efectos o reversión. Reactivación no garantiza autenticación, habilitación o acceso universal.

**Revisión visual independiente:** nombres completos y legibles, 18 guardas visibles, particiones delimitadas y cruces diferenciados de convergencias mediante saltos/trazado. Identidad/baja, procedencia, validez/efectos, equivalente, confirmación/revalidación, impedimentos, no confirmación y cuatro conexiones finales identificables sin recortes ni ambigüedades relevantes. Confirmación y decisión en Administrador del Sistema; restantes responsabilidades en sus particiones previstas. No se requieren ajustes gráficos. La revisión XMI complementa y no sustituye esta inspección visual.

**Estado:** contraste material cerrado sin diferencias. CU-073, DA-072 y guías siguen 0.1 En elaboración; siguientes revisión formal/global con fuentes vigentes y fase En revisión guardada antes de primera consolidación. No se requieren otros adjuntos mientras no cambie el modelo. Futura materialización temática CU independiente; DS evaluado sin identificador nuevo. Cierres anteriores, RF-000/DOM-002 En revisión y pausa DC-031 conservados.


**Fase de revisión 2026-10-18:** 0.1 — En revisión. Contraste material cerrado en §26.227; comienza revisión formal/global con fuentes vigentes, diferenciada de primera consolidación conforme a ARQ-000 §21.18.


## 6. Revisión formal y global y primera consolidación

**Primera consolidación 2026-10-18:** CU-073, DA-072 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36). Guía CU **0.1 — En elaboración**, con revisión documental completada y materialización/contraste temáticos futuros pendientes. Sin nuevo DS (§26.228).

**Fase y normas:** CU-073, DA-072 y guía DA se guardaron como 0.1 En revisión antes de completar la revisión y decidir primera consolidación. Aplicados CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §14.4, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. El cierre material §26.227 no sustituye esta revisión global. Notas anteriores conservadas como antecedentes y sustituidas operativamente por este cierre.

**Fuentes:** contrastados DOM-001/003, DC-001, PRC-016, RF-SEG-001/002, RN-SEG-001/002/003/004/005 y RN-AUD-001/002/003/004. RF-000/DOM-002 conservan 0.9 En revisión. PRC-016 §§7.19/8.28/9.16/10.17/10.18/14.10 respalda reactivación, validez renovada y baja anterior conservada; §§8.22/9.7 equivalencia contextual, §§8.44–8.49 trazabilidad e independencia. DOM-003 §12.11 y DC-001 §§7.4/7.5/8.1 conservan un Rol y un Permiso por PermisoRol, multiplicidades 0..* y clase ordinaria con asociaciones, sin relación directa redundante Rol–Permiso.

**Unidad y procedencia:** una reactivación manual del mismo PermisoRol y sujetos, con baja anterior sustentada, distinta de alta nueva, modificación ordinaria, sustitución de sujetos o nueva relación funcional. Caducidad, vigencia futura o cualquier inaplicabilidad no prueban por sí solas una baja susceptible de este objetivo. Existencia histórica no acredita derecho permanente a recuperar capacidades: Rol, Permiso, ámbito, Estado, vigencia y demás condiciones deben admitir aplicación nuevamente. Condiciones resultantes sólo según fuentes responsables, sin edición universal o recuperación automática de valores antiguos inválidos. No borrar/recrear relación, fusionar asignaciones, ocultar baja/intervalo ni ejecutar mantenimiento ajeno como paso oculto.

**Facultad y efecto:** Administrador del Sistema atribuido expresamente conforme a CU-000 §9.5 bis, con facultad específica para reactivación, relación, condiciones y alcance. Autenticación, nombre administrativo, posesión o facultad de conceder/modificar/retirar no la sustituyen. Actor/asignador diferenciados del Rol y Usuarios afectados; si el actor utiliza el Rol se aplican reglas responsables, sin autoampliación, delegación, jerarquía o segundo aprobador universales inventados. Usuarios sin interacción propia no se convierten en Actores.

Efectos sobre el Rol compartido, sin límite ficticio a un Usuario, cálculo masivo inventado, copia de Permisos o Usuario–Permiso directo. Otras asignaciones independientes y capaces de sostener capacidades coincidentes durante la baja, sin duplicar/fusionar/retirar silenciosamente. Un Rol sin Usuarios no impide por sí solo reactivar PermisoRol; no se impone actividad/autorización de todos los Usuarios. Autorización sigue UsuarioRol → Rol → PermisoRol → Permiso y condiciones aplicables; no garantiza autenticación, habilitación o validez funcional.

Rol por defecto: valorar aptitud y acceso previsto cuando corresponda según RN-SEG-002 y reglas responsables. UsuarioRol existente, número de Permisos o mero aumento de capacidades no acreditan admisibilidad. No inventar catálogo obligatorio, número universal de Permisos, capacidad sustituta o reasignación automática; no modificar Configuracion/UsuarioRol para compensar. Falta de regla o información esencial impide. La reactivación no cambia automáticamente el Rol por defecto.

**Equivalencia y continuidad:** mismo PermisoRol con reactivación efectivamente conservada, transición, condiciones resultantes, alcance, efecto e histórico de baja. Estado activo aislado, pareja técnica u otra relación válida no bastan. Equivalente completo no exige que siga actualmente de baja tras reactivación ya conservada, pero mantiene baja histórica e identidad. Reconocer no repite transición, altera Fechas ni repara antecedentes. Comprobar otras relaciones y equivalencia contextual sin duplicidad funcional. Presentar relación, baja anterior, condiciones, alcance/efecto y límites antes de confirmar nueva reactivación. No confirmación no aplica; confirmación no suple regla o facultad ausentes. Revalidar sujetos, baja/situación actuales, condiciones, reglas, otras asignaciones, equivalencia, efectos, garantías, propuesta y facultad inmediatamente antes de actuar. Cambio esencial, equivalente surgido, conflicto o indeterminación impide propuesta anterior; otra requiere valoración/confirmación propias. Sin transacción, rollback, bloqueo, espera, reintento o cola impuestos.

**Temporalidad e histórico:** RF-CAL-001/006 y RN-CAL-001/002 distinguen Fecha funcional de marcas técnicas con naturaleza/precisión, multiplicidad e histórico pertinentes. Estado, vigencia y efecto distintos; sin inicio inmediato, agenda, retroactividad, extremos o zona horaria universales. Efecto futuro no acredita capacidad actual ni automatismo. Tipo sólo cuando proceda según RF-CFG-005/RN-CFG-009, sin ramas/niveles fijos o unicidad general por Tipo. Conservar baja anterior, intervalo no aplicable, Fecha de reactivación, origen, actor real, nueva situación/Estado, vigencia y efecto pertinentes; no reescribir que la baja nunca ocurrió. Auditoria complementa sin sustituir histórico. Parcialidad/fallo/indeterminación comunica hechos conocidos y límites sin éxito ficticio, ausencia absoluta de efectos o reversión automática. Comunicación fallida posterior no borra reactivación válida.

**Historia y fuentes:** H2, 03-INVENTARIO-CLASES.md reconoce PermisoRol; Relaciones_Unificadas.md, Clases 31 Permiso, 32 PermisoRol §§5.1–5.4 y 36 Rol §§9.1/9.2/9.4 son apoyo/procedencia, no autoridad de reactivación activa. Prevalecen equivalencia contextual y trazabilidad vigentes; sin importar uk_permiso_rol_rol_permiso, FK/índices, RESTRICT/SET NULL, ramas fijas o asignador nulo como dispensa. DC-001 no impone Association Class por denominación histórica. IFH/IFAR mantiene procedencia sin nueva fuente externa ni cambios. IFNT/IFFT no sustenta facultades inventadas. Unidad comprensible desde fuentes activas.

**DA y guía:** 33 nodos, dos particiones, 41 flujos, nueve decisiones, dos Merge y 18 guardas. Administrador contiene Inicio/solicitud/precisión/confirmación/decisión (1/2/5/17/18); Sistema restantes. Identidad/baja antes de procedencia y admisibilidad; efectos y equivalencia contextual valorados antes de reconocer equivalente o presentar propuesta. Confirmación y revalidación antes de aplicación; cambio e histórico antes de completitud. Equivalente, no confirmación e impedimento no repiten transición. Seis impedimentos previos confluyen antes de motivo/comunicación y cuatro comunicaciones llegan a Fin. Once recorridos comprobados, todos los nodos alcanzables con continuación a Fin. Actions una entrada/salida, decisiones una entrada y dos salidas, Merge de alternativas sin sincronización. Sin Fork/Join, bucle, espera o interrupción. Guía autocontenida con propiedades, Documentation exacta y 41 conexiones completas junto a cada paso.

**Material y representaciones:** imagen DA-072 y fav(9).xmi contrastados en §26.227, DA §5 y guía §4, sin diferencias en nombres, Documentation, tipos, pertenencias, extremos o guardas. Inspección visual independiente legible, cruces diferenciados de convergencias y cuatro finales explícitos. Revisión formal sin modificar campos UML o grafo; no requiere nuevos adjuntos. Conformidad limitada a DA-072, no a los demás diagramas del XMI; sufijos automáticos no son errores documentales.

Vista temática CU futura con Actor canónico, Use Case y Association reutilizados, sin UCD individual aislado. Guía CU revisada documentalmente: Documentation exacta del Actor desde CU-000 §9.5 bis y del Use Case/Association desde CU §7; nombres y extremos coincidentes. Materialización/contraste temáticos pendientes, sin acreditarlos por DA. Sin include/extend por contexto o antecedencia. DS evaluado según §§5/6.1: sin colaboración temporal adicional suficientemente definida que aporte valor ahora; reevaluable, no descartado por ausencia de externo. Sin participante/aprobador inventado o identificador DS nuevo.

**Revisión global:** comprobados propósito, alcance, estructura, coherencia interna y entre CU/DA/guías, fuentes, referencias, rutas/enlaces, dependencias, términos, ejemplos, pendientes, fechas, estados/versiones y trazabilidad según ARQ-000 §21.18. Matrices literales con evidencia individual en CU-073 §10 y DA-072 §6. Índices e inventario actualizados. Cierres anteriores, futuras vistas CU, resto de PRC-016 y pausa DC-031 independientes. No se inicia implementación técnica, datos, atributos o métodos.

| Nº | Criterio literal | Resultado | Evidencia |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | CU §7: baja anterior, procedencia, condiciones, garantías, alternativas e histórico justifican DA. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 identifica y enlaza CU-073 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | Cabecera y CU §7 identifican DOM/RF/RN, PRC-016, DC-001 y normas. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | CU §7: H2 apoyo; reactivación activa sustentada en PRC-016, no en reglas históricas pendientes. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | §§1–3: sin diseño técnico; RF-000/DOM-002 En revisión no se presentan como consolidados. |
| 7 | las actividades tienen un significado claro; | Conforme | §2: 33 nodos con nombres humanos y Documentation exacta. |
| 8 | la granularidad resulta coherente; | Conforme | §§1–3: una reactivación del mismo PermisoRol, sin alta nueva o macrogestión de seguridad. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | §2: veinte Actions con Documentation exacta junto a su definición. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía §2 incorpora Documentation durante creación de cada elemento. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | §2: nueve decisiones reales de facultad, suficiencia, identidad/baja, procedencia, admisibilidad, equivalencia, confirmación, continuidad y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU §§2/7 y PRC-016 §§8.28/9.16/10.17/10.18/14.10 sustentan validez renovada e histórico. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | §2: dieciocho guardas sí/no; indeterminación esencial no se trata como conformidad. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | N01–N33 sólo referencias auxiliares, fuera de nombres/Documentation funcionales. |
| 15 | las alternativas relevantes están representadas; | Conforme | Equivalente, propuesta nueva, no confirmación, actuación ajena, impedimentos y límites representados. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | §3: Reunir reactivación nueva o equivalente y Reunir impedimentos previos de reactivación convergen alternativas. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin concurrencia definida ni Fork/Join. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | §3: dos Merge sin sincronización implícita o múltiples entradas en Actions. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | No concurrencia que anticipe mecanismos técnicos de reactivación o conservación. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | §§1/3: Administrador contiene Inicio/solicitud/precisión/confirmación/decisión (1/2/5/17/18); Sistema restantes. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | §1: particiones funcionales no crean clases, componentes o servicios. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Guía CU reutiliza Actor canónico; particiones no duplican Actor por Rol o vista. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | CU §7: sin Actor de destinatario no interactivo, servicio, proveedor o aprobador inventados. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Seis impedimentos previos se reúnen antes de motivo/comunicación; límites tras intento tienen salida propia. |
| 25 | las cancelaciones se diferencian de los fallos; | Conforme | Confirmar o no confirmar conduce a no reactivación voluntaria previa, distinta de fallo, impedimento o reversión. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | No interrupción definida; Fin termina ordinariamente los cuatro resultados. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Cuatro comunicaciones finales corresponden al recorrido y alcance conservado. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | ¿Se ha conservado la reactivación exigible? separa intento de conservación completa. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | CU §§2/6 distingue situación actual, propuesta, intento, reactivación efectiva e histórico; efecto futuro no acredita capacidad actual. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Límites no revierten hechos; Auditoria no sustituye histórico; comunicación fallida no borra reactivación válida. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | CU §2: sin transacción, rollback, bloqueo, espera, cola, agenda o persistencia impuestos. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | CU §7: PRC-016, RF-SEG, RN-SEG/RN-AUD, DOM, DC-001, temporalidad y normas trazables; DS evaluado. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | Guía: 33 pasos con nombre, tipo, partición, Documentation; 41 conexiones con extremos/guardas locales. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Guía §1: bloques 1–14, 15–25 y 26–33, conexiones al disponer de ambos extremos. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | §5: imagen revisada, nombres íntegros, dieciocho guardas y cruces/convergencias diferenciados. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | Sin notas UML; comportamiento conservado estructuralmente, sin depender de anotaciones. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | §5: fav(9).xmi confirma 33 nodos, 41 flujos, 18 guardas, tipos, particiones y Documentation completa. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | §5: revisión visual independiente complementada por XMI. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente §2, guía §2 y modelo materialmente contrastado coinciden. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | §5 e inventario §26.227 identifican entrega y evidencia, conservadas por revisión formal. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | §3 aclara baja/identidad, procedencia, validez, equivalencia, confirmación/revalidación y conservación. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | Identificador DA-072 y ruta estable 01-seguridad-y-acceso conforme a NOM-001. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario §26.228 reflejan DA-072 y guía 1.0 Consolidados. |

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
