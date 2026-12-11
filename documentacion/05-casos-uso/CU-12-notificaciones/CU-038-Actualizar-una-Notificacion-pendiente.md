# CU-038 — Actualizar una Notificacion pendiente

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-038 — Actualizar una Notificacion pendiente |
| **Identificador** | CU-038 |
| **Versión** | 1.1 |
| **Estado** | En revisión |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-08 |
| **Última revisión** | 2026-11-19 |
| **Descripción** | Permite al Usuario autorizado conservar una actualización admisible de una Notificacion pendiente manteniendo su identidad, contexto e histórico individual de destinatarios, sin equiparar actualización con envío o aplicación de actuaciones ajenas al alcance solicitado. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · PRC-014 · RF-000 · DOM-002 · DOM-003 · CU-035 · CU-036 · CU-037 · CU-038 · DA-037 |
| **Dependencias** | PRC-014 §§7.6/8.21/9.22 · RF-NOT-002/004/005/007 · RN-NOT-002/003/005/006/007/009/010/011 · DOM-003 §§10.10–10.11 · RN-SEG-001 · RN-AUD-001/002/003 |
| **Palabras clave** | Notificacion, actualización, destinatarios, canal previsto, histórico, identidad, Tipo, pendiente |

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

Aplicar y conservar una propuesta admisible de actualización de una Notificacion todavía pendiente, manteniendo su identidad funcional, coherencia común e individual e histórico relevante. Determinar necesidad de actualizar no acredita actualización realizada.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-12-notificaciones |
| Actor principal | Usuario con autorización efectiva en el ámbito de la actualización |
| Actores secundarios | Ninguno confirmado para conservación de actualización |
| Resultados | Actualización conservada; ausencia de cambio; actualización no realizada por impedimento |

Selección centralizada en inventario §26.51. PRC-014 §7.6 contempla Usuario que modifica comunicación pendiente; §8.21 respalda actualización conforme a reglas y §9.22 distingue misma Notificacion de nueva comunicación. No se impone Gestor ni Administrador del Sistema exclusivo.

## 2. Alcance y fronteras

**Ámbito de Usuario:** la autorización efectiva debe cubrir la actuación concreta, la Empresa y el alcance solicitado. Habilitar una función en Configuracion no concede permiso ni extiende el acceso a otra Empresa. La participación en este objetivo no da acceso general al registro de Persona ni permite delimitar libremente mensajes o destinatarios; se mantienen las condiciones e indicaciones del Gestor y las reglas responsables. La condición de destinatario o titular tampoco sustituye la autorización.

El Usuario únicamente propone y aplica modificaciones admitidas por la gestión para esa Notificacion. Contenido, destinatarios, canales y condiciones se ajustan a los límites e indicaciones vigentes del Gestor y a las reglas aplicables. Si una propuesta requiere redefinir el mensaje o el conjunto de destinatarios fuera de esos límites, se impide esa actualización; corresponde al Gestor resolverla mediante el objetivo pertinente. No se exige aprobación manual adicional para cada cambio ya autorizado.

Incluye identificar Notificacion y ámbito, comprobar autorización, recuperar contexto vigente y conservado, comprobar alcance pendiente, precisar propuesta de actualización, resolver condiciones aplicables, validar identidad y conjunto común/individual, comparar con situación existente, conservar actualización y contextos individuales afectados e histórico/trazabilidad exigibles y comunicar resultado.

Se actualiza una Notificacion existente cuya necesidad continúa y cuyo cambio conserva el mismo acontecimiento y significado funcional. Si el cambio requiere otra comunicación, la propuesta no se aplica sobre la misma identidad: generación mantiene CU-035 y cancelación/sustitución de la anterior mantiene alcance propio. No se fusionan acontecimientos distintos para reducir comunicaciones.

CU-037 determina efectos y necesidad de actuaciones, sin aplicarlas. Su resultado puede aportar antecedente, pero no sustituye comprobaciones actuales ni obliga a invocarlo como include o a exigir un dictamen previo materializado. Si falta revisión esencial del origen o la necesidad ha desaparecido, no se aplica una actualización aparentemente válida para evitar resolver esa dependencia.

