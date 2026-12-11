# DA-057 — Registrar un dato de contacto

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-057 — Registrar un dato de contacto.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-057 — Registrar un dato de contacto |
| **Identificador** | DA-057 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-14 |
| **Última revisión** | 2026-10-14 |
| **Descripción** | Representa el registro autónomo de un dato de contacto, diferenciando autorización, elemento asociado y mecanismo admitido, suficiencia, correspondencia, clasificación, equivalencia, revalidación y conservación sin alterar preferencias o comunicaciones anteriores. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · NOM-001 · NOM-002 · NOM-004 · RF-000 · DOM-002 · DOM-003 · CU-030 · CU-057 · CU-058 · DA-057 |
| **Dependencias** | RN-CON-001/002/003 · RN-SEG-001 · RN-AUD-001/002/003 · RF-CFG-005 · RN-CFG-009 · RF-NOT-003 contextual · DOM-003 §3.7 Contacto transversal y §5.1 |
| **Palabras clave** | contacto, Direccion, Email, Telefono, elemento asociado único, Tipo, equivalencia contextual, conservación, histórico |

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

Nivel funcional o conceptual derivado de [CU-058](../../../05-casos-uso/CU-02-personas-contactos/CU-058-Registrar-un-dato-de-contacto.md).

**Documentation exacta del diagrama:**

> Representa el registro autónomo de un dato de contacto, diferenciando autorización, elemento asociado y mecanismo admitido, suficiencia, correspondencia, clasificación, equivalencia, revalidación y conservación sin alterar preferencias o comunicaciones anteriores.

**Partición Gestor — Documentation exacta:**

> Representa a quien solicita y precisa un dato de contacto para un elemento asociado existente bajo autorización específica de gestión, sin actuar como propietario verificado del destino o autorizar su uso por defecto.

**Partición Sistema — Documentation exacta:**

> Representa identificación de elemento asociado y mecanismo, clasificación y correspondencia, admisibilidad, equivalencia y revalidación, y conservación de contacto e histórico sin modificar preferencias o comunicaciones anteriores.

## 2. Nodos y recorrido canónico

Referencias auxiliares documentales fuera de nombres y Documentation.

