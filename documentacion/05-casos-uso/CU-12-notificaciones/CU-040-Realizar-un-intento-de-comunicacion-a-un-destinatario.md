# CU-040 — Realizar un intento de comunicación a un destinatario

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-040 — Realizar un intento de comunicación a un destinatario |
| **Identificador** | CU-040 |
| **Versión** | 1.2 |
| **Estado** | En revisión |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-08 |
| **Última revisión** | 2026-11-19 |
| **Descripción** | Permite al Gestor autorizado realizar una actuación individual de comunicación sobre una Notificacion y conservar la información conocida o incierta del intento, diferenciando impedimento previo, hechos realizados y límites de conservación sin inferir entrega o reintento. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · PRC-014 · RF-000 · DOM-002 · DOM-003 · CU-035 · CU-036 · CU-037 · CU-038 · CU-039 · CU-040 · CU-041 · CU-042 · DA-039 · DS-017 |
| **Dependencias** | PRC-014 §§7.6/8.23–8.30/9.24–9.32 · RF-NOT-003/004/005 · RN-NOT-003/005/006/009/010/011 · DOM-003 §§10.10–10.12 · RN-SEG-001 · RN-AUD-001/002/003 |
| **Palabras clave** | intento, comunicación, destinatario, canal efectivo, destino, histórico, incertidumbre, Tipo |

---

## Índice

