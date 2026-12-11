# CU-030 — Mantener las preferencias de comunicación de una Persona

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-030 — Mantener las preferencias de comunicación de una Persona |
| **Identificador** | CU-030 |
| **Versión** | 1.4 |
| **Estado** | En revisión |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-05 |
| **Última revisión** | 2026-11-19 |
| **Descripción** | Permite al Gestor autorizado mantener las preferencias de comunicación de una Persona y, cuando la Empresa habilite la autogestión, a la propia Persona mantenerlas mediante su Usuario autorizado y vinculado, conservando particularizaciones por clasificación y canal dentro de los límites aplicables, usando la configuración efectiva para valores no particularizados y preservando las comunicaciones históricas. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · PRC-014 · CU-030 · DA-029 |
| **Dependencias** | RF-NOT-003 · RN-NOT-008/003/009 · RN-CFG-001/007/008 · DOM-003 §§10.15–10.16 · PRC-014 §2.5 |
| **Palabras clave** | Persona, Gestor, PreferenciaComunicacion, Configuracion, Empresa, Tipo, preferencias, comunicaciones, histórico |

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

Mantener las particularizaciones de comunicación de una Persona dentro de los límites responsables, con un resultado persistente e interpretable para las comunicaciones futuras. La inicialización y la modificación pertenecen al mismo objetivo; no se crean casos separados por canal o clasificación.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-12-notificaciones |
| Actores alternativos | Gestor autorizado; Usuario para preferencias propias cuando la Empresa habilite la autogestión y exista autorización y vinculación con la Persona |
| Actores secundarios | Ninguno confirmado |
| Resultados | Preferencias mantenidas; propuesta válida sin cambio; o mantenimiento no realizado con motivo |

Gestor y Usuario representan dos modalidades alternativas del mismo objetivo, sin exigir su intervención conjunta ni crear un caso de uso adicional.

## 2. Alcance y fronteras

El Gestor puede mantener las preferencias de una Persona dentro de su autorización de gestión. La autogestión solo se admite si la Configuracion efectiva de la Empresa responsable la habilita y el Usuario tiene autorización específica y vinculación inequívoca con esa misma Persona. La modalidad se determina por el contexto y los permisos; no la elige libremente quien solicita para eludir restricciones. Si alguna condición esencial falta o es indeterminada, no se muestran preferencias no autorizadas ni se conservan cambios. Una habilitación de otra Empresa no autoriza la actuación en el contexto actual. La autogestión no permite modificar preferencias ajenas, Configuracion, Plantillas, mensajes o destinatarios. Los permisos de contacto de otros casos conservan su alcance.

El mantenimiento de preferencias no genera ni programa comunicaciones. La automatización de avisos mantiene las reglas e indicaciones del Gestor ya previstas en PlantillaNotificacion y Recordatorio.

Incluye indicar Persona y contexto responsable, comprobar autorización, recuperar Configuracion efectiva y particularizaciones, preparar inicialmente valores cuando no exista preferencia materializada, precisar propuesta, validarla y conservar únicamente los cambios necesarios con trazabilidad exigible.

Una Persona dispone de cero o una PreferenciaComunicacion materializada que reúne sus particularizaciones. No se crea otra instancia por canal, clasificación o Empresa. El contexto de Empresa sirve para interpretar valores efectivos y límites; no modifica esta cardinalidad. Los ámbitos de una propuesta deben ser distinguibles y no sobrescribir otras particularizaciones sin que el cambio autorizado las comprenda.

Pueden distinguirse canales permitidos, preferentes y excluidos, horarios, prioridades, aceptación o rechazo de comunicaciones opcionales y otras condiciones admitidas. No se obliga a completar todos estos campos en toda actuación ni se inventan valores universales.

La ausencia de particularización aplicable utiliza Configuracion efectiva de la Empresa responsable, con fallback a la Configuracion general cuando corresponda. Al inicializar se pueden presentar sus valores como punto de partida, sin convertirlos automáticamente en particularizaciones persistentes que congelen futuros valores por defecto. No se exige copiar valores idénticos. Dejar de particularizar una condición, cuando las reglas admitan el cambio, permite volver a utilizar el valor efectivo general; no se prescribe borrado físico del conjunto personal.