| Referencia auxiliar | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Inicia registro autónomo de un dato de contacto bajo contexto de gestión verificable. | N02 — Solicitar registro de un dato de contacto |
| N02 | Gestor · Action | Solicitar registro de un dato de contacto | Solicita conservar una Direccion, un Email o un Telefono para un elemento asociado existente, sin autorizar comunicaciones o crear el elemento asociado. | N03 — Identificar elemento asociado, mecanismo y ámbito |
| N03 | Sistema · Action | Identificar elemento asociado, mecanismo y ámbito | Identifica necesidad, elemento asociado y mecanismo propuesto para comprobar facultad de registro y alcance real, sin asumir ausencia de contactos previos. | N04 — ¿Está autorizado registrar el contacto para el elemento asociado? |
| N04 | Sistema · Decision Node | ¿Está autorizado registrar el contacto para el elemento asociado? | Distingue autorización efectiva sobre actuación, elemento asociado y alcance de ausencia o indeterminación, sin permiso universal de gestión o uso de canal. | [sí] N05 — Precisar función y datos del contacto; [no] N23 — Reunir impedimentos de registro del contacto |
| N05 | Gestor · Action | Precisar función y datos del contacto | Precisa mecanismo, función y datos suficientes para un elemento asociado, sin imponer paquete de tres contactos, formato técnico, verificación externa o preferencia. | N06 — Recuperar contrato, clasificación y contactos previos |
| N06 | Sistema · Action | Recuperar contrato, clasificación y contactos previos | Recupera elemento asociado, mecanismos admitidos, clasificación funcional y contactos anteriores pertinentes, sin admitir otros mecanismos por inferencia o inventar reglas esenciales. | N07 — ¿Es suficiente el contexto de registro del contacto? |
| N07 | Sistema · Decision Node | ¿Es suficiente el contexto de registro del contacto? | Comprueba elemento asociado existente y propuesta, mecanismo y reglas esenciales interpretables, sin suplir clasificación o datos exigibles por supuestos. | [sí] N08 — Comparar elemento asociado, datos y contactos anteriores; [no] N23 — Reunir impedimentos de registro del contacto |
| N08 | Sistema · Action | Comparar elemento asociado, datos y contactos anteriores | Contrasta elemento asociado, mecanismo, función y datos con contactos previos; compartir dirección, correo o teléfono no demuestra identidad personal o equivalencia global. | N09 — ¿Es inequívoca la correspondencia del contacto? |
| N09 | Sistema · Decision Node | ¿Es inequívoca la correspondencia del contacto? | Comprueba elemento asociado único y correspondencia contextual suficientemente sustentada, sin certificar propiedad o residencia ni fusionar o reasignar por texto coincidente. | [sí] N10 — Valorar mecanismo, clasificación y datos propuestos; [no] N23 — Reunir impedimentos de registro del contacto |
| N10 | Sistema · Action | Valorar mecanismo, clasificación y datos propuestos | Valora admisión de mecanismo, Tipo funcional, datos y condiciones pertinentes como conjunto y distingue registro de edición, retirada, reasignación o preferencias. | N11 — ¿Es admisible la propuesta como registro de contacto? |
| N11 | Sistema · Decision Node | ¿Es admisible la propuesta como registro de contacto? | Comprueba elemento asociado y mecanismo permitidos y propuesta sustentada; incompatibilidad esencial, datos desconocidos o mantenimiento ajeno impide registro afirmativo. | [sí] N12 — ¿Ya está conservado un contacto equivalente completo?; [no] N23 — Reunir impedimentos de registro del contacto |
| N12 | Sistema · Decision Node | ¿Ya está conservado un contacto equivalente completo? | Comprueba mismo elemento asociado, mecanismo, clasificación, datos y alcance realmente conservados; otro elemento asociado o antecedente retirado no acredita equivalencia actual. | [sí] N13 — Conservar trazabilidad de contacto equivalente; [no] N14 — Revalidar elemento asociado y contacto antes del registro |
| N13 | Sistema · Action | Conservar trazabilidad de contacto equivalente | Conserva solicitud y equivalencia contextual completa sin duplicar instancia, reactivar antecedentes o alterar contactos anteriores. | N19 — Reunir contacto nuevo o equivalente |
| N14 | Sistema · Action | Revalidar elemento asociado y contacto antes del registro | Antes de crear, comprueba elemento asociado, mecanismo admitido, propuesta, Tipo y contrato, contactos previos, autorización y alcance actuales, sin sobrescribir cambios intervenidos. | N15 — ¿Sigue siendo admisible crear el contacto propuesto? |
| N15 | Sistema · Decision Node | ¿Sigue siendo admisible crear el contacto propuesto? | Comprueba continuidad de propuesta nueva; aparición de equivalente, cambio relevante o indeterminación impide aplicar condiciones anteriores sin duplicar o reasignar. | [sí] N16 — Registrar contacto nuevo con un único elemento asociado; [no] N23 — Reunir impedimentos de registro del contacto |
| N16 | Sistema · Action | Registrar contacto nuevo con un único elemento asociado | Conserva una instancia admisible de Direccion, Email o Telefono para exactamente un elemento asociado con clasificación principal, sin crear sujeto o autorizar canal. | N17 — Conservar datos, función y fundamento del contacto |
| N17 | Sistema · Action | Conservar datos, función y fundamento del contacto | Conserva datos, función, alcance y fundamento exigibles según mecanismo y elemento asociado, sin presentar mera propuesta o información esencial incompleta como registro completo. | N18 — Preservar contactos previos y usos históricos |
| N18 | Sistema · Action | Preservar contactos previos y usos históricos | Preserva instancias y referencias históricas exigibles independientemente de Auditoria, sin modificar preferencias o reinterpretar destinos, canales y Resultados de comunicaciones anteriores. | N19 — Reunir contacto nuevo o equivalente |
| N19 | Sistema · Merge Node | Reunir contacto nuevo o equivalente | Reúne registro nuevo o equivalente como alternativas sin concurrencia antes de comprobar conservación exigible. | N20 — ¿Se ha conservado el alcance de contacto exigible? |
| N20 | Sistema · Decision Node | ¿Se ha conservado el alcance de contacto exigible? | Comprueba elemento asociado único, mecanismo, clasificación, datos, fundamento y alcance e histórico o trazabilidad exigibles, diferenciando completitud de parcialidad, fallo o indeterminación esenciales. | [sí] N21 — Comunicar contacto y alcance conservados; [no] N22 — Comunicar límites de conservación del contacto |
| N21 | Sistema · Action | Comunicar contacto y alcance conservados | Comunica dato nuevo o equivalente y alcance realmente conservados sin afirmar propiedad, residencia, verificación del destino o autorización de comunicación. | N26 — Fin |
| N22 | Sistema · Action | Comunicar límites de conservación del contacto | Comunica alcance conocido y límites esenciales sin afirmar registro completo, ausencia absoluta de efectos, rollback o reparación automática. | N26 — Fin |
| N23 | Sistema · Merge Node | Reunir impedimentos de registro del contacto | Reúne falta de autorización, contexto insuficiente, correspondencia ambigua, propuesta inadmisible o pérdida de sustento antes de crear como alternativas previas al registro. | N24 — Conservar motivo de registro del contacto impedido |
| N24 | Sistema · Action | Conservar motivo de registro del contacto impedido | Conserva motivo y trazabilidad permitidos sin crear elemento asociado, reparar datos, editar, retirar o reasignar contactos ni cambiar preferencias automáticamente. | N25 — Comunicar registro del contacto impedido |
| N25 | Sistema · Action | Comunicar registro del contacto impedido | Comunica impedimento y límites permitidos sin atribuir contacto nuevo conservado, verificaciones o autorizaciones de comunicación no realizadas. | N26 — Fin |
| N26 | Sistema · Activity Final Node | Fin | Finaliza con dato de contacto y alcance conservados, límites de conservación o registro impedido sin extender resultado a uso del canal u otros objetivos. | Sin salida |

