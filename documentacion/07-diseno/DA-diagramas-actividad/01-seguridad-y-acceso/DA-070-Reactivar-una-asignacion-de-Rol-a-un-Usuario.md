# DA-070 — Reactivar una asignación de Rol a un Usuario

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-070 — Reactivar una asignación de Rol a un Usuario.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-070 — Reactivar una asignación de Rol a un Usuario |
| **Identificador** | DA-070 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Ángel Pastora Pereila |
| **Fecha de creación** | 2026-10-18 |
| **Última revisión** | 2026-10-18 |
| **Descripción** | Representa una reactivación manual del mismo UsuarioRol con baja anterior sustentada, facultad específica, procedencia y condiciones válidas, garantías y equivalencia, confirmación y revalidación, conservación del intervalo de baja y nueva situación y resultados o límites diferenciados. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · ARQ-000 · DOM-001 · DOM-002 · DOM-003 · RF-000 · PRC-016 · DC-001 · CU-066 · CU-067 · CU-070 · CU-071 · DA-070 |
| **Dependencias** | RF-SEG-001/002 · RN-SEG-001/002/003/004/005 · DOM-003 §12.9 · PRC-016 §§7.19/8.15/8.17/8.21/8.43–8.49/9.16/10.17/10.18/14.10 · RF-CAL-001/006 · RN-CAL-001/002 · RN-AUD-001/002/003/004 · RF-CFG-005/RN-CFG-009 cuando Tipo proceda |
| **Palabras clave** | UsuarioRol, reactivación, baja anterior, Rol por defecto, ámbito, vigencia, histórico |

**Primera consolidación 2026-10-18:** CU-071, DA-070 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36). Guía CU **0.1 — En elaboración**, con revisión documental completada y materialización/contraste temáticos futuros pendientes. Sin nuevo DS (§26.219).

**Fase de revisión formal iniciada 2026-10-18:** 0.1 — En revisión. Cierre material §26.218 conservado; se revisan propósito, alcance, fuentes, semántica, trazabilidad y normas antes de decidir la primera consolidación según ARQ-000 §21.18. Los estados fechados anteriores son antecedentes.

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

Nivel funcional o conceptual derivado de [CU-071](../../../05-casos-uso/CU-01-seguridad-acceso/CU-071-Reactivar-una-asignacion-de-Rol-a-un-Usuario.md). Reactivación manual del mismo UsuarioRol; resto de PRC-016 independiente.

**Documentation exacta del diagrama:**

> Representa una reactivación manual del mismo UsuarioRol con baja anterior sustentada, facultad específica, procedencia y condiciones válidas, garantías y equivalencia, confirmación y revalidación, conservación del intervalo de baja y nueva situación y resultados o límites diferenciados.

**Partición Administrador del Sistema — Documentation exacta:**

> Representa a quien solicita, precisa y confirma o no confirma la reactivación manual del mismo UsuarioRol bajo responsabilidad administrativa y facultad específicas para sus condiciones y alcance.

**Partición Sistema — Documentation exacta:**

> Representa identificación de asignación y baja anterior, procedencia, validez renovada, garantías, equivalencia, presentación y revalidación de propuesta y conservación de reactivación e histórico, sin crear otra relación o borrar la baja previa.

## 2. Nodos y recorrido canónico