La preferencia prevalece cuando es aplicable, dentro de los límites permitidos. No habilita comunicación automática o canales deshabilitados ni contradice obligaciones superiores. Tener Email o Telefono no autoriza su uso. Mantener una preferencia tampoco determina un canal efectivo para una comunicación concreta: disponibilidad técnica, destino válido y restricciones se comprobarán al resolver esa comunicación. No se exige un destino concreto de envío para toda preferencia porque este objetivo no envía mensajes.

Las clasificaciones de comunicación y de canal se seleccionan desde sus apartados generales de Tipo y hojas admisibles, diferenciados por función; no se mezclan hojas de otros usos ni se codifica una lista cerrada de opciones. Las ampliaciones compatibles de hojas deben poder incorporarse a futuras selecciones sin modificar código por cada opción. No se afirma completado el catálogo general pendiente ni se crea aquí el modelo de clases o datos.

Quedan fuera mantener datos de contacto, cambiar Configuracion asignada a Empresa, editar PlantillaNotificacion, generar o enviar Notificaciones, resolver un canal efectivo individual, gestionar reintentos o alterar resultados históricos. La configuración de Empresa conserva su frontera con CU-023. No se crean include/extend por el solo consumo posterior de las preferencias.

## 3. Disparador y precondiciones

**Disparador:** Gestor solicita mantener preferencias de una Persona, o Usuario solicita mantener las propias mediante la modalidad de autogestión habilitada por Empresa.

La Persona y el ámbito responsable deben poder identificarse sin ambigüedad. Quien solicita dispone de un contexto de acceso que permite verificar modalidad, habilitación cuando corresponda, vinculación con Persona y autorización específica; identidad o coincidencia con la Persona no implican permiso universal. La configuración, clasificaciones y reglas necesarias deben poder determinarse antes de confirmar cambios. La inexistencia de PreferenciaComunicacion es un recorrido normal de inicialización, no un impedimento.

Cuando falte autorización o información imprescindible, el flujo conserva la situación previa y comunica el motivo sin afirmar un mantenimiento válido. No se crea automáticamente una Persona, una identidad de acceso o un mecanismo de contacto para desbloquearlo.

## 4. Flujo principal

1. Gestor solicita mantenimiento de una Persona, o Usuario solicita mantener las propias; el Sistema determina el contexto responsable y la modalidad de actuación.
2. Sistema identifica Persona, Empresa y ámbito. En autogestión comprueba la habilitación efectiva de Empresa y vinculación inequívoca Usuario–Persona; en ambas modalidades comprueba autorización específica antes de presentar preferencias.
3. Sistema recupera reglas, Configuracion efectiva y particularizaciones personales existentes, si las hay; distingue valores propios de valores procedentes de configuración.
4. Sistema comprueba suficiencia del contexto. Si no existe preferencia materializada, prepara una propuesta inicial apoyada en valores efectivos; si existe, presenta sus particularizaciones junto con los valores generales aplicables.
5. Quien solicita precisa, dentro del ámbito permitido por su modalidad, las condiciones que desea mantener, por clasificación y canal admisibles, dejando explícito qué particulariza y qué debe seguir usando los valores generales cuando resulte válido.
6. Sistema revalida modalidad, habilitación cuando corresponda, vinculación y autorización; valida propuesta, ámbito, compatibilidad, límites y obligaciones superiores. Determina si existe un cambio que conservar.
7. Si existe cambio válido, Sistema conserva las particularizaciones necesarias en el conjunto personal único, respetando los valores no afectados y sin duplicación por canal o clasificación.
8. Sistema conserva la trazabilidad exigible de la actuación y comunica el mantenimiento realizado y su alcance. El resultado informa de valores propios y de valores efectivos dependientes de configuración; no afirma entrega de comunicaciones ni disponibilidad universal del canal.