## 3. Decisiones y convergencias

Siete decisiones: autorización, suficiencia, correspondencia inequívoca, admisibilidad de registro, equivalencia, continuidad antes de crear y conservación exigible. Admisibilidad comprende mecanismo permitido, clasificación y datos; registrar no verifica propiedad del destino o autoriza comunicaciones. Registro ordinario sin segundo paso de confirmación.

Gestor contiene Inicio, solicitud y precisión 1/2/5; Sistema restantes. Revalida 14/15 antes de registro 16. Merge 19 recibe nuevo/equivalente desde 13/18; Merge 23 cinco impedimentos de 4/7/9/11/15. Tres comunicaciones 21/22/25 llegan a Fin 26. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sin Fork/Join, bucle, espera o cancelación independiente definidos.

## 4. Estado y correspondencia material

**Primera consolidación 2026-10-14:** CU-058, DA-057 y guía DA 1.0 Consolidados tras fase 0.1 En revisión persistida, contraste material cerrado y revisión formal/global. CU: 48 criterios, 45 conformes y tres no aplicables (27, 28 y 43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17, 25, 26 y 36). Guía CU 0.1 En elaboración con revisión documental completada; materialización/contraste de Use Case y Association en futura vista temática pendientes. DS evaluado sin nuevo identificador. Registro de Persona y otros mantenimientos de contacto conservan sus candidatos/fronteras; CU-030 mantiene preferencias y CU-057 Enlace. Terminología de este DA confirmada sin extender cierre material a otros diagramas.