**Coherencia temporal:** ajuste exclusivamente temporal mantiene CU-036. Esta unidad trata mantenimiento de contenido, destinatarios, canal previsto y otras condiciones admisibles de la misma comunicación. Una propuesta más amplia puede afectar además a Fecha o programación cuando esa relación sea necesaria para conservar coherencia del conjunto. En tal caso aplica significado, precisión, multiplicidad e histórico de Fecha y Tipo y las mismas reglas temporales de CU-036, sin ejecutar otro cambio temporal independiente después ni declarar cobertura de su objetivo autónomo. Condición temporal esencial sin resolver impide actualización completa; no se aplica solo una parte y se comunica el conjunto como realizado. Esta coordinación funcional no crea include/extend automático.

**Materialización y destinatarios:** Notificacion materializada para comunicación conserva uno o varios NotificacionDestinatario, cada uno con un único destinatario y una sola Notificacion. DOM-003 permite preparación todavía no materializada con cero destinatarios: no se prohíbe, pero no se presenta como actualización completa de una comunicación materializada cuando falta el conjunto requerido. El alcance de la propuesta y su grado real de materialización deben quedar interpretables.

La propuesta podrá mantener, añadir o excluir destinatarios del alcance futuro únicamente cuando las indicaciones del Gestor, las reglas y la autorización específica permitan ese cambio concreto. No concede selección libre ni acceso general a Persona. Añadir no inventa Persona, Usuario, contacto o entrega; su contexto individual debe ser suficiente y disponer de estado vigente. Excluir de una propuesta futura no autoriza borrar el contexto histórico ni cambiar la identidad de un registro que conserve hechos de otro destinatario. La conservación histórica podrá mantener contextos previos fuera del alcance futuro; no se confunde su existencia con que deban volver a recibir la comunicación. No se prescribe eliminación física ni una nueva cardinalidad de destinatarios activos.

Cada Notificacion conserva exactamente una clasificación funcional y un estado general vigente mediante Tipo. Cada NotificacionDestinatario conserva exactamente un estado vigente; canal previsto, efectivo y resultado son opcionales cuando corresponda y, si existen, clasificados por el Tipo pertinente. Estado general y estados/resultados individuales permanecen diferenciados. No se impone el mismo estado a todos ni se fabrican resultados de entrega al actualizar.

Los hechos individuales ya realizados —destino utilizado, intentos, errores, resultado, lectura o confirmación cuando existan— se conservan inalterados. Solo se cambia alcance todavía pendiente y admisible, aunque existan hechos históricos en la misma comunicación. Un intento fallido no equivale a entrega ni autoriza por sí solo actualizar o reintentar. Si el contenido común no puede cambiarse sin reinterpretar un hecho realizado, no se fuerza actualización de ese conjunto; deberá resolverse el tratamiento funcional correspondiente.

**Contenido y plantilla:** se conserva contenido nuevo como actualización identificable junto al antecedente relevante, sin aparentar que el contenido anterior siempre fue el modificado. Cambios de PlantillaNotificacion no actualizan automáticamente todas sus Notificaciones ni reinterpretan contenido o clasificación históricos. Si se utiliza plantilla para proponer contenido, debe ser aplicable y compatible con clasificación; no se exige plantilla cuando las reglas admiten contenido suficiente sin ella.

**Canales:** sugerido, previsto y efectivo son distintos. La previsión individual puede conservarse o cambiarse conforme a reglas, sin afirmar resolución del canal efectivo ni envío. No se impone canal común o contacto supuesto. Un canal efectivo existente no se reinterpreta automáticamente como resultado de cambiar la previsión; se conservan hechos realizados y se deja explícita cualquier resolución pendiente necesaria antes de comunicar. Configuracion efectiva, preferencias aplicables, restricciones y obligaciones superiores se consideran cuando afecten a la propuesta; esta actuación no las mantiene ni permite eludirlas.