## 5. Alternativas e impedimentos

| Situación | Tratamiento |
| --- | --- |
| Autogestión deshabilitada, vinculación no comprobada o Persona ajena | Impedir el recorrido de autogestión sin convertirlo automáticamente en actuación de Gestor |
| No autorizado | No conservar cambios; comunicar impedimento y mantener trazabilidad exigible sin divulgar información no autorizada |
| Persona, ámbito, configuración o reglas imprescindibles indeterminados | No afirmar valores generales ni preferencias válidas; comunicar información insuficiente |
| Sin preferencia materializada | Preparar valores iniciales sin persistencia automática; conservar solo si hay particularización válida que lo requiera |
| Preferencias ya existentes | Mantener el mismo conjunto personal; no crear uno por cada combinación |
| Propuesta contraria a límites u obligaciones superiores | No conservar la propuesta como válida; comunicar motivo sin habilitar el canal prohibido |
| Propuesta válida sin diferencia que conservar | Conservar situación previa y comunicar ausencia de cambio; no crear preferencias por copiar valores generales |
| Regreso a un valor general | Si está permitido, conservar la ausencia de particularización correspondiente y su significado; no imponer borrado físico ni eliminar otras preferencias |

No se determina aquí una política universal de excepciones a exclusiones personales: las obligaciones y reglas superiores responsables determinan cuándo puede o debe utilizarse un canal excluido. El mantenimiento no se utiliza para autorizar retrospectivamente un envío realizado.

El recorrido de impedimento concluye esta actuación. Una propuesta corregida podrá volver a presentarse; no se incorpora un bucle técnico ni una política de reintentos no documentada. El orden funcional no prescribe transacciones, almacenamiento JSON, pantallas ni endpoints; la conservación debe tener un resultado íntegro e interpretable, sin comunicar éxito ante fallos esenciales.

Una incidencia posterior de trazabilidad o comunicación del resultado no revierte por sí sola las particularizaciones válidamente conservadas. Debe distinguirse el resultado efectivo de la incidencia y comunicarse su alcance cuando corresponda; una falta esencial que impida conservación íntegra e interpretable no se presenta como mantenimiento satisfactorio. Esta precisión no añade política técnica de reintentos ni altera el recorrido conceptual.

## 6. Postcondiciones e histórico

Con cambio: el conjunto personal refleja las particularizaciones válidas mantenidas, con alcance y trazabilidad exigible. Sin cambio: se conserva la situación previa, incluida la ausencia de preferencia materializada. Con impedimento: no se conservan cambios de la propuesta como válidos; motivo y resultado quedan comunicados según autorización y trazabilidad aplicables.

Los cambios afectan a comunicaciones futuras conforme a sus reglas; no reinterpretan comunicaciones históricas realizadas ni sus canales, destinos o resultados. Las comunicaciones todavía pendientes se tratarán mediante sus reglas responsables; este CU no impone una reevaluación masiva ni un envío automático.

## 7. Fuentes y representación UML

| Fuente responsable | Aportación |
| --- | --- |
| RF-NOT-003 | Inicialización y modificación autorizadas, configuración efectiva, ausencia de preferencia y límites; separa mantenimiento de resolución de canal |
| RN-NOT-008 | Conjunto personal único, particularizaciones, fallback y límites |
| RN-NOT-003 y RN-CFG-001/007/008 | Restricciones y resolución responsable de configuración/canal; no son un procedimiento de envío dentro de este CU |
| RN-NOT-009 y DOM-003 §10.15 | Histórico de comunicaciones realizadas no reinterpretado |
| DOM-003 §§10.15–10.16 | Persona, Empresa, preferencias, configuración y canal efectivo diferenciados |
| PRC-014 §2.5 | Uso posterior de preferencias en comunicación; apoyo y frontera, no procedimiento completo del mantenimiento |
| CU-000 §9.5 bis | Reutilización de Gestor y Usuario con autorización y modalidades diferenciadas |

**Nombre UML:** Mantener las preferencias de comunicación de una Persona.