**Ajuste terminológico 2026-10-14:** se adopta «elemento asociado» y, para procesos que utilizan información o Resultados, «proceso asociado». Cambio editorial compatible; identidad, comportamiento, autorización, multiplicidades y estados documentales conservados. Los contrastes con imágenes/XMI anteriores corresponden a los textos de la versión entonces revisada. Nombres y Documentation actualizados de este DA contrastados con imagen y fav(1).xmi; traslado textual cerrado en esta entrega, sin extender ese cierre a otros diagramas. No se modifican estructuras o conexiones.


### 4.1. Revisión visual y contraste XMI

**Contraste material cerrado 2026-10-14:** imagen DA-057 — Registrar un dato de contacto.jpg y fav(1).xmi de esta entrega. Confirmados 26 nodos, dos particiones, 32 Control Flows, siete Decision Nodes, dos Merge Nodes y catorce guardas. Nombres, tipos, Documentation exacta de diagrama, particiones y nodos, pertenencias, extremos y guardas coinciden con fuente y guía; sin diferencias pendientes. Flujos sin nombre y sin elementos estructurales adicionales o duplicados.

Gestor contiene Inicio, solicitud y precisión de propuesta en pasos 1/2/5, tanto visualmente como por pertenencia real en XMI. Sistema contiene los demás nodos. Revalidación 14/15 antes de registro 16. Merge 19 recibe nuevo/equivalente desde 13/18; Merge 23 reúne cinco impedimentos desde 4/7/9/11/15. Cada Action tiene una entrada; Inicio ninguna y Fin sin salida. Sólo salidas de Decision Nodes tienen guarda sí/no; Recuperar contrato, clasificación y contactos previos hacia ¿Es suficiente el contexto de registro del contacto? no lleva guarda.

Las tres comunicaciones terminales de pasos 21/22/25 llegan al mismo Fin 26 mediante Control Flows sin nombre ni guarda. Sin Fork/Join, bucle, espera o cancelación independiente. Imagen legible, nombres completos, guardas visibles, recorridos identificables y cruces diferenciados de convergencias. No se requieren ajustes gráficos o estructurales.

Documentation mantiene elemento asociado único, mecanismo admitido y exactamente un Tipo funcional principal, con correspondencia y equivalencia contextual completa. Direccion, Email y Telefono son modalidades de un objetivo sin paquete obligatorio; compartir valor no prueba identidad personal o duplicación global. Registro no verifica propiedad/residencia, accesibilidad o consentimiento del destino, modifica preferencias ni autoriza comunicación. Revalidación anterior a creación y conservación exigible diferenciada de mera propuesta. Contactos previos y referencias históricas preservados independientemente de Auditoria; parcialidad no acredita completitud o reversión automática. Sin normalización, proveedor externo, geocodificación o mecanismo técnico impuestos.

Terminología actualizada aplicada y contrastada en nombres, Documentation del diagrama, particiones y nodos. La entrega cierra para este DA el traslado textual pendiente de §26.149; no acredita revisión de otros diagramas incluidos en la exportación o cierre global de los 82 ajustes. No hay códigos internos en nombres o descripciones. El sufijo de fav(1).xmi es una identificación de la entrega, no un error documental.

CU, fuente DA y guía DA permanecen 0.1 En elaboración. Pendientes revisión formal/global, fase En revisión persistida y primera consolidación. Guía CU con materialización/contraste en futura vista temática pendiente independiente. DS reevaluado sin colaboración temporal adicional suficientemente definida que justifique otro identificador; ausencia de sistema externo no es el motivo único. No quedan cambios pendientes en Visual Paradigm para este DA. Imagen y XMI se conservan como evidencias aportadas, sin modificación. Rutas CU-02-personas-contactos y DA 10-personas-contactos conservadas, sin cambiar grupos previos o paquetes/modelos UML.


