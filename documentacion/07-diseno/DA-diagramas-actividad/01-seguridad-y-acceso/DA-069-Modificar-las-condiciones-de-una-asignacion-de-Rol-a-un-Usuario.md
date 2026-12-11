# DA-069 — Modificar las condiciones de una asignación de Rol a un Usuario

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-069 — Modificar las condiciones de una asignación de Rol a un Usuario.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-069 — Modificar las condiciones de una asignación de Rol a un Usuario |
| **Identificador** | DA-069 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Ángel Pastora Pereila |
| **Fecha de creación** | 2026-10-17 |
| **Última revisión** | 2026-10-18 |
| **Descripción** | Representa una modificación manual de condiciones del mismo UsuarioRol, con facultad específica, identificación de situación y propuesta, distinción de actuaciones ajenas, comprobación de garantías, equivalencia, confirmación y revalidación, conservación de efectos e histórico y resultados o límites diferenciados. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · ARQ-000 · DOM-001 · DOM-002 · DOM-003 · RF-000 · PRC-016 · DC-001 · CU-066 · CU-067 · CU-068 · CU-069 · CU-070 · DA-069 |
| **Dependencias** | RF-SEG-001/002 · RN-SEG-001/002/003/004/005 · DOM-003 §12.9 · PRC-016 §§3.3/3.7/3.8/4.4/8.17/8.19/8.43–8.49/9.14/14.11 · RF-CAL-001/006 · RN-CAL-001/002 · RN-AUD-001/002/003/004 · RF-CFG-005/RN-CFG-009 cuando Tipo proceda |
| **Palabras clave** | UsuarioRol, condiciones, modificación, Rol por defecto, ámbito, vigencia, histórico |

**Primera consolidación 2026-10-18:** CU-070, DA-069 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36). Guía CU **0.1 — En elaboración**, con revisión documental completada y materialización/contraste temáticos futuros pendientes. Sin nuevo DS (§26.215).

**Fase de revisión formal iniciada 2026-10-18:** 0.1 — En revisión. Cierre material §26.214 conservado; se revisan propósito, alcance, fuentes, semántica, trazabilidad, guías y normas antes de decidir la primera consolidación según ARQ-000 §21.18. Los estados fechados anteriores son antecedentes.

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

Nivel funcional o conceptual derivado de [CU-070](../../../05-casos-uso/CU-01-seguridad-acceso/CU-070-Modificar-las-condiciones-de-una-asignacion-de-Rol-a-un-Usuario.md). Una modificación de condiciones del mismo UsuarioRol, no gobierno completo de PRC-016.

**Documentation exacta del diagrama:**

> Representa una modificación manual de condiciones del mismo UsuarioRol, con facultad específica, identificación de situación y propuesta, distinción de actuaciones ajenas, comprobación de garantías, equivalencia, confirmación y revalidación, conservación de efectos e histórico y resultados o límites diferenciados.

**Partición Administrador del Sistema — Documentation exacta:**

> Representa a quien solicita, precisa y confirma o no confirma una modificación de condiciones del mismo UsuarioRol bajo responsabilidad administrativa y facultad específicas para su alcance.

**Partición Sistema — Documentation exacta:**

> Representa identificación de UsuarioRol y sujetos, contraste de situación y propuesta, naturaleza y admisibilidad del cambio, garantías, equivalencia, revalidación y conservación de modificación e histórico, sin ejecutar actuaciones ajenas o sustituir sujetos.

## 2. Nodos y recorrido canónico

