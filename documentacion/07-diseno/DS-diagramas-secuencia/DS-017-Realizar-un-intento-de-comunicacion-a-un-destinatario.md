# DS-017 — Realizar un intento de comunicación a un destinatario

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DS-017 — Realizar un intento de comunicación a un destinatario |
| **Identificador** | DS-017 |
| **Versión** | 1.2 |
| **Estado** | En revisión |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-08 |
| **Última revisión** | 2026-11-19 |
| **Descripción** | Representa la colaboración temporal entre resolución de condiciones, realización individual e interpretación y conservación de información del intento, sin inferir entrega desde respuesta ni repetir la actuación por incertidumbre o fallo posterior. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · PRC-014 · RF-000 · DOM-002 · DOM-003 · CU-035 · CU-036 · CU-037 · CU-038 · CU-039 · CU-040 · CU-041 · CU-042 · DA-039 · DS-017 |
| **Dependencias** | PRC-014 §§7.6/8.23–8.30/9.24–9.32 · RF-NOT-003/004/005 · RN-NOT-003/005/006/009/010/011 · DOM-003 §§10.10–10.12 · RN-SEG-001 · RN-AUD-001/002/003 |
| **Palabras clave** | intento, comunicación, destinatario, canal efectivo, destino, histórico, incertidumbre, Tipo |

---

**Aplicación vigente:** sustituir la referencia del participante humano por Gestor conforme a la guía conjunta; los registros de consolidación anteriores son históricos.

**Contraste material — 2026-11-19:** imagen y elementos del diagrama comprobados con `cursos(9).xmi` y la guía actualizada, sin diferencias que requieran corrección. Se conserva el estado funcional de la ficha; las instrucciones de cambio y registros posteriores describen sus antecedentes.

[Ver imagen vigente](<../imagenes/diagramas-secuencia/DS-017 — Realizar un intento de comunicación a un destinatario.jpg>).

## Índice