**Documentation exacta del Use Case:**

> Permite al Gestor autorizado mantener las preferencias de comunicación de una Persona y, cuando la Empresa habilite la autogestión, a la propia Persona mantenerlas mediante su Usuario autorizado y vinculado, conservando particularizaciones por clasificación y canal dentro de los límites aplicables, usando la configuración efectiva para valores no particularizados y preservando las comunicaciones históricas.

**Association Gestor → Mantener las preferencias de comunicación de una Persona — Documentation exacta:**

> Gestor solicita y precisa el mantenimiento de preferencias de comunicación de una Persona dentro de su ámbito de gestión bajo autorización efectiva específica, sin que su identidad o papel funcional impliquen permiso universal ni que el mantenimiento realice una comunicación.

**Association Usuario → Mantener las preferencias de comunicación de una Persona — Documentation exacta:**

> Usuario solicita y precisa únicamente sus propias preferencias de comunicación cuando la Empresa habilita la autogestión y se comprueban su autorización y vinculación con la Persona, sin acceder a preferencias ajenas ni delimitar mensajes o destinatarios.

DA-029 se justifica por autorización, contexto, inicialización frente a recuperación, validez y cambio efectivo frente a ausencia de cambio. DS evaluado conforme a DS-000 §5: en el alcance actual no hay colaboración temporal adicional que exija separar participantes; descomponer las comprobaciones de configuración y preferencias repetiría el recorrido sin suficiente valor confirmado. No se reserva identificador DS. Una futura interacción de generación/envío podrá justificar su propio DS. La vista agrupada existente reutiliza el mismo Use Case y mantiene Gestor; se añadirá Usuario con su asociación restringida a autogestión propia. No se crea UCD individual ni generalización entre actores.

## 8. Aceptación y estado

**Aceptación de la variante:** habilitación de Empresa y permiso deben comprobarse por separado; Usuario solo accede a su Persona vinculada; Empresa distinta no amplía el ámbito; una revocación antes de conservar impide aplicar la propuesta; Gestor conserva autorización propia; no se crea otro conjunto de preferencias por Empresa ni se reinterpretan comunicaciones históricas. Estas comprobaciones son criterios documentales, no pruebas ejecutadas.

**Contraste material vigente — 2026-11-19:** cursos(8).xmi y los JPG aportados confirman la variante. La vista tiene Gestor y Usuario, tres casos y cuatro asociaciones; Usuario solo participa en preferencias propias habilitadas por Empresa y autorizadas. DA-029 conserva 23 nodos, dos particiones y 27 flujos. Nombres, descripciones, pertenencias, extremos y guardas coinciden con las guías; imágenes legibles. No se requieren más cambios en estos dos diagramas. En revisión se mantiene por la revisión transversal pendiente del bloque, no por diferencias materiales de esta variante.

Las verificaciones y cierres antiguos que siguen corresponden a sus versiones históricas. El contraste actual no constituye ejecución de pruebas de software ni cierre transversal del resto de comunicaciones.


1.0 Consolidado tras fase persistida 0.1 En revisión y revisión global 2026-10-06. DA-029 y guía DA también 1.0 Consolidados. Contraste material cerrado mediante imagen DA-029 — Mantener las preferencias de comunicación de una Persona.jpg y corrección confirmada en fav(20261006-145249).xmi: 23 nodos, dos particiones, 27 Control Flows, cinco Decision Nodes y dos Merge Nodes. Nombres, tipos, Documentation, pertenencias, extremos y guardas conformes, sin diferencias. Precisar preferencias de comunicación propuestas pertenece a Gestor. Revisión visual de imagen previa y corrección estructural por nuevo XMI, sin afirmar recepción de imagen actualizada. No quedan cambios necesarios en Visual Paradigm.

No quedan pendientes esenciales del mantenimiento delimitado. Guía CU 0.1 En elaboración con revisión documental cerrada; pendientes únicamente materialización y contraste en futura vista temática. Catálogo de Tipo y objetivos de contacto/configuración/generación/envío conservan sus fronteras y pendientes propios.