N01–N33 sólo referencias auxiliares fuera de nombres/Documentation. Control Flows sin nombre, guardas sólo en salidas de Decision Nodes.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Administrador del Sistema · Initial Node | Inicio | Inicia una solicitud manual de modificación de condiciones de un UsuarioRol bajo contexto administrativo identificable. | N02 — Solicitar modificación de condiciones de UsuarioRol |
| N02 | Administrador del Sistema · Action | Solicitar modificación de condiciones de UsuarioRol | Solicita cambiar condiciones de una asignación existente sin crear sujetos o sustituir el Usuario y el Rol de la relación. | N03 — Identificar asignación y contexto de modificación |
| N03 | Sistema · Action | Identificar asignación y contexto de modificación | Identifica UsuarioRol, Usuario, Rol y alcance inicial para comprobar facultad de modificación sin presumirla por autenticación, nombre administrativo o facultad de asignación. | N04 — ¿Está autorizada la modificación en su alcance? |
| N04 | Sistema · Decision Node | ¿Está autorizada la modificación en su alcance? | Comprueba facultad específica para modificar la relación y condiciones propuestas; ausencia, indeterminación o regla esencial desconocida impide continuar. | [sí] N05 — Precisar condiciones pretendidas y efecto temporal; [no] N30 — Reunir impedimentos previos de modificación |
| N05 | Administrador del Sistema · Action | Precisar condiciones pretendidas y efecto temporal | Precisa condiciones actuales y pretendidas, necesidad, motivo cuando proceda y efecto temporal, sin aceptar como editable todo dato de la asignación. | N06 — Recuperar situación actual, reglas y antecedentes |
| N06 | Sistema · Action | Recuperar situación actual, reglas y antecedentes | Recupera relación, sujetos, condiciones e histórico permitidos y reglas de modificación y garantías, sin alterar relaciones ni revelar información ajena. | N07 — ¿Es suficiente el contexto de modificación? |
| N07 | Sistema · Decision Node | ¿Es suficiente el contexto de modificación? | Comprueba información esencial para identificar situación, propuesta, facultad, efecto temporal y reglas, diferenciando ausencia conocida de información desconocida. | [sí] N08 — Contrastar identidad de UsuarioRol y sus sujetos; [no] N30 — Reunir impedimentos previos de modificación |
| N08 | Sistema · Action | Contrastar identidad de UsuarioRol y sus sujetos | Contrasta asignación inequívoca con el mismo Usuario y Rol; nombres o pareja nominal no acreditan identidad, contexto ni continuidad. | N09 — ¿Son inequívocos la asignación y sus sujetos? |
| N09 | Sistema · Decision Node | ¿Son inequívocos la asignación y sus sujetos? | Comprueba correspondencia de relación, Usuario y Rol existentes sin cambiar sujetos o confundir funciones del dominio con Roles de seguridad. | [no] N30 — Reunir impedimentos previos de modificación; [sí] N10 — Determinar la naturaleza del cambio propuesto |
| N10 | Sistema · Action | Determinar la naturaleza del cambio propuesto | Distingue modificación ordinaria de condiciones permitidas de una nueva relación funcional, sustitución de sujetos, baja, reactivación o corrección histórica que requiere otra actuación responsable. | N11 — ¿Corresponde modificar el mismo UsuarioRol? |
| N11 | Sistema · Decision Node | ¿Corresponde modificar el mismo UsuarioRol? | Comprueba que el objetivo cabe en una modificación permitida de la relación identificada; actuaciones ajenas o naturaleza esencial indeterminada impiden esta propuesta sin ejecutarlas de forma oculta. | [sí] N12 — Valorar propuesta, efectos y garantías aplicables; [no] N30 — Reunir impedimentos previos de modificación |
| N12 | Sistema · Action | Valorar propuesta, efectos y garantías aplicables | Valora condiciones anteriores y pretendidas, facultad, efecto temporal, otras asignaciones y garantías de Rol aplicable y asignación por defecto cuando resulte afectada, sin crear relaciones sustitutas o cambiar Configuracion. | N13 — ¿Es admisible la modificación con sus garantías? |
| N13 | Sistema · Decision Node | ¿Es admisible la modificación con sus garantías? | Comprueba viabilidad de la propuesta y garantías efectivas pertinentes; falta de sustento, pérdida de cobertura o necesidad de actuación ajena impide sin inventar Roles, facultades o reparación automática. | [sí] N14 — ¿Están ya conservadas las condiciones equivalentes?; [no] N30 — Reunir impedimentos previos de modificación |
| N14 | Sistema · Decision Node | ¿Están ya conservadas las condiciones equivalentes? | Comprueba misma relación, condiciones pretendidas, alcance, efecto y conservación histórica exigible; igualdad nominal o Estado actual aislado no acreditan equivalencia completa. | [sí] N15 — Conservar reconocimiento de condiciones equivalentes; [no] N16 — Presentar comparación de condiciones y efectos |
| N15 | Sistema · Action | Conservar reconocimiento de condiciones equivalentes | Conserva reconocimiento del resultado equivalente completo sin repetir modificación, alterar Fechas, sustituir sujetos o completar antecedentes silenciosamente. | N24 — Reunir modificación nueva o condiciones equivalentes |
| N16 | Sistema · Action | Presentar comparación de condiciones y efectos | Presenta situación anterior, condiciones propuestas, efecto temporal, garantías y límites conocidos antes de confirmar una nueva modificación, sin autorización universal inferida. | N17 — Confirmar o no confirmar la modificación propuesta |
| N17 | Administrador del Sistema · Action | Confirmar o no confirmar la modificación propuesta | Expresa confirmación o no confirmación del conjunto presentado, sin subsanar regla, facultad o garantía ausentes ni aceptar cambios esenciales silenciosos. | N18 — ¿Confirma la modificación propuesta? |
| N18 | Administrador del Sistema · Decision Node | ¿Confirma la modificación propuesta? | Distingue confirmación expresa de no confirmación voluntaria previa a aplicar el cambio, sin representar fallo, baja o reversión posterior. | [sí] N19 — Revalidar situación, propuesta y facultad actuales; [no] N28 — Conservar decisión de no modificar |
| N19 | Sistema · Action | Revalidar situación, propuesta y facultad actuales | Revalida identidad, sujetos, condiciones actuales y pretendidas, antecedentes, reglas, garantías y facultad antes de aplicar, sin sobrescribir cambios intervenidos. | N20 — ¿Conserva validez la modificación confirmada? |
| N20 | Sistema · Decision Node | ¿Conserva validez la modificación confirmada? | Comprueba continuidad del conjunto confirmado; cambio esencial, equivalencia surgida, pérdida de facultad o garantía o indeterminación impide la propuesta anterior. | [sí] N21 — Aplicar condiciones confirmadas al mismo UsuarioRol; [no] N30 — Reunir impedimentos previos de modificación |
| N21 | Sistema · Action | Aplicar condiciones confirmadas al mismo UsuarioRol | Aplica sólo condiciones admitidas con efecto confirmado a la relación identificada, conservando Usuario y Rol y sin ejecutar nueva asignación, baja, reactivación o modificación de otras relaciones. | N22 — Conservar cambio, efecto y responsabilidad |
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

