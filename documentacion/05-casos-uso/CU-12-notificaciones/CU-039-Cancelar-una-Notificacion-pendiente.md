# CU-039 — Cancelar una Notificacion pendiente

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-039 — Cancelar una Notificacion pendiente |
| **Identificador** | CU-039 |
| **Versión** | 1.1 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-08 |
| **Última revisión** | 2026-11-19 |
| **Descripción** | Permite al Usuario autorizado conservar la cancelación admisible del alcance pendiente de una Notificacion, preservando identidad e histórico común e individual y diferenciando cancelación aplicada, alcance ya cancelado e impedimento. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · PRC-014 · RF-000 · DOM-002 · DOM-003 · CU-035 · CU-036 · CU-037 · CU-038 · CU-039 · DA-038 |
| **Dependencias** | PRC-014 §§7.6/8.22/9.23 · RF-NOT-002/004/005/007 · RN-NOT-002/005/006/009/010/011 · DOM-003 §§10.10–10.13 · RN-SEG-001 · RN-AUD-001/002/003 |
| **Palabras clave** | Notificacion, cancelación, pendiente, destinatarios, histórico, Tipo, autorización |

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

Aplicar y conservar una cancelación admisible del alcance todavía pendiente de una Notificacion existente, manteniendo identidad y hechos históricos comunes e individuales. Determinar que debe cancelarse no acredita cancelación aplicada.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-12-notificaciones |
| Actor principal | Usuario con autorización efectiva para cancelar en el ámbito correspondiente |
| Actores secundarios | Ninguno confirmado para esta conservación funcional |
| Resultados | Cancelación conservada; alcance ya cancelado sin nueva cancelación; cancelación no realizada por impedimento |

Selección centralizada en inventario §26.56 e inicio en §26.57. PRC-014 §§8.22/9.23 contempla cancelación pendiente. El Actor Usuario se deriva de §7.6, que reconoce modificación de comunicación pendiente y ejecución de actuaciones autorizadas; no se presenta la solicitud de cancelación como un paso literalmente atribuido a ese Actor en §8.22. No se impone Gestor o Administrador del Sistema exclusivo.

## 2. Alcance y fronteras

**Ámbito de Usuario:** la autorización efectiva debe cubrir la actuación concreta, la Empresa y el alcance solicitado. Habilitar una función en Configuracion no concede permiso ni extiende el acceso a otra Empresa. La participación en este objetivo no da acceso general al registro de Persona ni permite delimitar libremente mensajes o destinatarios; se mantienen las condiciones e indicaciones del Gestor y las reglas responsables. La condición de destinatario o titular tampoco sustituye la autorización.

La cancelación requiere causa válida y alcance pendiente autorizado por la gestión; no permite elegir arbitrariamente destinatarios ni anular obligaciones de comunicación. No modifica el origen ni genera un mensaje sustituto.

Incluye identificar Notificacion y ámbito solicitado, comprobar autorización específica, recuperar contexto y antecedentes, comprobar si ese alcance está ya cancelado o permanece pendiente, precisar causa, resolver reglas y efectos comunes/individuales admisibles, validar conjunto, conservar cancelación y contextos afectados, histórico y trazabilidad exigibles y comunicar resultado.

Esta unidad cancela el alcance pendiente de la misma comunicación cuando exista causa válida: desaparición de necesidad, cambio del origen que justifica cancelación, inaplicabilidad, vencimiento de utilidad u otra causa admitida por las reglas. El mero cambio de origen no cancela automáticamente toda Notificacion relacionada. Solicitud del Usuario o propuesta de CU-037 no sustituyen comprobaciones actuales ni convierten una causa insuficiente en autorización para cancelar.

CU-037 conserva determinación de efectos sin aplicarlos. Su conclusión puede aportar antecedente, pero no es un dictamen previo materializado obligatorio ni un include. Cancelación conservada no modifica el hecho de origen, no revoca una actuación académica o económica y no genera la comunicación sustituta. Generación CU-035, programación CU-036 y actualización CU-038 mantienen objetivos propios. Una nueva comunicación mantiene identidad diferenciada, sin fusionar acontecimientos.

**Alcance pendiente e histórico:** cancelar no retira entregas, intentos, errores, lecturas, confirmaciones o destinos utilizados ni modifica retroactivamente contenido comunicado. Si existen hechos realizados y todavía queda alcance pendiente admisible, solo se cancela este último conservando qué contexto queda fuera de comunicación futura y qué hechos permanecen históricos. El estado general resultante debe ser coherente con esa situación; no se declara que todos los destinatarios fueron cancelados o que ninguno recibió la comunicación cuando no sea cierto. Si no puede resolverse un conjunto coherente sin reinterpretar histórico, se impide la operación. No se define aquí un objetivo independiente de selección arbitraria de destinatarios para cancelación parcial.