## 9. Revisión global y primera consolidación

**Registro histórico:** se conserva la revisión de su fecha. Las atribuciones a Usuario y los cierres materiales de esa revisión no sustituyen el criterio vigente de Gestor ni acreditan su propagación.


Fuentes vigentes comprobadas: CU-000 §25 (1.0), DA-000 §19 (1.0), DS-000 §5, RF-000 (0.9 En revisión), DOM-002 (0.9 En revisión), DOM-003 (1.2 Consolidado), PRC-014 §2.5, ARQ-000 §21.18, NOM-001 §14.4, NOM-002 (1.0) y NOM-004 §§8–10 (1.1). Las fuentes En revisión conservan su estado; la consolidación de esta unidad no las cierra.

RF-NOT-003 y RN-NOT-008 respaldan inicialización y modificación por la propia Persona o Usuario autorizado. DOM-003 §§10.15–10.16 separa conjunto personal, configuración efectiva y resolución posterior de canal. RN-CFG-001/007/008 preservan límites superiores y fallback; RN-NOT-009 conserva interpretación histórica. PRC-014 §2.5 es elemento asociado de preferencias, no un procedimiento completo de su mantenimiento.

Evaluados **48 criterios de CU-000 §25: 45 conformes y tres no aplicables** (27, 28 y 43), con evidencia individual.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | cada caso representa un objetivo funcional reconocible; | Conforme | §1: mantener particularizaciones personales de comunicación con resultado persistente e interpretable. |
| 2 | existe un actor externo justificable; | Conforme | Usuario solicita y precisa condiciones desde fuera del Sistema. |
| 3 | el actor principal está correctamente identificado; | Conforme | RF-NOT-003, RN-NOT-008 y CU-000 §9.5 bis: Usuario propio o autorizado para otra Persona. |
| 4 | los actores secundarios se utilizan únicamente cuando existe participación externa real; | Conforme | No hay secundarios confirmados; Persona objeto y Gestor eventual no son participantes obligatorios. |
| 5 | los actores no representan clases, servicios, componentes internos ni permisos; | Conforme | Usuario no representa PreferenciaComunicacion, Configuracion, servicios o permisos. |
| 6 | `Usuario`, funciones del dominio, Roles y Permisos permanecen conceptualmente diferenciados; | Conforme | §§1/3: identidad, Persona, función y autorización efectiva por actuación diferenciadas. |
| 7 | no existen duplicados funcionales con denominaciones diferentes; | Conforme | §2 separa mantenimiento personal de CU-023, contacto y generación/envío de comunicaciones. |
| 8 | la granularidad no convierte pasos triviales en casos independientes; | Conforme | Inicialización, recuperación, validación y conservación son pasos del mismo objetivo. |
| 9 | la granularidad no agrupa múltiples objetivos independientes en un único macrocaso; | Conforme | No agrupa comunicación completa, configuración de Empresa ni gestión general de Persona. |
| 10 | el alcance está suficientemente delimitado; | Conforme | §2 define conjunto personal, condiciones admitidas, límites e histórico y exclusiones. |
| 11 | el disparador es coherente con el comienzo del comportamiento; | Conforme | §3: solicitud de mantenimiento de preferencias de una Persona. |
| 12 | las precondiciones representan condiciones previas y no pasos del flujo; | Conforme | §3: identificación y contexto disponibles; autorización y suficiencia se comprueban en el recorrido, no se presuponen resultados válidos. |
| 13 | el flujo principal representa el recorrido ordinario correspondiente; | Conforme | §4: recuperar, preparar o presentar, precisar, validar, conservar y comunicar. |
| 14 | los flujos alternativos representan recorridos funcionales válidos; | Conforme | §5: inicialización, actualización, ausencia de cambio y retorno permitido a valor general. |
| 15 | las excepciones están diferenciadas de las alternativas; | Conforme | §5 separa alternativas válidas de falta de autorización, insuficiencia y propuesta inválida. |
| 16 | las postcondiciones son coherentes con los Resultados posibles; | Conforme | §6: particularizaciones válidas mantenidas o situación previa conservada sin cambio/por impedimento. |
| 17 | los Resultados funcionales pueden comprenderse a partir de los recorridos documentados; | Conforme | §§4–6 explican mantenimiento, ausencia de cambio e impedimento con motivos. |
| 18 | las reglas de negocio relevantes se referencian desde su fuente responsable; | Conforme | §7 remite a RN-NOT-008/003/009 y RN-CFG-001/007/008, sin definir política universal de excepciones. |
| 19 | los requisitos relacionados reflejan correctamente la naturaleza de su relación con el caso; | Conforme | RF-NOT-003 incluye capacidad de inicialización y modificación; no se atribuye a este CU todo el envío. |
| 20 | los procesos relacionados no se confunden con el propio caso de uso; | Conforme | PRC-014 §2.5 consume preferencias; el CU no se presenta como el proceso completo de comunicación. |
| 21 | los conceptos del dominio conservan su significado canónico; | Conforme | Persona con cero o una preferencia, Configuracion efectiva y canal efectivo mantienen significados canónicos. |
| 22 | auditoría no se convierte automáticamente en actor ni sustituye al histórico funcional; | Conforme | Trazabilidad exigible no es actor ni sustituye preferencias e histórico; comunicaciones anteriores preservadas. |
| 23 | las comunicaciones se documentan cuando forman parte relevante del comportamiento; | Conforme | Comunicación de resultado diferenciada de generación/envío de Notificaciones. |
| 24 | la trazabilidad permite comprender por qué existe el caso; | Conforme | §1 y §7 justifican existencia con capacidad y participantes expresos en RF/RN/DOM. |
| 25 | la trazabilidad no se utiliza como excusa para duplicar íntegramente otras fuentes; | Conforme | Tabla de aportaciones y precisión contextual sin reproducción integral de fuentes. |
| 26 | las relaciones funcionales se diferencian de las relaciones UML; | Conforme | §2: consumir preferencias posteriormente no establece por sí mismo relaciones UML. |
| 27 | toda relación `<<include>>` dispone de justificación funcional suficiente; | No aplicable | Sin include definido: no hay relación que justificar. |
| 28 | toda relación `<<extend>>` dispone de justificación funcional suficiente; | No aplicable | Sin extend definido: no hay relación que justificar. |
| 29 | una secuencia temporal entre casos no se convierte automáticamente en relación UML; | Conforme | No se relaciona mantenimiento con envío mediante include/extend por orden temporal. |
| 30 | no existen relaciones añadidas únicamente para conectar visualmente elementos; | Conforme | Solo Association Usuario–caso justificada; sin conexiones decorativas. |
| 31 | los casos no dependen prematuramente de frameworks, base de datos, endpoints, controladores o clases técnicas; | Conforme | §§2/5: sin JSON, endpoints, frameworks, transacciones o clases técnicas impuestos. |
| 32 | cuando se utiliza documentación anterior, se trata únicamente como fuente de apoyo y contraste; | Conforme | No se requiere documentación histórica; las fuentes activas sustentan el objetivo. |
| 33 | ningún identificador, actor, relación o comportamiento anterior se incorpora automáticamente al catálogo activo; | Conforme | No se trasladan automáticamente identificadores, actores o estructuras antiguas. |
| 34 | la comprensión del caso activo no requiere consultar documentación anterior; | Conforme | Documento autocontenido y referencias activas; no exige leer el histórico. |
| 35 | se ha evaluado la posible necesidad de Use Case Diagram; | Conforme | §7: futura vista temática útil; no se crea UCD individual aislado. |
| 36 | se ha evaluado la posible necesidad de Activity Diagram conforme a `DA-000`; | Conforme | DA-029 justificado por decisiones y alternativas; fuente, guía y materialización contrastadas. |
| 37 | se ha evaluado la posible necesidad de Sequence Diagram conforme a `DS-000`; | Conforme | §7: DS evaluado según DS-000 §5 sin colaboración temporal adicional confirmada. |
| 38 | la ausencia de `DA` o `DS` está permitida cuando dichos diagramas no aportan valor suficiente; | Conforme | Sin DS permitido por falta de valor adicional actual; no se reserva número por correspondencia. |
| 39 | un elemento textual de `CU` no se transforma automáticamente en elemento UML; | Conforme | Persona objeto y texto de preferencias no se convierten automáticamente en actores o clases UML. |
| 40 | los actores UML consolidados se reutilizan en Visual Paradigm cuando representan el mismo concepto; | Conforme | Guía reutiliza Usuario con Documentation canónica, sin crear Actor específico. |
| 41 | los Use Case UML se reutilizan en diferentes vistas sin crear duplicados conceptuales; | Conforme | Guía exige crear o reutilizar Use Case en futura vista sin duplicar concepto. |
| 42 | la documentación UML mantiene correspondencia con el documento funcional responsable; | Conforme | Documentation de caso y Association coinciden con fuente; DA y guía mantienen literales. |
| 43 | las modificaciones de un caso consolidado provocan revisión de sus derivados únicamente cuando existe impacto real; | No aplicable | Primera consolidación, no modificación de un caso previamente consolidado. |
| 44 | el índice general refleja correctamente los casos consolidados; | Conforme | Índice general actualizado a CU-030 Consolidado; guía CU conserva pendiente material futuro. |
| 45 | el estado y versión documental son coherentes con `NOM-001`; | Conforme | Fase 0.1 En revisión guardada; primera consolidación 1.0 conforme a NOM-001 §14.4. |
| 46 | la terminología es coherente con dominio y nomenclatura vigentes; | Conforme | Persona, Usuario, Tipo, PreferenciaComunicacion y Configuracion mantienen terminología vigente. |
| 47 | no permanecen cuestiones abiertas que impidan comprender el comportamiento; | Conforme | Sin pendientes esenciales: ámbito/reglas indeterminados impiden cambios; catálogo y envío mantienen pendientes propios. |
| 48 | y la evolución posterior puede realizarse conservando identidad, trazabilidad y responsabilidad documental. | Conforme | Identidad y fuentes estables; evolución compatible sin listas cerradas ni duplicación de conjunto personal. |