Garantías se valoran en 12/13 y revalidan en 19/20 antes de aplicar; no se establece otro UsuarioRol ni cambia Configuracion. Falta de sustento impide. Cambio preserva sujetos/identidad y no reescribe pasado; equivalencia exige condiciones y conservación completas. Histórico funcional independiente de Auditoria; parcialidad no acredita completitud, ausencia de efectos o reversión.

## 4. Estado y comprobación para construcción

**Primera consolidación 2026-10-18:** CU-070, DA-069 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36). Guía CU **0.1 — En elaboración**, con revisión documental completada y materialización/contraste temáticos futuros pendientes. Sin nuevo DS (§26.215).

## 5. Revisión visual y cierre material

**Cierre material 2026-10-18:** DA-069 — Modificar las condiciones de una asignación de Rol a un Usuario, imagen y fav(5).xmi conformes: 33 nodos, dos particiones, 41 Control Flows y dieciocho guardas. Nombres, tipos, Documentation, pertenencias, extremos y guardas coinciden con fuente y guía. Sin correcciones materiales pendientes. CU-070, DA-069 y guías mantienen 0.1 En elaboración; pendientes revisión formal/global y fase En revisión guardada antes de primera consolidación (§26.214).

**Entrega contrastada:** DA-069 — Modificar las condiciones de una asignación de Rol a un Usuario.jpg y fav(5).xmi, recibidos el 2026-10-18. Imagen abierta y revisada independientemente. Sufijo automático del XMI no considerado error documental. Adjuntos conservados sin modificación.