N01–N33 sólo referencias auxiliares fuera de nombres/Documentation. Control Flows sin nombre; guardas sólo en salidas de Decision Nodes.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Administrador del Sistema · Initial Node | Inicio | Inicia una solicitud manual de reactivación de un UsuarioRol bajo contexto administrativo identificable. | N02 — Solicitar reactivación de una asignación de Rol |
| N02 | Administrador del Sistema · Action | Solicitar reactivación de una asignación de Rol | Solicita reactivar una asignación concreta previamente dada de baja, sin crear otro UsuarioRol o sustituir el Usuario y el Rol de la relación. | N03 — Identificar asignación y contexto de reactivación |
| N03 | Sistema · Action | Identificar asignación y contexto de reactivación | Identifica UsuarioRol, Usuario, Rol y alcance inicial para comprobar facultad específica de reactivación sin presumirla por autenticación, nombre administrativo o facultad de asignación. | N04 — ¿Está autorizada la reactivación en su alcance? |
| N04 | Sistema · Decision Node | ¿Está autorizada la reactivación en su alcance? | Comprueba facultad específica para reactivar la relación y condiciones propuestas; ausencia, indeterminación o regla esencial desconocida impide continuar. | [sí] N05 — Precisar condiciones resultantes y efecto de reactivación; [no] N30 — Reunir impedimentos previos de reactivación |
| N05 | Administrador del Sistema · Action | Precisar condiciones resultantes y efecto de reactivación | Precisa necesidad, motivo cuando proceda, ámbito, Estado, vigencia y efecto temporal propuestos, sin recuperar automáticamente condiciones antiguas inválidas o aceptar edición universal de campos. | N06 — Recuperar baja, situación actual y asignaciones pertinentes |
| N06 | Sistema · Action | Recuperar baja, situación actual y asignaciones pertinentes | Recupera contexto permitido de relación, baja anterior, sujetos, condiciones, reglas, histórico y asignaciones actuales pertinentes sin modificar relaciones ni revelar datos ajenos. | N07 — ¿Es suficiente el contexto de reactivación? |
| N07 | Sistema · Decision Node | ¿Es suficiente el contexto de reactivación? | Comprueba información esencial de sujetos, relación, baja anterior, propuesta, facultad, temporalidad y reglas para valorar reactivación y garantías sin inventar hechos. | [sí] N08 — Contrastar identidad y baja anterior de UsuarioRol; [no] N30 — Reunir impedimentos previos de reactivación |
| N08 | Sistema · Action | Contrastar identidad y baja anterior de UsuarioRol | Contrasta la misma relación, Usuario y Rol y la baja anterior sustentada; caducidad, vigencia futura, nombres o pareja nominal no prueban por sí solos identidad o baja susceptible de esta actuación. | N09 — ¿Son inequívocos la asignación y su baja anterior? |
| N09 | Sistema · Decision Node | ¿Son inequívocos la asignación y su baja anterior? | Comprueba identidad, sujetos y baja histórica interpretables sin sustituir relaciones, reconstruir una baja ficticia o tratar cualquier inaplicabilidad como baja anterior. | [no] N30 — Reunir impedimentos previos de reactivación; [sí] N10 — Determinar procedencia de reactivar el mismo UsuarioRol |
| N10 | Sistema · Action | Determinar procedencia de reactivar el mismo UsuarioRol | Distingue reactivación del mismo UsuarioRol o su equivalente ya conservado de alta nueva, sustitución de sujetos, nueva relación funcional o mantenimiento ajeno que requiere otra actuación responsable. | N11 — ¿Corresponde reactivar la misma asignación? |
| N11 | Sistema · Decision Node | ¿Corresponde reactivar la misma asignación? | Comprueba que la actuación cabe en reactivación del UsuarioRol identificado o reconocimiento de reactivación equivalente; otra naturaleza o indeterminación esencial impide esta propuesta sin ejecutar otro objetivo. | [sí] N12 — Valorar validez renovada, efectos y garantías; [no] N30 — Reunir impedimentos previos de reactivación |
| N12 | Sistema · Action | Valorar validez renovada, efectos y garantías | Valora sujetos, condiciones resultantes, reglas, facultad, temporalidad, asignaciones pertinentes y garantías aplicables, incluida asignación por defecto cuando corresponda, sin duplicar o sustituir relaciones para hacer admisible la propuesta. | N13 — ¿Es admisible la reactivación propuesta? |
| N13 | Sistema · Decision Node | ¿Es admisible la reactivación propuesta? | Comprueba condiciones y garantías admitidas para nueva reactivación o reconocimiento equivalente; existencia histórica, posesión del Rol o confirmación futura no suplen validez renovada o sustento esencial. | [sí] N14 — ¿Existe una reactivación equivalente completa conservada?; [no] N30 — Reunir impedimentos previos de reactivación |
| N14 | Sistema · Decision Node | ¿Existe una reactivación equivalente completa conservada? | Comprueba mismo UsuarioRol, transición, condiciones resultantes, alcance, efecto e histórico de baja y reactivación exigibles; Estado activo aislado u otro UsuarioRol al mismo Rol no acreditan equivalencia. | [sí] N15 — Conservar reconocimiento de reactivación equivalente; [no] N16 — Presentar propuesta de reactivación y efectos conocidos |
| N15 | Sistema · Action | Conservar reconocimiento de reactivación equivalente | Conserva reconocimiento de reactivación equivalente completa sin repetir transición, alterar Fechas, fusionar relaciones, ocultar baja anterior o reparar antecedentes silenciosamente. | N24 — Reunir reactivación nueva o equivalente |
| N16 | Sistema · Action | Presentar propuesta de reactivación y efectos conocidos | Presenta relación, baja anterior, condiciones resultantes, efecto temporal, garantías, alcance y límites conocidos antes de confirmar nueva reactivación, sin asegurar autenticación o acceso universal. | N17 — Confirmar o no confirmar la reactivación propuesta |
| N17 | Administrador del Sistema · Action | Confirmar o no confirmar la reactivación propuesta | Expresa confirmación o no confirmación del conjunto presentado sin subsanar regla, facultad o condición ausentes ni aceptar cambios esenciales silenciosos. | N18 — ¿Confirma la reactivación propuesta? |
| N18 | Administrador del Sistema · Decision Node | ¿Confirma la reactivación propuesta? | Distingue confirmación expresa de no confirmación voluntaria previa a aplicar la reactivación, sin representar fallo o reversión de una actuación conservada. | [sí] N19 — Revalidar baja, condiciones y facultad actuales; [no] N28 — Conservar decisión de no reactivar |
| N19 | Sistema · Action | Revalidar baja, condiciones y facultad actuales | Revalida relación, sujetos, baja y situación actuales, condiciones resultantes, reglas, garantías, asignaciones pertinentes, propuesta y facultad antes de actuar, sin sobrescribir cambios intervenidos. | N20 — ¿Conserva validez la reactivación confirmada? |
| N20 | Sistema · Decision Node | ¿Conserva validez la reactivación confirmada? | Comprueba continuidad del conjunto confirmado; cambio esencial, equivalente surgido, pérdida de facultad o garantía o indeterminación impide la propuesta anterior sin duplicar o sustituir actuaciones. | [sí] N21 — Reactivar el UsuarioRol confirmado; [no] N30 — Reunir impedimentos previos de reactivación |
| N21 | Sistema · Action | Reactivar el UsuarioRol confirmado | Aplica reactivación admitida al mismo UsuarioRol y sujetos con efecto confirmado, sin crear otra relación, retirar la asignación por defecto o modificar automáticamente otras asignaciones. | N22 — Conservar reactivación, condiciones y responsabilidad |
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

