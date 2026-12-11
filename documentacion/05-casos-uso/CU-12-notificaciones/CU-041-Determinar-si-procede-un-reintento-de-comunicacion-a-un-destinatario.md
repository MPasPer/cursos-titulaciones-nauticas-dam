# CU-041 — Determinar si procede un reintento de comunicación a un destinatario

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-041 — Determinar si procede un reintento de comunicación a un destinatario |
| **Identificador** | CU-041 |
| **Versión** | 1.1 |
| **Estado** | En revisión |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-09 |
| **Última revisión** | 2026-11-19 |
| **Descripción** | Permite al Gestor autorizado evaluar la procedencia de un reintento para una comunicación individual y conservar la determinación, sus fundamentos y límites, sin realizar otro intento ni convertir incertidumbre en fallo confirmado. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · PRC-014 · RF-000 · DOM-002 · DOM-003 · CU-035 · CU-036 · CU-037 · CU-038 · CU-039 · CU-040 · CU-041 · DA-040 |
| **Dependencias** | PRC-014 §§7.6/8.28–8.30/9.29–9.32 · RF-NOT-003/004/005 · RN-NOT-003/005/006/009/010/011 · DOM-003 §§10.10–10.12 · RN-SEG-001 · RN-AUD-001/002/003 |
| **Palabras clave** | reintento, procedencia, fallo, destinatario, condiciones, límites, histórico, Tipo |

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

Determinar si un nuevo intento resulta necesario o permitido después de un fallo de comunicación individual, considerando antecedentes y reglas actuales. La evaluación ofrece una determinación fundamentada o límites explícitos para orientar una actuación posterior; no realiza esa actuación.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-12-notificaciones |
| Actor principal | Gestor con autorización efectiva para evaluar el reintento en el ámbito correspondiente |
| Actores secundarios | Ninguno obligatorio confirmado |
| Resultados | Determinación y alcance conservados: procede, no procede o no determinable; límites esenciales de conservación; evaluación impedida por autorización o contexto |

El actor vigente para este objetivo es Gestor, por decisión expresa del responsable de 19 de noviembre de 2026. Las referencias anteriores que atribuían la actuación a Gestor conservan valor de antecedente; no justifican el actor actual.

## 2. Alcance y fronteras

El Gestor delimita las comunicaciones y actúa bajo autorización efectiva en el ámbito de la Empresa. Usuario identifica el acceso y no sustituye el papel funcional de Gestor en este objetivo. El mantenimiento de preferencias y el acceso al registro de Persona de esta actuación corresponden al Gestor; no se habilita autoservicio por ser titular o destinatario. Las actuaciones automáticas del Sistema se sujetan a las indicaciones del Gestor y a Configuracion vigente; no autorizan ampliar destinatarios, contenido, canales o alcance por iniciativa propia. El Sistema no es Actor externo de sí mismo. El recorrido solicitado por el Gestor coexiste con la automatización ya prevista mediante PlantillaNotificacion, Recordatorio y condiciones funcionales. El Gestor puede dejar indicaciones para avisar o recordar Fechas, lugares y circunstancias de cursos, prácticas y exámenes; el Sistema genera, programa o realiza la comunicación cuando se cumplen las condiciones aplicables, sin exigir una nueva intervención manual para cada aviso autorizado. La plantilla aporta contenido reutilizable; Recordatorio y las reglas aportan condiciones de activación o planificación, y Notificacion conserva la comunicación concreta. Se debe comprobar la cobertura y coherencia de estos recorridos existentes, no crear de nuevo la funcionalidad automática.

Incluye identificar Notificacion, contexto individual y ámbito, comprobar autorización, recuperar antecedentes y reglas actuales, valorar información sobre el intento anterior, necesidad, permiso y condiciones de detención, determinar procedencia o sus límites, conservar fundamentos/alcance e histórico exigibles e informar al Gestor.

