# CU-068 — Asignar un Permiso a un Rol

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-068 — Asignar un Permiso a un Rol |
| **Identificador** | CU-068 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Ángel Pastora Pereila |
| **Fecha de creación** | 2026-10-16 |
| **Última revisión** | 2026-10-17 |
| **Descripción** | Permite al Administrador del Sistema, bajo autorización específica de concesión, asignar un Permiso existente a un Rol existente mediante PermisoRol con condiciones, ámbito y trazabilidad suficientes, sin duplicar asignaciones equivalentes ni confundir la asignación con autorización universal, habilitación funcional o validez de una operación. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · ARQ-000 · DOM-001 · DOM-002 · DOM-003 · RF-000 · PRC-016 · DC-001 · CU-001 · CU-002 · CU-003 · CU-004 · CU-005 · CU-023 · CU-052 · CU-066 · CU-067 · CU-068 · DA-067 |
| **Dependencias** | RF-SEG-001/002 · RN-SEG-001/002/003/004/005 · DOM-003 §§12.9/12.10/12.11 · PRC-016 §§3.5/8.22–8.25/9.6–9.9/8.44–8.47 · RF-CAL-001/006 · RN-CAL-001/002 · RN-AUD-001/002/003/004 · RF-CFG-005/RN-CFG-009 cuando Tipo proceda |
| **Palabras clave** | PermisoRol, Rol, Permiso, concesión, ámbito, vigencia, confirmación, histórico |


**Actualización terminológica 2026-10-16:** se utiliza «por defecto» para los valores de Configuracion. El UsuarioRol del Rol por defecto se mantiene diferenciado de la referencia configurada; Configuracion puede aportar valores por defecto para sus distintos ámbitos responsables. La corrección conserva reglas, participantes, orden, tipos, extremos y estructura de los diagramas, y actualiza nombres, guardas y Documentation cuando contenían la denominación anterior. Los cierres materiales previos acreditan la redacción exportada en aquel momento; la nueva rotulación y Documentation de DA-066 requieren traslado al modelo y recontraste antes de afirmar coincidencia exacta actual. DS-018 sigue 0.1 En elaboración y su construcción continúa con la guía corregida. DA-067 sigue 0.1 En elaboración; su paso de valoración de efectos usa ya «Rol por defecto». No se añade un DS de CU-068 ni se inicia diseño técnico de Configuracion.

**Cierre material 2026-10-17:** DA-067 — Asignar un Permiso a un Rol, imagen y fav(1).xmi conformes: 31 nodos, dos particiones, 38 Control Flows y dieciséis guardas. Nombres, tipos, pertenencias, extremos y Documentation coinciden con fuente y guía. Sin correcciones materiales pendientes. CU-068, DA-067 y sus guías mantienen 0.1 En elaboración; pendientes revisión formal/global y fase En revisión antes de primera consolidación (§26.204).

**Fase de revisión formal iniciada 2026-10-17:** 0.1 — En revisión. Contraste material cerrado en §26.204; se revisan globalmente fuentes, semántica, trazabilidad, estructura y normas conforme a ARQ-000 §21.18 antes de la primera consolidación. Los estados fechados anteriores se conservan como antecedentes.

**Primera consolidación 2026-10-17:** CU-068, DA-067 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36). Guía CU **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste temáticos pendientes. No se añade DS de CU-068 (§26.205).

---

## Índice

