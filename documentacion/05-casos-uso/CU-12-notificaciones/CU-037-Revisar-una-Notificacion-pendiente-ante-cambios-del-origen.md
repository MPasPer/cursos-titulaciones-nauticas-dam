# CU-037 — Revisar una Notificacion pendiente ante cambios del origen

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-037 — Revisar una Notificacion pendiente ante cambios del origen |
| **Identificador** | CU-037 |
| **Versión** | 1.1 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-08 |
| **Última revisión** | 2026-11-19 |
| **Descripción** | Permite al Usuario autorizado revisar una Notificacion pendiente frente al contexto vigente de su origen, determinar y conservar su continuidad de validez o las actuaciones necesarias, sin presentar como aplicados los efectos todavía pendientes. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · PRC-014 · RF-000 · DOM-002 · DOM-003 · CU-035 · CU-036 · CU-037 · DA-036 |
| **Dependencias** | RF-NOT-004 · RN-NOT-006/007 · RF-CAL-005 · RN-CAL-007 · PRC-014 §§7.6/8.20–8.22/9.20–9.23 · RN-SEG-001 · RN-AUD-001/002/003 |
| **Palabras clave** | Notificacion, revisión, origen, pendiente, validez, actualización, cancelación, sustitución, histórico |

---

## Índice

