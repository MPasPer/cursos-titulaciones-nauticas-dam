# CU-074 — Registrar un Usuario

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


**Situación vigente — 2026-10-28 (§26.436):** fav(5).xmi confirma el cierre material de DS-019, incluida la pertenencia de E04–E40 a sus operandos. La incidencia y las instrucciones de reparación de §26.435 quedan resueltas y conservadas únicamente como antecedente. DA-073 y las dos vistas de Usuarios, Roles y Permisos siguen conformes. Pendiente la revisión formal/global de las guías de casos de uso, sin cambios de estado o versión por este cierre material.

| Campo | Valor |
| --- | --- |
| **Documento** | CU-074 — Registrar un Usuario |
| **Identificador** | CU-074 |
| **Versión** | 1.2 |
| **Estado** | Consolidado |
| **Autor** | Miguel Ángel Pastora Pereila |
| **Fecha de creación** | 2026-10-18 |
| **Última revisión** | 2026-10-28 |
| **Descripción** | Permite al Gestor registrar una identidad Usuario bajo facultad específica, con Persona opcional y asignación efectiva inicial del Rol por defecto configurado, conservando el conjunto y su histórico antes de considerar completa el alta, sin asegurar autenticación o acceso universal. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-001 · DOM-002 · DOM-003 · RF-000 · PRC-016 · DC-001 · CU-001 · CU-066 · CU-074 · CU-075 · DA-073 · DS-019 |
| **Dependencias** | RN-PER-001/002 · RF-PER-001/002 · RF-SEG-001/002/003 · RN-SEG-001/002/003/004/005 · DOM-003 §§12.1–12.3/12.7/12.9 · PRC-016 §8.17 para garantía inicial · RF-CFG-001/002/005 · RN-CFG-001/002/007/009 · RF-CAL-001/006 · RN-CAL-001/002 · RN-AUD-001/002/003/004 |
| **Palabras clave** | Usuario, Persona opcional, Rol por defecto, UsuarioRol, Configuracion, registro, histórico |

**Cierre material 2026-10-19:** DS-019 — Registrar un Usuario, imagen corregida y fav(20261019-115446).xmi conformes. Extremos 16/17 corregidos; cinco participantes, 40 mensajes (17 síncronos y 23 replies), cinco alt y 11 guardas, sin diferencias pendientes. DA-073 conserva cierre §26.231. CU-074, DA-073, DS-019 y guías mantienen 0.1 En elaboración; pendientes revisión formal/global y fase En revisión guardada antes de primera consolidación (§26.233).

**Primera consolidación 2026-10-19:** CU-074, DA-073, DS-019 y guías DA/DS **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada, cierres materiales y revisión formal/global. CU: 45 criterios conformes y tres no aplicables de 48; DA: 40 conformes y tres no aplicables de 43; DS: 44 conformes y uno no aplicable de 45. Guía CU **0.1 — En elaboración**, revisada documentalmente y pendiente de materialización/contraste temáticos futuros (§26.234).

**Consolidación 2026-10-19:** CU-075, DA-074 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada y revisión formal/global. CU-075: 48 criterios, 45 conformes y tres no aplicables; DA-074: 43 criterios, 40 conformes y tres no aplicables. CU-074 **1.1 — Consolidado** tras revisión de ampliación: 48 criterios, 46 conformes y dos no aplicables. Guías CU-075/CU-074 **0.1 — En elaboración**, revisión documental completada y materialización/contraste temáticos futuros pendientes. DA-073/DS-019 y guías DA/DS conservan 1.0 Consolidado, sin cambios de modelo. RF-000/DOM-002 conservan 0.9 En revisión. Véase Inventario §26.239.

---

## Índice