Cada NotificacionDestinatario pertenece a una Notificacion y un único destinatario; preparación general con cero destinatarios no acredita contexto suficiente para evaluar este reintento individual. Usuario como identidad de acceso, Gestor como papel funcional, Persona y destinatario permanecen diferenciados. La evaluación no modifica destinatarios, contactos, preferencias o Configuracion ni crea un intento por la mera solicitud.

**Información del hecho anterior:** conservar diferencia entre fallo sustentado, causa desconocida, realización incierta, entrega y ausencia de datos. Un fallo puede estar suficientemente acreditado aunque su causa exacta no sea conocida, si las reglas permiten decidir sin ella. La falta de respuesta o de datos de CU-040 no se transforma en fallo confirmado ni autoriza repetir una actuación que pudo ocurrir. Si falta información esencial para determinar, expresar indeterminación; si se conoce suficientemente que no existe el fallo requerido o concurre una causa de detención, concluir no procedencia según reglas. No inferir entrega por ausencia de error.

**Reglas y condiciones actuales:** PRC-014 permite considerar causa del fallo, obligatoriedad, número de intentos, Fecha límite, Configuracion y alternativas de canal/destino. No se inventa número universal, espera fija o política de repetición ilimitada. Distinguir necesidad, permiso y posibilidad técnica; obligatoriedad de comunicar no elimina restricciones. Un resultado procedente requiere fundamentos suficientes y condiciones aplicables interpretables, no solamente un fallo anterior.

Valorar condiciones de detención pertinentes: entrega correctamente acreditada, confirmación, Fecha límite, máximo de intentos aplicable, cancelación vigente, ausencia de canales válidos, desaparición de necesidad u otra regla. No se universaliza cada causa para todos los canales o comunicaciones. La evaluación también puede confirmar no procedencia sin cambiar automáticamente el Resultado final individual o estado general de Notificacion.

Las alternativas admitidas pueden mantener canal/destino o cambiarlos cuando las reglas lo permitan. RF-NOT-003/RN-NOT-003/010 y DOM-003 §§10.11–10.12 exigen disponibilidad técnica, reglas, preferencias aplicables, Configuracion efectiva, restricciones, obligaciones y contacto válido. Fallo previo no habilita canal excluido. Distinguir canal sugerido, previsto y efectivo; no declarar usado un canal o destino evaluado. No se exige un único canal efectivo de ejecución asignado para esta evaluación cuando todavía existan varias alternativas admisibles; expresar su alcance y las condiciones pendientes de concretar antes de ejecutar. Si una condición es indispensable para decidir procedencia, resolverla o declarar límites, sin asegurar procedencia completa desde una alternativa no contrastada.

Comprobar contexto vigente y efectos esenciales del origen cuando correspondan. Cambios de origen no cancelan o actualizan todas las comunicaciones automáticamente. Revisión esencial pendiente puede impedir determinación completa o aportar una causa de no procedencia suficientemente sustentada; no se invoca automáticamente otro CU para suplir antecedentes. La evaluación no equivale a actualizar contenido, reprogramar, cancelar o generar otra Notificacion.

**Determinación conservada:** registrar información de evaluación necesaria para interpretar motivos, antecedentes, reglas/condiciones pertinentes y límites, dentro de información e histórico funcional propios del contexto individual y trazabilidad exigible. No se presupone clase Dictamen, Reintento o Resultado independiente ni una entidad nueva obligatoria. Se aplica la conservación de RF-NOT-005/RN-NOT-005/009 y RN-AUD como soporte contextual; no se afirma que estos enunciados prescriban por sí solos un procedimiento completo de evaluación.

La procedencia no es intento, entrega, aprobación irrevocable o permiso permanente. La no procedencia no borra hechos ni significa que nunca pueda reevaluarse ante contexto distinto. La indeterminación correctamente conservada puede constituir evaluación informativa completa respecto de lo conocido, pero no autorización de repetición. Una evaluación fallida o parcialmente conservada no se comunica como conservación completa ni permite borrar antecedentes válidos. Un fallo de comunicación anterior es distinto del fallo de esta evaluación o de su conservación.