Procedencia y admisibilidad permiten reconocer reactivación equivalente ya conservada del mismo UsuarioRol; no obligan a que siga actualmente de baja en esa vía. Baja histórica exigible e identidad se mantienen. Estado activo aislado u otra asignación no prueban equivalencia. Condiciones resultantes y garantías se valoran y revalidan, sin crear relaciones sustitutas ni cambiar Configuracion. Conservar baja anterior e intervalo no aplicable, sin borrarlos o reconstruirlos desde valores actuales. Histórico independiente de Auditoria; parcialidad no acredita éxito o reversión.

## 4. Estado y comprobación para construcción

**Primera consolidación 2026-10-18:** CU-071, DA-070 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36). Guía CU **0.1 — En elaboración**, con revisión documental completada y materialización/contraste temáticos futuros pendientes. Sin nuevo DS (§26.219).

## 5. Revisión visual y cierre material

**Cierre material 2026-10-18:** DA-070 — Reactivar una asignación de Rol a un Usuario, imagen y fav(6).xmi conformes: 33 nodos, dos particiones, 41 Control Flows y dieciocho guardas. Nombres, tipos, Documentation, pertenencias, extremos y guardas coinciden con fuente y guía. Sin correcciones materiales pendientes. CU-071, DA-070 y guías mantienen 0.1 En elaboración; pendientes revisión formal/global y fase En revisión guardada antes de primera consolidación (§26.218).