**Cierre formal 2026-10-14:** fase En revisión completada; 1.0 Consolidado. Registros anteriores reflejan etapas previas sustituidas por este cierre.


## 5. Revisión formal, global y primera consolidación

Revisión formal y global completada 2026-10-14 según CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §§14.4/14.5, NOM-002 §§24.8/24.9 y NOM-004 §§9/10. Fase 0.1 En revisión persistida antes de primera consolidación. Comprobados propósito, alcance, estructura, coherencia interna y entre fuentes/guías/modelo, referencias, rutas/enlaces, dependencias, terminología, ejemplos, fechas, estados, trazabilidad y pendientes. Criterios literales con evidencia individual; revisión documental distinta de materialización futura de CU.

RN-CON-001/002/003 y DOM-003 §3.7 Contacto transversal fundamentan pertenencia funcional única, cero/múltiples contactos por elemento asociado, exactamente un Tipo principal y elementos admitidos extensibles por mecanismo. CU concreta registro ordinario con controles como decisión trazable de cobertura; esas fuentes conceptuales no detallan procedimiento ni Actor expreso. No RF-CON o PRC específico de registro confirmado/inventado. RF-CFG-005/RN-CFG-009 contextual para clasificación; RF-NOT-003 contextual como límite de uso, sin atribuirle registro de contacto o envío dentro de este CU.

Gestor canónico conforme a CU-000 §9.5 bis bajo RN-SEG-001 para actuación, elemento asociado y ámbito real, incluidas Empresas pertinentes. Consultar un dato, coincidir con Persona o desempeñar otra función no concede permiso universal. Información esencial de ámbito/regla/autorización desconocida impide sin política ficticia. Persona, elemento asociado y propietario declarado del destino son sujetos, no Actores externos por su existencia. Sin Administrador obligatorio o autoservicio de Usuario no sustentado.

Una propuesta autónoma de Direccion, Email o Telefono para elemento existente admitido; modalidades de un registro, sin paquete obligatorio, operación masiva o mantenimiento universal. No crear Persona, Usuario, Alumno, Instructor u otro elemento para habilitarlo. Mecanismos conservan identidad propia sin DatoContacto, Contactable, intermediarios por elemento o clases por etiqueta. Se utilizan las denominaciones elemento asociado y proceso asociado conforme a DOM-001 y decisión de §26.149. Los nombres concretos se mantienen donde corresponda.

RN-CON-003 y DOM-003 reconoce elementos asociados abiertos por mecanismo. Direccion con necesidades de localización en Persona, Empresa, Centro, lugares y otros elementos admitidos; Email y Telefono con sus combinaciones propias, Telefono además Buque. Admitir un mecanismo no habilita los demás por inferencia. Extensión futura requiere necesidad/reglas sustentadas sin lista estructural cerrada o representación física anticipada. No obligatoriedad universal de contacto.

Clasificación principal por mecanismo, función y elemento asociado con descripción general, apartado/rama, agrupadores y hojas disponibles; otros nodos con descendientes sólo cuando contrato lo permita. Extensiones compatibles por catálogo/reglas sin código por opción; etiqueta entre ramas conserva identidad/contexto distinto y no duplica misma opción en ámbito. Disponibilidad no acredita admisibilidad universal o capacidad nueva por etiqueta. RN-CON-002 difiere clasificación adicional interna de Direccion, como tipo de vía; no segunda asociación obligatoria impuesta aquí.

Datos y correspondencia suficientes según modalidad; compartir dirección, correo o teléfono no identifica Persona/elemento o demuestra duplicación global. Mismo valor puede conservarse en instancias distintas para elementos distintos admisibles, sin instancia compartida o unicidad global. No normalización, formato postal/técnico, geocodificación o clave física impuestos. Ambigüedad/contradicción esencial impide sin fusión, reparación o reasignación. Correspondencia contextual no certifica residencia o propiedad real del destino.

