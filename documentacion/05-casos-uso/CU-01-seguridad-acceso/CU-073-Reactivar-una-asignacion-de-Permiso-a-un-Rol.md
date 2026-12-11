# CU-073 — Reactivar una asignación de Permiso a un Rol

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-073 — Reactivar una asignación de Permiso a un Rol |
| **Identificador** | CU-073 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Ángel Pastora Pereila |
| **Fecha de creación** | 2026-10-18 |
| **Última revisión** | 2026-10-18 |
| **Descripción** | Permite al Administrador del Sistema reactivar un PermisoRol concreto previamente dado de baja, bajo facultad específica y condiciones nuevamente válidas, con propuesta confirmada y revalidada e histórico de baja y reactivación conservado, sin crear otra relación, sustituir sujetos o asegurar acceso universal. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · ARQ-000 · DOM-001 · DOM-002 · DOM-003 · RF-000 · PRC-016 · DC-001 · CU-066 · CU-067 · CU-068 · CU-069 · CU-070 · CU-071 · CU-072 · CU-073 · DA-072 |
| **Dependencias** | RF-SEG-001/002 · RN-SEG-001/002/003/004/005 · DOM-003 §12.11 · PRC-016 §§7.19/8.22/8.28/8.44–8.49/9.7/9.16/10.17/10.18/14.10 · RF-CAL-001/006 · RN-CAL-001/002 · RN-AUD-001/002/003/004 · RF-CFG-005/RN-CFG-009 cuando Tipo proceda |
| **Palabras clave** | PermisoRol, reactivación, baja anterior, Rol por defecto, ámbito, vigencia, histórico |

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
- [9. Contraste material de DA-072](#9-contraste-material-de-da-072)
- [10. Revisión formal y global y primera consolidación](#10-revisión-formal-y-global-y-primera-consolidación)

---

## 1. Objetivo y selección

Reactivar una asignación PermisoRol concreta previamente dada de baja cuando sus sujetos y condiciones vuelven a admitir aplicación, o reconocer una reactivación equivalente completa ya conservada. Mantener la identidad de relación, Rol y Permiso y el histórico de baja, intervalo no aplicable y nueva situación.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-01-seguridad-acceso |
| Actor principal | Administrador del Sistema con facultad específica de reactivación en relación, condiciones y alcance propuestos |
| Actores secundarios | Ninguno confirmado; Usuarios vinculados al Rol son sujetos potencialmente afectados sin interacción propia definida |
| Proceso principal | PRC-016 — Gestionar asignaciones de seguridad |
| Resultados | Reactivación nueva o equivalente y alcance conservados; límites; propuesta no confirmada; reactivación impedida |

Selección en inventario §26.225 e inicio §26.226. PRC-016 §§7.19/8.28/9.16/10.17/10.18/14.10, RF-SEG-001/002 y RN-SEG-003/005 sustentan resultado autónomo. Actor atribuido expresamente por este CU conforme a CU-000 §9.5 bis por actuación sensible de seguridad; PRC-016 identifica Usuario actor y no impone ese nombre de Actor UML.

## 2. Alcance y fronteras

Una propuesta manual sobre un PermisoRol existente e inequívoco con baja anterior sustentada, mismo Rol y mismo Permiso. Identificar relación, baja, contexto, condiciones anteriores, situación actual y condiciones resultantes con ámbito, Estado, vigencia, Fechas, efecto, origen y responsabilidad pertinentes. No seleccionar sólo por nombres o pareja Rol–Permiso. Cada relación conserva un Rol y un Permiso según DOM-003/DC-001; no crear relación directa, otro PermisoRol, sujetos o Rol compuesto para aparentar reactivación.

Comprobar facultad específica antes de consultar contexto no autorizado o actuar. Autenticación, nombre administrativo, posesión del Rol o Permiso o facultad de alta, modificación o retirada no prueban reactivación. Actor y asignador previo se distinguen del Rol destinatario y Usuarios afectados; si el actor utiliza el Rol, se aplican reglas responsables, sin permiso/prohibición universal de autoampliación, delegación, jerarquía, último administrador o segundo aprobador inventados. Regla, facultad o información esencial desconocidas impiden; confirmación no las subsana.

La existencia histórica no acredita derecho permanente a recuperar capacidades. Deben ser nuevamente válidos Rol, Permiso, ámbito, vigencia, Estado y demás condiciones conforme a PRC-016 §9.16/10.17. Recuperar una relación caducada, futura o no aplicable por causa distinta no prueba por sí solo baja anterior susceptible de esta actuación. Distinguir reactivación del mismo PermisoRol de alta nueva, sustitución de sujetos o nueva relación funcional según PRC-016 §3.7. Lo ajeno se impide dentro de esta propuesta y no se ejecuta como paso oculto.

Condiciones propias de la reactivación se concretan según reglas y significado, sin permitir edición universal ni recuperar valores antiguos que ya no sean válidos. No absorber una modificación ordinaria autónoma, corrección histórica o cambio de sujetos. Conservar baja anterior e intervalo no aplicable, sin borrarlos, recrear la relación o reescribir que siempre estuvo activa.

Recuperar asignaciones actuales pertinentes y comprobar equivalencia contextual según PRC-016 §§8.22/9.7 y RN-SEG-003 para evitar duplicidad funcional o reactivación ficticia. Otra asignación válida del mismo Permiso al mismo Rol requiere valorar identidad, contexto y reglas; no permite duplicar, fusionar, sustituir o dar de baja relaciones silenciosamente. Equivalencia sólo si la reactivación del mismo PermisoRol está efectivamente conservada con transición, condiciones resultantes, alcance, efecto e histórico exigibles. Estado activo aislado u otra relación para el mismo Permiso y Rol no bastan. La vía equivalente no exige que siga actualmente de baja cuando su reactivación ya esté conservada, pero mantiene identidad y baja histórica sustentadas. Reconocer equivalente sin repetir transición, alterar Fechas o completar antecedentes incompletos en silencio.

Valorar efectos sobre el Rol compartido, sin limitarlos ficticiamente a un Usuario seleccionado, imponer cálculo masivo no definido, copiar Permisos o crear Usuario–Permiso directo. Otras asignaciones mantienen independencia según PRC-016 §8.49 y pudieron sostener capacidades coincidentes durante la baja. No modificar otras relaciones para hacer admisible la propuesta. Un Rol sin Usuarios actualmente asignados no impide por sí solo reactivar PermisoRol; no exigir actividad o autorización de todos los Usuarios como condición universal no definida. Autorización sigue UsuarioRol → Rol → PermisoRol → Permiso y condiciones aplicables. Reactivación no garantiza autenticación, sesión, habilitación o validez funcional de operaciones. No cambiar credenciales, activar Usuario, ejecutar operaciones protegidas para probar capacidades o modificar hechos académicos previos. Ámbito con significado responsable, sin acceso global o a todas las Empresas por omisión.

Si el Rol afectado es el Rol por defecto, valorar compatibilidad con su aptitud y acceso previsto conforme a RN-SEG-002 y reglas responsables. UsuarioRol existente, número de Permisos o mero aumento de capacidades no prueban admisibilidad. No inventar catálogo obligatorio, número universal de Permisos, capacidad sustituta o reasignación automática. No cambiar Configuracion, crear/retirar UsuarioRol ni alterar otras asignaciones para compensar; falta de regla o información esencial impide. Reactivar PermisoRol no cambia el Rol por defecto configurado ni garantiza autenticación.

Presentar relación, baja anterior, condiciones resultantes, efecto temporal, garantías, alcance y límites antes de confirmación expresa de nueva reactivación. No confirmación termina antes de aplicar. Revalidar relación, sujetos, baja y situación actuales, condiciones, reglas, asignaciones pertinentes, equivalencia contextual, efectos, garantías, propuesta y facultad inmediatamente antes de actuar. Cambio esencial, equivalente surgido, conflicto funcional o indeterminación impide propuesta anterior sin ampliar o sustituirla silenciosamente. Otra propuesta exige valoración y confirmación propias. Sin bloqueo, transacción, rollback, espera, reintento o cola impuestos.

Fecha funcional, Estado, vigencia y efecto son distintos. RF-CAL-001/006 y RN-CAL-001/002 mantienen naturaleza/precisión y multiplicidad histórica diferenciadas de marcas técnicas. Sin inicio inmediato, agenda, retroactividad, extremos o zona horaria universales. Efecto futuro admitido no acredita capacidad actual ni crea automatismo de activación. Tipo sólo cuando proceda según RF-CFG-005/RN-CFG-009, sin ramas/niveles históricos fijos o etiquetas como capacidades nuevas. Rol de seguridad no sustituye Instructor, conductor u otras funciones del dominio.

Conservar baja anterior, intervalo no aplicable, Fecha de reactivación, origen, actor real, nueva situación/Estado, vigencia cuando corresponda, efecto y motivo pertinente conforme a PRC-016 §14.10 y RF-SEG-002/RN-SEG-005. Auditoria complementa sin sustituir PermisoRol/histórico funcional; no reconstruir pasado desde Estado actual. Parcialidad, fallo o indeterminación esenciales sólo permiten hechos conocidos y límites, sin éxito ficticio, ausencia absoluta de efectos o reversión automática. Comunicación fallida posterior no borra reactivación válida.

Fuera nueva asignación, baja, modificación ordinaria autónoma de PermisoRol, sustitución de sujetos o relación funcional, reactivación masiva, alta Usuario/asignación inicial por defecto, primer administrador, catálogo Rol/Permiso, UsuarioRol, Configuracion, emergencia/delegación/aprobación general, autenticación/credenciales/sesiones, autorización de cada operación, habilitación, comunicaciones automáticas, atributos, métodos, datos y persistencia. CU-066/067 mantiene alta/baja UsuarioRol, CU-070 modificación y CU-071 reactivación de UsuarioRol; CU-068/069 alta/baja y CU-072 modificación de PermisoRol. Sin include/extend por contexto compartido o antecedencia temporal. Resto de PRC-016 y pausa DC-031 independientes.

## 3. Disparador y precondiciones

Disparador: solicitud administrativa de recuperar aplicación de un PermisoRol previamente dado de baja. Contexto inicial identificable y referencias a relación/sujetos existentes. Facultad, suficiencia, identidad, baja anterior, procedencia, validez renovada y garantías se comprueban durante el flujo; iniciar solicitud no las presume resueltas. Simple existencia histórica no basta para reactivar.

## 4. Recorrido principal

1. Administrador solicita reactivación; Sistema identifica relación/contexto y comprueba facultad específica.
2. Administrador precisa condiciones resultantes y efecto. Sistema recupera baja anterior, situación actual, reglas y asignaciones pertinentes en alcance permitido, y comprueba suficiencia e identidad.
3. Determina si corresponde reactivar el mismo PermisoRol; alta nueva u otra actuación ajena impide esta propuesta sin ejecutarla.
4. Valora validez renovada, efectos y garantías. Ante reactivación equivalente completa conserva reconocimiento sin repetir transición.
5. Para nueva actuación presenta relación, baja anterior, condiciones resultantes y efectos. Administrador confirma o no confirma; no confirmación conserva decisión y comunica sin aplicar.
6. Tras confirmación revalida relación, baja, situación, condiciones, reglas, asignaciones, garantías y facultad actuales. Pérdida de sustento impide propuesta anterior.
7. Reactiva el PermisoRol confirmado, conserva transición, responsabilidad e histórico de baja/intervalo/nueva situación. Reúne nuevo/equivalente y comprueba alcance; comunica resultado o límites. Impedimentos previos conservan motivo y comunicación propios.

## 5. Alternativas e impedimentos

| Situación | Tratamiento |
| --- | --- |
| Facultad o regla esencial ausente/indeterminada | Impedir sin potestad universal o confirmación sustitutiva |
| Contexto, identidad o baja anterior insuficientes/ambiguos | No fabricar relación o baja ni convertir toda inaplicabilidad en reactivación |
| Alta nueva, cambio de sujetos o relación funcional diferente | Impedir esta propuesta sin ejecutar objetivo ajeno |
| Sujetos/condiciones ya no válidos o garantía no sustentada | Impedir sin recuperar condiciones obsoletas o reparar mediante nuevas relaciones |
| Otra asignación válida del mismo Permiso al mismo Rol | Valorar contexto y reglas; no duplicar, fusionar o sustituir silenciosamente |
| Reactivación equivalente completa del mismo PermisoRol | Reconocer sin repetir transición, cambiar Fechas u ocultar baja anterior |
| Nueva propuesta no confirmada | Conservar decisión y comunicar sin reactivar |
| Cambio esencial o equivalente surgido antes de actuar | Impedir propuesta anterior; otra propuesta exige valoración y confirmación propias |
| Conservación parcial/fallida/indeterminada tras intento | Comunicar hechos conocidos y límites sin completitud o rollback automáticos |

No confirmación previa se distingue de impedimento, fallo y reversión posterior. Estado activo o coincidencia nominal no suple histórico completo; una reactivación con efecto futuro no acredita capacidad actual.

## 6. Postcondiciones e histórico

Éxito: reactivación nueva o equivalente con mismo PermisoRol/Rol/Permiso, condiciones válidas, efecto y garantías pertinentes, Fechas, origen, actor e histórico exigibles conservados. Puede interpretarse baja anterior, intervalo no aplicable y nueva situación sin reescribir pasado. Contribución a capacidades sólo bajo condiciones admitidas, sin autenticación o autorización universal inferidas.

No confirmación o impedimento anterior no aplica la reactivación de esta propuesta. Tras intento con límites, sólo hechos conocidos; no ausencia absoluta de efectos o reversión supuestas. Auditoria no sustituye histórico y comunicación posterior fallida no deshace reactivación válida.

## 7. Trazabilidad y representación UML

RF-SEG-001/002; RN-SEG-001/002/003/004/005; DOM-001 PermisoRol/Configuracion y DOM-003 §12.11; PRC-016 §§7.19/8.22/8.28/8.44–8.49/9.7/9.16/10.17/10.18/14.10; DC-001 §§7.4/7.5/8.1. RF-CAL-001/006 y RN-CAL-001/002 temporales, RN-AUD-001/002/003/004 histórico/auditabilidad, RF-CFG-005/RN-CFG-009 contextual cuando Tipo proceda. RF-000/DOM-002 conservan 0.9 En revisión. Actor administrativo atribuido expresamente según CU-000 §9.5 bis.

Histórico H2: 03-INVENTARIO-CLASES.md reconoce PermisoRol; Relaciones_Unificadas.md, Clases 31 — Permiso, 32 — PermisoRol §§5.1–5.4 y 36 — Rol §§9.1/9.2/9.4, reconoce relación y unicidad técnica por pareja como precedentes, sin definir la reactivación activa. Prevalecen fuentes vigentes, equivalencia contextual y trazabilidad; no importar uk_permiso_rol_rol_permiso, FK/índices, RESTRICT/SET NULL, ramas fijas o asignador nulo como dispensa. DC-001 mantiene clase ordinaria con asociaciones sin imponer Association Class por denominación histórica. IFH/IFAR conserva procedencia sin nueva fuente externa ni cambios. IFNT/IFFT no sustenta facultades administrativas inventadas; la unidad se comprende desde fuentes activas.

Actor **Administrador del Sistema**, Use Case **Reactivar una asignación de Permiso a un Rol**, Association sin nombre. Códigos documentales fuera de nombres y Documentation funcionales. Reutilizar Actor canónico; sin Actor por Rol, Permiso, Configuracion, Auditoria o destinatario sin interacción. Sin include/extend/generalización confirmados.

**Documentation exacta del Use Case:**

> Permite al Administrador del Sistema reactivar un PermisoRol concreto previamente dado de baja, bajo facultad específica y condiciones nuevamente válidas, con propuesta confirmada y revalidada e histórico de baja y reactivación conservado, sin crear otra relación, sustituir sujetos o asegurar acceso universal.

**Documentation exacta de la Association:**

> El Administrador del Sistema solicita y precisa la reactivación de un PermisoRol, confirma o no confirma la propuesta presentada y recibe el alcance conservado o sus límites bajo facultad específica de reactivación.

DA-072 útil para baja anterior, identidad/procedencia, validez renovada, efectos del Rol compartido, equivalencia contextual y garantías, propuesta confirmada/revalidada e histórico. DS evaluado conforme a DS-000 §§5/6.1: el orden funcional resulta comprensible sin colaboración temporal adicional suficientemente definida que aporte valor ahora. No descartado por ausencia de externo; reevaluable ante mensajes, integración o efectos coordinados concretos. Sin servicio/proveedor/aprobador inventado ni identificador DS reservado.

Futura vista temática de seguridad con Actor/Use Case/Association canónicos reutilizados, sin UCD individual aislado o cambio prematuro de vista consolidada. CU en CU-01-seguridad-acceso y DA en 01-seguridad-y-acceso; guías por tipo conforme a NOM-004, sin nuevos paquetes/modelos UML.

## 8. Aceptación y estado

Comprobar mismo PermisoRol/sujetos, baja anterior sustentada, procedencia, condiciones nuevamente válidas, facultad, asignaciones pertinentes, garantías, equivalencia completa, propuesta confirmada/revalidada e histórico de baja/intervalo/nueva situación. No confundir Estado activo con reactivación equivalente o acceso universal.

**Primera consolidación 2026-10-18:** CU-073, DA-072 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36). Guía CU **0.1 — En elaboración**, con revisión documental completada y materialización/contraste temáticos futuros pendientes. Sin nuevo DS (§26.228).

## 9. Contraste material de DA-072

**Cierre material 2026-10-18:** DA-072 — Reactivar una asignación de Permiso a un Rol, imagen y fav(9).xmi conformes: 33 nodos, dos particiones, 41 Control Flows y 18 guardas. Nombres, tipos, Documentation, pertenencias, extremos y guardas coinciden con fuente y guía. Sin correcciones materiales pendientes. CU-073, DA-072 y guías mantienen 0.1 En elaboración; pendientes revisión formal/global y fase En revisión guardada antes de primera consolidación (§26.227).

**Entrega:** DA-072 — Reactivar una asignación de Permiso a un Rol.jpg y fav(9).xmi, recibidos el 2026-10-18. Imagen abierta y revisada independientemente pese al aviso inicial de ruta ausente. Adjuntos conservados sin modificación; sufijo automático no es error documental. Conformidad limitada a DA-072, no a los demás diagramas de la exportación.

**Contraste completo:** 33 nodos (20 Actions, nueve Decision Nodes, dos Merge, un Initial Node y un Activity Final Node), dos particiones, 41 Control Flows en modelo y representación y 18 guardas sí/no. Nombres, tipos, pertenencias, extremos y guardas conformes. Documentation del diagrama, dos particiones y 33 nodos coincide con fuente; sin flujos omitidos, adicionales o con nombre. Fuente y guía conservan propiedades, Documentation exacta local y conexiones completas comprobadas en sus 33 pasos.

**Orden y recorridos:** facultad y contexto antes de identidad y baja anterior; procedencia del mismo PermisoRol y validez renovada/efectos/garantías antes de equivalencia. Equivalente completo va a reconocimiento y Merge sin repetir transición. Propuesta presentada y confirmada antes de revalidación y reactivación. Conservación de cambio, efecto, responsabilidad y baja/intervalo histórico precede a comprobación de completitud; resultado o límites diferenciados. No confirmación conserva decisión/comunicación sin reactivar; seis impedimentos previos confluyen antes de motivo/comunicación. Cuatro comunicaciones alcanzan Fin mediante flujos explícitos sin nombre ni guarda.

Cada Action una entrada/salida; decisiones una entrada y dos salidas guardadas; Merge reúne alternativas sin sincronización. Inicio sin entrada; Fin cuatro entradas y sin salida. Grafo coincide con el canónico previamente comprobado: once recorridos estructurales, todos los nodos alcanzables con continuación a Fin, sin Fork/Join, bucle, espera o interrupción definidos.

Se mantiene la misma relación, Rol y Permiso, baja anterior sustentada, condiciones nuevamente válidas, efectos del Rol compartido y equivalencia contextual con otras asignaciones. Estado activo aislado u otra relación no prueba equivalente completo; éste no exige que siga actualmente de baja después de una reactivación ya conservada. No duplicar, fusionar o retirar otras relaciones ni modificar UsuarioRol o Configuracion para compensar. Aptitud y acceso previsto del Rol por defecto cuando corresponda, sin conjunto universal de Permisos. Histórico baja/intervalo/nueva situación independiente de Auditoria, sin reescribir pasado; parcialidad no acredita éxito, ausencia de efectos o reversión. Reactivación no garantiza autenticación, habilitación o acceso universal.

**Revisión visual independiente:** nombres completos y legibles, 18 guardas visibles, particiones delimitadas y cruces diferenciados de convergencias mediante saltos/trazado. Identidad/baja, procedencia, validez/efectos, equivalente, confirmación/revalidación, impedimentos, no confirmación y cuatro conexiones finales identificables sin recortes ni ambigüedades relevantes. Confirmación y decisión en Administrador del Sistema; restantes responsabilidades en sus particiones previstas. No se requieren ajustes gráficos. La revisión XMI complementa y no sustituye esta inspección visual.

**Estado:** contraste material cerrado sin diferencias. CU-073, DA-072 y guías siguen 0.1 En elaboración; siguientes revisión formal/global con fuentes vigentes y fase En revisión guardada antes de primera consolidación. No se requieren otros adjuntos mientras no cambie el modelo. Futura materialización temática CU independiente; DS evaluado sin identificador nuevo. Cierres anteriores, RF-000/DOM-002 En revisión y pausa DC-031 conservados.


**Fase de revisión 2026-10-18:** 0.1 — En revisión. Contraste material cerrado en §26.227; comienza revisión formal/global con fuentes vigentes, diferenciada de primera consolidación conforme a ARQ-000 §21.18.


## 10. Revisión formal y global y primera consolidación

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
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: reactivación del mismo PermisoRol previamente dado de baja con resultado e histórico propios. |
| 2 | existe un actor externo justificable; | Conforme | §§1/3/4: Actor externo solicita, precisa y confirma o no confirma propuesta. |
| 3 | el actor principal está correctamente identificado; | Conforme | §§1/7: Administrador del Sistema atribuido expresamente según CU-000 §9.5 bis, bajo facultad específica de reactivación. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | §1: Usuarios vinculados al Rol son sujetos potencialmente afectados sin interacción propia; no Actores secundarios ficticios. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | §7: sin Actor por Rol, Configuracion, Auditoria o servicio interno. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §2: Actor/asignador, Rol destinatario, Usuarios afectados y funciones del dominio diferenciados; conceder/modificar/retirar no acredita facultad de reactivar. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §2: CU-068/069 cubre alta/baja PermisoRol, CU-072 modificación; CU-071 reactiva UsuarioRol; ninguno duplica este objetivo. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | §1 y PRC-016 §§8.28/9.16/14.10: actuación con resultado autónomo, no control trivial aislado. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | §2: no absorbe nuevas asignaciones, cambios de sujetos, modificación ordinaria o gobierno completo de seguridad. |
| 10 | el alcance está suficientemente delimitado; | Conforme | §2: propuesta manual sobre PermisoRol concreto con baja anterior, condiciones y efecto admitidos. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3 y DA Inicio/Solicitar reactivación: solicitud administrativa coherente con comienzo. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | §3: contexto y referencias iniciales; facultad, baja, identidad, procedencia, validez y garantías se comprueban durante flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4: facultad, baja/identidad, procedencia, validez/garantías, equivalencia o propuesta, confirmación/revalidación y conservación. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5: reactivación equivalente completa y no confirmación tienen recorridos propios. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5: impedimento previo y límites tras intento se distinguen de no confirmación voluntaria y reversión. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6: reactivación conservada, no aplicación previa y límites coherentes con efectos conocidos. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | §§4–6: resultados derivables sin borrar baja anterior o afirmar acceso universal. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7: RN-SEG-001/002/003/004/005 y RN-AUD-001/002/003/004 referenciadas desde fuentes responsables. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | §7: RF-SEG-001/002 directos; RF-CAL-001/006 temporales y RF-CFG-005 contextual cuando Tipo proceda. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | §§1/7: PRC-016 proceso principal; reactivación manual delimitada distinta del proceso completo. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | §2: PermisoRol, Rol, Permiso, Configuracion, Estado y Fecha mantienen DOM-001/003 y DC-001; exactamente un Rol y un Permiso por relación. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | §§2/6: Auditoria no Actor y complementa sin sustituir histórico de baja/intervalo/reactivación. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4 y DA: comunica reactivación conservada, límites, no confirmación e impedimento. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | §§1/7: selección §26.225, inicio §26.226 y PRC-016 sustentan existencia. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | §7: referencias puntuales sin duplicación íntegra del proceso o catálogos. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | §7: relación funcional PermisoRol no genera include/extend o clases técnicas automáticamente. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | §7: no include confirmado. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | §7: no extend confirmado. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | §2: baja y alta anteriores no crean por antecedencia temporal relaciones UML obligatorias. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | §7: Association Actor–objetivo sin relaciones decorativas. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | §2: sin frameworks, endpoints, controladores, bases de datos, atributos o métodos técnicos. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | §7: H2 sólo apoyo y contraste, no autoridad de reactivación activa. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | §7: sin importar unicidad técnica por pareja, FK/índices, RESTRICT/SET NULL, ramas fijas o asignador nulo como dispensa de trazabilidad. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | §§1–7: comportamiento comprensible con fuentes activas sin consultar histórico. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | §7: futura vista temática de seguridad evaluada; sin UCD individual aislado. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | §7: DA-072 útil por baja anterior, procedencia, validez renovada, garantías y conservación. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | §7: DS evaluado conforme a DS-000 §§5/6.1. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | §7: sin colaboración temporal adicional suficientemente definida ahora; decisión reevaluable, no descartada por ausencia de externo. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | §7: sujetos, términos o pasos textuales no crean automáticamente Actores, clases o mensajes. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía CU paso 1: Actor canónico reutilizado con Documentation exacta de CU-000 §9.5 bis; futura vista no acreditada por DA. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía CU pasos 2/3 exige crear o reutilizar Use Case/Association sin duplicar por vista. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | §7 y guía CU: nombres, extremos y Documentation coinciden; Actor conserva Documentation general. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación de CU-073, no modificación de un caso ya consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU e inventario §26.228 reflejan CU-073 Consolidado. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | Fase 0.1 En revisión guardada antes de 1.0 Consolidado según ARQ-000 §21.18 y NOM-001 §14.4. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | §2: reactivación, baja anterior, Rol por defecto, ámbito, Estado, vigencia e histórico mantienen significado vigente. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | §§2/5/6: sin pendiente funcional esencial; futura vista CU y objetivos generales independientes. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | §§2/6/7: identidad, responsabilidad y contexto histórico conservados para evolución posterior. |
