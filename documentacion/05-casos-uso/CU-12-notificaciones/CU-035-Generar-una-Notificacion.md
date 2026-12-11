# CU-035 — Generar una Notificacion

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-035 — Generar una Notificacion |
| **Identificador** | CU-035 |
| **Versión** | 1.1 |
| **Estado** | En revisión |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-07 |
| **Última revisión** | 2026-11-19 |
| **Descripción** | Permite al Gestor autorizado generar una Notificacion cuando exista una necesidad de comunicación válida, conservando origen cuando corresponda, clasificación, contenido y contexto individual de sus destinatarios, sin interpretar la generación como envío, entrega, lectura o confirmación. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · PRC-014 · RF-000 · DOM-002 · DOM-003 · CU-030 · CU-035 · DA-034 |
| **Dependencias** | PRC-014 §§2.1/7.6/8.1–8.8/10.1–10.3/10.13–10.16 · RF-NOT-001/002/007 · RN-NOT-001/002/005/007/010/011 · RN-SEG-001 · RN-AUD-001/002/003 · DOM-003 §§10.10–10.11/10.16 |
| **Palabras clave** | Notificacion, generación, Gestor, destinatarios, contenido, PlantillaNotificacion, Tipo, histórico, comunicación |

---

## Índice

- [10. Cambio vigente de actor y dependencias](#10-cambio-vigente-de-actor-y-dependencias)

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

Generar una Notificacion funcionalmente interpretable cuando exista necesidad válida de comunicación, con contenido y contexto individual de los destinatarios materializados. Generación y comunicación efectiva son hechos distintos.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-12-notificaciones |
| Actor principal | Gestor bajo autorización efectiva y contexto específicos |
| Actores secundarios | Ninguno confirmado; destinatario no implica participación interactiva |
| Resultados | Notificacion generada; ausencia de necesidad sin generación; generación no realizada por impedimento |

El actor vigente para este objetivo es Gestor, por decisión expresa del responsable de 19 de noviembre de 2026. Las referencias anteriores que atribuían la actuación a Gestor conservan valor de antecedente; no justifican el actor actual.

## 2. Alcance y fronteras

El Gestor delimita las comunicaciones y actúa bajo autorización efectiva en el ámbito de la Empresa. Usuario identifica el acceso y no sustituye el papel funcional de Gestor en este objetivo. El mantenimiento de preferencias y el acceso al registro de Persona de esta actuación corresponden al Gestor; no se habilita autoservicio por ser titular o destinatario. Las actuaciones automáticas del Sistema se sujetan a las indicaciones del Gestor y a Configuracion vigente; no autorizan ampliar destinatarios, contenido, canales o alcance por iniciativa propia. El Sistema no es Actor externo de sí mismo. El recorrido solicitado por el Gestor coexiste con la automatización ya prevista mediante PlantillaNotificacion, Recordatorio y condiciones funcionales. El Gestor puede dejar indicaciones para avisar o recordar Fechas, lugares y circunstancias de cursos, prácticas y exámenes; el Sistema genera, programa o realiza la comunicación cuando se cumplen las condiciones aplicables, sin exigir una nueva intervención manual para cada aviso autorizado. La plantilla aporta contenido reutilizable; Recordatorio y las reglas aportan condiciones de activación o planificación, y Notificacion conserva la comunicación concreta. Se debe comprobar la cobertura y coherencia de estos recorridos existentes, no crear de nuevo la funcionalidad automática.

Incluye identificar necesidad y origen cuando sea exigible, comprobar autorización, recuperar contexto y reglas, precisar contenido y destinatarios, determinar necesidad, resolver clasificación y plantilla cuando corresponda, validar conjunto, generar Notificacion, materializar contextos individuales y conservar histórico y trazabilidad exigibles.

Esta unidad delimita generación materializada con uno o varios destinatarios identificados y admisibles. La etapa de preparación puede permanecer pendiente sin afirmar que se completó este resultado. DOM-003 admite Notificacion todavía no materializada con cero destinatarios: no se prohíbe esa preparación ni se convierte en generación satisfactoria del conjunto aquí delimitado. No se inventa otra clase de borrador.

La generación no envía, programa ejecución futura, registra intentos, entrega, lectura o confirmación. El canal efectivo puede quedar sin resolver conforme a RN-NOT-003 y DOM-003 §10.11; debe resolverse antes de realizar la comunicación. Resolverlo y determinar destino antes del envío mantienen responsabilidad posterior. No se requiere contactar servicios externos para generar. Si alguna condición de contenido depende de información individual, debe estar suficientemente resuelta al validar el conjunto, sin obligar a resolver un canal no exigido para generación.

Notificacion conserva exactamente una clasificación de comunicación y un estado general vigente mediante Tipo. Cada NotificacionDestinatario conserva exactamente un estado de comunicación vigente mediante Tipo; canal y resultado de comunicación pueden no existir todavía. La generación no crea un resultado de entrega ni fija el mismo canal para todos. Clasificación, estado general, estado individual, canal sugerido, previsto y efectivo y resultado individual pertenecen a apartados diferenciados con hojas admisibles extensibles sin código por futura opción; no son clases ni listas cerradas.

PlantillaNotificacion es condicional. Si las reglas permiten contenido sin plantilla, su inexistencia no impide por sí sola la generación. Cuando se usa, debe ser aplicable y compatible con la clasificación de comunicación; se conservan contenido y contexto efectivamente utilizados sin derivarlos retrospectivamente de una plantilla modificada. Una sugerencia de canal no acredita autorización ni obliga al canal efectivo.

Necesidad, obligatoriedad, Configuracion y preferencias se consideran cuando afectan a generación, sin copiar todas las actividades de PRC-014. La existencia de plantilla, contacto o capacidad técnica no demuestra necesidad ni permiso. CU-030 conserva mantenimiento de preferencias; no se modifica por esta actuación. Hecho de origen y comunicación conservan identidad propia.

No se prescribe rechazo universal de toda futura comunicación parcial. El resultado satisfactorio de este caso exige conjunto validado e interpretable: si solo hay preparación o conservación parcial no se comunica como generación completa. Las reglas responsables podrán determinar tratamiento pendiente; no se inventan transacción, rollback, eliminación o reanudación automática. La validación precede a conservación y la coherencia esencial debe mantenerse hasta concluir.

Quedan fuera mantenimiento de plantillas, contactos o preferencias, consulta general, reprogramación, cancelación de comunicaciones previas, envío, reintento y modificación del hecho de origen. Las generaciones automáticas pertenecen al proceso cuando corresponda y no convierten al Sistema en Actor externo. No se deducen include/extend por compartir proceso o información.

## 3. Disparador y precondiciones

**Disparador:** Gestor solicita generar una Notificacion para una necesidad de comunicación identificable.

Debe existir contexto de acceso y referencia suficiente para iniciar la identificación de la necesidad. Autorización efectiva, necesidad, suficiencia de origen/contenido/destinatarios y admisibilidad se comprueban en el recorrido; no se presumen por iniciar. No es precondición que el canal efectivo esté resuelto o que ya exista envío.

## 4. Flujo principal

1. Gestor solicita generación e identifica necesidad de comunicación.
2. Sistema identifica necesidad y ámbito y comprueba autorización específica.
3. Sistema recupera contexto, reglas y origen cuando sea necesario y comprueba suficiencia.
4. Gestor precisa contenido y destinatarios propuestos dentro del alcance permitido.
5. Sistema valora necesidad de comunicación; continúa cuando esta existe conforme a reglas aplicables.
6. Sistema resuelve clasificación de comunicación, estado general y plantilla cuando corresponda; prepara contenido y destinatarios admisibles.
7. Sistema valida coherencia, suficiencia y conservación íntegra del conjunto.
8. Sistema genera Notificacion conservando contenido, clasificación, estado y origen/plantilla pertinentes.
9. Por cada destinatario validado, Sistema identifica destinatario, materializa su contexto individual y conserva estado vigente sin inventar canal o resultado de entrega.
10. Sistema conserva contexto e histórico de generación y trazabilidad exigibles.
11. Sistema comunica Notificacion generada y límites del resultado, sin afirmar envío.

## 5. Alternativas e impedimentos

| Situación | Tratamiento |
| --- | --- |
| Sin autorización | No generar; comunicar impedimento dentro del alcance informativo permitido |
| Contexto o origen esencial insuficiente | No inventar antecedentes; conservar motivo y preparación real cuando las reglas lo permitan |
| Sin necesidad de comunicación | Resultado válido sin generación; no constituye error por sí solo |
| Sin plantilla aplicable | Continuar sin plantilla solo si reglas permiten contenido suficiente; si es imprescindible, impedir resultado completo |
| Contenido o destinatarios insuficientes/inadmisibles | No fabricar datos ni destinatarios; no comunicar generación completa |
| Conservación esencial imposible o parcialmente realizada | Mantener e informar alcance real o indeterminado conforme a reglas, sin éxito ficticio ni borrado automático |

Una incidencia posterior de comunicación del resultado no elimina una generación válidamente conservada. Estado general y estados individuales no sustituyen los hechos históricos. No se prescribe auditoría recursiva ni que un fallo de trazabilidad dependa exclusivamente del mismo mecanismo fallido.

## 6. Postcondiciones e histórico

Con generación completa: Notificacion interpretable con clasificación y estado general propios, contenido y antecedentes pertinentes conservados y uno o varios contextos individuales, cada uno con destinatario único y estado vigente. La falta de canal efectivo todavía no resuelto no acredita envío ni es por sí sola fallo de generación.

Sin necesidad: se conserva motivo sin crear la Notificacion por mera posibilidad técnica. Con impedimento: no se afirma generación completa; se conserva situación real y motivo/trazabilidad exigibles sin inventar éxito. Incidencias o indeterminación se comunican dentro del alcance permitido.

El hecho de origen no se modifica. Cambios posteriores de plantilla, Tipo, configuración o preferencias no reinterpretan contenido y hechos históricos de generación. Auditoria complementa, sin sustituir, el contexto funcional.

## 7. Fuentes y representación UML

| Fuente | Aportación |
| --- | --- |
| PRC-014 §§2.1/7.6/8.1–8.8 | Necesidad, clasificación, contenido, plantilla y destinatarios; atribución de actor pendiente de armonización con la decisión vigente |
| PRC-014 §§10.1–10.3/10.13–10.16 | Ausencia de necesidad, contexto insuficiente y problemas de plantilla/contenido |
| RF-NOT-001/002/007 | Origen, destinatarios individuales y clasificación/estado general |
| RN-NOT-001/002/005/007/010/011 | Contexto funcional e individual, estado y resultado, histórico de plantilla y clasificaciones diferenciadas |
| RN-NOT-003; DOM-003 §§10.11/10.16 | Canal puede no existir al materializar; resolución antes de comunicación efectiva |
| RN-SEG-001; RN-AUD-001/002/003 | Autorización específica e histórico/trazabilidad exigibles |
| DOM-003 §10.10 | Identidad y responsabilidad conceptual de Notificacion |

DA-034 justificado por tres controles de acceso/contexto/admisibilidad, necesidad de comunicación, repetición por destinatario y tres resultados. DS evaluado conforme a DS-000 §5: la repetición se representa en DA, sin colaboración temporal adicional confirmada ni participante externo necesario en generación. No se crea DS ni se reserva número por correspondencia; reevaluar cuando el envío o diseño de colaboración aporten valor. UCD diferido a futura vista útil.

**Nombre UML:** Generar una Notificacion.

**Documentation exacta del Use Case:**

> Permite al Gestor autorizado generar una Notificacion cuando exista una necesidad de comunicación válida, conservando origen cuando corresponda, clasificación, contenido y contexto individual de sus destinatarios, sin interpretar la generación como envío, entrega, lectura o confirmación.

**Association Gestor → Generar una Notificacion — Documentation exacta:**

> Gestor solicita y precisa la generación de una Notificacion bajo autorización efectiva y contexto específicos, sin que su intervención implique permiso universal para comunicar o que los destinatarios participen directamente en la actuación.

## 8. Aceptación y estado

**Estado vigente:** En revisión por cambio funcional de actor. Las verificaciones y cierres fechados anteriores que se conservan a continuación corresponden a la versión previa; no acreditan la adaptación actual de DA/DS o del XMI.


1.0 Consolidado tras fase persistida 0.1 En revisión y revisión global 2026-10-08. Contraste material cerrado el 2026-10-08 con la imagen DA-034 — Generar una Notificacion.jpg y fav(9).xmi corregido: 27 nodos, dos particiones, 31 Control Flows, cinco Decision Nodes y dos Merge Nodes. Nombres, tipos, Documentation del diagrama, particiones y nodos, pertenencias, extremos y guardas conformes. Guarda [no] de ¿Existe necesidad de comunicación? hacia Conservar ausencia de necesidad de comunicación confirmada; retorno del bucle al Merge previo correcto. Sin cambios pendientes en Visual Paradigm.

DA-034 y guía DA también 1.0 Consolidados. Guía CU 0.1 En elaboración con revisión documental completada, pendiente materialización y contraste en futura vista temática. No quedan pendientes esenciales del objetivo delimitado. Programación, resolución de canal antes del envío y comunicación efectiva mantienen sus alcances posteriores.

## 9. Revisión global y primera consolidación

**Registro histórico:** se conserva la revisión de su fecha. Las atribuciones a Usuario y los cierres materiales de esa revisión no sustituyen el criterio vigente de Gestor ni acreditan su propagación.


Fuentes vigentes comprobadas: CU-000 §25 (1.0), DA-000 §19 (1.0), DS-000 §5, PRC-014 §§2.1/7.6/8.1–8.8/10.1–10.3/10.13–10.16, RF-000 (0.9 En revisión), DOM-002 (0.9 En revisión), DOM-003 (1.3 Consolidado), ARQ-000 §21.18, NOM-001 §14.4, NOM-002 (1.0) y NOM-004 §§8–10 (1.1). Las fuentes En revisión mantienen su estado; esta consolidación no las cierra.

PRC-014 respalda generación y Actor Usuario; RF-NOT-001/002/007 y RN-NOT-001/002/005/007/010/011 aportan origen, destinatarios, clasificación, estados e histórico. RN-NOT-003 y DOM-003 §§10.11/10.16 permiten canal todavía no resuelto al generar, con resolución obligatoria antes de comunicación efectiva. Tipo mantiene apartados generales diferenciados y hojas extensibles sin código por opción. Ausencia de necesidad es alternativa válida; preparación parcial no se presenta como generación completa. RN-SEG-001 y RN-AUD-001/002/003 mantienen autorización e histórico/trazabilidad exigibles.

Evaluados **48 criterios de CU-000 §25: 45 conformes y tres no aplicables** (27, 28 y 43), con evidencia individual.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: generación completa, ausencia de necesidad e impedimento delimitados. |
| 2 | existe un actor externo justificable; | Conforme | PRC-014 §7.6 confirma Usuario externo que genera. |
| 3 | el actor principal está correctamente identificado; | Conforme | Usuario bajo autorización efectiva específica, no Gestor o Administrador exclusivo. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | Destinatarios no se consideran participantes interactivos obligatorios. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Usuario no representa Notificacion, permiso, servicio o componente. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §§1–3 y guía separan identidad de acceso, Persona y autorización. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §2 separa generación de CU-030, envío y programación. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | Preparación, validación y materialización individual son pasos de generación. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | No reproduce todo PRC-014 como un macrocaso. |
| 10 | el alcance está suficientemente delimitado; | Conforme | §2 delimita generación materializada y excluye envío, entrega y confirmación. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: Usuario solicita generar para necesidad identificable. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | §3 distingue contexto previo de comprobaciones del flujo; canal no es precondición. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4 prepara, valida, genera, materializa destinatarios y comunica. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5: ausencia de necesidad válida y plantilla condicional diferenciadas. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5: autorización, contexto, conjunto inadmisible y conservación esencial diferenciados de alternativa válida. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6 define generación completa, no necesidad e impedimento, sin envío ficticio. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | §§4–6 permiten reconstruir resultados sin confundir preparación parcial con éxito. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7 referencia RN-NOT, RN-SEG y RN-AUD responsables. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-NOT-001 vincula origen; RF-NOT-002/007 justifican destinatarios y clasificación/estado. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | PRC-014 aporta actividades; CU solo delimita generación y no todo proceso. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | Notificacion, NotificacionDestinatario y Tipo mantienen identidad y responsabilidades. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | §§2/6 separan histórico de generación y Auditoria complementaria. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4 comunica resultado al Usuario; generación no afirma comunicación efectiva a destinatarios. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | PRC-014, RF/RN y DOM justifican objetivo y límites. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | Tabla §7 identifica aportaciones sin copiar fuentes completas. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | §2 distingue fronteras funcionales y relaciones UML. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | Sin include definido: no hay relación que justificar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | Sin extend definido: no hay relación que justificar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | Guía no deriva relaciones de compartir PRC-014 o preferencias con CU-030. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | Association Usuario–Use Case es única relación prevista y justificada. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | Sin framework, API, transacción, rollback o persistencia impuestos. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | No se usa documentación histórica como autoridad funcional. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | Ningún elemento histórico se traslada automáticamente. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | Contenido activo autosuficiente sin consultar histórico. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | §7 evalúa futura vista temática; no impone UCD individual. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-034 justificado por controles, bucle individual y tres resultados. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | DS evaluado conforme a DS-000 §5, sin colaboración temporal adicional confirmada. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | Ausencia de DS justificada; reevaluable para envío o colaboración posterior. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | Destinatario y Tipo no se transforman automáticamente en actores o clases. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía reutiliza Usuario con Documentation canónica. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía exige reutilizar Use Case para evitar duplicación conceptual. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | Documentation de caso y Association coincide con guía; DA y XMI conformes. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación: no hay cambio sobre CU consolidado que propague impacto. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU coordinado con consolidación y pendiente de guía CU. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | Fase En revisión persistida; 1.0 Consolidado conforme a NOM-001. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | Nombres legibles, conceptos y apartados de Tipo diferenciados. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Canal no resuelto y preparación incompleta tienen significado explícito; sin pendiente esencial del objetivo delimitado. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Identidad y responsabilidad estables; hojas Tipo extensibles sin código por opción. |

Revisión global cerrada sin modificar alcance, Actor o Documentation.

## 10. Cambio vigente de actor y dependencias

**2026-11-19 — Versión 1.1, En revisión.** Actor, disparador, flujo solicitado, descripción y Association de §7 adaptados a Gestor. Se conservan objetivo, identidad, controles, resultados y límites del hecho. No se sustituye globalmente el Actor Usuario compartido en Visual Paradigm.

La decisión del responsable prevalece sobre la atribución previa a Usuario en las fuentes citadas. Pendiente armonizar PRC-014 y las referencias RF/RN afectadas, así como DA y DS indicados en la guía de ajuste. La revisión histórica no se reescribe como si hubiera comprobado esta decisión. Se reconoce la base de automatización ya modelada en DC-026 y PRC-014; su presencia documental no acredita ejecución técnica implantada.

Aplicación y dependencias (referencia de trabajo: `../../implementacion/visual-paradigm/diagramas-casos-uso/Ajuste-Actores-Comunicaciones.md`).
