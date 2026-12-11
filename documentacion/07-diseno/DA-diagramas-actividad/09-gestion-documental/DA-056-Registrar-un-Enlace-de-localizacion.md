# DA-056 — Registrar un Enlace de localización

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-056 — Registrar un Enlace de localización.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-056 — Registrar un Enlace de localización |
| **Identificador** | DA-056 |
| **Versión** | 1.1 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-14 |
| **Última revisión** | 2026-10-14 |
| **Descripción** | Representa el registro autónomo de un Enlace de localización, diferenciando autorización, elemento asociado único, suficiencia, correspondencia contextual, admisibilidad, equivalencia, revalidación y conservación de función y referencia sin sustituir identidad del recurso. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-013 · CU-055 · CU-056 · CU-057 · DA-056 |
| **Dependencias** | RF-DOC-009 · RN-DOC-016 · RN-DOC-010/011/014/015 · RN-SEG-001 · RN-AUD-001/002/003 · RF-CFG-005 · RN-CFG-009 · DOM-003 §§10.5/10.6 y cierre D14 |
| **Palabras clave** | Enlace, localización, elemento asociado único, clasificación funcional, equivalencia contextual, conservación, histórico |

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

Nivel funcional o conceptual derivado de [CU-057](../../../05-casos-uso/CU-16-gestion-documental/CU-057-Registrar-un-Enlace-de-localizacion.md).

**Documentation exacta del diagrama:**

> Representa el registro autónomo de un Enlace de localización, diferenciando autorización, elemento asociado único, suficiencia, correspondencia contextual, admisibilidad, equivalencia, revalidación y conservación de función y referencia sin sustituir identidad del recurso.

**Partición Gestor — Documentation exacta:**

> Representa a quien solicita y precisa una localización para un elemento asociado existente bajo autorización de gestión específica, sin actuar como proveedor o acreditador por defecto.

**Partición Sistema — Documentation exacta:**

> Representa identificación de elemento asociado y contexto, clasificación, correspondencia, admisibilidad, equivalencia y revalidación, y conservación de localización e histórico exigibles sin validar el recurso por defecto.

## 2. Nodos y recorrido canónico

