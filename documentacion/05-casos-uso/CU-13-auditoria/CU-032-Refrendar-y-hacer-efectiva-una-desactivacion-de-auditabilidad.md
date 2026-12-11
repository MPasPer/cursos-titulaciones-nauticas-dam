# CU-032 — Refrendar y hacer efectiva una desactivación de auditabilidad

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-032 — Refrendar y hacer efectiva una desactivación de auditabilidad |
| **Identificador** | CU-032 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-06 |
| **Última revisión** | 2026-10-07 |
| **Descripción** | Permite al Administrador del Sistema autorizado refrendar una solicitud previa de desactivación de auditabilidad después del periodo de seguridad aplicable y hacer efectivo el cambio cuando las condiciones responsables lo permitan, conservando la trazabilidad del refrendo y del resultado y preservando las Auditorias anteriores. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-032 · DA-031 |
| **Dependencias** | RF-AUD-007/002 · RN-AUD-012/013/014/018/019/020 · RN-CFG-001/008 · DOM-003 §§12.13/12.15–12.16 |
| **Palabras clave** | auditabilidad, solicitud, desactivación diferida, Administrador del Sistema, Auditoria, Configuracion, periodo de seguridad, refrendo, histórico |

---

## Índice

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

Refrendar una solicitud previa admisible de desactivación de auditabilidad después de su periodo de seguridad y hacer efectivo el cambio únicamente cuando las condiciones vigentes permitan aplicarlo. Se conservan de forma diferenciada el refrendo y el resultado efectivo de la actuación.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-13-auditoria |
| Actor principal | Administrador del Sistema bajo contexto administrativo y autorización efectiva específicos |
| Actores secundarios | Ninguno confirmado |
| Resultados | Nueva desactivación hecha efectiva; o actuación sin nueva desactivación, con motivo y refrendo conservado si llegó a producirse válidamente |

El inventario identifica este objetivo pendiente. RF-AUD-007 y RN-AUD-018/019/020 distinguen solicitud inicial, periodo prudencial, refrendo y cambio efectivo. CU-031 registra la solicitud inicial; esta actuación posterior tiene disparador y resultado propios. No se selecciona por correspondencia numérica ni se duplica el registro inicial.

## 2. Alcance y fronteras

Incluye identificar la solicitud previa y su ámbito, comprobar autorización, recuperar condiciones e histórico, valorar vigencia y periodo transcurrido, presentar el contenido que se pretende refrendar, obtener y validar el refrendo administrativo y valorar si la desactivación puede hacerse efectiva. Conserva fundamentos, resultado y trazabilidad protegida.

El periodo debe haber transcurrido antes del refrendo. Su duración, representación, granularidad configurable y mecanismo técnico siguen pendientes en las fuentes responsables de diseño. No se inventan valores numéricos, atributos, temporizadores, caducidad ni dos administradores distintos. Una regla imprescindible indeterminada impide afirmar un refrendo o aplicación válidos; el diseño pendiente no equivale a periodo cero.

El refrendo se refiere al contenido y ámbito de la solicitud previa, no autoriza una ampliación silenciosa. Si el contenido pretendido requiere otra solicitud, no se modifica retroactivamente la anterior ni se elude su protección temporal. Concurrencia, sustitución y reanudación técnica no reciben una política nueva por este CU.

Refrendo válido y cambio efectivo son hechos distintos. Puede haberse conservado un refrendo válido y quedar impedida la aplicación. Deben conservarse ambos significados y comunicarse el resultado real; no se cancela o borra automáticamente la solicitud ni el refrendo. No se prescribe aplicación posterior automática ni un procedimiento separado de reanudación.

Mientras la solicitud no haya sido válidamente refrendada y hecha efectiva, el ámbito continúa auditable. No se crea un intervalo de actuaciones sin trazabilidad. Una solicitud cancelada, sustituida, ya aplicada o incompatible se interpreta conforme a sus antecedentes: esta actuación no la revive, no duplica efectos y no reactiva automáticamente un ámbito cuya desactivación previa fue válida.