Tipo conserva apartados diferenciados para clasificación, estados, resultados, canales y significados de Fecha. Se seleccionan hojas admisibles, ampliables sin código por cada futura opción compatible. No se inventan clases de Estado/Resultado, catálogos cerrados o un canal general obligatorio. La extensibilidad no sustituye validación del significado.

Quedan fuera modificación del origen, mantenimiento de plantillas, preferencias, contactos o perfiles de Empresa, cancelación, generación de otra Notificacion, sustitución, envío, intentos, reintentos, entrega y confirmación. No se prescribe servicio externo, Timer, cola, transacción, rollback o implementación física. Conservación común e individual son responsabilidades del conjunto, no permiso para comunicar éxito sobre preparación parcial.

## 3. Disparador y precondiciones

**Disparador:** Usuario solicita actualizar una Notificacion identificable y propone cambios funcionales dentro del alcance pendiente.

Debe existir contexto de acceso y referencia suficiente para iniciar identificación. Autorización, suficiencia, situación pendiente, necesidad, identidad y admisibilidad se comprueban durante el recorrido, sin presumirse por iniciar. No se exige dictamen previo de CU-037 ni canal efectivo ya resuelto si no es condición esencial de actualización.

## 4. Flujo principal

1. Usuario solicita actualización de una Notificacion pendiente.
2. Sistema identifica Notificacion y ámbito y comprueba autorización efectiva específica.
3. Sistema recupera contexto vigente, reglas y antecedentes comunes e individuales y comprueba suficiencia.
4. Sistema comprueba alcance pendiente que puede actualizarse sin alterar hechos realizados.
5. Usuario precisa una propuesta coherente limitada a contenido, destinatarios y condiciones cuya modificación esté permitida por la gestión y su autorización específica.
6. Sistema resuelve propuesta interpretable y reglas aplicables, incluidas condiciones temporales asociadas cuando sean necesarias.
7. Sistema revalida autorización, límites de gestión vigentes, necesidad continuada, identidad, coherencia común/individual, histórico y conservación suficiente del conjunto antes de conservar.
8. Sistema compara propuesta interpretada con contexto existente y determina si procede un cambio.
9. Sistema conserva actualización admisible de la misma Notificacion.
10. Sistema conserva contextos individuales afectados, con alcance futuro interpretable y hechos históricos preservados.
11. Sistema conserva antecedentes e histórico de actualización y trazabilidad exigibles.
12. Sistema comunica actualización conservada y límites del resultado, sin afirmar realización de la comunicación.

## 5. Alternativas e impedimentos

| Situación | Tratamiento |
| --- | --- |
| Sin autorización o propuesta fuera de los límites de gestión | No actualizar; conservar y comunicar impedimento dentro del alcance permitido |
| Contexto esencial insuficiente o Notificacion inexistente | No generar ni inventar antecedentes; impedir actualización |
| Alcance no pendiente o cambio que altera hechos realizados | Preservar histórico; no aplicar propuesta sobre esos hechos |
| Necesidad desaparecida, revisión esencial pendiente o identidad distinta | No forzar actualización; conservar motivo y frontera de tratamiento necesario |
| Propuesta exclusivamente temporal | Informar frontera de CU-036; no realizar una segunda actualización funcional ficticia |
| Contenido, destinatarios o condiciones comunes/individuales inadmisibles | No completar el conjunto con datos supuestos ni fabricar resultados |
| Condición temporal esencial incompatible o sin resolver | No aplicar parcialmente como actualización completa; mantener alcance real |
| Propuesta funcionalmente equivalente a contexto existente | Conservar ausencia de cambio sin duplicar hechos de actualización |
| Conservación esencial fallida, parcial o indeterminada | Informar alcance real o indeterminado; no afirmar conjunto completo ni borrar automáticamente hechos válidos |

La ausencia de cambio sustituye los pasos de nueva conservación por conservación de contexto y comunicación de actualización sin cambios. La validación debe seguir siendo coherente hasta conservar: si cambia una condición esencial o deja de estar pendiente el alcance, no se declara éxito sobre contexto obsoleto. No se impone mecanismo técnico de concurrencia. Incidencia posterior al informar no elimina una actualización válidamente conservada; Auditoria complementa y no sustituye al histórico funcional.