Referencias auxiliares documentales fuera de nombres y Documentation.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Inicia un registro autónomo de localización bajo contexto de gestión verificable. | N02 — Solicitar registro de un Enlace de localización |
| N02 | Gestor · Action | Solicitar registro de un Enlace de localización | Solicita conservar una localización para un elemento asociado existente sin concluir acceso, validez o acreditación del recurso. | N03 — Identificar elemento asociado y necesidad de localización |
| N03 | Sistema · Action | Identificar elemento asociado y necesidad de localización | Identifica elemento asociado, necesidad y alcance para comprobar facultad de registro, sin crear elemento asociado o recurso ni asumir ausencia de Enlaces previos. | N04 — ¿Está autorizado registrar el Enlace para el elemento asociado? |
| N04 | Sistema · Decision Node | ¿Está autorizado registrar el Enlace para el elemento asociado? | Distingue autorización efectiva sobre actuación, elemento asociado y alcance de ausencia o indeterminación, sin permiso universal o acceso externo automático. | [sí] N05 — Precisar función y localización propuestas; [no] N23 — Reunir impedimentos de registro del Enlace |
| N05 | Gestor · Action | Precisar función y localización propuestas | Precisa función y referencia de localización para un único elemento asociado, con datos de modalidad y alcance pertinentes sin imponer URL, descarga o Fecha propia. | N06 — Recuperar elemento asociado, clasificación y referencias previas |
| N06 | Sistema · Action | Recuperar elemento asociado, clasificación y referencias previas | Recupera contexto del elemento asociado, contrato y rama de clasificación funcional junto con localizaciones anteriores pertinentes, sin inventar información esencial. | N07 — ¿Es suficiente el contexto de localización? |
| N07 | Sistema · Decision Node | ¿Es suficiente el contexto de localización? | Comprueba elemento asociado existente, necesidad autónoma y propuesta esencial interpretables, sin suplir clasificación, referencia o reglas exigibles por supuestos. | [sí] N08 — Comparar elemento asociado, recurso y referencias anteriores; [no] N23 — Reunir impedimentos de registro del Enlace |
| N08 | Sistema · Action | Comparar elemento asociado, recurso y referencias anteriores | Contrasta elemento asociado, función, recurso y localización con referencias previas; mismo destino o etiqueta no demuestra equivalencia contextual ni identidad funcional. | N09 — ¿Es inequívoca la correspondencia de la localización? |
| N09 | Sistema · Decision Node | ¿Es inequívoca la correspondencia de la localización? | Comprueba elemento asociado único y correspondencia suficientemente sustentada de la referencia en su alcance, sin inferir identidad, fusionar o reasignar por URL o nombre. | [sí] N10 — Valorar función y localización según el contexto; [no] N23 — Reunir impedimentos de registro del Enlace |
| N10 | Sistema · Action | Valorar función y localización según el contexto | Valora clasificación, modalidad, referencia y exigencias del elemento asociado como conjunto, separando registro de mantenimiento y de conclusiones sobre acceso, validez y uso probatorio. | N11 — ¿Es admisible la propuesta como registro de Enlace? |
| N11 | Sistema · Decision Node | ¿Es admisible la propuesta como registro de Enlace? | Comprueba propuesta contextual sustentada; función incompatible, datos esenciales desconocidos o mantenimiento ajeno impide aplicarla como registro nuevo. | [sí] N12 — ¿Ya está conservado un Enlace equivalente completo?; [no] N23 — Reunir impedimentos de registro del Enlace |
| N12 | Sistema · Decision Node | ¿Ya está conservado un Enlace equivalente completo? | Comprueba mismo elemento asociado, función, recurso, localización y condiciones pertinentes realmente conservados; otro elemento asociado o antecedente retirado no acredita equivalencia actual. | [sí] N13 — Conservar trazabilidad de Enlace equivalente; [no] N14 — Revalidar elemento asociado y propuesta antes del registro |
| N13 | Sistema · Action | Conservar trazabilidad de Enlace equivalente | Conserva solicitud y equivalencia contextual completa verificada sin duplicar referencia, reactivar antecedentes o alterar Enlaces previos. | N19 — Reunir Enlace nuevo o equivalente |
| N14 | Sistema · Action | Revalidar elemento asociado y propuesta antes del registro | Antes de crear, comprueba elemento asociado, función, localización, contrato, referencias previas, autorización y alcance actuales sin sobrescribir cambios intervenidos. | N15 — ¿Sigue siendo admisible crear el Enlace propuesto? |
| N15 | Sistema · Decision Node | ¿Sigue siendo admisible crear el Enlace propuesto? | Comprueba continuidad de propuesta nueva; aparición de referencia previa, cambio relevante o indeterminación impide aplicar condiciones anteriores sin duplicar o reasignar. | [sí] N16 — Registrar Enlace nuevo con un único elemento asociado; [no] N23 — Reunir impedimentos de registro del Enlace |
| N16 | Sistema · Action | Registrar Enlace nuevo con un único elemento asociado | Conserva un Enlace nuevo permitido para exactamente un elemento asociado con clasificación funcional, sin sustituir identidad del recurso o afirmar su acceso y validez. | N17 — Conservar función, localización y fundamento del Enlace |
| N17 | Sistema · Action | Conservar función, localización y fundamento del Enlace | Conserva referencia, función, alcance y fundamento exigibles según modalidad y elemento asociado, sin atribuir completitud a mera propuesta o datos esenciales incompletos. | N18 — Preservar referencias previas e identidad e histórico funcionales |
| N18 | Sistema · Action | Preservar referencias previas e identidad e histórico funcionales | Preserva Enlaces anteriores, identidad del elemento asociado y recurso y usos históricos exigibles independientemente de Auditoria y disponibilidad actual, sin reescribir evidencias o conclusiones. | N19 — Reunir Enlace nuevo o equivalente |
| N19 | Sistema · Merge Node | Reunir Enlace nuevo o equivalente | Reúne registro nuevo o equivalente como alternativas sin concurrencia antes de comprobar conservación exigible. | N20 — ¿Se ha conservado el alcance de localización exigible? |
| N20 | Sistema · Decision Node | ¿Se ha conservado el alcance de localización exigible? | Comprueba elemento asociado único, clasificación, referencia, fundamento y alcance e histórico o trazabilidad exigibles, diferenciando completitud de parcialidad, fallo o indeterminación esenciales. | [sí] N21 — Comunicar Enlace y alcance conservados; [no] N22 — Comunicar límites de conservación del Enlace |
| N21 | Sistema · Action | Comunicar Enlace y alcance conservados | Comunica Enlace nuevo o equivalente y alcance realmente conservados sin afirmar accesibilidad, vigencia, oficialidad, aceptación o acreditación del recurso. | N26 — Fin |
| N22 | Sistema · Action | Comunicar límites de conservación del Enlace | Comunica alcance conocido y límites esenciales sin afirmar registro completo, ausencia absoluta de cambios, rollback o reparación automática. | N26 — Fin |
| N23 | Sistema · Merge Node | Reunir impedimentos de registro del Enlace | Reúne falta de autorización, contexto insuficiente, correspondencia ambigua, propuesta inadmisible o pérdida de sustento antes de crear como alternativas previas al registro. | N24 — Conservar motivo de registro del Enlace impedido |
| N24 | Sistema · Action | Conservar motivo de registro del Enlace impedido | Conserva motivo y trazabilidad permitidos sin crear, editar, retirar o reasignar Enlaces ni reparar elemento asociado o recurso automáticamente. | N25 — Comunicar registro del Enlace impedido |
| N25 | Sistema · Action | Comunicar registro del Enlace impedido | Comunica impedimento y límites permitidos sin atribuir Enlace nuevo conservado o conclusiones de acceso, validez y acreditación no realizadas. | N26 — Fin |
| N26 | Sistema · Activity Final Node | Fin | Finaliza con Enlace y alcance conservados, límites de conservación o registro impedido sin extender resultado a validez, acceso u otros objetivos. | Sin salida |