Cada contexto individual conserva un estado vigente mediante Tipo y un resultado opcional cuando corresponda. La determinación de reintento no se impone como ese estado o Resultado final. Estado general, individual, decisión y hechos siguen diferenciados. Conservar histórico y Fechas funcionales pertinentes; marca técnica no sustituye necesariamente Fecha/Tipo. Cambios posteriores de plantilla, contactos, preferencias, reglas o Configuracion no reescriben los intentos anteriores.

Tipo mantiene apartados semánticos diferenciados y hojas admisibles para canales, estados, resultados y significados de Fecha, ampliables sin código por opción compatible. No se añade hoja o rama obligatoria para toda evaluación por crear este CU. Nueva hoja de canal no incorpora soporte técnico automáticamente.

Quedan fuera realizar/programar el nuevo intento, alterar comunicación pendiente, consultar todas las comunicaciones y esperar hechos posteriores de entrega/lectura/confirmación. CU-040 conserva actuación individual e información; el reintento posterior debe respetar su tratamiento específico y revisar autorización/condiciones vigentes aunque exista evaluación previa. No se prescribe include/extend obligatorio, bucle de repetición, proveedor universal, Timer, cola, bloqueo o rollback.

## 3. Disparador y precondiciones

**Disparador:** Gestor solicita evaluar la procedencia de repetir una comunicación individual a partir de antecedentes identificables.

Referencia inicial y contexto de acceso permiten identificar ámbito y destinatario. Autorización, suficiencia de antecedentes, evidencia del fallo y reglas actuales se comprueban en el flujo, sin presumirse por solicitar. No se exige evaluación previa materializada ni ejecución de CU-040 desde esta solicitud.

## 4. Flujo principal

1. Gestor solicita evaluación de un posible reintento individual.
2. Sistema identifica comunicación, contexto individual y ámbito y comprueba autorización específica.
3. Sistema recupera antecedentes, información del intento anterior y reglas/condiciones vigentes y comprueba contexto suficiente.
4. Sistema valora hechos conocidos del fallo, límites de conocimiento y condiciones relevantes para decidir.
5. Sistema determina si la información permite evaluar procedencia suficientemente.
6. Si permite determinar, Sistema valora necesidad, permiso, alternativas admisibles y causas de detención y determina procedencia o no procedencia.
7. Sistema precisa los fundamentos y condiciones del resultado procedente o el motivo de no procedencia; si no permite determinar, precisa indeterminación y límites.
8. Sistema conserva determinación, fundamentos, condiciones pertinentes y alcance, con antecedentes e histórico/trazabilidad exigibles.
9. Sistema comprueba suficiencia de conservación y comunica determinación/alcance conservados o sus límites esenciales.

## 5. Alternativas y límites

| Situación | Tratamiento |
| --- | --- |
| Sin autorización | Impedir evaluación y comunicar dentro del alcance permitido; sin revelar datos no autorizados |
| Contexto individual inexistente o imposible de identificar suficientemente | Conservar motivo de impedimento dentro del alcance permitido; no inventar destinatario o fallo |
| Información esencial insuficiente para decidir | Conservar indeterminación y límites, sin declarar procedencia o no procedencia injustificadas |
| Fallo suficientemente conocido pero causa exacta desconocida | Valorar si las reglas permiten decidir; la causa desconocida no bloquea siempre ni autoriza siempre |
| Hechos/reglas sustentan procedencia | Conservar fundamentos y condiciones; no realizar ni programar nuevo intento |
| Ausencia conocida del fallo requerido o condición de detención suficientemente acreditada | Conservar no procedencia y su fundamento, sin fabricar entrega o Resultado final |
| Solo existen canales excluidos o destinos no válidos | No habilitar excepciones por el fallo anterior; resolver no procedencia o límites según información y reglas |
| Revisión esencial pendiente o condiciones actuales incompletas | No acreditar procedencia plena; distinguir indeterminación de una causa conocida de no procedencia |
| Conservación esencial fallida, parcial o indeterminada | Comunicar límites reales; no borrar información válida ni ejecutar el intento para completar la evaluación |