- [1. Objetivo y selección](#1-objetivo-y-selección)
- [2. Alcance, condiciones y fronteras](#2-alcance-condiciones-y-fronteras)
- [3. Disparador y precondiciones](#3-disparador-y-precondiciones)
- [4. Recorrido principal](#4-recorrido-principal)
- [5. Alternativas e impedimentos](#5-alternativas-e-impedimentos)
- [6. Postcondiciones e histórico](#6-postcondiciones-e-histórico)
- [7. Trazabilidad y representación UML](#7-trazabilidad-y-representación-uml)
- [8. Aceptación y estado](#8-aceptación-y-estado)
- [9. Contraste material de DA-073](#9-contraste-material-de-da-073)
- [10. Revisión material inicial de DS-019](#10-revisión-material-inicial-de-ds-019)
- [11. Cierre material de DS-019](#11-cierre-material-de-ds-019)
- [12. Revisión formal y global y primera consolidación](#12-revisión-formal-y-global-y-primera-consolidación)
- [13. Alta complementaria de Persona desde el registro de Usuario](#13-alta-complementaria-de-persona-desde-el-registro-de-usuario)
- [14. Revisión formal y global de la ampliación de frontera](#14-revisión-formal-y-global-de-la-ampliación-de-frontera)
- [15. Gestor como Actor del registro de Usuario](#15-gestor-como-actor-del-registro-de-usuario)
- [16. Contraste material del cambio de Actor y vistas](#16-contraste-material-del-cambio-de-actor-y-vistas)

---

## 1. Objetivo y selección

Conservar un registro administrativo nuevo de Usuario con Persona opcional y UsuarioRol inicial efectivo del Rol por defecto, o reconocer equivalente completo, sin fase funcional estable de Usuario creado sin Rol.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-01-seguridad-acceso |
| Actor principal | Gestor con facultad específica de registro y alcance propuestos |
| Actores secundarios | Ninguno confirmado; destinatario y Persona opcional sin interacción propia definida |
| Proceso relacionado | PRC-016 §8.17 aporta garantía inicial, no procedimiento completo de registro |
| Resultados | Registro nuevo o equivalente completo; límites; propuesta no confirmada; impedimento |

Selección §26.229 e inicio §26.230. RF-SEG-001/RN-SEG-002 y DOM-003 §§12.7/12.9 exigen asignación inicial efectiva; este CU concreta el procedimiento administrativo, sin atribuirlo ya íntegro a esas fuentes. Actor atribuido expresamente según CU-000 §9.5 bis. CU-066 a CU-073 actúan sobre sujetos existentes y no cubren esta alta inicial.

## 2. Alcance, condiciones y fronteras

**Actor y unidad:** Gestor para registrar una identidad de acceso bajo facultad específica y contexto de actuación. Autenticación, condición de Gestor o facultad de asignar un Rol a un Usuario existente no acreditan por sí solos registro de cuentas. Destinatario y Persona opcional no son Actores secundarios sin interacción externa real. No convertirlo en autorregistro, invitación, aprobación por otra persona o aprovisionamiento de primer administrador. La asignación inicial prescrita no autoriza conceder arbitrariamente otros Roles; concesiones posteriores corresponden a CU-066 y sus facultades.

**Identidad y Persona opcional:** registrar un Usuario inequívoco con información suficiente según reglas responsables, sin imponer un identificador técnico, email/username universal, unicidad por dato no confirmada o política global de cuentas. Si la información esencial de identidad, necesidad, legitimidad o alcance no puede determinarse, impedir propuesta. Cuando se proponga Persona, debe existir y quedar identificada y admitida al comprobar su vínculo. Si aún no existe, puede iniciarse su alta complementaria según CU-075 por Gestor autorizado antes de continuar, sin crearla automáticamente ni asignarle función de Alumno/Instructor. La continuidad exige comprobar de nuevo identidad, vínculo y propuesta de Usuario; véase §13. Mantener 0..1 en ambos extremos y valorar vínculos existentes; no reutilizar, fusionar, sustituir o desvincular silenciosamente. La ausencia de Persona no impide por sí sola registro o posterior autenticación. Un registro de Usuario no equivale a registrar Persona ni a matricular o incorporar funciones del dominio.

**Configuracion y garantía inicial:** determinar contexto y Configuracion realmente aplicables al alta; cuando intervenga Empresa, resolver referencia única y precedencia por valor según fuentes vigentes, sin inventar pertenencia del Usuario a todas las Empresas, nueva relación directa Usuario–Empresa o alcance global. Si el contexto/configuración/referencia son ausentes, ambiguos o desconocidos esencialmente, impedir sin elegir por nombre o inventar valores. Resolver Rol por defecto existente y apto para el acceso previsto; referencia configurada, cantidad de Permisos o nombre no prueban aptitud. No imponer catálogo obligatorio o número universal de Permisos.

El resultado nuevo exige identidad Usuario y UsuarioRol efectivo del Rol por defecto con Estado activo, ámbito, vigencia y efecto aplicables, conservados e interpretables. Conocer la referencia no basta, ni relación sólo futura/histórica. No crear una fase funcional estable «Usuario registrado, pendiente de asignar Rol» ni dejar la garantía para que otro actor la complete después. La coordinación conceptual necesaria no impone orden físico de escrituras, transacción, rollback, bloqueo, cola o arquitectura técnica. Si no puede garantizarse el conjunto, impedir su alta como completa; parcialidad o indeterminación no se acepta como estado final funcional válido de Usuario sin Rol. Conservar hechos conocidos y límites sin éxito ficticio ni afirmar ausencia absoluta de efectos o reversión. El tratamiento técnico o funcional adicional de una incidencia no se inventa como reparación silenciosa dentro de este objetivo.

No cambiar Configuracion, crear Rol/Permiso, modificar PermisoRol o conceder otro Rol para hacer viable el alta. La asignación por defecto no concede capacidad directa desde Configuracion: autorización sigue UsuarioRol → Rol → PermisoRol → Permiso y condiciones. No derivar Rol de la Persona o de funciones académicas. Preservar asignación inicial/origen y distinguir actor que solicita del origen automático de su aplicación cuando corresponda; no inventar Usuario asignador ni borrar al actor real. Fecha funcional distinta de marcas técnicas, Estado del Usuario distinto de Estado de UsuarioRol, vigencia y efecto.

**Duplicidad y equivalente:** comprobar identidad y contexto antes de crear. Usuario existente sólo permite reconocer registro equivalente completo si misma identidad y condiciones pretendidas, vinculación Persona pertinente, asignación inicial efectiva y trazabilidad/histórico exigibles están realmente conservados. Nombre o email coincidente, existencia de otro Usuario de una Persona o un UsuarioRol aislado no bastan. No duplicar cuentas, restablecer credenciales, activar Usuario, dar Roles o reparar antecedentes para convertirlo en equivalente. Cuenta existente que requiera mantenimiento sigue actuación responsable independiente. No migrar automáticamente asignaciones antiguas por cambios actuales de Configuracion.

**Propuesta y continuidad:** presentar identidad, Persona propuesta o ausencia, contexto, Rol por defecto, asignación y efecto previstos, alcance y límites conocidos para confirmación expresa de nueva alta. No confirmación no aplica. Revalidar facultad, fuentes/contexto, identidad y vínculos, Configuracion efectiva y Rol, condiciones de asignación, equivalencia y conservación exigible inmediatamente antes de actuar. Cambio esencial, conflicto, equivalente surgido o indeterminación impide propuesta anterior; nueva propuesta requiere valoración/confirmación propias. Confirmación no suple regla o facultad ausentes.

**Acceso y credenciales:** el registro de Usuario no acredita autenticación ni abre sesión; tampoco garantiza habilitación, concede acceso irrestricto o ejecuta operaciones protegidas. Si la creación requiere condiciones de acreditación o mecanismo admitido, deben proceder de su fuente responsable y ser suficientemente conocidas; no inventar contraseñas por defecto, credenciales provisionales, invitación/canal obligatorio, algoritmo, recuperación o entrega de secretos. Falta de condición esencial impide. CU-001 y CU-003/004/005 conservan sus objetivos; no forzar include/extend o llamada a recuperación por antecedencia. El documento y las comunicaciones de resultado no exponen secretos.

**Histórico, resultados y fronteras:** conservar identidad nueva o equivalente, contexto/fundamento, Persona opcional y vínculo, referencia configurada aplicada con procedencia pertinente, asignación inicial efectiva, condiciones, Fecha, origen, actor y resultado exigibles, sin reconstruir pasado desde Configuracion/Roles actuales. Auditoria complementa sin sustituir histórico. RF-CAL-001/006, RN-CAL-001/002 y RF-CFG-005/RN-CFG-009 cuando Tipo proceda mantienen precisión, multiplicidad e interpretación; sin ramas fijas, unicidad general por Tipo o efecto inmediato/retroactivo universal. Resultados: registro nuevo o equivalente completo, propuesta no confirmada, impedimento o hechos conocidos con límites; no alta completa incumpliendo garantía. Comunicación posterior fallida no elimina un alta válida ya conservada.

Fuera autorregistro, primer administrador, ejecución interna del registro de Persona (CU-075 como actuación complementaria), catálogo Rol/Permiso, cambio de Configuracion, asignaciones adicionales o mantenimiento posterior, vinculación posterior independiente, alta masiva, migración, autenticación/credenciales/sesiones, políticas generales de delegación/aprobación, comunicaciones automáticas, atributos, métodos, datos y persistencia. Resto de PRC-016 y pausa DC-031 independientes.


## 3. Disparador y precondiciones

Solicitud administrativa manual de registrar una identidad Usuario, con contexto inicial identificable. Persona no es precondición universal; si se propone debe existir e identificarse en alcance permitido. Facultad, suficiencia, identidad, vínculo, configuración, Rol por defecto, admisibilidad y equivalente se comprueban en flujo; iniciar no presume que estén resueltos. El procedimiento de primer administrador queda fuera.

## 4. Recorrido principal

1. Gestor solicita registro; Sistema identifica solicitud y comprueba facultad específica antes de consultar contexto protegido.
2. Gestor precisa identidad, Persona opcional y condiciones. Si necesita Persona aún no registrada, puede iniciar CU-075 como complemento bajo actuación de un Gestor autorizado; después debe continuar con identidad realmente conservada y revalidar vínculo/propuesta según §13. Sistema recupera datos/reglas pertinentes y comprueba suficiencia, identidad y vínculo admisibles.
3. Resuelve Configuracion y Rol por defecto existentes y aptos; valora el conjunto, incluidas condiciones y garantía inicial efectiva. Ausencia esencial impide.
4. Ante equivalente completo conserva reconocimiento sin repetir alta, cambiar credenciales o reparar antecedentes. Para alta nueva presenta propuesta conjunta.
5. Gestor confirma o no confirma; no confirmación conserva decisión y comunica sin registrar. Confirmación no suple condiciones ausentes.
6. Revalida identidad/vínculos, configuración/Rol, condiciones, equivalencia, fuentes y facultad. Cambio esencial impide propuesta anterior.
7. Registra Usuario con UsuarioRol inicial por defecto como resultado conjunto, conserva fundamento, actor e histórico. Comprueba conservación exigible antes de comunicar alta completa; parcialidad/fallo/indeterminación comunica hechos y límites sin admitir fase estable de Usuario sin Rol.

## 5. Alternativas e impedimentos

| Situación | Tratamiento |
| --- | --- |
| Facultad/regla/contexto esenciales ausentes o indeterminados | Impedir sin suplirlos mediante confirmación |
| Persona no propuesta | No imponerla; continuar si las demás condiciones son válidas |
| Identidad/vínculo ambiguos, incompatibles o duplicados | Impedir sin fusionar, crear Persona o sustituir vínculos |
| Configuracion/Rol por defecto no sustentados | Impedir sin inventar valores, Roles, Permisos o alcance global |
| Equivalente completo conservado | Reconocer sin repetir alta o alterar cuenta/credenciales/asignaciones |
| Propuesta nueva no confirmada | Conservar decisión y comunicar sin registrar |
| Cambio esencial, conflicto o equivalente surgido antes de actuar | Impedir propuesta anterior; otra exige valoración/confirmación propias |
| Parcialidad/fallo/indeterminación de conservación | Hechos conocidos y límites; no alta completa ni estado final admisible de Usuario sin Rol |

## 6. Postcondiciones e histórico

Éxito: identidad Usuario y Persona opcional pertinente, UsuarioRol inicial efectivo del Rol por defecto activo/aplicable, condiciones, fundamento configurado, procedencia, Fechas, origen, actor e histórico exigibles conservados. Referencia configurada o intención de asignar no basta. Equivalente debe acreditar ese conjunto sin mantenimiento silencioso. No confirmación/impedimento previo no aplica propuesta. Límites no prueban ausencia de efectos ni rollback; impedir que se trate como alta completa o estado funcional estable válido un Usuario sin Rol. Fallo posterior de comunicación no borra alta válida.

## 7. Trazabilidad y representación UML

DOM-001 Usuario/UsuarioRol/Configuracion, DOM-003 §§12.1–12.3/12.7/12.9 y DC-001 §§7.1–7.3/8.1 conservan Persona 0..1 — 0..1 Usuario, Usuario 1 — 1..* UsuarioRol, Rol 1 — 0..* UsuarioRol. RF-SEG-001/RN-SEG-002 y PRC-016 §8.17 sustentan garantía inicial; RF-SEG-002/RN-SEG-005 y RN-AUD-001/002/003/004 trazabilidad; RF-CFG-001/002 y RN-CFG-001/002/007 configuración pertinente. RF-CAL-001/006, RN-CAL-001/002 y RF-CFG-005/RN-CFG-009 cuando Tipo proceda para temporalidad/clasificación. RF-SEG-003/CU-001 contextual, no invocación de autenticación. RF-000/DOM-002 siguen 0.9 En revisión.

Histórico H2: 03-INVENTARIO-CLASES.md y Relaciones_Unificadas.md, Clases 33 Persona, 36 Rol, 46 Usuario §§9.1–9.6 y 47 UsuarioRol §§10.1–10.6. Histórico de Usuario exige Persona y contiene validación pendiente de opcionalidad; prevalece asociación activa opcional en ambos extremos. No importar obligatoriedad histórica, email/username universales, unicidad técnica por pareja, tablas/FK/índices/UK, ramas fijas o asignador nulo como dispensa. IFH/IFAR conserva procedencia sin nueva fuente externa ni cambios; IFNT/IFFT no sustenta políticas inventadas. Fuente activa comprensible sin consultar histórico.

Actor **Gestor**, Use Case **Registrar un Usuario**, Association sin nombre; reutilizar elementos canónicos. Sin Actor por destinatario, Persona no interactiva, Configuracion, Rol o Auditoria. Sin include/extend por compartir garantía con CU-066; el registro no invoca automáticamente otro CU ni acredita un UCD individual construido. Futura vista temática independiente.

**Documentation exacta del Use Case:**

> Permite al Gestor registrar una identidad Usuario bajo facultad específica, con Persona opcional y asignación efectiva inicial del Rol por defecto configurado, conservando el conjunto y su histórico antes de considerar completa el alta, sin asegurar autenticación o acceso universal.

**Documentation exacta de la Association:**

> El Gestor solicita y precisa el registro de Usuario, confirma o no confirma la propuesta con su asignación inicial por defecto y recibe el resultado conjunto conservado o sus límites bajo facultad específica.

DA-073 útil por identidad/vínculo opcional, configuración/aptitud, garantía conjunta, equivalencia, confirmación/revalidación y conservación. DS-019 justificado según DS-000 §§5/6.1 por colaboración temporal de coordinación, resolución de Configuracion, registro con asignación inicial e histórico antes de responder alta completa; responsabilidades conceptuales sin clases técnicas o sistema externo inventado. No se crea por analogía numérica con DS-018. La lifeline de registro representa responsabilidad conjunta, no un Usuario nuevo cuya vida gráfica sea necesario crear; no imponer Create Message o fases físicas de escritura.

## 8. Aceptación y estado

**Consolidación 2026-10-19:** CU-075, DA-074 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada y revisión formal/global. CU-075: 48 criterios, 45 conformes y tres no aplicables; DA-074: 43 criterios, 40 conformes y tres no aplicables. CU-074 **1.1 — Consolidado** tras revisión de ampliación: 48 criterios, 46 conformes y dos no aplicables. Guías CU-075/CU-074 **0.1 — En elaboración**, revisión documental completada y materialización/contraste temáticos futuros pendientes. DA-073/DS-019 y guías DA/DS conservan 1.0 Consolidado, sin cambios de modelo. RF-000/DOM-002 conservan 0.9 En revisión. Véase Inventario §26.239.

Revisión y evidencia en la sección final de este documento. Las notas previas son antecedentes, sin pendientes operativos incompatibles con este cierre.

## 9. Contraste material de DA-073

**Antecedente:** §§9–12/14 revisan atribuciones anteriores; la atribución vigente a Gestor y el impacto en derivados figuran en §15. La ampliación de §13 se interpreta según esa atribución posterior.

**Cierre material 2026-10-19:** DA-073 — Registrar un Usuario, imagen y fav(10).xmi conformes: 33 nodos, dos particiones, 41 Control Flows y 18 guardas. Nombres, tipos, Documentation, pertenencias, extremos y guardas coinciden con fuente y guía. Sin correcciones materiales pendientes. CU-074, DA-073 y guías mantienen 0.1 En elaboración; DS-019 pendiente de construcción/contraste independiente; revisión formal/global y fase En revisión guardada antes de primera consolidación pendientes (§26.231).

**Entrega:** DA-073 — Registrar un Usuario.jpg y fav(10).xmi, recibidos el 2026-10-19. Imagen abierta y revisada independientemente pese al aviso inicial de ruta ausente. Adjuntos conservados sin modificación; sufijo automático no es error documental. Conformidad limitada a DA-073, no a DS-019 u otros diagramas contenidos en la exportación.

**Contraste completo:** 33 nodos (20 Actions, nueve Decision Nodes, dos Merge, un Initial Node y un Activity Final Node), dos particiones, 41 Control Flows en modelo y representación y 18 guardas sí/no. Nombres, tipos, pertenencias, extremos y guardas conformes a tabla canónica. Documentation del diagrama, dos particiones y 33 nodos coincide con la fuente y la guía. Sin flujos omitidos, adicionales o con nombre. Propiedades, Documentation local y conexiones de los 33 pasos de la guía conservan la definición comprobada.

**Orden y recorridos:** facultad y contexto antes de identidad y vínculo opcional con Persona; resolución de Configuracion/Rol por defecto y valoración de garantía conjunta antes de equivalente. Registro equivalente completo conduce a reconocimiento y Merge sin aplicar alta nueva. Propuesta presentada y confirmada antes de revalidación y registro conjunto. Fundamento/responsabilidad e histórico antes de comprobar completitud; comunicación completa o límites diferenciados. No confirmación conserva decisión y comunica sin registrar. Seis impedimentos previos confluyen antes de motivo/comunicación; cuatro comunicaciones alcanzan Fin mediante flujos explícitos sin nombre ni guarda.

Cada Action una entrada/salida; decisiones una entrada y dos salidas guardadas; Merge de alternativas sin sincronización. Inicio sin entrada, Fin cuatro entradas y sin salida. Grafo coincide con el canónico: once caminos comprobados, todos los nodos alcanzables con continuación a Fin, sin Fork/Join, bucle, espera o interrupción.

**Garantía y fronteras:** Persona opcional, sin crearla automáticamente o fusionar identidades. Configuracion identifica el Rol por defecto existente y apto, sin conceder capacidades directamente. El registro nuevo conserva Usuario y UsuarioRol inicial activo/aplicable como conjunto funcional, sin fase estable de Usuario sin Rol ni orden técnico de escrituras impuesto. Referencia configurada o intento no bastan. Falta de conservación esencial conduce a hechos/límites, sin alta completa, aceptación de Usuario sin Rol como estado final válido, ausencia absoluta de efectos o rollback supuestos. No modificar configuración/catálogos u otras asignaciones para compensar. Histórico independiente de Auditoria; registro no acredita autenticación, apertura de sesión, habilitación o acceso universal.

**Revisión visual independiente:** nombres completos y legibles, 18 guardas visibles, particiones delimitadas y cruces diferenciados de convergencias mediante saltos/trazado. Se siguen identidad/Persona opcional, configuración/aptitud, garantía, equivalente, confirmación/revalidación, impedimentos, no confirmación y cuatro finales sin recortes ni ambigüedades relevantes. Confirmación y su decisión en Administrador del Sistema; restantes responsabilidades en particiones previstas. Sin ajustes gráficos pendientes. XMI complementa y no sustituye esta inspección visual.

**Estado:** contraste material de DA-073 cerrado sin diferencias. CU-074, DA-073, DS-019 y guías mantienen 0.1 En elaboración. Siguiente trabajo material: construir DS-019 con su guía y contrastar su imagen/XMI independientemente; el presente cierre no lo acredita. Después revisión formal/global y fase En revisión guardada antes de primera consolidación. No se requieren nuevos adjuntos de DA-073 mientras no cambie su modelo. Futura materialización temática CU, cierres anteriores, RF-000/DOM-002 En revisión y pausa DC-031 independientes.


## 10. Revisión material inicial de DS-019

**Revisión material 2026-10-19:** DS-019 — Registrar un Usuario, imagen y fav(20261019-115213).xmi contrastados: cinco participantes, 40 mensajes (17 síncronos y 23 replies), cinco alt y 11 guardas. Documentation, nombres, tipos y operandos conformes. Pendientes corregir destino de E16 y origen de E17: ambos deben corresponder a Registro de Usuario y asignación inicial, en lugar de Resolución de Configuracion. Material DS abierto; DA-073 mantiene cierre §26.231. CU-074, DA-073, DS-019 y guías siguen 0.1 En elaboración (§26.232).

**Entrega:** DS-019 — Registrar un Usuario.jpg y fav(20261019-115213).xmi, recibidos el 2026-10-19. Imagen abierta y revisada independientemente pese al aviso inicial de ruta ausente. Adjuntos conservados sin modificación; nombre fechado de XMI admisible. Conformidad de esta revisión limitada a DS-019, no a otros diagramas de la exportación.

**Correcciones pendientes en Visual Paradigm:**

| Mensaje | Campo incorrecto | Valor actual | Valor correcto |
| --- | --- | --- | --- |
| 16 — Revalidar registro y garantía conjunta | Destino | Resolución de Configuracion | Registro de Usuario y asignación inicial |
| 17 — Devolver continuidad del registro confirmado | Origen | Resolución de Configuracion | Registro de Usuario y asignación inicial |

Extremos completos, ya correctos en fuente §5 y guía pasos 16/17:

| Mensaje | Tipo UML | Origen | Destino | Responde a |
| --- | --- | --- | --- | --- |
| Revalidar registro y garantía conjunta | Synchronous Message | Coordinación del registro | Registro de Usuario y asignación inicial | No es reply |
| Devolver continuidad del registro confirmado | Reply Message | Registro de Usuario y asignación inicial | Coordinación del registro | Revalidar registro y garantía conjunta — mensaje 16 |

Mantener ambos dentro de Facultad inicial de registro [facultad inicial suficiente] → Admisibilidad y equivalencia del registro [alta nueva admisible] → Confirmación del registro propuesto [propuesta confirmada], después de Devolver configuración actual y cambios conocidos (15) y antes del alt Continuidad del registro confirmado. No moverlos a otro operando ni dejar ninguno de sus dos eventos en el padre. No cambiar nombres o Documentation. La responsabilidad de Configuracion ya resuelve/revalida su valor en 14/15; revalidar identidad, vínculos, garantía y facultad del registro corresponde a la responsabilidad de registro en 16/17.

**Contraste conforme restante:** cinco participantes, 40 mensajes en orden vertical/numérico canónico, 17 Synchronous Messages y 23 Reply Messages, cinco Combined Fragments alt y 11 operandos/guardas. Sin mensajes omitidos o adicionales. Documentation de diagrama, cinco participantes, cinco fragmentos, once operandos y 40 mensajes conforme. Nombres, tipos, guardas, anidamiento y pertenencia de ambos eventos de cada mensaje a su operando coinciden. Extremos de los otros 38 mensajes conformes. La exportación no contiene bloque separado de Documentation para Interaction; se informa esa limitación sin tratarla como defecto de un campo editable ausente. Documentation del diagrama sí está exportada y es conforme.

Guía coincide con fuente en propiedades, Documentation local, jerarquía, mensajes, extremos y solicitudes asociadas a replies. Se comprobaron siete caminos excluyentes con replies anidados correctamente y una respuesta terminal por camino. La exportación no ofrece un enlace explícito independiente a la llamada de cada reply; tipo, orden, extremos y operandos permiten contrastar la correspondencia conceptual, conservando como requisito que 17 responda a 16 tras corregir sus extremos. No se acredita un vínculo técnico no exportado.

**Orden funcional:** resolución y valoración preceden a propuesta, confirmación y revalidación. Registro conjunto sólo tras continuidad confirmada, histórico y comprobación conjunta antes de comunicar alta completa. Equivalente, no confirmación e impedimentos no invocan registro nuevo. Persona opcional; Configuracion referencia Rol por defecto pero no materializa UsuarioRol. No fase estable de Usuario sin Rol, alta completa ante parcialidad o rollback supuesto. Histórico independiente de Auditoria y comunicación posterior fallida sin borrar alta válida.

**Inspección visual y activaciones:** nombres y guardas legibles, cinco participantes identificados, operandos y anidamiento diferenciados y mensajes 1–40 en orden. Imagen confirma que 16/17 alcanzan la lifeline de Configuracion; es corrección funcional de extremos, no mero ajuste de activación. Trece formas de activación exportadas; no se exige cantidad fija ni modificar manualmente barras automáticas que no cambien comportamiento o pertenencia. Tras reconectar, conservar activaciones automáticas compatibles y revisar representación resultante.

**Estado y siguiente trabajo:** 0.1 En elaboración. Corregir 16/17 en el modelo editable y enviar nueva imagen y XMI, porque cambia la representación de sus extremos. Recontrastar el conjunto antes de cerrar material; después revisión formal/global con fase En revisión guardada antes de primera consolidación. DA-073 conserva su cierre material independiente. No se modifican fuente o guía funcionales, cuya definición ya es correcta; se añade constancia del contraste. Futura vista CU, cierres anteriores, RF-000/DOM-002 En revisión y pausa DC-031 conservados.


## 11. Cierre material de DS-019

**Cierre material 2026-10-19:** DS-019 — Registrar un Usuario, imagen corregida y fav(20261019-115446).xmi conformes. Extremos 16/17 corregidos; cinco participantes, 40 mensajes (17 síncronos y 23 replies), cinco alt y 11 guardas, sin diferencias pendientes. DA-073 conserva cierre §26.231. CU-074, DA-073, DS-019 y guías mantienen 0.1 En elaboración; pendientes revisión formal/global y fase En revisión guardada antes de primera consolidación (§26.233).

**Entrega corregida:** DS-019 — Registrar un Usuario(1).jpg y fav(20261019-115446).xmi, recibidos el 2026-10-19. Imagen abierta y revisada independientemente; aviso inicial de ruta ausente resuelto mediante lectura directa. El sufijo automático (1) no es error documental. Adjuntos conservados sin modificación. Conformidad limitada a DS-019, no a los demás diagramas del XMI.

**Correcciones cerradas:** 16 — Revalidar registro y garantía conjunta va de Coordinación del registro a Registro de Usuario y asignación inicial. 17 — Devolver continuidad del registro confirmado vuelve de Registro de Usuario y asignación inicial a Coordinación del registro y corresponde a 16. Ambos eventos de cada mensaje permanecen en el operando propuesta confirmada, después de 15 y antes del alt Continuidad del registro confirmado. Resolución de Configuracion conserva su comprobación propia en 14/15. Las dos incidencias de §26.232 quedan resueltas sin cambiar fuente, guía, nombres o Documentation.

**Recontraste completo:** cinco participantes, 40 mensajes, 17 Synchronous Messages y 23 Reply Messages, cinco Combined Fragments alt y once operandos/guardas. Nombres, tipos, extremos y pertenencia de ambos eventos de los 40 mensajes conformes; guardas y anidamiento coinciden con definición. Documentation del diagrama, cinco participantes, fragmentos, operandos y mensajes conforme. Sin mensajes omitidos o adicionales; orden vertical y numeración 1–40 coincidentes. Fuente y guía conservan propiedades locales, Documentation exacta, padres/operandos/posiciones y correspondencia conceptual de replies.

La exportación no proporciona bloque independiente de Documentation de Interaction ni un enlace explícito independiente a la solicitud de cada reply. Se conservan esas limitaciones del formato, sin tratar como defecto un campo editable no exportado o afirmar vínculos técnicos no acreditados. Tipos, orden, extremos y operandos permiten contrastar correspondencia conceptual. Siete caminos estructurales comprobados con replies anidados y una única respuesta terminal por ejecución; no se invoca registro nuevo en equivalente, no confirmación o impedimentos. Registro sólo tras propuesta confirmada/revalidada; histórico y comprobación conjunta antes de comunicar alta completa.

**Revisión visual y activaciones:** los mensajes 16/17 alcanzan la lifeline correcta; nombres íntegros y legibles, cinco participantes, guardas y operandos diferenciados y anidamiento comprensible. Sin recortes ni ajustes gráficos pendientes. Catorce formas de activación exportadas; cantidad no normativa. Se aceptan las barras automáticas de Visual Paradigm conforme a DS-000 §13.11 cuando no alteran mensajes, orden o pertenencia, sin imponer división manual o interpretarlas como duración, método, hilo, bloqueo o transacción. La barra que pueda atravesar gráficamente un mensaje no cambia su extremo real, comprobado mediante XMI.

**Garantía funcional:** Persona opcional y Configuracion como referencia, sin concesión directa de capacidades. El registro conserva Usuario con UsuarioRol inicial efectivo, activo/aplicable, sin fase funcional estable de Usuario sin Rol. Comprobación de conjunto e histórico exigibles antes de respuesta completa; límites no acredita éxito, ausencia de efectos, rollback o estado final válido de Usuario sin Rol. Histórico independiente de Auditoria. Comunicación posterior fallida no borra alta válida. Lifelines conceptuales contextuales, sin clases técnicas o creación gráfica de la instancia Usuario.

**Estado:** material de DS-019 cerrado sin diferencias; §26.232 queda como antecedente resuelto. DA-073 mantiene cierre material independiente. CU-074, DA-073, DS-019 y guías siguen 0.1 En elaboración; siguiente revisión formal/global con fuentes vigentes y fase En revisión guardada antes de primera consolidación. No se requieren más adjuntos mientras no cambien los modelos. Futura vista temática CU, cierres anteriores, RF-000/DOM-002 En revisión y pausa DC-031 conservados.


**Fase de revisión formal 2026-10-19:** 0.1 — En revisión. Cierres materiales DA-073 §26.231 y DS-019 §26.233 conservados; se comprueba globalmente la unidad con fuentes vigentes antes de decidir primera consolidación, conforme a ARQ-000 §21.18.


## 12. Revisión formal y global y primera consolidación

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
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: registro administrativo de identidad Usuario con garantía inicial y resultado propios. |
| 2 | existe un actor externo justificable; | Conforme | §§1/3/4: Actor externo solicita, precisa y confirma o no confirma propuesta. |
| 3 | el actor principal está correctamente identificado; | Conforme | §§1/2/7: Administrador del Sistema atribuido expresamente por CU-000 §9.5 bis bajo facultad específica de registro. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | §1: destinatario y Persona opcional no tienen interacción externa propia; no se añaden como Actores secundarios. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | §7: Configuracion, Rol, Persona no interactiva y Auditoria no se convierten en Actores. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §2: Usuario identidad de acceso, Persona física, funciones académicas, Rol y Permiso diferenciados. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §1: CU-066 a CU-073 actúan sobre sujetos existentes; ninguno registra Usuario con su asignación inicial. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | §1: alta conjunta reconocible y garantía expresa de RF-SEG-001/RN-SEG-002, no control trivial aislado. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | §2: excluye Persona nueva, autorregistro, primer administrador, catálogos y mantenimiento posterior autónomo. |
| 10 | el alcance está suficientemente delimitado; | Conforme | §2: un registro administrativo con identidad, Persona opcional y Rol por defecto efectivo en contexto pertinente. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: solicitud administrativa coherente con Inicio/Solicitar registro de Usuario de DA. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | §3: contexto inicial identificable; facultad, identidad, vínculo, configuración y admisibilidad se comprueban en flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4: facultad, datos/contexto, identidad/vínculo, configuración/aptitud, conjunto, equivalente o propuesta, confirmación/revalidación y conservación. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5: Persona no propuesta, equivalente completo y no confirmación con tratamiento propio. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5: impedimentos previos y parcialidad/fallo/indeterminación tras intento diferenciados de no confirmación voluntaria. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6: identidad, UsuarioRol inicial efectivo e histórico exigibles para alta completa; límites sin resultado ficticio. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | §§4–6: resultados derivados sin admitir fase estable de Usuario creado sin Rol. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7: RN-SEG-001/002/003/004/005, RN-CFG y RN-AUD referenciadas desde fuentes responsables. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | §7: RF-SEG-001/002 directos y RF-SEG-003 contextual; configuración y temporalidad según su alcance, sin invocación automática de autenticación. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | §§1/7: PRC-016 §8.17 aporta garantía, sin presentarlo como procedimiento completo de registro de cuentas. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | §§2/7: Usuario/Persona opcional y UsuarioRol efectivo con multiplicidades de DOM-003/DC-001. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | §§2/6: Auditoria complementa sin sustituir histórico y no se convierte en Actor. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4/DA/DS: resultado completo, equivalente, no confirmación, impedimento y límites se comunican. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | §§1/7: selección §26.229, inicio §26.230 y garantía expresa de creación sustentan el objetivo. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | §7: referencias puntuales; CU concreta procedimiento sin declarar que RF/PRC ya lo definían íntegro. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | §7: UsuarioRol como relación funcional no impone include, extend o clases técnicas. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | §7: no include confirmado. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | §7: no extend confirmado. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | §7: compartir garantía con CU-066 o antecedencia de autenticación no crea relación UML obligatoria. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | §7: Association Actor–objetivo suficiente, sin conexiones decorativas. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | §2: sin identificador técnico, framework, endpoint, algoritmo de credenciales o orden físico de escrituras impuestos. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | §7: H2 se utiliza como apoyo y contraste frente a fuentes activas. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | §7: no se importa obligatoriedad histórica de Persona, email/username universales, claves o ramas fijas. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | §§1–7: objetivo comprensible con fuentes activas sin consultar histórico. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | §7: vista temática futura evaluada, sin UCD individual aislado ni materialización acreditada por DA/DS. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | §7: DA-073 útil por identidad opcional, configuración, garantía, equivalencia y conservación. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | §7: DS-019 evaluado y justificado conforme a DS-000 §§5/6.1. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | §7: DS aporta coordinación temporal antes de alta completa; sin correspondencia numérica obligatoria o ausencia de externo como exclusión. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | §7: términos y pasos no crean automáticamente Actor, lifeline, clase o Create Message. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía CU paso 1: Actor canónico reutilizado y Documentation general exacta desde CU-000 §9.5 bis. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía CU pasos 2/3: Use Case/Association reutilizables sin duplicación por vista. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | §7 y guía CU: nombres, extremos y Documentation coincidentes; Actor conserva descripción canónica. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación de CU-074, sin cambio de CU previamente consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU e inventario §26.234 reflejan CU-074 1.0 Consolidado. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | Fase 0.1 En revisión guardada antes de 1.0 Consolidado conforme a ARQ-000 §21.18 y NOM-001 §14.4. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | §2: Rol por defecto, UsuarioRol, Persona opcional, Configuracion, Estado, Fecha e histórico mantienen terminología vigente. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | §§2/5/6: sin pendiente esencial del objetivo; credenciales responsables, mantenimiento y futura vista mantienen fronteras declaradas. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | §§2/6/7: identidad, fundamento configurado, origen, actor e histórico conservados para evolución posterior. |


## 13. Alta complementaria de Persona desde el registro de Usuario

**Ampliación 2026-10-19, versión 1.1; revisión y consolidación documental cerradas en §14:** decisión funcional Inventario §26.236 y formalización §26.237, RN-PER-001/002 y RF-PER-001/002.

Durante la precisión de identidad y Persona opcional del paso 2, podrá iniciarse Registrar una Persona (CU-075) si se necesita una identidad aún no conservada. Se conserva el trabajo administrativo de origen pertinente y se ejecuta el alta personal bajo Gestor autorizado. El Gestor que registra Usuario podrá iniciar el alta personal complementaria si reúne también la facultad específica de CU-075. No se presupone una facultad por disponer de la otra ni se concede registro universal de cuentas o Personas.

CU-075 devuelve identidad nueva o existente admisible conservada, no confirmación, impedimento o hechos/límites. Sólo una identidad suficientemente determinada podrá proponerse como Persona. El registro de Usuario revalida sus propias condiciones, correspondencia, vínculos 0..1 en ambos extremos, propuesta y garantía inicial; éxito personal no crea Usuario ni autoriza asociación automáticamente. Ante cancelación o resultado incierto, no inventar Persona creada o vínculo completo: continuar sin Persona sólo si el Gestor lo propone y las reglas lo admiten, mediante propuesta válida propia, o dejar el registro sin aplicar. No adaptar una propuesta ya confirmada silenciosamente.

Una Persona válidamente registrada no se borra automáticamente si luego no se registra Usuario. La comunicación de retorno tampoco implica autenticación, asignaciones adicionales o funciones académicas. Mantener garantía efectiva inicial del Rol por defecto para toda alta válida de Usuario.

**Representación:** el procedimiento complementario está en CU-075/DA-074. DA-073 y DS-019 siguen representando la comprobación/registro con Persona existente cuando se propone; no se incorporan a ellos nodos, mensajes, participantes o documentación de alta personal. Se conserva su diagrama exacto y no se necesita nueva exportación por esta ampliación externa. La revisión documental evaluará coherencia de la frontera; no se afirma contraste material de un recorrido que esos diagramas no muestran. No añadir include/extend por la sola existencia de este punto de entrada; la futura vista temática valorará su semántica. Nombres y Documentation exacta del Actor, Use Case y Association de CU-074 permanecen compatibles y sin modificación.


## 14. Revisión formal y global de la ampliación de frontera

**Consolidación 2026-10-19:** CU-075, DA-074 y guía DA **1.0 — Consolidado**, tras fase **0.1 — En revisión** guardada y revisión formal/global. CU-075: 48 criterios, 45 conformes y tres no aplicables; DA-074: 43 criterios, 40 conformes y tres no aplicables. CU-074 **1.1 — Consolidado** tras revisión de ampliación: 48 criterios, 46 conformes y dos no aplicables. Guías CU-075/CU-074 **0.1 — En elaboración**, revisión documental completada y materialización/contraste temáticos futuros pendientes. DA-073/DS-019 y guías DA/DS conservan 1.0 Consolidado, sin cambios de modelo. RF-000/DOM-002 conservan 0.9 En revisión. Véase Inventario §26.239.

**Normas y fase:** aplicados CU-000 §25, DA-000 §19, DS-000 §§5/6.1 para decisión de no crear un nuevo DS, ARQ-000 §21.18, NOM-001 §14.4/14.5, NOM-002 §§24.8/24.9 y reglas de Actor/Activity Partition, NOM-004 §§9/10. Guardadas fases 0.1 En revisión de CU-075/DA-074/guía DA y 1.1 En revisión de CU-074 antes de decidir consolidación. Guías CU con ciclo de futura materialización independiente. Matrices literales por criterio con evidencia, no acreditación de vistas CU aún no construidas.

**Fuentes, objetivo y Actor:** RN-PER-001/002 y RF-PER-001/002 formalizan la decisión directa del responsable funcional (§26.236). Objetivo de identidad personal autónomo, Gestor bajo facultad específica; alta independiente o desde documentos participantes reutiliza identidad/capacidad y conserva trabajo de origen. DOM-001 Persona y DOM-003 §§4.4/4.5/5.1/5.2 mantienen persona física, información común y especializaciones/participaciones propias. Usuario opcional 0..1 en ambos extremos. CU-058 contacto y CU-074 cuenta conservan objetivos distintos. No PRC de otro ámbito presentado como procedimiento completo personal.

**Identidad, funciones y seguridad:** información suficiente conforme a reglas responsables, sin documento, email, sexo, contacto o cuenta universales impuestos. Identidad ambigua o condición esencial desconocida impide; coincidencia de nombre/contacto no prueba identidad ni autoriza fusión, corrección o duplicación. Equivalente requiere Persona existente inequívoca y admisible en alcance sin mantenimiento silencioso. El Gestor determina la función pertinente en su procedimiento responsable; no se crea automáticamente toda especialización o participación por registrar Persona. RN-SEG-004 mantiene Rol de seguridad para Usuario/UsuarioRol y no para función de Persona. Gestor no adquiere facultad universal de cuentas o asignaciones por el alta personal.

**Propuesta, efectos y continuidad:** alta nueva con presentación, confirmación y revalidación de facultad, identidad/equivalencia, reglas y alcance. Cambio esencial impide propuesta anterior; no confirmación no registra. Conservación de identidad, información admitida, finalidad/fundamento, contexto/origen, actor y Fechas/histórico exigibles antes de resultado completo. RN-AUD-001/002/003/004 mantiene histórico independiente de Auditoria y origen real; RF-CAL-001/006 y RN-CAL-001/002 distinguen Fecha funcional y marca técnica, naturaleza/precisión y multiplicidad pertinentes. Tipo sólo cuando proceda, sin ramas fijas o unicidad general. Parcialidad o indeterminación comunica hechos/límites sin éxito ficticio, ausencia absoluta de efectos o rollback supuesto; fallo posterior de comunicación no elimina alta válida.

Desde contexto, resultado devuelve identidad identificable para continuar y revalidar documento, vínculo, función o participación según sus propias reglas. No equivale a haberlos completado. Cancelación del origen no elimina automáticamente identidad reutilizable conservada. No CU distinto por punto de entrada, include/extend forzado, interfaz, transacción o clase técnica inventados. La pauta transversal de RF-000 §7.7 se aplica a elementos participantes con fuente propia y facultades, no a cualquier concepto desde cualquier documento.

**Ampliación CU-074:** §13, frontera y paso 2 admiten iniciar CU-075 por Gestor autorizado y volver con Persona realmente conservada; no se presupone que Administrador y Gestor sean el mismo Actor ni que una facultad implique la otra. Comprobar identidad, vínculo opcional singular y nueva continuidad de propuesta/garantía de Usuario. Cancelación/impedimento/límites personales no crean vínculo ficticio; continuar sin Persona sólo como propuesta propia admitida, sin adaptar silenciosamente lo confirmado. Usuario válido conserva asignación inicial efectiva del Rol por defecto según RN-SEG-002/RF-SEG-001, sin fase estable de cuenta sin Rol ni capacidad directa desde Configuracion.

Revisado impacto según criterio CU 43: CU-074 y guía CU/índice/inventario actualizados. DA-073 y DS-019 y sus guías se conservan byte a byte respecto al inicio de esta revisión: siguen comprobando Persona existente si se propone; no pretenden representar el alta personal complementaria externa. Nombres, Documentation, extremos, guardas, participantes y operandos exactos inalterados. Sus cierres previos conservan alcance, no se extienden a un recorrido nuevo no dibujado; no es necesaria nueva exportación por la ampliación de frontera. Tampoco se añade Gestor a sus diagramas por inferencia. Use Case/Association y Actor canónicos de CU-074 compatibles, sin cambio de textos exactos.

**DA-074, construcción y material:** 30 nodos, dos particiones, 37 flujos y 16 guardas; 18 Actions, ocho decisiones, dos Merge, Initial y Activity Final. Diez caminos comprobados, nodos alcanzables con continuación a Fin; alta sólo tras presentación, confirmación y revalidación; equivalente sin alta y cuatro resultados diferenciados. Sin Fork/Join, bucle, espera o interrupción. Fuente/guía coinciden: 30 pasos con tipo/nombre/partición/posición y Documentation íntegra local, 37 flujos con extremos/guardas cuando existen ambos nodos. Actor Gestor general reutilizado y partición contextual diferenciada según NOM-002; sin conexiones artificiales Actor–Partition.

Imagen DA-074 — Registrar una Persona.jpg inspeccionada independientemente y fav(20261019-140046).xmi contrastado en §26.238: nombres, tipos, Documentation, pertenencias, extremos y guardas sin diferencias. Legibilidad, cruces/convergencias, rama equivalente, no confirmación, impedimentos y cuatro finales conformes. Cierre material de esa entrega mantenido, sin modificar campos UML; no se requieren nuevos adjuntos. No se extiende revisión material a otros diagramas del XMI.

**DS, UCD y guías:** DA aporta representación suficiente del alcance actual; no colaboración temporal adicional confirmada que justifique DS nuevo según DS-000 §§5/6.1. No se descarta por ausencia de externo; no se inventan lifelines o servicios para fabricarlo. Futura vista temática CU evaluará objetivos y asociaciones sin duplicar Actor/Use Case o forzar include/extend. Guías CU mantienen propiedades y Documentation exacta compatibles con fuentes; revisión documental cerrada sin afirmar materialización temática. DA construido no acredita por sí solo Use Case/Association de esa vista.

**Histórico y gobierno:** H2, inventario de clases y Relaciones_Unificadas.md Clase 33 §§6.1–6.5, apoyo contrastado. No importar personas jurídicas, documento/sexo obligatorios, códigos Tipo, servicios, métodos, unicidades técnicas, FK/índices/constraints del histórico. Inventarios de fuentes conservan procedencia sin nueva fuente externa; la decisión funcional nueva está trazada en §26.236 y formalizada en RN/RF-PER. RF-000/DOM-002 siguen 0.9 En revisión sin consolidación global implícita. Revisión actual comprensible sin consultar el histórico.

Comprobados propósito, alcance, estructura, coherencia interna/transversal, fuentes, referencias, enlaces/rutas, dependencias, términos, ejemplos, pendientes, cabeceras, fecha, versiones/estados y trazabilidad según ARQ-000 §21.18. Sin pendiente esencial de estos objetivos; detalle futuro de datos/identificación no se convierte en política inventada. Pausa DC-031, implementación, atributos/métodos/datos y otros objetivos independientes. Índices e inventario reflejan decisiones actuales; notas fechadas previas permanecen como antecedentes y quedan sustituidas operativamente por este cierre.

| Nº | Criterio literal | Resultado | Evidencia y alcance |
| ---: | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: registro administrativo de identidad Usuario con garantía inicial y resultado propios. |
| 2 | existe un actor externo justificable; | Conforme | §§1/3/4: Actor externo solicita, precisa y confirma o no confirma propuesta. |
| 3 | el actor principal está correctamente identificado; | Conforme | §§1/2/7: Administrador del Sistema atribuido expresamente por CU-000 §9.5 bis bajo facultad específica de registro. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | §§1/13: Persona no interactiva no Actor; Gestor actúa en alta complementaria CU-075, no Actor añadido al registro interno de Usuario. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | §7: Configuracion, Rol, Persona no interactiva y Auditoria no se convierten en Actores. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §2: Usuario identidad de acceso, Persona física, funciones académicas, Rol y Permiso diferenciados. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §1: CU-066 a CU-073 actúan sobre sujetos existentes; ninguno registra Usuario con su asignación inicial. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | §1: alta conjunta reconocible y garantía expresa de RF-SEG-001/RN-SEG-002, no control trivial aislado. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | §§2/13: registro de Usuario conserva su objetivo; alta personal se ejecuta como actuación complementaria externa conforme a CU-075. |
| 10 | el alcance está suficientemente delimitado; | Conforme | §§2/13: facultad de cuenta y alta personal diferenciadas, origen conservado y vínculo opcional revalidado. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: solicitud administrativa coherente con Inicio/Solicitar registro de Usuario de DA. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | §3: contexto inicial identificable; facultad, identidad, vínculo, configuración y admisibilidad se comprueban en flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4 paso 2 y §13: iniciar alta personal complementaria si procede, volver con identidad real y revalidar antes de continuar el registro. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §§5/13: Persona ausente admitida, existente o procedente de alta complementaria; no confirmación/impedimento personal no implica vínculo ficticio. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5: impedimentos previos y parcialidad/fallo/indeterminación tras intento diferenciados de no confirmación voluntaria. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6: identidad, UsuarioRol inicial efectivo e histórico exigibles para alta completa; límites sin resultado ficticio. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | §§4–6: resultados derivados sin admitir fase estable de Usuario creado sin Rol. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §§7/13: RN-PER-001/002 añadidas junto a reglas de garantía inicial y trazabilidad de Usuario. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | §13: RF-PER-001/002 sustentan complemento; RF-SEG conserva alta de cuenta, facultad y garantía propias. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | §§1/7: PRC-016 §8.17 aporta garantía, sin presentarlo como procedimiento completo de registro de cuentas. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | §§2/7: Usuario/Persona opcional y UsuarioRol efectivo con multiplicidades de DOM-003/DC-001. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | §§2/6: Auditoria complementa sin sustituir histórico y no se convierte en Actor. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4/DA/DS: resultado completo, equivalente, no confirmación, impedimento y límites se comunican. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | §13: decisión funcional §26.236 formalizada y CU-075 sustentan ampliación de frontera, no un nuevo objetivo de cuenta. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | §7: referencias puntuales; CU concreta procedimiento sin declarar que RF/PRC ya lo definían íntegro. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | §§7/13: inicio contextual no obliga a include/extend; vista temática futura valorará semántica. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplica | §7: no include confirmado. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplica | §7: no extend confirmado. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | §13: secuencia temporal complementaria no impone conector UML. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | §7: Association Actor–objetivo suficiente, sin conexiones decorativas. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | §2: sin identificador técnico, framework, endpoint, algoritmo de credenciales o orden físico de escrituras impuestos. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | §7: H2 se utiliza como apoyo y contraste frente a fuentes activas. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | §7: no se importa obligatoriedad histórica de Persona, email/username universales, claves o ramas fijas. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | §§1–7: objetivo comprensible con fuentes activas sin consultar histórico. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | §§7/13 y guía CU: futura vista temática evaluará coexistencia de objetivos sin duplicación o inclusión automática. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | §7: DA-073 útil por identidad opcional, configuración, garantía, equivalencia y conservación. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | §7: DS-019 evaluado y justificado conforme a DS-000 §§5/6.1. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | §7: DS aporta coordinación temporal antes de alta completa; sin correspondencia numérica obligatoria o ausencia de externo como exclusión. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | §13: Gestor en alta personal no se añade por inferencia como Actor o participante de DA-073/DS-019. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía CU paso 1: Actor canónico reutilizado y Documentation general exacta desde CU-000 §9.5 bis. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía CU pasos 2/3: Use Case/Association reutilizables sin duplicación por vista. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | §7 y guía CU: Actor/Use Case/Association exactos compatibles y sin modificación; contraste futuro independiente. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | Conforme | Revisión de impacto: §13/flujo/frontera/guía/índice actualizados; DA-073/DS-019 y guías exactos preservados y comprobados por huella, sin nuevo material ficticio. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU e inventario §26.239 reflejan CU-074 1.1 Consolidado. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | 1.1 En revisión guardada y revisada antes de 1.1 Consolidado, modificación menor compatible según NOM-001 §14.5. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | §2: Rol por defecto, UsuarioRol, Persona opcional, Configuracion, Estado, Fecha e histórico mantienen terminología vigente. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | §13: resultados de alta personal y condiciones de continuación resueltos; sin pendiente esencial de la ampliación. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | §13: identidad, origen, garantía inicial e histórico conservados; futuros cambios se propagarán sólo por impacto real. |

## 15. Gestor como Actor del registro de Usuario

**Corrección funcional 2026-10-27 (§26.434), por indicación expresa del responsable del proyecto:** el Actor de **Registrar un Usuario (CU-074)** es **Gestor**, bajo facultad específica de registro. Las ocho actuaciones de asignación, baja, modificación de condiciones y reactivación de Roles/Permisos (CU-066–073) conservan **Administrador del Sistema**. Registrar Usuario no concede al Gestor facultad para administrar esas asignaciones.

Se mantiene la asignación inicial automática y efectiva del Rol por defecto resuelto desde Configuracion como parte del resultado conjunto del alta; no selección discrecional de otro Rol ni alta completa sin Rol. Persona sigue opcional; su alta complementaria CU-075 también requiere la facultad específica correspondiente del Gestor. Una facultad no se presupone por disponer de la otra. No autorregistro o cambio de política de autenticación, sesiones, Roles o Permisos.

La corrección se propaga por impacto real a CU-074, DA-073, DS-019 y sus guías, además de la guía temática e índices. Los documentos previamente Consolidados mantienen estado, con incremento menor compatible; no nueva primera consolidación. Las guías CU-074 y temática permanecen 0.1 En elaboración. Los cierres y matrices antiguos se conservan como antecedentes de la versión anterior, no como evidencia de la nueva atribución. **Pendiente contraste material del cambio de Actor/partición/participante con imágenes actualizadas de DA-073/DS-019 y XMI; no se afirma cerrado por editar documentos.**

**Versión vigente: 1.2 — Consolidado.** Revisión de impacto: Actor y textos de §7 cambian; facultad específica, identidad, Persona opcional, propuesta, revalidación, garantía inicial e histórico se conservan. La afirmación anterior de no incorporar Gestor a DA-073/DS-019 sólo por alta personal no se aplica a esta decisión expresa de cambiar el Actor principal. Los cambios materiales ahora sí deben propagarse a esos derivados.

## 16. Contraste material del cambio de Actor y vistas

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