## 3. Decisiones y convergencias

Siete decisiones: autorización, suficiencia, correspondencia inequívoca, admisibilidad de registro, equivalencia completa, continuidad antes de crear y conservación exigible. Correspondencia no supone acceso o validez del recurso. Registro ordinario sin segundo paso de confirmación.

Gestor contiene Inicio, solicitud y precisión 1/2/5; Sistema restantes. Revalida 14/15 antes de registrar 16. Merge 19 recibe nuevo/equivalente desde 13/18; Merge 23 reúne cinco impedimentos desde 4/7/9/11/15. Tres comunicaciones 21/22/25 alcanzan Fin 26. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sin Fork/Join, bucle, espera o cancelación independiente definidos.

## 4. Estado y correspondencia material

**Primera consolidación 2026-10-14:** CU-057, DA-056 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17, 25, 26 y 36). Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste de Use Case y Association en futura vista temática pendientes. DS evaluado sin nuevo identificador. Edición, retirada, sustitución y reasignación de Enlaces conservan objetivos por delimitar; CU-055, CU-056 y CU-013 mantienen sus fronteras y cobertura.


### 4.1. Revisión visual y contraste XMI

**Contraste material cerrado 2026-10-14:** imagen DA-056 — Registrar un Enlace de localización.jpg y fav(20261014-164108).xmi de esta entrega. Confirmados 26 nodos, dos particiones, 32 Control Flows, siete Decision Nodes, dos Merge Nodes y catorce guardas. Nombres, tipos, Documentation exacta de diagrama, particiones y nodos, pertenencias, extremos y guardas coinciden con fuente y guía; sin diferencias pendientes. Flujos sin nombre y sin elementos estructurales adicionales o duplicados.