**Contraste completo:** 33 nodos —un Initial Node, veinte Actions, nueve Decision Nodes, dos Merge Nodes y un Activity Final Node—, dos particiones, 41 Control Flows tanto en modelo como en representación y dieciocho guardas sí/no. Nombres, tipos, pertenencia de nodos a partición, extremos de todos los flujos y guardas coinciden con la fuente canónica. Documentation del diagrama, dos particiones y 33 nodos conforme. No se detectan flujos omitidos, adicionales o con nombre. Guía cotejada en sus 33 pasos con Documentation y propiedades locales y las 41 conexiones; no se utiliza la semejanza con otros diagramas como acreditación de DA-069.

Administrador del Sistema contiene Inicio, Solicitar modificación de condiciones de UsuarioRol, Precisar condiciones pretendidas y efecto temporal, Confirmar o no confirmar la modificación propuesta y ¿Confirma la modificación propuesta?; Sistema contiene los demás nodos. Se conserva la separación funcional de responsabilidades sin clases o servicios técnicos implícitos.

**Orden y recorridos:** facultad, contexto e identidad preceden a Determinar la naturaleza del cambio propuesto. ¿Corresponde modificar el mismo UsuarioRol? impide actuaciones ajenas antes de valorar propuesta, efectos y garantías. Condiciones equivalentes completas conducen a su reconocimiento y Merge Reunir modificación nueva o condiciones equivalentes sin aplicar nuevo cambio. Nueva propuesta se presenta antes de confirmar y revalidar; sólo continuidad válida alcanza Aplicar condiciones confirmadas al mismo UsuarioRol. Cambio, efecto, responsabilidad e histórico se conservan antes de reunir con equivalente y comprobar alcance. Seis impedimentos previos confluyen antes de conservar y comunicar motivo. No confirmación conserva decisión y comunica sin aplicar. Las cuatro comunicaciones de resultado, límites, no confirmación e impedimento alcanzan Fin con conexiones explícitas sin guarda.

Cada Action una entrada y una salida; decisiones una entrada y dos salidas sí/no; Merge de alternativas con una salida, sin sincronización. Inicio sin entrada; Fin con cuatro entradas y sin salida. Se conserva el grafo previamente comprobado con todos los nodos alcanzables y con continuación a Fin; sin Fork/Join, bucle, espera o interrupción definidos. Garantías pertinentes se valoran y revalidan antes de actuar, sin creación implícita de otra asignación o cambio de Configuracion. El histórico anterior/posterior no se sustituye por Auditoria o valores actuales; parcialidad no acredita éxito ficticio o reversión.

**Revisión visual independiente:** nombres íntegros y legibles, dieciocho guardas visibles, particiones delimitadas y cruces diferenciados de convergencias mediante trazado/saltos. Se siguen naturaleza del cambio, garantías, equivalente, confirmación/revalidación, seis impedimentos, no confirmación y cuatro comunicaciones finales sin recortes o ambigüedades relevantes. Sin ajustes gráficos pendientes. La imagen acredita legibilidad y el XMI campos/estructura; ninguno sustituye al otro.

**Estado:** contraste material cerrado, sin consolidación todavía. CU-070, DA-069 y guías conservan 0.1 En elaboración; siguientes revisión formal/global con fuentes vigentes y fase En revisión guardada antes de primera consolidación. No se requiere otra imagen o XMI mientras no cambie el modelo. Guía CU con futura materialización temática independiente. DS evaluado sin identificador nuevo; pausa DC-031 y cierres anteriores conservados. La conformidad se limita a DA-069, no al resto de diagramas de la exportación.


## 6. Revisión formal y global y primera consolidación

**Primera consolidación 2026-10-18:** CU-070, DA-069 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36). Guía CU **0.1 — En elaboración**, con revisión documental completada y materialización/contraste temáticos futuros pendientes. Sin nuevo DS (§26.215).

**Fase diferenciada y normas:** CU-070, DA-069 y guía DA se guardaron como 0.1 En revisión antes de completar esta revisión y decidir la primera consolidación. Aplicados CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §14.4, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. El contraste material de §26.214 no sustituye la revisión global. Las notas fechadas anteriores conservan el estado de su fase y quedan sustituidas operativamente por este cierre.