- [12. Cambio vigente de actor y dependencias](#12-cambio-vigente-de-actor-y-dependencias)

- [1. Objetivo y selección](#1-objetivo-y-selección)
- [2. Alcance y fronteras](#2-alcance-y-fronteras)
- [3. Disparador y precondiciones](#3-disparador-y-precondiciones)
- [4. Flujo principal](#4-flujo-principal)
- [5. Alternativas e impedimentos](#5-alternativas-e-impedimentos)
- [6. Postcondiciones e histórico](#6-postcondiciones-e-histórico)
- [7. Fuentes y representación UML](#7-fuentes-y-representación-uml)
- [8. Aceptación y estado](#8-aceptación-y-estado)
- [9. Revisión formal de la unidad](#9-revisión-formal-de-la-unidad)

- [10. Revisión global y primera consolidación](#10-revisión-global-y-primera-consolidación)
- [11. Precisión compatible del reintento solicitado](#11-precisión-compatible-del-reintento-solicitado)

---

## 1. Objetivo y selección

Realizar una actuación individual mediante canal y destino admisibles y conservar la información del intento realmente disponible. La solicitud termina con alcance interpretable; no garantiza completar todo el ciclo de comunicación.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-12-notificaciones |
| Actor principal | Gestor con autorización efectiva para ejecutar la actuación en el ámbito correspondiente |
| Actores secundarios | Ninguno obligatorio confirmado; no se impone proveedor externo o intervención directa del destinatario |
| Resultados | Información del intento conservada con alcance conocido o incierto; actuación con límites esenciales de conservación; impedimento previo sin intento realizado |

El actor vigente para este objetivo es Gestor, por decisión expresa del responsable de 19 de noviembre de 2026. Las referencias anteriores que atribuían la actuación a Gestor conservan valor de antecedente; no justifican el actor actual.

## 2. Alcance y fronteras

El Gestor delimita las comunicaciones y actúa bajo autorización efectiva en el ámbito de la Empresa. Usuario identifica el acceso y no sustituye el papel funcional de Gestor en este objetivo. El mantenimiento de preferencias y el acceso al registro de Persona de esta actuación corresponden al Gestor; no se habilita autoservicio por ser titular o destinatario. Las actuaciones automáticas del Sistema se sujetan a las indicaciones del Gestor y a Configuracion vigente; no autorizan ampliar destinatarios, contenido, canales o alcance por iniciativa propia. El Sistema no es Actor externo de sí mismo. El recorrido solicitado por el Gestor coexiste con la automatización ya prevista mediante PlantillaNotificacion, Recordatorio y condiciones funcionales. El Gestor puede dejar indicaciones para avisar o recordar Fechas, lugares y circunstancias de cursos, prácticas y exámenes; el Sistema genera, programa o realiza la comunicación cuando se cumplen las condiciones aplicables, sin exigir una nueva intervención manual para cada aviso autorizado. La plantilla aporta contenido reutilizable; Recordatorio y las reglas aportan condiciones de activación o planificación, y Notificacion conserva la comunicación concreta. Se debe comprobar la cobertura y coherencia de estos recorridos existentes, no crear de nuevo la funcionalidad automática.

Incluye identificar Notificacion, NotificacionDestinatario y ámbito, comprobar autorización, recuperar antecedentes, resolver canal efectivo/destino y demás condiciones, validar admisibilidad actual, realizar una actuación individual, obtener información disponible, interpretar hechos conocidos o incertidumbre, conservar contexto individual e histórico/trazabilidad exigibles e informar alcance al Gestor.

La Notificacion existe y debe disponer del contexto individual correspondiente antes de realizar la comunicación. Cada NotificacionDestinatario pertenece a una Notificacion y un único destinatario; no se crea destinatario ficticio desde una referencia insuficiente. Preparación general con cero destinatarios admitida por DOM-003 no acredita condición suficiente para este intento individual. Usuario como identidad de acceso, Gestor como papel funcional, Persona y destinatario no son equivalentes. Identidad y autorización son específicas; el actor iniciador de esta actuación solicitada es Gestor.

**Condiciones:** antes de realizar debe existir destinatario válido, canal efectivo, destino concreto, contenido y demás condiciones obligatorias, incluido momento temporal cuando corresponda. RF-NOT-003/RN-NOT-003 exigen Configuracion efectiva, particularización personal aplicable y valores supletorios cuando falte, disponibilidad técnica, datos de contacto, restricciones y obligaciones superiores. Sugerido, previsto y efectivo permanecen diferenciados. Contacto existente no autoriza usarlo; falta de canal permitido no autoriza canal excluido. Esta resolución no mantiene preferencias, contactos, plantilla o perfiles de Empresa ni altera comunicaciones anteriores.

El alcance debe continuar admisible y estar disponible para la actuación. Condición temporal no cumplida, cancelación vigente, necesidad desaparecida o revisión esencial del origen sin resolver impide ejecución; no se invocan automáticamente CU-036/037/038/039 ni se inventa dictamen previo materializado obligatorio. Una mera reprogramación del origen no modifica todas sus comunicaciones. Comprobar situación vigente hasta realizar; si cambia una condición esencial, no ejecutar sobre información obsoleta ni prescribir mecanismo de bloqueo.

**Un intento por solicitud:** se representa una actuación individual, tanto inicial como reintento solicitado admisible, sin bucle de repeticiones dentro de esta solicitud.

**Particularización del reintento solicitado:** si la actuación solicitada corresponde a repetir después de un fallo suficientemente conocido, recuperar los antecedentes necesarios y verificar necesidad y permiso actuales conforme a PRC-014 §§8.28–8.30/9.29–9.32. Una determinación conservada mediante CU-041 puede aportar fundamento, pero no sustituye esta comprobación ni constituye autorización permanente, objeto Dictamen obligatorio o llamada include automática. Si sus fundamentos siguen vigentes, pueden utilizarse sin imponer otra solicitud separada de evaluación; si cambiaron o no bastan, resolverlos antes de realizar o comunicar impedimento. No basta etiquetar como primer intento una repetición para eludir reglas. Incertidumbre de realización previa no equivale a fallo confirmado ni habilita repetir por sí sola.

Valorar causa conocida cuando sea relevante, obligatoriedad, número de intentos, Fecha límite, alternativas, Configuracion y demás reglas aplicables; comprobar causas de detención antes de realizar. Entrega, confirmación, máximo, cancelación, inexistencia de canal válido o desaparición de necesidad sólo detienen cuando las reglas pertinentes lo establezcan. No se inventa número universal, espera fija, cambio obligatorio de canal o requisito de causa exacta siempre conocida. Información esencial insuficiente para acreditar admisibilidad impide ejecutar; una valoración indeterminada no se convierte en permiso.

Resolver nuevamente canal efectivo y destino. Podrá utilizar el mismo canal y destino u otra combinación permitida, según reglas; fallo previo no habilita canal excluido ni contacto inválido. Una alternativa evaluada no acredita que haya sido utilizada. Cada reintento ejecutado constituye una actuación nueva diferenciada de las anteriores y conserva información propia de Fecha, canal, destino, error y Resultado cuando corresponda y conste, sin borrar antecedentes, reiniciar ficticiamente contadores o crear nueva Notificacion/NotificacionDestinatario sólo por repetir. Estado vigente no sustituye histórico. Resultado de intento no se convierte automáticamente en Resultado final individual o general.

Esta solicitud realiza como máximo una nueva actuación individual y finaliza con su alcance informativo o impedimento. No itera hasta entregar, programa otro intento, fuerza devolución de evidencia futura o repite por fallo de conservación. Posterior conocimiento del mismo hecho corresponde a CU-042; no constituye nuevo intento. La evaluación independiente de CU-041 conserva su objetivo propio. La coordinación, programación o ejecución automática de una serie futura requiere alcance y participantes propios antes de declarar cobertura.

**Conocimiento del hecho:** información recibida puede acreditar envío, rechazo, error, entrega u otra situación, o no bastar para determinar qué ocurrió. Conservar solo hechos sustentados y sus límites. Inicio, ausencia de error conocido y respuesta de la responsabilidad ejecutora no implican entrega. Si hay evidencia suficiente de entrega inmediata, conservarla diferenciada del envío; lectura y confirmación requieren evidencia propia. No se espera indefinidamente por respuestas posteriores ni se simula un evento futuro para completar la interacción.

La falta de información tras invocar realización es distinta de impedimento previo: el intento pudo producirse. No registrar ficticiamente que no hubo actuación ni ejecutar otra por completar datos. Conservación de incertidumbre puede ser un resultado informativo completo respecto de lo que se sabe, pero no acredita realización o entrega. Una comunicación fallida efectivamente realizada puede tener información correctamente conservada; no se confunde fallo del canal con fallo de registro o de solicitud.

**Contexto e histórico:** cada contexto individual mantiene exactamente un estado vigente mediante Tipo; canal efectivo y resultado son opcionales conforme al conocimiento y reglas, si existen clasificados en sus apartados propios. Antes de realizar el canal debe estar resuelto; posterior incertidumbre no borra esa selección ni hechos conocidos. Resultado de un intento no equivale necesariamente a resultado final individual o general. Mantener diferencias entre estados, hechos y resultados e histórico de intentos/destinos/canales/errores previos; no sobrescribirlos por nuevo dato vigente.

Conservar canal y destino realmente utilizados cuando sean conocidos y relevantes, distintos de propuesta o selección cuando difieran; no afirmar uso efectivo si no consta. Fecha funcional del intento y demás momentos pertinentes se clasifican mediante Fecha/Tipo cuando corresponda; marca técnica no los sustituye necesariamente. Contenido y condiciones históricas permanecen interpretables frente a cambios posteriores de plantilla, contactos, preferencias, Tipo, reglas o Configuracion. Auditoria complementa histórico funcional.

No se exige inventar un Resultado final de destinatario cuando el recorrido continúa pendiente. El estado general de Notificacion debe permanecer coherente con información individual conforme a reglas; no se impone cambio general igual al de este destinatario ni un algoritmo agregado. Un fallo individual no equivale a fallo total. Recepción posterior de información de este hecho no produce otro intento; su tratamiento y objetivos independientes se delimitarán cuando proceda.

Tipo ofrece apartados y hojas admisibles diferenciados para clasificación, canales, estados, resultados y significados de Fecha; ampliables sin código por cada opción futura compatible. Añadir hoja de canal no implementa automáticamente capacidad técnica nueva: disponibilidad y soporte son comprobaciones separadas.

Quedan fuera generación, programación, actualización, cancelación, evaluación autónoma de procedencia de reintento (CU-041), coordinación/programación automática de una serie de reintentos y espera de entrega/lectura/confirmación posteriores. La ejecución de un reintento solicitado admisible particulariza este mismo intento individual. No se prescribe proveedor, protocolo, cola, Timer, transacción o rollback. Una integración externa concreta no es participante obligatorio universal.

## 3. Disparador y precondiciones

**Disparador:** Gestor solicita realizar una actuación individual para una Notificacion y destinatario identificables.

Contexto de acceso y referencia inicial permiten identificar. Autorización, suficiencia y condiciones del intento se comprueban durante el flujo, sin presumirse por solicitar. No se exige canal efectivo resuelto antes de iniciar resolución, pero sí antes de realizar. No se exige dictamen previo materializado de otros CU.

## 4. Flujo principal

1. Gestor solicita actuación individual de comunicación.
2. Sistema identifica Notificacion, contexto individual y ámbito y comprueba autorización.
3. Sistema recupera contexto, antecedentes y condiciones vigentes y comprueba suficiencia.
4. Sistema resuelve canal efectivo, destino concreto y demás condiciones aplicables.
5. Sistema valida admisibilidad actual antes de realizar la actuación; si es reintento solicitado, incluye condiciones de repetición, fundamentos vigentes y causas de detención aplicables.
6. Sistema realiza el intento mediante canal y destino resueltos.
7. Sistema obtiene información disponible y determina qué hechos de la realización están sustentados.
8. Sistema interpreta información conocida o incertidumbre y sus límites.
9. Sistema conserva información y situación individual correspondientes sin inventar entrega o resultado final.
10. Sistema conserva histórico y trazabilidad exigibles y comprueba suficiencia de conservación; si se realiza un reintento, mantiene su información diferenciada de cada actuación anterior.
11. Sistema comunica información del intento y alcance real de lo conservado, sin autorizar repetición automática.

## 5. Alternativas e impedimentos

| Situación | Tratamiento |
| --- | --- |
| Sin autorización | Impedir antes de realizar; comunicar dentro del alcance permitido |
| Contexto esencial insuficiente o contexto individual inexistente | No inventar destinatario o intento; conservar impedimento |
| Canal, destino, contenido o condición esencial inválidos/no resueltos | No realizar intento ficticio; conservar impedimento previo |
| Cancelación, condición temporal no cumplida o revisión esencial pendiente | No ejecutar ni resolver mediante cambio automático de otros objetivos |
| Reintento solicitado con fundamento obsoleto, procedencia indeterminada o causa de detención aplicable | Resolver condiciones suficientes actuales o impedir antes de realizar, sin repetir por mera incertidumbre |
| Intento produce error/rechazo u otro resultado fallido sustentado | Conservar hecho y causa conocida relevante; no entrega ni eliminación de Notificacion |
| Información de realización insuficiente | Conservar incertidumbre y antecedentes conocidos; no afirmar inexistencia de intento o repetir automáticamente |
| Entrega inmediata suficientemente acreditada | Conservar entrega diferenciada de envío; no inferir lectura o confirmación |
| Conservación esencial fallida, parcial o indeterminada después de invocar realización | Comunicar límites reales; no borrar hechos válidos, inventar éxito completo o repetir la actuación |

Incidencia posterior al informar no elimina información válidamente conservada. Fallo de trazabilidad o conservación no transforma un hecho ya realizado en impedimento previo sin intento. Queda explícito qué se conoce, qué se conservó y qué permanece indeterminado, dentro del acceso permitido.

## 6. Postcondiciones e histórico

**Información conservada:** contexto individual y antecedentes preservan hechos conocidos o incertidumbre; la información suficiente conservada no implica necesariamente que el intento se realizó o hubo entrega. Estados/resultados interpretables y Fecha pertinente cuando corresponda. Comunicación fallida puede estar correctamente conservada.

**Límites esenciales:** la invocación pudo producir hechos, pero no se acredita conservación completa. Se informa alcance real o indeterminado sin repetir automáticamente ni borrar antecedentes válidos.

**Impedimento previo:** actuación no invocada por falta de autorización, contexto o condiciones; motivo y trazabilidad exigibles conservados dentro del alcance permitido, sin resultado ficticio de intento.

Comunicación individual conserva identidad, canal/destino pertinentes y antecedentes históricos. Información posterior sobre el mismo hecho no equivale a nueva ejecución. Generación, envío, entrega, lectura, confirmación, intento y resultado final permanecen diferenciados.

## 7. Fuentes y representación UML

| Fuente | Aportación |
| --- | --- |
| PRC-014 §§7.6/8.23–8.27/9.24–9.26 | Actor, condiciones, realización, Fecha e información del intento |
| PRC-014 §§8.31–8.35/9.27–9.33 | Límites entre entrega, lectura, confirmación y resultados finales |
| PRC-014 §§8.28–8.30/9.29–9.32 | Revalidación y ejecución de reintento solicitado como actuación nueva con histórico propio |
| RF-NOT-003; RN-NOT-003/010; DOM-003 §§10.11–10.12 | Canal efectivo, destino y condiciones admisibles |
| RF-NOT-004; RN-NOT-006 | Alcance vigente y dependencias del origen |
| RF-NOT-005; RN-NOT-005/009 | Estado individual, resultado e histórico de intentos y destinos |
| RN-NOT-011; DOM-003 §10.10 | Estado general y clasificación separados de contexto individual |
| RN-SEG-001; RN-AUD-001/002/003 | Autorización, histórico y trazabilidad exigibles |
| CU-035/036/037/038/039/041/042 | Fronteras de generación, programación, revisión, actualización, cancelación, evaluación de reintento y registro posterior |

DA-039 justificado por condiciones y distinción entre impedimento previo, información posterior e incertidumbre. DS-017 justificado conforme a DS-000 §§5/6.1: colaboración conceptual entre resolución de condiciones, realización y conservación; aclara que información devuelta no acredita entrega y fallo posterior no permite repetir realización. No se impone proveedor externo o clase técnica. No corresponde un mensaje por cada nodo DA. UCD diferido a vista temática útil.

**Nombre UML:** Realizar un intento de comunicación a un destinatario.

**Documentation exacta del Use Case:**

> Permite al Gestor autorizado realizar una actuación individual de comunicación sobre una Notificacion y conservar la información conocida o incierta del intento, diferenciando impedimento previo, hechos realizados y límites de conservación sin inferir entrega o reintento.

**Association Gestor → Realizar un intento de comunicación a un destinatario — Documentation exacta:**

> Gestor solicita y recibe el resultado de una actuación individual de comunicación bajo autorización efectiva específica, sin que su participación implique permiso universal, entrega acreditada o repetición automática.

## 8. Aceptación y estado

**Estado vigente:** En revisión por cambio funcional de actor. Las verificaciones y cierres fechados anteriores que se conservan a continuación corresponden a la versión previa; no acreditan la adaptación actual de DA/DS o del XMI.


**Primera consolidación 2026-10-09:** CU-040, DA-039, DS-017 y guías DA/DS 1.0 Consolidados tras fase persistida 0.1 En revisión, revisión documental, contrastes materiales cerrados y revisión global. CU: 48 criterios, 45 conformes y tres no aplicables; DA: 43 criterios, 39 conformes y cuatro no aplicables; DS: 45 criterios, 44 conformes y uno no aplicable. DA-039: contraste cerrado con imagen revisada y fav(3).xmi, 24 nodos, dos particiones, 28 flujos, cinco decisiones y dos Merge, sin diferencias. DS-017: imagen revisada y fav(6).xmi confirman cinco participantes, tres alt anidados, seis guardas y 17 mensajes (siete síncronos y diez replies), con extremos de los pasos 8 y 9 corregidos y sin diferencias restantes. Nombres, tipos, Documentation, pertenencias y extremos conformes; imagen y XMI complementarios. Guía CU 0.1 En elaboración con revisión documental completada; únicamente materialización/contraste del Use Case y Association en futura vista temática pendientes. No hay cambios adicionales que trasladar a Visual Paradigm.

## 9. Revisión formal de la unidad

**Registro histórico:** se conserva la revisión de su fecha. Las atribuciones a Usuario y los cierres materiales de esa revisión no sustituyen el criterio vigente de Gestor ni acreditan su propagación.


Fuentes vigentes contrastadas: CU-000 §25, DA-000 §19, DS-000 §§5/6.1/17, PRC-014 §§7.6/8.23–8.27/8.31–8.35/9.24–9.33, RF-000 (0.9 En revisión), DOM-002 (0.9 En revisión), DOM-003 (1.3 Consolidado), ARQ-000 §21.18, NOM-001 §14.4, NOM-002 y NOM-004. Las fuentes En revisión no se consolidan por esta evaluación.

RF-NOT-003 y RN-NOT-003/010 sustentan resolución de canal efectivo/destino y condiciones aplicables; preferencias personales y Configuracion respetan disponibilidad, restricciones y obligaciones. RF-NOT-005 y RN-NOT-005/009 conservan información e histórico individuales. RN-NOT-006 y RF-NOT-004 mantienen dependencias actuales del origen sin modificar otros objetivos automáticamente. DOM-003 §§10.10–10.12 conserva clasificación/estado general e individual diferenciados y canal/resultado opcionales según contexto; antes de realizar, canal efectivo obligatorio resuelto. No se fabrica destinatario o Resultado final.

PRC-014 separa envío, entrega, lectura y confirmación y prohíbe inferir entrega desde inicio o ausencia de error. Una actuación realizada que falla puede quedar correctamente registrada; información incierta conservada no demuestra realización. Fallo esencial de conservación posterior no borra hecho válido, vuelve al impedimento previo o autoriza repetición. Reintentos y hechos posteriores conservan tratamientos por delimitar. RN-SEG-001 y RN-AUD-001/002/003 sustentan autorización específica, histórico y trazabilidad. Tipo conserva apartados/hojas extensibles; un canal clasificatorio nuevo no incorpora automáticamente soporte técnico.

La colaboración del DS es conceptual y no impone proveedor universal, clase técnica, Timer, cola, bloqueo o rollback. Sus replies devuelven llamadas concretas; la información disponible de Realización de comunicación no representa entrega o respuesta futura del destinatario. CU previos conservan fronteras, sin include/extend obligatorio. No se detecta modificación necesaria de nombres o Documentation UML.

Evaluados **48 criterios de CU-000 §25: 45 conformes y tres no aplicables** (27, 28 y 43).

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: realizar una actuación individual y conservar su información conocida o incierta. |
| 2 | existe un actor externo justificable; | Conforme | Usuario respaldado por PRC-014 §7.6 para ejecutar actuaciones autorizadas. |
| 3 | el actor principal está correctamente identificado; | Conforme | Usuario con autorización específica; sin exclusividad de Gestor o Administrador. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | Sin secundarios obligatorios confirmados; destinatario o proveedor no se imponen como Actor universal. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Canal, condiciones e histórico no son Actores externos. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §§1–3 separan Usuario, Persona, destinatario y autorización efectiva. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §2 separa intento de generación, programación, revisión, actualización, cancelación y reintento. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | Una actuación delimitada; no CU por cada canal o causa de error. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | No absorbe todo ciclo de envío, entrega, lectura, confirmación y reintentos. |
| 10 | el alcance está suficientemente delimitado; | Conforme | §2 delimita información conocida/incierta y conservación frente a impedimento previo. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: Usuario solicita actuación individual identificable. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | §3 contexto de acceso/referencia inicial; condiciones y autorización se comprueban en el flujo. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4: resolución, validación, realización, interpretación, conservación e información. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5: error sustentado o incertidumbre se conservan sin inferir entrega. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5 distingue impedimento previo, fallo del canal y límites de conservación posterior. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6 diferencia información conservada, límites esenciales e impedimento previo. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | Recorridos muestran que información suficiente no implica realización/entrega acreditadas. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7 remite a RN-NOT, RN-SEG y RN-AUD responsables. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-NOT-003/005 respaldan condiciones e histórico; RF-NOT-004 aporta dependencias vigentes. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | PRC-014 fundamenta intento sin equivaler al proceso completo. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | §2 conserva NotificacionDestinatario, estados/resultados, canales y Fechas canónicos. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | Auditoria complementa histórico funcional; fallo de registro no borra hechos. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | §4 comunica alcance al Usuario; comunicación al destinatario y su evidencia diferenciadas. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | Inventario §§26.61–26.62 y fuentes §7 justifican objetivo. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | Tabla de aportaciones sin duplicación íntegra de fuentes. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | CU previos mantienen fronteras sin include/extend automático. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | Sin include definido; no relación que justificar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | Sin extend definido; no relación que justificar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | Secuencia de actuaciones previas no crea relaciones UML obligatorias. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | Association Usuario–Use Case justificada; sin conexiones decorativas. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | Sin proveedor, protocolo, Timer, cola, rollback o framework impuesto. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | Documentación histórica no utilizada como autoridad del intento. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | Sin incorporación automática de identificadores/Actores históricos. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | Fuente activa comprensible sin documentos anteriores. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | UCD evaluado y diferido a futura vista temática. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-039 justificado por impedimento previo y conocimiento/conservación posterior. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | DS-017 evaluado y justificado conforme a DS-000 §§5/6.1. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | DA y DS aportan valor; no se crean por correspondencia numérica. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | Campos textuales no crean clases Estado/Resultado ni proveedor externo universal. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía prevé reutilizar Usuario canónico; materialización CU futura. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía exige reutilizar Use Case en distintas vistas. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | Documentation coincide entre fuente y guías; DA y DS contrastados materialmente, sin diferencias. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera revisión; no modificación de caso consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice refleja En revisión, no una consolidación aún pendiente. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | Fase 0.1 En revisión persistida; no se declara 1.0 sin cierre correspondiente. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | Terminología legible y Tipo por apartados diferenciados. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Comportamiento resuelto; contrastes DA y DS cerrados, sin cuestiones esenciales abiertas. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Identidad e histórico conservados y Tipo extensible sin código por opción compatible. |

No quedan cuestiones funcionales esenciales abiertas; contrastes DA y DS y revisión global cerrados.

## 10. Revisión global y primera consolidación

**Registro histórico:** se conserva la revisión de su fecha. Las atribuciones a Usuario y los cierres materiales de esa revisión no sustituyen el criterio vigente de Gestor ni acreditan su propagación.


Revisión global completada el 2026-10-09 conforme a ARQ-000 §21.18 y NOM-001 §14.4, después de la fase diferenciada En revisión persistida. Comprobados propósito, alcance, estructura, coherencia interna y entre CU/DA/DS/guías, terminología, fuentes, dependencias, trazabilidad, enlaces y rutas, pendientes, estado, versión y fecha. Los 136 criterios literales y sus evidencias individuales se conservan: 128 conformes y ocho no aplicables, sin pendientes esenciales del objetivo delimitado.

Se mantiene el objetivo de un intento individual: autorización y condiciones actuales antes de realizar, canal efectivo y destino admisibles, interpretación de hechos conocidos o incertidumbre, conservación individual e histórico, y comunicación del alcance real. DA distingue impedimento previo de límites posteriores; DS conserva esa semántica mediante colaboración entre condiciones, realización e información histórica, sin correspondencia uno a uno con los nodos. Su Usuario deriva del Actor canónico existente, identificado en la transición del XMI; no hay un segundo Actor Usuario. Reply devuelve una llamada concreta, sin acreditar entrega por ausencia de error o desde la respuesta de realización.

RF-NOT-003/005, RN-NOT-003/005/009/010/011, DOM-003 §§10.10–10.12 y PRC-014 sustentan canal, contexto individual, estados, información y antecedentes. RF-NOT-004/RN-NOT-006 mantienen dependencias del origen y fronteras con CU-035/036/037/038/039; no se impone include/extend ni modificación automática de esos objetivos. Estado general e individual, envío/entrega/lectura/confirmación y resultado de intento/final permanecen diferenciados. Una ejecución fallida puede quedar correctamente conservada; conservar incertidumbre no demuestra ejecución. Fallo de conservación posterior no borra hechos ni autoriza repetición.

RN-SEG-001 y RN-AUD-001/002/003 conservan autorización específica, histórico funcional y trazabilidad. Tipo mantiene apartados semánticos diferenciados y hojas seleccionables ampliables sin código por opción compatible; nueva hoja de canal no aporta soporte técnico automáticamente. No se inventan clases técnicas, proveedor universal, Timer, cola, bloqueo o rollback. Reintentos y recepción de hechos posteriores conservan sus tratamientos por delimitar, sin introducir bucle automático o espera indefinida.

RF-000 y DOM-002 conservan su estado En revisión; este cierre no los consolida. DOM-003 conserva 1.3 Consolidado. Las fuentes y cierres anteriores no se reabren. No se declara cubierta toda comunicación ni RF-NOT-004 completo. La vista CU pendiente es materialización futura documentada y no un pendiente esencial del objetivo textual. El siguiente trabajo se seleccionará desde el inventario lógico y las fuentes vigentes antes de crear otro CU y valorar sus DA/DS. No se inicia agrupamiento UCD, clases, datos o implementación.

DA-039: contraste cerrado con imagen revisada y fav(3).xmi, 24 nodos, dos particiones, 28 flujos, cinco decisiones y dos Merge, sin diferencias. DS-017: imagen revisada y fav(6).xmi confirman cinco participantes, tres alt anidados, seis guardas y 17 mensajes (siete síncronos y diez replies), con extremos de los pasos 8 y 9 corregidos y sin diferencias restantes. Nombres, tipos, Documentation, pertenencias y extremos conformes; imagen y XMI complementarios.

No cambia comportamiento, nombres ni Documentation UML. Se actualizan referencias de estado desfasadas, navegación, versiones e inventarios.

## 11. Precisión compatible del reintento solicitado

**Registro histórico:** se conserva la revisión de su fecha. Las atribuciones a Usuario y los cierres materiales de esa revisión no sustituyen el criterio vigente de Gestor ni acreditan su propagación.


**Precisión compatible 2026-10-09:** CU-040, DA-039, DS-017 y guías DA/DS pasan a 1.1 y mantienen Consolidado conforme a NOM-001 §14.5. La ejecución solicitada de un reintento se representa como una nueva actuación individual de CU-040, con condiciones actuales revalidadas e información propia separada históricamente. CU-041 conserva evaluación de procedencia sin ejecutar; CU-042 conserva información posterior sin otro intento. No se crea CU, DA o DS adicional ni se añade loop, participante, mensaje o nodo. Nombres y Documentation UML se conservan. Guía CU 0.1 En elaboración con revisión documental completada, pendiente únicamente de futura vista temática. El contraste de cobertura de ejecución solicitada queda cerrado en inventario §26.78; no se declara cubierta programación o ejecución automática de reintentos.

Revisión de impacto completada contra PRC-014 §§8.28–8.30/9.29–9.32, RF-NOT-003/005, RN-NOT-003/005/009/010/011, DOM-003 §§10.10–10.12, CU-041/042, NOM-001 §§14.5/14.6, ARQ-000 §21.18, CU-000 §25, DA-000 §19, DS-000 §§5/6.1/17 y NOM-002/004. Se precisa un recorrido ya contenido en resolución y validación de condiciones de la actuación individual, sin cambiar objetivo, Actor, disparador o resultados. Cambios compatibles: estado Consolidado conservado y versión menor 1.1; no se repite el ciclo de primera consolidación.

Impacto CU: granularidad y duplicación (criterios 7–10), condiciones/alternativas y resultados (12–17), fuentes y dominio (18–21), relaciones y límites (26–31), propagación/estado/terminología/pendientes (42–48). Impacto DA: condiciones/guardas (11–15), responsabilidades y resultados (20–30), fuente/guía/modelo/inventario (32–43). Impacto DS: admisibilidad antes de realización, participantes, orden, operandos y replies, información disponible e histórico, correspondencia entre fuente y guía. No cambia aplicabilidad de los criterios previos; tablas y evidencias de primera consolidación se conservan como registro histórico, complementadas por esta revisión de impacto.

Se compararon tablas canónicas de nodos y mensajes, citas de Documentation, nombres, guardas, extremos y pasos de creación con las copias anteriores a esta precisión: permanecen idénticos. Los contrastes materiales previos siguen aplicables a esa estructura (DA-039: 24 nodos y 28 flujos; DS-017: cinco participantes, tres alt y 17 mensajes, siete síncronos y diez replies). No se afirma una nueva exportación o nueva revisión material. Enlaces relativos y coordinación de índices e inventario comprobados. Los cierres históricos que indicaban tratamiento por delimitar quedan actualizados por esta precisión para la ejecución solicitada; demás objetivos mantienen fronteras. No se crean clases o implementación técnica.

## 12. Cambio vigente de actor y dependencias

**2026-11-19 — Versión 1.2, En revisión.** Actor, disparador, flujo solicitado, descripción y Association de §7 adaptados a Gestor. Se conservan objetivo, identidad, controles, resultados y límites del hecho. No se sustituye globalmente el Actor Usuario compartido en Visual Paradigm.

La decisión del responsable prevalece sobre la atribución previa a Usuario en las fuentes citadas. Pendiente armonizar PRC-014 y las referencias RF/RN afectadas, así como DA y DS indicados en la guía de ajuste. La revisión histórica no se reescribe como si hubiera comprobado esta decisión. Se reconoce la base de automatización ya modelada en DC-026 y PRC-014; su presencia documental no acredita ejecución técnica implantada.

Aplicación y dependencias (referencia de trabajo: `../../implementacion/visual-paradigm/diagramas-casos-uso/Ajuste-Actores-Comunicaciones.md`).