Gestor contiene Inicio, solicitud y precisión de propuesta en pasos 1/2/5, tanto visualmente como por pertenencia real en XMI. Sistema contiene los demás nodos. Revalidación 14/15 antes de registro 16. Merge 19 recibe nuevo/equivalente desde 13/18; Merge 23 reúne cinco impedimentos desde 4/7/9/11/15. Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. Sólo salidas de Decision Nodes tienen guarda sí/no; Recuperar elemento asociado, clasificación y referencias previas hacia ¿Es suficiente el contexto de localización? no lleva guarda.

Las tres comunicaciones terminales de pasos 21/22/25 llegan al mismo Fin 26 mediante Control Flows sin nombre ni guarda. Sin Fork/Join, bucle, espera o cancelación independiente. Imagen legible, nombres completos, guardas visibles, recorridos identificables y cruces diferenciados de convergencias. No se requieren ajustes gráficos o estructurales.

Documentation mantiene elemento asociado único y clasificación funcional según contexto, referencia de localización suficiente y equivalencia completa sin unicidad global por destino. Mismo destino admite Enlaces distintos para elementos asociados distintos; antecedente retirado o sustituido no se reactiva automáticamente. Registro no concluye acceso, validez, vigencia, oficialidad, aceptación, acreditación o cumplimiento. Localización, identidad de elemento asociado/recurso y decisiones probatorias permanecen diferenciadas; revalidación antes de crear y conservación exigible separada de mera propuesta. No Fecha propia universal, herencia temporal o clases paralelas impuestos. Parcialidad no acredita registro completo ni borrado de lo válido. Referencias previas e histórico funcional preservados independientemente de Auditoria y acceso actual, sin mecanismo de almacenamiento, descarga o validación externa obligatorio.

CU, fuente DA y guía DA permanecen 0.1 En elaboración. Pendientes revisión formal/global, fase En revisión persistida y primera consolidación. Guía CU con materialización/contraste en futura vista temática pendiente independiente. DS reevaluado sin colaboración temporal adicional suficientemente definida que justifique otro identificador; ausencia de sistema externo no es el motivo único. No quedan cambios pendientes en Visual Paradigm para este DA. Imagen y XMI se conservan como evidencias aportadas, sin modificación. Grupos CU-16-gestion-documental y DA 09-gestion-documental conservados; no traslado de CU-013/DA-012/DS-012.


**Cierre formal 2026-10-14:** fase En revisión completada; 1.0 Consolidado. Registros anteriores reflejan etapas previas sustituidas por este cierre.


## 5. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-14 según CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §§14.4/14.5, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. Fase 0.1 En revisión persistida antes de primera consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuentes/guías/modelo, referencias, enlaces/rutas, dependencias, terminología, ejemplos, fechas, estados, trazabilidad y pendientes. Criterios literales con evidencia individual; revisión documental diferenciada de materialización futura de CU.

RF-DOC-009 y RN-DOC-016 fundamentan localización de ficheros, carpetas, recursos externos, páginas web u otras ubicaciones admitidas, con clasificación por función mediante Tipo. DOM-003 cierre D14 confirma exactamente un elemento asociado por instancia de Enlace, cero/múltiples Enlaces por elemento asociado heterogéneo y separación entre localización, identidad documental y decisiones de acreditación/evidencia. CU concreta solicitud ordinaria y controles de registro sin atribuir procedimiento detallado al RF. No PRC o aprobador inventados.