## 6. Postcondiciones e histórico

**Actualización conservada:** propuesta admisible aplicada con misma identidad, contenido/contexto interpretables, alcance individual coherente y estados propios, antecedentes relevantes e histórico preservados. Condiciones temporales asociadas quedan coherentes cuando formen parte necesaria del conjunto. No se acredita envío, resolución de canal efectivo o aplicación de cancelación/sustitución.

**Ausencia de cambio:** permanece situación funcional equivalente; se conserva contexto de la actuación sin crear actualización distinta o duplicada.

**Impedimento:** no se afirma actualización completa; se conserva motivo, situación real y trazabilidad exigible. La Notificacion y sus hechos válidos no se eliminan por el mero fallo de solicitar actualización. Parcialidad o indeterminación se comunican dentro del alcance permitido.

Los cambios posteriores de contactos, plantilla, Tipo, reglas o Configuracion no reinterpretan destino utilizado, contenido o hechos históricos previos. La ejecución futura debe comprobar condiciones vigentes, pues actualización satisfactoria no garantiza validez perpetua ni comunicación realizada.

## 7. Fuentes y representación UML

| Fuente | Aportación |
| --- | --- |
| PRC-014 §§7.6/8.21/9.22 | Usuario, actualización pendiente e identidad de comunicación |
| RF-NOT-004; RN-NOT-006 | Cambios del origen, actualización requerida y dependencias de revisión |
| RF-NOT-002; RN-NOT-002; DOM-003 §10.11 | Contexto individual y materialización con destinatarios suficientes |
| RF-NOT-005; RN-NOT-005/009 | Estado, resultado y destino históricos individuales |
| RF-NOT-007; RN-NOT-007/010/011; DOM-003 §10.10 | Clasificación/estado general, plantilla y canales diferenciados |
| RN-NOT-003; DOM-003 §10.11 | Canal efectivo todavía no resuelto y resolución antes de comunicar |
| CU-036; RF-CAL-001/006/007 | Coherencia temporal asociada, precisión, multiplicidad e histórico de Fechas |
| RN-SEG-001; RN-AUD-001/002/003 | Autorización e histórico/trazabilidad exigibles |
| CU-035; CU-037 | Fronteras de generación y determinación de efectos, sin relación UML automática |

DA-037 justificado por controles, propuesta y validación, conservación común/individual y tres resultados. DS evaluado conforme a DS-000 §5: la conservación individual no confirma por sí sola colaboración entre participantes ni interacción externa que aporte información temporal adicional. El DA expresa responsabilidades del conjunto; no se crea o reserva DS por correspondencia. Reevaluar al definir colaboración o ejecución efectiva posterior. UCD diferido a vista temática útil.

**Nombre UML:** Actualizar una Notificacion pendiente.

**Documentation exacta del Use Case:**

> Permite al Usuario autorizado conservar una actualización admisible de una Notificacion pendiente manteniendo su identidad, contexto e histórico individual de destinatarios, sin equiparar actualización con envío o aplicación de actuaciones ajenas al alcance solicitado.

**Association Usuario → Actualizar una Notificacion pendiente — Documentation exacta:**

> Usuario solicita y precisa una actualización de Notificacion pendiente bajo autorización efectiva específica, conservando identidad e histórico y sin que la actuación implique permiso universal o realización de la comunicación.

## 8. Aceptación y estado

**Estado vigente — 2026-11-19:** 1.1 En revisión por precisión de alcance y propagación a DA-037. Los registros siguientes de primera consolidación corresponden a la versión anterior.

1.0 Consolidado tras fase persistida 0.1 En revisión y revisión global 2026-10-08. Contraste material cerrado el 2026-10-08 mediante imagen previa DA-037 — Actualizar una Notificacion pendiente.jpg y nueva exportación fav(20261008-102503).xmi: 24 nodos, dos particiones, 28 Control Flows, cinco Decision Nodes y un Merge Node. Nombres, tipos, Documentation de diagrama, particiones y nodos, pertenencias, extremos y diez guardas conformes. Confirmadas guarda [sí] del control de suficiencia y Documentation del control de alcance pendiente. Cuatro impedimentos confluyen al Merge; actualización conservada, ausencia de cambio e impedimento tienen comunicaciones diferenciadas hacia Fin. Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. Imagen previa legible, con cruces diferenciados mediante saltos; XMI nuevo confirma correcciones y estructura interna. Sin diferencias ni cambios pendientes en Visual Paradigm.

