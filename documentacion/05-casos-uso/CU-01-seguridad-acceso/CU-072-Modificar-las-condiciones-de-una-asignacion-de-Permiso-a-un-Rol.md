# CU-072 — Modificar las condiciones de una asignación de Permiso a un Rol

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-072 — Modificar las condiciones de una asignación de Permiso a un Rol |
| **Identificador** | CU-072 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Ángel Pastora Pereila |
| **Fecha de creación** | 2026-10-18 |
| **Última revisión** | 2026-10-18 |
| **Descripción** | Permite al Administrador del Sistema modificar condiciones permitidas de un PermisoRol concreto bajo facultad específica, conservando sus sujetos, identidad, garantías aplicables e histórico anterior y posterior, con propuesta confirmada y revalidada, sin ejecutar una nueva asignación, baja o reactivación de forma implícita. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · ARQ-000 · DOM-001 · DOM-002 · DOM-003 · RF-000 · PRC-016 · DC-001 · CU-066 · CU-067 · CU-068 · CU-069 · CU-070 · CU-071 · CU-072 · DA-071 |
| **Dependencias** | RF-SEG-001/002 · RN-SEG-001/002/003/004/005 · DOM-003 §12.11 · PRC-016 §§3.7/3.8/4.4/8.22/8.26/8.44–8.49/9.7/9.14/14.11 · RF-CAL-001/006 · RN-CAL-001/002 · RN-AUD-001/002/003/004 · RF-CFG-005/RN-CFG-009 cuando Tipo proceda |
| **Palabras clave** | PermisoRol, condiciones, modificación, Rol, Permiso, ámbito, vigencia, histórico |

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
- [9. Cierre material de DA-071](#9-cierre-material-de-da-071)
- [10. Revisión formal y global y primera consolidación](#10-revisión-formal-y-global-y-primera-consolidación)

---

## 1. Objetivo y selección

Conservar una modificación manual permitida de condiciones del mismo PermisoRol, o reconocer condiciones equivalentes completas ya conservadas, manteniendo Rol, Permiso, identidad e interpretación histórica anterior y posterior. No ejecutar baja, reactivación o alta de otra relación como cambios implícitos.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-01-seguridad-acceso |
| Actor principal | Administrador del Sistema bajo facultad específica de modificación de relación y condiciones propuestas |
| Actores secundarios | Ninguno confirmado; Usuarios vinculados al Rol son sujetos potencialmente afectados sin interacción propia definida |
| Proceso principal | PRC-016 — Gestionar asignaciones de seguridad |
| Resultados | Modificación nueva o condiciones equivalentes y alcance conservados; límites; propuesta no confirmada; modificación impedida |

Selección en inventario §26.220 e inicio §26.221. PRC-016 §§4.4/8.26/9.14/14.11 y RF-SEG-001/002, RN-SEG-003/005 sustentan objetivo autónomo. Actor atribuido expresamente en el CU conforme a CU-000 §9.5 bis por actuación sensible sobre seguridad; PRC-016 identifica Usuario actor, sin imponer ese nombre UML.

## 2. Alcance y fronteras

Una propuesta sobre un PermisoRol existente e inequívoco que mantiene Rol y Permiso. Identificar relación concreta, condiciones actuales y pretendidas, motivo cuando proceda, ámbito, Estado, vigencia, efecto temporal, origen y responsabilidad. No seleccionar sólo por nombres o pareja Rol–Permiso, pues pueden existir relaciones contextuales distintas. Cada PermisoRol conserva exactamente un Rol y un Permiso y las multiplicidades de DOM-003/DC-001; mantener PermisoRol como clase ordinaria con asociaciones, sin crear sujetos nuevos o un Rol compuesto.

Comprobar facultad específica para modificar esa relación y esas condiciones antes de consultar contexto no autorizado o actuar. Autenticación, nombre administrativo, posesión del Rol o Permiso o facultad de concederlo o retirarlo no prueban facultad de modificación. Actor y asignador anterior diferenciados del Rol destinatario y de los Usuarios afectados. Si el actor utiliza el Rol, aplicar reglas responsables sin permiso/prohibición universal de autoampliación, delegación, jerarquía, último administrador o segundo aprobador inventados. Falta de regla, facultad o información esencial impide; confirmación no subsana esa carencia.

Ámbito, vigencia, Estado, origen, observaciones u otras condiciones propias sólo cambian cuando sus fuentes lo permiten y se conocen significado y efecto. La lista no convierte todos los datos en universalmente editables. Distinguir corrección administrativa sustentada y cambio funcional, ampliación y reducción según reglas responsables. No alterar retrospectivamente actor real, origen o periodos de hechos anteriores para que parezcan haber sido siempre distintos. Una corrección histórica requiere fundamento y actuación responsables propios.

Determinar primero si el cambio corresponde al mismo PermisoRol. Si sustituye Rol/Permiso o constituye nueva relación funcional según PRC-016 §3.7, no reutilizar artificialmente la identidad: impedir esta propuesta sin crear/bajar otra relación como paso oculto. Un cambio de Estado o vigencia que represente baja, suspensión o reactivación con objetivo independiente no elude su control mediante edición genérica. No toda variación de ámbito constituye una nueva relación; depende de reglas y significado. Información esencial indeterminada impide decidirlo ficticiamente.

Valorar efectos conocidos sobre el Rol compartido y capacidades derivadas: no limitar ficticiamente el cambio a un Usuario seleccionado, imponer un cálculo masivo no definido, copiar Permisos ni crear relación directa Usuario–Permiso. Si el Rol afectado es el Rol por defecto, valorar compatibilidad con su aptitud y acceso previsto según RN-SEG-002 y reglas responsables. Existencia de UsuarioRol o número de Permisos no prueban esa aptitud. No inventar catálogo obligatorio, número universal de Permisos, capacidad sustituta o reasignación automática. Regla o información esencial desconocida impide presentar propuesta admisible. No modificar Configuracion ni crear o retirar UsuarioRol para compensar.

Otras asignaciones mantienen independencia según PRC-016 §8.49. Comprobar equivalencia contextual según §§8.22/9.7; no producir duplicidad funcional del mismo Permiso dentro del mismo Rol cuando represente la misma asignación y ámbito. Otra relación requiere valorar identidad, contexto y reglas sin fusionar, retirar o reparar silenciosamente. Reducción no implica pérdida universal de capacidad coincidente y ampliación no concede autorización universal. La capacidad sigue UsuarioRol → Rol → PermisoRol → Permiso y condiciones aplicables. Habilitación, autenticación y validez funcional son distintas; no cambiar credenciales, sesiones o hechos académicos ni ejecutar operaciones protegidas para probar el cambio. Ámbito según significado responsable, sin acceso global o a todas las Empresas por omisión. Roles de seguridad distintos de funciones del dominio.

Equivalencia exige misma relación y condiciones pretendidas, alcance, efecto e histórico/trazabilidad exigibles efectivamente conservados. Igualdad nominal o Estado actual aislado no bastan. Ante equivalente completo conservar reconocimiento sin repetir modificación, cambiar Fechas, reparar antecedentes o convertirlo en nueva relación. Si se necesita otra modificación o mantenimiento, requiere su propio fundamento.

Presentar comparación anterior/propuesta, efecto temporal, garantías y límites conocidos antes de confirmación expresa de una nueva modificación. No confirmación termina sin aplicar. Revalidar relación, sujetos, situación actual, condiciones pretendidas, otras asignaciones pertinentes, equivalencia contextual, reglas, antecedentes, efectos, propuesta y facultad inmediatamente antes de actuar. Cambios esenciales, equivalencia surgida, conflicto funcional o indeterminación impiden propuesta anterior, sin sobrescribir o ampliar silenciosamente. Otra propuesta requiere valoración y confirmación propias. Sin bloqueo, transacción, rollback, cola, espera o reintento impuestos.

Estado, vigencia, efecto y Fecha son distintos. RF-CAL-001/006 y RN-CAL-001/002 mantienen Fecha funcional con naturaleza/precisión adecuadas y multiplicidad/histórico, diferenciada de marcas técnicas. No efecto inmediato, agenda, retroactividad, extremos o zona horaria universales. Tipo sólo cuando proceda según RF-CFG-005/RN-CFG-009, sin ramas/niveles históricos fijos, etiquetas como capacidades o unicidad general por Tipo.

Conservar situación anterior, cambio, Fecha, efecto, situación posterior, motivo cuando proceda, origen y actor real según PRC-016 §14.11, RF-SEG-002/RN-SEG-005 y RN-AUD-001/002/003/004. Auditoria complementa sin sustituir PermisoRol/histórico. No reconstruir pasado desde valores actuales ni borrar periodos válidos. Parcialidad, fallo o indeterminación esenciales sólo permiten comunicar hechos conocidos y límites; no éxito ficticio, ausencia absoluta de efectos o reversión automática. Fallo posterior de comunicación no borra una modificación válida.

Fuera alta/baja/reactivación de PermisoRol, sustitución de sujetos, nueva relación funcional, modificación masiva, catálogo Usuario/Rol/Permiso, UsuarioRol, alta de Usuario, Configuracion, primer administrador, políticas generales de emergencia/delegación/aprobación, autenticación/credenciales/sesiones, autorización de cada operación, habilitación, comunicaciones automáticas, atributos, métodos, datos y persistencia. CU-066/067 conserva alta/baja UsuarioRol; CU-068/069 alta/baja PermisoRol, CU-070 modificación y CU-071 reactivación de UsuarioRol. Sin include/extend por compartir contexto o antecedencia temporal. Resto de PRC-016 y pausa DC-031 independientes.

## 3. Disparador y precondiciones

Disparador: solicitud administrativa de cambiar condiciones de una asignación PermisoRol existente. Contexto de actuación identificable y referencias a relación y sujetos existentes. Facultad, suficiencia, identidad, naturaleza del cambio, admisibilidad y garantías se comprueban durante el flujo; iniciar no presume que estén resueltas. Asignación histórica o dada de baja no autoriza una reactivación encubierta.

## 4. Recorrido principal

1. Administrador solicita modificación; Sistema identifica relación/contexto y comprueba facultad específica.
2. Administrador precisa condiciones pretendidas y efecto temporal. Sistema recupera situación actual, reglas e histórico en alcance permitido y comprueba suficiencia e identidad.
3. Determina si corresponde a una modificación del mismo PermisoRol. Una nueva relación, baja, reactivación u otra actuación ajena impide esta propuesta sin ejecutarla.
4. Valora condiciones, efectos y garantías aplicables. Si ya existe equivalente completo, conserva su reconocimiento sin modificar de nuevo.
5. Para nueva modificación presenta comparación anterior/propuesta y efectos. Administrador confirma o no confirma; no confirmación conserva decisión y comunica sin aplicar.
6. Tras confirmación revalida situación, sujetos, condiciones, reglas, garantías, propuesta y facultad actuales. Pérdida de sustento impide propuesta anterior.
7. Aplica condiciones admitidas al mismo PermisoRol y conserva cambio, responsabilidad e histórico. Reúne modificación/equivalente y comprueba alcance conservado; comunica resultado o límites. Impedimentos previos conservan motivo/comunicación propios.

## 5. Alternativas e impedimentos

| Situación | Tratamiento |
| --- | --- |
| Facultad o regla esencial ausente/indeterminada | Impedir sin potestad universal ni confirmación sustitutiva |
| Contexto/identidad insuficiente o ambiguo | No inventar relación, condiciones o garantías |
| Cambio constituye nueva relación, baja, reactivación u otra actuación ajena | Impedir aplicación dentro de este objetivo; informar naturaleza conocida sin ejecutar otro caso |
| Condiciones no modificables o garantía no sustentada | Impedir sin reasignación, sustitución o reparación automática |
| Condiciones equivalentes completas ya conservadas | Reconocer sin repetir cambio, alterar Fechas o reparar histórico |
| Nueva propuesta no confirmada | Conservar decisión y comunicar sin modificar |
| Cambio esencial o equivalencia surgida antes de aplicar | Impedir propuesta anterior; otra propuesta exige valoración y confirmación propias |
| Conservación parcial/fallida/indeterminada tras intento | Comunicar hechos conocidos y límites sin éxito ficticio o rollback automático |

No confirmación voluntaria previa es distinta de impedimento, fallo o reversión. Reducir capacidades por una asignación no prueba pérdida de toda capacidad coincidente; ampliar condiciones no acredita autorización universal.

## 6. Postcondiciones e histórico

Éxito: modificación nueva o equivalente completo con mismo PermisoRol, Rol y Permiso; condiciones, alcance, efecto, garantías aplicables, Fechas, origen, actor e histórico exigibles conservados. Puede interpretarse situación anterior/cambio/posterior sin reescribir el pasado. No alta, baja o reactivación implícitas ni cambio automático de otras asignaciones.

No confirmación o impedimento previo no aplica esta propuesta. Tras intento con límites, sólo se afirman hechos conocidos sin ausencia absoluta de efectos o reversión supuestas. Auditoria no sustituye histórico funcional. Comunicación posterior fallida no deshace una modificación válida.

## 7. Trazabilidad y representación UML

RF-SEG-001/002; RN-SEG-001/002/003/004/005; DOM-001 PermisoRol/Configuracion y DOM-003 §12.11; PRC-016 §§3.7/3.8/4.4/8.22/8.26/8.44–8.49/9.7/9.14/14.11; DC-001 §§7.4/7.5/8.1. RF-CAL-001/006, RN-CAL-001/002 para temporalidad; RN-AUD-001/002/003/004 para histórico y auditabilidad; RF-CFG-005/RN-CFG-009 contextual cuando Tipo proceda. RF-000/DOM-002 mantienen 0.9 En revisión. Atribución administrativa expresa según CU-000 §9.5 bis.

Histórico H2: 03-INVENTARIO-CLASES.md y Relaciones_Unificadas.md, Clases 31 — Permiso, 32 — PermisoRol §§5.1–5.4 y 36 — Rol §§9.1/9.2/9.4 reconocen la relación y una unicidad técnica por pareja como precedentes. Prevalecen equivalencia contextual y trazabilidad activas. No importar uk_permiso_rol_rol_permiso, FK/índices, RESTRICT/SET NULL, ramas fijas o asignador nulo como dispensa de trazabilidad. DC-001 conserva clase ordinaria con asociaciones, sin imponer Association Class por denominación histórica. IFH/IFAR mantiene procedencia sin nueva fuente externa ni modificación de inventarios de fuentes. IFNT/IFFT no sustentan facultades o políticas inventadas. La unidad se comprende desde fuentes activas.

Actor **Administrador del Sistema**, Use Case **Modificar las condiciones de una asignación de Permiso a un Rol**, Association sin nombre. Códigos documentales fuera de nombres/Documentation funcionales. Reutilizar Actor canónico; sin Actor por Rol, Permiso, Configuracion, Auditoria o destinatario sin interacción. Sin include/extend/generalización confirmados.

**Documentation exacta del Use Case:**

> Permite al Administrador del Sistema modificar condiciones permitidas de un PermisoRol concreto bajo facultad específica, conservando sus sujetos, identidad, garantías aplicables e histórico anterior y posterior, con propuesta confirmada y revalidada, sin ejecutar una nueva asignación, baja o reactivación de forma implícita.

**Documentation exacta de la Association:**

> El Administrador del Sistema solicita y precisa las nuevas condiciones de un PermisoRol, confirma o no confirma la propuesta presentada y recibe el alcance conservado o sus límites bajo facultad específica de modificación.

DA-071 útil para aclarar identidad y naturaleza del cambio, garantías/admisibilidad, equivalencia, propuesta, confirmación/revalidación y conservación. DS evaluado conforme a DS-000 §§5/6.1: el orden funcional resulta comprensible sin colaboración temporal adicional suficientemente definida que aporte valor ahora. No se descarta por ausencia de externo; reevaluable ante mensajes, integración o efectos coordinados concretos. Sin servicio, proveedor o aprobador inventados ni identificador DS reservado.

Vista temática de seguridad futura con Actor/Use Case/Association reutilizados, sin UCD individual aislado o cambio prematuro de vista consolidada. CU en CU-01-seguridad-acceso y DA en 01-seguridad-y-acceso; guías separadas por tipo conforme a NOM-004, sin nuevos paquetes/modelos UML.

## 8. Aceptación y estado

Comprobar misma identidad/sujetos, condiciones modificables, naturaleza de actuación, facultad, garantías pertinentes, equivalencia completa, comparación confirmada/revalidada e histórico anterior/posterior. No reinterpretar una actuación ajena como modificación ordinaria ni garantizar capacidad universal.

**Primera consolidación 2026-10-18:** CU-072, DA-071 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36). Guía CU **0.1 — En elaboración**, revisada documentalmente y pendiente de materialización/contraste en futura vista temática. Sin nuevo DS (§26.224).


## 9. Cierre material de DA-071

**Cierre material 2026-10-18:** DA-071, imagen previamente revisada y fav(8).xmi conformes: 33 nodos, dos particiones, 41 flujos y 18 guardas. Documentation de N18 corregida y coincidente; ninguna diferencia material pendiente. CU-072, DA-071 y guías mantienen 0.1 En elaboración. Pendientes revisión formal/global y fase En revisión guardada antes de primera consolidación (§26.223).

**Entrega y corrección:** fav(8).xmi, recibido el 2026-10-18, corrige la única incidencia de §26.222: la Decision Node ¿Confirma la modificación propuesta?, en Administrador del Sistema, contiene ahora la Documentation exacta de fuente §2 y guía paso 18:

> Distingue confirmación expresa de no confirmación voluntaria previa a aplicar el cambio, sin representar fallo, baja o reversión posterior.

**Contraste completo repetido sobre DA-071:** nombres, tipos, pertenencias de 33 nodos, dos particiones, 41 Control Flows en modelo y diagrama, extremos y 18 guardas coinciden. Documentation de diagrama, dos particiones y 33 nodos conforme. Sin flujos omitidos, adicionales o con nombre. Fuente y guía conservan texto canónico y conexiones; esta corrección no modifica reglas funcionales ni grafo.

**Continuidad visual:** los 116 elementos de representación exportados para DA-071 son idénticos a los de fav(7).xmi. Se mantiene la imagen DA-071 — Modificar las condiciones de una asignación de Permiso a un Rol.jpg revisada independientemente en §26.222: textos legibles, particiones y guardas visibles, cruces diferenciados de convergencias y cuatro conexiones finales presentes. No hace falta nueva imagen. Confirmación y revalidación preceden a aplicación; equivalencia, no confirmación e impedimentos no aplican otro cambio; histórico precede a comprobación de completitud y comunicación de resultado o límites.

**Estado:** material cerrado sin diferencias pendientes. Las observaciones de §26.222 quedan como antecedente resuelto por este cierre. CU-072, DA-071 y guías siguen 0.1 En elaboración; siguientes revisión formal/global con documentación vigente y fase En revisión guardada antes de primera consolidación. Futura materialización temática CU independiente y DS evaluado sin identificador nuevo. RF-000/DOM-002 En revisión, cierres anteriores y pausa DC-031 conservados. Conformidad limitada a DA-071, no al resto de la exportación. Adjuntos conservados sin modificación; sufijo automático no es error documental.


**Fase de revisión 2026-10-18:** 0.1 — En revisión. Contraste material cerrado en §26.223; comienza revisión formal/global con fuentes vigentes. Este estado precede a la decisión de primera consolidación según ARQ-000 §21.18.


## 10. Revisión formal y global y primera consolidación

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
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: modificación permitida del mismo PermisoRol con resultado e histórico propios. |
| 2 | existe un actor externo justificable; | Conforme | §§1/3/4: Actor externo solicita, precisa y confirma o no confirma propuesta. |
| 3 | el actor principal está correctamente identificado; | Conforme | §§1/7: Administrador del Sistema atribuido expresamente por CU-000 §9.5 bis bajo facultad específica de modificación. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | §1: Usuarios afectados por el Rol no son Actores secundarios sin interacción propia. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | §7: sin Actor por Rol, Permiso, Configuracion, Auditoria o servicio interno. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §2: actor/asignador, Rol destinatario, Usuarios afectados, funciones del dominio y Permiso diferenciados. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §2: CU-068/069 cubre alta/baja PermisoRol; CU-070/071 actúa sobre UsuarioRol; ninguno duplica este objetivo. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | §1 y PRC-016 §§8.26/4.4/14.11: actuación con resultado autónomo, no control trivial aislado. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | §2: no absorbe nuevas relaciones, sustitución de sujetos, baja, suspensión/reactivación autónoma o corrección histórica independiente. |
| 10 | el alcance está suficientemente delimitado; | Conforme | §2: propuesta manual sobre PermisoRol concreto, condiciones permitidas y efecto identificado. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3 y DA Inicio/Solicitar modificación: solicitud administrativa coherente con comienzo. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | §3: contexto y referencias iniciales; facultad, suficiencia, identidad, naturaleza y admisibilidad se comprueban en flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4: facultad, contexto/identidad, naturaleza, efectos/admisibilidad, equivalencia o propuesta, confirmación/revalidación y conservación. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5: condiciones equivalentes completas y no confirmación tienen recorridos propios. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5: impedimento previo y límites tras intento distintos de no confirmación voluntaria y reversión. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6: modificación conservada, no aplicación previa y límites coherentes con hechos conocidos. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | §§4–6: resultados derivables sin reescribir pasado o afirmar acceso universal. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7: RN-SEG-001/002/003/004/005 y RN-AUD-001/002/003/004 desde fuentes responsables. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | §7: RF-SEG-001/002 directos; RF-CAL-001/006 temporales; RF-CFG-005 contextual cuando Tipo proceda. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | §§1/7: PRC-016 principal; modificar condiciones es distinto del proceso completo. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | §2: PermisoRol mantiene un Rol y un Permiso, multiplicidades 0..* y condiciones de DOM-001/003 y DC-001. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | §§2/6: Auditoria complementa histórico anterior/cambio/posterior y no es Actor. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4 y DA: comunica condiciones y alcance conservados, límites, no confirmación e impedimento. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | §§1/7: selección §26.220, inicio §26.221 y PRC-016 §8.26 sustentan existencia. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | §7: referencias puntuales sin duplicar íntegramente fuentes o catálogos. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | §7: PermisoRol relacional no genera automáticamente include/extend o clases técnicas. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | §7: no include confirmado. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | §7: no extend confirmado. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | §2: antecedencia de asignación o baja no impone relaciones UML entre casos. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | §7: Association Actor–objetivo sin relaciones decorativas. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | §2: sin frameworks, endpoints, controladores, bases de datos, atributos o métodos técnicos. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | §7: histórico H2 sólo apoyo y contraste frente a fuentes activas. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | §7: sin importar unicidad técnica por pareja, FK/índices, RESTRICT/SET NULL, ramas fijas o asignador nulo como dispensa. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | §§1–7: comportamiento comprensible desde fuentes activas sin consulta histórica obligatoria. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | §7: futura vista temática de seguridad evaluada; sin UCD individual aislado. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | §7: DA-071 útil por identidad/naturaleza, efectos del Rol compartido, equivalencia, confirmación/revalidación e histórico. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | §7: DS evaluado conforme a DS-000 §§5/6.1. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | §7: sin colaboración temporal adicional suficientemente definida ahora; reevaluable, no descartada por ausencia de externo. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | §7: sujetos o pasos textuales no crean automáticamente Actores, clases o mensajes. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía CU paso 1: reutilizar Actor con Documentation canónica de CU-000 §9.5 bis, restituida en revisión. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía CU pasos 2/3: crear o reutilizar Use Case y Association sin duplicar por vista. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | §7 y guía CU: nombres, extremos y Documentation coincidentes; Actor conserva Documentation general canónica. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación de CU-072, sin modificar un CU previamente consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU e inventario §26.224 reflejan CU-072 Consolidado. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | Fase 0.1 En revisión guardada antes de 1.0 Consolidado por ARQ-000 §21.18 y NOM-001 §14.4. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | §2: PermisoRol, Rol por defecto, ámbito, Estado, vigencia, Fecha e histórico mantienen significado vigente. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | §§2/5/6: sin pendiente esencial; futura vista CU y otros objetivos de seguridad independientes. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | §§2/6/7: identidad, contexto y responsabilidad histórica conservados para evolución posterior. |