El conjunto de refrendo, aplicación y trazabilidad exigible debe ser íntegro e interpretable. Los pasos del DA representan responsabilidades funcionales, no una autorización para apagar la protección y conservar el histórico después sin garantías. La política no puede impedir registrar sus propios cambios. Un impedimento esencial impide comunicar aplicación satisfactoria; una incidencia posterior de comunicación no revierte por sí sola un cambio válidamente conservado ni permite afirmar que nunca ocurrió. Si existe resultado parcial o indeterminado debe conservarse y comunicarse su alcance real, sin prescribir transacciones o rollback.

Auditorias anteriores no se modifican, eliminan, ocultan ni reinterpretan. Los hechos funcionales de solicitud, refrendo y resultado no quedan sustituidos por Auditoria ni se exige auditoría recursiva de sus registros.

Las clasificaciones de acción, origen y resultado de Auditoria mediante Tipo conservan apartados generales diferenciados y hojas admisibles extensibles, sin listas de opciones cerradas ni código por opción. El catálogo completo mantiene su pendiente centralizado.

Quedan fuera iniciar una solicitud nueva, cancelar una solicitud pendiente, activar auditabilidad, consultar Auditorias, redefinir toda la política, cambiar la Configuracion asignada a Empresa y eliminar registros. No se deduce include/extend con CU-031 a partir del orden temporal. No se exige un PRC directo inexistente.

## 3. Disparador y precondiciones

**Disparador:** Administrador del Sistema solicita refrendar y hacer efectiva una desactivación previamente solicitada.

Debe existir una referencia identificable a la solicitud previa y al contexto administrativo que permita comprobar autorización. La vigencia, suficiencia, periodo transcurrido, validez del refrendo y condiciones de aplicación se comprueban durante el recorrido; no se presuponen resueltos por iniciar la actuación.

## 4. Flujo principal

1. Administrador solicita refrendo y aplicación e identifica la solicitud previa.
2. Sistema identifica solicitud y ámbito y comprueba autorización específica.
3. Sistema recupera contenido, fundamentos, condiciones del periodo, auditabilidad y antecedentes, y comprueba suficiencia.
4. Sistema evalúa vigencia y periodo; comprueba que la solicitud puede ser refrendada sin modificar su contenido ni eludir protección.
5. Sistema presenta solicitud y condiciones responsables al Administrador.
6. Administrador confirma el refrendo sobre el contenido y ámbito identificados, mediante el mecanismo responsable cuando sea definido.
7. Sistema valida el refrendo y conserva su hecho y fundamentos de forma diferenciada del cambio efectivo.
8. Sistema evalúa condiciones actuales de aplicación, obligaciones superiores, compatibilidad de antecedentes y conservación íntegra exigible; comprueba que el cambio puede hacerse efectivo.
9. Sistema hace efectiva exclusivamente la desactivación permitida y conserva su resultado y efectos futuros, sin reinterpretar Auditorias anteriores.
10. Sistema conserva trazabilidad protegida de qué fue refrendado y aplicado, cuándo, sobre qué ámbito y qué Administrador intervino, diferenciando la situación previa y posterior cuando corresponda.
11. Sistema comunica la desactivación efectivamente aplicada y su alcance, diferenciándola de solicitud y refrendo.

## 5. Alternativas e impedimentos