**Fuentes vigentes contrastadas:** DOM-001 1.4, DOM-003 1.6, PRC-016 1.2 y DC-001 sustentan conceptos, relaciones y actuaciones. RF-SEG-001/002 y RN-SEG-001/002/003/004/005 sustentan autorización, asignaciones y trazabilidad. RF-000 y DOM-002 conservan 0.9 En revisión, sin consolidación implícita por este derivado. PRC-016 §§3.3/4.4/8.19/9.14/14.11 define modificación e histórico; §3.7 distingue cambio que requiere nueva relación y §8.17 garantiza Rol aplicable. DOM-003 §12.9 y DC-001 §§7.2/7.3/8.1 mantienen un Usuario y un Rol por UsuarioRol, Usuario 1 — 1..* UsuarioRol y Rol 1 — 0..* UsuarioRol, sin relación directa duplicada ni clase técnica nueva.

**Unidad, identidad y naturaleza:** una modificación manual de condiciones permitidas del mismo UsuarioRol, manteniendo sujetos e identidad. La lista de ámbito/vigencia/Estado/origen/observaciones no convierte todos los datos en universalmente editables. Se comprueban significado y reglas antes de cambiar. Sustitución de Usuario/Rol, nueva relación funcional, baja, reactivación u otra actuación responsable no se ejecutan como cambios implícitos. No toda variación de ámbito constituye otra relación: depende del significado y reglas. La decisión específica de naturaleza conserva esa frontera y ante desconocimiento esencial impide la propuesta. No se reescriben actor real, origen o periodos anteriores para aparentar que siempre tuvieron valores actuales.

**Facultad y garantías:** Actor administrativo atribuido expresamente según CU-000 §9.5 bis; autenticación, posesión del Rol o facultad de asignarlo no acreditan modificación. Actor/destinatario/asignador diferenciados, sin reglas universales inventadas de autoampliación, delegación, jerarquía o segundo aprobador. Garantizar al menos un Rol aplicable conforme a RN-SEG-002 y PRC-016 §8.17. Cuando la propuesta afecte a la garantía vigente de la asignación por defecto, comprobar Configuracion aplicable, UsuarioRol efectivo, Estado, ámbito, vigencia y efecto temporal pertinentes. Referencia configurada o relación histórica/futura no acredita cobertura. No invalidar garantías ni crear otra asignación, Rol/capacidad sustitutos o cambiar Configuracion para hacer admisible la propuesta. Una actuación adicional requiere su objetivo responsable. No toda modificación ajena al Rol por defecto obliga a reasignarlo.

**Efectos, equivalencia y continuidad:** otras asignaciones mantienen independencia según PRC-016 §8.49. Reducción no implica pérdida universal de capacidad coincidente ni ampliación autorización irrestricta; habilitación, autenticación y validez funcional siguen separadas. Equivalencia exige misma relación, condiciones pretendidas, alcance, efecto e histórico/trazabilidad exigibles, no igualdad nominal o Estado actual aislado. Reconocer equivalente sin repetir cambio, alterar Fechas o reparar antecedentes. Nueva propuesta presenta comparación anterior/propuesta, garantías, efecto y límites antes de confirmación expresa. No confirmación termina sin aplicar. Revalidación comprueba situación actual, sujetos, condiciones, reglas, garantías, antecedentes, facultad y propuesta antes de actuar. Cambio esencial, equivalencia surgida o indeterminación impide propuesta anterior sin sobrescribir o ampliar silenciosamente. Sin bloqueo, transacción, rollback, espera, cola o reintento impuestos.

