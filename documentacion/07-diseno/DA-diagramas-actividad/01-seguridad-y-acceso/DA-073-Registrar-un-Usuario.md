# DA-073 — Registrar un Usuario

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-073 — Registrar un Usuario.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


**Situación vigente — 2026-10-28 (§26.436):** fav(5).xmi confirma el cierre material de DS-019, incluida la pertenencia de E04–E40 a sus operandos. La incidencia y las instrucciones de reparación de §26.435 quedan resueltas y conservadas únicamente como antecedente. DA-073 y las dos vistas de Usuarios, Roles y Permisos siguen conformes. Pendiente la revisión formal/global de las guías de casos de uso, sin cambios de estado o versión por este cierre material.

| Campo | Valor |
| --- | --- |
| **Documento** | DA-073 — Registrar un Usuario |
| **Identificador** | DA-073 |
| **Versión** | 1.1 |
| **Estado** | Consolidado |
| **Autor** | Miguel Ángel Pastora Pereila |
| **Fecha de creación** | 2026-10-18 |
| **Última revisión** | 2026-10-28 |
| **Descripción** | Representa un registro administrativo de Usuario con identidad y Persona opcional, Configuracion y Rol por defecto aptos, propuesta confirmada y revalidada y conservación conjunta de Usuario, UsuarioRol inicial e histórico, con equivalente, no confirmación, impedimentos y límites diferenciados. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-001 · DOM-002 · DOM-003 · RF-000 · PRC-016 · DC-001 · CU-001 · CU-066 · CU-074 · DA-073 · DS-019 |
| **Dependencias** | RF-SEG-001/002/003 · RN-SEG-001/002/003/004/005 · DOM-003 §§12.1–12.3/12.7/12.9 · PRC-016 §8.17 para garantía inicial · RF-CFG-001/002/005 · RN-CFG-001/002/007/009 · RF-CAL-001/006 · RN-CAL-001/002 · RN-AUD-001/002/003/004 |
| **Palabras clave** | Usuario, Persona opcional, Rol por defecto, UsuarioRol, Configuracion, registro, histórico |

**Primera consolidación 2026-10-19:** CU-074, DA-073, DS-019 y guías DA/DS **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada, cierres materiales y revisión formal/global. CU: 45 criterios conformes y tres no aplicables de 48; DA: 40 conformes y tres no aplicables de 43; DS: 44 conformes y uno no aplicable de 45. Guía CU **0.1 — En elaboración**, revisada documentalmente y pendiente de materialización/contraste temáticos futuros (§26.234).

