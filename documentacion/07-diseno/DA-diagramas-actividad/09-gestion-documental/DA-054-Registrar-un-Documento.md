# DA-054 — Registrar un Documento

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-054 — Registrar un Documento.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-054 — Registrar un Documento |
| **Identificador** | DA-054 |
| **Versión** | 1.1 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-14 |
| **Última revisión** | 2026-10-14 |
| **Descripción** | Representa el registro autónomo de un Documento, diferenciando autorización, contexto, identidad previa, admisibilidad, equivalencia, revalidación y conservación de identidad, referencias, soporte e histórico exigibles sin ejecutar una acreditación. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-013 · CU-055 · DA-054 |
| **Dependencias** | RF-DOC-001/002/007/008/009 · RN-DOC-001/002/010/011/014/015/016 · RN-SEG-001 · RN-AUD-001/002/003 · RF-CFG-005 · RN-CFG-009 · DOM-003 §§10.5/10.6 y cierre D14 |
| **Palabras clave** | Documento, identidad documental, clasificación, soporte, Enlace, contexto, Fecha, conservación, histórico |

---

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Decisiones y convergencias](#3-decisiones-y-convergencias)
- [4. Estado y correspondencia material](#4-estado-y-correspondencia-material)
  - [4.1. Revisión visual y contraste XMI](#41-revisión-visual-y-contraste-xmi)
- [5. Revisión formal, global y primera consolidación](#5-revisión-formal-global-y-primera-consolidación)

---

## 1. Alcance y particiones

Nivel funcional o conceptual derivado de [CU-055](../../../05-casos-uso/CU-16-gestion-documental/CU-055-Registrar-un-Documento.md).

**Documentation exacta del diagrama:**

> Representa el registro autónomo de un Documento, diferenciando autorización, contexto, identidad previa, admisibilidad, equivalencia, revalidación y conservación de identidad, referencias, soporte e histórico exigibles sin ejecutar una acreditación.

**Partición Gestor — Documentation exacta:**

> Representa a quien solicita y precisa un registro documental autónomo bajo contexto de gestión y autorización específicos, sin actuar como emisor oficial o acreditador por defecto.

**Partición Sistema — Documentation exacta:**

> Representa identificación, recuperación de contexto, comparación de identidad, admisibilidad, equivalencia/revalidación y conservación de Documento, soporte/referencias e histórico exigibles sin ejecutar acreditación.

## 2. Nodos y recorrido canónico

Referencias auxiliares documentales fuera de nombres y Documentation.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Inicia una actuación de registro documental autónomo bajo contexto de gestión verificable. | N02 — Solicitar registro de un Documento |
| N02 | Gestor · Action | Solicitar registro de un Documento | Solicita conservar un Documento por necesidad documental propia sin concluir acreditación, cumplimiento o emisión oficial. | N03 — Identificar necesidad documental y ámbito |
| N03 | Sistema · Action | Identificar necesidad documental y ámbito | Identifica finalidad y ámbito de registro para comprobar acceso específico, sin crear sujetos o asumir que no existe Documento previo. | N04 — ¿Está autorizado el registro documental? |
| N04 | Sistema · Decision Node | ¿Está autorizado el registro documental? | Distingue autorización efectiva para actuación y ámbito real de ausencia o indeterminación, sin permiso universal de gestión. | [sí] N05 — Precisar propuesta y finalidad documental; [no] N23 — Reunir impedimentos de registro documental |
| N05 | Gestor · Action | Precisar propuesta y finalidad documental | Precisa identidad, clasificación, referencia/procedencia, modalidad y datos temporales/contextuales pertinentes sin equiparar Documento a fichero obligatorio. | N06 — Recuperar contexto y referencias documentales |
| N06 | Sistema · Action | Recuperar contexto y referencias documentales | Recupera clasificación/contrato, contexto, modalidad, soporte/localización, relaciones y Fechas pertinentes para valorar suficiencia sin inventar información esencial. | N07 — ¿Es suficiente el contexto de registro? |
| N07 | Sistema · Decision Node | ¿Es suficiente el contexto de registro? | Comprueba necesidad documental autónoma y propuesta/contexto esencial interpretables, sin suplir clasificación, soporte o referencias exigibles por supuestos. | [sí] N08 — Comparar identidad documental previa y contexto; [no] N23 — Reunir impedimentos de registro documental |
| N08 | Sistema · Action | Comparar identidad documental previa y contexto | Contrasta identidad y significado con Documentos existentes y ámbito real; nombre, contenido aparente, fichero, ruta o contexto adicional no prueban por sí solos identidad distinta. | N09 — ¿Es inequívoca la identidad documental? |
| N09 | Sistema · Decision Node | ¿Es inequívoca la identidad documental? | Comprueba identidad suficientemente sustentada y ausencia de contradicción esencial, sin fusionar o deduplicar automáticamente por etiqueta o ubicación. | [sí] N10 — Valorar admisibilidad del registro propuesto; [no] N23 — Reunir impedimentos de registro documental |
| N10 | Sistema · Action | Valorar admisibilidad del registro propuesto | Valora contenido, clasificación, modalidad, Fechas y relaciones pertinentes del conjunto y distingue registro nuevo/equivalente de edición, sustitución o vínculo de identidad previa. | N11 — ¿Es admisible la propuesta como registro documental? |
| N11 | Sistema · Decision Node | ¿Es admisible la propuesta como registro documental? | Comprueba conjunto sustentado y actuación de registro legítima; información esencial desconocida, componente incompatible o mantenimiento ajeno impide aplicarla como registro nuevo. | [sí] N12 — ¿Ya está conservado el registro equivalente completo?; [no] N23 — Reunir impedimentos de registro documental |
| N12 | Sistema · Decision Node | ¿Ya está conservado el registro equivalente completo? | Comprueba identidad, significado, clasificación, referencia/procedencia, Fechas y soporte/contexto pertinentes; igual etiqueta o ruta no acredita equivalencia completa. | [sí] N13 — Conservar trazabilidad de registro equivalente; [no] N14 — Revalidar contexto e identidad antes del registro |
| N13 | Sistema · Action | Conservar trazabilidad de registro equivalente | Conserva solicitud y registro equivalente completo verificado sin duplicar identidad por ubicación o uso ni ejecutar mantenimiento adicional. | N19 — Reunir Documento nuevo o registro equivalente |
| N14 | Sistema · Action | Revalidar contexto e identidad antes del registro | Antes de crear, comprueba ámbito/autorización, propuesta, contexto, clasificación y existencia/identidad documental actuales, sin sobrescribir cambios intervenidos. | N15 — ¿Sigue siendo admisible crear el Documento propuesto? |
| N15 | Sistema · Decision Node | ¿Sigue siendo admisible crear el Documento propuesto? | Comprueba continuidad de propuesta nueva; aparición de registro previo, cambio relevante o indeterminación impide creación bajo condiciones anteriores sin duplicar o ampliar alcance. | [sí] N16 — Registrar identidad documental nueva; [no] N23 — Reunir impedimentos de registro documental |
| N16 | Sistema · Action | Registrar identidad documental nueva | Conserva una identidad nueva permitida con clasificación y referencias pertinentes independientes de ubicación, sin acreditar requisitos por el registro. | N17 — Conservar contenido, referencias y contexto documental |
| N17 | Sistema · Action | Conservar contenido, referencias y contexto documental | Conserva fundamento, contenido, soporte/localización y relaciones/Fechas exigibles dentro del alcance, sin presentar mera propuesta o referencia incompleta como resultado completo. | N18 — Preservar identidad y usos históricos del Documento |
| N18 | Sistema · Action | Preservar identidad y usos históricos del Documento | Preserva identidad y utilizaciones históricas exigibles independientemente de Auditoria y ubicaciones actuales, sin reescribir acreditaciones o generar reconocimiento/cumplimiento. | N19 — Reunir Documento nuevo o registro equivalente |
| N19 | Sistema · Merge Node | Reunir Documento nuevo o registro equivalente | Reúne registro nuevo o equivalente como alternativas sin concurrencia antes de comprobar conservación exigible. | N20 — ¿Se ha conservado el alcance documental exigible? |
| N20 | Sistema · Decision Node | ¿Se ha conservado el alcance documental exigible? | Comprueba identidad, clasificación, fundamento y referencias/soporte/contexto e histórico o trazabilidad exigibles, diferenciando completitud de parcialidad, fallo o indeterminación esenciales. | [sí] N21 — Comunicar Documento y alcance conservados; [no] N22 — Comunicar límites de conservación documental |
| N21 | Sistema · Action | Comunicar Documento y alcance conservados | Comunica identidad nueva o equivalente y alcance realmente conservados sin afirmar aceptación, vigencia, acreditación, cumplimiento o emisión oficial. | N26 — Fin |
| N22 | Sistema · Action | Comunicar límites de conservación documental | Comunica alcance conocido y límites esenciales sin afirmar registro completo, ausencia absoluta de cambios, rollback o reparación automática. | N26 — Fin |
| N23 | Sistema · Merge Node | Reunir impedimentos de registro documental | Reúne falta de autorización, contexto insuficiente, identidad ambigua, propuesta inadmisible o pérdida de sustento antes de crear como alternativas previas al registro. | N24 — Conservar motivo de registro documental impedido |
| N24 | Sistema · Action | Conservar motivo de registro documental impedido | Conserva motivo y trazabilidad permitidos sin crear, fusionar o sobrescribir Documento ni ejecutar mantenimiento o acreditación automáticamente. | N25 — Comunicar registro documental impedido |
| N25 | Sistema · Action | Comunicar registro documental impedido | Comunica impedimento y límites permitidos sin atribuir Documento nuevo conservado o decisiones probatorias no realizadas. | N26 — Fin |
| N26 | Sistema · Activity Final Node | Fin | Finaliza con Documento y alcance conservados, límites de conservación o registro impedido, sin extender resultado a acreditación u otros objetivos. | Sin salida |

## 3. Decisiones y convergencias

Siete decisiones: autorización, suficiencia, identidad inequívoca, admisibilidad de registro, equivalencia completa, continuidad antes de crear y conservación exigible. Registro de identidad no acredita requisito; comparación no deduce identidad sólo por nombre o ubicación. Registro ordinario sin segundo paso de confirmación impuesto.

Gestor contiene Inicio, solicitud y precisión 1/2/5. Sistema contiene restantes. Revalida 14/15 antes de registrar 16. Merge 19 recibe nuevo/equivalente desde 13/18; Merge 23 reúne cinco impedimentos de 4/7/9/11/15. Tres comunicaciones 21/22/25 alcanzan Fin 26. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sin Fork/Join, bucle, espera o cancelación independiente definidos.

## 4. Estado y correspondencia material

**Primera consolidación 2026-10-14:** CU-055, DA-054 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17, 25, 26 y 36). Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste de Use Case y Association en futura vista temática pendientes. DS evaluado sin nuevo identificador. Mantenimiento de Documento, relaciones y Enlaces conserva sus objetivos por delimitar; acreditación de requisitos permanece en CU-013.


### 4.1. Revisión visual y contraste XMI

**Contraste material cerrado 2026-10-14:** imagen DA-054 — Registrar un Documento.jpg y fav(20261014-105116).xmi de esta entrega. Confirmados 26 nodos, dos particiones, 32 Control Flows, siete Decision Nodes, dos Merge Nodes y catorce guardas. Nombres, tipos, Documentation exacta de diagrama, particiones y nodos, pertenencias, extremos y guardas coinciden con fuente y guía; sin diferencias pendientes. Flujos sin nombre y sin elementos estructurales adicionales o duplicados.

Gestor contiene Inicio, solicitud y precisión de propuesta en pasos 1/2/5, tanto visualmente como por pertenencia real en XMI. Sistema contiene los demás nodos. Revalidación 14/15 antes de registro 16. Merge 19 recibe nuevo/equivalente desde 13/18; Merge 23 reúne cinco impedimentos desde 4/7/9/11/15. Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. Sólo salidas de Decision Nodes tienen guarda sí/no; Recuperar contexto y referencias documentales hacia ¿Es suficiente el contexto de registro? no lleva guarda.

Las tres comunicaciones terminales de pasos 21/22/25 llegan al mismo Fin 26 mediante Control Flows sin nombre ni guarda. Sin Fork/Join, bucle, espera o cancelación independiente. Imagen legible, nombres completos, guardas visibles, recorridos identificables y cruces diferenciados de convergencias. No se requieren ajustes gráficos o estructurales.

Documentation mantiene identidad documental independiente de ubicación, clasificación/soporte/contexto pertinentes y equivalencia completa sin duplicación por contexto o localización. Registro no concluye aceptación, vigencia, acreditación, reconocimiento, cumplimiento o emisión oficial. Documento, Enlace y decisiones del elemento asociado permanecen diferenciados; revalidación previa a creación y conservación exigible separada de mera propuesta. Parcialidad no acredita registro completo ni borrado de lo válido. No mecanismo de almacenamiento, descarga, fusión o validación externa impuesto.

CU, fuente DA y guía DA permanecen 0.1 En elaboración. Pendientes revisión formal/global, fase En revisión persistida y primera consolidación. Guía CU con materialización/contraste en futura vista temática pendiente independiente. DS reevaluado sin colaboración temporal adicional suficientemente definida que justifique otro identificador; ausencia de sistema externo no es el motivo único. No quedan cambios pendientes en Visual Paradigm para este DA. Imagen y XMI se conservan como evidencias aportadas, sin modificación. Grupos CU-16-gestion-documental y DA 09-gestion-documental conservados; no traslado de CU-013/DA-012/DS-012.


**Cierre formal 2026-10-14:** fase En revisión completada; 1.0 Consolidado. Registros anteriores reflejan etapas previas sustituidas por este cierre.


## 5. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-14 según CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §§14.4/14.5, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. Fase 0.1 En revisión persistida antes de primera consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuentes/guías/modelo, referencias, enlaces/rutas, dependencias, terminología, ejemplos, fechas, estados, trazabilidad y pendientes. Criterios literales con evidencia individual; revisión documental diferenciada de materialización futura de CU.

RF-DOC-001/007 y RN-DOC-010/011 respalda identidad documental conservada e independiente de ubicación. Registro autónomo concretado por CU-055 por necesidad documental propia, aun sin acreditación en curso. Solicitud, propuesta y revalidación no se atribuyen como procedimiento ya detallado en RF. Gestor canónico según CU-000 §9.5 bis bajo autorización específica RN-SEG-001 de ámbito real; sin administrador obligatorio, permiso universal, nuevo Actor Documento/Enlace/emisor/contexto o aprobador adicional. No PRC inventado.

CU-013 §2.1/§3 conserva acreditación de requisito e incorporación/utilización de evidencia dentro de ese objetivo. No separar esos pasos por defecto, imponer CU-055 como requisito previo/include o crear otro CU de registrar Acreditacion por el título de RF-DOC-010. Registro documental propio obtiene identidad reutilizable, sin concluir validez, vigencia, suficiencia probatoria, aceptación, acreditación, reconocimiento o cumplimiento. Documento conserva identidad; Enlace localiza; AcreditacionEvidencia conserva participación; Acreditacion conserva conclusión. Las decisiones del elemento asociado siguen en sus fuentes. CU-013/DA-012/DS-012 no se trasladan ni se reabren por esta unidad.

Propuesta concreta conserva identidad/significado, clasificación, referencia/procedencia y Fechas cuando correspondan. Identidad no se deduce sólo de nombre, etiqueta, fichero, contenido aparentemente igual, ruta/URL o clave técnica. D14 exige tipoDocumento mediante Tipo, sin clase TipoDocumento independiente. RF-CFG-005/RN-CFG-009 requiere rama/anclaje, elemento asociado y clasificación admisible, distinguiendo agrupadores/hojas y otros nodos con descendientes sólo si contrato lo permite; no profundidad universal o actividad como validez universal. Opciones futuras compatibles por catálogo/reglas sin código por opción; etiquetas entre ramas pueden coincidir sin fusionar identidades. No inventar catálogo, política o sujetos para salvar insuficiencia esencial.

RF-DOC-001/009, RN-DOC-016 y DOM-003 §10.5/D14 diferencia identidad y modalidades de soporte/localización. Documento no exige fichero digital, PDF, escaneo, descarga o almacenamiento concreto. Referencia física/externa admitida exige información suficiente para su modalidad/contexto; no presentar soporte esencial insuficiente como registro completo. Enlace con exactamente un elemento asociado y cero/múltiples Enlaces por elemento asociado, clasificación propia y sin Fecha obligatoria por defecto. Información inicial pertinente puede acompañar registro; mantenimiento autónomo de Enlaces no se ejecuta implícitamente. Cambio/pérdida/inaccesibilidad posterior no borra identidad o usos históricos, aunque limite uso futuro. Identidad, disponibilidad y validez contextual distintas.

Documento y Acreditacion pueden conservar cero/múltiples Fecha funcionales, independientes. No heredar Fechas de acreditación, soporte o Enlace, ni emisión/caducidad/timestamp universal. Naturaleza y precisión pertinente sin validez temporal global por registro. RF-DOC-002/008, RN-DOC-002 y D14 permite relaciones heterogéneas iniciales necesarias/admitidas para finalidad, con autorización/contexto, sin exigir un requisito para cada Documento o vincularlo a todos los sujetos. Misma identidad utilizable en varios contextos sin duplicación; representación física aplazada. No superclases/entidades Documentable, Enlazable, Evidencia, DocumentoContexto, VersionDocumento, DocumentoOficial o clases paralelas fuera de D14.

Comparación identifica Documento previo inequívoco y propuesta admisible. Registro equivalente completo conserva trazabilidad sin crear duplicado o cambio ficticio; comparar identidad/significado, clasificación, referencia/procedencia, Fechas, modalidad/soporte y contexto pertinentes, no sólo etiqueta/ruta. Identidad ambigua/contradictoria impide sin fusión automática. Edición, sustitución o incorporación de vínculo/Enlace a identidad previa pertenece a otro mantenimiento y no se presenta como registro nuevo. No reescribir evidencia anterior para hacerla equivalente. Propuesta conjunta: componente esencial incompatible/desconocido impide conjunto sin crear sólo partes aceptables por defecto.

Revalidar ámbito/autorización, propuesta/contexto, clasificación y existencia/identidad actuales antes de crear. Aparición de registro previo, cambio relevante o indeterminación impide creación por propuesta anterior, sin duplicar/sobrescribir o ampliar. Registro ordinario sin segundo paso de confirmación impuesto; sin bucle, espera, bloqueo, transacción o rollback. Sólo decisiones llevan guarda; acciones de recuperación/comparación no incorporan alternativas falsas por anotación técnica.

RN-DOC-011/014/015 y RN-AUD-001/002/003 conserva identidad, fundamentos, referencias y usos históricos independientes de Auditoria y ubicación actual; no reescribir acreditaciones previas ni generar reconocimiento/cumplimiento. Conservación por referencias/valores suficientes sin copia/versionado íntegros obligatorios. Propuesta, creación y conservación diferenciadas; comprobar alcance realmente conservado. Parcialidad/fallo/indeterminación no acredita completitud. Comunicar límite no satisface obligación esencial ni demuestra ausencia absoluta de cambios, rollback o reparación automática. Conservar lo válido e identificar otras actuaciones sin ejecutarlas. Incidencia de comunicación no borra identidad válida o reinterpreta histórico. RF-DOC-005 contextual si identidad oficial exigible; no Gestor emisor o Documento oficial por defecto.

DA-054 conserva siete decisiones, dos Merge y tres resultados terminales. Guía de 26 pasos con Documentation junto al elemento y 32 conexiones al existir extremos por referencia auxiliar/nombre completo; códigos fuera de textos UML. Sin concurrencia, cancelación/no confirmación independiente, interrupción o notas UML que evaluar. Criterios DA 17/25/26/36 no aplicables por esos motivos. Contraste visual y XMI cerrado sin ajustes de modelo; fuente no se modifica para acomodar construcción diferente.

DS reevaluado según DS-000 §§5/6.1: solicitud/propuesta, comparación de identidad, revalidación y conservación ordenadas en DA, sin colaboración temporal adicional suficientemente definida. No inventar repositorio, almacenamiento, descarga o validador externo para justificar lifelines. Ausencia de sistema externo no excluye DS; reevaluar ante interacción directa de aportantes o mensajes relevantes entre responsabilidades. Sin nuevo identificador. Guía CU con revisión documental cerrada: Gestor, Use Case, Association y Documentation coincidentes sin acreditar materialización futura.

Rutas verificadas: CU-16-gestion-documental, DA 09-gestion-documental, guías por tipo. Índices/panel coordinados: 54 DA en nueve grupos, uno en gestión documental. Grupos creados con objetivo propio, sin carpetas vacías futuras, renumeración o cambios de paquetes del modelo. RF-000 y DOM-002 mantienen En revisión; DOM-003 Consolidado. Cierres anteriores conservados. Fuera acreditación, validación universal, emisión, mantenimiento general de identidad/Enlaces/relaciones, sustitución/renovación, políticas ausentes, creación de sujetos, permisos nuevos y almacenamiento técnico. Sin agrupamientos, clases, datos o implementación. Ningún pendiente esencial del objetivo delimitado.

Contraste material cerrado 2026-10-14 con imagen DA-054 — Registrar un Documento.jpg y fav(20261014-105116).xmi: 26 nodos, dos particiones, 32 Control Flows, siete decisiones, dos Merge y catorce guardas. Nombres, tipos, Documentation, pertenencias, extremos y guardas conformes. Gestor contiene 1/2/5; Sistema restantes. Revalida 14/15 antes de registro 16. Merge 19 recibe 13/18; Merge 23 impedimentos de 4/7/9/11/15. Tres comunicaciones 21/22/25 llegan al Fin 26. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sólo salidas de Decision Nodes tienen guarda; recuperación de contexto hacia suficiencia sin guarda. Imagen legible y XMI sin diferencias; sin cambios pendientes en Visual Paradigm.

Este cierre sustituye estados y pendientes anteriores de la unidad; registros materiales permanecen como antecedentes. Nombres, Documentation, particiones y conexiones conservados. Actualización documental sin reconstrucción del diagrama.

Evaluados **43 criterios: 39 conformes y cuatro no aplicables**.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Identidad previa, admisibilidad, equivalencia y conservación justifican DA. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 enlaza CU-055 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | CU-055 §7 identifica fuentes RF/RN/DOM y marcos. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | Fuentes actuales contrastadas; ninguna construcción histórica importada automáticamente. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Análisis coherente con D14 sin mecanismo de almacenamiento impuesto. |
| 7 | las actividades tienen un significado claro; | Conforme | Acciones distinguen precisar, comparar, revalidar, registrar y conservar. |
| 8 | la granularidad resulta coherente; | Conforme | 26 nodos; sin acción por dato o soporte documental. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | Documentation de diagrama, particiones y nodos coincide en XMI aportado. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía proporciona Documentation exacta junto al elemento al crearlo. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Siete decisiones: autorización, suficiencia, identidad, admisibilidad, equivalencia, continuidad y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU-055 §2 concreta controles con RF-DOC-001/007 y RN-DOC-010/011. |
| 13 | las guardas expresan condiciones semánticas y comprensibles; | Conforme | Catorce guardas sí/no conformes; recuperación de contexto no lleva guarda. |
| 14 | no se utilizan identificadores auxiliares artificiales cuando puede expresarse directamente el significado funcional; | Conforme | Nombres y Documentation legibles sin códigos auxiliares. |
| 15 | las alternativas relevantes están representadas; | Conforme | Registro nuevo/equivalente, impedimento y conservación limitada representados. |
| 16 | los `Merge Node` representan convergencia de alternativas; | Conforme | Merge 19 recibe 13/18; Merge 23 cinco impedimentos de 4/7/9/11/15. |
| 17 | los `Fork Node` y `Join Node` se utilizan únicamente cuando existe concurrencia real; | No aplicable | Sin Fork/Join: no concurrencia definida que evaluar. |
| 18 | las convergencias se diferencian correctamente de las sincronizaciones; | Conforme | Merge como convergencias alternativas sin sincronización. |
| 19 | la concurrencia no anticipa mecanismos técnicos de implementación; | Conforme | Sin concurrencia, bloqueo o transacción técnica anticipados. |
| 20 | las particiones aportan claridad sobre responsabilidades; | Conforme | Gestor contiene Inicio/solicitud/precisión 1/2/5; Sistema restantes. |
| 21 | las particiones no convierten automáticamente responsabilidades conceptuales en clases o componentes; | Conforme | Particiones conceptuales no imponen clases o servicios. |
| 22 | los actores y demás elementos existentes del modelo se reutilizan cuando representan realmente el mismo concepto; | Conforme | Gestor canónico reutilizado en guía; sin Actor específico por objetivo. |
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | Documento/Enlace/emisor/contexto no son Actores nuevos. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Identidad ambigua, insuficiencia, mantenimiento ajeno o cambio antes de crear impiden. |
| 25 | las cancelaciones se diferencian de los fallos; | No aplicable | Sin cancelación o no confirmación independiente definida que evaluar. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | Sin interrupción definida; tres comunicaciones llegan al Fin ordinario. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Tres resultados derivados de identidad, admisibilidad y conservación comprobada. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Solicitud o creación no acredita registro completo ni requisito satisfecho. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | Propuesta, existencia previa, creación y conservación efectivas diferenciadas. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Fallo de conservación/comunicación no borra lo válido o reinterpreta histórico. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin hash, descarga, validación externa, almacenamiento o rollback impuestos. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | CU/RF/RN/DOM trazables; DS evaluado y sin PRC inventado. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | 26 pasos, Documentation junto al elemento y 32 conexiones por nombre de extremos. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Guía progresiva por contexto, identidad/admisibilidad y conservación/convergencias. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen legible, guardas visibles, cruces diferenciados y tres llegadas al Fin. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | Sin notas UML que evaluar. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | fav(20261014-105116).xmi comprueba tipos, textos, pertenencias, extremos y guardas. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Imagen complementa XMI; revisión visual registrada en §4.1. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente y modelo coinciden: 26 nodos, dos particiones y 32 flujos. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen y XMI identificados en fuente §4.1 y guía §3.1. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Aclara identidad independiente, equivalencia y conservación sin acreditación automática. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-054 estable en 09-gestion-documental con identidad propia. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario coordinados: 54 DA, nueve grupos y uno en gestión documental. |


**Ajuste terminológico 2026-10-14:** se adopta «elemento asociado» y, para procesos que utilizan información o Resultados, «proceso asociado». Cambio editorial compatible; identidad, comportamiento, autorización, multiplicidades y estados documentales conservados. Los contrastes con imágenes/XMI anteriores corresponden a los textos de la versión entonces revisada. Pendiente trasladar los nuevos nombres y Documentation a los elementos ya materializados y contrastar su correspondencia textual; para elementos aún no construidos, utilizar esta versión. No se modifican estructuras o conexiones.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
