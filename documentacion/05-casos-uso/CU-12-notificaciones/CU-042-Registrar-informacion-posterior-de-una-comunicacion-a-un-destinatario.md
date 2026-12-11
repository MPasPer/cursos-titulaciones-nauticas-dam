# CU-042 — Registrar información posterior de una comunicación a un destinatario

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-042 — Registrar información posterior de una comunicación a un destinatario |
| **Identificador** | CU-042 |
| **Versión** | 1.1 |
| **Estado** | En revisión |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-09 |
| **Última revisión** | 2026-11-19 |
| **Descripción** | Permite al Gestor autorizado registrar información conocida después de una actuación de comunicación individual, con fundamento suficiente e histórico preservado, diferenciando hechos, ausencia de novedad y límites sin realizar otro intento. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · PRC-014 · RF-000 · DOM-002 · DOM-003 · CU-035 · CU-036 · CU-037 · CU-038 · CU-039 · CU-040 · CU-041 · CU-042 · DA-041 |
| **Dependencias** | PRC-014 §§7.6/8.31–8.37/9.25–9.28 · RF-NOT-005 · RN-NOT-005/009/011 · DOM-003 §§10.10–10.11 · RN-SEG-001 · RN-AUD-001/002/003 |
| **Palabras clave** | información posterior, entrega, lectura, confirmación, destinatario, evidencia, histórico, Tipo |

---

## Índice

