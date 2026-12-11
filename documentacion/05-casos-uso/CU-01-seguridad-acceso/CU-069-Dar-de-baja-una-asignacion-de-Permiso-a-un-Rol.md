# CU-069 — Dar de baja una asignación de Permiso a un Rol

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-069 — Dar de baja una asignación de Permiso a un Rol |
| **Identificador** | CU-069 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Ángel Pastora Pereila |
| **Fecha de creación** | 2026-10-17 |
| **Última revisión** | 2026-10-17 |
| **Descripción** | Permite al Administrador del Sistema dar de baja una asignación concreta de Permiso a un Rol bajo facultad específica de retirada, con propuesta confirmada y revalidada, alcance e histórico conservados, sin eliminar el Permiso o atribuir pérdida universal de capacidades a los Usuarios. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · ARQ-000 · DOM-001 · DOM-002 · DOM-003 · RF-000 · PRC-016 · DC-001 · CU-066 · CU-067 · CU-068 · CU-069 · DA-068 |
| **Dependencias** | RF-SEG-001/002 · RN-SEG-001/002/003/004/005 · DOM-003 §§12.9–12.11 · PRC-016 §§3.6/4.5/8.27/8.44–8.49/9.15/14.9 · RF-CAL-001/006 · RN-CAL-001/002 · RN-AUD-001/002/003/004 · RF-CFG-005/RN-CFG-009 cuando Tipo proceda |
| **Palabras clave** | PermisoRol, baja, Rol, Permiso, facultad, ámbito, vigencia, histórico |

**Primera consolidación 2026-10-17:** CU-069, DA-068 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36). Guía CU **0.1 — En elaboración**, con revisión documental completada y materialización/contraste temáticos futuros pendientes. Sin nuevo DS (§26.211).

**Fase de revisión formal iniciada 2026-10-17:** 0.1 — En revisión. Se conserva el cierre material de §26.210 y se revisan propósito, alcance, semántica, fuentes, trazabilidad y normas conforme a ARQ-000 §21.18 antes de decidir la primera consolidación. Las notas fechadas anteriores conservan el estado de su fase.

---

## Índice

