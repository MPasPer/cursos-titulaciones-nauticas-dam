# CU-070 — Modificar las condiciones de una asignación de Rol a un Usuario

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-070 — Modificar las condiciones de una asignación de Rol a un Usuario |
| **Identificador** | CU-070 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Ángel Pastora Pereila |
| **Fecha de creación** | 2026-10-17 |
| **Última revisión** | 2026-10-18 |
| **Descripción** | Permite al Administrador del Sistema modificar condiciones permitidas de un UsuarioRol concreto bajo facultad específica, conservando sus sujetos, identidad, garantías aplicables e histórico anterior y posterior, con propuesta confirmada y revalidada, sin ejecutar una nueva asignación, baja o reactivación de forma implícita. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · ARQ-000 · DOM-001 · DOM-002 · DOM-003 · RF-000 · PRC-016 · DC-001 · CU-066 · CU-067 · CU-068 · CU-069 · CU-070 · DA-069 |
| **Dependencias** | RF-SEG-001/002 · RN-SEG-001/002/003/004/005 · DOM-003 §12.9 · PRC-016 §§3.3/3.7/3.8/4.4/8.17/8.19/8.43–8.49/9.14/14.11 · RF-CAL-001/006 · RN-CAL-001/002 · RN-AUD-001/002/003/004 · RF-CFG-005/RN-CFG-009 cuando Tipo proceda |
| **Palabras clave** | UsuarioRol, condiciones, modificación, Rol por defecto, ámbito, vigencia, histórico |

**Primera consolidación 2026-10-18:** CU-070, DA-069 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36). Guía CU **0.1 — En elaboración**, con revisión documental completada y materialización/contraste temáticos futuros pendientes. Sin nuevo DS (§26.215).