Admisibilidad conjunta por elemento y mecanismo permitidos, Tipo principal, datos y condiciones pertinentes; componente esencial incompatible/desconocido impide conjunto sin registrar sólo partes aceptables. Equivalencia completa actual compara mismo elemento/mecanismo, clasificación, datos y condiciones/alcance realmente conservados. Otro elemento, texto parecido o antecedente retirado/sustituido/indeterminado no basta. No reactivar, editar o declarar preferente para aparentar equivalencia; edición, retirada, sustitución y reasignación mantienen otros objetivos.

Registrar no verifica propiedad, residencia, accesibilidad, consentimiento o canal efectivo, ni acredita éxito de comunicación. No correo/SMS/OTP, proveedor externo o comprobación remota universal obligatorios. Si regla contextual exige comprobación funcional, valorar sustento y límites sin inventar política universal. Registro no modifica PreferenciaComunicacion o Configuracion, autoriza uso del canal ni crea Notificacion. Direccion y Enlace mantienen significados distintos, sin Enlace universal por dirección. CU-030 §2 excluye mantener contactos; CU-057 conserva localización de recurso. No include/extend por uso posterior o datos compartidos.

Solicitud/propuesta ordinaria de Gestor sin segunda confirmación o aprobador impuesto. Revalidar elemento, mecanismo admitido, propuesta, Tipo/reglas, contactos previos, autorización y alcance antes de crear. Aparición de equivalente, cambio relevante o indeterminación impide propuesta anterior sin duplicar/sobrescribir/reasignar. Sin bucle, espera, bloqueo, transacción o rollback impuestos; solicitud posterior se evalúa en su contexto.

Propuesta, creación y conservación diferenciadas. Conservar instancia, datos, función, fundamento/alcance e histórico o trazabilidad exigibles; comprobar resultado nuevo/equivalente realmente conservado. Parcialidad/fallo/indeterminación no acredita completitud. Comunicar límite no satisface obligación esencial ni demuestra ausencia absoluta de efectos, reversión o reparación. Conservar lo válido e identificar otras actuaciones sin ejecutarlas. Contactos y usos históricos preservados independientemente de Auditoria; nuevo dato no reinterpreta destinatarios, destinos, canales o Resultados de comunicaciones realizadas, cambia preferencias o provoca envíos/reevaluaciones masivos. Temporalidad sólo según necesidad funcional, sin Fecha/caducidad/estado/versionado universal para habilitarlo.

DA-057 y guía mantienen 26 pasos, Documentation junto al elemento y 32 conexiones al existir extremos por referencia auxiliar/nombre completo; códigos fuera de nombres/descripciones. Siete decisiones y dos Merge de alternativas; sin concurrencia, cancelación/no confirmación independiente, interrupción o notas UML: criterios DA 17/25/26/36 no aplicables por esos motivos. Revalidación previa y conservación posterior separadas, tres resultados terminales y rutas al Fin completas. Terminología actualizada contrastada en esta unidad; no se atribuye cierre textual a otros diagramas del ajuste general.

DS reevaluado según DS-000 §§5/6.1: solicitud/propuesta, comprobación contextual, revalidación y conservación ordenadas en DA, sin colaboración temporal adicional suficientemente definida que aporte claridad ahora. No inventar verificador, geocodificador o proveedor para lifelines. Ausencia de sistema externo no excluye DS; reevaluar ante mensajes relevantes entre responsabilidades. Sin nuevo identificador. UCD diferido a futura vista útil; guía CU con revisión documental cerrada, Actor Gestor/Use Case/Association y Documentation coincidentes sin acreditar su materialización.