La revisión global mantiene el alcance, Actor y Documentation ya definidos. Se conserva el conjunto personal único, sin copia obligatoria de valores generales ni autorización de envío implícita. Primera consolidación conforme a NOM-001 §14.4 después de la fase requerida por ARQ-000 §21.18.


**Ajuste terminológico 2026-10-14:** se adopta «elemento asociado» y, para procesos que utilizan información o Resultados, «proceso asociado». Cambio editorial compatible; identidad, comportamiento, autorización, multiplicidades y estados documentales conservados.

## 10. Cambio vigente de actor y dependencias

**Actualización de 19 de noviembre, versión 1.3:** la decisión posterior permite autogestión propia por Empresa conforme a §§1–7. Las notas de la primera corrección que siguen son antecedentes y no excluyen esta variante. DA-029 y sus guías están actualizados y el contraste material de la variante está superado con cursos(8).xmi. No se declara consolidación transversal.

**2026-11-19 — Versión 1.2, En revisión.** Actor, disparador, flujo solicitado, descripción y Association de §7 adaptados a Gestor. Se conservan objetivo, identidad, controles, resultados y límites del hecho. No se sustituye globalmente el Actor Usuario compartido en Visual Paradigm.

La decisión del responsable prevalece sobre la atribución previa a Usuario en las fuentes citadas. Pendiente armonizar PRC-014 y las referencias RF/RN afectadas, así como DA y DS indicados en la guía de ajuste. La revisión histórica no se reescribe como si hubiera comprobado esta decisión. Se reconoce la base de automatización ya modelada en DC-026 y PRC-014; su presencia documental no acredita ejecución técnica implantada.

Aplicación y dependencias (referencia de trabajo: `../../implementacion/visual-paradigm/diagramas-casos-uso/Ajuste-Actores-Comunicaciones.md`).