- [1. Objetivo y selección](#1-objetivo-y-selección)
- [2. Alcance y fronteras](#2-alcance-y-fronteras)
- [3. Disparador y precondiciones](#3-disparador-y-precondiciones)
- [4. Recorrido principal](#4-recorrido-principal)
- [5. Alternativas y límites](#5-alternativas-y-límites)
- [6. Postcondiciones e histórico](#6-postcondiciones-e-histórico)
- [7. Fuentes y representación UML](#7-fuentes-y-representación-uml)
- [8. Aceptación y estado](#8-aceptación-y-estado)
- [9. Contraste material de DA-067](#9-contraste-material-de-da-067)
- [10. Revisión formal y global y primera consolidación](#10-revisión-formal-y-global-y-primera-consolidación)

---

## 1. Objetivo y selección

Conservar una asignación manual, nueva y admisible de un Permiso existente a un Rol existente mediante PermisoRol, o reconocer un equivalente completo ya conservado sin redundancia. Debe poder interpretarse qué capacidad se incorpora a qué Rol, con qué condiciones, ámbito, vigencia, origen y responsabilidad.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-01-seguridad-acceso |
| Actor principal | Administrador del Sistema bajo facultad específica de concesión en el alcance propuesto |
| Actores secundarios | Ninguno confirmado; Usuarios con ese Rol son sujetos potencialmente afectados, sin interacción propia definida |
| Proceso principal | PRC-016 — Gestionar asignaciones de seguridad |
| Resultados | Asignación nueva o equivalente completa y alcance conservados; límites; propuesta no confirmada; concesión impedida |

Selección en inventario §26.197 e inicio §26.198. RN-SEG-003, RF-SEG-001, PRC-016 §§3.5/8.22/8.23 y DOM-003 §12.11 fundamentan relación y resultado autónomos. Actor administrativo atribuido expresamente por este CU según CU-000 §9.5 bis por actuación sensible sobre capacidades; PRC-016 identifica Usuario actor/asignador y no impone ese nombre UML.

## 2. Alcance y fronteras

Una propuesta conjunta de Rol, Permiso, necesidad, ámbito, Estado, vigencia, Fechas, origen, asignador y condiciones exigibles. Sujetos existentes e inequívocos; no crear Rol, Permiso, Usuario o Persona ni cambiar el significado del Permiso. Cada PermisoRol conserva exactamente un Rol y un Permiso. Un Permiso puede estar en varios Roles mediante relaciones independientes, sin duplicarlo como concepto o fusionar Roles. Un Rol puede tener varios Permisos; DC-001/DOM-003 mantiene 0..* PermisoRol, sin obligación universal de mínimo un Permiso por Rol inventada.

Comprobar facultad del actor para conceder este Permiso a este Rol y alcance concretos antes de acceder a información ajena o crear. Nombre administrativo, autenticación o posesión del Permiso no acreditan por sí solos facultad de concesión. Actor y asignador diferenciados de Rol destinatario y de Usuarios potencialmente afectados. Si el actor dispone del Rol, aplicar reglas responsables sin permitir o prohibir universalmente autoconcesión. Sin jerarquía técnica, delegación universal, segundo aprobador o matriz de facultades inventados. Regla o facultad esencial desconocida impide; confirmación no subsana esa carencia.

Rol y Permiso mantienen naturaleza de seguridad: funciones como Instructor principal, conductor o Centro principal no se convierten en Roles o Permisos por su denominación. Nombre coincidente, etiqueta de Tipo o función académica no prueba identidad o capacidad. Ámbito únicamente donde tenga significado conforme a PRC-016; distinguir restricciones de UsuarioRol y PermisoRol sin duplicarlas artificialmente. No alcance global por omisión, pertenencia a todas las Empresas o ausencia de límites presumida. Condiciones esenciales deben tener significado permitido, no resolverse mediante permisos supuestos.

Equivalencia según PRC-016 §§8.22/9.7: Rol, Permiso, ámbito, vigencia, Estado y contexto realmente conservados y aplicables. No duplicidad funcional del mismo Permiso dentro del mismo Rol cuando represente la misma asignación y ámbito. No basta coincidencia nominal, pareja técnica o relación histórica fuera de aplicación. Ante equivalente completo conservar trazabilidad sin crear. Condiciones distintas, información incompleta o necesidad de reactivación requieren actuación responsable; no corregir, ampliar, reactivar o duplicar silenciosamente para eludir mantenimiento. Una propuesta distinta requiere fundamento admisible; no recuperar unicidad física histórica como sustituto de equivalencia contextual.

Valorar alcance y efectos conocidos sobre capacidades derivadas de Usuarios vinculados al Rol. Presentarlos con límites antes de confirmar la nueva propuesta, sin afirmar que todos recibirán capacidad en cualquier contexto ni imponer un cálculo masivo no definido. No copiar Permisos a cada Usuario ni crear relación directa Usuario–Permiso. La facultad administrativa se comprueba para el alcance de la concesión, no sólo para un destinatario elegido que aparente limitar el efecto del Rol compartido.

Propuesta nueva presentada y confirmada expresamente. No confirmación termina antes de crear; equivalente completo no requiere confirmar una creación ficticia. Revalidar antes de registrar sujetos, reglas, condiciones, efectos conocidos, propuesta, facultad y antecedentes actuales. Cambio esencial, equivalente surgido o indeterminación impide propuesta anterior, sin sobrescribir, ampliar o duplicar. Otra propuesta exige valoración/confirmación propias. Sin bucle, espera, bloqueo, transacción, rollback, cola o mecanismo técnico impuestos.

Estado, vigencia, Fecha y existencia histórica distintos. RF-CAL-001/006 y RN-CAL-001/002 mantiene Fechas con naturaleza/precisión adecuadas mediante Fecha/Tipo; no reemplazarlas por marcas técnicas ni fijar extremos, inicio inmediato, Estado activo o zona horaria universales. Vigencia futura no concede capacidad actual ni exige agenda automática; aplicación histórica requiere fundamento permitido, sin reconstruir autorización pasada desde el Estado actual. Tipo sólo cuando proceda según RF-CFG-005/RN-CFG-009; significado, rama/anclaje y opciones del elemento asociado conforme a reglas responsables, sin catálogos, niveles o seleccionabilidad universales. Etiquetas iguales en ramas diferentes no equivalen por sí solas; agregar etiqueta no crea capacidad nueva.

El Rol por defecto configurado conserva RN-SEG-002 y decisión §26.192. Este alta no cambia Configuracion ni crea, retira o sustituye UsuarioRol por defecto. Si el Rol destinatario es el Rol por defecto, su condición no autoriza cualquier Permiso: comprobar facultad, significado y reglas del alcance sin inventar catálogo Rol por defecto cerrado o excepciones. Configuracion aporta referencia, no concesión directa. Autorización efectiva requiere UsuarioRol aplicable → Rol → PermisoRol aplicable → Permiso y condiciones; habilitación funcional y validez de una operación son distintas. Alta de PermisoRol no asegura autenticación, acceso universal, funcionalidad habilitada o ejecución válida; no crea sesión, cambia credenciales o ejecuta operaciones para probar permisos.

Conservar solicitud, asignación, condiciones, Fechas, origen y actor/asignador exigibles e histórico. RF-SEG-002/RN-SEG-005 y PRC-016 §§8.44–8.47 exige reconstruir qué Permisos correspondían al Rol en su contexto anterior. Auditoria complementa, no sustituye PermisoRol o histórico. Permisos actuales no reinterpretan autorizaciones o actuaciones anteriores; alta no modifica hechos académicos, participaciones o Resultados. Parcialidad, fallo o indeterminación esenciales no acreditan completitud, ausencia absoluta de efectos o reversión automática. Comunicar alcance conocido/límites; comunicación fallida posterior no borra asignación válida.

Fuera creación/modificación de Rol/Permiso/Usuario/Persona, mantenimiento general, retirada o reactivación de PermisoRol, altas/bajas de UsuarioRol, concesión masiva, alta Usuario/asignación inicial por defecto, provisión/primer administrador, políticas generales de delegación/aprobación, autenticación, credenciales, sesiones, autorización de cada operación, configuración del Rol por defecto, habilitación, funciones del dominio, comunicaciones automáticas, clases nuevas, atributos, métodos, datos y persistencia. CU-066/067 mantiene asignaciones de Roles a Usuarios; CU-001 a CU-005 acceso/credenciales, CU-023/052 sus ámbitos de Configuracion y CU-031 a CU-034 auditabilidad. Resto de PRC-016 y pausa de DC-031 independientes. Sin include/extend por contexto compartido o por antecedente temporal de operaciones protegidas.

## 3. Disparador y precondiciones

Disparador: solicitud administrativa de incorporar un Permiso a un Rol. Contexto de actuación identificable y referencias a sujetos existentes. Facultad, suficiencia, correspondencia y admisibilidad se comprueban durante el flujo; iniciar solicitud no presume concesión autorizada ni información completa. No se requiere que el Rol esté ya asignado a un Usuario: las multiplicidades admiten Roles todavía no utilizados, sin inventar Usuarios destinatarios.

## 4. Recorrido principal

1. Administrador solicita concesión; Sistema identifica Rol, Permiso y contexto y comprueba facultad específica de concesión.
2. Administrador precisa condiciones, ámbito, vigencia y origen. Sistema recupera sujetos, reglas y PermisoRol anteriores en alcance permitido y comprueba suficiencia.
3. Contrasta identidades y significado de seguridad y valora admisibilidad, alcance y efectos conocidos del conjunto.
4. Ante equivalente completo aplicable, conserva trazabilidad sin redundancia. Ante nueva propuesta presenta condiciones, alcance, efectos conocidos y límites.
5. Administrador confirma o no confirma la propuesta. No confirmación conserva decisión y comunica sin crear relación.
6. Si confirma, Sistema revalida sujetos, reglas, propuesta, condiciones, facultad y antecedentes actuales. Cambio esencial o equivalente surgido impide propuesta anterior sin alterar relaciones para aplicarla.
7. Registra PermisoRol nuevo para exactamente un Rol/Permiso, conserva condiciones, Fechas, origen/asignador e histórico. Reúne nuevo/equivalente, comprueba conservación y comunica resultado o límites. Impedimentos previos conservan motivo y comunicación propios.

## 5. Alternativas y límites

| Situación | Tratamiento |
| --- | --- |
| Facultad ausente, indeterminada o regla esencial desconocida | Impedir sin presumir delegación, posesión del Permiso como facultad o privilegio universal |
| Contexto o sujetos insuficientes/ambiguos | No fabricar identidades, Permisos o reglas |
| Función del dominio o etiqueta presentada como capacidad | No crear PermisoRol sin correspondencia de seguridad sustentada |
| Ámbito/vigencia/Estado o efectos esenciales no sustentados | No convertir desconocimiento en concesión global o inmediata |
| Actor dispone del Rol destinatario | Aplicar reglas específicas; coincidencia no permite ni prohíbe universalmente la concesión |
| Rol destinatario es el Rol por defecto configurado | Mantener sus reglas; su denominación no acredita facultad universal ni cambia UsuarioRol |
| Equivalente completo y aplicable | Conservar trazabilidad sin redundancia, ampliación o reactivación |
| Relación que requiere mantenimiento | Objetivo responsable independiente, sin eludirlo mediante otra alta |
| Propuesta nueva no confirmada | Conservar decisión y comunicar sin crear PermisoRol |
| Cambio esencial o equivalente surgido antes de crear | Impedir propuesta anterior; otra propuesta necesita valoración/confirmación propias |
| Conservación parcial/fallida/indeterminada | Comunicar hechos conocidos y límites sin resultado ficticio o rollback automático |

No confirmación voluntaria previa es distinta de impedimento, fallo, retirada o reversión posterior. El actor no confirma por los Usuarios potencialmente afectados como si fueran todos destinatarios de una asignación directa.

## 6. Postcondiciones e histórico

Éxito: PermisoRol nuevo o equivalente completo aplicable con Rol/Permiso, condiciones, ámbito, Fechas, origen, asignador e histórico o trazabilidad exigibles conservados. No atribuir capacidad universal a todos los Usuarios ni autenticación, habilitación o validez funcional.

No confirmación no crea relación por esta propuesta. Impedimentos previos no modifican/reactivan asignaciones existentes. Si hay intento con parcialidad o fallo esencial, sólo afirmar hechos conocidos y límites; no completitud, ausencia absoluta de efectos o reversión. Un fallo de comunicación no deshace conservación válida. Histórico independiente de Auditoria, sin reconstrucción del pasado desde Permisos actuales.

## 7. Fuentes y representación UML

RF-SEG-001/002 y RN-SEG-001/002/003/004/005; DOM-001 Rol/Permiso/PermisoRol y DOM-003 §§12.9–12.11; PRC-016 §§3.5/8.22–8.25/9.6–9.9 y §§8.44–8.47; DC-001 §§7.4/7.5/8.1. RF-CAL-001/006 y RN-CAL-001/002 para temporalidad; RN-AUD-001/002/003/004 para histórico, auditabilidad y origen. RF-CFG-005/RN-CFG-009 contextual cuando Tipo proceda. RF-000/DOM-002 conservan 0.9 En revisión. CU-000 §9.5 bis y atribución expresa del CU para Actor administrativo.

Contraste histórico H2: 03-INVENTARIO-CLASES.md y Relaciones_Unificadas.md, Clases 31 — Permiso, 32 — PermisoRol §§5.1–5.4 y 36 — Rol §§9.1/9.2/9.4. Reconocía asignación y unicidad técnica recomendada por pareja Rol/Permiso. Conservar intención relacional frente a equivalencia contextual activa; no importar uk_permiso_rol_rol_permiso, claves, índices, reglas de borrado, ramas fijas o asignador nulo como dispensa vigente de trazabilidad. DC-001 representa clase ordinaria con asociaciones; la denominación histórica «asociativa» no obliga a notación Association Class. Histórico/IFH/IFAR aporta procedencia, no autoridad automática; el caso activo no exige consultar antecedentes para comprenderse.

Actor **Administrador del Sistema**, Use Case **Asignar un Permiso a un Rol**, Association sin nombre. Códigos CU/DA sólo documentales fuera del nombre y Documentation funcionales. Sin Actor por Rol, Permiso, Configuracion, Auditoria o Usuarios sin interacción propia. No include/extend/generalización confirmados.

**Documentation exacta del Use Case:**

> Permite al Administrador del Sistema, bajo autorización específica de concesión, asignar un Permiso existente a un Rol existente mediante PermisoRol con condiciones, ámbito y trazabilidad suficientes, sin duplicar asignaciones equivalentes ni confundir la asignación con autorización universal, habilitación funcional o validez de una operación.

**Documentation exacta de la Association:**

> El Administrador del Sistema solicita y precisa la asignación de un Permiso a un Rol, confirma o no confirma la propuesta y recibe su alcance conservado o sus límites bajo facultad específica de concesión.

DA-067 justificado por facultad de concesión, sujetos/significado, alcance y efectos, admisibilidad/equivalencia, confirmación, revalidación y conservación. DS evaluado conforme a DS-000 §§5/6.1: DA aclara orden significativo sin colaboración temporal adicional suficientemente definida que aporte valor ahora. Ausencia de externo no excluye DS; reevaluar ante mensajes, integración o efectos coordinados concretos. No inventar servicio de permisos, proveedor o segundo aprobador. Sin identificador DS reservado.

Vista temática de seguridad futura evaluada con reutilización de Actor/Use Case/Association canónicos, sin UCD individual aislado o alteración prematura de vista consolidada. Rutas CU-01-seguridad-acceso y DA 01-seguridad-y-acceso; guías subordinadas en carpetas por tipo conforme a NOM-004, sin nuevo paquete/modelo UML.

## 8. Aceptación y estado

Comprobar sujetos existentes, significado de seguridad, facultad de concesión y alcance/efectos sustentados, equivalencia completa sin redundancia, propuesta nueva confirmada y revalidada y conservación de condiciones/histórico. No confundir PermisoRol con UsuarioRol, Permiso existente, autorización universal, Rol por defecto configurado o habilitación.

**Primera consolidación 2026-10-17:** CU-068, DA-067 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36). Guía CU **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste temáticos pendientes. No se añade DS de CU-068 (§26.205).

## 9. Contraste material de DA-067

**Cierre material 2026-10-17:** DA-067 — Asignar un Permiso a un Rol, imagen y fav(1).xmi conformes: 31 nodos, dos particiones, 38 Control Flows y dieciséis guardas. Nombres, tipos, pertenencias, extremos y Documentation coinciden con fuente y guía. Sin correcciones materiales pendientes. CU-068, DA-067 y sus guías mantienen 0.1 En elaboración; pendientes revisión formal/global y fase En revisión antes de primera consolidación (§26.204).

**Entrega contrastada:** DA-067 — Asignar un Permiso a un Rol.jpg y fav(1).xmi, recibidos el 2026-10-17. Imagen abierta y revisada independientemente; el aviso inicial de ruta ausente no representa un defecto del diagrama. El sufijo automático del XMI no se considera error de nomenclatura. Adjuntos conservados sin modificación.

**Contraste estructural y documental:** 31 nodos: un Initial Node, diecinueve Actions, ocho Decision Nodes, dos Merge Nodes y un Activity Final Node; dos particiones, 38 Control Flows tanto en modelo como en representación y dieciséis guardas sí/no. Nombres, tipos, partición de cada nodo, extremos de los 38 flujos y sus guardas coinciden con fuente §2 y guía secuencial. No hay flujos omitidos, adicionales, duplicados o con nombre. Documentation del diagrama, las dos particiones y los 31 nodos conforme, incluido el nodo Valorar admisibilidad, alcance y efectos de concesión con la terminología Rol por defecto configurado.

Administrador del Sistema contiene Inicio, Solicitar asignación de Permiso a Rol, Precisar condiciones, ámbito y vigencia de concesión, Confirmar o no confirmar la concesión propuesta y ¿Confirma la concesión propuesta?; Sistema contiene los demás nodos. Cada Action tiene una entrada y una salida; decisiones una entrada y dos salidas sí/no; Merge múltiples alternativas y una salida. Inicio sin entrada, Fin sin salida y cuatro entradas. Todos los nodos son alcanzables desde Inicio y disponen de continuación a Fin. La guía conserva la Documentation exacta junto a cada nodo y sus 38 conexiones coinciden con el grafo canónico.

**Orden funcional:** facultad, suficiencia, identidades y admisibilidad se comprueban antes de conceder. Equivalencia completa conduce a Conservar trazabilidad de PermisoRol equivalente y al Merge Reunir PermisoRol nuevo o equivalente, sin registrar una relación nueva. La propuesta se presenta antes de confirmar; revalidación y decisión de continuidad preceden a Registrar nueva asignación PermisoRol. Condiciones, origen e histórico se conservan antes de reunir la vía nueva con la equivalente y comprobar el alcance exigible. La no confirmación conserva y comunica su decisión sin crear PermisoRol. Cinco impedimentos previos confluyen en Reunir impedimentos de concesión. Las cuatro comunicaciones de resultado conservado, límites, no confirmación e impedimento alcanzan Fin mediante flujos explícitos sin guarda. No se añade Fork/Join, bucle, espera o interrupción.

**Revisión visual independiente:** nombres íntegros, dieciséis guardas visibles y particiones legibles. Cruces diferenciados de convergencias mediante saltos de línea y recorrido; rama equivalente, confirmación y revalidación, cinco impedimentos y cuatro comunicaciones finales identificables. Sin recortes o ambigüedades gráficas relevantes que exijan ajustes. La apariencia se complementa con los extremos y pertenencias comprobados por XMI.

**Límites y estado:** contraste material de DA-067 cerrado, sin consolidación todavía. CU-068, DA-067 y guías 0.1 En elaboración; siguientes revisión formal/global con fuentes vigentes y fase En revisión guardada antes de consolidar. No se requiere otro adjunto de DA-067 mientras no cambie su modelo. Materialización temática CU independiente; no se añade DS de CU-068. DS-018 y guía mantienen 1.0 Consolidados (§26.203). El recontraste editorial de DA-066 sigue independiente: esta entrega no se utiliza como acreditación automática de otros diagramas incluidos en el XMI. Pausa DC-031 mantenida.


## 10. Revisión formal y global y primera consolidación

**Primera consolidación 2026-10-17:** CU-068, DA-067 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 40 conformes y tres no aplicables (17, 26 y 36). Guía CU **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste temáticos pendientes. No se añade DS de CU-068 (§26.205).

**Fase diferenciada:** CU-068, DA-067 y guía DA se guardaron como 0.1 En revisión antes de completar esta revisión y decidir la primera consolidación. Se aplica ARQ-000 §21.18 y NOM-001 §14.4. El cierre material de §26.204 no sustituye la revisión formal y global. Las notas fechadas anteriores conservan el estado de su respectiva fase; quedan sustituidas operativamente por este cierre.

**Fuentes vigentes contrastadas:** CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §14.4, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. DOM-001 1.4, DOM-003 1.6 y PRC-016 1.2 sustentan términos y relaciones; RF-SEG-001/002 y RN-SEG-001/002/003/004/005 sustentan autorización, asignaciones y trazabilidad. RF-000 y DOM-002 conservan 0.9 En revisión: consolidar esta unidad no cambia su estado. DC-001 §§7.4/7.5/8.1 conserva Rol 1 — 0..* PermisoRol y Permiso 1 — 0..* PermisoRol, clase ordinaria con asociaciones y exactamente un Rol y un Permiso por asignación. No se introducen relaciones directas Usuario–Permiso, capacidades sin PermisoRol o un mínimo universal de Permisos por Rol.

**Objetivo, facultad y efectos:** una concesión manual contextual de Permiso existente a Rol existente; no alta de sujetos, concesión de Rol a Usuario, retirada/reactivación o macrogestión de PRC-016. Actor administrativo atribuido expresamente por CU-068 según CU-000 §9.5 bis; la facultad específica no se deduce de autenticación, nombre de Actor o posesión del Permiso. Actor/asignador, Rol destinatario y Usuarios potencialmente afectados se distinguen. Coincidencia del Rol del actor requiere reglas responsables sin autoconcesión universal permitida/prohibida. Ámbito y efectos se valoran para el Rol compartido, sin limitar ficticiamente la concesión a un Usuario elegido, copiar Permisos o presumir acceso global. Sin jerarquía técnica, delegación o segundo aprobador inventados.

**Identidad, equivalencia y continuidad:** PRC-016 §§3.5/8.22–8.25/9.6–9.9 sustenta asignación entre sujetos inequívocos, condiciones interpretables y equivalencia contextual. No duplicidad funcional del mismo Permiso en el mismo Rol y contexto. Un Permiso en varios Roles conserva identidad y relaciones independientes. Equivalencia requiere Rol, Permiso, ámbito, Estado, vigencia y contexto efectivos; no pareja nominal, relación histórica o unicidad física heredada. No ampliar, reactivar, reparar o duplicar antecedentes silenciosamente. Propuesta nueva se presenta, confirma y revalida antes de registrar. Cambio esencial, equivalente surgido, pérdida de facultad o indeterminación impide la propuesta anterior; otra propuesta requiere su propia valoración y confirmación. No confirmación termina antes de crear y se distingue de fallo, impedimento o reversión.

**Valores por defecto y autorización:** la asignación por defecto de UsuarioRol sigue RN-SEG-002; CU-068 no modifica Configuracion ni crea, retira o sustituye UsuarioRol. Si el Rol es el Rol por defecto, siguen siendo exigibles facultad, significado y alcance de la concesión, sin catálogo cerrado o excepciones inventadas. Configuracion conserva referencias por defecto, no concede Permisos directamente. La autorización efectiva deriva de UsuarioRol → Rol → PermisoRol → Permiso y condiciones; habilitación, autenticación y validez funcional siguen diferenciadas. Funciones académicas/operativas y etiquetas Tipo no crean capacidades de seguridad.

**Temporalidad e histórico:** RF-CAL-001/006 y RN-CAL-001/002 mantienen Fecha funcional, precisión e histórico diferenciados de marcas técnicas. Estado, vigencia, existencia y efecto actual no son equivalentes; sin inicio inmediato, Estado activo, agenda, extremos o zona horaria universales. RF-CFG-005/RN-CFG-009 se aplican sólo cuando Tipo proceda. RN-AUD-001/002/003/004 y PRC-016 §§8.44–8.47 sustentan condiciones, Fechas, origen, actor/asignador e histórico funcional independientes de Auditoria. La situación actual no reinterpreta autorizaciones pasadas. Parcialidad, fallo o indeterminación esenciales conducen a límites, sin completitud ficticia, ausencia absoluta de efectos o rollback; comunicación fallida posterior no borra una asignación válida.

**Contraste histórico:** CU-068 §7 identifica H2: 03-INVENTARIO-CLASES.md y Relaciones_Unificadas.md, clases Permiso, PermisoRol y Rol. Se conserva como apoyo la intención relacional y se contrasta la unicidad técnica histórica con la equivalencia contextual activa. No se importan uk_permiso_rol_rol_permiso, claves, índices, reglas de borrado, ramas fijas o asignador nulo como dispensa. La denominación histórica asociativa no sustituye la representación de DC-001 como clase ordinaria. El caso se comprende desde sus fuentes activas y no necesita consultar H2 para ejecutarse o modelarse.

**DA y guía:** 31 nodos, dos particiones, 38 Control Flows, ocho decisiones, dos Merge y dieciséis guardas. Administrador contiene Inicio, solicitud, precisión, confirmación y decisión de confirmación; Sistema restantes. Equivalente y nuevo convergen en Reunir PermisoRol nuevo o equivalente; cinco impedimentos previos en Reunir impedimentos de concesión. Cada Action una entrada y una salida, decisiones una entrada y dos salidas, Merge sin sincronización. Las cuatro comunicaciones llegan explícitamente a Fin. Todos los nodos alcanzables desde Inicio y con continuación a Fin. Sin Fork/Join, bucle, espera o interrupción. La no confirmación cumple el criterio DA 25 al diferenciarse de fallo y retirada. Guía con Documentation exacta local de cada elemento y construcción de flujos al disponer de ambos extremos.

**Material cerrado:** imagen DA-067 y fav(1).xmi de 2026-10-17, revisados en §26.204, DA §5 y guía §4. Nombres, Documentation de diagrama/particiones/nodos, tipos, extremos y guardas conformes. Revisión visual independiente con nombres y guardas legibles y cruces diferenciados de convergencias. La revisión formal no cambia nombres, Documentation exacta, tipos, particiones, flujos o guardas; no requiere otra imagen ni XMI. Cierre limitado a DA-067, sin extenderlo automáticamente a otros diagramas de la exportación. Sufijo automático del adjunto no es error documental.

**Representaciones y revisión global:** futura vista temática de seguridad evaluada; no UCD individual aislado. Guía CU con Actor canónico reutilizado, Use Case Asignar un Permiso a un Rol y Association sin nombre, Documentation coincidente con CU §7. Su revisión documental no acredita materialización, que sigue pendiente. Sin include/extend/generalización por compartir contexto o por antecedencia temporal. DS evaluado según DS-000 §§5/6.1: DA aclara el orden y no hay colaboración temporal adicional suficientemente definida que aporte valor ahora; reevaluable sin inventar servicio, proveedor o aprobador. Sin identificador DS nuevo.

Comprobados propósito, alcance, estructura, coherencia interna y transversal CU/DA/guías, dependencias, referencias, enlaces y rutas, terminología, ejemplos, estados, versiones, fechas, pendientes y trazabilidad conforme a ARQ-000 §21.18. NOM-004 conserva fuente canónica y guía subordinada por separado; NOM-002 conserva identidad UML entre vistas. Índices de CU y DA e inventario actualizados. El recontraste editorial de DA-066 sigue independiente; DS-018 y su guía mantienen 1.0 Consolidados. Pausa de DC-031 y restantes objetivos de PRC-016 conservados. No se inicia implementación Laravel/Android/Java, persistencia, atributos o métodos.

| Nº | Criterio literal | Resultado | Evidencia |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: conservar una asignación nueva o reconocer equivalente completo de PermisoRol constituye un objetivo autónomo. |
| 2 | existe un actor externo justificable; | Conforme | §§1/3/4: el Actor externo solicita, precisa y confirma o no confirma la propuesta. |
| 3 | el actor principal está correctamente identificado; | Conforme | §§1/7: Administrador del Sistema atribuido expresamente por actuación sensible según CU-000 §9.5 bis; facultad específica. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | §1: Usuarios potencialmente afectados no tienen interacción propia definida; no se añade Actor secundario. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | §7: sin Actor por Rol, Permiso, Configuracion, Auditoria o servicio interno. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §2: Usuario, función de dominio, Rol y Permiso se diferencian; conceder no equivale a poseer el Permiso. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §§1/2: CU-066/067 gestiona UsuarioRol; CU-068 concede PermisoRol y no duplica alta de sujetos o acceso. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | §1 y PRC-016 §§3.5/8.23: asignación con resultado propio, no paso trivial aislado. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | §2: no incluye mantenimiento completo de seguridad, retirada/reactivación o ejecución de operaciones protegidas. |
| 10 | el alcance está suficientemente delimitado; | Conforme | §2: una propuesta manual contextual entre sujetos existentes, con fronteras explícitas. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3 y DA Inicio/Solicitar asignación de Permiso a Rol: solicitud administrativa coherente con el inicio. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | §3: contexto identificable y sujetos existentes; facultad/suficiencia/admisibilidad se comprueban sin presumirlas resueltas. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4: facultad, condiciones, identidades, equivalencia, confirmación, revalidación y conservación forman el recorrido. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5: equivalente completo y no confirmación tienen tratamientos válidos diferenciados. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5: impedimento previo y límites tras posibles efectos se distinguen de no confirmación voluntaria. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6: conservación completa, no creación por no confirmación/impedimento y límites coherentes con efectos conocidos. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | §§4–6: los recorridos justifican resultado conservado, límites, propuesta no confirmada o concesión impedida. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7: RN-SEG-001/002/003/004/005, RN-AUD-001/002/003/004 y reglas contextuales desde sus fuentes responsables. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | §7: RF-SEG-001/002 directos; RF-CAL-001/006 temporales y RF-CFG-005 contextual cuando Tipo proceda. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | §§1/7: PRC-016 es proceso principal; el caso conserva sólo la concesión manual delimitada. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | §2: Rol, Permiso y PermisoRol mantienen DOM-001/003 y DC-001; sin relación directa Usuario–Permiso. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | §§2/6: Auditoria complementa sin sustituir histórico funcional; no Actor nuevo. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4 y DA: comunicaciones explícitas de concesión, límites, no confirmación e impedimento. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | §§1/7: selección §26.197, inicio §26.198 y PRC-016 sustentan existencia y resultado. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | §7: referencias precisas, sin duplicación íntegra de PRC, catálogo RF o normas. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | §7: relación funcional PermisoRol no se transforma en include/extend o Association Class por defecto. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | §7: no hay relación include confirmada. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | §7: no hay relación extend confirmada. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | §2: acceso previo, otras asignaciones y antecedencia de operaciones no crean relaciones UML automáticas. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | §7: sólo Association funcional Actor–objetivo, sin conexiones decorativas. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | §2: sin frameworks, bases de datos, endpoints, controladores, clases técnicas, atributos o métodos. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | §7: H2 es apoyo de contraste, no autoridad funcional vigente. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | §7: no se importan claves, índices, unicidad física histórica, ramas fijas o asignador nulo como dispensa. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | §§1–7: el comportamiento se comprende desde las fuentes vigentes sin consultar históricos. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | §7: futura vista temática de seguridad evaluada, sin UCD individual aislado. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | §7: DA-067 justificado por condiciones, alternativas, revalidación y conservación. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | §7: necesidad de DS evaluada conforme a DS-000 §§5/6.1. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | §7: no hay colaboración temporal adicional suficientemente definida que justifique un DS ahora; reevaluable. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | §7: sujetos, condiciones y antecedentes textuales no crean automáticamente Actors, clases o mensajes. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía CU paso 1 exige reutilizar el Actor canónico; pendiente materialización temática, sin acreditarla por el DA. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía CU pasos 2/3 exige crear o reutilizar Use Case y Association, sin duplicados por vista. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | §7 y guía CU: nombres, extremos y Documentation coinciden; Actor conserva su Documentation general. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación de CU-068, sin modificación de un caso previamente consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU: fila CU-068 y nota final reflejan Consolidado; inventario §26.205. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | Fase 0.1 En revisión guardada antes de 1.0 Consolidado conforme a ARQ-000 §21.18 y NOM-001 §14.4. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | §2: PermisoRol, UsuarioRol, Rol por defecto, ámbito, Estado, vigencia y Fecha mantienen significado vigente. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | §§2/5/6: sin pendiente esencial funcional; futura vista temática CU y políticas generales son independientes. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | §§2/6/7: identidad, trazabilidad, histórico y responsabilidad conservados para evolución posterior. |