Notificacion mantiene exactamente una clasificación funcional y un estado general mediante Tipo. Cada NotificacionDestinatario pertenece a una Notificacion y un destinatario y mantiene exactamente un estado vigente; resultado de comunicación y canales previstos/efectivos son opcionales según corresponda. El efecto de cancelar sobre estados comunes e individuales se resuelve conforme a reglas y antecedentes propios: no se fuerza el mismo valor a todos, ni se crea un resultado de entrega o intento a partir de la cancelación. Estado vigente e histórico permanecen diferenciados.

DOM-003 admite preparación aún no materializada con cero destinatarios y requiere uno o varios cuando se materializa para comunicación efectiva. Cancelar no materializa destinatarios ficticios, no borra contextos para aparentar ausencia de comunicación y no redefine esas cardinalidades. Debe identificarse el alcance realmente existente y requerido para la cancelación.

**Condiciones futuras:** el alcance cancelado deja de estar disponible para realizar esa comunicación futura conforme a reglas; conservar una propuesta de cancelación o un motivo aislado no basta. Fechas, programación y antecedentes relevantes se mantienen interpretables, sin borrado automático de la planificación anterior. No se garantiza por esta actuación la detención técnica de un intento ya iniciado, retirada de una comunicación externa o eliminación de una tarea de infraestructura. Si una actuación concurrente cambia la situación, se vuelve a comprobar admisibilidad antes de conservar; no se declara cancelación sobre contexto obsoleto ni se inventa un mecanismo de bloqueo.

Cancelar esta Notificacion no cancela automáticamente Recordatorio, hecho de origen ni otras Notificaciones asociadas. DOM-003 §10.13 mantiene Recordatorio y Notificacion diferenciados. Un intento fallido no acredita entrega ni autoriza por sí solo cancelar; hace falta causa y alcance admisibles.

Tipo mantiene apartados diferenciados para clasificación, estado general, estado individual, resultado y significados de Fecha cuando procedan. Las hojas admisibles son ampliables sin código por cada opción futura compatible. No se impone un catálogo cerrado, una clase Cancelacion o un literal universal de estado idéntico en todos los contextos.

Quedan fuera envío, reintento, retirada de comunicación realizada, reactivación, sustitución, generación, mantenimiento de preferencias/contactos/configuraciones y cancelación del origen. No se prescribe Timer, cola, servicio externo, transacción, rollback o mecanismo físico.

## 3. Disparador y precondiciones

**Disparador:** Usuario solicita cancelar una Notificacion identificable en el ámbito correspondiente.

Debe existir contexto de acceso y referencia inicial suficiente para identificar. Autorización, suficiencia de antecedentes, situación pendiente o ya cancelada y causa admisible se comprueban en el recorrido; no se presumen por iniciar. No se exige canal efectivo resuelto para cancelar ni conclusión previa obligatoria de CU-037.

## 4. Flujo principal

1. Usuario solicita cancelación de Notificacion pendiente.
2. Sistema identifica Notificacion y ámbito y comprueba autorización específica.
3. Sistema recupera contexto vigente y antecedentes comunes/individuales y comprueba suficiencia.
4. Sistema comprueba situación del alcance solicitado; no está ya cancelado y permanece pendiente de forma admisible.
5. Usuario precisa causa y alcance coherentes de cancelación.
6. Sistema resuelve causa, reglas y efectos de cancelación sobre contexto común e individual.
7. Sistema valida conjunto, causa vigente y conservación suficiente, preservando hechos realizados.
8. Sistema conserva cancelación del alcance pendiente de la misma Notificacion.
9. Sistema conserva contextos individuales afectados coherentes con la cancelación y su histórico.
10. Sistema conserva motivo, antecedentes, histórico y trazabilidad exigibles.
11. Sistema comunica cancelación conservada y sus límites, sin afirmar retirada o inexistencia de comunicaciones realizadas.

## 5. Alternativas e impedimentos