Una incidencia posterior al informar no elimina evaluación válidamente conservada. La evaluación no promete ejecución exactamente una vez ni fija política técnica de concurrencia. Una solicitud posterior puede reevaluar información vigente sin reescribir los fundamentos históricos de esta determinación.

## 6. Postcondiciones e histórico

**Determinación y alcance conservados:** procedencia, no procedencia o indeterminación quedan fundamentados dentro del alcance conocido. No se ha realizado ni programado otro intento y no se acredita entrega. Conservar indeterminación no convierte hechos inciertos en fallo confirmado.

**Límites esenciales de conservación:** no se acredita conservación completa; se comunica alcance real o incierto sin borrar antecedentes válidos o provocar repetición.

**Evaluación impedida:** autorización o contexto insuficientes impiden valorar, con motivo y trazabilidad exigibles dentro del alcance permitido; no se crea una decisión ficticia de procedencia.

Histórico individual y Fechas pertinentes permiten distinguir esta evaluación de intentos y evaluaciones anteriores, sin nueva entidad obligatoria. La ejecución posterior revalida sus condiciones y autorización y mantiene identidad de un nuevo intento separado de los anteriores. Estado y resultado individuales/general mantienen sus reglas propias.

## 7. Fuentes y representación UML

| Fuente | Aportación |
| --- | --- |
| PRC-014 §§8.28/9.29 | Evaluación de reintento después de fallo |
| PRC-014 §§8.29/9.30–9.32 | Alternativas admisibles y detención según reglas |
| Decisión del responsable, 2026-11-19 | Gestor inicia esta actuación; PRC-014 §7.6 requiere armonización del actor |
| RF-NOT-003; RN-NOT-003/010; DOM-003 §§10.11–10.12 | Condiciones de canales/destinos, preferencias y límites |
| RF-NOT-005; RN-NOT-005/009; DOM-003 §10.11 | Información, resultados e histórico individuales sin sobrescritura |
| RF-NOT-004; RN-NOT-006; CU-037 | Dependencias del origen y evaluación de efectos sin aplicación automática |
| RN-NOT-011; DOM-003 §10.10 | Separación de estado general y situación individual |
| RN-SEG-001; RN-AUD-001/002/003 | Autorización específica, histórico y trazabilidad exigibles |
| CU-035/036/038/039/040 | Fronteras con generación, programación, actualización, cancelación y realización |

DA-040 justificado por controles iniciales, información suficiente para decidir, procedencia/no procedencia/indeterminación y suficiencia de conservación. DS evaluado conforme a DS-000 §§5/6.1: en este alcance solo se solicita, evalúa y conserva información; no hay ejecución del canal ni otra colaboración temporal confirmada que aporte claridad suficiente sobre el DA. Las posibles responsabilidades internas de recuperación/valoración/conservación no justifican descomponerlas por sí solas en lifelines. No se crea ni reserva DS; reevaluar cuando ejecución posterior o diseño justifiquen interacción adicional. DS-017 conserva su alcance propio. UCD diferido a futura vista temática útil.

**Nombre UML:** Determinar si procede un reintento de comunicación a un destinatario.

**Documentation exacta del Use Case:**

> Permite al Gestor autorizado evaluar la procedencia de un reintento para una comunicación individual y conservar la determinación, sus fundamentos y límites, sin realizar otro intento ni convertir incertidumbre en fallo confirmado.

**Association Gestor → Determinar si procede un reintento de comunicación a un destinatario — Documentation exacta:**

> Gestor solicita y recibe una determinación sobre un posible reintento bajo autorización específica, sin que la evaluación implique ejecución, entrega o permiso permanente para una actuación posterior.

## 8. Aceptación y estado