DA-037 y guía DA también 1.0 Consolidados. Guía CU 0.1 En elaboración con revisión documental completada, pendiente materialización y contraste en futura vista temática. No quedan pendientes esenciales del objetivo delimitado. Actualización no acredita envío ni conservación completa desde un resultado parcial.

## 9. Revisión global y primera consolidación

**Antecedente histórico:** la revisión siguiente acredita la versión anterior. La precisión de alcance de 2026-11-19 queda En revisión hasta contrastar DA-037 actualizado; no constituye una nueva consolidación.

Fuentes vigentes comprobadas: CU-000 §25 (1.0), DA-000 §19 (1.0), DS-000 §5, PRC-014 §§7.6/8.20–8.22/9.22, RF-000 (0.9 En revisión), DOM-002 (0.9 En revisión), DOM-003 (1.3 Consolidado), ARQ-000 §21.18, NOM-001 §14.4, NOM-002 (1.0) y NOM-004 §§8–10 (1.1). Las fuentes En revisión conservan su estado; este cierre no las consolida.

PRC-014 contempla Usuario que modifica comunicación pendiente, actualización cuando continúa la necesidad y cambio que conserva identidad funcional. RF-NOT-004 y RN-NOT-006 respaldan dependencias de revisión; no se exige dictamen previo materializado de CU-037. RF-NOT-002/005/007 y RN-NOT-002/005/007/009/010/011 conservan clasificación, estados propios, plantilla y contextos individuales. DOM-003 §§10.10–10.11 distingue preparación con cero destinatarios de materialización efectiva con uno o varios; cada contexto corresponde a una Notificacion y un destinatario.

Canal sugerido, previsto y efectivo permanecen diferenciados conforme a RN-NOT-003/010 y DOM-003 §10.11; el canal efectivo debe resolverse antes de comunicar, sin exigirlo siempre antes de actualizar. Propuesta exclusivamente temporal mantiene CU-036. Condiciones temporales necesarias para un conjunto más amplio se resuelven coherentemente según Fecha, Tipo y RF-CAL-001/006/007, sin segundo cambio autónomo ficticio. Nueva identidad mantiene generación CU-035 y tratamiento propio de la anterior. Cancelación y sustitución no se aplican dentro de esta actualización.

RN-SEG-001 y RN-AUD-001/002/003 respaldan autorización específica, histórico funcional y trazabilidad. Exclusión futura de destinatarios no borra antecedentes; actualización de plantilla o contactos no reinterpreta contenido, destino o hechos anteriores. Conservar contexto común e individual constituye un conjunto: parcialidad, fallo esencial o indeterminación no acreditan actualización completa ni justifican borrado automático. Incidencia posterior al informar no elimina actualización válida. Tipo conserva apartados diferenciados y hojas ampliables sin código por cada opción futura compatible.