**Entrega contrastada:** DA-070 — Reactivar una asignación de Rol a un Usuario.jpg y fav(6).xmi, recibidos el 2026-10-18. Imagen abierta y revisada independientemente pese al aviso inicial de ruta ausente. El sufijo automático del XMI no es un error de nomenclatura. Adjuntos conservados sin modificación.

**Contraste completo:** 33 nodos —un Initial Node, veinte Actions, nueve Decision Nodes, dos Merge Nodes y un Activity Final Node—, dos particiones, 41 Control Flows tanto en modelo como en representación y dieciocho guardas sí/no. Nombres, tipos, partición de cada nodo, extremos de todos los flujos y guardas coinciden con la tabla canónica. Documentation del diagrama, dos particiones y 33 nodos conforme. Sin flujos omitidos, adicionales o con nombre. Guía cotejada en sus 33 pasos con Documentation y propiedades locales y las 41 conexiones; no se acredita DA-070 por semejanza con otras unidades.

Administrador del Sistema contiene Inicio, Solicitar reactivación de una asignación de Rol, Precisar condiciones resultantes y efecto de reactivación, Confirmar o no confirmar la reactivación propuesta y ¿Confirma la reactivación propuesta?; Sistema contiene los demás nodos. Particiones funcionales sin clases o servicios técnicos implícitos.

**Orden y recorridos:** facultad y contexto preceden a identidad y baja anterior; procedencia del mismo UsuarioRol y validez renovada/garantías se valoran antes de equivalencia. Reactivación equivalente completa conduce a Conservar reconocimiento de reactivación equivalente y al Merge Reunir reactivación nueva o equivalente, sin aplicar otra transición. Nueva propuesta se presenta antes de confirmar y revalidar; sólo continuidad válida alcanza Reactivar el UsuarioRol confirmado. Condiciones, efecto y responsabilidad e histórico de baja/intervalo se conservan antes de comprobar alcance. Seis impedimentos previos confluyen antes de conservar/comunicar motivo. No confirmación conserva decisión y comunica sin reactivar. Cuatro comunicaciones finales llegan a Fin mediante conexiones explícitas sin guarda.

La vía equivalente conserva exigencia de identidad y baja histórica, sin exigir que la relación siga actualmente de baja cuando su reactivación ya esté conservada. Estado activo aislado u otro UsuarioRol al mismo Rol no acreditan equivalencia. Existencia histórica no sustituye validez renovada. Condiciones resultantes, otras asignaciones y garantías se valoran y revalidan sin crear relaciones sustitutas o cambiar Configuracion; reactivar un Rol adicional no retira automáticamente la asignación por defecto. El histórico conserva baja anterior e intervalo no aplicable, sin reescribir que siempre estuvo activo ni depender sólo de Auditoria. Parcialidad o indeterminación conduce a hechos conocidos y límites, no a éxito o reversión supuestos.

Cada Action tiene una entrada/salida; decisiones una entrada y dos salidas sí/no; Merge de alternativas con una salida, sin sincronización. Inicio sin entrada, Fin con cuatro entradas y sin salida. Grafo coincidente con el previamente comprobado: todos los nodos alcanzables desde Inicio y con continuación a Fin; sin Fork/Join, bucle, espera o interrupción definidos.