Gestor canónico conforme a CU-000 §9.5 bis bajo autorización efectiva RN-SEG-001 sobre actuación, elemento asociado y alcance real, incluidas Empresas pertinentes. Consultar una referencia no habilita todo registro o acceso externo. Ámbito/autorización/reglas esenciales desconocidos impide actuación afirmativa sin política o permisos ficticios. Elemento asociado, recurso, proveedor y Enlace son sujetos, no Actores nuevos; no Administrador obligatorio por tratarse de gestión transversal. Intervención directa de otros agentes debe sustentarse en su propio objetivo e interacción.

Una propuesta autónoma para un elemento asociado existente e inequívoco, función y localización interpretables; no crear elemento asociado, Documento, fichero, carpeta o recurso para habilitar registro. Elementos asociados heterogéneos según contratos sin limitar a Documento. Separar elemento asociado, elemento/recurso y referencia de localización; igual destino, URL/ruta, nombre o clave técnica no demuestra identidad funcional, correspondencia o equivalencia. Ambigüedad/contradicción esencial impide sin fusión, reparación o reasignación. No exigir identidad documental a toda página/carpeta o recurso heterogéneo.

D14 clasifica tipoEnlace mediante Tipo, sin clase TipoEnlace independiente. Función y elemento asociado determinan rama/apartado/contrato; no derivarla automáticamente de protocolo, extensión o nombre, ni sustituir tipoDocumento, función de evidencia o Resultado de Acreditacion. RF-CFG-005/RN-CFG-009 distingue descripción general, anclaje, agrupadores y hojas admitidas, otros nodos sólo cuando contrato permita; sin profundidad o catálogo cerrado. Opciones compatibles futuras por catálogo/reglas sin código por opción, sin atribuir nueva capacidad al añadir etiqueta. Etiquetas iguales entre ramas mantienen identidad/contexto distinto; no duplicar misma opción dentro de ámbito de selección. Nodo existente/disponible no acredita admisibilidad universal. Clasificación/contrato esenciales ausentes impide, sin administrar Tipo aquí.

Modalidad y referencia suficientes según elemento asociado; no URL universal, normalización, protocolo, hash, índices, descarga o almacenamiento impuestos. Registrar conserva localización, no acredita existencia, accesibilidad actual, validez, vigencia, oficialidad o suficiencia probatoria. Sin comprobación remota universal ni permiso de acceso automático. Si elemento asociado exige disponibilidad/correspondencia comprobables, valorar exigencia y límites con fundamento suficiente. Inaccesibilidad conocida puede coexistir con referencia conservable cuando se admita, sin presentar completitud ante información esencial ausente. Pérdida/cambio posterior de acceso no elimina identidad ni usos históricos.

Cada Enlace tiene un elemento asociado; mismo destino puede figurar en Enlaces distintos para elementos asociados distintos sin unicidad global de URL/ruta/nombre o instancia compartida entre elementos asociados. Equivalencia actual completa exige elemento asociado, función, recurso/referencia y condiciones/alcance realmente conservados. Otro elemento asociado, etiqueta coincidente o antecedente retirado/sustituido/desconocido no basta. No reactivar o editar antecedente para hacerlo equivalente ni crear duplicación contextual. Registrar nuevo Enlace no retira, sustituye, mueve o reasigna referencias anteriores. No estado o versión técnicos universales impuestos.

RN-DOC-016 no exige Fecha propia universal; no timestamp, caducidad, versión o herencia temporal de Documento/Acreditacion. Datos temporales sólo por necesidad funcional o regla contextual pertinente, con naturaleza/precisión y fundamento interpretables. RN-DOC-010/011/014/015 contextual y RN-AUD-001/002/003 preserva identidad, referencias anteriores y usos/evidencia efectivamente empleados independientemente de Auditoria y acceso actual, sin reconstruir pasado desde condiciones actuales o copia íntegra universal. Enlace no reemplaza identidad del recurso, crea AcreditacionEvidencia o reescribe conclusiones académicas por conservar localización nueva.

