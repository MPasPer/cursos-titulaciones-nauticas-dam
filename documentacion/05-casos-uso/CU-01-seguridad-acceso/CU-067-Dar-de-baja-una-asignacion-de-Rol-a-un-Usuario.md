# CU-067 — Dar de baja una asignación de Rol a un Usuario

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-067 — Dar de baja una asignación de Rol a un Usuario |
| **Identificador** | CU-067 |
| **Versión** | 1.2 |
| **Estado** | Consolidado |
| **Autor** | Miguel Ángel Pastora Pereila |
| **Fecha de creación** | 2026-10-16 |
| **Última revisión** | 2026-10-17 |
| **Descripción** | Permite al Administrador del Sistema dar de baja una asignación concreta de Rol a un Usuario bajo autorización específica, garantizando la asignación efectiva del Rol por defecto indicado en Configuracion, con propuesta confirmada y revalidada y conservación del histórico, sin eliminar la relación ni atribuir pérdida universal de capacidades. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · ARQ-000 · DOM-001 · DOM-002 · DOM-003 · RF-000 · PRC-016 · DC-001 · CU-066 · CU-067 · DA-066 · DS-018 |
| **Dependencias** | RF-SEG-001/002 · RN-SEG-001/002/003/004/005 · DOM-003 §§12.1/12.3/12.9 · PRC-016 §§8.17/8.20/9.5 · RF-CAL-001/006 · RN-AUD-001/002/003/004 · RF-CFG-005/RN-CFG-009 cuando Tipo proceda |
| **Palabras clave** | UsuarioRol, Rol por defecto, Configuracion, baja, ámbito, vigencia, histórico |


**Actualización terminológica 2026-10-16:** se utiliza «por defecto» para los valores de Configuracion. El UsuarioRol del Rol por defecto se mantiene diferenciado de la referencia configurada; Configuracion puede aportar valores por defecto para sus distintos ámbitos responsables. La corrección conserva reglas, participantes, orden, tipos, extremos y estructura de los diagramas, y actualiza nombres, guardas y Documentation cuando contenían la denominación anterior. Los cierres materiales previos acreditan la redacción exportada en aquel momento; la nueva rotulación y Documentation de DA-066 requieren traslado al modelo y recontraste antes de afirmar coincidencia exacta actual. DS-018 sigue 0.1 En elaboración y su construcción continúa con la guía corregida. DA-067 sigue 0.1 En elaboración; su paso de valoración de efectos usa ya «Rol por defecto». No se añade un DS de CU-068 ni se inicia diseño técnico de Configuracion.


**Contraste material cerrado 2026-10-17:** imagen DS-018 — Dar de baja una asignación de Rol a un Usuario(1).jpg y fav(20261017-112754).xmi conformes. Cinco participantes, 50 mensajes —22 síncronos y 28 replies—, siete alt y quince guardas. Extremos 16/17 y seis Documentation corregidos; pertenencia estructural de ambos eventos de los mensajes conforme. Barras de activación automáticas aceptadas como presentación conceptual, sin cantidad fija exigible ni cambios de comportamiento. DS-018 y guía mantienen 0.1 En elaboración; pendientes revisión formal/global y fase En revisión antes de primera consolidación (§26.202).

**Primera consolidación 2026-10-17:** DS-018 y su guía **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada y revisión formal/global completada. Los 45 criterios de DS-000 §17 resultan conformes, con evidencia individual en DS-018 §12. Contraste material cerrado con la imagen corregida y fav(20261017-112754).xmi. Este estado sustituye los pendientes de DS-018 de las notas anteriores (§26.203).

**Cierre editorial 2026-10-17:** imagen DA-066 — Dar de baja una asignación de Rol a un Usuario(1).jpg y fav(2).xmi conformes. Confirmados los once nombres y las veintiocho Documentation actualizados con la terminología por defecto. Coinciden 35 nodos, dos particiones, 44 flujos y veinte guardas; sin diferencias pendientes. CU-067, DA-066 y guía DA mantienen 1.2 Consolidados. Este cierre sustituye el pendiente de §26.206; la lista de guía §3.5 queda como antecedente cumplimentado (§26.207).

---

## Índice