**Temporalidad e histórico:** RF-CAL-001/006 y RN-CAL-001/002 conservan Fecha funcional, precisión, multiplicidad e histórico separados de marcas técnicas; Estado, vigencia y efecto son distintos. Sin efecto inmediato, retroactividad, agenda, extremos o zona horaria universales. RF-CFG-005/RN-CFG-009 sólo cuando Tipo proceda, sin ramas históricas fijas, etiquetas como capacidades o unicidad general por Tipo. RN-AUD-001/002/003/004, RF-SEG-002/RN-SEG-005 y PRC-016 §§8.43–8.49/14.11 sustentan situación anterior, cambio, Fecha, efecto, situación posterior, motivo pertinente, origen y actor real. Auditoria complementa sin sustituir UsuarioRol/histórico. Parcialidad/fallo/indeterminación esenciales sólo acreditan hechos conocidos y límites, sin éxito ficticio, ausencia absoluta de efectos o reversión automática. Comunicación fallida posterior no borra modificación válida.

**Contraste histórico:** H2, 03-INVENTARIO-CLASES.md reconoce UsuarioRol mientras Relaciones_Unificadas.md, Clase 36 — Rol §§9.1/9.2/9.4 dejó Usuario–Rol pendiente. La discrepancia se trata como procedencia y apoyo, no regla vigente de modificación. Prevalecen DOM-003/DC-001; no se importan tabla usuario_rol, claves/índices, ramas fijas, atributos o métodos históricos. IFH/IFAR mantiene procedencia sin nueva fuente externa. La unidad se comprende desde fuentes activas y no exige consultar el histórico.

**DA y guía:** 33 nodos, dos particiones, 41 flujos, nueve decisiones, dos Merge y dieciocho guardas. Administrador contiene Inicio/solicitud/precisión/confirmación/decisión (1/2/5/17/18); Sistema restantes. Seis impedimentos previos confluyen antes de conservar/comunicar motivo. Equivalente y modificación con histórico convergen antes de comprobar alcance; cuatro comunicaciones llegan a Fin. Cada Action una entrada/salida, decisiones una entrada y dos salidas, Merge como alternativas sin sincronización. Once recorridos estructurales comprobados: aplicación sólo después de naturaleza/garantías, presentación, confirmación y revalidación; equivalencia, no confirmación e impedimento no aplican nuevo cambio. Todos los nodos alcanzables y con continuación a Fin, sin Fork/Join, bucle, espera o interrupción. No confirmación diferenciada de fallo conforme al criterio DA 25. Guía con Documentation exacta y propiedades locales, 41 conexiones coincidentes con fuente.

**Material cerrado y representaciones:** imagen DA-069 y fav(5).xmi de 2026-10-18 contrastados en §26.214, DA §5 y guía §4. Nombres, Documentation de diagrama/particiones/nodos, tipos, pertenencias, extremos y guardas conformes. Revisión visual independiente legible, con cruces/convergencias diferenciados. Esta revisión formal no cambia campos UML ni grafo; no requiere nueva imagen/XMI. Conformidad limitada a DA-069, no al resto de exportación; sufijos automáticos no son errores documentales.

Vista temática CU futura evaluada con Actor canónico, Use Case y Association reutilizados, sin UCD individual aislado. Guía CU revisada documentalmente: nombres, extremos y Documentation coinciden con CU §7; materialización/contraste temáticos siguen pendientes. Sin include/extend/generalización por contexto compartido o antecedencia temporal. DS según DS-000 §§5/6.1: el orden funcional no necesita colaboración temporal adicional suficientemente definida ahora; reevaluable ante mensajes, integración o efectos coordinados, sin inventar servicio/proveedor/aprobador. Sin identificador DS nuevo.

**Revisión global:** comprobados propósito, alcance, estructura, coherencia interna y CU/DA/guías, fuentes, dependencias, referencias, rutas/enlaces, terminología, ejemplos, pendientes, fechas, versiones, estados y trazabilidad según ARQ-000 §21.18. NOM-004 conserva fuente y guía separadas y NOM-002 identidad entre vistas. Índices e inventario actualizados. Cierres anteriores, futuras materializaciones CU, resto de PRC-016 y pausa DC-031 conservados. No se inicia implementación técnica, datos, atributos o métodos.