Rutas verificadas: CU-02-personas-contactos, DA 10-personas-contactos y guías por tipo. Índices/panel coordinados: 57 DA en diez grupos, uno en personas/contactos. Sin renumerar anteriores o cambiar paquetes/modelos UML. RF/DOM/NOM y cierres previos conservan estados. Pendientes de otros contactos, registro personal, preferencias, uso de canal, verificación, permisos/políticas ausentes y persistencia no se ejecutan aquí. Sin agrupamientos, clases, datos o implementación; ningún pendiente esencial del registro delimitado.

Contraste material cerrado 2026-10-14 con imagen DA-057 — Registrar un dato de contacto.jpg y fav(1).xmi de esta entrega: 26 nodos, dos particiones, 32 Control Flows, siete decisiones, dos Merge y catorce guardas. Nombres y Documentation con elemento asociado conformes, tipos, pertenencias, extremos y guardas sin diferencias. Gestor contiene 1/2/5; Sistema restantes. Revalida 14/15 antes de registro 16. Merge 19 recibe 13/18; Merge 23 cinco impedimentos de 4/7/9/11/15. Tres comunicaciones 21/22/25 llegan al Fin 26. Cada Action una entrada; Inicio ninguna y Fin sin salida. Sólo decisiones con guardas; recuperación hacia suficiencia sin guarda. Revisión visual legible y XMI conforme, sin correcciones pendientes en Visual Paradigm para este DA.

Este cierre sustituye estados y pendientes anteriores de la unidad; contraste material y ajuste terminológico permanecen como antecedentes. Nombres, Documentation, particiones y conexiones conservados. Sin reconstrucción de diagrama o nuevas correcciones materiales.

Evaluados **43 criterios: 39 conformes y cuatro no aplicables**.

