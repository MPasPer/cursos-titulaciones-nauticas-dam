# CU-066 — Asignar un Rol a un Usuario

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-066 — Asignar un Rol a un Usuario |
| **Identificador** | CU-066 |
| **Versión** | 1.2 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-15 |
| **Última revisión** | 2026-10-16 |
| **Descripción** | Permite al Administrador del Sistema, bajo autorización específica, asignar un Rol existente a un Usuario existente mediante UsuarioRol con ámbito, condiciones y trazabilidad suficientes, sin duplicar asignaciones equivalentes ni confundir la asignación con autorización universal, habilitación funcional o validez de una operación. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · ARQ-000 · DOM-001 · DOM-002 · DOM-003 · RF-000 · PRC-016 · DC-001 · CU-001 · CU-002 · CU-003 · CU-004 · CU-005 · CU-023 · CU-031 · CU-032 · CU-033 · CU-034 · CU-052 · CU-066 · DA-065 |
| **Dependencias** | RF-SEG-001/002 · RN-SEG-001/002/003/004/005 · DOM-003 §§12.9/12.10/12.11 · PRC-016 §§8/9/14 · RF-CAL-001/006 · RN-CAL-001/002 · RN-AUD-001/002/003/004 · RF-CFG-005/RN-CFG-009 cuando Tipo proceda |
| **Palabras clave** | UsuarioRol, Usuario, Rol, seguridad, ámbito, vigencia, asignación, confirmación, histórico |


**Actualización terminológica 2026-10-16:** se utiliza «por defecto» para los valores de Configuracion. El UsuarioRol del Rol por defecto se mantiene diferenciado de la referencia configurada; Configuracion puede aportar valores por defecto para sus distintos ámbitos responsables. La corrección conserva reglas, participantes, orden, tipos, extremos y estructura de los diagramas, y actualiza nombres, guardas y Documentation cuando contenían la denominación anterior. Los cierres materiales previos acreditan la redacción exportada en aquel momento; la nueva rotulación y Documentation de DA-066 requieren traslado al modelo y recontraste antes de afirmar coincidencia exacta actual. DS-018 sigue 0.1 En elaboración y su construcción continúa con la guía corregida. DA-067 sigue 0.1 En elaboración; su paso de valoración de efectos usa ya «Rol por defecto». No se añade un DS de CU-068 ni se inicia diseño técnico de Configuracion.

---

## Índice