Evaluados **48 criterios de CU-000 §25: 45 conformes y tres no aplicables** (27, 28 y 43), con evidencia individual.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: aplicar y conservar actualización admisible de la misma comunicación pendiente. |
| 2 | existe un actor externo justificable; | Conforme | Usuario respaldado explícitamente por PRC-014 §7.6 como quien modifica comunicaciones pendientes. |
| 3 | el actor principal está correctamente identificado; | Conforme | Usuario con autorización efectiva específica, sin exclusividad de Gestor o Administrador del Sistema. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | Sin secundarios: no hay participación externa confirmada en conservar actualización. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Plantilla, origen, reglas y Sistema no se convierten en Actores externos. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §§1–3 separan identidad de acceso, Persona, destinatario y autorización por actuación. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §2 separa actualización funcional de programación pura CU-036, revisión CU-037 y generación CU-035. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | No hay CU por cada contenido, destinatario, canal o condición de la propuesta coherente. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | §2 delimita un conjunto de actualización; condición temporal asociada no ejecuta otro objetivo autónomo. |
| 10 | el alcance está suficientemente delimitado; | Conforme | §2 exige necesidad continuada, misma identidad, alcance pendiente e histórico preservado. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: Usuario solicita actualización y propone cambios dentro del alcance pendiente. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | §3: contexto de acceso y referencia inicial; autorización, suficiencia y admisibilidad se comprueban en el flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4: identificación, propuesta, validación, comparación, conservación común/individual y comunicación. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5: propuesta funcionalmente equivalente produce ausencia de cambio sin nueva actualización ficticia. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5 distingue equivalencia de impedimentos, fallo esencial, parcialidad o indeterminación. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6 diferencia actualización conservada, ausencia de cambio e impedimento con sus límites. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | §§4–6 permiten derivar tres resultados, sin acreditar envío o conservación completa desde parcialidad. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7 remite a RN-NOT, RN-SEG y RN-AUD, sin asumir autoridad sobre sus reglas. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-NOT-004 sustenta revisión/actualización; RF-NOT-002/005/007 preservan contexto individual y clasificación. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | PRC-014 §§8.21/9.22 respaldan operación e identidad sin equivaler al proceso completo. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | §2 conserva Notificacion, NotificacionDestinatario, Tipo y Fecha, cardinalidades y contexto individual. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | §§5–6: Auditoria complementa histórico; fallo no elimina hechos funcionales válidos. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4 comunica resultado de actualización al Usuario sin realizar comunicación a los destinatarios. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | Inventario §§26.51–26.52 y CU §7 justifican selección mediante PRC-014 y requisitos/reglas vigentes. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | Tabla §7 identifica aportaciones y fronteras sin duplicar fuentes completas. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | §2 distingue antecedentes CU-037, reglas CU-036 y nueva generación CU-035 de relaciones UML. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | Sin include definido; no existe relación que justificar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | Sin extend definido; no existe relación que justificar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | Revisión previa no exige dictamen materializado ni invocación obligatoria de otro caso. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | Association prevista Usuario–Use Case justificada por solicitud y propuesta; sin conexiones decorativas. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | Sin Timer, cola, framework, servicio externo, rollback o transacción impuestos. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | Histórico documental no utilizado como autoridad funcional del objetivo. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | No se incorporan automáticamente identificadores o comportamientos históricos. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | Fuente activa comprensible sin consultar documentación anterior. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | §7 evalúa UCD y difiere materialización a vista temática útil. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-037 justificado por controles, validación del conjunto y resultados comunes/individuales. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | §7 evalúa DS conforme a DS-000 §5. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | Sin DS: conservación individual no confirma colaboración o interacción temporal externa adicional. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | Conceptos textuales no crean clases Estado/Resultado ni un nodo por cada dato actualizado. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía CU reutiliza Usuario y su Documentation general canónica. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía CU exige reutilizar Use Case en vistas futuras, sin duplicación conceptual. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | Documentation de Use Case y Association concordante en guía; DA material coincide con fuente. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación; no se modifica un caso previamente consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU refleja consolidación; distingue la guía CU pendiente de materialización futura. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | Fase 0.1 En revisión persistida antes de 1.0 Consolidado según NOM-001 y ARQ-000. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | Nombres y Documentation legibles sin códigos internos; terminología de dominio preservada. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Identidad, alcance, coherencia temporal, destinatarios e histórico resueltos; sin pendiente esencial del objetivo. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Tipo extensible por hojas compatibles; identidad y antecedentes permiten evolución trazable. |

Revisión global cerrada sin modificar alcance, Actor o Documentation.


## Revisión acotada de ámbito — 2026-11-19

Se revisan autorización, ámbito de Empresa, separación de Persona y límites de gestión. Se precisa propuesta y validación de CU-038 y se propaga a DA-037 y su guía. Pendiente contraste del XMI y JPG corregidos. La revisión no equivale al cierre global del bloque. Las vistas agrupadas mantienen sus identidades y asociaciones.