- [1. Objetivo y selección](#1-objetivo-y-selección)
- [2. Alcance y fronteras](#2-alcance-y-fronteras)
- [3. Disparador y precondiciones](#3-disparador-y-precondiciones)
- [4. Recorrido principal](#4-recorrido-principal)
- [5. Alternativas e impedimentos](#5-alternativas-e-impedimentos)
  - [5.1. Impedimento anterior a modificar asignaciones](#51-impedimento-anterior-a-modificar-asignaciones)
  - [5.2. Equivalencia completa](#52-equivalencia-completa)
  - [5.3. No confirmación previa](#53-no-confirmación-previa)
  - [5.4. Garantía de la asignación por defecto no conservada o cambio tras establecerla](#54-garantía-de-la-asignación-por-defecto-no-conservada-o-cambio-tras-establecerla)
  - [5.5. Límites después de aplicar](#55-límites-después-de-aplicar)
- [6. Postcondiciones y garantías](#6-postcondiciones-y-garantías)
- [7. Trazabilidad y representaciones](#7-trazabilidad-y-representaciones)
- [8. Aceptación y estado](#8-aceptación-y-estado)
- [9. Revisión formal y global y primera consolidación](#9-revisión-formal-y-global-y-primera-consolidación)
  - [9.1. Criterios de CU-000 §25](#91-criterios-de-cu-000-25)
  - [9.2. Reevaluación e incorporación de DS-018](#92-reevaluación-e-incorporación-de-ds-018)
  - [9.3. Primera revisión material de DS-018](#93-primera-revisión-material-de-ds-018)
  - [9.4. Cierre material de DS-018](#94-cierre-material-de-ds-018)
  - [9.5. Primera consolidación de DS-018](#95-primera-consolidación-de-ds-018)
  - [9.6. Recontraste editorial pendiente de DA-066](#96-recontraste-editorial-pendiente-de-da-066)
  - [9.7. Cierre editorial de DA-066](#97-cierre-editorial-de-da-066)

---

## 1. Objetivo y selección

Dar de baja una asignación UsuarioRol existente y concreta, conservando su identidad histórica y garantizando el Rol general o Rol por defecto activo indicado en Configuracion. La baja no elimina el Rol, el Usuario ni todas sus capacidades: otras asignaciones válidas pueden seguir concediéndolas.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-01-seguridad-acceso |
| Actor principal | Administrador del Sistema, con facultad específica sobre baja y garantía de la asignación por defecto necesaria en su alcance |
| Actores secundarios | Ninguno confirmado; Usuario destinatario es sujeto afectado sin interacción externa propia definida |
| Proceso principal | PRC-016 — Gestionar asignaciones de seguridad |
| Resultados | Baja nueva o equivalente y Rol por defecto conservados; límites; no confirmación; impedimento |

Selección en inventario §26.191 y decisión del usuario sobre Rol por defecto configurado en §26.192. Inicio en §26.193. RN-SEG-002, RF-SEG-001/002, DOM-003 §12.9 y PRC-016 §§3.4/4.5/8.17/8.20/9.5 fundamentan resultado y garantía. Atribución administrativa expresa conforme a CU-000 §9.5 bis; PRC-016 identifica Usuario actor y no impone por sí solo ese nombre UML.

## 2. Alcance y fronteras

Una propuesta manual conjunta de baja y garantía de la asignación por defecto sobre una asignación inequívoca. Identificar UsuarioRol y sus sujetos, motivo cuando proceda, ámbito, Estado, vigencia, Fecha y efectos admitidos. No seleccionar sólo por nombre de Rol o pareja Usuario–Rol: pueden existir asignaciones contextuales diferentes. No crear Persona, Usuario, Rol o Permiso. No eliminar físicamente UsuarioRol para representar baja. Cada relación conserva exactamente un Usuario y un Rol y las multiplicidades de DC-001; no se añade relación directa Usuario–Rol.

El Rol por defecto se resuelve desde Configuracion aplicable según sus reglas vigentes, incluida precedencia cuando corresponda. Debe ser existente, válido y suficientemente definido para su función por defecto, sin inventar catálogo o Permisos. La garantía requiere UsuarioRol por defecto efectivo, activo y aplicable después de la baja. Conservar la asignación válida existente o establecerla cuando resulte necesario antes de completar la baja; conocer el valor configurado no acredita asignación. Si se intenta retirar la propia cobertura de la asignación por defecto sin otra cobertura de la asignación por defecto válida, la propuesta es inadmisible. Un Rol histórico, caducado o sólo futuro no basta. Otros Roles se conservan independientes y no forman un Rol compuesto.

La facultad del actor debe cubrir baja, sujetos, alcance y establecimiento de la asignación por defecto si procede. Acceso autenticado o nombre del actor no otorgan facultad universal. Actor, destinatario y asignador se distinguen; si coinciden se aplican reglas responsables, sin permiso/prohibición universal de autorretirada, jerarquía técnica, política de último administrador, delegación o segundo aprobador inventados. La garantía de la asignación por defecto es regla funcional de RN-SEG-002, no concesión discrecional de otro Rol dentro de un macrocaso. No iniciar CU-066 como include obligatorio. Falta de regla o facultad esencial impide la actuación; confirmación no la subsana.

Una baja ya conservada sólo equivale si coinciden asignación, condiciones, efecto temporal, contexto, trazabilidad e histórico exigibles y Rol por defecto actualmente garantizado. No repetir, cambiar Fecha o ampliar efectos para aparentar equivalencia. Baja anterior incompleta o distinta requiere mantenimiento responsable, no segunda baja ficticia. La falta de cobertura de la asignación por defecto en un antecedente no permite reconocer equivalencia completa ni reparar silenciosamente el histórico.

Presentar efectos de baja y la conservación o asignación por defecto necesaria antes de confirmación expresa de la propuesta conjunta. La no confirmación termina antes de modificar asignaciones. Revalidar inmediatamente antes de aplicar sujetos, asignación, Configuracion, Rol por defecto, otras asignaciones, facultad y propuesta. Cambio esencial o por defecto configuración distinta invalida propuesta anterior; no aplicar alcance nuevo sin valoración y confirmación propias. Si se establece el Rol por defecto, verificar después su conservación efectiva y que la baja continúa admisible antes de efectuarla. Un fallo/indeterminación en esa garantía conduce a límites sin ejecutar la baja prevista; no atribuir ausencia absoluta de efectos, pues podría haberse conservado parte de la asignación por defecto. No se imponen transacción, rollback, bloqueo, cola o automatismo técnico.

Separar Fecha funcional, Estado, vigencia y marcas técnicas. Efecto temporal conforme a reglas responsables, sin imponer baja inmediata, agenda, retroactividad o zona horaria universales. Fecha/Tipo con significado y precisión adecuados. Clasificaciones mediante Tipo sólo cuando proceda, conforme a RF-CFG-005/RN-CFG-009, sin ramas o niveles históricos fijos; etiquetas iguales en ramas diferentes no son identidad duplicada por sí solas. Ampliar una etiqueta no crea Rol o Permiso.

La baja deja de conceder capacidades a través de la asignación afectada en el alcance admitido. Otras asignaciones válidas pueden sustentar las mismas capacidades. Configuracion indica el Rol por defecto, pero la autorización sigue UsuarioRol → Rol → PermisoRol → Permiso y condiciones aplicables. No confundir Rol por defecto con autenticación garantizada, autorización universal, habilitación funcional o validez de una operación. No cerrar sesión, cambiar credenciales, desactivar Usuario o probar operaciones protegidas. CU-001 a CU-005 conserva acceso y credenciales; CU-023/052 configura sus ámbitos sin convertirse en paso obligatorio.

Conservar situación anterior/posterior, efecto, Fechas, causa cuando proceda, origen y actor real de baja y asignación por defecto necesaria. Auditoria complementa UsuarioRol e histórico funcional. Baja no reescribe permisos pasados ni actuaciones anteriores; no deshace funciones de Instructor, participaciones, Actas, Resultados o hechos académicos. Fallo, parcialidad o indeterminación esenciales no acreditan completitud, ausencia de efectos o reversión; comunicar lo conocido. Fallo de comunicación posterior no deshace una baja válida. Cambiar el Rol por defecto configurado no migra automáticamente Usuarios ni reinterpreta el pasado.

Fuera alta de Usuario y asignación por defecto inicial, primer administrador, concesión discrecional de Roles, modificación general, ampliación, sustitución o reactivación de asignaciones, mantenimiento de Rol/Permiso/PermisoRol, baja masiva, políticas de emergencia, sesiones, credenciales, configuración del valor por defecto, comunicaciones automáticas, clases nuevas, atributos, métodos, datos y persistencia. El Rol por defecto necesario en esta baja sí forma parte de la garantía conjunta. DC-031 permanece pausado: se usa una responsabilidad conceptual de Configuracion sin adelantar su representación interna.

## 3. Disparador y precondiciones

Disparador: solicitud administrativa de que una asignación concreta deje de resultar aplicable. Contexto de actuación identificable y sujetos existentes; suficiente información y facultad para acceder a su contexto permitido. Las comprobaciones pueden detectar impedimentos: no se presume que autorización, Rol por defecto o admisibilidad estén resueltos sólo por iniciar el caso.

El alta de Usuario y su asignación inicial por defecto son antecedentes posibles fuera de este CU, sin relación include. No es necesario que el actor sea otra Persona distinta del destinatario por regla universal; tampoco se presume autorización si coinciden.

## 4. Recorrido principal

1. El Administrador solicita la baja; el Sistema identifica asignación y contexto y comprueba facultad específica.
2. El Administrador precisa condiciones, motivo pertinente y efecto temporal. El Sistema recupera asignaciones, reglas y Configuracion en alcance permitido y comprueba suficiencia e identidad.
3. El Sistema resuelve el Rol por defecto configurado y comprueba referencia válida y condiciones interpretables.
4. Valora conjuntamente baja, Rol por defecto y facultad de garantía. Si existe baja equivalente completa y Rol por defecto garantizado, conserva su trazabilidad sin repetir la actuación.
5. Para nueva baja presenta asignación, efectos y conservación o asignación por defecto necesarias. El Administrador confirma o no confirma.
6. Tras confirmación, revalida propuesta conjunta, asignación, Configuracion, Rol por defecto, otras asignaciones y facultad actuales. Cambio esencial impide aplicar la propuesta anterior.
7. Si el Rol por defecto aplicable está efectivamente conservado, lo mantiene. Si falta y es admisible, establece su UsuarioRol y conserva condiciones y trazabilidad; verifica garantía efectiva y continuidad de baja antes de continuar.
8. Con Rol por defecto garantizado aplica la baja confirmada, sin eliminación física ni retirada de otras asignaciones, y conserva efectos e histórico.
9. Comprueba baja o equivalente, garantía de la asignación por defecto y conservación exigibles y comunica resultado sustentado o límites conocidos.

## 5. Alternativas e impedimentos

### 5.1. Impedimento anterior a modificar asignaciones

Falta de facultad, contexto ambiguo/insuficiente, Rol por defecto configurado ausente/inválido, baja de cobertura de la asignación por defecto imprescindible, incompatibilidad conjunta o cambio esencial antes de actuar: conservar motivo y comunicar impedimento en alcance permitido. No dar de baja ni establecer Rol por defecto por la propuesta impedida. No declarar que el Usuario carece de toda cobertura sólo porque no pudo accederse a ella.

### 5.2. Equivalencia completa

Baja ya conservada y garantía de la asignación por defecto efectiva con alcance e histórico exigibles: conservar trazabilidad del reconocimiento sin repetir baja o alterar Fechas. Si la equivalencia está incompleta, no forzar esta salida.

### 5.3. No confirmación previa

Conservar decisión y comunicar que la propuesta no se aplicó. No dar de baja ni establecer una nueva asignación por defecto por esta propuesta. No confundir no confirmación con fallo posterior o reversión.

### 5.4. Garantía de la asignación por defecto no conservada o cambio tras establecerla

Tras intento de establecimiento de la asignación por defecto, falta de conservación exigible, indeterminación o cambio esencial impide ejecutar la baja prevista. Comunicar hechos conocidos y límites; una asignación por defecto parcial o completa ya conservada puede existir. No afirmar reversión o ausencia de efectos. Cualquier actuación posterior deberá partir del estado conocido y de las reglas responsables.

### 5.5. Límites después de aplicar

Si baja, Rol por defecto, condiciones o histórico exigibles no pueden acreditarse como completos, comunicar alcance conocido y límites sin éxito ficticio, reparación o rollback automáticos. La obligación de conservar la asignación por defecto no queda satisfecha por comunicar el problema. Un fallo de comunicación no borra una actuación efectivamente conservada.

## 6. Postcondiciones y garantías

Éxito: baja nueva o equivalente e histórico interpretables, con Rol por defecto configurado efectivamente activo y aplicable. La asignación retirada no concede capacidades fuera del efecto admitido, sin afirmar que el Usuario pierda toda capacidad coincidente por otros Roles. Rol por defecto no equivale a acceso irrestricto.

Sin confirmación o con impedimento previo: no se aplican modificaciones de esta propuesta. Si se alcanzó establecimiento de la asignación por defecto o aplicación de baja y aparece limitación, sólo se afirman hechos efectivamente conocidos; no ausencia absoluta de efectos. Histórico y actor/origen se conservan según exigencias responsables.

## 7. Trazabilidad y representaciones

Fuentes: RF-SEG-001/002; RN-SEG-001/002/003/004/005 y RN-AUD-001/002/003/004; DOM-001 UsuarioRol/Configuracion y DOM-003 §§12.1/12.3/12.9; PRC-016 §§3.4/4.5/8.17/8.20/8.43/8.45–8.47/9.5/10.1; DC-001; decisión del usuario en inventario §26.192. RF-000 y DOM-002 mantienen 0.9 En revisión. CU-066 conserva concesión manual de otro Rol y no retirada; su versión 1.1 recoge el Rol por defecto sin alterar DA-065.

Histórico H2: 03-INVENTARIO-CLASES.md reconoce UsuarioRol, mientras Relaciones_Unificadas.md, Clase 36 — Rol §§9.1/9.2/9.4 dejó la relación Usuario–Rol pendiente. Esa discrepancia no define esta baja ni prevalece sobre las fuentes activas. Sin importar usuario_rol, claves, índices, rama 610100, permisos o actores antiguos. IFH/IFAR conserva procedencia, no autoridad automática. La decisión actual del Rol por defecto no se atribuye al histórico.

Nombre UML Use Case: **Dar de baja una asignación de Rol a un Usuario**. CU-067 es referencia documental auxiliar. Actor canónico Administrador del Sistema reutilizado, sin actor por cada Rol/Permiso o por Usuario destinatario sin interacción. Association sin nombre; no include/extend/generalización confirmados.

**Documentation exacta del caso de uso:**

> Permite al Administrador del Sistema dar de baja una asignación concreta de Rol a un Usuario bajo autorización específica, garantizando la asignación efectiva del Rol por defecto indicado en Configuracion, con propuesta confirmada y revalidada y conservación del histórico, sin eliminar la relación ni atribuir pérdida universal de capacidades.

**Documentation exacta de la asociación:**

> El Administrador del Sistema solicita y precisa la baja de una asignación concreta, confirma o no confirma sus efectos y la garantía de la asignación por defecto necesaria y recibe el alcance conservado o sus límites bajo autorización específica.

DA-066 conserva el recorrido funcional ya consolidado. DS-018 justificado por coordinación temporal de garantía de la asignación por defecto, baja e histórico; véase reevaluación §9.2. No cambia la futura vista temática CU.

Vista temática de seguridad evaluada para reutilización futura de elementos canónicos; sin UCD individual aislado ni ampliación prematura de una vista consolidada. Fuente CU en CU-01-seguridad-acceso y DA en 01-seguridad-y-acceso; guías subordinadas separadas por tipo conforme a NOM-004.

## 8. Aceptación y estado

Comprobar correspondencia CU/DA/guías, facultad y contexto, Rol por defecto configurado válido, garantía efectiva previa a baja, propuesta conjunta confirmada y revalidada, no pérdida de cobertura de la asignación por defecto, equivalencia completa e histórico. Garantía fallida tras posibles efectos conduce a límites, no a impedimento previo que afirme ausencia de cambios.

**Primera consolidación 2026-10-16:** CU-067, DA-066 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36). Guía CU **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste temáticos pendientes. Sin correcciones pendientes en DA-066 ni nuevo DS (§26.196).




## 9. Revisión formal y global y primera consolidación

Revisión formal y global completada el 2026-10-16 conforme a CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §14.4, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. CU-067, DA-066 y guía DA se guardaron previamente en 0.1 En revisión; el cierre material no se utilizó como sustituto de esa fase. Criterios literales con evidencia individual en las matrices de esta unidad.

Comprobados propósito, alcance, estructura, coherencia interna y CU/DA/guías, fuentes responsables, referencias, rutas/enlaces afectados, dependencias, terminología, ejemplos, pendientes, fechas, versiones, estados y trazabilidad. La revisión documental de la guía CU no acredita su materialización futura. Los estados anteriores conservados en las revisiones materiales son antecedentes, sustituidos operativamente por este cierre.

**Fuentes vigentes:** DOM-001 1.3, DOM-003 1.5 y PRC-016 1.1 incorporan la decisión del usuario sobre Rol por defecto (§26.192). RN-SEG-002 y RF-SEG-001 recogen expresamente asignación inicial y garantía de la asignación por defecto en bajas; RF-SEG-002/RN-SEG-005 y PRC-016 §§8.43/8.45–8.47 exigen trazabilidad e histórico. RF-000 y DOM-002 conservan 0.9 En revisión: consolidar esta unidad no consolida esos documentos. DC-001 conserva Usuario 1 — 1..* UsuarioRol y Rol 1 — 0..* UsuarioRol; cada relación exactamente un Usuario y un Rol, sin relación directa duplicada ni cambio de clase ordinaria.

**Unidad y responsabilidad:** una baja manual concreta, con Rol por defecto necesario como garantía de su resultado; no macrogestión de PRC-016. Administrador del Sistema atribuido expresamente en CU según CU-000 §9.5 bis por actuación sensible; no nombre de Rol técnico ni facultad universal. Usuario actor/destinatario/asignador diferenciados; destinatario sin Actor secundario si no interactúa. Facultades cubren baja, sujetos, ámbito y establecimiento de la asignación por defecto cuando proceda. Coincidencia de actor/destinatario requiere reglas aplicables, sin permiso o prohibición universal, delegación, último administrador o segundo aprobador inventados.

**Identidad, Configuracion y Rol por defecto:** asignación inequívoca, no selección sólo por nombre o pareja nominal. Configuracion resuelve Rol de referencia existente y válido, según precedencia aplicable sin alcance empresarial global supuesto. La referencia no es un UsuarioRol ni concede Permisos directamente. Rol por defecto efectivamente conservado y activo, con ámbito/vigencia aplicables, antes de completar baja. Relación histórica, caducada o sólo futura no satisface cobertura actual. Si ya existe, se conserva; si es necesario establecerlo y está autorizado, se conserva su UsuarioRol y trazabilidad antes de dar de baja. Retirar la propia cobertura de la asignación por defecto imprescindible sin alternativa asignación por defecto válida se impide; no se crea para retirarla inmediatamente. Ausencia, invalidez, información esencial indeterminada o facultad insuficiente impiden comunicar resultado completo. No se inventa Rol, capacidad universal o reparación ficticia. Cambiar valor configurado no migra masivamente Usuarios ni reescribe histórico. Alta de Usuario y asignación inicial por defecto se reconocen como regla transversal, pero su CU autónomo sigue fuera de esta baja.

**Propuesta y revalidación:** presentar baja, efectos temporales y Rol por defecto que se conserva o necesita establecerse antes de confirmación conjunta. Confirmación no subsana regla o facultad ausente; no confirmación termina antes de modificar. Revalidación N17/N18 comprueba sujetos, asignación, Configuracion, Rol por defecto, otras asignaciones, condiciones, facultad y propuesta actuales antes de cualquier modificación. Cambio esencial impide propuesta anterior, sin efectos o alcance nuevos aceptados silenciosamente. Después de intentar establecer Rol por defecto, N21 vuelve a comprobar conservación y continuidad de baja antes de N23. Fallo, parcialidad o cambio esencial conduce a N28/N29 sin baja prevista, pero sin afirmar ausencia de efectos, pues el Rol por defecto puede haberse conservado parcial o totalmente. Sin transacción, rollback, bloqueo o cola impuestos.

**Equivalencia y resultados:** baja ya conservada sólo equivalente si coinciden identidad, condiciones, efectos, trazabilidad/histórico exigibles y garantía de la asignación por defecto actual. No repetir, alterar Fechas o completar antecedentes silenciosamente. Baja anterior incompleta o distinta requiere mantenimiento responsable. N26 comprueba resultado conjunto, no sólo ejecución del intento. La baja deja de conceder mediante la relación afectada; otras asignaciones válidas pueden mantener capacidades coincidentes. No se deriva pérdida universal de permisos, desactivación Usuario, cambio de credenciales o cierre de sesión. Rol por defecto no asegura autenticación o autorización universal; habilitación de funcionalidades y validez funcional siguen separadas. Configuracion no añade un eslabón artificial a UsuarioRol → Rol → PermisoRol → Permiso.

**Temporalidad, clasificación e histórico:** efecto temporal sustentado sin baja inmediata, retroactividad, agenda, zona horaria o extremos universales inventados. Estado, vigencia, Fecha y marcas técnicas distintos. RF-CAL-001/006 y Fecha/Tipo conservan significado y precisión; RF-CFG-005/RN-CFG-009 sólo cuando clasificaciones procedan, sin ramas o niveles históricos fijos ni código por etiqueta. RN-AUD-001/002/003/004 sustenta conservación funcional: situación anterior/posterior, Fechas, efecto, causa cuando proceda, origen y actor real tanto de baja como de Rol por defecto necesario. Auditoria complementa, no sustituye UsuarioRol/histórico. Parcialidad o fallo esencial no acredita éxito, ausencia absoluta de efectos o reversión; comunicación de límites no satisface por sí sola la garantía de la asignación por defecto. Fallo de comunicación posterior no borra actuación válida. No reescribir capacidades pasadas o hechos académicos/operativos conservados.

**Contraste histórico:** 03-INVENTARIO-CLASES.md reconoce UsuarioRol, mientras Relaciones_Unificadas.md, Clase 36 — Rol §§9.1/9.2/9.4 dejó la relación Usuario–Rol pendiente. Discrepancia histórica tratada como procedencia, no regla de baja ni asignación por defecto vigente. Sin importar usuario_rol, claves, índices, rama 610100, actores o permisos antiguos. IFH/IFAR registra procedencia; la decisión actual del usuario no se atribuye al histórico ni requiere una nueva fuente externa. La unidad es comprensible con sus fuentes activas.

**DA y guía:** 35 nodos, dos particiones, 44 flujos, diez decisiones, cuatro Merge y veinte guardas coincidentes. Administrador 1/2/5/15/16; Sistema restantes. N22 reúne Rol por defecto existente/establecido; N25 baja/equivalente; N28 límites después de posibles efectos; N32 cinco impedimentos previos. Sin sincronización implícita: cada Action una entrada y salida. Comunicaciones N27/N29/N31/N34 alcanzan Fin N35. No confirmación N16/N30/N31 separada de fallo e impedimento; criterio DA 25 conforme. Sin Fork/Join, espera, bucle, cancelación o interrupción. Documentation exacta junto a diagrama, particiones y nodos; guía secuencial con extremos completos al disponer de ambos elementos. Sin nombres Fn/CF en diagrama.

**Material cerrado conservado:** imagen revisada independientemente y fav(10).xmi conforme en §26.195, DA §4.2 y guía §3.2. N17 «Revalida» ya coincide exactamente. Comparación de los 123 elementos de representación sin cambios frente a fav(9).xmi; imagen anterior válida. No se requieren nuevos adjuntos, pues la revisión formal no cambia nombres, Documentation o grafo. Conformidad limitada a DA-066, no a toda la exportación. Sufijos de archivos no son errores documentales.

**Representaciones y pendientes:** DS reevaluado según DS-000 §§5/6.1: DA explicita orden funcional de garantía/baja y límites, sin colaboración temporal adicional suficientemente definida que aporte valor ahora. Ausencia de externo no descarta DS; reevaluar ante integración, mensajes o efectos coordinados concretos. No inventar servicios, proveedores o aprobadores para justificarlo. Sin identificador DS nuevo. Vista temática CU futura con Actor/Use Case/Association canónicos reutilizados; revisión documental completada, materialización y contraste pendientes independientes. No include/extend por garantía de la asignación por defecto, compartir seguridad o antecedente temporal; CU-066 no invocación obligatoria.

Rutas CU-01-seguridad-acceso y DA 01-seguridad-y-acceso verificadas; guías por tipo sin cambio de paquetes/modelos UML. Índices: 67 CU y 66 DA, diez grupos DA y seis en seguridad/acceso. Sin pendientes esenciales de este objetivo. Alta Usuario, mantenimiento general de Roles/Permisos/PermisoRol, modificación/reactivación, baja masiva, políticas generales y resto de PRC-016 mantienen objetivos propios. DC-031 continúa pausado sin impedir usar la responsabilidad conceptual de Configuracion. No se inicia implementación Laravel/Android/Java, datos, atributos o métodos.

### 9.1. Criterios de CU-000 §25

| Nº | Criterio literal | Resultado | Evidencia |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: baja de una asignación concreta con garantía de la asignación por defecto e histórico, resultado autónomo. |
| 2 | existe un actor externo justificable; | Conforme | §§1/3/4: actor externo solicita, precisa y confirma la propuesta conjunta. |
| 3 | el actor principal está correctamente identificado; | Conforme | §§1/7: Administrador del Sistema atribuido expresamente según CU-000 §9.5 bis, bajo facultad específica. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | §1: destinatario es sujeto afectado sin interacción externa propia; ningún Actor secundario confirmado. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | §7: sin Actor por Rol por defecto, Configuracion, Auditoria, servicio o permiso. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §2: actor/destinatario/asignador, Rol por defecto y funciones del dominio diferenciados. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §§1/2/7: CU-066 concede otro Rol y CU-001 a CU-005 gestiona acceso/credenciales; no duplica baja autónoma. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | §1: PRC-016 §§3.4/4.5/8.20 define baja con resultado; no control trivial extraído. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | §2: Rol por defecto necesario es garantía de la baja; no absorbe alta Usuario, gobierno de Roles o gestión completa de seguridad. |
| 10 | el alcance está suficientemente delimitado; | Conforme | §2: una asignación identificada, efectos y garantía conjunta; fronteras explícitas. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3 y DA N01/N02: solicitud de baja inicia recorrido. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | §3: contexto inicial; facultad, suficiencia y Rol por defecto se comprueban durante el flujo sin presumirlos resueltos. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4: solicitud, resolución del Rol por defecto, valoración, equivalencia o confirmación/revalidación, garantía, baja e histórico. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §§5.2/5.3: equivalencia completa y no confirmación con recorridos propios. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §§5.1/5.4/5.5: impedimento anterior a cambios separado de límites tras establecimiento de la asignación por defecto o baja. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6: baja completa con asignación por defecto efectiva, no confirmación, impedimento y límites coherentes. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | §§4–6: resultados derivables sin atribuir pérdida universal de capacidades ni ausencia ficticia de efectos. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7: RN-SEG-001/002/003/004/005 y RN-AUD-001/002/003/004 desde DOM-002; Rol por defecto actualizado en RN-SEG-002. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | Cabecera/§7: RF-SEG-001/002 directos; RF-CAL-001/006 y RF-CFG-005 contextuales cuando proceda. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | §§1/7: PRC-016 proceso principal; una baja manual delimitada sin cubrir todas sus actuaciones. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | §2: UsuarioRol, Rol por defecto, Configuracion y PermisoRol conservan DOM-001/003 y DC-001. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | §§2/6: Auditoria no Actor y complementa sin sustituir histórico de baja/garantía. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4 y DA N27/N29/N31/N34: comunica resultado, límites, no confirmación e impedimento. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | §§1/7: selección §26.191, decisión §26.192 e inicio §26.193 justifican necesidad. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | §7: referencias responsables puntuales; no reproduce íntegramente PRC o catálogo de requisitos. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | §7: responsabilidades funcionales no implican include/extend o nuevas clases. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | §§2/7: no include confirmado; garantía de la asignación por defecto no fuerza invocación de CU-066. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | §7: no extend confirmado. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | §§2/3/7: alta previa y garantía de la asignación por defecto no crean por orden temporal relaciones UML obligatorias. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | §7: Association actor–objetivo sin relaciones decorativas. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | §2: sin framework, API, controlador, base de datos, atributos o métodos anticipados. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | §7: H2 sólo contraste; discrepancia entre inventario y relación histórica no define baja activa. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | §7: no importar tabla usuario_rol, claves, índices, rama 610100, actores o permisos antiguos. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | §§1–7: objetivo comprensible desde fuentes vigentes y regla explícita del usuario, sin consulta histórica obligatoria. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | §7: futura vista temática de seguridad evaluada para reutilización, sin UCD individual aislado. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | §7: DA-066 justificado por garantía existente/nueva y límites tras posibles efectos. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | §7: DS evaluado conforme a DS-000 §§5/6.1. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | §7: sin colaboración temporal adicional suficientemente definida; DS reevaluable, no excluido por ausencia de externo. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | §7: destinatario y términos textuales no convertidos automáticamente en Actores o clases. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía CU paso 1: Actor Administrador del Sistema canónico reutilizado en futura vista; sin materialización acreditada. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía CU pasos 2/3: crear o reutilizar Use Case y Association sin duplicación por vista. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | §7 y guía CU: nombres/Documentation de Use Case y Association coincidentes; Actor general canónico. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación de CU-067, no modificación de un caso ya consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | README CU: fila CU-067 e informe de cierre reflejan Consolidado. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | Cabecera y revisión: fase 0.1 En revisión guardada antes de 1.0 Consolidado según ARQ-000/NOM-001. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | §§2/7: terminología de UsuarioRol, Rol por defecto y Configuracion coherente; elementos asociados sin denominaciones ajenas. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | §§2/5/6: sin pendiente esencial; materialización temática CU, políticas generales y alta Usuario independientes. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | §§2/6/7: identidad, efecto temporal e histórico preservados para evolución posterior. |

### 9.2. Reevaluación e incorporación de DS-018

**Reevaluación 2026-10-16:** se incorpora [DS-018 — Dar de baja una asignación de Rol a un Usuario](../../07-diseno/DS-diagramas-secuencia/DS-018-Dar-de-baja-una-asignacion-de-Rol-a-un-Usuario.md) con guía 0.1 En elaboración, conforme a DS-000 §§5/6.1 y acuerdo del usuario. Configuracion, asignaciones e histórico ya tienen responsabilidades conceptuales suficientes. El DS aporta coordinación temporal de garantía de la asignación por defecto antes de baja y posibles efectos de establecimiento sin baja completada. Sustituye la evaluación anterior de ausencia de colaboración adicional; ésta se conserva sólo como antecedente en el cierre 1.0. No cambia objetivo, reglas, grafo, nombres o Documentation de DA-066; su contraste material permanece cerrado. No se requiere nueva imagen/XMI del DA por esta ampliación. CU-067 y DA-066, con guía DA, evolucionan de forma compatible a 1.1 y mantienen Consolidado según NOM-001 §14.5; guía CU conserva 0.1 y futura materialización temática pendiente. DS-018 y guía nueva no se consideran consolidados por sus fuentes. CU-068/DA-067 mantiene evaluación sin DS por ahora. Pendientes propios del DS: construcción, imagen/XMI, revisión formal/global, fase En revisión y primera consolidación.

Revisión por impacto conforme a CU-000 §25 criterio 43: coherencia del derivado nuevo con §§2–7 y DA-066, mensajes de garantía/histórico sin reglas nuevas, orden de confirmación/revalidación y límites preservados. Criterios 37/38 reevaluados; no disponer de DS dejó de ser la opción preferida para esta coordinación. La matriz §9.1 documenta primera consolidación 1.0 y su criterio 43 no aplicable en aquel hito; esta evolución sí tiene revisión de derivados.


### 9.3. Primera revisión material de DS-018

**Revisión material 2026-10-17:** imagen DS-018 y fav(20261017-110610).xmi revisados. Confirmados cinco participantes, 50 mensajes (22 síncronos, incluido self-message, y 28 replies), siete alt y quince guardas. Pertenencia estructural de ambos eventos de todos los mensajes conforme. Pendientes: corregir extremos de pasos 16/17, seis Documentation y separar activaciones por solicitud/reply en tres grupos. DS-018 y guía mantienen 0.1 En elaboración; contraste material no cerrado (§26.201).

Lista completa de correcciones en DS-018 §10 y guía §7. El CU conserva 1.2 Consolidado; las diferencias pertenecen al traslado material de su derivado, no a una regla nueva. La fuente funcional y el grafo de DA-066 no cambian. El recontraste editorial del DA sigue independiente.


### 9.4. Cierre material de DS-018

**Contraste material cerrado 2026-10-17:** imagen DS-018 — Dar de baja una asignación de Rol a un Usuario(1).jpg y fav(20261017-112754).xmi conformes. Cinco participantes, 50 mensajes —22 síncronos y 28 replies—, siete alt y quince guardas. Extremos 16/17 y seis Documentation corregidos; pertenencia estructural de ambos eventos de los mensajes conforme. Barras de activación automáticas aceptadas como presentación conceptual, sin cantidad fija exigible ni cambios de comportamiento. DS-018 y guía mantienen 0.1 En elaboración; pendientes revisión formal/global y fase En revisión antes de primera consolidación (§26.202).

Se confirman los extremos 16/17, las seis Documentation y la estructura de fragmentos/mensajes. Criterio de activaciones ajustado a DS-000 §13.11: barras automáticas agrupadas aceptables en esta entrega conceptual, sin imponer separación manual o cantidad fija cuando no alteran el comportamiento ni la pertenencia. La fuente funcional del CU no cambia; se conserva 1.2 Consolidado y la revisión formal/global del nuevo DS sigue pendiente. Véase DS-018 §11 y guía §8.


### 9.5. Primera consolidación de DS-018

**Primera consolidación 2026-10-17:** DS-018 y su guía **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada y revisión formal/global completada. Los 45 criterios de DS-000 §17 resultan conformes, con evidencia individual en DS-018 §12. Contraste material cerrado con la imagen corregida y fav(20261017-112754).xmi. Este estado sustituye los pendientes de DS-018 de las notas anteriores (§26.203).

Fuente funcional CU-067 sin cambios, versión 1.2 Consolidado. La revisión DS-000 §17 y el contraste global se conservan en DS-018 §12. Recontraste editorial DA-066 independiente; no se altera su cierre documental ni se declara coincidencia material de su nueva terminología sin verificarla.


### 9.6. Recontraste editorial pendiente de DA-066

**Recontraste editorial 2026-10-17:** DA-066 en fav(1).xmi conserva el grafo de 35 nodos, 44 flujos y veinte guardas, pero todavía usa la terminología anterior. Pendientes 39 campos: once nombres y veinticinco Documentation de nodos, dos Documentation de particiones y una del diagrama. Lista exacta completa en guía DA-066 §3.5. CU-067, DA-066 y guía DA conservan 1.2 Consolidados como fuentes documentales; la coincidencia editorial del modelo actualizado no está acreditada (§26.206).

Contraste realizado sobre DA-066 contenido en fav(1).xmi recibido el 2026-10-17 con DA-067. Este análisis se solicita ahora como trabajo independiente; el cierre de DA-067 no acreditaba DA-066. Se han localizado los elementos por identidad y correspondencia editorial de nombres para cotejar sus campos reales, sin reemplazar o normalizar la exportación antes de comparar Documentation.

**Estructura conforme:** 35 nodos, dos particiones, 44 Control Flows en modelo y diagrama, diez decisiones, cuatro Merge y veinte guardas. Extremos, tipos y pertenencias coinciden con fuente vigente; no hay flujos omitidos, adicionales o con nombre. N17 mantiene Revalida sin tilde. No se ha detectado una variación funcional del recorrido: la discrepancia es editorial y afecta a los campos indicados en la lista de la guía.

**Pendiente material:** trasladar los once nombres y las veintiocho Documentation exactas de guía §3.5 al modelo editable. Los veinticinco nodos afectados ya figuran corregidos en fuente §2 y pasos originales de la guía. La lista reúne sólo los campos distintos de la exportación recibida. No usar sustitución global ciega: cada texto debe conservar el significado y redacción canónicos.

Después de guardar el modelo, aportar **un nuevo XMI y una imagen actualizada de DA-066**. El XMI permitirá comprobar los campos exactos y que se conserva el grafo; la imagen permitirá revisar que los nombres más largos se leen íntegros y que guardas y recorridos siguen claros. La imagen anterior corresponde a la rotulación antigua y no acredita esa legibilidad nueva. No se requiere otra revisión funcional ni se reabre la primera consolidación documental por este traslado editorial pendiente.

DS-018 y guía 1.0 Consolidados; CU-068/DA-067 y guía DA 1.0 Consolidados; guías CU conservan su pendiente temático independiente. RF-000/DOM-002 mantienen En revisión; pausa DC-031 y restantes objetivos conservados. No se modifica el XMI recibido ni se declara actualizado el proyecto editable del usuario.


### 9.7. Cierre editorial de DA-066

**Cierre editorial 2026-10-17:** imagen DA-066 — Dar de baja una asignación de Rol a un Usuario(1).jpg y fav(2).xmi conformes. Confirmados los once nombres y las veintiocho Documentation actualizados con la terminología por defecto. Coinciden 35 nodos, dos particiones, 44 flujos y veinte guardas; sin diferencias pendientes. CU-067, DA-066 y guía DA mantienen 1.2 Consolidados. Este cierre sustituye el pendiente de §26.206; la lista de guía §3.5 queda como antecedente cumplimentado (§26.207).

**Entrega contrastada:** imagen DA-066 — Dar de baja una asignación de Rol a un Usuario(1).jpg y fav(2).xmi recibidos el 2026-10-17. Imagen abierta y revisada independientemente pese al aviso inicial de ruta ausente. El sufijo automático de la imagen no representa error documental. Adjuntos conservados sin modificación.

**Correcciones editoriales confirmadas:** once nombres de nodos y veintiocho Documentation —veinticinco nodos, dos particiones y diagrama— coinciden con la fuente vigente y la lista exacta de guía §3.5. No se limita la comprobación a sustituir palabras: se cotejan los textos completos. N17 conserva Revalida sin tilde. No quedan diferencias de nombres o Documentation de los restantes elementos contrastados.

**Grafo conservado:** 35 nodos, dos particiones, 44 Control Flows tanto en modelo como en diagrama, diez Decision Nodes, cuatro Merge Nodes y veinte guardas. Nombres, tipos, partición de cada nodo, extremos y guardas coinciden con fuente canónica §2 y guía; sin flujos adicionales, omitidos o con nombre. Se mantienen facultad y contexto, resolución de Configuracion, admisibilidad/equivalencia, presentación y confirmación, revalidación y garantía efectiva antes de baja. La asignación por defecto existente o establecida converge antes de Dar de baja la asignación confirmada. La garantía no acreditada tras el establecimiento conduce a límites sin baja prevista ni negación de posibles efectos. No confirmación, impedimentos y límites finales conservan sus recorridos diferenciados.

**Revisión visual independiente:** nombres actualizados íntegros y legibles, incluidas decisiones y Merge con rotulación más larga; veinte guardas visibles, particiones delimitadas y cruces diferenciados de convergencias. Se siguen la alternativa equivalente, la asignación por defecto existente/establecida y las cuatro comunicaciones hacia Fin. No se detectan recortes ni ambigüedades relevantes que exijan ajustes. La imagen acredita legibilidad y el XMI acredita campos, pertenencias y conexiones; ninguno sustituye al otro.

**Estado:** coincidencia editorial actual de DA-066 acreditada y pendiente de §26.206 cerrado. CU-067, DA-066 y guía DA conservan 1.2 Consolidados; no cambian reglas, tipos, particiones, flujos o guardas ni se repite su primera consolidación formal. La lista anterior sigue siendo una copia exacta útil para reconstrucción, pero deja de ser trabajo pendiente. No se requiere otro adjunto de DA-066 mientras no cambie su modelo.

DS-018/guía y CU-068/DA-067/guía DA mantienen 1.0 Consolidados; guías CU conservan su futura materialización temática independiente. RF-000 y DOM-002 mantienen En revisión, y DC-031 sigue pausado. El cierre se limita a DA-066, sin extenderlo automáticamente al resto del XMI. Siguiente trabajo: seleccionar el próximo objetivo autónomo desde inventario, cobertura y fuentes vigentes, sin reservar identificadores por continuidad numérica.