| Nº | Criterio literal del marco | Evaluación | Evidencia o motivo |
| --- | --- | --- | --- |
| 1 | existe una necesidad real que justifica el diagrama; | Conforme | Mecanismo admitido, clasificación, equivalencia y conservación justifican DA. |
| 2 | dispone de una fuente principal identificada; | Conforme | §1 enlaza CU-058 como fuente principal. |
| 3 | las fuentes directas y contextuales relevantes están identificadas; | Conforme | CU-058 §7 identifica RN-CON/DOM directas y fuentes contextuales sin RF/PRC ficticios. |
| 4 | cuando se utiliza documentación anterior o histórica, se trata únicamente como fuente de apoyo y contraste y se valida frente a las fuentes vigentes responsables; | Conforme | Fuentes actuales contrastadas; ninguna construcción histórica importada automáticamente. |
| 5 | su nivel de representación está declarado; | Conforme | §1 declara nivel funcional o conceptual. |
| 6 | el nivel utilizado es coherente con la madurez de las fuentes; | Conforme | Análisis coherente con D14 sin mecanismo de almacenamiento impuesto. |
| 7 | las actividades tienen un significado claro; | Conforme | Acciones distinguen precisar función/datos, comparar contactos, revalidar, registrar y conservar. |
| 8 | la granularidad resulta coherente; | Conforme | 26 nodos; sin acción por cada mecanismo, campo o elemento asociado. |
| 9 | cada acción relevante dispone de la documentación necesaria para interpretar su significado; | Conforme | Documentation de diagrama, particiones y nodos coincide en XMI aportado. |
| 10 | la documentación requerida por un elemento se incorpora preferentemente durante su creación; | Conforme | Guía proporciona Documentation exacta junto al elemento al crearlo. |
| 11 | las decisiones representan condiciones reales del comportamiento; | Conforme | Siete decisiones: autorización, suficiencia, correspondencia, admisibilidad, equivalencia, continuidad y conservación. |
| 12 | las decisiones están justificadas por fuentes responsables; | Conforme | CU-058 §2 concreta controles con RN-CON-001/002/003 y DOM-003 Contacto transversal. |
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
| 23 | no se inventan actores, clases, servicios o componentes sin justificación; | Conforme | Contacto, Persona, elemento asociado y propietario declarado no son Actores nuevos. |
| 24 | las excepciones significativas están correctamente representadas; | Conforme | Mecanismo no admitido, insuficiencia, ambigüedad o cambio previo impiden registro. |
| 25 | las cancelaciones se diferencian de los fallos; | No aplicable | Sin cancelación o no confirmación independiente definida que evaluar. |
| 26 | las interrupciones se diferencian de la finalización ordinaria; | No aplicable | Sin interrupción definida; tres comunicaciones llegan al Fin ordinario. |
| 27 | los Resultados funcionales pueden derivarse del recorrido seguido; | Conforme | Tres resultados derivan de admisibilidad contextual, equivalencia y conservación comprobada. |
| 28 | un intento de actuación no se interpreta automáticamente como Resultado satisfactorio; | Conforme | Solicitud o creación no acredita alcance completo, verificación o permiso de comunicación. |
| 29 | cuando resulte aplicable, el estado efectivo se mantiene diferenciado del intento de modificación; | Conforme | Propuesta, contactos previos, creación y conservación efectiva diferenciados. |
| 30 | los fallos transversales de trazabilidad, comunicación u otras responsabilidades no reinterpretan automáticamente el Resultado funcional previamente determinado; | Conforme | Fallo de conservación/comunicación no borra lo válido o reinterpreta histórico. |
| 31 | no se anticipan mecanismos técnicos incompatibles con el nivel del diagrama; | Conforme | Sin normalización, OTP, geocodificación, validación externa o rollback impuestos. |
| 32 | la trazabilidad con `CU`, `PRC`, `RF`, reglas, `DOM`, `ARQ`, `ADR` o `DS` resulta suficiente; | Conforme | CU/RF/RN/DOM trazables; DS evaluado y sin PRC inventado. |
| 33 | la guía específica de implementación proporciona junto a cada elemento la información material necesaria para crearlo y documentarlo sin asumir autoridad semántica; | Conforme | 26 pasos, Documentation junto al elemento y 32 conexiones por nombre de extremos. |
| 34 | los diagramas complejos se construyen y revisan progresivamente por bloques; | Conforme | Guía progresiva por contexto, correspondencia/admisibilidad y conservación/convergencias. |
| 35 | la revisión visual permite seguir los recorridos sin ambigüedades relevantes; | Conforme | Imagen legible, guardas visibles, cruces diferenciados y tres llegadas al Fin. |
| 36 | las notas UML complementan el modelo pero no sustituyen comportamiento que deba representarse estructuralmente; | No aplicable | Sin notas UML que evaluar. |
| 37 | el XMI se utiliza como comprobación estructural cuando aporta valor; | Conforme | fav(1).xmi de esta entrega comprueba tipos, textos, pertenencias, extremos y guardas. |
| 38 | la revisión mediante XMI no sustituye la revisión visual; | Conforme | Imagen complementa XMI; revisión visual registrada en §4.1. |
| 39 | la fuente canónica y el diagrama UML materializado representan el mismo comportamiento; | Conforme | Fuente y modelo coinciden: 26 nodos, dos particiones y 32 flujos. |
| 40 | la materialización en Visual Paradigm y el XMI, cuando exista, permanecen trazables a la fuente canónica; | Conforme | Imagen DA-057 y fav(1).xmi identificados en fuente §4.1 y guía §3.1. |
| 41 | el diagrama aporta claridad adicional respecto de la especificación textual; | Conforme | Aclara mecanismo admitido, Tipo principal, equivalencia y conservación sin autorizar comunicaciones. |
| 42 | su identificador y nombre permiten localizarlo de forma estable; | Conforme | DA-057 estable en 10-personas-contactos con identidad propia. |
| 43 | y el inventario de la familia refleja correctamente su existencia y estado. | Conforme | Índice DA e inventario coordinados: 57 DA, diez grupos y uno en personas/contactos. |

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