**Fase de revisión formal iniciada 2026-10-18:** 0.1 — En revisión. Cierre material §26.214 conservado; se revisan propósito, alcance, fuentes, semántica, trazabilidad, guías y normas antes de decidir la primera consolidación según ARQ-000 §21.18. Los estados fechados anteriores son antecedentes.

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
- [9. Contraste material de DA-069](#9-contraste-material-de-da-069)
- [10. Revisión formal y global y primera consolidación](#10-revisión-formal-y-global-y-primera-consolidación)

---

## 1. Objetivo y selección

Conservar una modificación manual permitida de condiciones del mismo UsuarioRol, o reconocer condiciones equivalentes completas ya conservadas, manteniendo Usuario, Rol, identidad e interpretación histórica anterior y posterior. No ejecutar baja, reactivación o alta de otra relación como cambios implícitos.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-01-seguridad-acceso |
| Actor principal | Administrador del Sistema bajo facultad específica de modificación de relación y condiciones propuestas |
| Actores secundarios | Ninguno confirmado; Usuario destinatario es sujeto afectado sin interacción propia definida |
| Proceso principal | PRC-016 — Gestionar asignaciones de seguridad |
| Resultados | Modificación nueva o condiciones equivalentes y alcance conservados; límites; propuesta no confirmada; modificación impedida |

Selección en inventario §26.212 e inicio §26.213. PRC-016 §§3.3/4.4/8.19/9.14/14.11 y RF-SEG-001/002, RN-SEG-002/005 sustentan objetivo autónomo. Actor atribuido expresamente en el CU conforme a CU-000 §9.5 bis por actuación sensible sobre seguridad; PRC-016 identifica Usuario actor, sin imponer ese nombre UML.

## 2. Alcance y fronteras

Una propuesta sobre un UsuarioRol existente e inequívoco que mantiene Usuario y Rol. Identificar relación concreta, condiciones actuales y pretendidas, motivo cuando proceda, ámbito, Estado, vigencia, efecto temporal, origen y responsabilidad. No seleccionar sólo por nombres o pareja Usuario–Rol, pues pueden existir relaciones contextuales distintas. Cada UsuarioRol conserva exactamente un Usuario y un Rol y las multiplicidades de DOM-003/DC-001; no crear relación directa Usuario–Rol, sujetos nuevos o un Rol compuesto.

Comprobar facultad específica para modificar esa relación y esas condiciones antes de consultar contexto no autorizado o actuar. Autenticación, nombre administrativo, posesión del Rol o facultad de asignarlo no prueban facultad de modificación. Actor, destinatario y asignador anterior diferenciados. Si coinciden actor y destinatario, aplicar reglas responsables sin permiso/prohibición universal de autoampliación, delegación, jerarquía, último administrador o segundo aprobador inventados. Falta de regla, facultad o información esencial impide; confirmación no subsana esa carencia.

Ámbito, vigencia, Estado, origen, observaciones u otras condiciones propias sólo cambian cuando sus fuentes lo permiten y se conocen significado y efecto. La lista no convierte todos los datos en universalmente editables. Distinguir corrección administrativa sustentada y cambio funcional, ampliación y reducción según reglas responsables. No alterar retrospectivamente actor real, origen o periodos de hechos anteriores para que parezcan haber sido siempre distintos. Una corrección histórica requiere fundamento y actuación responsables propios.

Determinar primero si el cambio corresponde al mismo UsuarioRol. Si sustituye Usuario/Rol o constituye nueva relación funcional según PRC-016 §3.7, no reutilizar artificialmente la identidad: impedir esta propuesta sin crear/bajar otra relación como paso oculto. Un cambio de Estado o vigencia que represente baja, suspensión o reactivación con objetivo independiente no elude su control mediante edición genérica. No toda variación de ámbito constituye una nueva relación; depende de reglas y significado. Información esencial indeterminada impide decidirlo ficticiamente.

Valorar efecto sobre capacidades derivadas y garantías aplicables. Mantener al menos un Rol aplicable según RN-SEG-002 y PRC-016 §8.17. Cuando la modificación afecte a la garantía vigente de la asignación por defecto, comprobar Configuracion aplicable, UsuarioRol efectivo, Estado, ámbito, vigencia y efecto temporal pertinentes. Una referencia configurada, relación histórica o sólo futura no acredita cobertura. No invalidar esa garantía ni inventar Rol, capacidad sustituta, creación automática de UsuarioRol, ampliación de facultad o cambio de Configuracion para hacer admisible la propuesta. Si requiere otra relación, baja o reactivación, esa actuación queda fuera. No se presume que toda modificación de una asignación ajena cambie Configuracion o requiera reasignar por defecto.

Otras asignaciones mantienen independencia según PRC-016 §8.49. Reducción de una relación no implica pérdida universal de capacidad coincidente; ampliación no concede autorización universal. La capacidad sigue UsuarioRol → Rol → PermisoRol → Permiso y condiciones aplicables. No cambiar contenido del Rol, PermisoRol, habilitación, autenticación, credenciales, sesiones o hechos académicos. No ejecutar operaciones protegidas para probar el cambio. Ámbito según significado responsable, sin acceso global o a todas las Empresas por omisión. Roles de seguridad distintos de funciones del dominio.

Equivalencia exige misma relación y condiciones pretendidas, alcance, efecto e histórico/trazabilidad exigibles efectivamente conservados. Igualdad nominal o Estado actual aislado no bastan. Ante equivalente completo conservar reconocimiento sin repetir modificación, cambiar Fechas, reparar antecedentes o convertirlo en nueva relación. Si se necesita otra modificación o mantenimiento, requiere su propio fundamento.

Presentar comparación anterior/propuesta, efecto temporal, garantías y límites conocidos antes de confirmación expresa de una nueva modificación. No confirmación termina sin aplicar. Revalidar relación, sujetos, situación actual, condiciones pretendidas, reglas, antecedentes, garantías, propuesta y facultad inmediatamente antes de actuar. Cambios esenciales, equivalencia surgida o indeterminación impiden propuesta anterior, sin sobrescribir o ampliar silenciosamente. Otra propuesta requiere valoración y confirmación propias. Sin bloqueo, transacción, rollback, cola, espera o reintento impuestos.

Estado, vigencia, efecto y Fecha son distintos. RF-CAL-001/006 y RN-CAL-001/002 mantienen Fecha funcional con naturaleza/precisión adecuadas y multiplicidad/histórico, diferenciada de marcas técnicas. No efecto inmediato, agenda, retroactividad, extremos o zona horaria universales. Tipo sólo cuando proceda según RF-CFG-005/RN-CFG-009, sin ramas/niveles históricos fijos, etiquetas como capacidades o unicidad general por Tipo.

Conservar situación anterior, cambio, Fecha, efecto, situación posterior, motivo cuando proceda, origen y actor real según PRC-016 §14.11, RF-SEG-002/RN-SEG-005 y RN-AUD-001/002/003/004. Auditoria complementa sin sustituir UsuarioRol/histórico. No reconstruir pasado desde valores actuales ni borrar periodos válidos. Parcialidad, fallo o indeterminación esenciales sólo permiten comunicar hechos conocidos y límites; no éxito ficticio, ausencia absoluta de efectos o reversión automática. Fallo posterior de comunicación no borra una modificación válida.

Fuera alta/baja/reactivación de UsuarioRol, sustitución de sujetos, nueva relación funcional, modificación masiva, catálogo Usuario/Rol/Permiso, PermisoRol, Configuracion, primer administrador, políticas generales de emergencia/delegación/aprobación, autenticación/credenciales/sesiones, autorización de cada operación, habilitación, comunicaciones automáticas, atributos, métodos, datos y persistencia. CU-066/067 conserva alta/baja UsuarioRol; CU-068/069 alta/baja PermisoRol. Sin include/extend por compartir contexto o antecedencia temporal. Resto de PRC-016 y pausa DC-031 independientes.

## 3. Disparador y precondiciones

Disparador: solicitud administrativa de cambiar condiciones de una asignación UsuarioRol existente. Contexto de actuación identificable y referencias a relación y sujetos existentes. Facultad, suficiencia, identidad, naturaleza del cambio, admisibilidad y garantías se comprueban durante el flujo; iniciar no presume que estén resueltas. Asignación histórica o dada de baja no autoriza una reactivación encubierta.

## 4. Recorrido principal

1. Administrador solicita modificación; Sistema identifica relación/contexto y comprueba facultad específica.
2. Administrador precisa condiciones pretendidas y efecto temporal. Sistema recupera situación actual, reglas e histórico en alcance permitido y comprueba suficiencia e identidad.
3. Determina si corresponde a una modificación del mismo UsuarioRol. Una nueva relación, baja, reactivación u otra actuación ajena impide esta propuesta sin ejecutarla.
4. Valora condiciones, efectos y garantías aplicables. Si ya existe equivalente completo, conserva su reconocimiento sin modificar de nuevo.
5. Para nueva modificación presenta comparación anterior/propuesta y efectos. Administrador confirma o no confirma; no confirmación conserva decisión y comunica sin aplicar.
6. Tras confirmación revalida situación, sujetos, condiciones, reglas, garantías, propuesta y facultad actuales. Pérdida de sustento impide propuesta anterior.
7. Aplica condiciones admitidas al mismo UsuarioRol y conserva cambio, responsabilidad e histórico. Reúne modificación/equivalente y comprueba alcance conservado; comunica resultado o límites. Impedimentos previos conservan motivo/comunicación propios.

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

Éxito: modificación nueva o equivalente completo con mismo UsuarioRol, Usuario y Rol; condiciones, alcance, efecto, garantías aplicables, Fechas, origen, actor e histórico exigibles conservados. Puede interpretarse situación anterior/cambio/posterior sin reescribir el pasado. No alta, baja o reactivación implícitas ni cambio automático de otras asignaciones.

No confirmación o impedimento previo no aplica esta propuesta. Tras intento con límites, sólo se afirman hechos conocidos sin ausencia absoluta de efectos o reversión supuestas. Auditoria no sustituye histórico funcional. Comunicación posterior fallida no deshace una modificación válida.

## 7. Trazabilidad y representación UML

RF-SEG-001/002; RN-SEG-001/002/003/004/005; DOM-001 UsuarioRol/Configuracion y DOM-003 §12.9; PRC-016 §§3.3/3.7/3.8/4.4/8.17/8.19/8.43–8.49/9.14/14.11; DC-001 §§7.2/7.3/8.1. RF-CAL-001/006, RN-CAL-001/002 para temporalidad; RN-AUD-001/002/003/004 para histórico y auditabilidad; RF-CFG-005/RN-CFG-009 contextual cuando Tipo proceda. RF-000/DOM-002 mantienen 0.9 En revisión. Atribución administrativa expresa según CU-000 §9.5 bis.

Histórico H2: 03-INVENTARIO-CLASES.md reconoce UsuarioRol mientras Relaciones_Unificadas.md, Clase 36 — Rol §§9.1/9.2/9.4 dejó Usuario–Rol pendiente. Discrepancia tratada como apoyo y procedencia, no regla activa de modificación. Prevalecen DOM-003/DC-001, sin importar tabla usuario_rol, claves/índices, ramas fijas, atributos o métodos históricos. IFH/IFAR mantiene procedencia sin nueva fuente externa. La unidad se comprende desde fuentes activas.

Actor **Administrador del Sistema**, Use Case **Modificar las condiciones de una asignación de Rol a un Usuario**, Association sin nombre. Códigos documentales fuera de nombres/Documentation funcionales. Reutilizar Actor canónico; sin Actor por Rol, Configuracion, Auditoria o destinatario sin interacción. Sin include/extend/generalización confirmados.

**Documentation exacta del Use Case:**

> Permite al Administrador del Sistema modificar condiciones permitidas de un UsuarioRol concreto bajo facultad específica, conservando sus sujetos, identidad, garantías aplicables e histórico anterior y posterior, con propuesta confirmada y revalidada, sin ejecutar una nueva asignación, baja o reactivación de forma implícita.

**Documentation exacta de la Association:**

> El Administrador del Sistema solicita y precisa las nuevas condiciones de un UsuarioRol, confirma o no confirma la propuesta presentada y recibe el alcance conservado o sus límites bajo facultad específica de modificación.

DA-069 útil para aclarar identidad y naturaleza del cambio, garantías/admisibilidad, equivalencia, propuesta, confirmación/revalidación y conservación. DS evaluado conforme a DS-000 §§5/6.1: el orden funcional resulta comprensible sin colaboración temporal adicional suficientemente definida que aporte valor ahora. No se descarta por ausencia de externo; reevaluable ante mensajes, integración o efectos coordinados concretos. Sin servicio, proveedor o aprobador inventados ni identificador DS reservado.

Vista temática de seguridad futura con Actor/Use Case/Association reutilizados, sin UCD individual aislado o cambio prematuro de vista consolidada. CU en CU-01-seguridad-acceso y DA en 01-seguridad-y-acceso; guías separadas por tipo conforme a NOM-004, sin nuevos paquetes/modelos UML.

## 8. Aceptación y estado

Comprobar misma identidad/sujetos, condiciones modificables, naturaleza de actuación, facultad, garantías pertinentes, equivalencia completa, comparación confirmada/revalidada e histórico anterior/posterior. No reinterpretar una actuación ajena como modificación ordinaria ni garantizar capacidad universal.

**Primera consolidación 2026-10-18:** CU-070, DA-069 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36). Guía CU **0.1 — En elaboración**, con revisión documental completada y materialización/contraste temáticos futuros pendientes. Sin nuevo DS (§26.215).

## 9. Contraste material de DA-069

**Cierre material 2026-10-18:** DA-069 — Modificar las condiciones de una asignación de Rol a un Usuario, imagen y fav(5).xmi conformes: 33 nodos, dos particiones, 41 Control Flows y dieciocho guardas. Nombres, tipos, Documentation, pertenencias, extremos y guardas coinciden con fuente y guía. Sin correcciones materiales pendientes. CU-070, DA-069 y guías mantienen 0.1 En elaboración; pendientes revisión formal/global y fase En revisión guardada antes de primera consolidación (§26.214).

**Entrega contrastada:** DA-069 — Modificar las condiciones de una asignación de Rol a un Usuario.jpg y fav(5).xmi, recibidos el 2026-10-18. Imagen abierta y revisada independientemente. Sufijo automático del XMI no considerado error documental. Adjuntos conservados sin modificación.

**Contraste completo:** 33 nodos —un Initial Node, veinte Actions, nueve Decision Nodes, dos Merge Nodes y un Activity Final Node—, dos particiones, 41 Control Flows tanto en modelo como en representación y dieciocho guardas sí/no. Nombres, tipos, pertenencia de nodos a partición, extremos de todos los flujos y guardas coinciden con la fuente canónica. Documentation del diagrama, dos particiones y 33 nodos conforme. No se detectan flujos omitidos, adicionales o con nombre. Guía cotejada en sus 33 pasos con Documentation y propiedades locales y las 41 conexiones; no se utiliza la semejanza con otros diagramas como acreditación de DA-069.

Administrador del Sistema contiene Inicio, Solicitar modificación de condiciones de UsuarioRol, Precisar condiciones pretendidas y efecto temporal, Confirmar o no confirmar la modificación propuesta y ¿Confirma la modificación propuesta?; Sistema contiene los demás nodos. Se conserva la separación funcional de responsabilidades sin clases o servicios técnicos implícitos.

**Orden y recorridos:** facultad, contexto e identidad preceden a Determinar la naturaleza del cambio propuesto. ¿Corresponde modificar el mismo UsuarioRol? impide actuaciones ajenas antes de valorar propuesta, efectos y garantías. Condiciones equivalentes completas conducen a su reconocimiento y Merge Reunir modificación nueva o condiciones equivalentes sin aplicar nuevo cambio. Nueva propuesta se presenta antes de confirmar y revalidar; sólo continuidad válida alcanza Aplicar condiciones confirmadas al mismo UsuarioRol. Cambio, efecto, responsabilidad e histórico se conservan antes de reunir con equivalente y comprobar alcance. Seis impedimentos previos confluyen antes de conservar y comunicar motivo. No confirmación conserva decisión y comunica sin aplicar. Las cuatro comunicaciones de resultado, límites, no confirmación e impedimento alcanzan Fin con conexiones explícitas sin guarda.

Cada Action una entrada y una salida; decisiones una entrada y dos salidas sí/no; Merge de alternativas con una salida, sin sincronización. Inicio sin entrada; Fin con cuatro entradas y sin salida. Se conserva el grafo previamente comprobado con todos los nodos alcanzables y con continuación a Fin; sin Fork/Join, bucle, espera o interrupción definidos. Garantías pertinentes se valoran y revalidan antes de actuar, sin creación implícita de otra asignación o cambio de Configuracion. El histórico anterior/posterior no se sustituye por Auditoria o valores actuales; parcialidad no acredita éxito ficticio o reversión.

**Revisión visual independiente:** nombres íntegros y legibles, dieciocho guardas visibles, particiones delimitadas y cruces diferenciados de convergencias mediante trazado/saltos. Se siguen naturaleza del cambio, garantías, equivalente, confirmación/revalidación, seis impedimentos, no confirmación y cuatro comunicaciones finales sin recortes o ambigüedades relevantes. Sin ajustes gráficos pendientes. La imagen acredita legibilidad y el XMI campos/estructura; ninguno sustituye al otro.

**Estado:** contraste material cerrado, sin consolidación todavía. CU-070, DA-069 y guías conservan 0.1 En elaboración; siguientes revisión formal/global con fuentes vigentes y fase En revisión guardada antes de primera consolidación. No se requiere otra imagen o XMI mientras no cambie el modelo. Guía CU con futura materialización temática independiente. DS evaluado sin identificador nuevo; pausa DC-031 y cierres anteriores conservados. La conformidad se limita a DA-069, no al resto de diagramas de la exportación.


## 10. Revisión formal y global y primera consolidación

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
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: modificación permitida de condiciones del mismo UsuarioRol, con identidad e histórico propios. |
| 2 | existe un actor externo justificable; | Conforme | §§1/3/4: Actor externo solicita, precisa y confirma o no confirma la propuesta. |
| 3 | el actor principal está correctamente identificado; | Conforme | §§1/7: Administrador del Sistema atribuido expresamente según CU-000 §9.5 bis y facultad específica de modificación. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | §1: Usuario destinatario sin interacción propia; no se inventa Actor secundario. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | §7: sin Actor por Rol, Permiso, Configuracion, Auditoria o servicio interno. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §2: Actor/destinatario/asignador, Rol, función del dominio y Permiso diferenciados; asignar no acredita facultad de modificar. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §2: CU-066/067 cubre alta/baja UsuarioRol y CU-068/069 alta/baja PermisoRol; no modificación ordinaria de condiciones. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | §1 y PRC-016 §§3.3/4.4/8.19: cambio de condiciones con resultado autónomo, no un control trivial aislado. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | §2: no macrogestión de seguridad; nueva relación, sustitución de sujetos, baja y reactivación se excluyen. |
| 10 | el alcance está suficientemente delimitado; | Conforme | §2: una propuesta sobre UsuarioRol inequívoco, mismos sujetos, condiciones y efecto temporal admitidos. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3 y DA Inicio/Solicitar modificación: solicitud administrativa coherente con el comienzo. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | §3: contexto y referencias iniciales; facultad, identidad, naturaleza, admisibilidad y garantías se comprueban en el flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4: facultad, situación actual, naturaleza del cambio, valoración, equivalencia o propuesta, confirmación/revalidación y conservación. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5: condiciones equivalentes completas y no confirmación disponen de tratamientos propios. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5: actuación ajena e impedimentos previos diferenciados de no confirmación y límites tras posibles efectos. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6: condiciones conservadas con misma identidad, garantías e histórico; no aplicación previa y límites coherentes. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | §§4–6: resultados derivados sin alta/baja/reactivación implícitas ni autorización universal inferida. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7: RN-SEG-001/002/003/004/005, RN-AUD-001/002/003/004 y reglas temporales desde fuentes responsables. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | §7: RF-SEG-001/002 directos; RF-CAL-001/006 temporales; RF-CFG-005 contextual cuando Tipo proceda. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | §§1/7: PRC-016 es proceso principal; modificación manual delimitada no equivale al proceso completo. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | §2: UsuarioRol, Usuario, Rol, Configuracion, Estado y Fecha conservan significado DOM-001/003 y DC-001. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | §§2/6: Auditoria no Actor y complementa histórico de condiciones sin sustituirlo. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4 y DA: comunica condiciones conservadas, límites, no confirmación o impedimento. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | §§1/7: selección §26.212, inicio §26.213 y PRC-016 sustentan necesidad. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | §7: referencias responsables puntuales, sin reproducir íntegramente PRC o catálogos. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | §7: UsuarioRol funcional no crea relaciones include/extend ni notación Association Class automáticamente. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | §7: no include confirmado. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | §7: no extend confirmado. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | §2: acceso o asignación previos no crean include/extend; una actuación ajena se comunica sin ejecutarla como caso oculto. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | §7: sólo Association Actor–objetivo; sin relaciones decorativas. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | §2: sin frameworks, endpoints, controladores, bases de datos, atributos o métodos técnicos anticipados. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | §7: H2 se utiliza sólo como apoyo y contraste de intención relacional. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | §7: no importar tabla usuario_rol, claves/índices, ramas fijas, atributos o métodos históricos. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | §§1–7: comportamiento comprensible desde fuentes vigentes sin consultar el histórico. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | §7: vista temática de seguridad futura evaluada; sin UCD individual aislado. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | §7: DA-069 justificado por naturaleza del cambio, garantías, equivalencia, confirmación/revalidación e histórico. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | §7: DS evaluado conforme a DS-000 §§5/6.1. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | §7: sin colaboración temporal adicional suficientemente definida ahora; ausencia de externo no lo descarta y decisión reevaluable. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | §7: sujetos, términos o pasos no se convierten automáticamente en Actores, clases o mensajes. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía CU paso 1: reutilizar Actor canónico, sin acreditar materialización futura por el DA. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía CU pasos 2/3: crear o reutilizar Use Case y Association sin duplicación por vista. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | §7/guía CU: nombres, extremos y Documentation coinciden; Actor conserva Documentation general. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación de CU-070, no modificación de un caso previamente consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU e inventario §26.215 reflejan CU-070 Consolidado. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | Fase 0.1 En revisión guardada antes de primera versión 1.0 Consolidado según ARQ-000/NOM-001. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | §2: condiciones, identidad, Rol por defecto, ámbito, vigencia, Estado y Fecha mantienen significado vigente. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | §§2/5/6: sin pendiente esencial del objetivo; vista temática CU y políticas generales independientes. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | §§2/6/7: identidad, contexto e histórico conservan trazabilidad para evolución posterior. |
