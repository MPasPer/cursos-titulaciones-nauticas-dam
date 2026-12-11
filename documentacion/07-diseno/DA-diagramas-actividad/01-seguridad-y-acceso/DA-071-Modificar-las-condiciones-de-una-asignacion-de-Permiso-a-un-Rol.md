# DA-071 — Modificar las condiciones de una asignación de Permiso a un Rol

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-071 — Modificar las condiciones de una asignación de Permiso a un Rol.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-071 — Modificar las condiciones de una asignación de Permiso a un Rol |
| **Identificador** | DA-071 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Ángel Pastora Pereila |
| **Fecha de creación** | 2026-10-18 |
| **Última revisión** | 2026-10-18 |
| **Descripción** | Representa una modificación manual de condiciones del mismo PermisoRol, con facultad específica, identificación de situación y propuesta, distinción de actuaciones ajenas, comprobación de garantías, equivalencia, confirmación y revalidación, conservación de efectos e histórico y resultados o límites diferenciados. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · ARQ-000 · DOM-001 · DOM-002 · DOM-003 · RF-000 · PRC-016 · DC-001 · CU-066 · CU-067 · CU-068 · CU-069 · CU-070 · CU-071 · CU-072 · DA-071 |
| **Dependencias** | RF-SEG-001/002 · RN-SEG-001/002/003/004/005 · DOM-003 §12.11 · PRC-016 §§3.7/3.8/4.4/8.22/8.26/8.44–8.49/9.7/9.14/14.11 · RF-CAL-001/006 · RN-CAL-001/002 · RN-AUD-001/002/003/004 · RF-CFG-005/RN-CFG-009 cuando Tipo proceda |
| **Palabras clave** | PermisoRol, condiciones, modificación, Rol, Permiso, ámbito, vigencia, histórico |