- [10. Cambio vigente de actor y dependencias](#10-cambio-vigente-de-actor-y-dependencias)

- [1. Objetivo y selección](#1-objetivo-y-selección)
- [2. Alcance y fronteras](#2-alcance-y-fronteras)
- [3. Disparador y precondiciones](#3-disparador-y-precondiciones)
- [4. Flujo principal](#4-flujo-principal)
- [5. Alternativas y límites](#5-alternativas-y-límites)
- [6. Postcondiciones e histórico](#6-postcondiciones-e-histórico)
- [7. Fuentes y representación UML](#7-fuentes-y-representación-uml)
- [8. Aceptación y estado](#8-aceptación-y-estado)
- [9. Revisión formal, global y primera consolidación](#9-revisión-formal-global-y-primera-consolidación)

---

## 1. Objetivo y selección

Incorporar información suficientemente fundamentada que se conoce después de una actuación individual de comunicación y preservar qué hecho acredita y qué permanece limitado. Puede comprender entrega, lectura, confirmación u otra información pertinente del intento, sin exigir conocer todos los hechos juntos.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-12-notificaciones |
| Actor principal | Gestor con autorización efectiva para registrar información en el ámbito correspondiente |
| Actores secundarios | Ninguno obligatorio confirmado en este registro solicitado |
| Resultados | Información posterior registrada; información ya conservada sin nuevo hecho; límites esenciales de conservación; registro impedido |

El actor vigente para este objetivo es Gestor, por decisión expresa del responsable de 19 de noviembre de 2026. Las referencias anteriores que atribuían la actuación a Gestor conservan valor de antecedente; no justifican el actor actual.

## 2. Alcance y fronteras

El Gestor delimita las comunicaciones y actúa bajo autorización efectiva en el ámbito de la Empresa. Usuario identifica el acceso y no sustituye el papel funcional de Gestor en este objetivo. El mantenimiento de preferencias y el acceso al registro de Persona de esta actuación corresponden al Gestor; no se habilita autoservicio por ser titular o destinatario. Las actuaciones automáticas del Sistema se sujetan a las indicaciones del Gestor y a Configuracion vigente; no autorizan ampliar destinatarios, contenido, canales o alcance por iniciativa propia. El Sistema no es Actor externo de sí mismo. El recorrido solicitado por el Gestor coexiste con la automatización ya prevista mediante PlantillaNotificacion, Recordatorio y condiciones funcionales. El Gestor puede dejar indicaciones para avisar o recordar Fechas, lugares y circunstancias de cursos, prácticas y exámenes; el Sistema genera, programa o realiza la comunicación cuando se cumplen las condiciones aplicables, sin exigir una nueva intervención manual para cada aviso autorizado. La plantilla aporta contenido reutilizable; Recordatorio y las reglas aportan condiciones de activación o planificación, y Notificacion conserva la comunicación concreta. Se debe comprobar la cobertura y coherencia de estos recorridos existentes, no crear de nuevo la funcionalidad automática.

Incluye identificar Notificacion, contexto individual y actuación a la que corresponde la información, comprobar autorización, recuperar antecedentes históricos, precisar información posterior, validar fundamento/pertinencia, comprobar novedad, interpretar alcance, conservar información y situación individual exigible, histórico y trazabilidad, y comunicar el alcance realmente conservado.

Cada NotificacionDestinatario corresponde a una Notificacion y un único destinatario; referencia común sin identificación individual suficiente no acredita este contexto. Usuario como identidad de acceso, Gestor como papel funcional, Persona y destinatario siguen diferenciados. La actuación de referencia debe ser identificable suficientemente para atribuir el hecho sin fabricar destinatario, intento o causalidad. La información posterior puede aclarar qué ocurrió en una actuación invocada cuya realización antes permanecía incierta; no se exige afirmar previamente un intento efectivamente realizado si precisamente ese conocimiento llega ahora. Debe existir referencia suficiente al hecho al que se atribuye la información.

**Hechos y evidencia:** entrega exige información suficiente de llegada al destino según canal; generación, programación, inicio o ausencia de error no la acreditan. Lectura solo se conserva cuando sea conocida, funcionalmente relevante y el canal permita conocerla; entrega no implica lectura automática. Confirmación requiere hecho propio cuando corresponda y no se deduce de entrega o respuesta general. No exigir todos los hechos juntos ni inventar confirmación cuando el canal no permite conocerla. Una referencia, declaración o dato técnico aislado no acredita por sí solo cualquier hecho; valorar fundamento suficiente y sus límites según contexto.

La información puede aportar un hecho nuevo sobre una actuación anterior, aclarar incertidumbre o precisar información conocida. Conservar únicamente lo sustentado y lo que no puede afirmarse. Información insuficiente para acreditar el hecho solicitado no se registra como confirmación ficticia; el impedimento y sus límites se conservan dentro del alcance permitido. No se presupone clase Evidencia nueva ni entidad Entrega, Lectura, Confirmacion o Resultado independiente por registrar esta información.

**Coherencia y antecedentes:** distinguir cronología de información de contradicción esencial. Un error anterior y una entrega posterior no son necesariamente incompatibles: pueden corresponder a intentos diferentes o evolución suficientemente interpretable. Si no puede atribuirse el dato o reconciliarse una contradicción esencial con fundamentos suficientes, impedir incorporación del hecho como acreditado; no sobrescribir silenciosamente antecedentes ni utilizar este objetivo como corrección destructiva de un registro anterior. Conservación de conocimiento nuevo no borra qué era conocido o incierto anteriormente.

El dato repetido se trata como información ya conservada solo si existe correspondencia suficiente con el mismo hecho, alcance y contexto; coincidencia de estado vigente o palabra entrega no basta. Aporte adicional relevante, distinto intento o precisión histórica no se descarta por compartir clasificación. Ausencia de novedad no crea otro hecho, intento o entrega. Conservar trazabilidad exigible de la solicitud y comunicar límites de ese registro cuando los haya, sin borrar información anterior válida. No se inventan claves técnicas de unicidad.

**Registro e histórico:** conservar información, fundamento suficiente, atribución individual e histórico necesario para interpretar el hecho; canal y destino efectivamente utilizados cuando consten y sean pertinentes, sin asignarlos desde preferencias actuales. Un canal ahora deshabilitado o contacto modificado no reinterpreta la actuación anterior; la validez del registro de conocimiento se comprueba con hechos y contexto pertinentes, no con permiso actual para volver a enviar. El registro no legitima por sí mismo condiciones de realización de una actuación anterior.

Una cancelación del alcance pendiente no borra una actuación anterior ni invalida automáticamente información posterior legítima de ella. Tampoco obliga a cancelar o reactivar la comunicación por registrar conocimiento. No modifica origen, plantilla, contactos, preferencias o Configuracion. El canal efectivo puede estar todavía limitado por conocimiento, conforme al contexto individual; no se resuelve ficticiamente otro canal para hacer que un hecho parezca cierto.

Actualizar situación individual que resulte exigible según reglas, manteniendo exactamente un Tipo como estado vigente y resultado opcional cuando corresponda. Información posterior, estado vigente y Resultado final no son equivalentes. No fabricar Resultado final de un recorrido no concluido ni copiar situación de un destinatario al estado general de Notificacion. Determinación integral del Resultado final y agregación mantienen cobertura por precisar. Si una consecuencia individual es esencial al registro completo, fallo o indeterminación de ella impide comunicar conservación plena del conjunto.

Conservar Fechas funcionales pertinentes mediante Fecha y Tipo, diferenciando fecha del hecho, conocimiento o registro cuando sea necesario para interpretarlos; no se exige que coincidan ni se inventa precisión desconocida. Marca técnica no sustituye necesariamente esas Fechas. Preservar antecedentes de contenido, canal/destino y condiciones relevantes frente a cambios posteriores. Auditoria complementa histórico funcional.

Tipo mantiene apartados semánticos y hojas admisibles diferenciados para canales, estados, resultados y significados de Fecha, extensibles sin código por opción compatible. No se crea una rama nueva obligatoria por este CU ni se habilita capacidad de conocer lectura/confirmación solo por incorporar una hoja de canal.

**Límites de conservación:** un hecho conocido fuera del Sistema no equivale a registro completo en él. Fallo, parcialidad o indeterminación esencial de conservación/información individual/histórico se comunica con alcance real, sin borrar información válida o realizar otro intento. Incidencia posterior al informar no elimina información ya conservada. Este CU no promete transacción, rollback o concurrencia técnicos.

Quedan fuera realizar/programar nuevo intento, evaluar reintento, alterar comunicación pendiente, esperar indefinidamente por hechos futuros y consultar todas las comunicaciones. CU-040 conserva la actuación y su información disponible durante esa solicitud; CU-041 la evaluación de reintento. Esta unidad conserva conocimiento posterior de una actuación existente, sin include/extend obligatorio, callback, cola, Timer o proveedor universal.

## 3. Disparador y precondiciones

**Disparador:** Gestor solicita registrar información conocida posteriormente sobre una comunicación individual y su actuación de referencia.

Referencia inicial y acceso permiten identificar ámbito. Autorización, contexto histórico suficiente, fundamento, pertinencia y novedad se comprueban durante el flujo; la solicitud no los presume. No se exige que toda comunicación esté aún pendiente, que exista entrega previa confirmada o que todos los canales permitan conocer todos los hechos.

## 4. Flujo principal

1. Gestor solicita registrar información posterior de una comunicación individual.
2. Sistema identifica comunicación, ámbito y contexto necesario y comprueba autorización.
3. Sistema recupera antecedentes individuales/históricos y comprueba contexto suficiente.
4. Gestor precisa información conocida, su fundamento y referencia al hecho cuando corresponda, dentro del alcance de acceso permitido.
5. Sistema valida fundamento suficiente, pertinencia, atribución al hecho y coherencia interpretativa.
6. Sistema comprueba si la misma información y alcance están ya conservados.
7. Si existe novedad, Sistema interpreta el hecho y sus límites y conserva información y contexto correspondientes.
8. Sistema actualiza situación individual exigible según reglas y conserva antecedentes e histórico/trazabilidad pertinentes.
9. Sistema comprueba suficiencia de conservación del conjunto y comunica registro y alcance conservados o límites esenciales.

## 5. Alternativas y límites

| Situación | Tratamiento |
| --- | --- |
| Sin autorización o contexto individual no identificable suficientemente | Impedir registro del hecho; conservar motivo/trazabilidad dentro del alcance permitido |
| Evidencia insuficiente, atribución incierta o contradicción esencial sin aclarar | No incorporar el hecho como acreditado ni sobrescribir antecedentes; comunicar impedimento y límites |
| Actuación anterior incierta ahora aclarada suficientemente | Incorporar conocimiento nuevo con fundamentos y preservar interpretación de lo conocido antes |
| Solo se conoce entrega, lectura o confirmación | Conservar exclusivamente los hechos sustentados; no deducir los restantes ni exigirlos todos juntos |
| Información ya conservada con mismo alcance y contexto suficientemente acreditados | Conservar trazabilidad exigible y sus límites, comunicar ausencia de novedad sin otro hecho |
| Aporte adicional relevante o información de otro intento | No descartarlo como repetido por coincidir estado o clasificación; validar su atribución y novedad |
| Cancelación pendiente o cambios posteriores de contacto/canal/preferencias | Valorar contexto histórico; no negar automáticamente un hecho anterior legítimo ni reactivar envío |
| Fallo, parcialidad o indeterminación esencial del conjunto de conservación | Comunicar límites reales; no afirmar registro completo, borrar datos válidos o repetir actuación |

Resultado fallido conocido de un intento no equivale a fallo de registrar conocimiento sobre él. Información comunicada al Gestor debe respetar autorización y límites. Corrección destructiva o aceptación de contradicción no resuelta no se encubren como nuevo conocimiento legítimo.

## 6. Postcondiciones e histórico

**Información registrada:** conocimiento suficientemente fundamentado e información individual exigible/histórico quedan conservados con alcance interpretable. No se ha realizado otro intento; entrega, lectura y confirmación siguen diferenciadas.

**Información ya conservada:** correspondencia con el mismo hecho y alcance acreditada, sin nuevo hecho ficticio. Se comunica situación existente y límites de trazabilidad exigible de esta solicitud; no se afirma conservación plena de un registro nuevo.

**Límites esenciales:** se informa qué se conservó y qué permanece incompleto o incierto; conocimiento externo no demuestra registro íntegro. Antecedentes válidos preservados.

**Registro impedido:** no se incorpora el hecho solicitado como acreditado; motivo y trazabilidad exigibles se conservan dentro del alcance permitido. No se inventa realización o inexistencia del hecho fuera del Sistema.

Fechas, fundamentos, atribución individual y antecedentes relevantes permiten reconstruir hechos y evolución del conocimiento sin reinterpretación retrospectiva. Estado individual/general y resultado mantienen reglas propias; registrar un hecho no cierra automáticamente todo recorrido.

## 7. Fuentes y representación UML

| Fuente | Aportación |
| --- | --- |
| PRC-014 §§8.31–8.33/9.26–9.28 | Registro de entrega/lectura/confirmación conocidas y límites de inferencia |
| PRC-014 §§9.25/8.37 | Información del intento y canal/destino realmente utilizados |
| Decisión del responsable, 2026-11-19 | Gestor inicia esta actuación; PRC-014 §7.6 requiere armonización del actor |
| RF-NOT-005; RN-NOT-005/009; DOM-003 §10.11 | Información, estado, resultado opcional e histórico individuales |
| RN-NOT-011; DOM-003 §10.10 | Estado general diferenciado de información individual |
| PRC-014 §§8.34–8.36 | Fronteras con Resultado final/agregación e histórico del contenido |
| RN-SEG-001; RN-AUD-001/002/003 | Autorización específica, histórico y trazabilidad |
| CU-040/041 | Fronteras con realización e información inmediata y evaluación del reintento |

DA-041 justificado por autorización/contexto, fundamento/atribución/coherencia, novedad y suficiencia de conservación. DS evaluado conforme a DS-000 §§5/6.1: en este registro solicitado no existe actuación del canal ni participante externo confirmado o colaboración temporal adicional que aporte claridad suficiente sobre el DA. Que un hecho se conozca después no implica interacción única abierta desde el envío. Recuperación/validación/conservación internas no justifican automáticamente lifelines. No se crea ni reserva DS; reevaluar registro automático, confirmación directa o diseño cuando exista colaboración adicional justificada. UCD diferido a futura vista temática útil.

**Nombre UML:** Registrar información posterior de una comunicación a un destinatario.

**Documentation exacta del Use Case:**

> Permite al Gestor autorizado registrar información conocida después de una actuación de comunicación individual, con fundamento suficiente e histórico preservado, diferenciando hechos, ausencia de novedad y límites sin realizar otro intento.

**Association Gestor → Registrar información posterior de una comunicación a un destinatario — Documentation exacta:**

> Gestor aporta y recibe el alcance del registro de información posterior bajo autorización específica, sin que la solicitud acredite los hechos comunicados o provoque una nueva actuación de comunicación.

## 8. Aceptación y estado

**Estado vigente:** En revisión por cambio funcional de actor. Las verificaciones y cierres fechados anteriores que se conservan a continuación corresponden a la versión previa; no acreditan la adaptación actual de DA/DS o del XMI.


**Primera consolidación 2026-10-09:** CU-042, DA-041 y guía DA 1.0 Consolidados tras fase persistida En revisión, revisión formal/global y contraste material cerrado. CU: 48 criterios, 45 conformes y tres no aplicables. DA: 43 criterios, 39 conformes y cuatro no aplicables. fav(9).xmi confirma 23 nodos, dos particiones y 27 flujos, incluida conexión final subsanada. Imagen anterior revisada como complemento visual. Sin cambios adicionales necesarios en Visual Paradigm. Guía CU 0.1 En elaboración con revisión documental completada y materialización futura pendiente. DS evaluado sin nuevo identificador.

Contraste material cerrado 2026-10-09 mediante fav(9).xmi: 23 nodos, dos particiones, 27 Control Flows, cinco Decision Nodes, un Merge Node y diez guardas. Nombres, tipos, Documentation de diagrama, particiones y nodos, pertenencias y extremos conformes. Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. Las cuatro comunicaciones finales alcanzan Fin; tres impedimentos previos confluyen al Merge. La imagen DA-041 — Registrar información posterior de una comunicación a un destinatario.jpg fue revisada junto a fav(8).xmi; la conexión final inicialmente ausente quedó subsanada en fav(9).xmi. No se afirma disponer de imagen posterior. Revisión visual y estructural complementarias; sin cambios adicionales necesarios en Visual Paradigm.

## 9. Revisión formal, global y primera consolidación

**Registro histórico:** se conserva la revisión de su fecha. Las atribuciones a Usuario y los cierres materiales de esa revisión no sustituyen el criterio vigente de Gestor ni acreditan su propagación.


Revisión formal y global completada 2026-10-09 conforme a CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §14.4, NOM-002 y NOM-004. La fase 0.1 En revisión quedó persistida antes de esta consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuente/DA/guías, referencias, enlaces y rutas relativas, dependencias, terminología, pendientes, estado, versión, fecha y trazabilidad. Se conservan los criterios literales y evidencias individuales.

PRC-014 §§8.31–8.33/9.25–9.28 respalda conservación de entrega, lectura, confirmación e información pertinente conocida, con fundamento propio y sin inferencias desde generación, programación, inicio o ausencia de error. RF-NOT-005, RN-NOT-005/009/011 y DOM-003 §§10.10–10.11 aportan contexto individual, estado, resultado opcional e histórico. Usuario se deriva de actuaciones autorizadas de PRC-014 §7.6; no se atribuye interfaz literal de registro manual al proceso ni intervención externa de proveedor o destinatario no confirmada.

Referencia suficiente a comunicación individual, destinatario y actuación permite atribuir el hecho. Una actuación antes incierta puede aclararse con información posterior sustentada sin exigir certeza previa del resultado. Entrega, lectura y confirmación siguen diferenciadas, se conservan cuando corresponda y sean conocidas y no se exigen juntas para todos los canales. Información insuficiente, atribución incierta o contradicción esencial sin aclarar impide incorporar el hecho como acreditado. Error previo y entrega posterior no son automáticamente incompatibles si la referencia y cronología se sustentan.

Novedad se comprueba después de fundamento y coherencia. Información ya conservada exige correspondencia del mismo hecho, alcance y contexto, no sólo estado o clasificación iguales. Aporte adicional relevante o distinto intento no se descarta por coincidir un valor. Ausencia de novedad conserva trazabilidad exigible y comunica información existente y límites sin crear otro hecho. Conocimiento externo no acredita conservación íntegra en el Sistema. Información nueva, consecuencias individuales exigibles e histórico forman el conjunto esencial; parcialidad, fallo o indeterminación se comunica como límite sin borrar datos válidos.

Estado individual exactamente un Tipo, resultado opcional y estado general conservan sus significados diferenciados. Registrar un hecho no fabrica Resultado final de recorrido inconcluso ni agregación universal. No se crean clases Entrega, Lectura, Confirmacion, Evidencia o Resultado ni entidad persistente obligatoria. Tipo mantiene apartados semánticos y hojas admisibles diferenciados, extensibles sin código por opción compatible; una hoja de canal no incorpora capacidad técnica de conocer lectura o confirmación. Fechas funcionales pertinentes diferencian hecho, conocimiento o registro cuando lo exige su interpretación, sin precisión ficticia ni sustitución obligatoria por tiempo técnico.

RN-SEG-001 exige autorización específica para registrar, sin legitimar retrospectivamente una actuación anterior. RN-AUD-001/002/003 conserva histórico funcional y trazabilidad. Cambios actuales de contactos, preferencias, canal, plantilla o Configuracion no reinterpretan hechos anteriores. Cancelar alcance pendiente no borra una actuación anterior ni niega automáticamente conocimiento posterior válido; registrar información no reactiva envío. Fallos de comunicación o trazabilidad no eliminan información ya conservada.

CU-040 conserva realización e información disponible durante su solicitud; CU-041 evaluación de reintento. CU-042 registra conocimiento posterior sin realizar/programar otro intento o evaluar su procedencia. No impone include/extend por compartir contexto o secuencia temporal. Resultado final/agregación y ejecución de reintento frente a CU-040 mantienen cobertura por precisar fuera de este objetivo. No se declara cerrado todo PRC-014 o toda comunicación.

DA-041 aclara autorización, contexto, admisibilidad, novedad y conservación con cuatro resultados. Guía secuencial con Documentation junto a cada nodo, conexiones cuando existen extremos y nombres humanos. DS evaluado conforme a DS-000 §§5/6.1 sin colaboración temporal adicional confirmada: no hay nueva actuación de canal, participante externo confirmado o interacción adicional que justifique otro diagrama. No se reserva DS; reevaluar si registro automático, confirmación directa o diseño aporta colaboración adicional pertinente. DS-017 y cierres previos mantienen alcance y estado.

RF-000 (0.9 En revisión), DOM-002 (0.9 En revisión) y DOM-003 (1.3 Consolidado) conservan estados; este cierre no los consolida ni reabre. No quedan pendientes esenciales del registro delimitado. Guía CU mantiene únicamente materialización/contraste en futura vista temática; no se acredita creación del Use Case ni se inicia agrupamiento UCD, clases, datos o implementación.

Contraste material cerrado 2026-10-09 mediante fav(9).xmi: 23 nodos, dos particiones, 27 Control Flows, cinco Decision Nodes, un Merge Node y diez guardas. Nombres, tipos, Documentation de diagrama, particiones y nodos, pertenencias y extremos conformes. Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. Las cuatro comunicaciones finales alcanzan Fin; tres impedimentos previos confluyen al Merge. La imagen DA-041 — Registrar información posterior de una comunicación a un destinatario.jpg fue revisada junto a fav(8).xmi; la conexión final inicialmente ausente quedó subsanada en fav(9).xmi. No se afirma disponer de imagen posterior. Revisión visual y estructural complementarias; sin cambios adicionales necesarios en Visual Paradigm.

La revisión conserva comportamiento, Actor, nombres y Documentation; incorpora evidencias, cierre y estados coordinados.
Evaluados **48 criterios de CU-000 §25: 45 conformes y tres no aplicables** (27, 28 y 43).

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: registrar conocimiento posterior sustentado y preservar contexto e histórico individuales. |
| 2 | existe un actor externo justificable; | Conforme | Usuario derivado del papel de actuaciones autorizadas de PRC-014 §7.6; derivación declarada. |
| 3 | el actor principal está correctamente identificado; | Conforme | Usuario con autorización específica de registro; no condición administrativa universal. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | Sin secundarios obligatorios: no hay intervención directa de destinatario o proveedor confirmada. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Canal, reglas, validación y conservación no se representan como Actores. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §§1–3 distinguen Usuario, Persona, destinatario y autorización efectiva. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §2 diferencia información posterior de realización/información inmediata CU-040 y evaluación CU-041. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | No crea un CU por cada hecho, canal o campo; un objetivo de registro individual. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | No absorbe todo recorrido de comunicación, Resultado final o agregación. |
| 10 | el alcance está suficientemente delimitado; | Conforme | §2 delimita referencia, fundamento, novedad, información individual y conservación. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: solicitud de Usuario de registro posterior, sin atribuir una interfaz literal a PRC-014. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | Referencia inicial y acceso; autorización, contexto y fundamento se comprueban en flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4: identificar, recuperar, precisar, validar, comprobar novedad, conservar y comunicar alcance. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5: información repetida, conocimiento que aclara incertidumbre y hechos parciales sustentados. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5 diferencia inadmisibilidad, impedimento y límites esenciales de conservación. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6 distingue registro nuevo, información existente, límites e impedimento. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | Cuatro resultados comprensibles; conocer hecho externo no acredita conservación completa. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7 remite a RN-NOT-005/009/011, RN-SEG-001 y RN-AUD-001/002/003. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-NOT-005 aporta conservación individual; no se presenta como procedimiento íntegro de interfaz manual. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | PRC-014 §§8.31–8.33/9.25–9.28 fundamenta hechos y evidencia; no se copia todo proceso. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | NotificacionDestinatario, Tipo y Fecha conservan significado; estado 1, resultado opcional. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | Auditoria complementa histórico funcional y no sustituye antecedentes de conocimiento. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | Comunica alcance al Usuario; no ejecuta una nueva comunicación al destinatario. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | Inventario §§26.73–26.74 y fuentes de conservación de información posterior justifican selección. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | §7 identifica aportaciones sin duplicar íntegramente las fuentes responsables. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | Fronteras funcionales CU-040/041 no generan include/extend por compartir contexto. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | No existe relación include definida que requiera justificación. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | No existe relación extend definida que requiera justificación. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | Conocer información después no crea una interacción abierta o relación UML con envío anterior. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | Association Usuario–Use Case responde a participación externa; sin conexiones decorativas. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | Sin endpoint, proveedor universal, callback, cola, Timer, transacción o rollback impuesto. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | No utiliza documentación histórica como autoridad del recorrido activo. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | Sin incorporación automática de identificadores, Actores o relaciones históricos. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | Documento activo comprensible desde fuentes vigentes, sin depender del histórico. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | UCD evaluado y diferido a futura vista temática útil. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-041 justificado por contexto, fundamento, novedad y conservación diferenciados. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | DS evaluado conforme a DS-000 §§5/6.1: sin colaboración temporal adicional confirmada. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | No se crea DS por correspondencia numérica; DA suficiente para registro solicitado. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | No convierte hechos en clases Entrega, Lectura, Confirmacion, Evidencia o Resultado obligatorias. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía exige reutilizar Usuario canónico del paquete Actores, sin duplicarlo. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía exige crear o reutilizar mismo Use Case en futuras vistas, sin duplicación conceptual. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | Documentation CU/Association coincide en fuente y guía; DA material conforme con fav(9).xmi. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación: no modificación de CU previamente consolidado que propagar. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice CU e inventario coordinados con 1.0 Consolidado y guía CU pendiente de futura vista. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | Fase 0.1 En revisión persistida antes de revisión global y primera consolidación. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | Descripciones funcionales sin códigos internos; Tipo con apartados y hojas diferenciados. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Sin cuestiones esenciales abiertas del registro; Resultado final/agregación y ejecución de reintento fuera de alcance. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Preserva identidad, atribución e histórico; Tipo extensible sin código por futura opción compatible. |

Revisión global cerrada, sin cuestiones esenciales abiertas de este objetivo.

## 10. Cambio vigente de actor y dependencias

**2026-11-19 — Versión 1.1, En revisión.** Actor, disparador, flujo solicitado, descripción y Association de §7 adaptados a Gestor. Se conservan objetivo, identidad, controles, resultados y límites del hecho. No se sustituye globalmente el Actor Usuario compartido en Visual Paradigm.

La decisión del responsable prevalece sobre la atribución previa a Usuario en las fuentes citadas. Pendiente armonizar PRC-014 y las referencias RF/RN afectadas, así como DA y DS indicados en la guía de ajuste. La revisión histórica no se reescribe como si hubiera comprobado esta decisión. Se reconoce la base de automatización ya modelada en DC-026 y PRC-014; su presencia documental no acredita ejecución técnica implantada.

Aplicación y dependencias (referencia de trabajo: `../../implementacion/visual-paradigm/diagramas-casos-uso/Ajuste-Actores-Comunicaciones.md`).