**Revisión visual independiente:** nombres íntegros y legibles, dieciocho guardas visibles, particiones delimitadas y cruces diferenciados de convergencias mediante saltos/trazado. Se siguen identidad/baja anterior, procedencia, validez/garantías, equivalente, confirmación/revalidación, seis impedimentos, no confirmación y cuatro comunicaciones finales, sin recortes o ambigüedades relevantes. Sin ajustes gráficos pendientes. La imagen acredita legibilidad y el XMI campos y estructura; ninguno sustituye al otro.

**Estado:** contraste material de DA-070 cerrado, sin consolidación todavía. CU-071, DA-070 y guías mantienen 0.1 En elaboración; siguientes revisión formal/global con fuentes vigentes y fase En revisión guardada antes de primera consolidación. No se requiere otra imagen o XMI mientras no cambie el modelo. Guía CU con materialización temática futura independiente; DS evaluado sin identificador nuevo. Cierres anteriores, RF-000/DOM-002 En revisión y pausa DC-031 conservados. Conformidad limitada a DA-070, no a los demás diagramas de la exportación.


## 6. Revisión formal y global y primera consolidación

**Primera consolidación 2026-10-18:** CU-071, DA-070 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36). Guía CU **0.1 — En elaboración**, con revisión documental completada y materialización/contraste temáticos futuros pendientes. Sin nuevo DS (§26.219).

**Fase diferenciada y normas:** CU-071, DA-070 y guía DA se guardaron como 0.1 En revisión antes de completar la revisión y decidir primera consolidación. Aplicados CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §14.4, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. El cierre material §26.218 no sustituye la revisión global. Notas fechadas anteriores conservadas como antecedentes y sustituidas operativamente por este cierre.

**Fuentes vigentes contrastadas:** DOM-001 1.4, DOM-003 1.6, PRC-016 1.2 y DC-001 sustentan conceptos, relaciones y actuaciones; RF-SEG-001/002 y RN-SEG-001/002/003/004/005 sustentan autorización, asignaciones y trazabilidad. RF-000/DOM-002 conservan 0.9 En revisión sin consolidación implícita. PRC-016 §§7.19/8.21/9.16/10.17/10.18/14.10 define reactivación, validez renovada y baja anterior conservada; §§8.15/8.17/8.43–8.49 sustentan asignaciones pertinentes, garantías, trazabilidad e independencia. DOM-003 §12.9 y DC-001 §§7.2/7.3/8.1 conservan un Usuario y un Rol por UsuarioRol, Usuario 1 — 1..* UsuarioRol y Rol 1 — 0..* UsuarioRol, sin relación directa duplicada o nuevas clases.

**Unidad, identidad y baja:** una reactivación manual del mismo UsuarioRol y sujetos con baja anterior sustentada, distinta de alta nueva, modificación ordinaria, cambio de sujetos o nueva relación funcional. Caducidad, vigencia futura o cualquier inaplicabilidad no prueba por sí sola baja susceptible de esta actuación. No borrar/recrear la relación, fusionar asignaciones u ocultar el intervalo de baja. La existencia histórica no acredita autorización irrevocable: Usuario, Rol, ámbito, Estado, vigencia y demás condiciones deben admitir nuevamente aplicación. Se concretan condiciones propias según reglas sin edición universal o recuperación automática de valores antiguos inválidos.

**Facultad y garantías:** Actor administrativo atribuido expresamente según CU-000 §9.5 bis. Autenticación, nombre administrativo, posesión del Rol o facultad de alta/modificación no acreditan facultad específica de reactivación. Actor, destinatario y asignador previo diferenciados; coincidencia no introduce permiso/prohibición universal de autorreactivación, jerarquía, delegación o segundo aprobador. Mantener garantías de Rol aplicable y asignación por defecto que correspondan según RN-SEG-002/PRC-016 §8.17. Reactivar Rol adicional no retira o sustituye por defecto. Si la relación afectada corresponde al Rol por defecto, comprobar Configuracion aplicable y asignación efectiva con condiciones pertinentes; referencia o nombre no acreditan cobertura. No crear otra relación, cambiar Configuracion o conceder Permisos para hacer admisible la propuesta; falta de sustento esencial impide.