**Estado vigente:** En revisión por cambio funcional de actor. Las verificaciones y cierres fechados anteriores que se conservan a continuación corresponden a la versión previa; no acreditan la adaptación actual de DA/DS o del XMI.


**Primera consolidación 2026-10-09:** CU-041, DA-040 y guía DA 1.0 Consolidados tras fase persistida En revisión, revisión formal/global y contraste material cerrado. CU: 48 criterios, 45 conformes y tres no aplicables. DA: 43 criterios, 39 conformes y cuatro no aplicables. Imagen/fav(7).xmi confirma 23 nodos, dos particiones y 27 flujos sin diferencias. Sin cambios necesarios en Visual Paradigm. Guía CU 0.1 En elaboración con revisión documental completada y materialización futura pendiente. DS evaluado sin nuevo identificador.

Contraste material cerrado 2026-10-09 mediante imagen DA-040 — Determinar si procede un reintento de comunicación a un destinatario.jpg y fav(7).xmi: 23 nodos, dos particiones, 27 Control Flows, cinco Decision Nodes, dos Merge Nodes y diez guardas. Nombres, tipos, Documentation de diagrama, particiones y nodos, pertenencias y extremos conformes, sin diferencias. Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. Imagen legible: impedimentos previos confluyen a su Merge y procedencia, no procedencia e indeterminación al otro antes de conservar; tres comunicaciones finales alcanzan Fin. Imagen y XMI complementarios, sin sustituir estructura por apariencia. Sin cambios necesarios en Visual Paradigm.

## 9. Revisión formal, global y primera consolidación

**Registro histórico:** se conserva la revisión de su fecha. Las atribuciones a Usuario y los cierres materiales de esa revisión no sustituyen el criterio vigente de Gestor ni acreditan su propagación.


Revisión formal y global completada 2026-10-09 conforme a CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §14.4, NOM-002 y NOM-004. La fase 0.1 En revisión quedó persistida antes de esta consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuente/DA/guías, referencias, enlaces y rutas relativas, dependencias, terminología, pendientes, estado, versión, fecha y trazabilidad. Las evidencias individuales se conservan sin sustituirlas por un resumen.

PRC-014 §§8.28/9.29 sustenta evaluación después de fallo; §§8.29/9.30–9.32 aporta alternativas y causas de detención. Usuario como iniciador se deriva del papel de actuaciones autorizadas en §7.6, sin atribuir una solicitud literal de interfaz o exclusividad de Gestor/Administrador. RF-NOT-003/RN-NOT-003/010 y DOM-003 §§10.11–10.12 respaldan condiciones y límites de canales/destinos, preferencias, restricciones y Configuracion. RF-NOT-005/RN-NOT-005/009 aporta información e histórico individuales, sin atribuirle un procedimiento completo de evaluación autónoma.

La evaluación no realiza/programa otro intento ni equivale a autorización permanente. Hechos suficientemente conocidos pueden sustentar procedencia o no procedencia; información esencial insuficiente permite indeterminación sin fabricar fallo confirmado. Causa exacta desconocida no bloquea siempre si las reglas permiten decidir. Contexto no identificable impide evaluar, distinto de contexto identificable con límites de conocimiento. Indeterminación suficientemente conservada constituye información completa sobre lo conocido sin permiso de repetición.

Necesidad, permiso y capacidad técnica se distinguen. No se impone número universal de intentos, espera fija, cambio obligatorio de canal o uso de canal excluido. Las causas de detención se aplican conforme a reglas y hechos pertinentes, sin universalizar entrega, confirmación, Fecha límite, máximo, cancelación o inexistencia de canal. Alternativas evaluadas no son canales/destinos utilizados y no exigen asignar un único canal efectivo de ejecución si todavía existen varias posibilidades válidas; condiciones esenciales para decidir deben resolverse o limitar la determinación.