---

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones, convergencias y fronteras](#3-decisiones-convergencias-y-fronteras)
- [4. Estado y comprobación para construcción](#4-estado-y-comprobación-para-construcción)
  - [4.1. Revisión visual y contraste XMI](#41-revisión-visual-y-contraste-xmi)
- [5. Cierre material tras corrección de Documentation](#5-cierre-material-tras-corrección-de-documentation)
- [6. Revisión formal y global y primera consolidación](#6-revisión-formal-y-global-y-primera-consolidación)

---

## 1. Alcance y particiones

Nivel funcional o conceptual derivado de [CU-072](../../../05-casos-uso/CU-01-seguridad-acceso/CU-072-Modificar-las-condiciones-de-una-asignacion-de-Permiso-a-un-Rol.md). Una modificación de condiciones del mismo PermisoRol, no gobierno completo de PRC-016.

**Documentation exacta del diagrama:**

> Representa una modificación manual de condiciones del mismo PermisoRol, con facultad específica, identificación de situación y propuesta, distinción de actuaciones ajenas, comprobación de garantías, equivalencia, confirmación y revalidación, conservación de efectos e histórico y resultados o límites diferenciados.

**Partición Administrador del Sistema — Documentation exacta:**

> Representa a quien solicita, precisa y confirma o no confirma una modificación de condiciones del mismo PermisoRol bajo responsabilidad administrativa y facultad específicas para su alcance.

**Partición Sistema — Documentation exacta:**

> Representa identificación de PermisoRol y sujetos, contraste de situación y propuesta, naturaleza y admisibilidad del cambio, garantías, equivalencia, revalidación y conservación de modificación e histórico, sin ejecutar actuaciones ajenas o sustituir sujetos.

## 2. Nodos y recorrido canónico

N01–N33 sólo referencias auxiliares fuera de nombres/Documentation. Control Flows sin nombre, guardas sólo en salidas de Decision Nodes.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Administrador del Sistema · Initial Node | Inicio | Inicia una solicitud manual de modificación de condiciones de un PermisoRol bajo contexto administrativo identificable. | N02 — Solicitar modificación de condiciones de PermisoRol |
| N02 | Administrador del Sistema · Action | Solicitar modificación de condiciones de PermisoRol | Solicita cambiar condiciones de una asignación existente sin crear sujetos o sustituir el Rol y el Permiso de la relación. | N03 — Identificar asignación y contexto de modificación |
| N03 | Sistema · Action | Identificar asignación y contexto de modificación | Identifica PermisoRol, Rol, Permiso y alcance inicial para comprobar facultad de modificación sin presumirla por autenticación, nombre administrativo o facultad de concesión o retirada. | N04 — ¿Está autorizada la modificación en su alcance? |
| N04 | Sistema · Decision Node | ¿Está autorizada la modificación en su alcance? | Comprueba facultad específica para modificar la relación y condiciones propuestas; ausencia, indeterminación o regla esencial desconocida impide continuar. | [sí] N05 — Precisar condiciones pretendidas y efecto temporal; [no] N30 — Reunir impedimentos previos de modificación |
| N05 | Administrador del Sistema · Action | Precisar condiciones pretendidas y efecto temporal | Precisa condiciones actuales y pretendidas, necesidad, motivo cuando proceda y efecto temporal, sin aceptar como editable todo dato de la asignación. | N06 — Recuperar situación actual, reglas y antecedentes |
| N06 | Sistema · Action | Recuperar situación actual, reglas y antecedentes | Recupera relación, sujetos, condiciones e histórico permitidos y reglas de modificación y garantías, sin alterar relaciones ni revelar información ajena. | N07 — ¿Es suficiente el contexto de modificación? |
| N07 | Sistema · Decision Node | ¿Es suficiente el contexto de modificación? | Comprueba información esencial para identificar situación, propuesta, facultad, efecto temporal y reglas, diferenciando ausencia conocida de información desconocida. | [sí] N08 — Contrastar identidad de PermisoRol y sus sujetos; [no] N30 — Reunir impedimentos previos de modificación |
| N08 | Sistema · Action | Contrastar identidad de PermisoRol y sus sujetos | Contrasta asignación inequívoca con el mismo Rol y Permiso; nombres o pareja nominal no acreditan identidad, contexto ni continuidad. | N09 — ¿Son inequívocos la asignación y sus sujetos? |
| N09 | Sistema · Decision Node | ¿Son inequívocos la asignación y sus sujetos? | Comprueba correspondencia de relación, Rol y Permiso existentes sin cambiar sujetos o confundir funciones del dominio con Roles de seguridad. | [no] N30 — Reunir impedimentos previos de modificación; [sí] N10 — Determinar la naturaleza del cambio propuesto |
| N10 | Sistema · Action | Determinar la naturaleza del cambio propuesto | Distingue modificación ordinaria de condiciones permitidas de una nueva relación funcional, sustitución de sujetos, baja, reactivación o corrección histórica que requiere otra actuación responsable. | N11 — ¿Corresponde modificar el mismo PermisoRol? |
| N11 | Sistema · Decision Node | ¿Corresponde modificar el mismo PermisoRol? | Comprueba que el objetivo cabe en una modificación permitida de la relación identificada; actuaciones ajenas o naturaleza esencial indeterminada impiden esta propuesta sin ejecutarlas de forma oculta. | [sí] N12 — Valorar propuesta, efectos y garantías aplicables; [no] N30 — Reunir impedimentos previos de modificación |
| N12 | Sistema · Action | Valorar propuesta, efectos y garantías aplicables | Valora condiciones anteriores y pretendidas, facultad, efecto temporal y efectos sobre el Rol compartido, equivalencia contextual con otras asignaciones y aptitud del Rol por defecto cuando corresponda, sin duplicar relaciones o modificar UsuarioRol y Configuracion para compensar. | N13 — ¿Es admisible la modificación con sus garantías? |
| N13 | Sistema · Decision Node | ¿Es admisible la modificación con sus garantías? | Comprueba viabilidad de la propuesta y garantías pertinentes, incluida aptitud y acceso previsto del Rol por defecto cuando corresponda; falta de sustento, duplicidad funcional o necesidad de actuación ajena impide sin inventar Permisos obligatorios, facultades o reparación automática. | [sí] N14 — ¿Están ya conservadas las condiciones equivalentes?; [no] N30 — Reunir impedimentos previos de modificación |
| N14 | Sistema · Decision Node | ¿Están ya conservadas las condiciones equivalentes? | Comprueba misma relación, condiciones pretendidas, alcance, efecto y conservación histórica exigible; igualdad nominal o Estado actual aislado no acreditan equivalencia completa. | [sí] N15 — Conservar reconocimiento de condiciones equivalentes; [no] N16 — Presentar comparación de condiciones y efectos |
| N15 | Sistema · Action | Conservar reconocimiento de condiciones equivalentes | Conserva reconocimiento del resultado equivalente completo sin repetir modificación, alterar Fechas, sustituir sujetos o completar antecedentes silenciosamente. | N24 — Reunir modificación nueva o condiciones equivalentes |
| N16 | Sistema · Action | Presentar comparación de condiciones y efectos | Presenta situación anterior, condiciones propuestas, efecto temporal, garantías y límites conocidos antes de confirmar una nueva modificación, sin autorización universal inferida. | N17 — Confirmar o no confirmar la modificación propuesta |
| N17 | Administrador del Sistema · Action | Confirmar o no confirmar la modificación propuesta | Expresa confirmación o no confirmación del conjunto presentado, sin subsanar regla, facultad o garantía ausentes ni aceptar cambios esenciales silenciosos. | N18 — ¿Confirma la modificación propuesta? |
| N18 | Administrador del Sistema · Decision Node | ¿Confirma la modificación propuesta? | Distingue confirmación expresa de no confirmación voluntaria previa a aplicar el cambio, sin representar fallo, baja o reversión posterior. | [sí] N19 — Revalidar situación, propuesta y facultad actuales; [no] N28 — Conservar decisión de no modificar |
| N19 | Sistema · Action | Revalidar situación, propuesta y facultad actuales | Revalida identidad, sujetos, condiciones actuales y pretendidas, antecedentes, otras asignaciones, equivalencia contextual, reglas, efectos, garantías pertinentes y facultad inmediatamente antes de aplicar, sin sobrescribir cambios intervenidos. | N20 — ¿Conserva validez la modificación confirmada? |
| N20 | Sistema · Decision Node | ¿Conserva validez la modificación confirmada? | Comprueba continuidad del conjunto confirmado; cambio esencial, equivalencia surgida, conflicto funcional, pérdida de facultad o garantía o indeterminación impide la propuesta anterior. | [sí] N21 — Aplicar condiciones confirmadas al mismo PermisoRol; [no] N30 — Reunir impedimentos previos de modificación |
| N21 | Sistema · Action | Aplicar condiciones confirmadas al mismo PermisoRol | Aplica sólo condiciones admitidas con efecto confirmado a la relación identificada, conservando Rol y Permiso y sin ejecutar nueva asignación, baja, reactivación o modificación de otras relaciones. | N22 — Conservar cambio, efecto y responsabilidad |
| N22 | Sistema · Action | Conservar cambio, efecto y responsabilidad | Conserva situación anterior y posterior, condiciones, efecto, Fechas, motivo cuando proceda, origen y actor real exigibles, sin presentar intento o recepción como conservación completa. | N23 — Preservar el histórico de condiciones anteriores |
| N23 | Sistema · Action | Preservar el histórico de condiciones anteriores | Preserva la interpretación de condiciones y periodos anteriores y del cambio actual, independientemente de Auditoria y sin reescribir el pasado como si siempre hubiera tenido los valores actuales. | N24 — Reunir modificación nueva o condiciones equivalentes |
| N24 | Sistema · Merge Node | Reunir modificación nueva o condiciones equivalentes | Reúne modificación nueva con histórico o reconocimiento equivalente completo como alternativas sin concurrencia antes de comprobar conservación exigible. | N25 — ¿Se ha conservado el cambio o equivalente exigible? |
| N25 | Sistema · Decision Node | ¿Se ha conservado el cambio o equivalente exigible? | Comprueba identidad, condiciones, efecto, garantías pertinentes, Fechas, origen, actor e histórico exigibles, diferenciando completitud de parcialidad, fallo o indeterminación esenciales. | [sí] N26 — Comunicar condiciones y alcance conservados; [no] N27 — Comunicar hechos conocidos y límites del cambio |
| N26 | Sistema · Action | Comunicar condiciones y alcance conservados | Comunica modificación nueva o equivalencia completa con alcance efectivo, sin inferir autorización universal, pérdida de toda capacidad coincidente o cambio de autenticación. | N33 — Fin |
| N27 | Sistema · Action | Comunicar hechos conocidos y límites del cambio | Comunica efectos conocidos y límites esenciales sin afirmar completitud, ausencia absoluta de efectos, reversión o reparación automáticas. | N33 — Fin |
| N28 | Sistema · Action | Conservar decisión de no modificar | Conserva no confirmación y trazabilidad permitidas sin aplicar el cambio de esta propuesta ni alterar relaciones o antecedentes. | N29 — Comunicar modificación no confirmada |
| N29 | Sistema · Action | Comunicar modificación no confirmada | Comunica que la nueva propuesta no se aplicó por no confirmación previa, distinguiéndola de impedimento, fallo y reversión posterior. | N33 — Fin |
| N30 | Sistema · Merge Node | Reunir impedimentos previos de modificación | Reúne falta de facultad, contexto insuficiente, identidad ambigua, actuación ajena, propuesta inadmisible o pérdida de continuidad antes de aplicar como alternativas. | N31 — Conservar motivo de modificación impedida |
| N31 | Sistema · Action | Conservar motivo de modificación impedida | Conserva motivo y trazabilidad permitidos sin aplicar el cambio, crear otra relación, dar de baja, reactivar o reparar antecedentes para eludir el impedimento. | N32 — Comunicar modificación impedida |
| N32 | Sistema · Action | Comunicar modificación impedida | Comunica impedimento y límites permitidos, incluida necesidad de otra actuación cuando se conozca, sin ejecutarla ni revelar datos ajenos. | N33 — Fin |
| N33 | Sistema · Activity Final Node | Fin | Finaliza con modificación nueva o condiciones equivalentes conservadas, límites, propuesta no confirmada o modificación impedida, manteniendo independientes las actuaciones ajenas. | Sin salida |

## 3. Decisiones, convergencias y fronteras

33 nodos, dos particiones, 41 Control Flows, nueve decisiones, dos Merge y dieciocho guardas. Administrador del Sistema contiene Inicio/solicitud/precisión/confirmación/decisión de confirmación (1/2/5/17/18); Sistema restantes. Cada Action una entrada/salida; decisiones una entrada y dos salidas sí/no; Merge múltiples alternativas y una salida. Inicio sin entrada, Fin cuatro entradas y sin salida. Sólo decisiones llevan guardas.

Naturaleza 10/11 distingue modificar misma relación de actuación ajena antes de valorar 12/13. Equivalencia 14 [sí] → 15 → Merge 24 sin aplicar 21. Nueva propuesta 14 [no] → 16 → 17/18; confirmación antes de revalidación 19/20 y aplicación 21. Conservación 22 e histórico 23 antes de Merge 24 y comprobación 25; resultado 26 o límites 27. No confirmación 18 [no] → 28 → 29. Seis impedimentos desde 4/7/9/11/13/20 confluyen en Merge 30 antes de 31/32. Comunicaciones 26/27/29/32 llegan explícitamente a Fin 33. Sin Fork/Join, bucle, espera, cancelación o interrupción definidos.

Garantías se valoran en 12/13 y revalidan en 19/20 antes de aplicar; no se modifica UsuarioRol ni Configuracion para compensar y no se duplican, fusionan o retiran otras relaciones. Falta de sustento impide. Cambio preserva sujetos/identidad y no reescribe pasado; equivalencia exige condiciones y conservación completas. Histórico funcional independiente de Auditoria; parcialidad no acredita completitud, ausencia de efectos o reversión.

## 4. Estado y comprobación para construcción

**Primera consolidación 2026-10-18:** CU-072, DA-071 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36). Guía CU **0.1 — En elaboración**, revisada documentalmente y pendiente de materialización/contraste en futura vista temática. Sin nuevo DS (§26.224).

### 4.1. Revisión visual y contraste XMI

**Entrega:** DA-071 — Modificar las condiciones de una asignación de Permiso a un Rol.jpg y fav(7).xmi, recibidos el 2026-10-18. Imagen abierta y revisada independientemente; el aviso inicial de ruta ausente no impidió su lectura. Adjuntos conservados sin modificación. Conformidad limitada a DA-071, no a otros diagramas del XMI; sufijo automático del archivo no es error documental.

**Grafo y campos:** 33 nodos (20 Actions, nueve Decision Nodes, dos Merge, un Initial y un Activity Final), dos particiones, 41 Control Flows en modelo y representación, 18 guardas sí/no. Nombres, tipos, pertenencias, extremos y guardas coinciden con fuente y guía; sin flujos omitidos, adicionales o con nombre. Documentation del diagrama, dos particiones y 32 nodos coincide. N18 carece de ownedComment/Documentation en esta exportación.

**Única corrección pendiente en Visual Paradigm:** seleccionar la Decision Node **¿Confirma la modificación propuesta?**, en la partición **Administrador del Sistema**, y completar el campo **Documentation** con el texto ya previsto en la fuente y el paso 18 de la guía:

> Distingue confirmación expresa de no confirmación voluntaria previa a aplicar el cambio, sin representar fallo, baja o reversión posterior.

No cambia el nombre, tipo, partición, conexiones ni guardas. Guardar el modelo editable y aportar un nuevo XMI para confirmar esta corrección; no hace falta otra imagen si no cambia la representación.

**Orden funcional y revisión visual:** contexto, facultad e identidad antes de naturaleza/admisibilidad; equivalente no repite modificación. Propuesta, confirmación y revalidación preceden a aplicación; histórico precede a comprobación de completitud. No confirmación y seis impedimentos mantienen recorridos propios. Actions una entrada/salida, decisiones una entrada y dos salidas guardadas, Merge como alternativas sin sincronización; cuatro comunicaciones llegan a Fin. Imagen legible, textos completos, particiones correctas, guardas visibles y cruces diferenciados de convergencias mediante saltos/trazado; no se requieren ajustes gráficos. Todos los nodos tienen continuidad a Fin en el grafo contrastado. Guía cotejada con tabla canónica y sus conexiones; Documentation exacta de N18 ya correcta en ambos documentos, sin cambio de regla funcional.

**Estado:** 0.1 — En elaboración. Pendiente completar y recontrastar Documentation de N18 para cerrar material. Después revisión formal/global y fase En revisión guardada antes de primera consolidación. Guía CU y futura materialización temática independientes; DS evaluado sin nuevo identificador. Cierres anteriores, RF-000/DOM-002 En revisión y pausa DC-031 conservados.


## 5. Cierre material tras corrección de Documentation

**Cierre material 2026-10-18:** DA-071, imagen previamente revisada y fav(8).xmi conformes: 33 nodos, dos particiones, 41 flujos y 18 guardas. Documentation de N18 corregida y coincidente; ninguna diferencia material pendiente. CU-072, DA-071 y guías mantienen 0.1 En elaboración. Pendientes revisión formal/global y fase En revisión guardada antes de primera consolidación (§26.223).

**Entrega y corrección:** fav(8).xmi, recibido el 2026-10-18, corrige la única incidencia de §26.222: la Decision Node ¿Confirma la modificación propuesta?, en Administrador del Sistema, contiene ahora la Documentation exacta de fuente §2 y guía paso 18:

> Distingue confirmación expresa de no confirmación voluntaria previa a aplicar el cambio, sin representar fallo, baja o reversión posterior.

**Contraste completo repetido sobre DA-071:** nombres, tipos, pertenencias de 33 nodos, dos particiones, 41 Control Flows en modelo y diagrama, extremos y 18 guardas coinciden. Documentation de diagrama, dos particiones y 33 nodos conforme. Sin flujos omitidos, adicionales o con nombre. Fuente y guía conservan texto canónico y conexiones; esta corrección no modifica reglas funcionales ni grafo.

**Continuidad visual:** los 116 elementos de representación exportados para DA-071 son idénticos a los de fav(7).xmi. Se mantiene la imagen DA-071 — Modificar las condiciones de una asignación de Permiso a un Rol.jpg revisada independientemente en §26.222: textos legibles, particiones y guardas visibles, cruces diferenciados de convergencias y cuatro conexiones finales presentes. No hace falta nueva imagen. Confirmación y revalidación preceden a aplicación; equivalencia, no confirmación e impedimentos no aplican otro cambio; histórico precede a comprobación de completitud y comunicación de resultado o límites.

**Estado:** material cerrado sin diferencias pendientes. Las observaciones de §26.222 quedan como antecedente resuelto por este cierre. CU-072, DA-071 y guías siguen 0.1 En elaboración; siguientes revisión formal/global con documentación vigente y fase En revisión guardada antes de primera consolidación. Futura materialización temática CU independiente y DS evaluado sin identificador nuevo. RF-000/DOM-002 En revisión, cierres anteriores y pausa DC-031 conservados. Conformidad limitada a DA-071, no al resto de la exportación. Adjuntos conservados sin modificación; sufijo automático no es error documental.


**Fase de revisión 2026-10-18:** 0.1 — En revisión. Contraste material cerrado en §26.223; comienza revisión formal/global con fuentes vigentes. Este estado precede a la decisión de primera consolidación según ARQ-000 §21.18.


## 6. Revisión formal y global y primera consolidación

**Primera consolidación 2026-10-18:** CU-072, DA-071 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36). Guía CU **0.1 — En elaboración**, revisada documentalmente y pendiente de materialización/contraste en futura vista temática. Sin nuevo DS (§26.224).

**Fase y normas:** CU-072, DA-071 y guía DA guardados como 0.1 En revisión antes de completar comprobaciones y decidir 1.0 Consolidado. Aplicados CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §14.4, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. El cierre material §26.223 no sustituye esta revisión. Notas fechadas anteriores quedan como antecedentes, sustituidas operativamente por este cierre.

**Fuentes y alcance:** contrastados DOM-001, DOM-003, DC-001 y PRC-016; RF-SEG-001/002, RN-SEG-001/002/003/004/005 y RN-AUD-001/002/003/004. RF-000/DOM-002 mantienen 0.9 En revisión. PRC-016 §§3.7/3.8/4.4/8.26/9.14/14.11 respalda condiciones permitidas, distinción de nueva relación y conservación de anterior/cambio/Fecha/posterior. §§8.22/9.7 y RN-SEG-003 sustentan equivalencia contextual y ausencia de duplicidad; §§8.44–8.49 trazabilidad e independencia. DOM-003 §12.11 y DC-001 §§7.4/7.5/8.1 conservan exactamente un Rol y un Permiso por PermisoRol, con multiplicidades 0..* y clase ordinaria con asociaciones, sin relación directa redundante Rol–Permiso.

Una propuesta manual sobre el mismo PermisoRol, manteniendo Rol y Permiso. Identificar condiciones actuales/pretendidas, necesidad, motivo pertinente, ámbito, Estado, vigencia, Fechas, efecto, origen y responsabilidad; su mención no concede edición universal. Nueva relación funcional, sustitución de sujetos, baja, suspensión/reactivación con objetivo independiente y corrección histórica autónoma quedan fuera, sin ejecutarlas ocultamente o forzar identidad antigua.

**Facultad y efectos:** Administrador del Sistema atribuido expresamente por CU-000 §9.5 bis. Facultad específica para relación y condiciones; autenticación, nombre administrativo, posesión o facultad de concesión/retirada no la sustituyen. Actor/asignador diferenciados de Rol y Usuarios afectados; sin autoampliación, jerarquía, delegación o segundo aprobador universales inventados. El efecto corresponde al Rol compartido, sin limitarlo ficticiamente a un Usuario ni imponer cálculo masivo, copiar Permisos o crear Usuario–Permiso. Otras asignaciones independientes, sin duplicar, fusionar, retirar o reparar. Reducción no implica pérdida universal de capacidad coincidente; ampliación no implica autorización irrestricta.

Si afecta al Rol por defecto, valorar aptitud y acceso previsto por RN-SEG-002 y reglas responsables. UsuarioRol existente o número de Permisos no acreditan aptitud. No inventar catálogo obligatorio, número universal de Permisos, capacidad sustituta o reasignación automática. Falta de información esencial impide. No modificar Configuracion o UsuarioRol para compensar. Cadena UsuarioRol → Rol → PermisoRol → Permiso y condiciones aplicables; habilitación, autenticación y validez funcional distintas.

**Equivalencia y continuidad:** resultado equivalente completo exige mismo PermisoRol, condiciones pretendidas, alcance, efecto e histórico/trazabilidad efectivamente conservados; nombres, pareja técnica o Estado aislado no bastan. Reconocer sin repetir cambio, alterar Fechas o reparar antecedentes. Presentar comparación anterior/propuesta, alcance temporal, efectos y límites antes de confirmación expresa. No confirmación no aplica. Revalidar identidad/sujetos, fuentes y situación actuales, condiciones pretendidas, otras asignaciones, equivalencia contextual, reglas, efectos, garantías y facultad inmediatamente antes de actuar. Cambio esencial, equivalente surgido, conflicto o indeterminación impide propuesta anterior; otra requiere valoración/confirmación propias. Sin bloqueo, transacción, rollback, espera, reintento o cola impuestos.

**Temporalidad e histórico:** RF-CAL-001/006 y RN-CAL-001/002 distinguen Fecha funcional de marca técnica, con naturaleza, precisión, multiplicidad e histórico pertinentes. Estado, vigencia y efecto distintos; sin inmediatez, agenda, retroactividad, extremos o zona horaria universales. Tipo sólo cuando proceda por RF-CFG-005/RN-CFG-009, sin ramas fijas o unicidad general por Tipo. Conservar anterior/cambio/Fecha/efecto/posterior, motivo pertinente, origen y actor real sin sobrescribir pasado. Auditoria complementa y no sustituye histórico. Parcialidad/fallo/indeterminación comunica hechos conocidos y límites sin éxito ficticio, ausencia absoluta de efectos o reversión automática; comunicación posterior fallida no borra modificación válida.

**Histórico y procedencia:** H2, 03-INVENTARIO-CLASES.md reconoce PermisoRol. Relaciones_Unificadas.md, Clases 31 Permiso, 32 PermisoRol §§5.1–5.4 y 36 Rol §§9.1/9.2/9.4 son apoyo, no autoridad activa. Prevalece equivalencia contextual; no importar uk_permiso_rol_rol_permiso, FK/índices, RESTRICT/SET NULL, ramas fijas o asignador nulo como dispensa. No se fuerza Association Class por denominación histórica. IFH/IFAR conserva procedencia sin nueva fuente externa ni cambios; IFNT/IFFT no sustenta facultades inventadas. Unidad comprensible desde fuentes activas.

**DA y material:** 33 nodos, dos particiones, 41 flujos, nueve decisiones, dos Merge y 18 guardas. Administrador contiene Inicio/solicitud/precisión/confirmación/decisión (1/2/5/17/18); Sistema restantes. Identidad/naturaleza y efectos/admisibilidad antes de equivalencia; propuesta presentada y confirmada antes de revalidar/aplicar. Cambio y equivalente convergen antes de comprobar conservación; histórico precede a resultado o límites. No confirmación e impedimentos no aplican. Seis impedimentos previos confluyen antes de motivo/comunicación, cuatro comunicaciones llegan a Fin. Once recorridos estructurales comprobados; todos los nodos alcanzables con continuación a Fin. Actions una entrada/salida, decisiones una entrada/dos salidas, Merge de alternativas sin concurrencia. Sin Fork/Join, bucle, espera o interrupción. Guía autocontenida con propiedades, Documentation exacta y conexiones junto a cada paso.

Imagen DA-071 y fav(8).xmi contrastados en §26.223, DA §5 y guía §4; Documentation N18 corregida y conforme. Representación idéntica a la imagen previamente revisada. Esta revisión formal no modifica campos UML ni grafo y no exige otros adjuntos. Conformidad limitada a DA-071; sufijos automáticos no son errores documentales.

**Guía CU y representaciones:** Actor canónico, Use Case y Association coherentes con CU §7. Corregida la omisión «Actor reutilizado» en paso 1: se restituye literalmente la Documentation de Administrador del Sistema de CU-000 §9.5 bis. Mismo ajuste editorial aplicado a guías CU-069, CU-070 y CU-071, todas 0.1 En elaboración y pendientes de materialización temática; no modifica sus casos ni DA consolidados. Guía CU-072 revisada documentalmente con materialización/contraste temáticos futuros pendientes, sin acreditación por DA. Elementos canónicos reutilizados en vista útil, sin UCD individual aislado, include/extend por contexto o nuevos paquetes. DS evaluado por §§5/6.1: sin colaboración temporal adicional suficientemente definida ahora; reevaluable sin descartarlo por ausencia de externo. Sin servicio/aprobador inventado o identificador DS nuevo.

**Revisión global:** propósito, alcance, estructura, coherencia interna y entre fuentes/guías, referencias, dependencias, rutas/enlaces, términos, ejemplos, pendientes, fechas, versiones/estados y trazabilidad comprobados según ARQ-000 §21.18. Criterios literales con evidencia individual en CU-072 §10 y DA-071 §6. Índices e inventario actualizados. Cierres anteriores, futuras vistas CU, resto de PRC-016 y pausa DC-031 independientes. Sin implementación técnica, datos, atributos o métodos.

| Nº | Criterio literal | Resultado | Evidencia |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | CU §7: identidad/naturaleza, efectos, equivalencia, alternativas e histórico justifican DA. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 identifica y enlaza CU-072 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | Cabecera y CU §7: DOM/RF/RN, PRC-016, DC-001 y normas identificados. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | CU §7: H2 apoyo contrastado; modificación activa sustentada en PRC-016 §8.26. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | §§1–3: sin diseño técnico; RF-000/DOM-002 En revisión no se presentan como consolidados. |
| 7 | las actividades tienen un significado claro; | Conforme | §2: 33 nodos con nombres humanos y Documentation exacta. |
| 8 | la granularidad resulta coherente; | Conforme | §§1–3: una modificación del mismo PermisoRol, sin nueva relación o macrogestión de seguridad. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | §2: veinte Actions documentadas con significado explícito. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía §2: Documentation exacta junto a cada elemento al crearlo. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | §2: nueve decisiones de facultad, suficiencia, identidad, naturaleza, admisibilidad, equivalencia, confirmación, continuidad y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU §§2/7 y PRC-016 §§3.7/4.4/8.26/9.14/14.11 sustentan condiciones permitidas, naturaleza e histórico. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | §2: 18 guardas sí/no; desconocimiento esencial no se trata como conformidad. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | N01–N33 sólo referencias auxiliares, fuera de nombres/Documentation funcionales. |
| 15 | las alternativas relevantes están representadas; | Conforme | Equivalente, propuesta nueva, no confirmación, actuaciones ajenas, impedimentos y límites representados. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | §3: Reunir modificación nueva o condiciones equivalentes y Reunir impedimentos previos de modificación convergen alternativas. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin concurrencia definida ni Fork/Join. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | §3: dos Merge sin sincronización implícita ni entradas múltiples en Actions. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | No concurrencia que anticipe mecanismos técnicos de modificación o conservación. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | §§1/3: Administrador contiene Inicio/solicitud/precisión/confirmación/decisión (1/2/5/17/18); Sistema restantes. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | §1: particiones funcionales sin clases, componentes o servicios implícitos. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Guía CU reutiliza Actor canónico; particiones no crean Actor por Rol o vista. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | CU §7: sin Usuarios afectados convertidos en Actores, servicios o aprobadores inventados. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Seis impedimentos previos confluyen antes de motivo/comunicación; límites tras intento con salida propia. |
| 25 | las cancelaciones se diferencian de los fallos; | Conforme | Confirmar o no confirmar lleva a no aplicación voluntaria previa, distinta de fallo, impedimento o reversión. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | No interrupción definida; Fin termina ordinariamente cuatro resultados. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Cuatro comunicaciones finales corresponden a recorrido y conservación comprobados. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | ¿Se ha conservado el cambio o equivalente exigible? separa intento de completitud. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | CU §§2/6 distingue situación actual, propuesta, intento, condiciones y efecto conservados e histórico. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | CU §2: límites no revierten hechos, Auditoria no sustituye histórico y comunicación fallida no borra modificación válida. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | CU §2: sin transacción, rollback, bloqueo, cola, espera o persistencia impuestos. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | CU §7: PRC-016, RF/RN, DOM, DC-001, temporalidad y normas trazables; DS evaluado. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | Guía: 33 pasos con nombre, tipo, partición, Documentation y 41 conexiones locales con extremos y guardas. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Guía §1: bloques 1–14, 15–25 y 26–33; conexiones cuando existen ambos extremos. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | §§4.1/5: imagen revisada independientemente, textos íntegros, 18 guardas y cruces diferenciados. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | Sin notas UML; comportamiento conservado estructuralmente. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | §5: fav(8).xmi confirma 33 nodos, 41 flujos, 18 guardas, tipos, particiones y Documentation completa. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | §§4.1/5: revisión visual independiente; representación idéntica tras corregir Documentation N18. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente §2, guía §2 y modelo materialmente contrastado coinciden. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | §5 e inventario §26.223 identifican entregas y corrección cerrada. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | §3 aclara identidad/naturaleza, efectos, equivalencia, confirmación/revalidación e histórico. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | Identificador DA-071 y ruta estable 01-seguridad-y-acceso conforme a NOM-001. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario §26.224 reflejan DA-071 y guía 1.0 Consolidados. |

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