| Situación | Tratamiento |
| --- | --- |
| Sin autorización específica | No cancelar; conservar y comunicar impedimento dentro del alcance permitido |
| Contexto esencial insuficiente o Notificacion inexistente | No inventar situación, causa o destinatarios; impedir operación |
| El mismo alcance está ya cancelado y los antecedentes lo confirman | Conservar contexto de ausencia de nueva cancelación y comunicar alcance ya cancelado, sin repetir el hecho |
| No está ya cancelado y no queda alcance pendiente admisible | Preservar hechos históricos; no cancelar comunicación realizada ni presentar fallo como cancelación |
| Causa insuficiente o conjunto común/individual inadmisible | No aplicar cancelación automática por solicitud o cambio del origen |
| Situación cambia antes de conservar | Comprobar contexto vigente; impedir éxito sobre situación obsoleta si falta admisibilidad |
| Conservación esencial fallida, parcial o indeterminada | Informar alcance real o indeterminado; no declarar cancelación completa ni borrar automáticamente hechos válidos |

El recorrido de alcance ya cancelado requiere coincidencia funcional del ámbito y antecedentes suficientes; un valor aislado de estado no demuestra por sí solo cancelación completa. No cancelable, fallo e indeterminación son impedimentos de la actuación solicitada, no cancelaciones conservadas. Incidencia posterior al comunicar no elimina una cancelación válidamente conservada. Auditoria complementa y no sustituye al histórico funcional.

## 6. Postcondiciones e histórico

**Cancelación conservada:** alcance pendiente admisible cancelado con contexto común e individual coherente, causa interpretable e histórico preservado. Ese alcance no se trata como disponible para realizar la comunicación futura; hechos realizados siguen representando lo que ocurrió. No acredita retirada, reversión del origen o sustitución generada.

**Alcance ya cancelado:** permanece cancelación previamente conservada del mismo ámbito; esta actuación no registra una nueva cancelación funcional ni reactiva comunicación.

**Impedimento:** no se acredita cancelación completa; se conserva motivo, situación real y trazabilidad exigible. Parcialidad o indeterminación quedan explícitas; no se eliminan hechos válidos por el mero fallo de la solicitud.

Motivo, ámbito, antecedente y momento funcional pertinente permanecen interpretables mediante contexto y Fecha/Tipo cuando corresponda. Identidad de Usuario cuando sea exigible y Auditoria aportan trazabilidad sin sustituir hechos funcionales. Cambios posteriores de Tipo, reglas, plantilla, contactos o Configuracion no reinterpretan la cancelación o comunicación histórica.

## 7. Fuentes y representación UML

| Fuente | Aportación |
| --- | --- |
| PRC-014 §§7.6/8.22/9.23 | Actor derivado, cancelación pendiente, causas y conservación relevante |
| RF-NOT-004; RN-NOT-006 | Revisión de efectos del origen; no cancelación automática universal |
| RF-NOT-002; RN-NOT-002; DOM-003 §10.11 | Contexto individual y cardinalidad según materialización |
| RF-NOT-005; RN-NOT-005/009 | Estados, resultados, intentos y destinos individuales históricos |
| RF-NOT-007; RN-NOT-010/011; DOM-003 §10.10 | Clasificación y estado general separados de estados/canales individuales |
| DOM-003 §10.13 | Recordatorio diferenciado de Notificacion y sus efectos históricos |
| RN-SEG-001; RN-AUD-001/002/003 | Autorización, histórico y trazabilidad exigibles |
| CU-035/036/037/038 | Fronteras de generación, programación, determinación y actualización, sin relación UML automática |

DA-038 justificado por controles, distinción entre ya cancelado y pendiente, validación del conjunto y tres resultados. DS evaluado conforme a DS-000 §5: no existe interacción externa o colaboración temporal adicional confirmada; conservar efectos individuales no la demuestra por sí solo. El DA expresa el conjunto funcional sin exigir una secuencia por correspondencia. Reevaluar al definir ejecución efectiva o coordinación con intentos en curso. No se crea ni reserva DS. UCD diferido a vista temática útil.

**Nombre UML:** Cancelar una Notificacion pendiente.

**Documentation exacta del Use Case:**

> Permite al Usuario autorizado conservar la cancelación admisible del alcance pendiente de una Notificacion, preservando identidad e histórico común e individual y diferenciando cancelación aplicada, alcance ya cancelado e impedimento.

**Association Usuario → Cancelar una Notificacion pendiente — Documentation exacta:**

> Usuario solicita y precisa una cancelación de Notificacion pendiente bajo autorización efectiva específica, sin que su participación implique autorización universal ni permita alterar hechos históricos realizados.

## 8. Aceptación y estado