RF-NOT-004/RN-NOT-006 conserva dependencias del origen sin modificación automática de comunicaciones. CU-035/036/037/038/039/040 mantienen fronteras; evaluación previa no crea include/extend obligatorio ni evita revalidación de condiciones y autorización antes de actuación posterior. No se crea clase Dictamen, Reintento o Resultado ni entidad nueva obligatoria. Estado y resultado individuales/general y decisión permanecen diferenciados conforme a DOM-003 §§10.10–10.11 y RN-NOT-011. No se fabrica Resultado final de recorrido pendiente.

RN-SEG-001 y RN-AUD-001/002/003 conserva autorización específica, histórico funcional y trazabilidad. Conservación fallida, parcial o indeterminada no se presenta como completa, borra antecedentes ni provoca ejecución. Cambios posteriores de contactos, plantilla, preferencias, reglas o Configuracion no reinterpretan hechos históricos. Tipo mantiene apartados semánticos y hojas admisibles diferenciados, extensibles sin código por opción compatible; nueva hoja de canal no implementa soporte técnico. Fechas funcionales conservan sus significados propios y no se sustituyen necesariamente por marca técnica.

DS evaluado conforme a DS-000 §§5/6.1: no hay ejecución del canal o colaboración temporal adicional confirmada que aporte claridad suficiente sobre el DA. Recuperación, valoración y conservación internas no justifican por sí solas lifelines. No se reserva identificador DS; reevaluar cuando ejecución posterior o diseño aporte interacción adicional. DS-017 y cierres previos mantienen alcance y estado.

RF-000 (0.9 En revisión), DOM-002 (0.9 En revisión) y DOM-003 (1.3 Consolidado) conservan sus estados; este cierre no los consolida ni reabre. No quedan pendientes esenciales del objetivo delimitado. Ejecución de reintento y hechos posteriores mantienen cobertura por delimitar; no se declara cerrado todo PRC-014 o toda comunicación. Guía CU conserva únicamente materialización/contraste en futura vista temática. No se inicia agrupamiento UCD, clases, datos o implementación.

Contraste material cerrado 2026-10-09 mediante imagen DA-040 — Determinar si procede un reintento de comunicación a un destinatario.jpg y fav(7).xmi: 23 nodos, dos particiones, 27 Control Flows, cinco Decision Nodes, dos Merge Nodes y diez guardas. Nombres, tipos, Documentation de diagrama, particiones y nodos, pertenencias y extremos conformes, sin diferencias. Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. Imagen legible: impedimentos previos confluyen a su Merge y procedencia, no procedencia e indeterminación al otro antes de conservar; tres comunicaciones finales alcanzan Fin. Imagen y XMI complementarios, sin sustituir estructura por apariencia. Sin cambios necesarios en Visual Paradigm.