Admisibilidad conjunta de elemento asociado único, función, correspondencia, modalidad/referencia y reglas. Componente esencial incompatible/desconocido impide conjunto sin registrar sólo partes aceptables por defecto. Solicitud/propuesta ordinaria de Gestor sin segunda confirmación humana o aprobador. Revalidar elemento asociado, propuesta, clasificación/contrato, referencias previas, autorización y alcance antes de crear. Aparición de referencia previa, cambio relevante o indeterminación impide aplicar propuesta anterior sin duplicar/sobrescribir/reasignar. Sin bucle, espera, bloqueo, transacción o rollback impuestos. Reiteración se evalúa por su contexto propio.

Propuesta, creación y conservación diferenciadas. Conservar Enlace con elemento asociado único, función, localización, fundamento/alcance y referencias históricas exigibles; comprobar nuevo/equivalente realmente conservado. Parcialidad/fallo/indeterminación esenciales no acredita completitud. Comunicar límite no cumple obligación esencial ni demuestra ausencia absoluta de cambios, reversión o reparación automática. Conservar lo válido conocido e identificar otras actuaciones sin ejecutarlas. Incidencia de comunicación no retira referencia válida o reinterpreta pasado; acceso y decisiones probatorias permanecen en sus responsabilidades.

CU-055 mantiene localización inicial pertinente dentro de registro documental; CU-056 relación Documento/contexto no crea Enlace obligatorio; CU-013 incorporación/valoración de evidencia sigue dentro de acreditación. No separar artificialmente esos pasos, imponer registro autónomo/include como precondición o crear dependencia por compartir datos. Este CU cubre necesidad autónoma de conservar referencia, no sustituye esos objetivos. Fuera edición, retirada, sustitución, reasignación, registro documental, emisión oficial, sujetos, permisos/políticas ausentes, comprobación remota y almacenamiento. Sin Enlazable, VersionEnlace o clases de Tipo paralelas fuera de D14.

DA-056 y guía conservan 26 pasos, Documentation junto a cada elemento y 32 conexiones al existir ambos extremos por referencia auxiliar/nombre completo; códigos fuera de nombres y descripciones UML. Siete decisiones reales y dos Merge de alternativas, sin concurrencia, cancelación/no confirmación independiente, interrupción o notas UML: criterios DA 17/25/26/36 no aplicables por esos motivos. Recorridos completos hacia Fin, revalidación antes de crear y conservación posterior diferenciadas; contraste material cerrado sin ajustes.

DS reevaluado según DS-000 §§5/6.1: interacción/propuesta, comparación contextual, revalidación y conservación ordenadas en DA, sin colaboración temporal adicional suficientemente definida que añada claridad ahora. No inventar servicio de enlaces, almacenamiento o validador remoto para lifelines. Ausencia de sistema externo no excluye DS; reevaluar ante interacción o mensajes relevantes entre responsabilidades. Sin nuevo identificador. Guía CU con revisión documental cerrada: Gestor, Use Case, Association y Documentation coincidentes, sin acreditar su materialización futura. UCD diferido a vista útil.

Rutas verificadas: CU-16-gestion-documental, DA 09-gestion-documental y guías por tipo. Índices/panel coordinados: 56 DA en nueve grupos, tres en gestión documental. Sin nueva carpeta, renumeración o cambios de paquetes/modelos UML. RF-000 y DOM-002 mantienen En revisión; DOM-003 Consolidado. Cierres anteriores conservados; ninguna modificación funcional de Actores o diagramas previos. Sin agrupamientos, clases, datos o implementación. Ningún pendiente esencial del objetivo delimitado.

Contraste material cerrado 2026-10-14 con imagen DA-056 — Registrar un Enlace de localización.jpg y fav(20261014-164108).xmi: 26 nodos, dos particiones, 32 Control Flows, siete decisiones, dos Merge y catorce guardas. Nombres, tipos, Documentation, pertenencias, extremos y guardas conformes. Gestor contiene 1/2/5; Sistema restantes. Revalida 14/15 antes de registro 16. Merge 19 recibe 13/18; Merge 23 impedimentos de 4/7/9/11/15. Tres comunicaciones 21/22/25 llegan al Fin 26. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sólo decisiones tienen salidas guardadas; recuperación de contexto hacia suficiencia sin guarda. Imagen legible y XMI sin diferencias; sin cambios pendientes en Visual Paradigm.