1.0 Consolidado tras fase persistida 0.1 En revisión y revisión global 2026-10-08. Contraste material cerrado el 2026-10-08 mediante imagen previa DA-038 — Cancelar una Notificacion pendiente.jpg y nueva exportación fav(1).xmi: 23 nodos, dos particiones, 27 Control Flows, cinco Decision Nodes y un Merge Node. Nombres, tipos, Documentation de diagrama, particiones y nodos, pertenencias, extremos y diez guardas conformes. Confirmada Documentation de Comunicar alcance ya cancelado. Cuatro impedimentos confluyen al Merge; cancelación conservada, alcance ya cancelado e impedimento tienen comunicaciones diferenciadas hacia Fin. Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. Imagen previa legible, con cruces diferenciados mediante saltos; nuevo XMI confirma corrección y estructura interna. Sin diferencias ni cambios pendientes en Visual Paradigm.

DA-038 y guía DA también 1.0 Consolidados. Guía CU 0.1 En elaboración con revisión documental completada, pendiente materialización y contraste en futura vista temática. No quedan pendientes esenciales del objetivo delimitado. Cancelación no acredita retirada de comunicación histórica ni conservación completa desde un resultado parcial.

## 9. Revisión global y primera consolidación

Fuentes vigentes comprobadas: CU-000 §25 (1.0), DA-000 §19 (1.0), DS-000 §5, PRC-014 §§7.6/8.22/9.23, RF-000 (0.9 En revisión), DOM-002 (0.9 En revisión), DOM-003 (1.3 Consolidado), ARQ-000 §21.18, NOM-001 §14.4, NOM-002 (1.0) y NOM-004 §§8–10 (1.1). Las fuentes En revisión conservan su estado; este cierre no las consolida.

PRC-014 §§8.22/9.23 contempla aplicación de cancelación por causa válida y conservación relevante. Usuario se deriva transparentemente de §7.6 para modificar pendientes y ejecutar actuaciones autorizadas, sin atribuir solicitud literal a aquellos apartados. RF-NOT-004 y RN-NOT-006 respaldan revisión de efectos del origen, sin cancelación automática de todas las comunicaciones por cualquier cambio. La conclusión de CU-037 puede aportar antecedente, sin dictamen previo materializado obligatorio ni include. CU-035/036/038 conservan generación, programación y actualización.

RF-NOT-002/005/007, RN-NOT-002/005/009/010/011 y DOM-003 §§10.10–10.11 conservan contexto individual, clasificación, estados y resultados propios. Preparación con cero destinatarios y materialización efectiva con uno o varios permanecen diferenciadas; cancelar no inventa o borra destinatarios ni uniforma sus resultados. Solo se cancela alcance futuro admisible; intentos, destinos, entregas y demás hechos realizados permanecen históricos. Estado general y estados individuales deben ser coherentes con el alcance real, sin resultados ficticios de comunicación.

Alcance ya cancelado requiere antecedentes del mismo ámbito y no solo estado aislado; no produce otra cancelación ni reactivación. Impedimento, fallo esencial, parcialidad o indeterminación no acreditan cancelación completa. Cancelación aplicada significa que el alcance cancelado deja de estar disponible para comunicación futura conforme a reglas; conservar propuesta o motivo no basta. No se garantiza detención técnica de un intento iniciado o retirada externa. Fechas y programación anteriores conservan antecedentes interpretables. DOM-003 §10.13 mantiene Recordatorio diferenciado; cancelar esta Notificacion no cancela automáticamente Recordatorio, origen u otras comunicaciones.

RN-SEG-001 y RN-AUD-001/002/003 respaldan autorización específica, histórico funcional y trazabilidad. Auditoria complementa los hechos, sin sustituirlos. Incidencia posterior al informar no elimina cancelación válida. Cambios posteriores de contactos, plantilla, Tipo, reglas o Configuracion no reinterpretan histórico. Tipo conserva apartados diferenciados y hojas ampliables sin código por cada futura opción compatible. No se prescribe Timer, cola, transacción, rollback o clase Cancelacion.