- [Revisión acotada de ámbito — 2026-11-19](#revisión-acotada-de-ámbito--2026-11-19)

- [1. Objetivo y selección](#1-objetivo-y-selección)
- [2. Alcance y fronteras](#2-alcance-y-fronteras)
- [3. Disparador y precondiciones](#3-disparador-y-precondiciones)
- [4. Flujo principal](#4-flujo-principal)
- [5. Alternativas e impedimentos](#5-alternativas-e-impedimentos)
- [6. Postcondiciones e histórico](#6-postcondiciones-e-histórico)
- [7. Fuentes y representación UML](#7-fuentes-y-representación-uml)
- [8. Aceptación y estado](#8-aceptación-y-estado)
- [9. Revisión global y primera consolidación](#9-revisión-global-y-primera-consolidación)

---

## 1. Objetivo y selección

Determinar el efecto funcional del origen vigente sobre una Notificacion todavía pendiente y conservar una conclusión interpretable, con continuidad de validez o actuaciones necesarias y su alcance. La revisión puede quedar determinada aunque sus efectos sigan pendientes de aplicación; no acredita por ello que la comunicación esté corregida ni lista para ejecutarse.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-12-notificaciones |
| Actor principal | Usuario autorizado en el ámbito de la revisión solicitada |
| Actores secundarios | Ninguno confirmado para esta determinación funcional |
| Resultados | Revisión determinada con efecto y actuaciones necesarios conservados; revisión no determinada por impedimento |

Selección centralizada en inventario §26.47. RF-NOT-004 y RN-NOT-006 respaldan determinar efectos del origen sobre la pendiente. PRC-014 §7.6 contempla Usuario actuando sobre comunicaciones pendientes; el iniciador de revisión solicitada se deriva de ese papel y de la necesidad de revisión, sin afirmar que el proceso contenga este nombre de CU o una solicitud de revisión literal. No se impone Actor exclusivo Gestor o Administrador del Sistema.

## 2. Alcance y fronteras

**Ámbito de Usuario:** la autorización efectiva debe cubrir la actuación concreta, la Empresa y el alcance solicitado. Habilitar una función en Configuracion no concede permiso ni extiende el acceso a otra Empresa. La participación en este objetivo no da acceso general al registro de Persona ni permite delimitar libremente mensajes o destinatarios; se mantienen las condiciones e indicaciones del Gestor y las reglas responsables. La condición de destinatario o titular tampoco sustituye la autorización.

La revisión determina efectos dentro del alcance permitido; su conclusión no autoriza aplicar cambios, cancelar o generar otra comunicación. La información del origen se limita a la necesaria y autorizada.

Incluye identificar Notificacion y ámbito, comprobar autorización, recuperar contexto conservado y vigente y reglas responsables, comprobar alcance pendiente, precisar contexto de la revisión, contrastar origen y circunstancias relevantes, valorar continuidad o efectos, determinar actuación aplicable, conservar conclusión y antecedentes, histórico/trazabilidad exigibles y comunicar resultado.

Se parte de Notificacion existente cuyo alcance objeto de revisión siga pendiente. La revisión solicitada conserva identidad propia como objetivo de determinación, útil para conocer qué debe hacerse y por qué. La comprobación automática previa a comunicar podrá integrarse en ejecución futura sin duplicar un CU solicitado ni añadir Sistema como Actor externo.

El contraste podrá considerar Fecha, lugar, estado, destinatarios afectados, recursos, actividad, resultado u otra circunstancia relevante del origen. Debe utilizar antecedentes funcionales conservados frente a contexto vigente, sin reconstruirlos retrospectivamente desde plantilla, reglas o configuración modificadas. Un antecedente esencial ausente o reglas insuficientes impiden concluir en lugar de crear un origen supuesto.

La ausencia de cambio relevante y el cambio que mantiene validez son situaciones distintas que podrán producir continuidad sin actuación. La ausencia de cambio no demuestra por sí sola validez: se valoran las reglas y condiciones actuales. Un cambio puede requerir actualización, reprogramación, cancelación o sustitución. La determinación puede comprender efectos compatibles, como actualizar contenido y programación, sin imponer categorías siempre excluyentes. No se crea una nueva clase conceptual de dictamen ni una lista técnica cerrada de resultados.

La modificación del hecho de origen no cancela ni modifica automáticamente toda Notificacion relacionada. Deben determinarse efecto y alcance reales. Tampoco la disponibilidad de plantilla, contacto, canal o capacidad técnica acredita necesidad o validez. La revisión no exige canal efectivo resuelto si no es condición esencial para la determinación solicitada, ni impone canal común.

Se conserva si el cambio sigue correspondiendo a la misma Notificacion o requiere otra comunicación por distinto significado funcional. Acontecimientos diferentes no se fusionan para reducir el número de Notificaciones. Si requiere otra comunicación, se conserva esa necesidad y su fundamento, sin declarar nueva Notificacion generada por esta actuación.

**Decisión de granularidad:** esta unidad determina y conserva efectos; no aplica actualización de contenido o destinatarios, reprogramación, cancelación ni sustitución. Esos tratamientos requieren actuaciones y validaciones propias. La reprogramación temporal conserva CU-036 y generación de otra Notificacion conserva CU-035; la actualización de comunicación pendiente y la cancelación mantienen candidatos de mantenimiento por delimitar, sin crear un CU por cada campo o efecto trivial. Esta frontera evita afirmar corrección de una comunicación cuando solo se ha revisado. No se declara cubierto todo RF-NOT-004 ni todo PRC-014.

Si existen hechos de comunicación realizados, se conservan inalterados y se revisa únicamente alcance aún pendiente y admisible. No se devuelve automáticamente toda Notificacion a pendiente. Cancelación determinada no equivale a cancelación aplicada; sustitución necesaria no equivale a reemplazo realizado. Un intento fallido no demuestra entrega ni autoriza por sí solo reintento.

Cuando se clasifiquen efectos, estados o resultados se usarán hojas admisibles de apartados diferenciados de Tipo conforme a la fuente responsable. Las futuras opciones compatibles podrán ampliarse sin código por cada hoja; no se inventa cardinalidad, catálogo cerrado o estado de comunicación por esta revisión. Origen heterogéneo no justifica una superclase artificial.

Quedan fuera mantenimiento del origen, EventoCalendario, Recordatorio, Configuracion, preferencias, contactos o plantillas, envío, espera futura, intentos, lectura y confirmación. La revisión no modifica el hecho originador. No se impone servicio externo, cola, temporizador, transacción, rollback ni mecanismo físico de dictamen. Las relaciones funcionales con CU-035/036 no se convierten automáticamente en include/extend.

## 3. Disparador y precondiciones

**Disparador:** Usuario solicita revisar una Notificacion identificable cuyo origen pueda haber cambiado o cuya pendiente deba contrastarse con el contexto vigente.

Debe existir contexto de acceso y referencia suficiente para iniciar identificación. Existencia, autorización, suficiencia, situación pendiente y determinación admisible se comprueban en el recorrido; no se presumen por iniciar. No se exige como precondición que exista un cambio relevante: la revisión puede confirmar ausencia de cambio y valorar continuidad.

## 4. Flujo principal

1. Usuario solicita revisión de una Notificacion pendiente.
2. Sistema identifica Notificacion y ámbito y comprueba autorización efectiva específica.
3. Sistema recupera contexto conservado, origen vigente y reglas aplicables y comprueba suficiencia.
4. Sistema comprueba alcance pendiente que puede revisarse sin alterar hechos realizados.
5. Usuario precisa el contexto de revisión dentro de la información y actuaciones permitidas, sin inventar hechos de origen.
6. Sistema contrasta el origen vigente con antecedentes conservados e identifica cambios relevantes.
7. Si existe cambio relevante, Sistema valora efectos y alcance; si no, valora continuidad mediante condiciones y reglas actuales.
8. Sistema reúne valoración y determina si puede establecer una conclusión interpretable y suficientemente fundada.
9. Sistema conserva efecto determinado, antecedentes y actuaciones necesarias, diferenciando lo pendiente de aplicación.
10. Sistema conserva contexto, histórico funcional y trazabilidad exigibles de la revisión.
11. Sistema comunica resultado y límites, sin afirmar actualización, cancelación, sustitución o ejecución que no se han realizado.

## 5. Alternativas e impedimentos

| Situación | Tratamiento |
| --- | --- |
| Sin autorización | Impedir revisión solicitada; comunicar motivo dentro del alcance informativo permitido |
| Notificacion inexistente o antecedentes esenciales insuficientes | No inventar origen o contexto; revisión no determinada |
| Alcance no pendiente o ya realizado | No reinterpretar histórico ni regresar estados; comunicar impedimento |
| Sin cambio relevante | Valorar continuidad con reglas actuales; no presumir validez automática |
| Cambio compatible con continuidad | Conservar fundamento de continuidad sin inventar actuación necesaria |
| Actualización o reprogramación necesaria | Conservar alcance y dependencia pendiente, sin afirmar que se aplicaron |
| Cancelación o sustitución necesaria | Conservar fundamento y necesidad, sin cancelar, borrar o generar otra Notificacion por esta revisión |
| Varios efectos compatibles | Conservar conjunto interpretable, sin forzar elección única ni perder efectos necesarios |
| Efecto no determinable o reglas esenciales incompatibles | Comunicar revisión impedida; no sustituir conclusión por una opción arbitraria |
| Conservación esencial fallida, parcial o indeterminada | Informar alcance real o indeterminado, sin declarar revisión completa ni habilitación de ejecución |

Los efectos necesarios forman parte del resultado de revisión, no son errores por sí mismos. La validación mantiene coherencia hasta conservar: un cambio esencial de contexto durante la actuación no permite éxito sobre una conclusión obsoleta. No se impone mecanismo técnico de concurrencia. Una incidencia al comunicar el resultado no elimina una determinación válidamente conservada; Auditoria no sustituye histórico funcional ni requiere registro recursivo.

## 6. Postcondiciones e histórico

**Revisión determinada:** quedan interpretables contexto contrastado, antecedentes necesarios, fundamento, alcance, efecto y actuaciones requeridas cuando existan. Continuidad sin ajuste diferencia ausencia de cambio de cambio compatible. Actualización, reprogramación, cancelación o sustitución determinadas permanecen pendientes de aplicación hasta actuación válida que las realice. La revisión no acredita envío ni permiso universal para ejecutar.

**Impedimento:** no se afirma revisión completa ni validez de la comunicación; se conserva motivo, alcance real y trazabilidad exigible. Ante parcialidad o indeterminación se comunica esa situación sin borrar hechos válidos. La Notificacion y su programación previa no se modifican por el mero impedimento de revisar.

Cambios posteriores de origen, plantilla, Tipo, reglas o Configuracion no reinterpretan retrospectivamente el fundamento conservado. La ejecución futura comprobará sus condiciones en el momento correspondiente: una revisión completa no garantiza validez perpetua. Histórico de comunicaciones realizadas permanece inalterado.

## 7. Fuentes y representación UML

| Fuente | Aportación |
| --- | --- |
| RF-NOT-004; RN-NOT-006 | Determinar continuidad, actualización o cancelación por cambio del origen |
| PRC-014 §§8.20/9.20–9.23 | Contraste del origen, efectos, reprogramación, sustitución e identidad de comunicación |
| PRC-014 §§7.6/8.21–8.22 | Papel de Usuario, actuaciones posteriores y conservación del histórico realizado |
| RF-CAL-005; RN-CAL-007 | Revisión de dependencias afectadas, sin modificar o cancelar automáticamente |
| RN-NOT-007; RN-AUD-001/002 | Plantilla y condiciones modificadas no reinterpretan histórico; independencia de Auditoria |
| RN-SEG-001; RN-AUD-003 | Autorización específica y trazabilidad exigible |
| CU-035; CU-036 | Fronteras de generación y conservación de programación, sin relación UML deducida |

DA-036 justificado por controles, contraste, dos valoraciones alternativas, determinación y conservación de resultados. DS evaluado conforme a DS-000 §5: esta unidad determina efectos funcionales en una actuación solicitada, sin servicio externo ni colaboración temporal adicional confirmada; no ejecuta todos los tratamientos posteriores. No se crea o reserva DS para repetir sus ramas. Reevaluar al definir ejecución o colaboración posterior. UCD diferido a futura vista temática útil.

**Nombre UML:** Revisar una Notificacion pendiente ante cambios del origen.

**Documentation exacta del Use Case:**

> Permite al Usuario autorizado revisar una Notificacion pendiente frente al contexto vigente de su origen, determinar y conservar su continuidad de validez o las actuaciones necesarias, sin presentar como aplicados los efectos todavía pendientes.

**Association Usuario → Revisar una Notificacion pendiente ante cambios del origen — Documentation exacta:**

> Usuario solicita y precisa el contexto de revisión de una Notificacion pendiente bajo autorización efectiva específica, sin que la determinación de efectos implique su aplicación automática o permiso universal para comunicar.

## 8. Aceptación y estado

1.0 Consolidado tras fase persistida 0.1 En revisión y revisión global 2026-10-08. Contraste material cerrado el 2026-10-08 con imagen DA-036 — Revisar una Notificacion pendiente ante cambios del origen.jpg y fav(20261008-092105).xmi: 22 nodos, dos particiones, 26 Control Flows, cinco Decision Nodes y dos Merge Nodes. Nombres, tipos, Documentation del diagrama, particiones y nodos, pertenencias, extremos y diez guardas conformes. Cambio y ausencia de cambio pasan por valoraciones que confluyen al Merge previo a determinar actuación; cuatro impedimentos al otro Merge. Las dos comunicaciones de resultado llegan a Fin. Imagen legible; XMI confirma cruces de trazado sin conexiones adicionales. Sin diferencias ni cambios pendientes en Visual Paradigm.

DA-036 y guía DA también 1.0 Consolidados. Guía CU 0.1 En elaboración con revisión documental completada, pendiente materialización y contraste en futura vista temática. No quedan pendientes esenciales del objetivo delimitado. Determinar efecto no equivale a aplicarlo ni a habilitar comunicación efectiva; tratamientos posteriores conservan sus pendientes.

## 9. Revisión global y primera consolidación

Fuentes vigentes comprobadas: CU-000 §25 (1.0), DA-000 §19 (1.0), DS-000 §5, PRC-014 §§7.6/8.20–8.22/9.20–9.23, RF-000 (0.9 En revisión), DOM-002 (0.9 En revisión), DOM-003 (1.3 Consolidado), ARQ-000 §21.18, NOM-001 §14.4, NOM-002 (1.0) y NOM-004 §§8–10 (1.1). Las fuentes En revisión conservan su estado; esta consolidación no las cierra.

RF-NOT-004 y RN-NOT-006 respaldan revisión y determinación de efectos; PRC-014 diferencia contraste, continuidad, actualización, reprogramación, cancelación, sustitución e identidad de comunicación. El papel de Usuario que solicita revisión se deriva transparentemente de PRC-014 §7.6 y necesidad funcional, sin presentar el caso como solicitud literal del proceso. RF-CAL-005 y RN-CAL-007 exigen revisar dependencias afectadas sin modificación o cancelación universal automática. RN-NOT-007 y RN-AUD-001/002 conservan histórico frente a plantilla o condiciones modificadas e independencia de Auditoria; RN-SEG-001 y RN-AUD-003 respaldan autorización y trazabilidad exigibles.

Revisión determinada no equivale a efectos aplicados. Actualización y cancelación mantienen pendientes explícitos; CU-036 conserva programación y CU-035 generación. Ausencia de cambio no demuestra validez automática; efectos compatibles pueden conservarse conjuntamente. Tipo mantiene apartados diferenciados y hojas extensibles sin código por cada futura opción compatible. No se inventa clase de dictamen, catálogo cerrado o habilitación de ejecución. Parcialidad e indeterminación no acreditan revisión completa.

Evaluados **48 criterios de CU-000 §25: 45 conformes y tres no aplicables** (27, 28 y 43), con evidencia individual.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: determinar y conservar efecto del origen sobre comunicación pendiente. |
| 2 | existe un actor externo justificable; | Conforme | Actor Usuario derivado transparentemente de PRC-014 §7.6 y obligación de revisión. |
| 3 | el actor principal está correctamente identificado; | Conforme | Usuario con autorización efectiva; no se impone Gestor ni Administrador exclusivo. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | Ningún Actor secundario sin participación externa confirmada. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Origen, reglas y Sistema no se convierten en Actores externos. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §§1–3 diferencian identidad de acceso, Persona y autorización específica. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §2 separa determinación de efectos de generación, programación y aplicación posterior. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | No se crea un CU por cada campo, cambio o efecto compatible. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | No absorbe todos los tratamientos de PRC-014 en un macrocaso. |
| 10 | el alcance está suficientemente delimitado; | Conforme | §2 delimita revisión solicitada, pendiente e identidad y conservación de efectos. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3 solicita contraste del origen vigente sin presumir cambio relevante. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | §3 conserva contexto previo; autorización, suficiencia y situación pendiente son controles del flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4 contrasta, valora, determina, conserva y comunica resultado. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5 diferencia sin cambio, continuidad y actuaciones necesarias compatibles. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5 distingue impedimentos y conservación esencial fallida de efectos válidos. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6 distingue revisión determinada e impedimento sin afirmar efectos aplicados. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | §§4–6 hacen derivables resultados y sus límites frente a ejecución futura. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7 referencia RN-NOT-006/007, RN-CAL-007, RN-SEG-001 y RN-AUD. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-NOT-004 respalda determinación de efectos; RF-CAL-005 aporta revisión de dependencias. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | PRC-014 fundamenta actividades sin identificarse con todo el CU. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | Notificacion, origen, Tipo y estados conservan significado; sin clase artificial de dictamen. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | §§5–6 conservan histórico funcional independiente de Auditoria. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4 comunica resultado y límites al Usuario; no envía comunicación a destinatarios. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | Inventario §§26.47–26.48, RF-NOT-004 y PRC-014 justifican selección y alcance. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | Tabla §7 identifica aportaciones sin copiar fuentes completas. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | §2 diferencia relaciones funcionales con CU-035/036 de relaciones UML. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | Sin include definido: no existe relación que justificar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | Sin extend definido: no existe relación que justificar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | Aplicación posterior de efectos no se convierte automáticamente en relación UML. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | Única Association prevista Usuario–Use Case justificada en guía. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | Sin framework, clase técnica, cola, Timer o transacción impuestos. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | Documentación histórica no utilizada como autoridad funcional. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | No se trasladan automáticamente Actores, comportamientos o identificadores históricos. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | Fuente activa y guía comprensibles sin consultar versiones históricas. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | §7 evalúa futura vista temática; no impone UCD individual. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-036 justificado por controles, valoración alternativa y determinación de efectos. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | DS evaluado conforme a DS-000 §5 en §7. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | Ausencia de DS justificada; no hay colaboración temporal adicional confirmada. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | Efectos determinados no se convierten automáticamente en clases, Actores o ramas exclusivas. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía reutiliza Usuario con Documentation general canónica. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía exige reutilizar Use Case para evitar duplicación por vista. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | Documentation de caso y Association coincide con guía; DA material conforme. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación: no modifica un CU previamente consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU coordinado con cierre y materialización futura de guía CU. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | Fase En revisión persistida y primera consolidación 1.0 según NOM-001. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | Conceptos del dominio y nombres humanamente legibles, sin códigos internos en Documentation. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Granularidad resuelta; aplicación posterior inventariada y sin pendiente esencial de determinación. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Identidad y responsabilidad conservadas; Tipo extensible sin código por opción compatible. |

Revisión global cerrada sin modificar alcance, Actor o Documentation.


## Revisión acotada de ámbito — 2026-11-19

Se revisan autorización, ámbito de Empresa, separación de Persona y límites de gestión. Precisión compatible del alcance ya autorizado: se conserva Consolidado. No cambian actor, objetivo, flujos ni Documentation UML; no se afirma un nuevo contraste material. La revisión no equivale al cierre global del bloque. Las vistas agrupadas mantienen sus identidades y asociaciones.