| Situación | Tratamiento |
| --- | --- |
| Sin autorización | No refrendar ni aplicar nuevo cambio; conservar protección y comunicar motivo sin divulgar información no autorizada |
| Solicitud o contexto insuficientes | No afirmar refrendo ni aplicación válidos; conservar motivo y situación efectiva |
| Periodo no transcurrido o indeterminado | No refrendar ni aplicar; solicitud no se cancela automáticamente y auditabilidad continúa exigible |
| Solicitud no vigente, cancelada, ya aplicada o antecedentes incompatibles | No revivir solicitud ni duplicar cambio; conservar resultado real y situación efectiva previa |
| Refrendo inválido o contenido incompatible con solicitud | No conservarlo como válido ni aplicar; no ampliar el ámbito o reiniciar periodos silenciosamente |
| Refrendo válido conservado, aplicación impedida | Conservar el refrendo y el motivo de falta de efectividad; mientras no se haga efectivo el cambio, mantener auditabilidad exigible |
| Obligación superior o conservación esencial incumplida | No reducir protección ni afirmar nueva desactivación satisfactoria |

Las cinco negativas del DA confluyen en resultado sin nueva desactivación. El motivo y los hechos ya válidamente producidos determinan si hubo o no refrendo. No se interpreta todo impedimento como cancelación ni como inexistencia del refrendo; tampoco se impone una política de reintentos.

## 6. Postcondiciones e histórico

Con aplicación válida: refrendo y nueva desactivación efectivos distinguibles, alcance y situación resultante interpretables y trazabilidad protegida; Auditorias anteriores y actuaciones del periodo pendiente conservan su significado.

Sin nueva aplicación: no se afirma un cambio efectivo de esta actuación. Se preserva protección y situación real del ámbito y el refrendo válido si se conservó. Una solicitud que todavía no haya sido válidamente refrendada y aplicada sigue sometida a auditabilidad; una aplicación anterior no se revierte por intentar repetirla.

## 7. Fuentes y representación UML

| Fuente | Aportación |
| --- | --- |
| RF-AUD-007 | Capacidad protegida, solicitud previa, periodo, refrendo y cambio efectivo diferenciados |
| RN-AUD-012/013/014 | Actor administrativo, trazabilidad de política y conservación de Auditorias anteriores |
| RN-AUD-018/019/020 | Periodo previo al refrendo, validez posterior y auditabilidad mantenida hasta aplicación efectiva |
| RN-CFG-001/008 | Límites de variación y obligaciones superiores |
| DOM-003 §§12.13/12.15–12.16 | Clasificaciones Tipo, política protegida y separación del histórico funcional respecto de Auditoria |
| RF-AUD-002 | Contenido contextual de trazabilidad |
| CU-031 | Solicitud inicial antecedente; no se ejecuta de nuevo dentro de este CU |
| CU-000 §9.5 bis | Actor canónico Administrador del Sistema bajo autorización específica |

No se confirma PRC directo específico; RF/RN/DOM bastan para justificar el objetivo sin atribuirlo a un proceso ajeno.

**Nombre UML:** Refrendar y hacer efectiva una desactivación de auditabilidad.

**Documentation exacta del Use Case:**

> Permite al Administrador del Sistema autorizado refrendar una solicitud previa de desactivación de auditabilidad después del periodo de seguridad aplicable y hacer efectivo el cambio cuando las condiciones responsables lo permitan, conservando la trazabilidad del refrendo y del resultado y preservando las Auditorias anteriores.

**Association Administrador del Sistema → Refrendar y hacer efectiva una desactivación de auditabilidad — Documentation exacta:**

> Administrador del Sistema solicita el refrendo y la aplicación de una desactivación previamente solicitada, bajo autorización específica y condiciones temporales y funcionales responsables, sin que el refrendo constituya por sí solo un cambio efectivo.

DA-031 justificado por cinco controles, conservación de refrendo y aplicación distinguibles e impedimentos. DS evaluado conforme a DS-000 §5: el periodo es condición previa de esta actuación posterior, no espera dentro de la interacción. No hay colaboración adicional confirmada que justifique ahora otro diagrama temporal; el ciclo completo podrá reevaluarse si se definen interacciones o responsabilidades adicionales. No se reserva número DS. Use Case y Association se materializarán en futura vista temática útil, sin UCD aislado.