- [1. Objetivo y selección](#1-objetivo-y-selección)
- [2. Alcance y fronteras](#2-alcance-y-fronteras)
- [3. Disparador y precondiciones](#3-disparador-y-precondiciones)
- [4. Recorrido principal](#4-recorrido-principal)
- [5. Alternativas e impedimentos](#5-alternativas-e-impedimentos)
- [6. Postcondiciones e histórico](#6-postcondiciones-e-histórico)
- [7. Trazabilidad y representación UML](#7-trazabilidad-y-representación-uml)
- [8. Aceptación y estado](#8-aceptación-y-estado)
- [9. Contraste material de DA-068](#9-contraste-material-de-da-068)
- [10. Revisión formal y global y primera consolidación](#10-revisión-formal-y-global-y-primera-consolidación)

---

## 1. Objetivo y selección

Dar de baja una asignación concreta de Permiso a un Rol mediante PermisoRol, conservando su identidad y el histórico necesario para interpretar qué capacidad correspondía al Rol, en qué contexto y periodo y cuándo dejó de resultar válida. Una baja equivalente completa ya conservada se reconoce sin repetirla.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-01-seguridad-acceso |
| Actor principal | Administrador del Sistema bajo facultad específica de retirada para relación y alcance propuestos |
| Actores secundarios | Ninguno confirmado; Usuarios vinculados al Rol son sujetos potencialmente afectados sin interacción propia definida |
| Proceso principal | PRC-016 — Gestionar asignaciones de seguridad |
| Resultados | Baja nueva o equivalente y alcance conservados; límites; propuesta no confirmada; retirada impedida |

Selección en inventario §26.208 e inicio §26.209. PRC-016 §§3.6/4.5/8.27/9.15, RF-SEG-001/002 y RN-SEG-003/005 sustentan objetivo autónomo. Actor atribuido expresamente por este CU conforme a CU-000 §9.5 bis por actuación sensible sobre capacidades; PRC-016 identifica Usuario actor, no impone ese nombre de Actor UML.

## 2. Alcance y fronteras

Una propuesta manual sobre un PermisoRol existente e inequívoco, con Rol y Permiso existentes y condiciones interpretables. Identificar relación, sujetos, ámbito, Estado, vigencia, Fechas, efecto temporal y motivo cuando proceda; no seleccionar sólo por nombres o pareja técnica Rol–Permiso. Cada PermisoRol relaciona exactamente un Rol y un Permiso. Conservar identidad y relaciones de DC-001; sin relación directa Usuario–Permiso. No eliminar físicamente la asignación para representar baja, eliminar Rol/Permiso o cambiar su significado.

Comprobar facultad específica de retirada antes de consultar contexto no autorizado o actuar. Nombre administrativo, autenticación, posesión del Permiso o facultad de concederlo no prueban facultad de retirarlo. Actor, asignador previo y Usuarios afectados se distinguen. Si el actor utiliza el Rol, aplicar reglas responsables sin permiso/prohibición universal de autorretirada, jerarquía, último administrador, delegación o segundo aprobador inventados. Falta de regla, facultad o información esencial impide; confirmación no subsana esa carencia.

La baja deja de contribuir mediante la relación afectada en el alcance admitido. Otros PermisoRol y UsuarioRol conservan independencia según PRC-016 §8.49; otros Roles o asignaciones válidas pueden seguir sustentando capacidades coincidentes. No declarar que todos los Usuarios pierden toda capacidad o que el Permiso desaparece. Valorar efectos conocidos sobre el Rol compartido, sin limitarlos ficticiamente a un Usuario elegido ni imponer cálculo masivo no definido, retirada directa a cada Usuario o prueba de operaciones protegidas.

Si el Rol afectado es el Rol por defecto de Configuracion, valorar compatibilidad con la aptitud y acceso previsto para ese Rol conforme a RN-SEG-002 y reglas responsables. La existencia de UsuarioRol no prueba por sí sola esa aptitud; tampoco el número de Permisos. No se inventa un catálogo obligatorio, una obligación universal de al menos un Permiso por Rol, sustitución automática o facultad ilimitada. Retirar la última capacidad no se permite ni prohíbe universalmente por su número: depende de su significado y reglas aplicables. Falta de sustento esencial impide presentar la propuesta como admisible. No se copia la garantía de CU-067 ni se concede otra capacidad para suplir la retirada. No modificar Configuracion o UsuarioRol por este caso.

Baja equivalente exige misma relación, efecto, condiciones, contexto e histórico/trazabilidad exigibles efectivamente conservados. Relación histórica, futura, caducada o no aplicable por otro motivo no prueba baja equivalente. Reconocer equivalente completo sin repetir baja, cambiar Fechas o reparar antecedentes silenciosamente. Relación distinta o baja incompleta requiere mantenimiento responsable, no retirada ficticia, ampliación o reactivación dentro de este objetivo.

Presentar relación, efectos temporales, alcance y límites antes de confirmación expresa de una nueva baja. No confirmación termina sin aplicar. Revalidar sujetos, relación, reglas, condiciones, efecto, propuesta y facultad antes de actuar. Cambio esencial, equivalente surgido o indeterminación impide la propuesta anterior sin modificarla silenciosamente; otra propuesta requiere valoración y confirmación propias. Sin bucle, espera, bloqueo, transacción, rollback, cola o mecanismo técnico impuestos.

Estado, vigencia, Fecha, efecto e histórico son distintos. RF-CAL-001/006 y RN-CAL-001/002 exigen Fecha funcional con naturaleza y precisión adecuadas, diferenciada de marcas técnicas. No baja inmediata, agenda, retroactividad, extremos o zona horaria universales. Tipo sólo cuando proceda según RF-CFG-005/RN-CFG-009, sin ramas, niveles o catálogos históricos fijos. Rol y Permiso de seguridad no sustituyen funciones de Instructor, conductor u otras del dominio; etiquetas coincidentes no prueban identidad.

Conservar situación anterior/posterior, alcance, efecto, condiciones, Fechas, motivo cuando proceda, origen y actor real exigibles. RF-SEG-002/RN-SEG-005 y PRC-016 §§8.44–8.47/14.9 sustentan histórico independiente de Auditoria. No reconstruir autorización pasada desde Permisos actuales, borrar periodos válidos o modificar hechos académicos anteriores. Parcialidad, fallo o indeterminación esenciales sólo permiten afirmar hechos conocidos y límites, sin éxito ficticio, ausencia absoluta de efectos o reversión automática. Fallo posterior de comunicación no borra una baja válida.

Fuera alta/modificación/eliminación de Rol/Permiso, modificación/reactivación de PermisoRol, retirada masiva, concesión de capacidad sustituta, alta/baja UsuarioRol, alta de Usuario/asignación inicial por defecto, primer administrador, políticas generales de emergencia/delegación/aprobación, Configuracion, autenticación, credenciales, sesiones, autorización de cada operación, habilitación, comunicaciones automáticas, atributos, métodos, persistencia e implementación. CU-066/067 mantiene UsuarioRol y CU-068 su concesión de PermisoRol. Resto de PRC-016 y pausa de DC-031 independientes. Sin include/extend por contexto compartido o antecedencia temporal.

## 3. Disparador y precondiciones

Disparador: solicitud administrativa de que un PermisoRol concreto deje de contribuir a la autorización del Rol en condiciones admitidas. Contexto inicial identificable y referencias a relación/sujetos existentes; facultad, suficiencia, identidad y admisibilidad se comprueban durante el flujo, no se presumen resueltas por iniciar la solicitud. El Rol puede no tener Usuarios asignados sin impedir por sí solo valorar la retirada.

## 4. Recorrido principal

1. Administrador solicita la baja; Sistema identifica asignación y contexto y comprueba facultad específica de retirada.
2. Administrador precisa motivo pertinente, condiciones y efecto temporal. Sistema recupera relación, sujetos, reglas y antecedentes en alcance permitido y comprueba suficiencia e identidad.
3. Valora admisibilidad, alcance y efectos conocidos, incluida compatibilidad con reglas del Rol por defecto cuando corresponda.
4. Si existe baja equivalente completa, conserva su reconocimiento sin repetirla. Para nueva actuación, presenta propuesta y efectos conocidos con límites.
5. Administrador confirma o no confirma. No confirmación conserva decisión y comunica sin aplicar baja.
6. Tras confirmación, Sistema revalida propuesta, relación, reglas, condiciones y facultad actuales. Cambio esencial impide propuesta anterior.
7. Aplica la baja al PermisoRol confirmado y conserva efectos, condiciones, trazabilidad e histórico. Reúne baja nueva/equivalente, comprueba alcance conservado y comunica resultado o límites. Impedimentos previos conservan motivo y comunicación propios.

## 5. Alternativas e impedimentos

| Situación | Tratamiento |
| --- | --- |
| Facultad ausente/indeterminada o regla esencial desconocida | Impedir sin presumir potestad universal o facultad de retirada desde concesión |
| Contexto insuficiente o relación/sujetos ambiguos | No actuar ni fabricar identidades o reglas |
| Efecto temporal o compatibilidad del Rol sin sustento esencial | Impedir propuesta; no resolver por número de Permisos o capacidad sustituta inventada |
| Baja equivalente completa | Conservar reconocimiento sin repetir retirada ni alterar Fechas |
| Antecedente histórico/futuro o baja incompleta | No forzar equivalencia o reparación silenciosa |
| Propuesta no confirmada | Conservar decisión y comunicar sin aplicar baja |
| Cambio esencial, equivalente surgido o pérdida de facultad antes de aplicar | Impedir propuesta anterior; otra propuesta requiere valoración y confirmación propias |
| Conservación parcial/fallida/indeterminada tras intento | Comunicar hechos conocidos y límites sin completitud, ausencia absoluta de efectos o rollback automático |

No confirmación voluntaria previa se distingue de impedimento, fallo y reversión posterior. Otras asignaciones pueden mantener capacidad coincidente; no constituyen por sí solas fallo de esta baja.

## 6. Postcondiciones e histórico

Éxito: baja nueva o equivalente con relación, alcance, efecto, condiciones, Fechas, origen, actor e histórico/trazabilidad exigibles conservados; PermisoRol no contribuye fuera de condiciones admitidas. Rol, Permiso y otras asignaciones conservan identidad. No se concluye pérdida universal de capacidades, desactivación de Usuario o modificación de autenticación.

No confirmación o impedimento anterior no aplica la baja de esta propuesta. Tras intento con límites, sólo se afirman efectos conocidos; no ausencia absoluta de cambios. Histórico independiente de Auditoria y sin reconstrucción del pasado desde Estado actual. Fallo posterior de comunicación no deshace una baja válida.

## 7. Trazabilidad y representación UML

RF-SEG-001/002, RN-SEG-001/002/003/004/005, DOM-001 Rol/Permiso/PermisoRol y DOM-003 §§12.9–12.11; PRC-016 §§3.6/4.5/8.27/8.44–8.49/9.15/10.5/14.9; DC-001 §§7.4/7.5/8.1. RF-CAL-001/006 y RN-CAL-001/002 para temporalidad; RN-AUD-001/002/003/004 para histórico, auditabilidad y origen; RF-CFG-005/RN-CFG-009 contextual cuando Tipo proceda. RF-000/DOM-002 conservan 0.9 En revisión. Atribución administrativa expresa según CU-000 §9.5 bis.

Histórico H2: 03-INVENTARIO-CLASES.md y Relaciones_Unificadas.md, clases 31 — Permiso, 32 — PermisoRol §§5.1–5.4 y 36 — Rol §§9.1/9.2/9.4. Respaldo relacional de apoyo, no autoridad para baja activa; unicidad técnica, RESTRICT/SET NULL, FK/índices, ramas fijas o asignador nulo no se importan como reglas vigentes. DC-001 conserva clase ordinaria con asociaciones, sin imponer Association Class por denominación histórica. IFH/IFAR mantiene procedencia sin nueva fuente externa. El caso se comprende desde sus fuentes activas.

Actor **Administrador del Sistema**, Use Case **Dar de baja una asignación de Permiso a un Rol**, Association sin nombre. Códigos CU/DA son referencias documentales, fuera de nombre y Documentation funcionales. Actor canónico reutilizado; sin Actor por Rol, Permiso, Configuracion, Auditoria o Usuarios sin interacción propia. Sin include/extend/generalización confirmados.

**Documentation exacta del Use Case:**

> Permite al Administrador del Sistema dar de baja una asignación concreta de Permiso a un Rol bajo facultad específica de retirada, con propuesta confirmada y revalidada, alcance e histórico conservados, sin eliminar el Permiso o atribuir pérdida universal de capacidades a los Usuarios.

**Documentation exacta de la Association:**

> El Administrador del Sistema solicita y precisa la baja de una asignación de Permiso a un Rol, confirma o no confirma la propuesta y recibe el alcance conservado o sus límites bajo facultad específica de retirada.

DA-068 justificado por facultad, contexto/identidad, admisibilidad y equivalencia, propuesta confirmada/revalidada, baja e histórico con límites. DS evaluado según DS-000 §§5/6.1: la estructura funcional permite comprender el orden sin colaboración temporal adicional suficientemente definida que aporte valor ahora. No se descarta DS por ausencia de externo; reevaluar ante mensajes, integración o efectos coordinados concretos. No inventar servicio, proveedor o aprobador para justificarlo. Sin identificador DS reservado.

Futura vista temática de seguridad con Actor/Use Case/Association reutilizados, sin UCD individual aislado o modificación prematura de vista consolidada. Fuente CU en CU-01-seguridad-acceso y DA en 01-seguridad-y-acceso; guías por tipo conforme a NOM-004 sin nuevos paquetes/modelos UML.

## 8. Aceptación y estado

Comprobar identidad de PermisoRol, facultad específica de retirada, alcance/efectos y compatibilidad sustentados, equivalente completo sin retirada ficticia, nueva baja confirmada/revalidada e histórico exigible. Otras capacidades coincidentes, Rol por defecto, UsuarioRol y autenticación mantienen responsabilidades distintas.

**Primera consolidación 2026-10-17:** CU-069, DA-068 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36). Guía CU **0.1 — En elaboración**, con revisión documental completada y materialización/contraste temáticos futuros pendientes. Sin nuevo DS (§26.211).

## 9. Contraste material de DA-068

**Cierre material 2026-10-17:** DA-068 — Dar de baja una asignación de Permiso a un Rol, imagen y fav(3).xmi conformes: 31 nodos, dos particiones, 38 Control Flows y dieciséis guardas. Nombres, tipos, Documentation, pertenencias, extremos y guardas coinciden con fuente y guía. Sin correcciones materiales pendientes. CU-069, DA-068 y guías mantienen 0.1 En elaboración; pendientes revisión formal/global y fase En revisión guardada antes de primera consolidación (§26.210).

**Entrega contrastada:** DA-068 — Dar de baja una asignación de Permiso a un Rol.jpg y fav(3).xmi, recibidos el 2026-10-17. Imagen abierta y revisada independientemente pese al aviso inicial de ruta ausente. Sufijo automático del XMI no considerado error de nomenclatura. Adjuntos conservados sin modificación.

**Contraste documental y estructural:** 31 nodos —un Initial Node, diecinueve Actions, ocho Decision Nodes, dos Merge Nodes y un Activity Final Node—, dos particiones, 38 Control Flows tanto en modelo como en representación y dieciséis guardas sí/no. Nombres, tipos, pertenencia de los nodos, extremos de todos los flujos y guardas coinciden con la tabla canónica y la guía. Documentation del diagrama, las dos particiones y los 31 nodos conforme. Sin flujos omitidos, adicionales o con nombre.

Administrador del Sistema contiene Inicio, Solicitar baja de una asignación de Permiso a Rol, Precisar motivo, condiciones y efecto de retirada, Confirmar o no confirmar la retirada propuesta y ¿Confirma la retirada propuesta?; Sistema contiene los demás nodos. Guía comprobada en sus 31 pasos con Documentation exacta, tipos, particiones y las 38 conexiones. No se acredita materialización por semejanza con DA-067: se comprueba específicamente DA-068.

**Orden y recorridos:** facultad, suficiencia e identidad preceden a valoración. Baja equivalente completa conduce a Conservar trazabilidad de baja equivalente y Merge Reunir baja nueva o equivalente sin aplicar otra retirada. Nueva propuesta se presenta antes de confirmar y revalidar; sólo continuidad admisible alcanza Dar de baja el PermisoRol confirmado. Efectos, condiciones e histórico se conservan antes de reunir con la vía equivalente y comprobar alcance. No confirmación conserva decisión y comunica sin aplicar baja. Cinco impedimentos previos confluyen en Reunir impedimentos previos de retirada antes de conservar/comunicar motivo. Completitud, límites, no confirmación e impedimento alcanzan Fin con cuatro conexiones explícitas sin guarda. Sin Fork/Join, bucle, espera o interrupción definidos.

La baja afecta a una asignación concreta, no elimina el Permiso ni UsuarioRol y no prueba pérdida universal de capacidades. Valorar admisibilidad contempla la aptitud del Rol por defecto cuando corresponda conforme a reglas responsables, sin catálogo obligatorio, número universal de Permisos o sustitución automática. Conservación parcial o indeterminada conduce a hechos conocidos y límites, sin éxito ficticio o reversión supuesta. Histórico funcional independiente de Auditoria.

**Revisión visual independiente:** nombres íntegros y legibles, dieciséis guardas visibles y particiones delimitadas. Cruces diferenciados de convergencias por trazado y saltos; rama equivalente, confirmación/revalidación, cinco impedimentos, no confirmación y cuatro comunicaciones finales se siguen sin recortes ni ambigüedades relevantes. La imagen acredita legibilidad y el XMI campos y estructura; ninguno sustituye al otro. No se requieren ajustes gráficos.

**Estado:** contraste material de DA-068 cerrado. CU-069, DA-068 y guías conservan 0.1 En elaboración; revisión formal/global con fuentes vigentes y fase En revisión guardada pendientes antes de consolidar. No se requiere otra imagen o XMI de DA-068 mientras no cambie el modelo. Guía CU con materialización temática futura independiente. DS evaluado sin identificador nuevo; DC-031 sigue pausado. Cierres CU-067/DA-066/DS-018 y CU-068/DA-067 conservados. Conformidad limitada a DA-068, sin extenderla automáticamente a otros diagramas incluidos en la exportación.


## 10. Revisión formal y global y primera consolidación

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
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: baja de una asignación concreta de Permiso a Rol, con resultado e histórico propios. |
| 2 | existe un actor externo justificable; | Conforme | §§1/3/4: Actor externo solicita, precisa y confirma o no confirma la propuesta. |
| 3 | el actor principal está correctamente identificado; | Conforme | §§1/7: Administrador del Sistema atribuido expresamente según CU-000 §9.5 bis; facultad específica de retirada. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | §1: Usuarios afectados sin interacción propia; no se añaden Actores secundarios ficticios. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | §7: sin Actor por Rol, Permiso, Configuracion, Auditoria o servicio interno. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §2: Actor/Usuario, funciones del dominio, Rol y Permiso diferenciados; poseer o conceder no acredita facultad de retirada. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §2: CU-066/067 mantiene UsuarioRol y CU-068 concede PermisoRol; este objetivo retira una relación distinta. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | §1 y PRC-016 §§3.6/8.27: baja con inicio y resultado autónomos, no un control trivial aislado. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | §2: no absorbe catálogo Rol/Permiso, reactivación, modificación o gestión completa de seguridad. |
| 10 | el alcance está suficientemente delimitado; | Conforme | §2: una relación inequívoca, alcance y efecto temporal con fronteras explícitas. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3 y DA Inicio/Solicitar baja: solicitud administrativa coherente con comienzo. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | §3: contexto y referencias iniciales; facultad, suficiencia, identidad y admisibilidad se comprueban durante flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4: facultad, contexto, valoración, equivalencia o propuesta, confirmación/revalidación, baja e histórico. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5: baja equivalente completa y no confirmación conservan tratamientos propios. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5: impedimentos previos diferenciados de límites tras posibles efectos y de no confirmación voluntaria. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6: baja conservada, no aplicación por no confirmación/impedimento y hechos conocidos con límites coherentes. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | §§4–6: cada resultado se deriva del recorrido, sin eliminación del Permiso o pérdida universal de capacidades inferidas. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7: RN-SEG-001/002/003/004/005, RN-AUD-001/002/003/004 y reglas temporales desde fuentes responsables. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | §7: RF-SEG-001/002 directos; RF-CAL-001/006 temporales; RF-CFG-005 contextual cuando Tipo proceda. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | §§1/7: PRC-016 es proceso principal; baja manual delimitada no equivale al proceso completo. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | §2: PermisoRol, Rol, Permiso, UsuarioRol, Estado y Fecha conservan DOM-001/003 y DC-001. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | §§2/6: Auditoria no Actor y complementa histórico funcional sin sustituirlo. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4 y DA: comunica baja conservada, límites, no confirmación o impedimento. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | §§1/7: selección §26.208, inicio §26.209 y PRC-016 justifican necesidad. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | §7: referencias responsables puntuales, sin reproducir íntegramente PRC o catálogos. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | §7: PermisoRol funcional no genera include/extend o notación Association Class automáticamente. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | §7: no include confirmado. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | §7: no extend confirmado. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | §2: antecedencia de concesión/acceso no crea relación UML obligatoria. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | §7: sólo Association Actor–objetivo; sin relaciones decorativas. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | §2: sin frameworks, endpoints, controladores, bases de datos, atributos o métodos técnicos anticipados. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | §7: H2 se utiliza sólo como apoyo y contraste de intención relacional. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | §7: sin importar claves, índices, RESTRICT/SET NULL, ramas fijas o asignador nulo como regla activa. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | §§1–7: comportamiento comprensible desde fuentes vigentes sin consultar el histórico. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | §7: vista temática de seguridad futura evaluada; sin UCD individual aislado. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | §7: DA-068 justificado por alternativas, confirmación/revalidación y conservación. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | §7: DS evaluado conforme a DS-000 §§5/6.1. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | §7: sin colaboración temporal adicional suficientemente definida ahora; ausencia de externo no lo descarta y decisión reevaluable. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | §7: sujetos, términos o pasos no se convierten automáticamente en Actores, clases o mensajes. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía CU paso 1: reutilizar Actor canónico, sin acreditar materialización futura por el DA. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía CU pasos 2/3: crear o reutilizar Use Case y Association sin duplicación por vista. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | §7/guía CU: nombres, extremos y Documentation coinciden; Actor conserva Documentation general. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación de CU-069, no modificación de un caso ya consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU e inventario §26.211 reflejan CU-069 Consolidado. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | Fase 0.1 En revisión guardada antes de primera versión 1.0 Consolidado según ARQ-000/NOM-001. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | §2: retirada, Rol por defecto, ámbito, vigencia, Estado e histórico coherentes con dominio y nomenclatura. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | §§2/5/6: sin pendiente esencial del objetivo; vista temática CU y políticas generales independientes. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | §§2/6/7: identidad, contexto e histórico conservan trazabilidad para evolución posterior. |