Evaluados **48 criterios de CU-000 §25: 45 conformes y tres no aplicables** (27, 28 y 43), con evidencia individual.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: conservar cancelación admisible del alcance pendiente de la misma Notificacion. |
| 2 | existe un actor externo justificable; | Conforme | Usuario derivado transparentemente de PRC-014 §7.6 para modificar pendientes y ejecutar actuaciones autorizadas. |
| 3 | el actor principal está correctamente identificado; | Conforme | Usuario con autorización específica; no se impone exclusividad de Gestor o Administrador del Sistema. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | Sin secundarios: no existe intervención externa confirmada para conservar cancelación. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Origen, Recordatorio, reglas y Sistema no se convierten en Actores externos. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §§1–3 diferencian Usuario, destinatario, Persona y autorización por actuación. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §2 separa aplicación de cancelación de determinación CU-037 y actualización CU-038. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | No hay un CU por cada causa, estado o contexto individual afectado. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | §2 excluye envío, reactivación, retirada, sustitución y cancelación del origen. |
| 10 | el alcance está suficientemente delimitado; | Conforme | §2 delimita cancelación de alcance pendiente con causa válida e histórico preservado. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3 solicita cancelación de Notificacion identificable en ámbito correspondiente. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | §3 exige contexto de acceso/referencia inicial; autorización, suficiencia y causa se comprueban durante flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4 identifica, comprueba situación, precisa causa, valida, conserva contexto común/individual e informa. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5: mismo alcance ya cancelado conserva contexto sin duplicar el hecho ni reactivar comunicación. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5 separa cancelación previa de no pendiente, inadmisibilidad, fallo, parcialidad e indeterminación. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6 diferencia cancelación conservada, ya cancelado e impedimento con límites históricos y futuros. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | §§4–6 permiten derivar resultados sin afirmar cancelación completa desde un intento o parcialidad. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7 remite a RN-NOT, RN-SEG y RN-AUD desde sus fuentes responsables. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-NOT-004 respalda revisión y efectos; PRC-014 explicita aplicación y causas, RF-NOT-005 preserva históricos individuales. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | PRC-014 §§8.22/9.23 sustenta cancelación sin copiar todo el proceso como caso. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | §2 conserva Notificacion/NotificacionDestinatario, Recordatorio, estados y Tipo con cardinalidades canónicas. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | §§5–6: Auditoria complementa histórico funcional; no elimina hechos válidos por fallo de solicitud. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4 comunica cancelación conservada y límites al Usuario; no realiza comunicación a destinatarios. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | Inventario §§26.56–26.57 y CU §7 justifican selección desde PRC-014 y RF/RN vigentes. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | Tabla §7 identifica aportaciones sin duplicar fuentes íntegras. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | §2 distingue coordinación CU-035/036/037/038 de relaciones UML. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | Sin include definido; no existe relación que justificar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | Sin extend definido; no existe relación que justificar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | Conclusión previa de CU-037 no se convierte en invocación obligatoria o relación temporal automática. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | Association prevista Usuario–Use Case justificada por solicitud; sin relaciones decorativas. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | Sin Timer, cola, servicio externo, bloqueo, transacción o rollback impuestos. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | Documentación histórica no utilizada como autoridad de cancelación. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | Sin incorporación automática de identificadores, Actores o comportamientos históricos. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | Fuente activa comprensible sin consulta histórica. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | §7 evalúa UCD y difiere materialización a vista temática útil. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-038 justificado por controles, ya cancelado frente a pendiente y tres resultados. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | §7 evalúa DS según DS-000 §5. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | Ausencia de DS justificada: no hay colaboración temporal externa o adicional confirmada en esta conservación. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | Causas y estados no crean clases Cancelacion/Estado/Resultado o Actores sin respaldo. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía reutiliza Usuario canónico y su Documentation general. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía exige reutilizar Use Case en vistas sin duplicación conceptual. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | Documentation de Use Case y Association concordante con guía; DA material conforme. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación; no se modifica un caso previamente consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU coordinado con consolidación y pendiente material futuro de guía CU. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | Fase 0.1 En revisión persistida antes de 1.0 Consolidado conforme a NOM-001 y ARQ-000. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | Terminología canónica; nombres y Documentation legibles sin códigos internos. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Causa, ámbito, resultados, coherencia común/individual y límites históricos resueltos; sin pendiente esencial. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Identidad, histórico y Tipo extensible permiten evolución con trazabilidad y responsabilidad. |

Revisión global cerrada sin modificar alcance, Actor o Documentation.


## Revisión acotada de ámbito — 2026-11-19

Se revisan autorización, ámbito de Empresa, separación de Persona y límites de gestión. Precisión compatible del alcance ya autorizado: se conserva Consolidado. No cambian actor, objetivo, flujos ni Documentation UML; no se afirma un nuevo contraste material. La revisión no equivale al cierre global del bloque. Las vistas agrupadas mantienen sus identidades y asociaciones.