**Asignaciones, equivalencia y continuidad:** otras relaciones mantienen independencia y podían sustentar capacidades coincidentes durante la baja. Asignación válida al mismo Rol exige valorar identidad/contexto/reglas, no duplicar, fusionar o sustituir silenciosamente. Equivalencia completa exige reactivación efectivamente conservada del mismo UsuarioRol, transición, condiciones resultantes, alcance, efecto e histórico de baja y reactivación. Estado activo aislado o Rol por otra relación no basta. La vía equivalente no exige que siga actualmente de baja cuando la reactivación ya esté conservada; sí mantiene identidad y baja histórica. Reconocerla no repite transición, cambia Fechas ni repara antecedentes incompletos. Propuesta nueva presenta relación, baja anterior, condiciones, efecto, garantías y límites antes de confirmar. No confirmación termina sin reactivar. Revalidación comprueba relación/sujetos, baja y situación actuales, condiciones, reglas, asignaciones, garantías, propuesta y facultad inmediatamente antes de actuar. Cambio esencial, equivalente surgido o indeterminación impide propuesta anterior sin sobrescribir o ampliar silenciosamente; otra propuesta requiere valoración/confirmación propias.

**Efectos, temporalidad e histórico:** contribución a capacidades sólo en condiciones admitidas, sin autenticación, autorización universal, habilitación o validez funcional garantizadas. No cambiar credenciales, sesiones, Usuario, PermisoRol o hechos académicos. RF-CAL-001/006 y RN-CAL-001/002 distinguen Fecha funcional de marcas técnicas, con naturaleza/precisión, multiplicidad e histórico pertinentes; Estado, vigencia y efecto no son equivalentes. Sin inicio inmediato, agenda, retroactividad, extremos o zona horaria universales. Efecto futuro no acredita capacidad actual ni crea automatismo. Tipo sólo cuando proceda según RF-CFG-005/RN-CFG-009, sin ramas/niveles históricos fijos o etiquetas como capacidades.

Conservar baja anterior, intervalo no aplicable, Fecha de reactivación, origen, actor real, nueva situación/Estado, vigencia y efecto pertinentes; no reescribir que la baja nunca ocurrió. RF-SEG-002/RN-SEG-005, RN-AUD-001/002/003/004 y PRC-016 sustentan histórico funcional independiente de Auditoria. Parcialidad/fallo/indeterminación esenciales sólo permiten hechos conocidos y límites, sin éxito ficticio, ausencia absoluta de efectos o reversión automática. Comunicación fallida posterior no borra reactivación válida. Sin transacción, rollback, bloqueo, cola, espera o reintento impuestos.

**Contraste histórico:** H2, 03-INVENTARIO-CLASES.md reconoce UsuarioRol mientras Relaciones_Unificadas.md, Clase 36 — Rol §§9.1/9.2/9.4 dejó Usuario–Rol pendiente. Discrepancia como apoyo/procedencia, no regla de reactivación vigente. Prevalecen DOM-003/DC-001 y PRC-016, sin importar tabla usuario_rol, claves/índices, ramas fijas, atributos o métodos. IFH/IFAR conserva procedencia sin nueva fuente externa. La unidad se comprende desde fuentes activas sin consulta histórica obligatoria.

**DA y guía:** 33 nodos, dos particiones, 41 flujos, nueve decisiones, dos Merge y dieciocho guardas. Administrador contiene Inicio/solicitud/precisión/confirmación/decisión (1/2/5/17/18); Sistema restantes. Identidad y baja preceden a procedencia y validez/garantías; equivalente y reactivación con histórico convergen antes de comprobar conservación. Seis impedimentos previos confluyen antes de motivo/comunicación. Cuatro comunicaciones llegan a Fin. Actions una entrada/salida, decisiones una entrada y dos salidas, Merge como alternativas sin sincronización. Once recorridos estructurales comprobados: reactivación nueva sólo después de identidad/baja, procedencia, validez/garantías, presentación, confirmación y revalidación; equivalente, no confirmación e impedimento no repiten transición. Todos los nodos alcanzables con continuación a Fin; sin Fork/Join, bucle, espera o interrupción. No confirmación diferenciada de fallo según criterio DA 25. Guía autocontenida con Documentation exacta, propiedades locales y 41 conexiones coincidentes.