- [1. Propósito, nivel y participantes](#1-propósito-nivel-y-participantes)
- [2. Organización anidada de fragmentos](#2-organización-anidada-de-fragmentos)
- [3. Mensajes y respuestas](#3-mensajes-y-respuestas)
- [4. Resultados, fronteras y estado](#4-resultados-fronteras-y-estado)
- [5. Revisión formal y contraste material](#5-revisión-formal-y-contraste-material)

- [6. Contraste material inicial y corrección pendiente](#6-contraste-material-inicial-y-corrección-pendiente)
- [7. Cierre del contraste material](#7-cierre-del-contraste-material)
- [8. Revisión global y primera consolidación](#8-revisión-global-y-primera-consolidación)
- [9. Precisión compatible del reintento solicitado](#9-precisión-compatible-del-reintento-solicitado)

---

## 1. Propósito, nivel y participantes

Reutilizar el Actor Gestor existente para el participante humano de esta interacción. No renombrar el Actor Usuario compartido ni la clase Usuario; conservar la identidad de acceso para las comprobaciones de autorización. Mantener los cinco participantes, tres fragmentos alt, seis guardas y diecisiete mensajes con sus replies vinculados a la llamada correspondiente.

Este diagrama representa el recorrido solicitado por el Gestor autorizado. La automatización existente mediante PlantillaNotificacion, Recordatorio y reglas conserva las indicaciones del Gestor y las condiciones vigentes; no exige una nueva solicitud humana por cada ejecución automática autorizada. El Sistema no se representa como Actor externo de sí mismo. Este ajuste no declara contrastada una nueva variante automática ni introduce repetición por incertidumbre.

Nivel conceptual o de análisis. Fuente principal: [CU-040](../../05-casos-uso/CU-12-notificaciones/CU-040-Realizar-un-intento-de-comunicacion-a-un-destinatario.md). DS-000 §§5/6.1 y NOM-004 gobiernan interacción y construcción. PRC-014 §§8.23–8.27/9.24–9.26 y RF-NOT-003/005 respaldan colaboración. Ordena condiciones antes de realizar e información antes de conservar: fallo posterior no habilita repetición. No es transcripción de DA-039.

**Documentation exacta del diagrama:**

> Representa la colaboración temporal entre resolución de condiciones, realización individual e interpretación y conservación de información del intento, sin inferir entrega desde respuesta ni repetir la actuación por incertidumbre o fallo posterior.

| Orden | Participante | Tipo | Documentation contextual exacta |
| --- | --- | --- | --- |
| 1 | Gestor | Actor reutilizado | Solicita y recibe información de una actuación individual bajo autorización efectiva específica. |
| 2 | Gestión del intento individual | Lifeline conceptual | Coordina autorización, condiciones, realización y conservación de información y comunica alcance conocido o incierto sin repetir automáticamente. |
| 3 | Condiciones de comunicación | Lifeline conceptual | Comprueba autorización y resuelve contexto vigente, canal efectivo, destino y condiciones obligatorias sin convertir preferencias o disponibilidad en autorización universal. |
| 4 | Realización de comunicación | Lifeline conceptual | Efectúa una actuación individual por canal y destino resueltos y proporciona información disponible sin garantizar entrega o certeza universal. |
| 5 | Información e histórico individual | Lifeline conceptual | Interpreta y conserva hechos conocidos o incertidumbre, estados propios e histórico funcional y sus límites sin fabricar resultados o borrar antecedentes. |

Gestor mantiene definición general compartida. Las otras lifelines son responsabilidades conceptuales, no nuevas clases, proveedores o servicios técnicos. Realización puede tener soporte interno o integración según canal; no se exige Actor externo universal. Su reply expresa devolución de información disponible de esta responsabilidad, no entrega o respuesta futura del destinatario.

## 2. Organización anidada de fragmentos

Nivel principal: solicitar intento individual; comprobar autorización y contexto inicial; devolver comprobación de autorización; **Autorización del intento**.

- **Autorización del intento** (`alt`):
  - `[autorizado]`: resolver condiciones actuales del intento; devolver condiciones y admisibilidad; **Condiciones del intento**.
    - **Condiciones del intento** (`alt`):
      - `[condiciones admisibles]`: realizar intento individual; devolver información disponible del intento; interpretar y conservar información individual; devolver alcance de conservación; **Conservación de información**.
        - **Conservación de información** (`alt`):
          - `[información esencial conservada]`: informar información del intento conservada.
          - `[conservación esencial limitada]`: informar límites de conservación del intento.
      - `[condiciones no resueltas o inadmisibles]`: conservar impedimento de condiciones; devolver contexto del impedimento de condiciones; informar intento impedido por condiciones.
  - `[sin autorización]`: conservar impedimento de autorización; devolver contexto del impedimento de autorización; informar intento impedido por autorización.

```mermaid
flowchart TD
 A["Autorización del intento · alt"] --> B["autorizado"]
 A --> C["sin autorización"]
 B --> D["Condiciones del intento · alt"]
 D --> E["condiciones admisibles"]
 D --> F["condiciones no resueltas o inadmisibles"]
 E --> G["Conservación de información · alt"]
 G --> H["información esencial conservada"]
 G --> I["conservación esencial limitada"]
```

| Nombre visible | Operador | Ubicación | Guardas de operandos | Documentation exacta |
| --- | --- | --- | --- | --- |
| Autorización del intento | alt | Nivel principal | autorizado / sin autorización | Distingue autorización efectiva específica antes de resolver condiciones o invocar realización. |
| Condiciones del intento | alt | Autorización del intento [autorizado] | condiciones admisibles / condiciones no resueltas o inadmisibles | Distingue condiciones obligatorias actuales resueltas de impedimento previo sin intento realizado ficticiamente. |
| Conservación de información | alt | Condiciones del intento [condiciones admisibles] | información esencial conservada / conservación esencial limitada | Distingue conservación suficiente de hechos conocidos o incertidumbre de fallo, parcialidad o indeterminación de conservación posterior al intento. |

## 3. Mensajes y respuestas

Referencias auxiliares solo documentales; no introducirlas en nombres ni Documentation UML.

| Ref. auxiliar | Tipo | Origen | Destino | Nombre visible | Ubicación | Reply a | Documentation exacta |
| --- | --- | --- | --- | --- | --- | --- | --- |
| M01 | Synchronous Message | Gestor | Gestión del intento individual | solicitar intento individual | Nivel principal | — | Solicita una actuación individual identificable sin afirmar admisibilidad, realización o entrega. |
| M02 | Synchronous Message | Gestión del intento individual | Condiciones de comunicación | comprobar autorización y contexto inicial | Nivel principal | — | Comprueba autorización específica y referencia inicial necesarias antes de acceder a resolución de condiciones. |
| M03 | Reply Message | Condiciones de comunicación | Gestión del intento individual | devolver comprobación de autorización | Nivel principal | M02 | Devuelve autorización y límites iniciales sin acreditar condiciones del intento. |
| M04 | Synchronous Message | Gestión del intento individual | Condiciones de comunicación | resolver condiciones actuales del intento | Autorización del intento [autorizado] | — | Resuelve contexto suficiente, canal efectivo, destino, contenido y demás condiciones obligatorias vigentes antes de realizar. |
| M05 | Reply Message | Condiciones de comunicación | Gestión del intento individual | devolver condiciones y admisibilidad | Autorización del intento [autorizado] | M04 | Devuelve condiciones interpretables y admisibilidad o impedimento, sin modificar otros objetivos automáticamente. |
| M06 | Synchronous Message | Gestión del intento individual | Realización de comunicación | realizar intento individual | Condiciones del intento [condiciones admisibles] | — | Invoca una actuación individual mediante condiciones actuales resueltas, sin bucle de reintentos o garantía de entrega. |
| M07 | Reply Message | Realización de comunicación | Gestión del intento individual | devolver información disponible del intento | Condiciones del intento [condiciones admisibles] | M06 | Devuelve información disponible o sus límites, pudiendo permanecer incierta la realización o entrega; no representa necesariamente respuesta externa del destinatario. |
| M08 | Synchronous Message | Gestión del intento individual | Información e histórico individual | interpretar y conservar información individual | Condiciones del intento [condiciones admisibles] | — | Interpreta hechos conocidos o incertidumbre y conserva situación individual, canal y destino cuando consten, Fechas pertinentes e histórico y trazabilidad exigibles. |
| M09 | Reply Message | Información e histórico individual | Gestión del intento individual | devolver alcance de conservación | Condiciones del intento [condiciones admisibles] | M08 | Devuelve información y alcance realmente conservados o límites esenciales sin convertir fallo posterior en ausencia de intento. |
| M10 | Reply Message | Gestión del intento individual | Gestor | informar información del intento conservada | Conservación de información [información esencial conservada] | M01 | Informa hechos conocidos o incertidumbre correctamente conservados, sin acreditar realización o entrega cuando no consten. |
| M11 | Reply Message | Gestión del intento individual | Gestor | informar límites de conservación del intento | Conservación de información [conservación esencial limitada] | M01 | Informa fallo, parcialidad o indeterminación esencial de conservación sin borrar hechos válidos o repetir realización. |
| M12 | Synchronous Message | Gestión del intento individual | Información e histórico individual | conservar impedimento de condiciones | Condiciones del intento [condiciones no resueltas o inadmisibles] | — | Conserva motivo y trazabilidad exigibles de impedimento previo dentro del alcance permitido, sin intento ficticio. |
| M13 | Reply Message | Información e histórico individual | Gestión del intento individual | devolver contexto del impedimento de condiciones | Condiciones del intento [condiciones no resueltas o inadmisibles] | M12 | Devuelve contexto conservado o límites de registro del impedimento previo sin afirmar actuación realizada. |
| M14 | Reply Message | Gestión del intento individual | Gestor | informar intento impedido por condiciones | Condiciones del intento [condiciones no resueltas o inadmisibles] | M01 | Informa que la actuación no se invocó por condiciones esenciales insuficientes o inadmisibles y comunica límites permitidos. |
| M15 | Synchronous Message | Gestión del intento individual | Información e histórico individual | conservar impedimento de autorización | Autorización del intento [sin autorización] | — | Conserva motivo y trazabilidad exigibles dentro del alcance permitido sin acceder a información o ejecutar actuación no autorizados. |
| M16 | Reply Message | Información e histórico individual | Gestión del intento individual | devolver contexto del impedimento de autorización | Autorización del intento [sin autorización] | M15 | Devuelve contexto conservado o límites de registro del impedimento bajo las restricciones de acceso correspondientes. |
| M17 | Reply Message | Gestión del intento individual | Gestor | informar intento impedido por autorización | Autorización del intento [sin autorización] | M01 | Informa impedimento de autorización y límites permitidos sin realizar el intento. |

## 4. Resultados, fronteras y estado

La particularización de ejecución de reintento solicitado se conserva en CU-040 §2. No representa un bucle dentro de esta solicitud. En DA-039, Recuperar contexto y condiciones del intento recupera antecedentes; Resolver canal efectivo y destino resuelve la combinación admisible; Validar condiciones actuales del intento y ¿Es admisible realizar el intento? incluyen condiciones actuales de repetición y detención; Realizar intento de comunicación invoca una sola actuación nueva; Conservar información y situación individual y Conservar histórico y trazabilidad del intento preservan su información separada. No se requiere nodo adicional.

En DS-017, resolver condiciones actuales del intento y devolver condiciones y admisibilidad incluyen la particularización pertinente antes del fragmento Condiciones del intento. Sólo [condiciones admisibles] invoca realizar intento individual una vez; interpretar y conservar información individual mantiene histórico de actuaciones diferenciado. Replies actuales conservan sus llamadas y no acreditan entrega o permiso futuro. No se requiere lifeline, fragmento, guarda o mensaje adicional. Las responsabilidades conceptuales existentes conservan su significado.

Solo se invoca realización bajo autorización y condiciones admisibles. La devolución disponible puede expresar incertidumbre; interpretación y conservación no la convierten en entrega. Las ramas de conservación contestan a la solicitud inicial y no repiten el intento. Impedimento previo no acredita actuación realizada. Fallo de registro del impedimento puede limitar información conservada sin cambiar que no se invocó realización.

No hay loop, espera asíncrona obligatoria, destroy de participantes o rollback. Replies no eliminan diferencias de envío/entrega/lectura/confirmación. El resultado final individual y evidencias posteriores no se fabrican al finalizar esta solicitud. Conservar histórico y condiciones pertinentes y respetar Tipo extensible conforme a CU-040.

**Antecedente histórico de primera consolidación 2026-10-09 (no acredita el ajuste vigente):** CU-040, DA-039, DS-017 y guías DA/DS 1.0 Consolidados tras fase persistida 0.1 En revisión, revisión documental, contrastes materiales cerrados y revisión global. CU: 48 criterios, 45 conformes y tres no aplicables; DA: 43 criterios, 39 conformes y cuatro no aplicables; DS: 45 criterios, 44 conformes y uno no aplicable. DA-039: contraste cerrado con imagen revisada y fav(3).xmi, 24 nodos, dos particiones, 28 flujos, cinco decisiones y dos Merge, sin diferencias. DS-017: imagen revisada y fav(6).xmi confirman cinco participantes, tres alt anidados, seis guardas y 17 mensajes (siete síncronos y diez replies), con extremos de los pasos 8 y 9 corregidos y sin diferencias restantes. Nombres, tipos, Documentation, pertenencias y extremos conformes; imagen y XMI complementarios. Guía CU 0.1 En elaboración con revisión documental completada; únicamente materialización/contraste del Use Case y Association en futura vista temática pendientes. No hay cambios adicionales que trasladar a Visual Paradigm.

## 5. Revisión formal y contraste material

**Revisión vigente — 2026-11-19:** En revisión por ajuste de participante humano. Fuente y guía preparadas; pendiente contraste de XMI y JPG. Las evidencias anteriores con Usuario se conservan como antecedentes y no acreditan la nueva atribución a Gestor.



Fuentes vigentes contrastadas: CU-000 §25, DA-000 §19, DS-000 §§5/6.1/17, PRC-014 §§7.6/8.23–8.27/8.31–8.35/9.24–9.33, RF-000 (0.9 En revisión), DOM-002 (0.9 En revisión), DOM-003 (1.3 Consolidado), ARQ-000 §21.18, NOM-001 §14.4, NOM-002 y NOM-004. Las fuentes En revisión no se consolidan por esta evaluación.

RF-NOT-003 y RN-NOT-003/010 sustentan resolución de canal efectivo/destino y condiciones aplicables; preferencias personales y Configuracion respetan disponibilidad, restricciones y obligaciones. RF-NOT-005 y RN-NOT-005/009 conservan información e histórico individuales. RN-NOT-006 y RF-NOT-004 mantienen dependencias actuales del origen sin modificar otros objetivos automáticamente. DOM-003 §§10.10–10.12 conserva clasificación/estado general e individual diferenciados y canal/resultado opcionales según contexto; antes de realizar, canal efectivo obligatorio resuelto. No se fabrica destinatario o Resultado final.

PRC-014 separa envío, entrega, lectura y confirmación y prohíbe inferir entrega desde inicio o ausencia de error. Una actuación realizada que falla puede quedar correctamente registrada; información incierta conservada no demuestra realización. Fallo esencial de conservación posterior no borra hecho válido, vuelve al impedimento previo o autoriza repetición. Reintentos y hechos posteriores conservan tratamientos por delimitar. RN-SEG-001 y RN-AUD-001/002/003 sustentan autorización específica, histórico y trazabilidad. Tipo conserva apartados/hojas extensibles; un canal clasificatorio nuevo no incorpora automáticamente soporte técnico.

La colaboración del DS es conceptual y no impone proveedor universal, clase técnica, Timer, cola, bloqueo o rollback. Sus replies devuelven llamadas concretas; la información disponible de Realización de comunicación no representa entrega o respuesta futura del destinatario. CU previos conservan fronteras, sin include/extend obligatorio. No se detecta modificación necesaria de nombres o Documentation UML.

Evaluados **45 criterios de DS-000 §17: 44 conformes y uno no aplicable** (11), **sin pendientes materiales**. fav(6).xmi cierra las diferencias de extremos y confirma los criterios 25 y 43 el 2026-10-09. Revisión global completada; Consolidado 1.0.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Colaboración entre condiciones, realización y conservación aporta orden adicional al DA. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 identifica CU-040 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | PRC-014, RF-NOT-003/005, DOM y marcos identificados. |
| 4 | cuando se utilice documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y su contenido se valida frente a las fuentes vigentes responsables; | Conforme | Sin traslados históricos automáticos. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel conceptual o de análisis. |
| 6 | los participantes tienen responsabilidades comprensibles; | Conforme | Cinco participantes con responsabilidades comprensibles, sin clases técnicas. |
| 7 | los actores reutilizan el modelo UML vigente; | Conforme | XMI confirma Usuario derivado del único Actor canónico Usuario, con Documentation general preservada. |
| 8 | no se inventan clases, servicios, componentes o responsabilidades técnicas sin justificación; | Conforme | Lifelines conceptuales respaldadas por colaboración; sin proveedor universal. |
| 9 | los conceptos utilizados no se convierten automáticamente en lifelines; | Conforme | Canal y datos no se convierten automáticamente en lifelines. |
| 10 | los mensajes expresan intención adecuada al nivel representado; | Conforme | 17 mensajes expresan intención conceptual legible. |
| 11 | los self-messages están justificados por una interacción interna temporalmente relevante; | No aplicable | Sin self-message que evaluar. |
| 12 | los replies conceptuales representan respuestas directas y no simples mensajes en dirección contraria; | Conforme | Diez replies vinculados a llamada concreta con extremos inversos; cuatro alternativas responden solicitud inicial. |
| 13 | el orden temporal resulta comprensible; | Conforme | Condiciones antes de realización, información disponible antes de conservar y responder. |
| 14 | las alternativas relevantes están representadas cuando aportan claridad; | Conforme | Autorización, admisibilidad y suficiencia de conservación con alternativas propias. |
| 15 | los `alt`, `opt`, `loop` y demás Combined Fragments se utilizan conforme a su significado; | Conforme | Tres alt excluyentes anidados; sin loop o espera ficticia. |
| 16 | las guardas expresan condiciones funcionales comprensibles; | Conforme | Seis guardas funcionales comprensibles en tres pares. |
| 17 | los operandos funcionalmente vacíos no contienen mensajes artificiales de relleno; | Conforme | Todos los operandos tienen comportamiento real, sin relleno. |
| 18 | los fragmentos anidados pertenecen estructuralmente al operando correcto; | Conforme | fav(5).xmi confirma tres alt anidados y ambos eventos de cada mensaje en su operando esperado. |
| 19 | las repeticiones estructurales intencionadas se distinguen de duplicaciones accidentales; | Conforme | Dos impedimentos con motivos distintos; no duplicaciones accidentales. |
| 20 | los errores y excepciones significativos están correctamente diferenciados; | Conforme | Fallo del canal, impedimento previo e incertidumbre/conservación limitada diferenciados. |
| 21 | el Resultado funcional se mantiene diferenciado del estado efectivo, trazabilidad, incidencia y comunicación cuando corresponda; | Conforme | Información conservada no implica realización o entrega; fallo posterior no revierte hechos. |
| 22 | no se mezclan innecesariamente niveles conceptual, de diseño y técnico; | Conforme | No mezcla clases técnicas, protocolos o proveedores con análisis. |
| 23 | la trazabilidad con `CU`, `DA`, `PRC`, `RF`, reglas, `DOM`, `ARQ` o `ADR` resulta suficiente; | Conforme | Referencias CU/DA/PRC/RF/RN/DOM suficientes. |
| 24 | las transformaciones entre `CU`, `DA` y `DS` conservan el significado funcional sin exigir correspondencia uno a uno; | Conforme | Mensajes no transcriben nodos uno a uno; conservan significado de CU/DA. |
| 25 | la materialización UML no contradice la fuente canónica; | Conforme | fav(6).xmi confirma extremos correctos de interpretar y conservar información individual y su reply; nombres, tipos, Documentation y operandos coherentes con fuente. |
| 26 | los elementos existentes del modelo se reutilizan cuando corresponde; | Conforme | XMI confirma transición desde Actor Usuario existente; los participantes restantes expresan responsabilidades conceptuales. |
| 27 | no existe duplicidad injustificada de actores u otros elementos UML; | Conforme | XMI contiene un único Actor Usuario; la lifeline deriva de este Actor, sin duplicado de actor. |
| 28 | la representación no depende de tecnologías todavía no decididas; | Conforme | Sin dependencia de tecnología no decidida. |
| 29 | el diagrama aporta información adicional respecto de la especificación textual; | Conforme | Aclara respuesta disponible y orden de conservación, sin garantizar entrega. |
| 30 | la documentación necesaria para cada elemento UML está disponible durante su creación; | Conforme | Documentation de diagrama, participantes, fragmentos y mensajes disponible en guía. |
| 31 | la guía de construcción permite reproducir el diagrama mediante lectura lineal, sin búsquedas documentales repetitivas ni necesidad de memorizar códigos auxiliares; | Conforme | 17 pasos lineales; fragmentos se crean al llegar a primer mensaje y se amplían al introducir operandos. |
| 32 | todo mensaje y reply posee ubicación estructural explícita, aunque se encuentre a nivel principal; | Conforme | Ubicación explícita de todos los mensajes, incluido nivel principal. |
| 33 | todo mensaje y reply posee posición relativa suficiente respecto de mensajes y Combined Fragments vecinos; | Conforme | Pasos consecutivos y mapa identifican posición respecto de mensajes y fragmentos vecinos. |
| 34 | la ausencia de ubicación nunca se utiliza como convención implícita de `nivel principal`; | Conforme | No hay ubicación ausente como convención implícita. |
| 35 | cuando existan Combined Fragments, la guía incluye antes de su construcción un mapa visual textual completo de jerarquía, operandos, anidamientos y orden relativo; | Conforme | Mapa previo textual y Mermaid muestra jerarquía y orden. |
| 36 | el mapa visual utiliza nombres humanos y su sangría corresponde con la pertenencia estructural que deberá materializarse en Visual Paradigm; | Conforme | Nombres humanos y sangría coherente con pertenencia prevista. |
| 37 | cada Combined Fragment anidado identifica explícitamente padre, operando padre y posición relativa, sin depender de expresiones ambiguas; | Conforme | Tres fragmentos con padre/operando explícitos y creación antes de primer mensaje correspondiente. |
| 38 | toda referencia operativa a participantes, mensajes, replies, Combined Fragments u otros elementos utiliza su nombre humano y deja el código, cuando exista, como referencia auxiliar; | Conforme | Extremos y replies por nombres humanos; códigos solo auxiliares en fuente. |
| 39 | cada paso de construcción incorpora localmente la `Documentation` exacta y los datos de posición, origen/destino, guarda, anidamiento o tipo necesarios según el elemento; | Conforme | Documentation, tipo, extremos y ubicación locales en cada paso; fragmentos con operador/guardas al crearlos. |
| 40 | los checkpoints se agrupan en bloques amplios y significativos y describen con nombres humanos qué se comprueba; | Conforme | Guía agrupa checkpoints de condiciones, realización/conservación e impedimentos, con nombres humanos. |
| 41 | cuando la estructura sea suficientemente compleja, el XMI confirma la pertenencia estructural esperada; | Conforme | XMI confirma Condiciones del intento en [autorizado] y Conservación de información en [condiciones admisibles], con mensajes en operandos propios. |
| 42 | la apariencia gráfica no se utiliza como sustituto de la comprobación estructural cuando exista ambigüedad; | Conforme | Imagen revisada para legibilidad; fav(6).xmi confirma estructura y extremos corregidos, sin sustituir comprobación estructural por apariencia. |
| 43 | la materialización Visual Paradigm/XMI permanece trazable y coherente con la fuente canónica; | Conforme | fav(6).xmi confirma coherencia de materialización con fuente y guía, resueltas las dos diferencias de extremos; contraste material cerrado. |
| 44 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DS-017 y nombre estables; guía enlaza fuente. |
| 45 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Inventario DS e inventario lógico coordinados con Consolidado 1.0 y cierre material. |

Contraste material cerrado mediante fav(6).xmi, sin diferencias pendientes. Nombres y Documentation canónicos se mantienen. Revisión global cerrada el 2026-10-09; unidad Consolidada 1.0.

## 6. Contraste material inicial y corrección pendiente

Registro histórico; las correcciones quedaron resueltas en §7 y la consolidación en §8.

**Contraste material inicial de DS-017 2026-10-09:** revisados DS-017 — Realizar un intento de comunicación a un destinatario.jpg y fav(5).xmi. Confirmados cinco participantes, tres alt, seis guardas, 17 mensajes (siete síncronos y diez replies), nombres y Documentation de diagrama, lifelines conceptuales, fragmentos y mensajes, y pertenencia estructural de ambos extremos de cada mensaje a su operando esperado. La imagen es legible y el XMI confirma anidamiento, sin utilizar apariencia como sustituto de estructura. Dos diferencias materiales: interpretar y conservar información individual (paso 8) llega a Realización de comunicación y debe llegar a Información e histórico individual; devolver alcance de conservación (paso 9) sale de Realización de comunicación y debe salir de Información e histórico individual. Mantener Gestión del intento individual como origen del paso 8 y destino del paso 9, los tipos Synchronous Message y Reply Message respectivamente, y nombres, Documentation, numeración y pertenencia a Condiciones del intento [condiciones admisibles]. El reply del paso 9 responde a la llamada del paso 8. No repetir realización ni cambiar mensajes 6/7. Fuente y guía ya contienen extremos correctos; no cambia definición funcional. Criterios 18, 41 y 42 confirmados materialmente; 25 y 43 pendientes de corregir extremos y recontrastar exportación. DS y guía siguen 0.1 En revisión; contraste DA-039 cerrado. Pendientes cierre material DS y revisión global de unidad; no se declara consolidación.

## 7. Cierre del contraste material

Registro de la fase previa; la revisión global queda completada en §8.

**Cierre del contraste material de DS-017 2026-10-09:** fav(6).xmi confirma interpretar y conservar información individual desde Gestión del intento individual hacia Información e histórico individual (paso 8, Synchronous Message) y devolver alcance de conservación en sentido inverso (paso 9, Reply Message). Ambos eventos permanecen en Condiciones del intento [condiciones admisibles]. Recontrastados cinco participantes, tres alt anidados, seis guardas y 17 mensajes (siete síncronos y diez replies), con nombres, Documentation de diagrama/lifelines conceptuales/fragmentos/mensajes, tipos y extremos conformes, sin diferencias. La imagen anteriormente revisada aporta legibilidad y la nueva exportación confirma correcciones y estructura interna. No cambia definición funcional ni construcción canónica. Quedan resueltos los dos extremos pendientes y los criterios 25 y 43: DS-000 §17 contiene 44 criterios conformes documentalmente o materialmente y uno no aplicable (11), sin pendientes materiales. DA-039 mantiene su contraste cerrado. CU-040, DA-039, DS-017 y guías DA/DS continúan 0.1 En revisión, pendientes de revisión global y primera consolidación; guía CU mantiene materialización futura. Este cierre no declara consolidación.

## 8. Revisión global y primera consolidación

Revisión global completada el 2026-10-09 conforme a ARQ-000 §21.18 y NOM-001 §14.4, después de la fase diferenciada En revisión persistida. Comprobados propósito, alcance, estructura, coherencia interna y entre CU/DA/DS/guías, terminología, fuentes, dependencias, trazabilidad, enlaces y rutas, pendientes, estado, versión y fecha. Los 136 criterios literales y sus evidencias individuales se conservan: 128 conformes y ocho no aplicables, sin pendientes esenciales del objetivo delimitado.

Se mantiene el objetivo de un intento individual: autorización y condiciones actuales antes de realizar, canal efectivo y destino admisibles, interpretación de hechos conocidos o incertidumbre, conservación individual e histórico, y comunicación del alcance real. DA distingue impedimento previo de límites posteriores; DS conserva esa semántica mediante colaboración entre condiciones, realización e información histórica, sin correspondencia uno a uno con los nodos. Su Usuario deriva del Actor canónico existente, identificado en la transición del XMI; no hay un segundo Actor Usuario. Reply devuelve una llamada concreta, sin acreditar entrega por ausencia de error o desde la respuesta de realización.

RF-NOT-003/005, RN-NOT-003/005/009/010/011, DOM-003 §§10.10–10.12 y PRC-014 sustentan canal, contexto individual, estados, información y antecedentes. RF-NOT-004/RN-NOT-006 mantienen dependencias del origen y fronteras con CU-035/036/037/038/039; no se impone include/extend ni modificación automática de esos objetivos. Estado general e individual, envío/entrega/lectura/confirmación y resultado de intento/final permanecen diferenciados. Una ejecución fallida puede quedar correctamente conservada; conservar incertidumbre no demuestra ejecución. Fallo de conservación posterior no borra hechos ni autoriza repetición.

RN-SEG-001 y RN-AUD-001/002/003 conservan autorización específica, histórico funcional y trazabilidad. Tipo mantiene apartados semánticos diferenciados y hojas seleccionables ampliables sin código por opción compatible; nueva hoja de canal no aporta soporte técnico automáticamente. No se inventan clases técnicas, proveedor universal, Timer, cola, bloqueo o rollback. Reintentos y recepción de hechos posteriores conservan sus tratamientos por delimitar, sin introducir bucle automático o espera indefinida.

RF-000 y DOM-002 conservan su estado En revisión; este cierre no los consolida. DOM-003 conserva 1.3 Consolidado. Las fuentes y cierres anteriores no se reabren. No se declara cubierta toda comunicación ni RF-NOT-004 completo. La vista CU pendiente es materialización futura documentada y no un pendiente esencial del objetivo textual. El siguiente trabajo se seleccionará desde el inventario lógico y las fuentes vigentes antes de crear otro CU y valorar sus DA/DS. No se inicia agrupamiento UCD, clases, datos o implementación.

DA-039: contraste cerrado con imagen revisada y fav(3).xmi, 24 nodos, dos particiones, 28 flujos, cinco decisiones y dos Merge, sin diferencias. DS-017: imagen revisada y fav(6).xmi confirman cinco participantes, tres alt anidados, seis guardas y 17 mensajes (siete síncronos y diez replies), con extremos de los pasos 8 y 9 corregidos y sin diferencias restantes. Nombres, tipos, Documentation, pertenencias y extremos conformes; imagen y XMI complementarios.

No cambia comportamiento, nombres ni Documentation UML. Se actualizan referencias de estado desfasadas, navegación, versiones e inventarios.

## 9. Precisión compatible del reintento solicitado

**Precisión compatible 2026-10-09:** CU-040, DA-039, DS-017 y guías DA/DS pasan a 1.1 y mantienen Consolidado conforme a NOM-001 §14.5. La ejecución solicitada de un reintento se representa como una nueva actuación individual de CU-040, con condiciones actuales revalidadas e información propia separada históricamente. CU-041 conserva evaluación de procedencia sin ejecutar; CU-042 conserva información posterior sin otro intento. No se crea CU, DA o DS adicional ni se añade loop, participante, mensaje o nodo. Nombres y Documentation UML se conservan. Guía CU 0.1 En elaboración con revisión documental completada, pendiente únicamente de futura vista temática. El contraste de cobertura de ejecución solicitada queda cerrado en inventario §26.78; no se declara cubierta programación o ejecución automática de reintentos.

Revisión de impacto completada contra PRC-014 §§8.28–8.30/9.29–9.32, RF-NOT-003/005, RN-NOT-003/005/009/010/011, DOM-003 §§10.10–10.12, CU-041/042, NOM-001 §§14.5/14.6, ARQ-000 §21.18, CU-000 §25, DA-000 §19, DS-000 §§5/6.1/17 y NOM-002/004. Se precisa un recorrido ya contenido en resolución y validación de condiciones de la actuación individual, sin cambiar objetivo, Actor, disparador o resultados. Cambios compatibles: estado Consolidado conservado y versión menor 1.1; no se repite el ciclo de primera consolidación.

Impacto CU: granularidad y duplicación (criterios 7–10), condiciones/alternativas y resultados (12–17), fuentes y dominio (18–21), relaciones y límites (26–31), propagación/estado/terminología/pendientes (42–48). Impacto DA: condiciones/guardas (11–15), responsabilidades y resultados (20–30), fuente/guía/modelo/inventario (32–43). Impacto DS: admisibilidad antes de realización, participantes, orden, operandos y replies, información disponible e histórico, correspondencia entre fuente y guía. No cambia aplicabilidad de los criterios previos; tablas y evidencias de primera consolidación se conservan como registro histórico, complementadas por esta revisión de impacto.

Se compararon tablas canónicas de nodos y mensajes, citas de Documentation, nombres, guardas, extremos y pasos de creación con las copias anteriores a esta precisión: permanecen idénticos. Los contrastes materiales previos siguen aplicables a esa estructura (DA-039: 24 nodos y 28 flujos; DS-017: cinco participantes, tres alt y 17 mensajes, siete síncronos y diez replies). No se afirma una nueva exportación o nueva revisión material. Enlaces relativos y coordinación de índices e inventario comprobados. Los cierres históricos que indicaban tratamiento por delimitar quedan actualizados por esta precisión para la ejecución solicitada; demás objetivos mantienen fronteras. No se crean clases o implementación técnica.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.

**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
