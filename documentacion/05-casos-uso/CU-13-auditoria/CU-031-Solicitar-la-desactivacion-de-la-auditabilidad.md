# CU-031 — Solicitar la desactivación de la auditabilidad

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-031 — Solicitar la desactivación de la auditabilidad |
| **Identificador** | CU-031 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-06 |
| **Última revisión** | 2026-10-06 |
| **Descripción** | Permite al Administrador del Sistema autorizado registrar una solicitud de desactivación de la auditabilidad de un elemento o ámbito configurable, conservando sus fundamentos y trazabilidad y manteniendo la auditabilidad efectiva hasta un refrendo posterior válido y su aplicación conforme a las reglas responsables, sin alterar las Auditorias anteriores. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-031 · DA-030 |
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
- [9. Revisión formal](#9-revisión-formal)

---

## 1. Objetivo y selección

Registrar una solicitud administrativa admisible de desactivación diferida de auditabilidad, con alcance y fundamentos interpretables y trazabilidad protegida, conservando activa la auditabilidad efectiva del elemento o ámbito. El resultado es una solicitud registrada, no una desactivación aplicada.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-13-auditoria |
| Actor principal | Administrador del Sistema bajo contexto administrativo y autorización efectiva específicos |
| Actores secundarios | Ninguno confirmado |
| Resultados | Solicitud registrada sin desactivar auditabilidad; o solicitud no registrada con motivo |

RF-AUD-007 y RN-AUD-012/018/019/020 atribuyen explícitamente responsabilidad administrativa y distinguen solicitud inicial de refrendo posterior. Esta solicitud aporta un resultado persistente utilizable en una actuación futura; no es un paso interno trivial convertido en CU. El refrendo tendrá su propio disparador y condiciones temporales y no queda absorbido por la presente actuación.

Se incorpora el objetivo al inventario desde la cobertura todavía pendiente de administración protegida de auditabilidad. Consultar auditoría y registrar automáticamente Auditoria son comportamientos distintos. El respaldo directo del requisito y las reglas permite delimitar esta capacidad sin confirmar por ello una consulta general ni dar por cerrado el grupo. No se selecciona por numeración o por haber terminado comunicaciones. Gestor y Usuario no sustituyen al Actor reservado por las fuentes; la misma Persona puede desempeñar varios papeles, pero debe actuar bajo el contexto administrativo pertinente.

## 2. Alcance y fronteras

Incluye identificar elemento o ámbito responsable, recuperar su auditabilidad efectiva y condiciones aplicables, precisar y validar la propuesta, conservar la solicitud inicial y sus fundamentos y mantener la auditabilidad efectiva con trazabilidad protegida.

Solo alcanza elementos o ámbitos cuya variación de auditabilidad esté permitida por reglas funcionales, normativas y de seguridad. No habilita que toda entidad, acción o requisito obligatorio pueda dejar de auditarse. La existencia de una capacidad configurable no autoriza cualquier cambio.

La propuesta debe precisar qué se pretende desactivar y sobre qué ámbito, qué Administrador actúa y cuándo solicita, con fundamentos suficientes para valorar admisibilidad y distinguirla del cambio efectivo. Se conserva la condición de solicitud pendiente, el periodo de seguridad exigible según las reglas responsables y la necesidad de refrendo posterior. No se inventa duración numérica, expiración, mecanismo de refrendo, atributos físicos o clase SolicitudDesactivacionAuditabilidad.

RF-AUD-007 mantiene para diseño la granularidad configurable, duración y representación del periodo, mecanismo de refrendo y representación concreta en Configuracion. Este CU fija su significado funcional y condiciones de conservación, sin presentar esas decisiones como resueltas. Cuando no pueda determinarse una regla imprescindible para admitir e interpretar la solicitud concreta, no se afirma un registro válido ni se elimina la protección temporal; el diseño pendiente tampoco se interpreta como periodo cero.

Registrar o mantener una solicitud pendiente no cambia la auditabilidad efectiva. El mero transcurso de tiempo no ejecuta la desactivación; se requiere una actuación posterior de refrendo válido y aplicación conforme a sus reglas. Las fuentes no exigen dos administradores diferentes: no se inventa esa restricción ni se presume que ser el mismo administrador dispense autorización o refrendo.

Solicitud y trazabilidad se conservan como conjunto funcional íntegro. La propia política no puede impedir auditar sus cambios. El registro de Auditoria acompaña la solicitud y no es su única representación funcional. Auditoria no se audita recursivamente a sí misma como regla general; no se introduce un bucle de autorregistro.

Las clasificaciones de Auditoria que correspondan conservan su significado canónico de acción, origen y resultado mediante Tipo; se seleccionarán hojas admisibles de sus apartados generales diferenciados, sin códigos de opciones incrustados ni listas cerradas. Las ampliaciones compatibles de hojas deben admitir futuras selecciones sin código por opción. El catálogo completo sigue centralizado como pendiente.

Quedan fuera refrendar, hacer efectiva la desactivación, cancelar una solicitud ya registrada, activar auditabilidad, definir toda la política/configuración, cambiar la Configuracion asignada a Empresa, consultar Auditorias o eliminar sus registros. CU-023 conserva su frontera de asignación de configuración; no equivale a solicitud protegida. No hay include/extend derivados del orden entre solicitud y refrendo.

## 3. Disparador y precondiciones

**Disparador:** Administrador del Sistema solicita iniciar una desactivación diferida de auditabilidad.

Debe poder identificarse el elemento o ámbito y el contexto administrativo para comprobar autorización efectiva. La auditabilidad previa, condiciones responsables y antecedentes deben poder recuperarse para valorar admisibilidad antes de conservar la solicitud. No se presume que el Actor disponga de permiso universal ni que el ámbito sea configurable, que la propuesta sea válida o que exista refrendo.

## 4. Flujo principal

1. Administrador del Sistema solicita una desactivación diferida e identifica el elemento o ámbito pretendido.
2. Sistema identifica ámbito y contexto y comprueba autorización efectiva específica.
3. Sistema recupera auditabilidad efectiva, reglas responsables y antecedentes de solicitudes o cambios pertinentes; comprueba que hay información suficiente para valorar la actuación.
4. Administrador precisa alcance y fundamentos de la solicitud, sin presentar el cambio como aplicado.
5. Sistema valida que el ámbito previamente auditable permite esa solicitud, que se respetan obligaciones superiores y protección temporal, que los antecedentes son compatibles y que el conjunto exigible puede conservarse íntegramente.
6. Sistema registra la solicitud inicial con identidad funcional distinguible, contenido y condición pendiente y conserva sus fundamentos y condiciones de protección exigibles.
7. Sistema mantiene auditabilidad efectiva del elemento o ámbito durante el pendiente, sin crear un intervalo sin trazabilidad.
8. Sistema conserva trazabilidad suficiente para determinar qué se solicitó, cuándo, sobre qué ámbito y qué Administrador intervino; preserva las Auditorias anteriores.
9. Sistema comunica solicitud registrada y pendiente de actuación posterior, aclarando que la auditabilidad sigue activa y que no hay refrendo ni desactivación efectiva.

## 5. Alternativas e impedimentos

| Situación | Tratamiento |
| --- | --- |
| Sin autorización | No registrar la propuesta como solicitud válida; mantener protección y comunicar motivo sin divulgar información no autorizada |
| Elemento, ámbito, situación o reglas imprescindibles indeterminados | No afirmar registro válido ni suprimir periodo de seguridad; conservar motivo y protección previa |
| Ámbito cuya auditabilidad es obligatoria o cambio no permitido | No registrar desactivación como admisible; obligación superior permanece exigible |
| Elemento ya no auditable o antecedente incompatible | No crear una nueva solicitud de desactivación sin situación y fundamento válidos; conservar resultado y motivo |
| Solicitudes previas relevantes | Interpretar según reglas responsables; no duplicar, sobrescribir ni reiniciar periodos automáticamente para sortear protección. Política completa de concurrencia o sustitución no definida por este CU |
| Propuesta corregida | Una nueva actuación podrá volver a solicitarse; no se añade bucle técnico ni política universal de reintentos |

La falta de autorización, insuficiencia o invalidez conduce a solicitud no registrada. No equivale a cancelar una solicitud anterior ni a reducir auditabilidad. No se exige simular espera dentro de este recorrido ni se utilizan temporizadores como Actor.

La conservación debe ser íntegra e interpretable; fallos esenciales no se presentan como solicitud válida registrada. Una incidencia posterior de comunicación no convierte por sí sola una solicitud válidamente registrada en inexistente ni aplica una desactivación; debe distinguirse el resultado efectivo de la incidencia y mantener protección y trazabilidad exigibles. No se prescribe transacción, rollback, API o mecanismo técnico.

## 6. Postcondiciones e histórico

Con registro válido: existe solicitud inicial pendiente e interpretable con fundamentos, condiciones y trazabilidad protegida; el ámbito sigue siendo auditable. Sin registro: no se conserva la propuesta como solicitud válida y se mantiene situación previa, con motivo y trazabilidad exigible.

Solicitud, ausencia de registro o futura desactivación no modifican, eliminan, ocultan ni reinterpretan Auditorias anteriores. Actuaciones durante el periodo pendiente mantienen su auditabilidad y significado histórico. El resultado comunicado nunca afirma refrendo o cambio efectivo dentro de este CU.

## 7. Fuentes y representación UML

| Fuente | Aportación |
| --- | --- |
| RF-AUD-007 | Capacidad administrativa protegida, solicitud inicial separada de refrendo y cambio, límites y decisiones de diseño pendientes |
| RN-AUD-012/013/014 | Responsabilidad administrativa, trazabilidad de la política y conservación de Auditorias anteriores |
| RN-AUD-018/019/020 | Periodo prudencial, refrendo posterior diferenciado y auditabilidad efectiva mantenida mientras pendiente |
| RN-CFG-001/008 | Límites de configuración y obligaciones superiores no desactivables arbitrariamente |
| DOM-003 §§12.13/12.15–12.16 | Política protegida, histórico y solicitud funcional diferenciada de Auditoria; sin clases nuevas ni recursión obligatoria |
| RF-AUD-002 y DOM-003 §12.13 | Contenido contextual de trazabilidad y clasificaciones de acción, origen y resultado; no convierte registrar Auditoria en Actor o en todo el objetivo |
| CU-000 §9.5 bis | Actor canónico Administrador del Sistema, sin permiso universal |

No se confirma un PRC directo específico de solicitud de desactivación: se parte del respaldo explícito de RF/RN/DOM, sin forzar correspondencia entre familias ni atribuir este procedimiento a un proceso ajeno.

**Nombre UML:** Solicitar la desactivación de la auditabilidad.

**Documentation exacta del Use Case:**

> Permite al Administrador del Sistema autorizado registrar una solicitud de desactivación de la auditabilidad de un elemento o ámbito configurable, conservando sus fundamentos y trazabilidad y manteniendo la auditabilidad efectiva hasta un refrendo posterior válido y su aplicación conforme a las reglas responsables, sin alterar las Auditorias anteriores.

**Association Administrador del Sistema → Solicitar la desactivación de la auditabilidad — Documentation exacta:**

> Administrador del Sistema solicita y fundamenta una desactivación diferida de auditabilidad bajo autorización efectiva específica, sin que registrar la solicitud constituya refrendo ni cambio efectivo o permita eliminar u ocultar Auditorias anteriores.

DA-030 justificado por controles previos, resultado pendiente con protección mantenida e impedimentos. DS evaluado conforme a DS-000 §5: este alcance contiene solicitud inicial y comprobaciones internas, sin colaboración temporal adicional confirmada. No se reserva identificador DS. El ciclo posterior de solicitud, periodo y refrendo podrá justificar otro análisis temporal, pero no se incorpora una espera artificial a esta actuación. Use Case y Association se materializarán en futura vista temática útil, sin UCD aislado.

## 8. Aceptación y estado

1.0 Consolidado tras fase persistida 0.1 En revisión y revisión global. Contraste material cerrado 2026-10-06 mediante imagen DA-030 — Solicitar la desactivación de la auditabilidad.jpg y fav(2).xmi: 18 nodos, dos particiones, 20 Control Flows, tres Decision Nodes y un Merge Node. Nombres, tipos, Documentation del diagrama, particiones y nodos, pertenencias, extremos y guardas conformes, sin diferencias. Cada Action tiene una entrada; Inicio no tiene entrada y Fin no tiene salida. Imagen revisada y modelo interno contrastado, sin correcciones pendientes en Visual Paradigm. El nuevo XMI sustituye el pendiente por ausencia de DA-030 del archivo fav(1).xmi anterior.

No quedan pendientes esenciales de la solicitud delimitada. Duración, granularidad y mecanismo de refrendo conservan su pendiente de diseño; no se presentan como resueltos. Guía CU con materialización y contraste en futura vista temática pendientes; DS evaluado sin nuevo identificador.

## 9. Revisión formal

Fuentes vigentes comprobadas: CU-000 §25 (1.0), DA-000 §19 (1.0), DS-000 §5, RF-000 (0.9 En revisión), DOM-002 (0.9 En revisión), DOM-003 (1.2 Consolidado), ARQ-000 §21.18, NOM-001 §14.4, NOM-002 (1.0) y NOM-004 §§8–10 (1.1). Esta revisión no consolida las fuentes que permanecen En revisión.

RF-AUD-007 y RN-AUD-012/013/014/018/019/020 respaldan responsabilidad administrativa, solicitud inicial separada de refrendo, periodo prudencial, protección mantenida y conservación histórica. RN-CFG-001/008 impiden convertir obligaciones superiores en opcionales. DOM-003 §§12.13/12.15–12.16 separa solicitud funcional y Auditoria, mantiene clasificaciones Tipo y excluye recursión obligatoria. Duración, granularidad y mecanismo de refrendo siguen pendientes de diseño, sin equivaler a periodo cero o desactivación automática.

Evaluados **48 criterios de CU-000 §25: 45 conformes documentalmente y tres no aplicables** (27, 28 y 43). Esta evaluación no acredita materialización del Use Case o Association en futura vista temática. Los pendientes estructurales de DA-030 se completaron con fav(2).xmi antes de consolidar.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme documentalmente | §1: solicitud administrativa admisible con resultado persistente pendiente, sin desactivar auditabilidad. |
| 2 | existe un actor externo justificable; | Conforme documentalmente | Administrador del Sistema inicia y fundamenta la actuación desde fuera del Sistema. |
| 3 | el actor principal está correctamente identificado; | Conforme documentalmente | RF-AUD-007 y RN-AUD-012 reservan esta responsabilidad al Administrador del Sistema. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme documentalmente | §1: no hay secundarios confirmados; no se añade otro administrador ni un temporizador. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme documentalmente | Administrador es Actor funcional, no Configuracion, Auditoria, permiso o componente. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme documentalmente | §§1–3 separan Persona, identidad de acceso, papel administrativo y autorización específica. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme documentalmente | §2 diferencia solicitud, refrendo, activación, cancelación y consulta; no duplica CU-023 de asignación de Configuracion. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme documentalmente | La solicitud tiene disparador propio y contenido persistente para una actuación posterior; no es un paso interno trivial. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme documentalmente | No agrupa toda administración de auditabilidad ni el ciclo posterior de refrendo y aplicación. |
| 10 | el alcance está suficientemente delimitado; | Conforme documentalmente | §2 delimita ámbito configurable permitido, protección temporal y conservación histórica. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme documentalmente | §3: solicitud inicial administrativa de desactivación diferida. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme documentalmente | §3 requiere contexto identificable; autorización, suficiencia y admisibilidad se comprueban en el flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme documentalmente | §4: identificar, comprobar, fundamentar, validar, conservar solicitud pendiente y comunicar. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme documentalmente | §5 contempla solicitudes previas y nueva actuación corregida sin inventar reintentos o sustitución automática. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme documentalmente | §5 distingue impedimentos de autorización, contexto y admisibilidad de actuaciones posteriores permitidas. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme documentalmente | §6: solicitud registrada pendiente o no registrada; auditabilidad e histórico preservados en ambos resultados. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme documentalmente | §§4–6 permiten comprender resultado pendiente e impedimento con motivo, sin afirmar refrendo. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme documentalmente | §7 remite a RN-AUD-012/013/014/018/019/020 y RN-CFG-001/008 como fuentes responsables. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme documentalmente | RF-AUD-007 aporta capacidad directa; RF-AUD-002 aporta contexto de trazabilidad, no todo el objetivo. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme documentalmente | §7 declara que no se confirma PRC directo; no atribuye el CU a un proceso ajeno ni fuerza correspondencia. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme documentalmente | Auditabilidad, Auditoria, Configuracion y Tipo conservan significados DOM-003; no se crean clases nuevas. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme documentalmente | §2: Auditoria complementa la solicitud y no sustituye su representación funcional ni exige autorregistro recursivo. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme documentalmente | §4 y §5 incluyen comunicación del resultado y diferencian incidencias posteriores de conservación válida. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme documentalmente | §1 y tabla §7 justifican existencia, Actor y protección con respaldo RF/RN/DOM. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme documentalmente | Tabla §7 identifica aportaciones sin reproducir íntegramente los requisitos y reglas. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme documentalmente | §7 separa relación temporal con refrendo de una relación UML. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | Sin include definido: no hay relación que justificar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | Sin extend definido: no hay relación que justificar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme documentalmente | La guía CU prohíbe deducir include/extend por orden temporal entre solicitud y refrendo. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme documentalmente | Única Association Administrador–Use Case justificada; no hay participantes o relaciones decorativos. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme documentalmente | §2 y §5 mantienen nivel funcional, sin frameworks, API, tablas o transacciones impuestas. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme documentalmente | No se utiliza documentación histórica para definir este objetivo; respaldo activo suficiente. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme documentalmente | No se trasladan identificadores, actores ni comportamientos históricos automáticamente. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme documentalmente | Documento y referencias activas permiten comprender la solicitud sin recurrir al histórico. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme documentalmente | §7 evalúa futura vista temática útil; no crea un UCD aislado. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme documentalmente | §7 justifica DA-030 por controles, protección mantenida y resultado pendiente. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme documentalmente | §7 aplica DS-000 §5: no hay colaboración temporal adicional confirmada en esta solicitud inicial. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme documentalmente | Ausencia de DS justificada; el futuro ciclo de refrendo podrá reevaluarse, sin reservar número. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme documentalmente | Solicitud, ámbito y periodo son conceptos funcionales, no clases o lifelines creadas automáticamente. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme documentalmente | Guía CU paso 1 exige reutilizar Administrador del Sistema con Documentation canónica; materialización futura pendiente. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme documentalmente | Guía CU paso 2 exige crear o reutilizar el mismo Use Case sin duplicarlo en futuras vistas. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme documentalmente | Literales del Use Case y Association corresponden a la guía CU; fuente DA, guía y modelo interno conformes mediante fav(2).xmi. Use Case y Association mantienen materialización futura pendiente. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera revisión de un caso no consolidado; no existe modificación de un caso consolidado que propague impacto. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme documentalmente | Índice CU refleja CU-031 Consolidado tras cierre de revisión global y contraste DA. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme documentalmente | Fase 0.1 En revisión persistida conforme a ARQ-000 §21.18; primera consolidación 1.0 conforme a NOM-001 §14.4. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme documentalmente | Terminología del dominio y nombres humanos sin referencias auxiliares en Documentation. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme documentalmente | Duración, granularidad y mecanismo quedan expresamente para diseño; no impiden comprender el objetivo delimitado ni se presuponen resueltos. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme documentalmente | Identidad y fuentes estables; extensiones de Tipo se admiten en sus ramas responsables sin listas de opciones cerradas. |

Revisión global y contraste de la unidad completados sin modificar alcance, Actor o Documentation. Primera consolidación 1.0 conforme a NOM-001 §14.4, tras fase diferenciada y persistida En revisión. Solicitud y refrendo siguen diferenciados; auditabilidad e histórico protegidos.