---

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones, convergencias y fronteras](#3-decisiones-convergencias-y-fronteras)
- [4. Estado y comprobación para construcción](#4-estado-y-comprobación-para-construcción)
- [5. Revisión visual y cierre material](#5-revisión-visual-y-cierre-material)
- [6. Revisión formal y global y primera consolidación](#6-revisión-formal-y-global-y-primera-consolidación)
- [7. Corrección de Actor a Gestor](#7-corrección-de-actor-a-gestor)
- [8. Contraste material del cambio de Actor y vistas](#8-contraste-material-del-cambio-de-actor-y-vistas)

---

## 1. Alcance y particiones

Nivel funcional o conceptual derivado de [CU-074](../../../05-casos-uso/CU-01-seguridad-acceso/CU-074-Registrar-un-Usuario.md). Un registro administrativo con garantía inicial, no registro de Persona, autorregistro o proceso íntegro de seguridad.

**Documentation exacta del diagrama:**

> Representa un registro administrativo de Usuario con identidad y Persona opcional, Configuracion y Rol por defecto aptos, propuesta confirmada y revalidada y conservación conjunta de Usuario, UsuarioRol inicial e histórico, con equivalente, no confirmación, impedimentos y límites diferenciados.

**Partición Gestor — Documentation exacta:**

> Representa al Gestor que solicita, precisa y confirma o no confirma el registro de Usuario bajo facultad específica para la identidad, contexto y garantía inicial propuestos.

**Partición Sistema — Documentation exacta:**

> Representa comprobación de facultad e identidad, Persona opcional, resolución de Configuracion y Rol por defecto, valoración y revalidación de propuesta, registro con UsuarioRol inicial y conservación del conjunto e histórico, sin admitir un alta completa de Usuario sin Rol.

## 2. Nodos y recorrido canónico

N01–N33 referencias auxiliares fuera de nombres/Documentation; Control Flows sin nombre, guardas sólo en salidas de decisiones.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Inicia una solicitud administrativa manual de registro de Usuario bajo contexto identificable. | N02 — Solicitar registro de Usuario |
| N02 | Gestor · Action | Solicitar registro de Usuario | Solicita registrar una identidad de acceso sin presumir facultad, Persona obligatoria, asignación inicial resuelta o autenticación posterior. | N03 — Identificar solicitud y contexto administrativo |
| N03 | Sistema · Action | Identificar solicitud y contexto administrativo | Identifica actuación, actor y alcance inicial para comprobar facultad específica de registro sin presumirla por nombre administrativo o facultad de asignar Roles a Usuarios existentes. | N04 — ¿Está autorizado el registro en su alcance? |
| N04 | Sistema · Decision Node | ¿Está autorizado el registro en su alcance? | Comprueba facultad específica para el registro y su garantía inicial; ausencia, indeterminación o regla esencial desconocida impide continuar. | [sí] N05 — Precisar identidad y condiciones de registro; [no] N30 — Reunir impedimentos previos de registro |
| N05 | Gestor · Action | Precisar identidad y condiciones de registro | Precisa identidad pretendida, necesidad, contexto, Persona existente opcional y condiciones pertinentes, sin imponer email, username, credenciales o vínculo Persona universales. | N06 — Recuperar identidades, vínculos y reglas pertinentes |
| N06 | Sistema · Action | Recuperar identidades, vínculos y reglas pertinentes | Recupera contexto permitido de identidades, Persona propuesta y vínculos, reglas, condiciones e histórico pertinentes sin revelar información ajena o reparar antecedentes. | N07 — ¿Es suficiente el contexto de registro? |
| N07 | Sistema · Decision Node | ¿Es suficiente el contexto de registro? | Comprueba información esencial de identidad, facultad, vínculo opcional, configuración aplicable y condiciones necesarias del alta, distinguiendo ausencia admitida de desconocimiento esencial. | [sí] N08 — Contrastar identidad y Persona opcional; [no] N30 — Reunir impedimentos previos de registro |
| N08 | Sistema · Action | Contrastar identidad y Persona opcional | Contrasta identidad Usuario y Persona existente si se propone, con asociación opcional singular en ambos extremos, sin crear Persona, fusionar cuentas o derivar funciones académicas. | N09 — ¿Son admisibles la identidad y el vínculo propuestos? |
| N09 | Sistema · Decision Node | ¿Son admisibles la identidad y el vínculo propuestos? | Comprueba correspondencia inequívoca y límites de identidad y Persona opcional sin imponer Persona obligatoria ni admitir duplicidad o sustitución silenciosa de vínculos. | [no] N30 — Reunir impedimentos previos de registro; [sí] N10 — Resolver Configuracion y Rol por defecto aplicables |
| N10 | Sistema · Action | Resolver Configuracion y Rol por defecto aplicables | Resuelve contexto, Configuracion efectiva y procedencia del Rol por defecto existente y apto; referencia configurada no acredita UsuarioRol efectivo ni capacidades directas. | N11 — ¿Está sustentado el Rol por defecto aplicable? |
| N11 | Sistema · Decision Node | ¿Está sustentado el Rol por defecto aplicable? | Comprueba referencia, aptitud para acceso previsto y condiciones aplicables; ausencia, ambigüedad o desconocimiento esencial impide sin inventar Rol, Permisos o alcance global. | [sí] N12 — Valorar registro y garantía inicial conjunta; [no] N30 — Reunir impedimentos previos de registro |
| N12 | Sistema · Action | Valorar registro y garantía inicial conjunta | Valora identidad, vínculo opcional, reglas, condiciones, facultad y asignación inicial efectiva del Rol por defecto con Estado activo, ámbito y vigencia aplicables, sin cambiar Configuracion o conceder otros Roles para compensar. | N13 — ¿Es admisible el conjunto de registro propuesto? |
| N13 | Sistema · Decision Node | ¿Es admisible el conjunto de registro propuesto? | Comprueba que puede conservarse el registro con garantía inicial exigible o reconocerse equivalente completo; no admite una fase funcional estable de Usuario creado sin Rol. | [sí] N14 — ¿Existe un registro equivalente completo conservado?; [no] N30 — Reunir impedimentos previos de registro |
| N14 | Sistema · Decision Node | ¿Existe un registro equivalente completo conservado? | Comprueba misma identidad y condiciones pretendidas, vínculo pertinente, asignación inicial efectiva e histórico exigibles; nombre, email coincidente o UsuarioRol aislado no bastan. | [sí] N15 — Conservar reconocimiento de registro equivalente; [no] N16 — Presentar registro y asignación inicial propuestos |
| N15 | Sistema · Action | Conservar reconocimiento de registro equivalente | Conserva reconocimiento de equivalente completo sin duplicar Usuario, reiniciar credenciales, activar la cuenta, conceder Roles o reparar antecedentes silenciosamente. | N24 — Reunir registro nuevo o equivalente |
| N16 | Sistema · Action | Presentar registro y asignación inicial propuestos | Presenta identidad, Persona opcional, contexto, Rol por defecto, UsuarioRol inicial, condiciones, efectos y límites para confirmación expresa de nueva alta. | N17 — Confirmar o no confirmar el registro propuesto |
| N17 | Gestor · Action | Confirmar o no confirmar el registro propuesto | Expresa confirmación o no confirmación del conjunto presentado sin subsanar facultad, regla o garantía ausentes ni aceptar cambios esenciales silenciosos. | N18 — ¿Confirma el registro propuesto? |
| N18 | Gestor · Decision Node | ¿Confirma el registro propuesto? | Distingue confirmación expresa de no confirmación voluntaria previa a registrar, sin representar fallo o reversión de hechos conservados. | [sí] N19 — Revalidar identidad, Configuracion y garantía inicial; [no] N28 — Conservar decisión de no registrar |
| N19 | Sistema · Action | Revalidar identidad, Configuracion y garantía inicial | Revalida facultad, fuentes y contexto, identidad y vínculos, Configuracion efectiva, Rol por defecto y aptitud, condiciones, equivalencia y propuesta inmediatamente antes de actuar, sin sobrescribir cambios intervenidos. | N20 — ¿Conserva validez el conjunto confirmado? |
| N20 | Sistema · Decision Node | ¿Conserva validez el conjunto confirmado? | Comprueba continuidad del conjunto; cambio esencial, equivalente surgido, conflicto o indeterminación impide propuesta anterior sin adaptarla silenciosamente. | [sí] N21 — Registrar Usuario con su asignación por defecto; [no] N30 — Reunir impedimentos previos de registro |
| N21 | Sistema · Action | Registrar Usuario con su asignación por defecto | Conserva el registro nuevo de Usuario con Persona opcional y UsuarioRol inicial efectivo del Rol por defecto, activo y aplicable, como resultado conjunto sin fase funcional estable de Usuario sin Rol ni orden técnico de escrituras impuesto. | N22 — Conservar fundamento y responsabilidad del alta |
| N22 | Sistema · Action | Conservar fundamento y responsabilidad del alta | Conserva identidad, contexto, vínculo pertinente, referencia configurada aplicada y procedencia, UsuarioRol inicial, condiciones, Fechas, origen y actor real, sin confundir intento con conservación completa. | N23 — Preservar histórico del registro y asignación inicial |
| N23 | Sistema · Action | Preservar histórico del registro y asignación inicial | Preserva interpretación histórica del registro y asignación inicial sin reconstruirla desde Configuracion o Roles actuales; Auditoria complementa sin sustituir el histórico funcional. | N24 — Reunir registro nuevo o equivalente |
| N24 | Sistema · Merge Node | Reunir registro nuevo o equivalente | Reúne registro nuevo con garantía e histórico o reconocimiento equivalente completo como alternativas sin concurrencia antes de comprobar conservación exigible. | N25 — ¿Está conservado el conjunto exigible del alta? |
| N25 | Sistema · Decision Node | ¿Está conservado el conjunto exigible del alta? | Comprueba identidad, Persona opcional pertinente, asignación inicial efectiva y aplicable, condiciones, origen, actor e histórico exigibles, diferenciando completitud de parcialidad, fallo o indeterminación. | [sí] N26 — Comunicar registro y garantía inicial conservados; [no] N27 — Comunicar hechos conocidos y límites del registro |
| N26 | Sistema · Action | Comunicar registro y garantía inicial conservados | Comunica alta nueva o equivalente completo y alcance conservados sin afirmar autenticación, apertura de sesión, habilitación o autorización universal. | N33 — Fin |
| N27 | Sistema · Action | Comunicar hechos conocidos y límites del registro | Comunica hechos conocidos y límites sin éxito ficticio, ausencia absoluta de efectos o reversión automática; un Usuario sin Rol no se acepta como estado final funcional válido ni alta completa. | N33 — Fin |
| N28 | Sistema · Action | Conservar decisión de no registrar | Conserva no confirmación y trazabilidad permitidas sin registrar Usuario o asignación inicial por esta propuesta. | N29 — Comunicar registro no confirmado |
| N29 | Sistema · Action | Comunicar registro no confirmado | Comunica que la propuesta no se aplicó por no confirmación voluntaria previa, distinguiéndola de impedimento, fallo o reversión posterior. | N33 — Fin |
| N30 | Sistema · Merge Node | Reunir impedimentos previos de registro | Reúne falta de facultad, contexto insuficiente, identidad o vínculo inadmisibles, Rol por defecto no sustentado, conjunto inadmisible o pérdida de continuidad como alternativas previas. | N31 — Conservar motivo de registro impedido |
| N31 | Sistema · Action | Conservar motivo de registro impedido | Conserva motivo y trazabilidad permitidos sin crear cuentas, Personas, Roles o Permisos, modificar Configuracion o reparar antecedentes para eludir el impedimento. | N32 — Comunicar registro impedido |
| N32 | Sistema · Action | Comunicar registro impedido | Comunica impedimento y límites permitidos sin revelar datos ajenos o atribuir alta y asignación que no se hayan conservado. | N33 — Fin |
| N33 | Sistema · Activity Final Node | Fin | Finaliza con alta nueva o equivalente completo, límites, no confirmación o impedimento, sin aceptar un Usuario sin Rol como resultado funcional válido ni asegurar acceso universal. | Sin salida |

## 3. Decisiones, convergencias y fronteras

33 nodos, 20 Actions, nueve Decision Nodes, dos Merge, un Initial y un Activity Final; dos particiones, 41 flujos y 18 guardas. Gestor contiene Inicio/solicitud/precisión/confirmación/decisión (1/2/5/17/18); Sistema restantes. Actions una entrada/salida, decisiones una entrada/dos salidas sí/no, Merge múltiples alternativas/una salida. Inicio sin entrada, Fin cuatro entradas y sin salida. Sólo decisiones llevan guardas.

Identidad/vínculo 8/9, configuración/Rol 10/11 y valoración conjunta 12/13 antes de equivalente 14. Equivalente 14 [sí] → 15 → Merge 24 sin registrar 21. Alta nueva 14 [no] → 16 → 17/18 → revalidación 19/20 → registro conjunto 21 → conservación 22 → histórico 23 → Merge 24 → completitud 25. Comunicación completa 26 o límites 27; no confirmación 18 [no] → 28 → 29. Seis impedimentos desde 4/7/9/11/13/20 → Merge 30 → 31/32. Comunicaciones 26/27/29/32 → Fin 33. Once caminos estructurales, todos los nodos alcanzables con continuación a Fin. Sin Fork/Join, bucle, espera o interrupción.

Registrar Usuario con UsuarioRol inicial es resultado funcional conjunto, no escritura física atómica ni fase estable previa de Usuario sin Rol. Falta de garantía no permite comunicar alta completa o aceptar Usuario sin Rol como estado final válido; límites conserva hechos conocidos, no rollback supuesto. Persona opcional según dominio; Configuracion identifica Rol, no concede capacidades. DS-019 detalla colaboración sin sustituir este flujo.

## 4. Estado y comprobación para construcción

**Primera consolidación 2026-10-19:** CU-074, DA-073, DS-019 y guías DA/DS **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada, cierres materiales y revisión formal/global. CU: 45 criterios conformes y tres no aplicables de 48; DA: 40 conformes y tres no aplicables de 43; DS: 44 conformes y uno no aplicable de 45. Guía CU **0.1 — En elaboración**, revisada documentalmente y pendiente de materialización/contraste temáticos futuros (§26.234).

## 5. Revisión visual y cierre material

**Antecedente de versión anterior:** los estados, matrices y cierres históricos conservados en esta sección y las siguientes se interpretan según el último apartado de corrección por §26.434; no acreditan todavía el cambio material a Gestor.

**Cierre material 2026-10-19:** DA-073 — Registrar un Usuario, imagen y fav(10).xmi conformes: 33 nodos, dos particiones, 41 Control Flows y 18 guardas. Nombres, tipos, Documentation, pertenencias, extremos y guardas coinciden con fuente y guía. Sin correcciones materiales pendientes. CU-074, DA-073 y guías mantienen 0.1 En elaboración; DS-019 pendiente de construcción/contraste independiente; revisión formal/global y fase En revisión guardada antes de primera consolidación pendientes (§26.231).

**Entrega:** DA-073 — Registrar un Usuario.jpg y fav(10).xmi, recibidos el 2026-10-19. Imagen abierta y revisada independientemente pese al aviso inicial de ruta ausente. Adjuntos conservados sin modificación; sufijo automático no es error documental. Conformidad limitada a DA-073, no a DS-019 u otros diagramas contenidos en la exportación.

**Contraste completo:** 33 nodos (20 Actions, nueve Decision Nodes, dos Merge, un Initial Node y un Activity Final Node), dos particiones, 41 Control Flows en modelo y representación y 18 guardas sí/no. Nombres, tipos, pertenencias, extremos y guardas conformes a tabla canónica. Documentation del diagrama, dos particiones y 33 nodos coincide con la fuente y la guía. Sin flujos omitidos, adicionales o con nombre. Propiedades, Documentation local y conexiones de los 33 pasos de la guía conservan la definición comprobada.

**Orden y recorridos:** facultad y contexto antes de identidad y vínculo opcional con Persona; resolución de Configuracion/Rol por defecto y valoración de garantía conjunta antes de equivalente. Registro equivalente completo conduce a reconocimiento y Merge sin aplicar alta nueva. Propuesta presentada y confirmada antes de revalidación y registro conjunto. Fundamento/responsabilidad e histórico antes de comprobar completitud; comunicación completa o límites diferenciados. No confirmación conserva decisión y comunica sin registrar. Seis impedimentos previos confluyen antes de motivo/comunicación; cuatro comunicaciones alcanzan Fin mediante flujos explícitos sin nombre ni guarda.

Cada Action una entrada/salida; decisiones una entrada y dos salidas guardadas; Merge de alternativas sin sincronización. Inicio sin entrada, Fin cuatro entradas y sin salida. Grafo coincide con el canónico: once caminos comprobados, todos los nodos alcanzables con continuación a Fin, sin Fork/Join, bucle, espera o interrupción.

**Garantía y fronteras:** Persona opcional, sin crearla automáticamente o fusionar identidades. Configuracion identifica el Rol por defecto existente y apto, sin conceder capacidades directamente. El registro nuevo conserva Usuario y UsuarioRol inicial activo/aplicable como conjunto funcional, sin fase estable de Usuario sin Rol ni orden técnico de escrituras impuesto. Referencia configurada o intento no bastan. Falta de conservación esencial conduce a hechos/límites, sin alta completa, aceptación de Usuario sin Rol como estado final válido, ausencia absoluta de efectos o rollback supuestos. No modificar configuración/catálogos u otras asignaciones para compensar. Histórico independiente de Auditoria; registro no acredita autenticación, apertura de sesión, habilitación o acceso universal.

**Revisión visual independiente:** nombres completos y legibles, 18 guardas visibles, particiones delimitadas y cruces diferenciados de convergencias mediante saltos/trazado. Se siguen identidad/Persona opcional, configuración/aptitud, garantía, equivalente, confirmación/revalidación, impedimentos, no confirmación y cuatro finales sin recortes ni ambigüedades relevantes. Confirmación y su decisión en Administrador del Sistema; restantes responsabilidades en particiones previstas. Sin ajustes gráficos pendientes. XMI complementa y no sustituye esta inspección visual.

**Estado:** contraste material de DA-073 cerrado sin diferencias. CU-074, DA-073, DS-019 y guías mantienen 0.1 En elaboración. Siguiente trabajo material: construir DS-019 con su guía y contrastar su imagen/XMI independientemente; el presente cierre no lo acredita. Después revisión formal/global y fase En revisión guardada antes de primera consolidación. No se requieren nuevos adjuntos de DA-073 mientras no cambie su modelo. Futura materialización temática CU, cierres anteriores, RF-000/DOM-002 En revisión y pausa DC-031 independientes.


**Fase de revisión formal 2026-10-19:** 0.1 — En revisión. Cierres materiales DA-073 §26.231 y DS-019 §26.233 conservados; se comprueba globalmente la unidad con fuentes vigentes antes de decidir primera consolidación, conforme a ARQ-000 §21.18.


## 6. Revisión formal y global y primera consolidación

**Primera consolidación 2026-10-19:** CU-074, DA-073, DS-019 y guías DA/DS **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada, cierres materiales y revisión formal/global. CU: 45 criterios conformes y tres no aplicables de 48; DA: 40 conformes y tres no aplicables de 43; DS: 44 conformes y uno no aplicable de 45. Guía CU **0.1 — En elaboración**, revisada documentalmente y pendiente de materialización/contraste temáticos futuros (§26.234).

**Fase y normas:** fuentes CU/DA/DS y guías DA/DS guardadas como 0.1 En revisión antes de completar comprobaciones y decidir primera consolidación 1.0. Aplicados CU-000 §25, DA-000 §19, DS-000 §§5/6.1/7.2.2/13.11/17, ARQ-000 §21.18, NOM-001 §14.4, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. Cierres materiales §26.231/26.233 no sustituyen revisión global. Notas anteriores conservadas como antecedentes y sustituidas operativamente por este cierre.

**Fuentes activas y objetivo:** DOM-001 Usuario/Persona/UsuarioRol/Configuracion, DOM-003 §§12.1–12.3/12.7/12.9 y DC-001 §§7.1–7.3/8.1 sustentan identidad de acceso distinta de Persona opcional y asignaciones. RF-SEG-001/RN-SEG-002 y PRC-016 §8.17 exigen Rol por defecto efectivo al crear Usuario; este CU concreta procedimiento administrativo sin atribuir a esas fuentes un registro íntegro ya definido. Actor administrativo atribuido expresamente por CU-000 §9.5 bis bajo facultad específica. CU-066 a CU-073 actúan sobre sujetos existentes y no duplican alta inicial.

**Persona e identidad:** Persona 0..1 — 0..1 Usuario, Usuario 1 — 1..* UsuarioRol y Rol 1 — 0..* UsuarioRol; UsuarioRol clase ordinaria con asociaciones. Persona no es precondición universal ni Actor secundario sin interacción. Si se propone, debe existir e identificarse/admitirse, respetando vínculos sin crear, fusionar o desvincular silenciosamente. No derivar Alumno/Instructor, Rol o autorización de identidad personal. Información esencial de identidad, legitimidad o alcance desconocida impide propuesta, sin email/username universales, políticas globales o campos técnicos inventados.

**Configuracion y garantía:** RF-CFG-001/002, RN-CFG-001/002/007 y DOM-003 §§12.1–12.3 distinguen asignación de Configuracion y resolución por valor: específica explícita o general 1 como fallback de ausencia cuando corresponda a Empresa. No inventar pertenencia global o relación directa Usuario–Empresa. Contexto, referencia, Rol existente y aptitud deben estar sustentados; nombre, cantidad de Permisos o mera referencia no acreditan UsuarioRol efectivo. No catálogo obligatorio de capacidades, Rol nuevo o configuración alterada para compensar.

Alta completa exige Usuario y UsuarioRol inicial efectivo del Rol por defecto con Estado activo, ámbito/vigencia/efecto aplicables e histórico exigibles. No fase funcional estable de Usuario creado sin Rol ni asignación diferida al Administrador. Registro conjunto expresa obligación funcional sin imponer orden físico de escrituras, transacción, atomicidad técnica o rollback. Parcialidad/fallo/indeterminación conserva hechos/límites sin éxito ficticio, ausencia absoluta de efectos, reversión supuesta o aceptación de Usuario sin Rol como estado final válido. Actor administrativo y origen automático de aplicación inicial diferenciados, sin actor ficticio. Concesiones posteriores mantienen CU-066 y sus facultades.

**Equivalente, propuesta y continuidad:** mismo Usuario y condiciones pretendidas, Persona pertinente, asignación inicial efectiva e histórico realmente conservados para reconocer equivalente completo. Nombre/email, otro Usuario de una Persona o UsuarioRol aislado no basta. No duplicar cuentas, activar, dar Roles, resetear credenciales o reparar antecedentes para fabricar equivalente; mantenimiento separado. Presentar identidad/vínculo opcional, contexto, Rol/asignación, condiciones/efecto y límites antes de confirmación expresa de alta nueva. No confirmación no aplica. Revalidar facultad, fuentes/contexto, identidad/vínculos, configuración/Rol y condiciones/equivalencia inmediatamente antes de actuar. Cambio esencial, conflicto, equivalente surgido o desconocimiento esencial impide propuesta anterior; otra exige valoración/confirmación propias. Confirmación no suple reglas o facultades ausentes.

**Acceso, temporalidad e histórico:** alta no autentica, abre sesión o habilita funcionalidad por sí sola. Autorización sigue UsuarioRol → Rol → PermisoRol → Permiso y condiciones; RF-SEG-003/CU-001 y CU-003/004/005 mantienen objetivos propios. No se inventan secretos por defecto, mecanismos/canales de acreditación, invitación, algoritmos o entrega de credenciales; una condición indispensable desconocida impide. Aclarada editorialmente la frase de CU §2 sobre acceso para expresar sin ambigüedad que el registro no abre sesión ni concede acceso irrestricto, sin cambio de campos UML.

RF-SEG-002/RN-SEG-005 y RN-AUD-001/002/003/004 conservan fundamento configurado aplicado, procedencia, identidad/vínculo, asignación, condiciones, Fechas, origen, actor y resultado sin reconstruir pasado desde valores actuales. Auditoria complementa y no sustituye histórico. RF-CAL-001/006 y RN-CAL-001/002 distinguen Fecha funcional de marca técnica con naturaleza/precisión, multiplicidad e histórico; Estado de Usuario distinto de UsuarioRol, vigencia y efecto. Tipo sólo cuando proceda por RF-CFG-005/RN-CFG-009, sin ramas fijas o unicidad general por Tipo. Comunicación posterior fallida no borra alta válida. RF-000/DOM-002 siguen 0.9 En revisión.

**Histórico y procedencia:** H2, inventario y Relaciones_Unificadas.md, Clases 33 Persona, 36 Rol, 46 Usuario §§9.1–9.6 y 47 UsuarioRol §§10.1–10.6. Histórico de Usuario contiene Persona obligatoria y validación pendiente de opcionalidad; prevalecen fuentes activas con asociación opcional. No importar email/username universales, restricciones/índices/tablas, ramas Tipo fijas, unicidad técnica por pareja o asignador nulo como dispensa. IFH/IFAR conserva procedencia sin nueva fuente externa ni cambios; IFNT/IFFT no autoriza inventar política de cuentas. Unidad comprensible desde fuentes activas sin consulta histórica obligatoria.

**DA y DS:** DA-073 conserva 33 nodos, dos particiones, 41 flujos, nueve decisiones, dos Merge y 18 guardas. Once recorridos comprobados, todos los nodos alcanzables con continuación a Fin: registro sólo tras facultad, identidad/vínculo, configuración/Rol, admisibilidad, presentación, confirmación/revalidación. Equivalente/no confirmación/impedimento no registran. Fundamento e histórico antes de completitud; cuatro comunicaciones finales. Sin concurrencia, bucle o interrupción. Fuente y guía coinciden en propiedades, Documentation y conexiones locales. Imagen y fav(10).xmi conformes en §26.231, DA §5.

DS-019 conserva cinco participantes, 40 mensajes (17 síncronos y 23 replies), cinco alt y 11 guardas. Siete recorridos con replies anidados y una respuesta terminal por ejecución. Coordinación, resolución de Configuracion, registro/asignación inicial e histórico son responsabilidades conceptuales; no clases técnicas o instancia Usuario creada gráficamente. Lifelines contextuales independientes por DS-000 §7.2.2, Actor canónico reutilizado. Registro tras confirmación/revalidación, histórico y comprobación conjunta antes de respuesta completa. Operandos y ambos eventos de cada mensaje conformes; extremos 16/17 corregidos y contrastados con imagen y fav(20261019-115446).xmi en §26.233, DS §9. Activaciones automáticas compatibles aceptadas sin cantidad fija o semántica técnica inferida.

El XMI no ofrece bloque separado de Documentation de Interaction ni enlace técnico explícito independiente a llamada de reply; límites conservados sin defecto ficticio o acreditación no exportada. Correspondencia conceptual de replies contrastada por tipos/orden/extremos/operandos y árbol canónico. Revisión visual independiente de DA y DS, sin extenderla al resto de sus XMI. No cambia nombre, Documentation exacta, tipo, extremo, guarda o anidamiento; no se requieren nuevas exportaciones por esta revisión documental.

**Guías y revisión global:** guías locales subordinadas según NOM-004 con Documentation exacta y propiedades junto a cada elemento. Guía DA con 33 pasos/41 conexiones; guía DS con participantes, mapa previo completo, padres/operandos/posiciones y 40 pasos con llamadas de replies. Guía CU con Actor, Use Case y Association coincidentes, revisión documental completada; materialización/contraste de futura vista temática pendientes sin acreditarlos por DA/DS. Sin UCD individual aislado o include/extend por compartir garantía. No nuevos paquetes/clases técnicos.

Comprobados propósito, alcance, estructura, coherencia interna/transversal, fuentes, referencias, dependencias, rutas/enlaces, términos, ejemplos, pendientes, cabeceras, fechas, estados/versiones y trazabilidad según ARQ-000 §21.18. Matrices literales con evidencia en CU-074 §12, DA-073 §6 y DS-019 §10. Índices e inventario actualizados. Cierres anteriores, futura vista CU, restantes objetivos y pausa DC-031 independientes; no se inicia implementación técnica, atributos, métodos o datos.

| Nº | Criterio literal | Resultado | Evidencia |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | CU §7: identidad/vínculo, configuración, garantía conjunta y alternativas justifican el flujo. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 identifica y enlaza CU-074 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | Cabecera y CU §7: DOM, RF/RN, PRC-016 §8.17, DC-001 y normas identificados. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | CU §7: H2 apoyo; opcionalidad activa de Persona prevalece sobre contradicción histórica. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | §§1–3: nivel conceptual sin diseño técnico; RF-000/DOM-002 En revisión no se presentan como consolidados. |
| 7 | las actividades tienen un significado claro; | Conforme | §2: nombres humanos y Documentation exacta de 33 nodos. |
| 8 | la granularidad resulta coherente; | Conforme | §§1–3: un registro conjunto sin crear Persona, catálogos o macrogestión de seguridad. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | §2: 20 Actions con significado y Documentation exactos. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía §2: Documentation incorporada junto a cada paso de creación. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | §2: nueve decisiones de facultad, suficiencia, identidad/vínculo, Rol configurado, admisibilidad, equivalente, confirmación, continuidad y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU §§2/7: RF-SEG-001/RN-SEG-002, DOM-003/DC-001 y PRC-016 §8.17 justifican garantía y condiciones. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | §2: 18 guardas sí/no; desconocimiento esencial no acredita conformidad. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | N01–N33 auxiliares fuera de nombres/Documentation; etiquetas funcionales legibles. |
| 15 | las alternativas relevantes están representadas; | Conforme | Equivalente, no confirmación, impedimentos y límites diferenciados; Persona no propuesta no es fallo universal. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | §3: dos Merge para registro nuevo/equivalente e impedimentos previos, como alternativas. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | No concurrencia definida; sin Fork/Join. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | §3: Merge no sincroniza ni crea varias entradas en Actions. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | Registro conjunto no impone concurrencia, atomicidad física o transacción. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | §§1/3: Administrador contiene Inicio/solicitud/precisión/confirmación/decisión; Sistema restantes. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | §1: particiones funcionales sin clases o componentes implícitos. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Guía CU reutiliza Actor; particiones no crean duplicados por Persona o Rol. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | CU §7: sin Actor por Persona no interactiva, servicio, proveedor o aprobador inventado. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Seis impedimentos previos confluyen antes de motivo/comunicación; límites tras intento separados. |
| 25 | las cancelaciones se diferencian de los fallos; | Conforme | No confirmación voluntaria termina sin registrar, distinta de fallo, impedimento o reversión. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | Sin interrupción definida; Fin termina ordinariamente cuatro resultados. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Cuatro comunicaciones finales coherentes con recorrido y conjunto conservado. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Completitud tras registro/histórico; intento o referencia configurada no equivalen a alta completa. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | CU §§2/6: Usuario y UsuarioRol efectivo distintos de propuesta, intento, Estado e histórico; sin fase estable de Usuario sin Rol. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Límites no revierten hechos; Auditoria no sustituye histórico; comunicación fallida no borra alta válida. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | CU §2: sin orden físico, rollback, bloqueo, cola o almacenamiento impuestos. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | CU §7: RF/RN, dominio, configuración, PRC-016, DC-001 y DS-019 trazables según alcance. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | Guía §2: 33 pasos con tipo/nombre/partición/Documentation y 41 conexiones con extremos/guardas locales. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Guía §1: bloques 1–14, 15–25 y 26–33, conexiones con ambos extremos disponibles. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | §5: imagen revisada independientemente, nombres completos, 18 guardas y cruces/convergencias claros. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | Sin notas UML; comportamiento estructuralmente representado. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | §5: fav(10).xmi confirma 33 nodos, 41 flujos, 18 guardas, propiedades y Documentation. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | §5: inspección visual independiente complementada por XMI. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente §2, guía §2 e imagen/XMI materialmente conformes. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | §5 e inventario §26.231 identifican entregas, evidencia y cierre propios de DA-073. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | §3 aclara identidad opcional, configuración, garantía, equivalente, confirmación/revalidación y conjunto. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-073 y ruta 01-seguridad-y-acceso estables conforme a NOM-001. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario §26.234 reflejan DA-073 y guía DA 1.0 Consolidados. |

## 7. Corrección de Actor a Gestor

**Corrección funcional 2026-10-27 (§26.434), por indicación expresa del responsable del proyecto:** el Actor de **Registrar un Usuario (CU-074)** es **Gestor**, bajo facultad específica de registro. Las ocho actuaciones de asignación, baja, modificación de condiciones y reactivación de Roles/Permisos (CU-066–073) conservan **Administrador del Sistema**. Registrar Usuario no concede al Gestor facultad para administrar esas asignaciones.

Se mantiene la asignación inicial automática y efectiva del Rol por defecto resuelto desde Configuracion como parte del resultado conjunto del alta; no selección discrecional de otro Rol ni alta completa sin Rol. Persona sigue opcional; su alta complementaria CU-075 también requiere la facultad específica correspondiente del Gestor. Una facultad no se presupone por disponer de la otra. No autorregistro o cambio de política de autenticación, sesiones, Roles o Permisos.

La corrección se propaga por impacto real a CU-074, DA-073, DS-019 y sus guías, además de la guía temática e índices. Los documentos previamente Consolidados mantienen estado, con incremento menor compatible; no nueva primera consolidación. Las guías CU-074 y temática permanecen 0.1 En elaboración. Los cierres y matrices antiguos se conservan como antecedentes de la versión anterior, no como evidencia de la nueva atribución. **Pendiente contraste material del cambio de Actor/partición/participante con imágenes actualizadas de DA-073/DS-019 y XMI; no se afirma cerrado por editar documentos.**

**Cambio en Visual Paradigm — DA-073:** renombrar la partición contextual Administrador del Sistema a **Gestor** y cambiar su Documentation por:

> Representa al Gestor que solicita, precisa y confirma o no confirma el registro de Usuario bajo facultad específica para la identidad, contexto y garantía inicial propuestos.

Conservar 33 nodos, 41 Control Flows, 18 guardas, dos particiones y pertenencias: N01/N02/N05/N17/N18 siguen en la misma partición, ahora Gestor. No cambiar nombres/Documentation de nodos, extremos o guardas, salvo la atribución contextual de la partición. No renombrar el Actor compartido Administrador del Sistema ni conectar Actor a partición.

**Versión/estado vigentes: 1.1 — Consolidado.

## 8. Contraste material del cambio de Actor y vistas

**Contraste material 2026-10-28 (§26.435):** inspeccionadas las cuatro imágenes y fav(2).xmi. Resultado separado por alcance:

| Alcance | Dictamen |
| --- | --- |
| Registro de Usuarios y asignaciones de Rol | Conforme: cinco Use Cases/cinco Association, Gestor sólo con Registrar un Usuario y Administrador del Sistema con los otros cuatro objetivos. |
| Asignaciones de Permiso a Rol | Conforme: cuatro Use Cases/cuatro Association con Administrador del Sistema. |
| DA-073 — cambio a Gestor | Conforme: partición Gestor y Documentation actualizada, 33 nodos, dos particiones, 41 flujos y 18 guardas sin diferencias. |
| DS-019 — Actor, textos y mensajes | Conforme: Gestor canónico reutilizado, cinco participantes, 40 mensajes, 17 síncronos/23 replies, cinco alt/11 operandos, nombres, Documentation, extremos, tipos y numeración coincidentes. |
| DS-019 — pertenencia de mensajes a operandos | Pendiente: los 37 mensajes E04–E40 tienen sus 74 eventos de envío/recepción al nivel principal de la Interaction, fuera de los operandos requeridos. E01–E03 sí corresponden al nivel principal. |

**Cierre material de vistas y DA:** las dos vistas UCD tienen nombres, Documentation de diagramas/Actores/Sistema/casos/asociaciones, extremos gráficos/semánticos, pertenencia y unicidad conformes. Dos identidades Actor con tres apariciones, nueve casos/nueve asociaciones, Sistema compartido. Modelo global: tres Actores, 45 Use Cases y 46 Association Actor–Use Case; las 172 Association totales incluyen relaciones de clases. Identidades/nombres y extremos anteriores conservados en el alcance UCD comprobado. DA-073 conserva nodos, tipos, nombres, Documentation, pertenencias, conexiones y guardas; Gestor ocupa la partición antes administrativa y los mismos cinco nodos. Imágenes legibles, sin corrección gráfica esencial conocida.

**Incidencia única de DS-019:** los cinco fragmentos y sus 11 operandos conservan nombres, Documentation, guardas y anidación. Sin embargo, los eventos de los mensajes ya no son hijos de sus operandos: los 80 eventos del diagrama están al nivel principal, frente a 74 dentro de operandos y seis principales en la exportación anterior. La pertenencia semántica no coincide con su posición visual. Son 37 mensajes afectados, no 74 errores funcionales diferentes. El cambio a Gestor está bien aplicado; no hace falta renombrar otro Actor o rehacer los textos. Se conserva la flexibilidad de activaciones automáticas de Visual Paradigm.

**Acción:** reasociar los mensajes E04–E40 y ambos eventos de cada uno a sus operandos según jerarquía canónica; mantener E01–E03 en nivel principal. Usar el bloque de corrección de la guía DS-019 para la ruta completa de cada grupo. Guardar y exportar XMI actualizado. Si nombres/disposición no cambian, las imágenes actuales sirven y no es preciso repetirlas. No corregir manualmente el XMI aportado como si eso acreditara el modelo de Visual Paradigm.

**Estados:** guía conjunta y CU-074 siguen 0.1 En elaboración; fuentes CU-074 1.2, DA-073/DS-019 y guías DA/DS 1.1 conservan Consolidado sin democión. Se cierra el impacto material de DA-073 y las dos vistas, pero no la nueva realización material de DS-019 ni el conjunto de propagación §26.434. Revisión formal/global de la guía conjunta y guías CU posterior, con fase En revisión guardada antes de primera consolidación. Las ocho operaciones de Roles/Permisos mantienen Administrador del Sistema; Rol por defecto configurado y garantías de registro no cambian.

**Evidencias:** DA-073 — Registrar un Usuario(1).jpg, libfile_1115bc82d9288191ad7daeb7d618fe1b; DS-019 — Registrar un Usuario(2).jpg, libfile_a6473e413b0c819197982cc7784a1f0b; Registro de Usuarios y asignaciones de Rol.jpg, libfile_0d8585181c288191a949da84ba395f21; Asignaciones de Permiso a Rol.jpg, libfile_35dbebea14c481918d0dedc32aa2e224; fav(2).xmi, libfile_408f9161333c8191be403f5b57db5159. SHA-256 XMI: acc320139170b043e05761385138cadd4b9c4a65f954274b0305fa681396b9c2. Archivos recibidos conservados sin modificar. Sufijos automáticos de archivos sin significado de error documental.


## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