## 8. Aceptación y estado

1.0 Consolidado tras fase persistida 0.1 En revisión y revisión global 2026-10-07. DA-031 y guía DA también 1.0 Consolidados. Contraste material cerrado mediante imagen DA-031 — Refrendar y hacer efectiva una desactivación de auditabilidad.jpg y corrección confirmada en fav(5).xmi: 24 nodos, dos particiones, 28 Control Flows, cinco Decision Nodes y un Merge Node. Nombres, tipos, Documentation del diagrama, particiones y nodos, pertenencias, extremos y guardas conformes, sin diferencias. Cada Action tiene una entrada, Inicio no tiene entrada y Fin no tiene salida. Guarda [sí] de aplicación corregida y confirmada. La imagen previa acredita revisión visual; el nuevo XMI confirma la corrección estructural, sin afirmar recepción de imagen actualizada. No quedan cambios necesarios en Visual Paradigm.

No quedan pendientes esenciales del objetivo delimitado. El periodo precede al refrendo y la aplicación exige condiciones actuales válidas; un refrendo conservado no se borra por quedar impedida la aplicación. Guía CU 0.1 En elaboración con revisión documental completada; pendientes materialización y contraste en futura vista temática. Decisiones técnicas del periodo y refrendo conservan pendientes propios.

## 9. Revisión global y primera consolidación

Fuentes vigentes comprobadas: CU-000 §25 (1.0), DA-000 §19 (1.0), DS-000 §5, RF-000 (0.9 En revisión), DOM-002 (0.9 En revisión), DOM-003 (1.2 Consolidado), ARQ-000 §21.18, NOM-001 §14.4, NOM-002 (1.0) y NOM-004 §§8–10 (1.1). Las fuentes En revisión conservan su estado; esta consolidación no las cierra.

RF-AUD-007 y RN-AUD-012/013/014/018/019/020 sustentan autorización administrativa, periodo prudencial anterior al refrendo, protección mantenida hasta aplicación válida y conservación de Auditorias anteriores. DOM-003 §§12.13/12.15–12.16 diferencia clasificaciones Tipo e histórico funcional de Auditoria. RN-CFG-001/008 preservan límites superiores. Duración, granularidad y mecanismo siguen pendientes de diseño sin equivaler a periodo cero, refrendo automático o dos administradores obligatorios.