**Material y representaciones:** imagen DA-070 y fav(6).xmi de 2026-10-18 contrastados en §26.218, DA §5 y guía §4. Nombres, Documentation de diagrama/particiones/nodos, tipos, pertenencias, extremos y guardas conformes. Imagen revisada independientemente, legible y con cruces/convergencias diferenciados. Revisión formal sin cambios de campos UML o grafo; no requiere otra imagen/XMI. Conformidad limitada a DA-070, no al resto de la exportación; sufijos automáticos no son errores documentales.

Vista temática CU futura evaluada con Actor canónico, Use Case y Association reutilizados, sin UCD individual aislado. Guía CU revisada documentalmente con nombres/extremos/Documentation coincidentes con CU §7; materialización/contraste temáticos pendientes sin acreditación implícita por DA. Sin include/extend/generalización por contexto o antecedencia. DS según DS-000 §§5/6.1: orden comprensible sin colaboración temporal adicional suficientemente definida ahora; reevaluable ante mensajes, integración o efectos coordinados concretos. Sin servicio/proveedor/aprobador inventado o identificador DS nuevo.

**Revisión global:** comprobados propósito, alcance, estructura, coherencia interna y CU/DA/guías, fuentes, dependencias, referencias, rutas/enlaces, terminología, ejemplos, pendientes, fechas, estados, versiones y trazabilidad según ARQ-000 §21.18. NOM-004 mantiene fuente y guía separadas; NOM-002 identidad entre vistas. Índices e inventario actualizados. Cierres anteriores, futuras vistas CU, resto de PRC-016 y pausa DC-031 conservados. No se inicia implementación técnica, datos, atributos o métodos.

| Nº | Criterio literal | Resultado | Evidencia |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | CU §7: baja anterior, procedencia, condiciones, garantías, alternativas e histórico justifican DA. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 identifica y enlaza CU-071 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | Cabecera y CU §7 identifican DOM/RF/RN, PRC-016, DC-001 y normas. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | CU §7: H2 apoyo; reactivación activa sustentada en PRC-016, no en reglas históricas pendientes. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | §§1–3: sin diseño técnico; RF-000/DOM-002 En revisión no se presentan como consolidados. |
| 7 | las actividades tienen un significado claro; | Conforme | §2: 33 nodos con nombres humanos y Documentation exacta. |
| 8 | la granularidad resulta coherente; | Conforme | §§1–3: una reactivación del mismo UsuarioRol, sin alta nueva o macrogestión de seguridad. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | §2: veinte Actions con Documentation exacta junto a su definición. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía §2 incorpora Documentation durante creación de cada elemento. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | §2: nueve decisiones reales de facultad, suficiencia, identidad/baja, procedencia, admisibilidad, equivalencia, confirmación, continuidad y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU §§2/7 y PRC-016 §§8.21/9.16/10.17/10.18/14.10 sustentan validez renovada e histórico. |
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
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | §5: fav(6).xmi confirma 33 nodos, 41 flujos, 18 guardas, tipos, particiones y Documentation. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | §5: revisión visual independiente complementada por XMI. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente §2, guía §2 y modelo materialmente contrastado coinciden. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | §5 e inventario §26.218 identifican entrega y evidencia, conservadas por revisión formal. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | §3 aclara baja/identidad, procedencia, validez, equivalencia, confirmación/revalidación y conservación. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | Identificador DA-070 y ruta estable 01-seguridad-y-acceso conforme a NOM-001. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario §26.219 reflejan DA-070 y guía 1.0 Consolidados. |

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