La revisión conserva comportamiento, Actor y Documentation; solo incorpora evidencias, cierre y estados coordinados.
Evaluados **48 criterios de CU-000 §25: 45 conformes y tres no aplicables** (27, 28 y 43).

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: determinar procedencia del reintento y conservar fundamentos y límites, sin ejecutarlo. |
| 2 | existe un actor externo justificable; | Conforme | Usuario derivado del papel de actuaciones autorizadas en PRC-014 §7.6; derivación expresamente declarada. |
| 3 | el actor principal está correctamente identificado; | Conforme | Usuario bajo autorización específica; sin exclusividad de Gestor o Administrador. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | Sin secundarios obligatorios; destinatario y proveedor no intervienen directamente en esta evaluación. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Reglas, canales y conservación no se convierten en Actores. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §§1–3 distinguen Usuario, Persona, destinatario y autorización. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §2 diferencia evaluación de realización CU-040 y generación/programación/actualización/cancelación. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | Objetivo de decisión útil para actuación posterior; no CU por cada causa, canal o campo. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | No absorbe todo ciclo de comunicación, ejecución de reintento o hechos posteriores. |
| 10 | el alcance está suficientemente delimitado; | Conforme | §2 distingue procedencia, no procedencia, indeterminación y límites de conservación. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: solicitud explícita de evaluación individual, sin atribución literal ficticia al proceso. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | Referencia inicial y acceso; autorización, contexto y evidencia se comprueban en el flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4: identificar, recuperar, valorar, determinar, precisar, conservar y comunicar alcance. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5 conserva indeterminación cuando falta información y no procedencia cuando hay motivo sustentado. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5 diferencia impedimento, fallo previo de comunicación y límites de conservación de evaluación. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6 separa determinación conservada, conservación limitada y evaluación impedida. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | Procedencia no implica ejecución; indeterminación no implica fallo confirmado o permiso de repetir. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7 remite a RN-NOT, RN-SEG y RN-AUD responsables. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-NOT-003/005 aportan condiciones e histórico; RF-NOT-004 aporta dependencias del origen. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | PRC-014 §§8.28/9.29 sustenta evaluación autónoma sin copiar proceso completo. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | NotificacionDestinatario, Tipo, Fecha y estados/resultados conservan significado canónico. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | Auditoria complementa histórico funcional; no borra antecedentes por fallo de registro. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | Comunica determinación al Usuario y no realiza comunicación al destinatario. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | Inventario §§26.69–26.70 y PRC-014 justifican selección. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | §7 identifica aportaciones sin duplicar íntegramente las fuentes. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | CU previos conservan fronteras sin include/extend obligatorio. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | Sin include definido; no relación que justificar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | Sin extend definido; no relación que justificar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | Evaluación previa a realización no crea por sí sola relación UML obligatoria. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | Association Usuario–Use Case justificada; sin conexiones decorativas. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | Sin proveedor, Timer, cola, framework, bloqueo o rollback impuesto. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | No utiliza documentación histórica como autoridad de este recorrido. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | No incorpora identificadores o Actores históricos automáticamente. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | Fuente activa comprensible por sí misma y mediante referencias vigentes. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | UCD evaluado y diferido a futura vista temática útil. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-040 justificado por controles, suficiencia de evidencia y tres determinaciones. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | DS evaluado conforme a DS-000 §§5/6.1, sin colaboración temporal adicional confirmada. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | No crea DS por correspondencia numérica; DA aporta claridad al objetivo. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | No crea clases Dictamen, Reintento o Resultado independiente ni entidad nueva obligatoria. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía exige reutilizar Usuario del paquete Actores; materialización CU futura. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía exige crear o reutilizar mismo Use Case en futuras vistas. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | Documentation funcional coincide entre fuente y guía; DA material contrastado sin diferencias. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera revisión; no modificación de un CU ya consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índices coordinados con Consolidado 1.0 y materialización CU futura. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | Fase En revisión persistida antes de evaluación global y primera consolidación. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | Términos y descripciones legibles; Tipo con apartados diferenciados. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | No quedan cuestiones esenciales abiertas en evaluación delimitada; ejecución posterior fuera de alcance. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Histórico y contexto preservados; Tipo extensible sin código por cada opción compatible. |

Revisión global cerrada, sin cuestiones esenciales abiertas de este objetivo.

## 10. Cambio vigente de actor y dependencias

**2026-11-19 — Versión 1.1, En revisión.** Actor, disparador, flujo solicitado, descripción y Association de §7 adaptados a Gestor. Se conservan objetivo, identidad, controles, resultados y límites del hecho. No se sustituye globalmente el Actor Usuario compartido en Visual Paradigm.

La decisión del responsable prevalece sobre la atribución previa a Usuario en las fuentes citadas. Pendiente armonizar PRC-014 y las referencias RF/RN afectadas, así como DA y DS indicados en la guía de ajuste. La revisión histórica no se reescribe como si hubiera comprobado esta decisión. Se reconoce la base de automatización ya modelada en DC-026 y PRC-014; su presencia documental no acredita ejecución técnica implantada.

Aplicación y dependencias (referencia de trabajo: `../../implementacion/visual-paradigm/diagramas-casos-uso/Ajuste-Actores-Comunicaciones.md`).