- [1. Objetivo y selección](#1-objetivo-y-selección)
- [2. Alcance y fronteras](#2-alcance-y-fronteras)
- [3. Disparador y precondiciones](#3-disparador-y-precondiciones)
- [4. Flujo principal](#4-flujo-principal)
- [5. Alternativas y límites](#5-alternativas-y-límites)
- [6. Postcondiciones e histórico](#6-postcondiciones-e-histórico)
- [7. Fuentes y representación UML](#7-fuentes-y-representación-uml)
- [8. Aceptación y estado](#8-aceptación-y-estado)
- [9. Revisión formal y global y primera consolidación](#9-revisión-formal-y-global-y-primera-consolidación)
  - [9.1. Criterios de CU-000 §25](#91-criterios-de-cu-000-25)
  - [9.2. Precisión del Rol por defecto configurado e impacto](#92-precisión-del-rol-por-defecto-configurado-e-impacto)

---

## 1. Objetivo y selección

Conservar una asignación manual nueva, admisible y acotada de un Rol existente a un Usuario existente mediante UsuarioRol, o identificar un equivalente completo ya conservado sin redundancia. La actuación debe permitir interpretar qué se asignó, a quién, con qué condiciones y alcance, cuándo y con qué origen y responsabilidad.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-01-seguridad-acceso |
| Actor principal | Administrador del Sistema bajo autorización efectiva específica para conceder la asignación y su alcance |
| Actores secundarios | Ninguno confirmado; Usuario destinatario es sujeto afectado, sin interacción externa propia definida |
| Proceso principal | PRC-016 — Gestionar asignaciones de seguridad |
| Resultados | Asignación nueva o equivalente completo y alcance conservados; límites de conservación; propuesta no confirmada; asignación impedida |

Selección en inventario §26.187 e inicio §26.188. RF-SEG-001/002, RN-SEG-002/005, DOM-003 §12.9, PRC-016 §§8.15/8.16 y DC-001 definen relación y capacidad de asignación. PRC-016 contiene varias actuaciones; este CU concreta únicamente el alta manual de UsuarioRol. Atribución al Administrador del Sistema adoptada expresamente por este CU conforme a CU-000 §9.5 bis por su responsabilidad sensible de administración de seguridad. PRC-016 identifica Usuario actor/asignador y no impone por sí solo ese nombre de Actor UML. Confirmación y revalidación son concreción del procedimiento, sin inventar RF o PRC adicionales.

## 2. Alcance y fronteras

Una propuesta conjunta de Rol, Usuario destinatario, ámbito, vigencia, Estado, Fechas funcionales, origen, asignador y demás condiciones exigibles. Sujetos existentes e inequívocos; no crear Persona, Usuario, Rol o Permiso dentro de la asignación. Cada UsuarioRol relaciona exactamente un Usuario y un Rol. Varios Roles permanecen independientes, sin Rol compuesto implícito ni sustitución automática de asignaciones anteriores.

Rol expresa seguridad, no función académica, profesional u organizativa. Instructor principal, conductor, Centro principal u otra función contextual no se convierte en Rol por su denominación; RN-SEG-004 mantiene conceptos, relaciones y Tipo cuando corresponda. Un nombre de Rol no demuestra su identidad, significado o conjunto de capacidades. No crear un catálogo cerrado de Roles ni asumir que Administrador del Sistema coincide con un Rol técnico de nombre idéntico.

Autorización del actor para conceder esta asignación se comprueba antes de consultar datos ajenos o aplicar. Precisar facultad sobre Usuario, Rol y alcance real, incluidas Empresas/contextos pertinentes. Nombre del actor, acceso autenticado o autorización de otra operación no concede potestad universal de asignación. Usuario destinatario, Usuario asignador y Usuario actor se distinguen; si coinciden, comprobar reglas aplicables sin prohibición o excepción universal inventadas. No crear jerarquía de administradores, delegación universal, segundo aprobador, solicitud separada o revisión múltiple ausentes. Regla o facultad esencial desconocida impide la propuesta sin presumir permiso.

Ámbito sólo si está admitido: Empresa, Centro, Acta, periodo u otro contexto sustentado. No asumir alcance global por omisión, pertenencia automática a todas las Empresas o propagación a sus Usuarios. PRC-016 §8.8 diferencia dónde tiene significado una restricción de UsuarioRol/PermisoRol; este alta no duplica artificialmente ámbito ni modifica PermisoRol. Una condición sin límite explícito requiere significado conocido permitido, no una suposición de ausencia de restricciones.

Estado, vigencia, Fecha de asignación y existencia histórica son distintos. RF-CAL-001/006 y PRC-016 §§8.9–8.11 conserva Fechas mediante Fecha/Tipo con naturaleza y precisión pertinentes; no sustituirlas por marcas técnicas ni imponer extremos exactos, zona horaria, inicio inmediato o Estado activo universales. Vigencia futura no otorga capacidad actual ni implica agenda o ejecución automática. Aplicación histórica sólo cuando tenga fundamento permitido, sin reconstruir autorización pasada desde el estado actual ni inventar una regla universal de retroactividad.

RN-SEG-002, DOM-003 §12.9 y DC-001 §7.2 exige al menos un Rol aplicable por Usuario. No rebajar multiplicidad ni presumir asignaciones no conservadas. El Rol por defecto indicado en Configuracion deberá estar efectivamente asignado y aplicable según RN-SEG-002 y PRC-016 §8.17. Conceder el Rol adicional no elimina ni sustituye automáticamente esa asignación por defecto. Este caso no crea Usuario, resuelve su asignación inicial automática o el primer administrador; la garantía del Rol por defecto al dar de baja otra asignación pertenece a la actuación de baja. Un contexto inicial o excepcional debe estar permitido y suficientemente identificado por su fuente responsable; una asignación futura no satisface por sí sola una obligación actual. La obligación no implica reemplazar un Rol existente al añadir otro. Bajas y retirada del último Rol conservan objetivos/control propios.

Equivalencia según PRC-016 §§8.15/9.3: mismo Usuario/Rol, necesidad funcional, ámbito, vigencia, Estado y contexto realmente conservados. No basta pareja nominal o una relación histórica fuera de aplicación. No reactivar, ampliar o corregir una asignación para aparentar equivalencia ni duplicar para eludir mantenimiento. Asignación distinta sólo cuando su fundamento y condiciones la distingan admisiblemente; no imponer una regla de unicidad universal por nombres o por pareja sin contexto. Identidad existente con información o condiciones diferentes requiere actuación responsable ajena al alta.

La propuesta nueva se presenta con sujetos, Rol, condiciones, ámbito, vigencia, alcance y efectos interpretables. El Administrador confirma o no confirma esa propuesta concreta. Confirmación no subsana incompatibilidad o falta de autorización. Revalidación antes de crear comprueba sujetos, Rol, reglas, propuesta confirmada, antecedentes, facultad de asignación y alcance actuales. Cambio esencial o equivalente surgido impide propuesta anterior sin sobrescribir, duplicar o ampliar silenciosamente; otra propuesta requiere valoración/confirmación propias. Sin bloqueo, transacción, rollback, bucle o reintento técnico impuestos.

Una asignación conservada no acredita por sí sola autorización positiva para cualquier operación. La autorización efectiva depende de UsuarioRol aplicable, Rol, PermisoRol, Permiso, ámbito, vigencia, Estado y demás condiciones. Habilitación funcional mediante Configuracion y validez de la operación permanecen distintas; no insertar Configuracion como eslabón artificial de la cadena de seguridad ni declarar inválida una asignación sólo porque una funcionalidad esté deshabilitada. No se ejecutan operaciones protegidas para probar permisos durante este alta. RF-CFG-005/RN-CFG-009 aplica sólo a clasificaciones realmente necesarias, por ejemplo Fechas/Estado cuando proceda, sin fijar ramas, niveles, opciones o seleccionabilidad universales. Añadir una etiqueta Tipo no crea Rol, Permiso o capacidad nueva.

RF-SEG-002/RN-SEG-005 y RN-AUD-001/002/003/004 exige conservar alcance, condiciones, origen, Usuario actor/asignador e histórico necesarios para reconstruir la asignación. Auditoria complementa y no sustituye UsuarioRol e histórico funcional. Solicitud, confirmación, creación y conservación efectiva se distinguen. Fallo o parcialidad esenciales no acreditan completitud, ausencia absoluta de efectos o reversión; comunicar límites no suple una obligación esencial ausente. Un fallo de comunicación no borra una asignación válidamente conservada. Registro actual no reescribe autorización histórica ni actuaciones anteriores.

Fuera crear/modificar Usuario, Persona, Rol o Permiso; mantener PermisoRol; modificar, dar de baja o reactivar UsuarioRol; administración masiva, provisión/primer administrador, asignación automática, política general de delegación/aprobaciones, autenticación, credenciales, sesiones, autorización de cada operación, habilitación/Configuracion, funciones del dominio, comunicaciones automáticas, permisos/políticas ausentes, clases nuevas, datos y persistencia. CU-001 a CU-005, CU-023/052 y CU-031 a CU-034 conservan acceso/credenciales, configuración y auditabilidad. No include/extend por compartir seguridad o preceder a una actuación protegida. Resto de PRC-016 sigue pendiente independiente; pausa de DC-031 conservada.

## 3. Disparador y precondiciones

Administrador del Sistema solicita asignar un Rol a un Usuario e identifica sujetos, necesidad y alcance propuesto.

Referencias a Usuario/Rol existentes y contexto permiten iniciar comprobaciones. Existencia efectiva, correspondencia, autorización específica, suficiencia, admisibilidad, equivalencia y condiciones actuales se verifican en flujo. No presuponer potestad de concesión por estar autenticado ni crear sujetos/reglas para continuar. Credenciales o secretos del destinatario no forman parte de la información necesaria de esta actuación.

## 4. Flujo principal

1. Administrador solicita asignación. Sistema identifica Usuario/Rol y contexto y comprueba facultad específica de asignación en el alcance propuesto.
2. Administrador precisa condiciones, ámbito, vigencia y origen. Sistema recupera sujetos, reglas, condiciones y asignaciones previas permitidas; comprueba suficiencia esencial.
3. Sistema contrasta identidad de sujetos y naturaleza de seguridad del Rol. Valora admisibilidad conjunta y diferenciación frente a mantenimiento, funciones del dominio, ámbito/vigencia no sustentados o facultad insuficiente.
4. Ante equivalente completo aplicable, conserva trazabilidad sin duplicación. Ante propuesta nueva, presenta Usuario/Rol, condiciones y alcance para confirmación expresa. No confirmación conserva decisión/motivo permitido y se comunica sin aplicar la propuesta.
5. Si confirma, Sistema revalida propuesta, sujetos/Rol, reglas, autorización, antecedentes y alcance antes de crear. Cambio esencial, indeterminación o equivalente surgido impide la propuesta anterior sin sobrescribir o ampliar.
6. Sistema registra UsuarioRol nuevo para exactamente un Usuario/Rol, conserva condiciones, origen, asignador, Fechas e histórico/trazabilidad exigibles. Reúne nuevo/equivalente, comprueba conservación y comunica alcance o límites. Impedimentos conservan motivo/trazabilidad y comunicación propios.

No confirmación voluntaria previa es distinta de impedimento, fallo, cancelación o reversión posteriores. Confirmación se exige para crear la nueva asignación sensible, no para atribuir una creación ficticia a un equivalente ya conservado. Sin bucle, espera o interrupción definidos. Conservar asignación no equivale a establecer sesión o ejecutar una operación del destinatario.

## 5. Alternativas y límites

| Situación | Tratamiento |
| --- | --- |
| Facultad de asignación ausente o indeterminada | Impedir sin presumir delegación o privilegio universal |
| Usuario/Rol o contexto esenciales insuficientes | No crear sujetos, reglas o identidades ficticias |
| Función del dominio presentada como Rol | Impedir esta propuesta; mantener objetivo funcional responsable |
| Ámbito, vigencia, Estado o condiciones no sustentados | No convertir omisión/desconocimiento en permiso global o inmediato |
| Actor y destinatario coinciden | Valorar reglas específicas, sin prohibición o excepción universal supuestas |
| Asignación equivalente completa y aplicable | Conservar trazabilidad sin redundancia o reactivación |
| Relación previa que requiere modificación/reactivación | Mantener objetivo independiente, sin eludirlo mediante alta |
| Propuesta nueva no confirmada | Conservar decisión y comunicar; no crear UsuarioRol por esa propuesta |
| Cambio esencial antes de crear | Impedir propuesta anterior; nueva propuesta exige valoración/confirmación propias |
| Conservación parcial, fallida o indeterminada | Comunicar alcance conocido/límites, sin afirmar completitud o reversión automática |

## 6. Postcondiciones e histórico

Con conservación exigible acreditada, UsuarioRol nuevo o equivalente aplicable mantiene sujetos, condiciones, fundamento/alcance, origen/asignador, Fechas e histórico/trazabilidad exigibles. No se deduce autorización universal, acceso inmediato, funcionalidad habilitada, operación válida, nueva sesión o cambio de credenciales.

No confirmación previa no crea asignación por esa propuesta. Impedimento no modifica ni reactiva relaciones existentes. Parcialidad/fallo/indeterminación esencial no acredita completitud ni ausencia absoluta de efectos; conservar lo válido conocido, identificar límites y mantener responsabilidad de otra actuación cuando corresponda. Fallo posterior de comunicación no deshace conservación válida. Histórico funcional independiente de Auditoria; asignaciones actuales no reinterpretan autorizaciones o actuaciones anteriores.

## 7. Fuentes y representación UML

RF-SEG-001/002 y RN-SEG-001/002/003/004/005 fundamentan UsuarioRol, diferenciación de funciones, autorización y trazabilidad. DOM-001 UsuarioRol/Rol, DOM-003 §§12.9–12.11 y DC-001 conservan identidades/multiplicidades. PRC-016 §§8.1–8.18/9.3/9.4 define necesidad, sujetos, ámbito, vigencia, origen, equivalencia y creación; §§8.43–8.46/14 para histórico. RF-CAL-001/006 y RN-CAL-001/002 conserva temporalidad funcional; RN-AUD-001/002/003/004 histórico/auditoría y origen. RF-CFG-005/RN-CFG-009 sólo cuando clasificaciones transversales procedan. CU-000 §9.5 bis y atribución expresa de este CU para Administrador del Sistema.

Histórico H2 03-INVENTARIO-CLASES.md y Relaciones_Unificadas.md, Clase 36 — Rol §§9.1/9.2/9.4, bajo 99-historico/migracion-v2/, como contraste: reconocía perfiles/PermisoRol y relación Usuario–Rol aún pendiente. No afirmar que UsuarioRol ya estuviera estructuralmente cerrada entonces ni importar tabla usuario_rol, claves, índices, rama 610100, niveles fijos o actores antiguos. Autoridad vigente DOM/PRC/DC; procedencia en inventario §26.187.

Actor **Administrador del Sistema**, Use Case **Asignar un Rol a un Usuario**, Association sin nombre. Usuario destinatario como sujeto, no Actor secundario sin interacción directa. Sin include, extend o generalización confirmados. Códigos documentales fuera de nombres/Documentation funcionales.

**Documentation exacta del Use Case:**

> Permite al Administrador del Sistema, bajo autorización específica, asignar un Rol existente a un Usuario existente mediante UsuarioRol con ámbito, condiciones y trazabilidad suficientes, sin duplicar asignaciones equivalentes ni confundir la asignación con autorización universal, habilitación funcional o validez de una operación.

**Documentation exacta de la Association Administrador del Sistema → Asignar un Rol a un Usuario:**

> El Administrador del Sistema solicita y precisa una asignación de Rol a un Usuario, confirma o no confirma la propuesta y recibe el alcance conservado o sus límites bajo autorización específica, sin adquirir facultad universal para conceder Roles o ejecutar operaciones protegidas.

DA-065 útil para separar autorización de concesión, suficiencia/correspondencia, admisibilidad/equivalencia, confirmación, revalidación y conservación, con no confirmación, impedimento y límites propios. Particiones Administrador del Sistema y Sistema; sin concurrencia o espera definidas.

DS evaluado según DS-000 §§5/6.1: el orden significativo de propuesta/confirmación, revalidación, creación e histórico queda explícito en DA. No se ha concretado una colaboración temporal adicional entre responsabilidades que aporte claridad suficiente ahora. No inventar servicio de autorización, directorio externo, segundo aprobador o proveedor para justificar lifelines. Ausencia de sistema externo no excluye DS; reevaluar si se concretan mensajes relevantes, integración o efectos coordinados. Sin identificador reservado. Futura vista temática de seguridad puede incorporar estos elementos cuando resulte útil, reutilizando los canónicos; sin UCD individual aislado ni cambio de vista consolidada por el mero inicio documental.

CU en CU-01-seguridad-acceso y DA en 01-seguridad-y-acceso por administración funcional de asignaciones de seguridad. Guías por tipo; rutas en inventario §26.188, sin nuevos grupos o cambios de paquetes/modelos UML.

## 8. Aceptación y estado

Comprobar Usuario/Rol existentes e inequívocos, naturaleza real de seguridad, necesidad/facultad de asignación y alcance, condiciones/temporalidad suficientes, equivalencia funcional sin redundancia, confirmación de propuesta nueva y revalidación antes de crear. Conservar UsuarioRol con información, Fechas/origen/asignador e histórico exigibles. Diferenciar intento, asignación conservada, autorización para una operación, habilitación funcional y validez del dominio.

**Primera consolidación 2026-10-16:** CU-066, DA-065 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36); no confirmación previa diferenciada de fallos en criterio 25. Guía CU **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste pendientes. Sin correcciones materiales pendientes en DA-065 ni nuevo DS.

## 9. Revisión formal y global y primera consolidación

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

### 9.1. Criterios de CU-000 §25

| Nº | Criterio literal | Resultado | Evidencia |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: asignación manual acotada de Rol existente a Usuario existente mediante UsuarioRol. |
| 2 | existe un actor externo justificable; | Conforme | §§1/3: actor externo solicita, precisa y confirma la propuesta. |
| 3 | el actor principal está correctamente identificado; | Conforme | §§1/7: Administrador del Sistema atribuido expresamente según CU-000 §9.5 bis, sin facultad universal. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | §§1/7: destinatario es sujeto afectado; no interacción propia que justifique Actor secundario. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | §7: Actor administrativo externo; sin Actor Rol, Permiso, Auditoria o componente interno. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §2: Usuario destinatario/asignador/actor y papel administrativo diferenciados de Roles/Permisos. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §§1/2: CU-001 a CU-005, CU-023/052 y CU-031 a CU-034 tienen objetivos distintos; índice sin asignación autónoma previa. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | §1: PRC-016 §§8.15/8.16 define gestión de una asignación con resultado propio; no simple control extraído de otro caso. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | §2: no absorbe mantenimiento de Usuario/Rol/Permiso, PermisoRol o gobierno completo de seguridad. |
| 10 | el alcance está suficientemente delimitado; | Conforme | §2: una propuesta manual, sujetos existentes y alcance definido; fronteras explícitas. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3 y DA N01/N02: solicitud manual inicia el comportamiento. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | §3: referencias/contexto iniciales; existencia, facultad, suficiencia y admisibilidad se comprueban en flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4: solicitud, controles, equivalencia o propuesta confirmada/revalidada y conservación. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5: equivalente completo y no confirmación previa con tratamiento propio. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5: facultad/identidad/condiciones insuficientes y cambio esencial impiden; conservación incompleta comunica límites. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6: nueva/equivalente, no confirmada, impedida y limitada coherentes con recorrido. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | §§4–6: resultados y límites derivables sin inferir autorización universal. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7: RN-SEG-001 a RN-SEG-005, RN-CAL-001/002 y RN-AUD-001 a RN-AUD-004 referenciadas a DOM-002. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | §7: RF-SEG-001/002 directos, RF-CAL-001/006 temporales, RF-CFG-005 contextual si procede. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | §§1/7: PRC-016 como proceso principal; este CU cubre sólo alta manual UsuarioRol. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | §2: UsuarioRol, Rol, PermisoRol, ámbito, vigencia y autorización mantienen significado DOM-001/003 y DC-001. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | §§2/6: Auditoria no Actor y no sustituye histórico funcional UsuarioRol. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4 y DA N24/N25/N27/N30: comunicación de resultado, límites, no confirmación e impedimento. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | §§1/7: selección §26.187, inicio §26.188 y fuentes explican necesidad autónoma. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | §7: trazabilidad puntual, sin duplicar íntegramente PRC o requisitos. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | §7: relación funcional con seguridad no implica include/extend. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | §7: no relación include definida. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | §7: no relación extend definida. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | §2: asignar previamente no obliga a relación UML con cada operación protegida. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | §7: Association actor–objetivo suficiente; sin relaciones decorativas. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | §2: sin framework, endpoint, controlador, base de datos o diseño técnico anticipados. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | §7: fuentes H2 sólo contraste; relación Usuario–Rol histórica aún pendiente, no autoridad activa. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | §7: no importar actores, tabla usuario_rol, claves, índices o rama histórica 610100. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | §§1–7: significado activo autosuficiente desde DOM/RF/RN/PRC/DC. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | §7: futura vista temática de seguridad evaluada, sin UCD individual aislado. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | §7: DA-065 justificado por controles, confirmación y conservación. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | §7: DS reevaluado conforme a DS-000 §§5/6.1. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | §7: no DS por ahora con justificación de valor temporal adicional insuficiente. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | §7: sujetos textuales no se convierten automáticamente en Actores o clases nuevas. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía CU paso 1: reutilizar Administrador del Sistema canónico; futura materialización no acreditada. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía CU pasos 2/3: crear o reutilizar Use Case/Association en vistas, sin duplicación. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | §7 y guía CU: nombres y Documentation coincidentes; Actor conserva descripción general canónica. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación, sin modificación de caso previamente consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | README CU: fila CU-066 e informe de cierre coordinados. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | Cabecera/historial: fase 0.1 En revisión guardada antes de 1.0 Consolidado según NOM-001/ARQ-000. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | §§2/7: terminología de UsuarioRol, Rol, Permiso y elemento asociado coherente. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | §§2/5/6: sin pendiente esencial; políticas generales y materialización CU futura mantienen responsabilidad propia. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | §§2/6/7: conserva identidad, alcance, trazabilidad y fronteras para evolución posterior. |

### 9.2. Precisión del Rol por defecto configurado e impacto

**Evolución compatible 2026-10-16 — 1.1 Consolidado:** el usuario del proyecto concreta que Configuracion indica el Rol por defecto; se asigna mediante UsuarioRol al crear el Usuario y se garantiza activo y aplicable al dar de baja asignaciones. Incorporado en DOM-001 UsuarioRol/Configuracion, RN-SEG-002, DOM-003 §12.9, RF-SEG-001 y PRC-016 §8.17. Esta precisión sustituye cualquier interpretación anterior de ausencia de una regla de asignación por defecto. Conceder otro Rol no suprime automáticamente la asignación por defecto. La referencia de Configuracion no sustituye UsuarioRol ni PermisoRol, ni asegura por sí sola autenticación o autorización universal.

Revisado alcance de CU-066: continúa siendo alta manual de otro Rol, no creación de Usuario ni procedimiento de baja. No cambia Actor, disparador, resultados, Association ni Documentation UML. DA-065 y guía DA mantienen sus nombres, Documentation, particiones, nodos, flujos y guardas: admisibilidad y revalidación ya contemplan las reglas vigentes y no retiran otros Roles. No se requiere reconstrucción o un nuevo contraste XMI por esta precisión textual. Guía CU mantiene 0.1 En elaboración y su futura materialización temática pendiente. DC-001 conserva clases, multiplicidades y Documentation válidas. Pausa de DC-031 mantenida; la representación interna de Configuracion sigue diferida.

Revisión por impacto conforme a CU-000 §25 criterio 43, NOM-001 §14.5 y marcos vigentes: criterio 43 aplicable y conforme para esta evolución. Los resultados de §9.1 describen la primera consolidación 1.0; no se reescribe ese hito como revisión posterior. Los demás criterios mantienen su conclusión tras comprobar propósito, fuentes, alcance, coherencia CU/DA/guías, terminología, trazabilidad, versiones, enlaces y pendientes. Sin cambios de comportamiento UML ni nueva dependencia include/extend o DS. La evolución 1.1 no consolida RF-000 o DOM-002, que permanecen en revisión.