Este cierre sustituye estados y pendientes anteriores de la unidad; registros materiales permanecen como antecedentes. Nombres, Documentation, particiones y conexiones conservados. Actualización documental sin reconstrucción del diagrama.

Evaluados **43 criterios: 39 conformes y cuatro no aplicables**.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Elemento asociado/correspondencia, admisibilidad, equivalencia y conservación justifican DA. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 enlaza CU-057 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | CU-057 §7 identifica fuentes RF/RN/DOM y marcos responsables. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | Fuentes actuales contrastadas; ninguna construcción histórica importada automáticamente. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Análisis coherente con D14 sin mecanismo de almacenamiento impuesto. |
| 7 | las actividades tienen un significado claro; | Conforme | Acciones distinguen precisar función/localización, comparar contexto, revalidar, registrar y conservar. |
| 8 | la granularidad resulta coherente; | Conforme | 26 nodos; sin acción por elemento asociado, destino, Tipo o modalidad. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | Documentation de diagrama, particiones y nodos coincide en XMI aportado. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía proporciona Documentation exacta junto al elemento al crearlo. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Siete decisiones: autorización, suficiencia, correspondencia, admisibilidad, equivalencia, continuidad y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU-057 §2 concreta controles con RF-DOC-009, RN-DOC-016 y D14. |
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
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | Enlace/elemento asociado/recurso/proveedor no son Actores nuevos. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Correspondencia ambigua, insuficiencia, mantenimiento ajeno o cambio previo impiden registro. |
| 25 | las cancelaciones se diferencian de los fallos; | No aplicable | Sin cancelación o no confirmación independiente definida que evaluar. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | Sin interrupción definida; tres comunicaciones llegan al Fin ordinario. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Tres resultados derivan de admisibilidad contextual, equivalencia y conservación comprobada. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Solicitud o creación no acredita alcance completo, acceso o validez del recurso. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | Propuesta, Enlaces previos, creación y conservación efectiva diferenciados. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Fallo de conservación/comunicación no borra lo válido o reinterpreta histórico. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin normalización, descarga, validación remota, almacenamiento o rollback impuestos. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | CU/RF/RN/DOM trazables; DS evaluado y sin PRC inventado. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | 26 pasos, Documentation junto al elemento y 32 conexiones por nombre de extremos. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Guía progresiva por contexto, correspondencia/admisibilidad y conservación/convergencias. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen legible, guardas visibles, cruces diferenciados y tres llegadas al Fin. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | Sin notas UML que evaluar. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | fav(20261014-164108).xmi comprueba tipos, textos, pertenencias, extremos y guardas. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Imagen complementa XMI; revisión visual registrada en §4.1. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente y modelo coinciden: 26 nodos, dos particiones y 32 flujos. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen y XMI de esta entrega identificados en fuente §4.1 y guía §3.1. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Aclara elemento asociado único, clasificación funcional y conservación sin acceso/validez automáticos. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-056 estable en 09-gestion-documental con identidad propia. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario coordinados: 56 DA, nueve grupos y tres en gestión documental. |


**Ajuste terminológico 2026-10-14:** se adopta «elemento asociado» y, para procesos que utilizan información o Resultados, «proceso asociado». Cambio editorial compatible; identidad, comportamiento, autorización, multiplicidades y estados documentales conservados. Los contrastes con imágenes/XMI anteriores corresponden a los textos de la versión entonces revisada. Pendiente trasladar los nuevos nombres y Documentation a los elementos ya materializados y contrastar su correspondencia textual; para elementos aún no construidos, utilizar esta versión. No se modifican estructuras o conexiones.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