| Nº | Criterio literal | Resultado | Evidencia |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | CU §7: naturaleza, garantías, alternativas, confirmación/revalidación e histórico justifican DA. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1: CU-070 enlazado como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | Cabecera y CU §7 identifican DOM/RF/RN, PRC-016, DC-001 y normas. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | CU §7: H2 como apoyo; modificación activa sustentada en PRC-016, no en reglas técnicas históricas. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | §§1–3: sin persistencia o diseño técnico; madurez RF-000/DOM-002 En revisión preservada. |
| 7 | las actividades tienen un significado claro; | Conforme | §2: 33 nodos con nombres humanos y Documentation exacta. |
| 8 | la granularidad resulta coherente; | Conforme | §§1–3: una modificación del mismo UsuarioRol, sin sustituir sujetos o agrupar actuaciones ajenas. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | §2: veinte Actions con Documentation exacta junto a su definición. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía §2 incorpora Documentation al crear cada elemento. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | §2: nueve decisiones de facultad, suficiencia, identidad, naturaleza, admisibilidad/garantías, equivalencia, confirmación, continuidad y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU §§2/7 y PRC-016 §§3.3/3.7/4.4/8.17/8.19/9.14/14.11 sustentan controles, cambio e histórico. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | §2: dieciocho guardas sí/no; desconocimiento esencial no se equipara a conformidad. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | N01–N33 son referencias auxiliares fuera de nombres/Documentation funcionales. |
| 15 | las alternativas relevantes están representadas; | Conforme | Actuación ajena, condiciones equivalentes, nueva propuesta, no confirmación, impedimentos y límites representados. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | §3: Reunir modificación nueva o condiciones equivalentes y Reunir impedimentos previos de modificación convergen alternativas. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | No concurrencia definida ni Fork/Join. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | §3: dos Merge sin sincronización implícita ni múltiples entradas a Actions. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | No se introduce concurrencia o mecanismo técnico de baja/conservación. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | §§1/3: Administrador contiene Inicio/solicitud/precisión/confirmación/decisión (1/2/5/17/18); Sistema restantes. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | §1: particiones funcionales no crean clases, servicios o componentes. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Actor canónico reutilizable según guía CU; partición externa no duplica Actor por Rol o vista. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | CU §7: sin Actor de afectados, proveedor, servicio o segundo aprobador inventado. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Seis impedimentos previos confluyen antes de conservar/comunicar motivo; límites tras intento tienen comunicación propia. |
| 25 | las cancelaciones se diferencian de los fallos; | Conforme | Confirmar o no confirmar conduce a no modificación voluntaria previa, diferenciada de impedimento, fallo y reversión. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | No interrupción definida; Fin termina ordinariamente los cuatro resultados. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Las cuatro comunicaciones finales corresponden al resultado derivado del recorrido. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Comprobación de cambio o equivalente exigible separa intento de conservación completa. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | CU §§2/6 distingue situación actual, propuesta, intento y efecto conservado sin reinterpretar el pasado. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Límites no revierten hechos; Auditoria no sustituye histórico; comunicación fallida posterior no borra modificación válida. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | CU §2: sin transacción, rollback, bloqueo, cola, agenda o persistencia impuestos. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | CU §7: PRC-016, RF-SEG, RN-SEG/RN-AUD, DOM, DC-001, temporalidad y normas trazables; DS evaluado. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | Guía: 33 pasos con tipo, partición, nombre y Documentation; 41 conexiones con extremos/guardas locales. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Guía §1: bloques 1–14, 15–25 y 26–33; conexiones cuando existen ambos extremos. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | §5: imagen revisada con nombres íntegros, dieciocho guardas y cruces diferenciados de convergencias. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | Sin notas UML; ningún comportamiento estructural se sustituye por anotación. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | §5: fav(5).xmi confirma 33 nodos, 41 flujos, 18 guardas, tipos, particiones y Documentation. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | §5 documenta revisión visual independiente, complementada por XMI. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente §2, guía §2 y modelo materialmente contrastado coinciden. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | §5 e inventario §26.214 identifican entrega y evidencia; revisión formal conserva trazabilidad. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | §3: naturaleza del cambio, garantías, equivalencia, confirmación/revalidación y conservación aportan claridad sobre la prosa. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | Identificador DA-069 y ruta estable en 01-seguridad-y-acceso conforme a NOM-001. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario §26.215 reflejan DA-069 y guía 1.0 Consolidados. |

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