Evaluados **48 criterios de CU-000 §25: 45 conformes y tres no aplicables** (27, 28 y 43), con evidencia individual.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: actuación administrativa posterior que refrenda una solicitud previa y determina nueva desactivación efectiva o falta de aplicación. |
| 2 | existe un actor externo justificable; | Conforme | Administrador del Sistema inicia y confirma el refrendo desde fuera del Sistema. |
| 3 | el actor principal está correctamente identificado; | Conforme | RF-AUD-007 y RN-AUD-012/019 atribuyen la actuación al Administrador del Sistema bajo autorización específica. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | §1: ningún secundario confirmado; no se exige otro administrador ni temporizador como Actor. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Administrador es Actor funcional externo; Auditoria y Configuracion no son actores o permisos. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §§1–3 y guía distinguen papel administrativo, Persona, identidad de acceso y autorización por actuación. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §2 y §7 separan solicitud inicial de CU-031, cancelación, activación, consulta y asignación de Configuracion de CU-023. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | La actuación posterior tiene disparador y resultado propios; controles y conservación son pasos, no nuevos CU triviales. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | Refrendo y aplicación integran un objetivo protegido delimitado; no abarca toda política ni registro inicial, y distingue aplicación impedida tras refrendo. |
| 10 | el alcance está suficientemente delimitado; | Conforme | §2 identifica solicitud previa, periodo, alcance, protección y fronteras de actuación. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: Administrador solicita refrendo y aplicación de una desactivación previamente solicitada. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | §3 requiere referencia identificable y contexto; vigencia, periodo, autorización y validez se comprueban en flujo sin presuponer resultados. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4: recuperar, evaluar periodo, presentar, confirmar y validar refrendo, evaluar y conservar aplicación, trazar y comunicar. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5: refrendo válido conservado con aplicación impedida representa resultado interpretable sin borrar el hecho producido. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5 separa falta de autorización, contexto, periodo, refrendo y condiciones de aplicación de los hechos válidamente conservados. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6: aplicación válida o sin nueva aplicación, preservando refrendo si se produjo válidamente y situación efectiva anterior. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | §§4–6 permiten derivar qué fue solicitado, refrendado y aplicado sin convertir un intento en éxito. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7 remite a RN-AUD-012/013/014/018/019/020 y RN-CFG-001/008. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-AUD-007 sustenta capacidad directa; RF-AUD-002 contexto de trazabilidad sin absorber el objetivo. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | §7 declara que no hay PRC directo específico confirmado; respaldo RF/RN/DOM suficiente sin proceso ajeno. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | Auditabilidad, Auditoria, Configuracion y Tipo conservan significado canónico; no se crean clases de solicitud o política. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | §2 conserva hechos funcionales separados de Auditoria y evita recursión obligatoria del registro. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4 incluye comunicación efectiva y §5 resultado sin nueva desactivación; incidencia posterior no reinterpreta éxito previo. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | §1 y tabla §7 justifican Actor y actuación posterior con RF/RN/DOM y antecedente CU-031. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | Tabla §7 recoge aportaciones sin duplicar íntegramente reglas o requisitos. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | Antecedente CU-031 es relación funcional; su orden temporal no determina include/extend. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | Sin include definido: no hay relación que justificar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | Sin extend definido: no hay relación que justificar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | §2 y guía prohíben deducir include/extend por orden entre solicitud y refrendo. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | Única Association Administrador–caso justificada; sin participantes o conexiones decorativos. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | Sin mecanismos técnicos de refrendo, frameworks, API, persistencia o rollback impuestos. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | No se utiliza documentación histórica para imponer el comportamiento; respaldo vigente suficiente. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | No se traslada automáticamente identificador, Actor o comportamiento anterior. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | Texto y referencias activas permiten comprender la actuación sin histórico. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | §7 evalúa futura vista temática; no inicia UCD aislado. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | §7 justifica DA-031 por cinco controles y diferenciación de refrendo y aplicación; material conforme. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | DS evaluado según DS-000 §5: periodo antecedente, no espera dentro de interacción; sin colaboración adicional confirmada. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | Ausencia de DS justificada por valor actual insuficiente; ciclo completo reevaluable sin reservar número. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | Solicitud, periodo y refrendo no se convierten automáticamente en clases, lifelines o temporizador. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía CU exige reutilizar Administrador del Sistema y su Documentation canónica en futura vista. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía CU exige crear o reutilizar el Use Case sin duplicar concepto en diferentes vistas. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | Documentation de caso y Association coincide con guía; DA, guía y XMI corregido coinciden en propiedades. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación; no se modifica un caso ya consolidado que requiera propagar impacto. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU coordinado a CU-032 Consolidado, con materialización futura de guía CU diferenciada. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | Fase 0.1 En revisión persistida conforme a ARQ-000 §21.18; primera consolidación 1.0 según NOM-001 §14.4. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | Terminología y nombres legibles conforme al dominio; referencias auxiliares fuera de Documentation. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Duración, granularidad y mecanismo se remiten al diseño; no son condiciones resueltas ficticiamente ni impiden comprender el objetivo funcional. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Identidad y responsabilidades estables; evolución de catálogo Tipo y diseño no fuerza duplicación de caso o listas cerradas. |

Revisión global completada sin modificar alcance, Actor o Documentation. Estado y versión conforme a NOM-001 tras fase diferenciada y persistida requerida por ARQ-000.
