# DA-077 — Registrar una Configuracion específica

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-077 — Registrar una Configuracion específica.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-077 — Registrar una Configuracion específica |
| **Identificador** | DA-077 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-20 |
| **Última revisión** | 2026-10-20 |
| **Descripción** | Representa el registro de una Configuracion específica mediante autorización, contexto suficiente, propuesta inicial, valoración de reglas y garantías, correspondencia de identidad, confirmación, revalidación y conservación, distinguiendo nuevo perfil, perfil ya registrado, no confirmación, impedimento y límites de conservación sin asignaciones implícitas. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-023 · CU-052 · CU-076 · CU-077 · CU-078 · DA-077 |
| **Dependencias** | RF-ORG-002 · RF-CFG-001/002/004 · RN-ORG-003/004 · RN-CFG-001/002/007/008 · RN-SEG-001/002 · RN-AUD-001/002/003 · DOM-003 §§7.10–7.12/12.1–12.3 |
| **Palabras clave** | Configuracion específica, valores propios, valores heredados, fallback, alcance compartido, por defecto, histórico |

---

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Correspondencia y estado](#4-correspondencia-y-estado)
  - [4.1. Contraste XMI y pendientes materiales](#41-contraste-xmi-y-pendientes-materiales)
  - [4.2. Corrección de Fin y cierre estructural](#42-corrección-de-fin-y-cierre-estructural)
  - [4.3. Revisión visual y cierre material](#43-revisión-visual-y-cierre-material)
- [5. Revisión formal y global](#5-revisión-formal-y-global)

---

## 1. Alcance y particiones

Nivel funcional o conceptual derivado de [CU-078](../../../05-casos-uso/CU-09-tipos-configuracion/CU-078-Registrar-una-Configuracion-especifica.md).

**Documentation exacta del diagrama:**

> Representa el registro de una Configuracion específica mediante autorización, contexto suficiente, propuesta inicial, valoración de reglas y garantías, correspondencia de identidad, confirmación, revalidación y conservación, distinguiendo nuevo perfil, perfil ya registrado, no confirmación, impedimento y límites de conservación sin asignaciones implícitas.

**Partición Administrador del Sistema — Documentation exacta:**

> Representa a quien solicita y precisa la identidad, finalidad, ámbito y contenido inicial permitido de una Configuracion específica, confirma o no confirma su propuesta y recibe el resultado bajo autorización administrativa específica.

**Partición Sistema — Documentation exacta:**

> Representa la recuperación de general y reglas pertinentes, valoración del perfil propuesto, comprobación de identidad y correspondencia, revalidación, registro del contenido inicial permitido y conservación del resultado y fundamento histórico sin asignar Empresas.

## 2. Nodos y recorrido canónico

Referencias auxiliares fuera de Name y Documentation UML.

| Referencia | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Administrador del Sistema · Initial Node | Inicio | Inicia una actuación administrativa para registrar una Configuracion específica distinta de general 1, sin cambiar asignaciones o editar perfiles existentes. | N02 — Solicitar registro de una Configuracion específica |
| N02 | Administrador del Sistema · Action | Solicitar registro de una Configuracion específica | Solicita registrar un perfil funcional específico y expresa necesidad, finalidad y ámbito pretendidos, sin asumir exclusividad empresarial o asignación automática. | N03 — Identificar necesidad y ámbito del perfil propuesto |
| N03 | Sistema · Action | Identificar necesidad y ámbito del perfil propuesto | Identifica contexto administrativo, finalidad y alcance de la solicitud para comprobar facultad específica de registro; no deduce permiso universal del Actor ni crea una nueva general. | N04 — ¿Está autorizado el registro del perfil específico? |
| N04 | Sistema · Decision Node | ¿Está autorizado el registro del perfil específico? | Comprueba autorización administrativa para iniciar el registro dentro del ámbito solicitado; su suficiencia frente a la propuesta concreta se vuelve a valorar antes de crear. | [sí] N05 — Recuperar general y definiciones pertinentes; [no] N27 — Reunir impedimentos del registro |
| N05 | Sistema · Action | Recuperar general y definiciones pertinentes | Recupera general 1, significado y condiciones de variación de los valores pertinentes, referencias, garantías y contexto disponible de perfiles existentes; no copia toda general ni usa un perfil anterior como plantilla implícita. | N06 — ¿Es suficiente el contexto para definir el perfil? |
| N06 | Sistema · Decision Node | ¿Es suficiente el contexto para definir el perfil? | Comprueba que general y fuentes pertinentes permiten interpretar identidad, contenido inicial, origen y límites del perfil propuesto; falta o ambigüedad esencial impide continuar sin inventar reglas. | [sí] N07 — Precisar identidad y contenido inicial del perfil; [no] N27 — Reunir impedimentos del registro |
| N07 | Administrador del Sistema · Action | Precisar identidad y contenido inicial del perfil | Precisa identidad funcional, finalidad, ámbito, fundamento y conjunto inicial permitido de valores propios. No exige particularizar todos los valores ni un número arbitrario; no incorpora asignación de Empresa, clonación o mantenimiento de opciones de Tipo. | N08 — Valorar definición inicial y garantías del perfil |
| N08 | Sistema · Action | Valorar definición inicial y garantías del perfil | Valora conjuntamente identidad, contenido propio y ausencia, referencias, variación permitida, origen general pertinente, dependencias y autorización del alcance. Falso o cero válidos no son ausencia. Habilitación requiere admisión expresa y valores por defecto no crean hechos. Si interviene Rol por defecto exige aptitud y garantía según RN-SEG-002. No edita general o perfiles existentes. | N09 — ¿Es admisible la definición inicial del perfil? |
| N09 | Sistema · Decision Node | ¿Es admisible la definición inicial del perfil? | Comprueba propuesta inicial coherente y sustentada, referencias aptas, límites y garantías preservables y alcance autorizado. No acepta sólo piezas de un conjunto incompatible ni presume realizada una actuación indispensable ajena a este objetivo. | [sí] N10 — Comprobar identidad y correspondencia del perfil; [no] N27 — Reunir impedimentos del registro |
| N10 | Sistema · Action | Comprobar identidad y correspondencia del perfil | Contrasta identidad, finalidad, ámbito, contenido propio o ausencia, origen, referencias y fundamento con perfiles existentes. Igual nombre o valor efectivo no demuestra identidad; tampoco justifica duplicarla. Distingue perfil ya registrado de nueva identidad sustentada sin fusionar perfiles de evolución independiente. Si no puede determinarse la correspondencia, el recorrido no acredita novedad y debe seguir la alternativa sin alta hacia comprobación de resultado con ese límite conservado. | N11 — ¿Está sustentada una identidad nueva del perfil? |
| N11 | Sistema · Decision Node | ¿Está sustentada una identidad nueva del perfil? | Comprueba si la propuesta corresponde inequívocamente a una nueva identidad específica justificada. Sí permite presentar el alta; no lleva a conservar la correspondencia existente o su límite conocido, sin crear o fusionar perfiles. La comprobación posterior diferencia correspondencia acreditada de ambigüedad esencial. | [no] N12 — Conservar correspondencia del perfil sin nueva alta; [sí] N13 — Presentar propuesta inicial del perfil específico |
| N12 | Sistema · Action | Conservar correspondencia del perfil sin nueva alta | Conserva referencia y fundamento del mismo perfil ya existente o el límite conocido cuando la identidad no puede determinarse suficientemente, sin crear duplicado ni modificar contenido. No considera idénticos perfiles sólo por nombre o valores actuales y no asigna Empresas; la comprobación posterior sólo acredita correspondencia si es suficiente. | N21 — Reunir perfil nuevo o ya registrado |
| N13 | Sistema · Action | Presentar propuesta inicial del perfil específico | Presenta identidad, finalidad, ámbito y contenido inicial permitidos, valores propios o ausentes y origen general pertinente antes de confirmar. Explicita que el registro no asigna Empresas ni materializa referencias o concede capacidades. | N14 — Confirmar o no confirmar registro del perfil |
| N14 | Administrador del Sistema · Action | Confirmar o no confirmar registro del perfil | Expresa confirmación o no confirmación de la propuesta inicial concreta presentada; confirmar no crea aún el perfil, elude garantías o autoriza actuaciones diferentes. | N15 — ¿Se confirma el registro del perfil específico? |
| N15 | Administrador del Sistema · Decision Node | ¿Se confirma el registro del perfil específico? | Distingue confirmación explícita de la propuesta concreta de no confirmación dentro de la actuación actual, sin espera indefinida o aprobación adicional inventada. | [sí] N16 — Revalidar identidad y definición inicial del perfil; [no] N25 — Conservar no confirmación del registro |
| N16 | Sistema · Action | Revalidar identidad y definición inicial del perfil | Revalida propuesta confirmada, correspondencia con perfiles aparecidos durante la preparación, general pertinente, referencias, reglas, garantías y autorización antes de crear. No sobrescribe perfiles existentes ni sustituye silenciosamente la identidad o contenido confirmados. | N17 — ¿Sigue siendo admisible el nuevo registro? |
| N17 | Sistema · Decision Node | ¿Sigue siendo admisible el nuevo registro? | Comprueba que la identidad sigue siendo nueva, la definición inicial permanece sustentada y el alcance confirmado es admisible. Cambio relevante, nueva correspondencia o indeterminación esencial impide crear en esta actuación sin convertirla en edición o reutilización automática. | [sí] N18 — Registrar el perfil específico propuesto; [no] N27 — Reunir impedimentos del registro |
| N18 | Sistema · Action | Registrar el perfil específico propuesto | Registra únicamente la nueva identidad específica y el conjunto inicial permitido, confirmado y aún admisible. No crea otra general, asigna Empresas, mantiene opciones de Tipo, clona perfiles o materializa relaciones efectivas. | N19 — Conservar definición inicial y origen del perfil |
| N19 | Sistema · Action | Conservar definición inicial y origen del perfil | Conserva identidad y definición inicial propias, presencia o ausencia de valores, origen general pertinente, referencias, finalidad, fundamento y alcance; distingue intento de registro de conservación comprobada. | N20 — Conservar histórico del registro del perfil |
| N20 | Sistema · Action | Conservar histórico del registro del perfil | Conserva resultado y condiciones o referencias necesarias para interpretar el registro y sus antecedentes, independientemente de Auditoria. No reescribe hechos anteriores ni exige versionar íntegramente general o todas las futuras resoluciones. | N21 — Reunir perfil nuevo o ya registrado |
| N21 | Sistema · Merge Node | Reunir perfil nuevo o ya registrado | Reúne como alternativas el nuevo perfil registrado y la referencia al mismo perfil previamente existente antes de comprobar conservación suficiente; no sincroniza recorridos concurrentes. | N22 — ¿Se ha conservado el resultado exigible del perfil? |
| N22 | Sistema · Decision Node | ¿Se ha conservado el resultado exigible del perfil? | Comprueba identidad y definición nueva o correspondencia existente, origen, referencias, fundamento y trazabilidad o histórico exigibles. Ambigüedad de identidad, parcialidad o indeterminación esenciales no acreditan registro nuevo ni correspondencia completa. | [sí] N23 — Comunicar perfil y alcance conservados; [no] N24 — Comunicar límites de conservación del perfil |
| N23 | Sistema · Action | Comunicar perfil y alcance conservados | Comunica si se conservó un nuevo perfil específico o se identificó el mismo perfil ya registrado, con alcance real y referencias permitidas. No afirma asignación de Empresas, exclusividad, concesión de acceso o materialización de valores por defecto. | N30 — Fin |
| N24 | Sistema · Action | Comunicar límites de conservación del perfil | Comunica alcance conocido y límites esenciales de identidad, correspondencia, definición o conservación sin afirmar registro completo, ausencia absoluta de efectos o rollback automático; conserva lo conocido dentro del acceso permitido. | N30 — Fin |
| N25 | Sistema · Action | Conservar no confirmación del registro | Conserva respuesta y trazabilidad permitida de no confirmación sin registrar la propuesta, alterar otros perfiles o tratarla como reversión de un alta aplicada. | N26 — Comunicar registro no confirmado |
| N26 | Sistema · Action | Comunicar registro no confirmado | Comunica que la propuesta no fue confirmada y no se ejecuta en esta actuación, diferenciándola de impedimento y conservación limitada. | N30 — Fin |
| N27 | Sistema · Merge Node | Reunir impedimentos del registro | Reúne como alternativas la falta de autorización o contexto, la definición inadmisible y la pérdida de sustento tras confirmar antes de crear; no representa concurrencia. | N28 — Conservar motivo del registro impedido |
| N28 | Sistema · Action | Conservar motivo del registro impedido | Conserva motivo y trazabilidad permitidos sin registrar la nueva identidad, modificar otra o reparar automáticamente general, referencias, reglas o asignaciones. | N29 — Comunicar registro impedido |
| N29 | Sistema · Action | Comunicar registro impedido | Comunica impedimento y límites de información permitidos, sin declarar que una solicitud creó el perfil o que una Empresa cambió de configuración. | N30 — Fin |
| N30 | Sistema · Activity Final Node | Fin | Finaliza con perfil nuevo o ya registrado y alcance conservados, conservación limitada, no confirmación o registro impedido, sin extender resultado a asignación de Empresas u otros objetivos. | Sin salida |

## 3. Decisiones y convergencias

30 nodos, dos particiones, 36 Control Flows, siete decisiones, dos Merge y 14 guardas sí/no. Administrador del Sistema posee N01/N02/N07/N14/N15; Sistema los otros 25 nodos. N21 reúne N12/N20; N27 recibe impedimentos N04/N06/N09/N17. N11 sí lleva a N13 y no a N12: no poder sustentar novedad no autoriza crear; N22 diferencia correspondencia conservada de identidad ambigua con conservación limitada. La guarda [no] de N15 conduce a N25 y después a N26. Las cuatro comunicaciones N23/N24/N26/N29 llegan al Fin N30. Cada Action tiene una entrada y una salida; Inicio ninguna entrada y Fin ninguna salida. Sin Fork/Join, bucle, concurrencia o espera.

Decisiones: autorización N04, contexto N06, admisibilidad inicial N09, identidad nueva sustentada N11, confirmación N15, continuidad de nueva alta N17 y conservación N22. Flujos sin nombre; sí/no son guardas y no etiquetas del flujo. No hay rama excluyente propio/heredado: el perfil puede resolver ambos orígenes según sus valores.

## 4. Correspondencia y estado

**Primera consolidación 2026-10-20 (§26.280):** CU-078, DA-077 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida (§26.279), contraste estructural cerrado (§26.278), revisión visual completada y dictamen formal/global final. CU: 48 criterios, 45 conformes y tres no aplicables (27/28/43). DA: 43 criterios, 40 conformes y tres no aplicables (17/26/36); resueltos los pendientes 35/38/39. Veinte comprobaciones específicas y 17 aspectos de gobierno conformes. Guía CU 0.1 En elaboración con revisión documental completada y materialización/contraste en futura vista temática útil pendientes. DS evaluado sin nuevo identificador.


### 4.1. Contraste XMI y pendientes materiales

**Contraste XMI 2026-10-20 (§26.277):** fav(8).xmi confirma 30 nodos, dos particiones, 36 Control Flows, siete decisiones, dos Merge y 14 guardas. Tipos, nombres, pertenencias, extremos semánticos/gráficos y guardas conformes. Documentation de diagrama, ambas particiones y 29 de 30 nodos conforme. Única omisión detectada en XMI: Documentation del Activity Final Node Fin (N30), ya definida en fuente y paso 30 de la guía. Contraste estructural pendiente de confirmar esa corrección.

**Corrección material en Visual Paradigm, sin modificar el texto canónico:** seleccionar el Fin existente, abrir Documentation e introducir el texto ya previsto:

> Finaliza con perfil nuevo o ya registrado y alcance conservados, conservación limitada, no confirmación o registro impedido, sin extender resultado a asignación de Empresas u otros objetivos.

No crear otro Fin ni alterar las cuatro llegadas desde N23/N24/N26/N29. Exportar XMI actualizado para comprobar la incorporación.

La imagen adjunta DA-077 — Registrar una Configuracion específica.jpg no quedó disponible y no se ha leído. Revisión visual pendiente de recibirla; XMI no sustituye imagen. No se afirma legibilidad, distribución gráfica, visibilidad de guardas o ausencia de cruces ambiguos sin esa evidencia.

CU-078, DA-077 y guías mantienen 0.1 En elaboración. Pendientes corrección y recontraste XMI de Fin, revisión visual, revisión formal/global, fase En revisión y primera consolidación. Sin cambios funcionales, nodos o flujos nuevos; guía CU con futura vista temática independiente y DS evaluado sin nuevo identificador.


### 4.2. Corrección de Fin y cierre estructural

**Corrección XMI confirmada 2026-10-20 (§26.278):** fav(9).xmi incorpora la Documentation exacta de Fin (N30) y resuelve la omisión de §26.277. Recontrastados 30 nodos, dos particiones, 36 Control Flows, siete decisiones, dos Merge y 14 guardas: nombres, tipos, Documentation de diagrama, particiones y todos los nodos, pertenencias, extremos semánticos/gráficos y guardas conformes, sin diferencias estructurales pendientes.

Cerrado únicamente el contraste estructural XMI. La imagen DA-077 — Registrar una Configuracion específica.jpg no quedó disponible y no se ha leído; revisión visual pendiente. No se acredita legibilidad o distribución gráfica mediante el XMI. CU-078, DA-077 y guías conservan 0.1 En elaboración; pendientes revisión visual, revisión formal/global, fase En revisión y primera consolidación. Guía CU con futura vista temática independiente. No quedan correcciones de estructura o Documentation pendientes en el XMI revisado.

El pendiente de introducir Documentation en Fin de la sección anterior queda resuelto; se conserva el registro previo como antecedente. No crear otro Fin ni repetir la corrección. Las cuatro comunicaciones N23/N24/N26/N29 alcanzan el Fin existente N30 y éste no tiene salida. Sin cambios funcionales o de recorrido.



### 4.3. Revisión visual y cierre material

**Contraste material completo:** revisada visualmente DA-077 — Registrar una Configuracion específica(1).jpg junto a fav(9).xmi. Imagen legible, acciones y decisiones identificables, guardas visibles, ramas de identidad nueva o correspondencia, no confirmación e impedimentos distinguibles. Cruces con puentes diferenciados de conexiones; dos convergencias y cuatro comunicaciones terminales hacia el mismo Fin se siguen sin ambigüedad relevante. Coincide con la fuente y estructura de 30 nodos, dos particiones, 36 flujos, siete decisiones, dos Merge y 14 guardas, sin ajustes pendientes.

La Documentation no tiene que aparecer dibujada en la imagen: la de Fin y la de los demás elementos queda comprobada en el XMI. La imagen acredita legibilidad y recorridos; el XMI acredita Documentation, tipos, pertenencias, extremos y guardas. La omisión de Fin de fav(8).xmi ya se resolvió en fav(9).xmi y no se vuelve a exigir esa corrección. El fallo previo de disponibilidad de la imagen queda superado al leer correctamente el archivo (1); el sufijo automático no constituye error documental.

Evidencias: imagen sha256 `35b0d960d8aa8dd6f53ededdbb4d061f8fc30b347a43e097a9d637c40afa9df8`; fav(9).xmi sha256 `fd633f2d365c6316fda4ab5174152169e619bfb9c3205b768a41e2cc57e4deed`. Contraste circunscrito a DA-077; no revisión integral de los restantes diagramas del XMI.


## 5. Revisión formal y global

**Primera consolidación 2026-10-20 (§26.280):** CU-078, DA-077 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida (§26.279), contraste estructural cerrado (§26.278), revisión visual completada y dictamen formal/global final. CU: 48 criterios, 45 conformes y tres no aplicables (27/28/43). DA: 43 criterios, 40 conformes y tres no aplicables (17/26/36); resueltos los pendientes 35/38/39. Veinte comprobaciones específicas y 17 aspectos de gobierno conformes. Guía CU 0.1 En elaboración con revisión documental completada y materialización/contraste en futura vista temática útil pendientes. DS evaluado sin nuevo identificador.

Fuentes y matrices específicas/globales en CU-078 §10. Matriz actual con los tres pendientes visuales de §26.279 resueltos mediante imagen (1), junto al XMI conforme; material completo §4.3.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Identidad nueva frente a correspondencia, controles y conservación justifican DA. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 enlaza CU-078 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | Cabecera y CU §7 identifican DOM/RF/RN y marcos responsables. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | Apoyo histórico subordinado a fuentes vigentes; sin traslado de antiguos atributos o cardinalidades. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Responsabilidades funcionales sin diseño físico anticipado. |
| 7 | las actividades tienen un significado claro; | Conforme | 30 nodos con acciones distintas de precisar, valorar, comprobar identidad, registrar y conservar. |
| 8 | la granularidad resulta coherente; | Conforme | Sin nodo por valor o Empresa; dos Merge reúnen alternativas con significado propio. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | Documentation de todos los nodos conforme en fav(9).xmi, incluido Fin corregido. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía coloca Documentation junto a cada paso; omisión de Fin detectada y corregida antes de consolidar. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Siete decisiones reales: autorización, contexto, admisibilidad, nueva identidad, confirmación, continuidad y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU §2 y DOM/RF/RN justifican controles sin inventar facultades universales o reglas físicas de unicidad. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | 14 guardas sí/no; N11 sí presenta nuevo registro y no conserva correspondencia sin alta. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | N01–N30 son referencias documentales; nombres y Documentation expresan significado. |
| 15 | las alternativas relevantes están representadas; | Conforme | Nuevo perfil, correspondencia existente, incertidumbre sin alta, no confirmación e impedimentos representados. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | N21 reúne N12/N20; N27 recibe cuatro impedimentos N04/N06/N09/N17. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin Fork/Join ni concurrencia definidos que evaluar. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Merge reúne alternativas sin sincronización; cuatro comunicaciones alcanzan Fin. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | Sin mecanismos concurrentes o transaccionales anticipados. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | N01/N02/N07/N14/N15 pertenecen a Administrador; otros 25 a Sistema, comprobado en XMI. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Particiones no imponen clases, servicios o componentes. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Guías exigen reutilización de conceptos canónicos y de los elementos propios en otras vistas. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | Sin Actor Empresa/Configuracion o nuevos servicios inventados. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Impedimentos previos van a N27; incertidumbre de correspondencia o conservación limitada a N24 tras N22. |
| 25 | las cancelaciones se diferencian de los fallos; | Conforme | No confirmación N25/N26 separada de impedimento y conservación limitada; no reversión de registro aplicado. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | Sin interrupción definida; Fin ordinario desde cuatro comunicaciones. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | N23/N24/N26/N29 derivan de controles y resultado efectivamente acreditado. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Solicitar o confirmar no acredita que el perfil se haya registrado y conservado. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | N18 intenta registrar; N19/N20 conservan y N22 comprueba resultado exigible. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Límites no se convierten en ausencia absoluta de efectos ni rollback supuesto. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin algoritmo físico de identidad, bloqueo, transacción, tabla o copia íntegra impuestos. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | CU §7 y §§26.275–26.278 trazan fuentes y frontera; PRC no inventado y DS evaluado. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | Guía aporta tipo, nombre, partición, posición, Documentation y extremos/guardas junto al paso pertinente. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | 30 pasos secuenciales por bloques, comprobación inicial y corrección estructural de Fin registradas. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen (1) legible; recorridos, guardas, ramas, convergencias y cuatro llegadas a Fin distinguibles sin ambigüedad relevante. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | Sin notas UML que evaluar; comportamiento en nodos y flujos. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | fav(9).xmi comprueba tipos, pertenencias, Documentation, extremos semánticos/gráficos y guardas. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Imagen revisada directamente junto a fav(9).xmi; la Documentation se acredita en XMI y no se exige visible en el dibujo. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente, guía, estructura XMI y representación visual coinciden; 30 nodos y 36 flujos, sin correcciones pendientes. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen (1), fav(8)/fav(9).xmi, corrección de Fin y hashes trazados en §§4.1–4.3. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Aclara identidad nueva sustentada, correspondencia y conservación limitada sin duplicar perfiles por incertidumbre. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-077 estable en 04-tipos-y-configuracion, con CU-078 como fuente propia. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario reflejan Consolidado; 77 DA y ocho en tipos/configuración. |


Sin cambio funcional o UML adicional durante este cierre. Los estados y pendientes anteriores quedan como histórico sustituido por este dictamen. CU-023 mantiene asignaciones, CU-052 opciones de Tipo y CU-076/077 valores de perfiles existentes; sus estados y contenidos no cambian. RF-000/DOM-002 siguen 0.9 En revisión. Sin clases, atributos, métodos, tablas, datos de carga o implementación; DC-031 pausado.

**Primera consolidación 2026-10-20 (§26.280):** CU-078, DA-077 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida (§26.279), contraste estructural cerrado (§26.278), revisión visual completada y dictamen formal/global final. CU: 48 criterios, 45 conformes y tres no aplicables (27/28/43). DA: 43 criterios, 40 conformes y tres no aplicables (17/26/36); resueltos los pendientes 35/38/39. Veinte comprobaciones específicas y 17 aspectos de gobierno conformes. Guía CU 0.1 En elaboración con revisión documental completada y materialización/contraste en futura vista temática útil pendientes. DS evaluado sin nuevo identificador.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
