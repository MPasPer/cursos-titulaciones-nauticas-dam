# DA-087 — Registrar un Buque

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-087 — Registrar un Buque.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-087 — Registrar un Buque |
| **Identificador** | DA-087 |
| **Versión** | 1.2 |
| **Estado** | Consolidado |
| **Coordinación de Configuracion** | Cerrada — contraste XMI, revisión visual aplicable y revisión compatible conformes |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-24 |
| **Última revisión** | 2026-11-14 |
| **Descripción** | Representa el registro autorizado de Buque mediante contraste de identidad y antecedentes, propuesta admisible, reconocimiento de existente o confirmación de alta nueva, revalidación y conservación exigible, sin confundir existencia con disponibilidad, adecuación, asignación o uso efectivo. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-002 · DOM-003 · DOM-004 · RF-000 · CU-011 · CU-059 · CU-060 · CU-088 · DA-087 |
| **Dependencias** | RF-REC-008 · RN-REC-011 · RF-REC-001/002/003/004 · RN-REC-001/002/003/006/007 · RN-SEG-001 · RN-AUD-001/002/003 · RN-CFG-009 |
| **Palabras clave** | Buque, embarcación, alta, identidad, Gestor, Tipo, histórico, reconocimiento |

---

**Situación vigente — 2026-11-14:** coordinación de Configuracion en recursos cerrada. fav(1).xmi confirma un nombre y once comentarios modificados: **95 descripciones conformes en texto/HTML**, conexiones y guardas conservadas. Imagen DA-087 — Registrar un Buque(2).jpg conforme: nuevo nombre completo y ramas legibles. DA-087/DA-010 y guías **1.2 Consolidados**; CU-088 **1.2** y CU-011 **1.3 Consolidados**. Sin cambios adicionales de Visual Paradigm. Siguiente: condiciones económicas y delimitación del registro de combustible. Inventario §26.657; plan §183.

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Flujos y convergencias](#3-flujos-y-convergencias)
- [4. Correspondencia y aceptación](#4-correspondencia-y-aceptación)
- [5. Estado y pendientes](#5-estado-y-pendientes)
- [6. Revisión formal y global](#6-revisión-formal-y-global)

---

## 1. Alcance y particiones

**Coordinación cerrada — 2026-11-14:** habilitación y autorización previas, revalidación y conservación histórica conformes. Un nombre y seis comentarios confirmados en XMI y nuevo nombre legible en la imagen aportada.

**Evidencia — 2026-11-14:** fav(1).xmi, SHA-256 94ca8ef2171c1911b180ed792ae944a93fdeacfc6bd7a29a211f72f20f49cf3e, comparado con fav(20261114-191637).xmi. DA-087: 27 nodos, dos particiones, 34 flujos, 16 guardas y 30 descripciones conformes en texto/HTML; un nombre y seis comentarios cambiados. DA-010: 62 nodos, dos particiones, 77 flujos, 36 guardas y 65 descripciones conformes; sólo cinco comentarios cambiados. Tipos/marcadores, pertenencia, extremos semánticos/gráficos y guardas conservados. DA-087 conserva geometría; DA-010 traslada uniformemente figuras y puntos de conectores (-34, -30), sin alterar tamaños o disposición relativa. Imagen DA-087 — Registrar un Buque(2).jpg inspeccionada: decisión nueva completa, ramas sí/no, puentes de cruces, reconocimiento, no confirmación, impedimentos y conservación limitada legibles. No se ha aportado ni exigido otra imagen de DA-010 por esta modificación textual y traslación uniforme.

**Revisión compatible cerrada:** consumo de habilitación por Empresa separado de autorización; configuración esencial no resoluble impide el uso aplicable; revalidación antes de registrar o asignar; otras necesidades y recursos mantienen su tratamiento; ausencia de control no simula cobertura, borra histórico o finaliza compromisos. Contrato CU y descripciones fuente/guía conformes al modelo; fronteras de identidad, disponibilidad, adecuación, asignación y uso conservadas. DS-010 conserva su intercambio de condiciones/reconfirmación; no nuevo mensaje, clase o relación. Estados, versiones, índices y pendientes coordinados. Este cierre no implementa pantallas o validación de datos ni revalida otros diagramas del XMI.

Nivel funcional o conceptual de [CU-088](../../../05-casos-uso/CU-08-recursos-logistica/CU-088-Registrar-un-Buque.md).

Gestor canónico de gestión ordinaria según CU-000 §9.5 bis, con facultad específica de registro y ámbito real, incluidas referencias y Empresas pertinentes. Su condición, titularidad declarada o acceso a una actividad no conceden permiso universal. Buque, Centro, propietario o proveedor no se convierten en Actores por ser información de la propuesta.

**Documentation exacta del diagrama:**

> Representa el registro autorizado de Buque mediante contraste de identidad y antecedentes, propuesta admisible, reconocimiento de existente o confirmación de alta nueva, revalidación y conservación exigible, sin confundir existencia con disponibilidad, adecuación, asignación o uso efectivo.

**Partición Gestor — Documentation exacta:**

> Representa al Gestor que solicita registrar un Buque, precisa información y alcance y confirma o no confirma la propuesta nueva bajo facultad específica.

**Partición Sistema — Documentation exacta:**

> Representa la autorización, recuperación de antecedentes, contraste de identidad y admisibilidad, reconocimiento de existente, presentación y revalidación de alta nueva, conservación exigible y comunicación del resultado real.

## 2. Nodos y recorrido canónico

**Cambios confirmados — 2026-11-14:** decisión inicial renombrada y seis Documentation conformes en sus filas; 30 descripciones verificadas en texto/HTML. Se conservan nodos, tipos, particiones, conexiones y guardas. Sin cambios adicionales.

Referencias auxiliares fuera de Name y Documentation UML.

| Referencia | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Inicia una solicitud de registro funcional de una embarcación como Buque reutilizable. | N02 — Solicitar registro de Buque |
| N02 | Gestor · Action | Solicitar registro de Buque | Solicita registrar una embarcación aportando referencias y contexto iniciales, sin pedir por ello asignación, base o validación de uso. | N03 — Determinar contexto y autorización |
| N03 | Sistema · Action | Determinar contexto y autorización | Determina identidad de acceso, actuación, ámbito real y autorización específica; dentro del ámbito permitido identifica la Empresa de contexto y resuelve su Configuracion efectiva para el control de Buques. Distingue habilitación de permisos: ninguno sustituye al otro. No exige propiedad del Buque ni una asociación estructural Empresa-Buque inventada. | N04 — ¿Puede iniciarse el registro solicitado? |
| N04 | Sistema · Decision Node | ¿Puede iniciarse el registro solicitado? | Comprueba por separado autorización del registro y habilitación efectiva del control de Buques en la Empresa de contexto. Sólo continúa si ambas son suficientes; uso deshabilitado o configuración esencial ausente, inválida o no resoluble impiden este recorrido ordinario antes de pedir información específica, sin borrar antecedentes ni revelar datos protegidos. | [sí] N05 — Recuperar antecedentes y reglas permitidos; [no] N24 — Reunir impedimentos previos |
| N05 | Sistema · Action | Recuperar antecedentes y reglas permitidos | Recupera referencias de embarcación, antecedentes existentes y reglas pertinentes dentro de autorización, sin exigir un Buque previo, Centro, base o actividad. | N06 — ¿Es inequívoca la identidad y su correspondencia? |
| N06 | Sistema · Decision Node | ¿Es inequívoca la identidad y su correspondencia? | Comprueba suficiencia de identidad y contraste de antecedentes para distinguir embarcación nueva de existente; ambigüedad o desconocimiento esenciales no autorizan alta duplicada o identidad por semejanza. | [sí] N07 — Precisar información y alcance del registro; [no] N24 — Reunir impedimentos previos |
| N07 | Gestor · Action | Precisar información y alcance del registro | Precisa información, características, fundamento y alcance admitidos por fuentes responsables, sin matrícula, propietario, documento, Centro o base universales inventados. | N08 — Valorar propuesta, clasificación y admisibilidad |
| N08 | Sistema · Action | Valorar propuesta, clasificación y admisibilidad | Comprueba conjuntamente información suficiente, identidad y alcance y Tipo contextual aplicable; categoría o situación declaradas no acreditan disponibilidad o aptitud, y reconocer existente no permite editarlo. | N09 — ¿Es admisible el registro o reconocimiento solicitado? |
| N09 | Sistema · Decision Node | ¿Es admisible el registro o reconocimiento solicitado? | Comprueba que la propuesta y su información son admisibles para alta nueva o reconocimiento de existente; conflicto, insuficiencia o necesidad de modificar otra identidad impiden este recorrido. | [sí] N10 — ¿Existe un Buque inequívoco admisible?; [no] N24 — Reunir impedimentos previos |
| N10 | Sistema · Decision Node | ¿Existe un Buque inequívoco admisible? | Distingue Buque ya registrado, inequívocamente reconocido y admisible, de identidad nueva suficientemente sustentada; no equipara falta de información con ausencia de registro. | [sí] N20 — Revalidar reconocimiento del Buque existente; [no] N11 — Presentar propuesta de alta para confirmación |
| N11 | Sistema · Action | Presentar propuesta de alta para confirmación | Presenta identidad nueva, información admitida, características, fundamento y alcance pertinentes para confirmar, sin atribuir disponibilidad, aptitud o relaciones automáticas. | N12 — ¿Confirma la propuesta presentada? |
| N12 | Gestor · Decision Node | ¿Confirma la propuesta presentada? | El Gestor confirma o descarta la propuesta concreta de alta nueva; no confirmación impide crear el Buque por esa propuesta. | [sí] N13 — Revalidar propuesta, identidad y autorización; [no] N23 — Comunicar propuesta no confirmada |
| N13 | Sistema · Action | Revalidar propuesta, identidad y autorización | Revalida autorización, habilitación efectiva del control de Buques, embarcación, antecedentes, información, reglas y propuesta confirmada antes de registrar. Un cambio esencial, incluida deshabilitación o configuración no resoluble, impide aplicar la propuesta anterior; no cambia Configuracion ni crea una identidad alternativa. | N14 — ¿Sigue siendo aplicable la propuesta confirmada? |
| N14 | Sistema · Decision Node | ¿Sigue siendo aplicable la propuesta confirmada? | Comprueba identidad nueva y condiciones vigentes para registrar exactamente la propuesta confirmada, sin convertirla silenciosamente en edición o reconocimiento de otro registro. | [sí] N15 — Registrar Buque y conservar fundamento e histórico; [no] N24 — Reunir impedimentos previos |
| N15 | Sistema · Action | Registrar Buque y conservar fundamento e histórico | Registra identidad nueva e información admitida y conserva fundamento, alcance, actor u origen, condiciones de Configuracion aplicadas cuando sean necesarias y Fechas e histórico exigibles; sin crear base, Centro, contactos o asignaciones ni presuponer atomicidad técnica. | N16 — ¿Está comprobada la conservación exigible? |
| N16 | Sistema · Decision Node | ¿Está comprobada la conservación exigible? | Comprueba identidad, información registrada y fundamento e histórico realmente exigibles; parcialidad, fallo o indeterminación no acreditan alta íntegramente conservada. | [sí] N17 — Comunicar Buque registrado; [no] N18 — Delimitar conservación y límites conocidos |
| N17 | Sistema · Action | Comunicar Buque registrado | Comunica identidad nueva realmente registrada y alcance pertinente, sin acreditar inscripción oficial, propiedad, disponibilidad, aptitud, asignación o uso. | N27 — Fin |
| N18 | Sistema · Action | Delimitar conservación y límites conocidos | Determina hechos conocidos tras intentar registrar, información conservada y obligaciones no satisfechas o indeterminadas, sin suponer ausencia de efectos o rollback. | N19 — Comunicar resultado limitado de conservación |
| N19 | Sistema · Action | Comunicar resultado limitado de conservación | Comunica hechos y límites del intento de alta sin éxito íntegro, repetición automática o reversión supuestos; no lo equipara a impedimento previo. | N27 — Fin |
| N20 | Sistema · Action | Revalidar reconocimiento del Buque existente | Revalida identidad existente, información suficiente, admisibilidad, autorización y habilitación efectiva de este recorrido ordinario y atiende la trazabilidad exigible del reconocimiento. No edita, reactiva o registra otra identidad; impedir esta actuación no vuelve inexistente el Buque ni elimina su histórico. | N21 — ¿Puede comunicarse el reconocimiento autorizado? |
| N21 | Sistema · Decision Node | ¿Puede comunicarse el reconocimiento autorizado? | Comprueba reconocimiento vigente, sustentado y autorizado y obligaciones aplicables satisfechas; si no puede sostenerse impide respuesta afirmativa sin crear un Buque nuevo. | [sí] N22 — Comunicar Buque existente reconocido; [no] N24 — Reunir impedimentos previos |
| N22 | Sistema · Action | Comunicar Buque existente reconocido | Comunica referencia existente y alcance inequívocamente reconocidos bajo autorización vigente, sin afirmar alta nueva, modificación, disponibilidad o aptitud. | N27 — Fin |
| N23 | Sistema · Action | Comunicar propuesta no confirmada | Comunica propuesta nueva no aplicada por no confirmación, sin crear Buque o afirmar baja, fallo posterior o reversión. | N27 — Fin |
| N24 | Sistema · Merge Node | Reunir impedimentos previos | Reúne alternativamente autorización insuficiente, control de Buques deshabilitado o configuración esencial no resoluble, identidad o antecedentes no interpretables, propuesta inadmisible y revalidación insuficiente, conservando la causa sin sincronizar recorridos concurrentes. | N25 — Conservar motivo permitido del impedimento |
| N25 | Sistema · Action | Conservar motivo permitido del impedimento | Conserva motivo y trazabilidad permitidos y exigibles del impedimento sin crear Buque o revelar antecedentes protegidos; límites conocidos se incluyen en respuesta. | N26 — Comunicar registro impedido |
| N26 | Sistema · Action | Comunicar registro impedido | Comunica impedimento permitido y límites conocidos sin alta nueva, reconocimiento no sustentado o información fuera de autorización. | N27 — Fin |
| N27 | Sistema · Activity Final Node | Fin | Finaliza con Buque nuevo registrado, existente reconocido, no confirmación, impedimento previo o conservación limitada comunicados, sin acreditar disponibilidad o aptitud ni crear relaciones o usos automáticamente. | Sin salida |

## 3. Flujos y convergencias

| Origen | Destino | Guarda |
| --- | --- | --- |
| N01 — Inicio | N02 — Solicitar registro de Buque | Sin guarda |
| N02 — Solicitar registro de Buque | N03 — Determinar contexto y autorización | Sin guarda |
| N03 — Determinar contexto y autorización | N04 — ¿Puede iniciarse el registro solicitado? | Sin guarda |
| N04 — ¿Puede iniciarse el registro solicitado? | N05 — Recuperar antecedentes y reglas permitidos | sí |
| N04 — ¿Puede iniciarse el registro solicitado? | N24 — Reunir impedimentos previos | no |
| N05 — Recuperar antecedentes y reglas permitidos | N06 — ¿Es inequívoca la identidad y su correspondencia? | Sin guarda |
| N06 — ¿Es inequívoca la identidad y su correspondencia? | N07 — Precisar información y alcance del registro | sí |
| N06 — ¿Es inequívoca la identidad y su correspondencia? | N24 — Reunir impedimentos previos | no |
| N07 — Precisar información y alcance del registro | N08 — Valorar propuesta, clasificación y admisibilidad | Sin guarda |
| N08 — Valorar propuesta, clasificación y admisibilidad | N09 — ¿Es admisible el registro o reconocimiento solicitado? | Sin guarda |
| N09 — ¿Es admisible el registro o reconocimiento solicitado? | N10 — ¿Existe un Buque inequívoco admisible? | sí |
| N09 — ¿Es admisible el registro o reconocimiento solicitado? | N24 — Reunir impedimentos previos | no |
| N10 — ¿Existe un Buque inequívoco admisible? | N20 — Revalidar reconocimiento del Buque existente | sí |
| N10 — ¿Existe un Buque inequívoco admisible? | N11 — Presentar propuesta de alta para confirmación | no |
| N11 — Presentar propuesta de alta para confirmación | N12 — ¿Confirma la propuesta presentada? | Sin guarda |
| N12 — ¿Confirma la propuesta presentada? | N13 — Revalidar propuesta, identidad y autorización | sí |
| N12 — ¿Confirma la propuesta presentada? | N23 — Comunicar propuesta no confirmada | no |
| N13 — Revalidar propuesta, identidad y autorización | N14 — ¿Sigue siendo aplicable la propuesta confirmada? | Sin guarda |
| N14 — ¿Sigue siendo aplicable la propuesta confirmada? | N15 — Registrar Buque y conservar fundamento e histórico | sí |
| N14 — ¿Sigue siendo aplicable la propuesta confirmada? | N24 — Reunir impedimentos previos | no |
| N15 — Registrar Buque y conservar fundamento e histórico | N16 — ¿Está comprobada la conservación exigible? | Sin guarda |
| N16 — ¿Está comprobada la conservación exigible? | N17 — Comunicar Buque registrado | sí |
| N16 — ¿Está comprobada la conservación exigible? | N18 — Delimitar conservación y límites conocidos | no |
| N18 — Delimitar conservación y límites conocidos | N19 — Comunicar resultado limitado de conservación | Sin guarda |
| N20 — Revalidar reconocimiento del Buque existente | N21 — ¿Puede comunicarse el reconocimiento autorizado? | Sin guarda |
| N21 — ¿Puede comunicarse el reconocimiento autorizado? | N22 — Comunicar Buque existente reconocido | sí |
| N21 — ¿Puede comunicarse el reconocimiento autorizado? | N24 — Reunir impedimentos previos | no |
| N24 — Reunir impedimentos previos | N25 — Conservar motivo permitido del impedimento | Sin guarda |
| N25 — Conservar motivo permitido del impedimento | N26 — Comunicar registro impedido | Sin guarda |
| N17 — Comunicar Buque registrado | N27 — Fin | Sin guarda |
| N19 — Comunicar resultado limitado de conservación | N27 — Fin | Sin guarda |
| N22 — Comunicar Buque existente reconocido | N27 — Fin | Sin guarda |
| N23 — Comunicar propuesta no confirmada | N27 — Fin | Sin guarda |
| N26 — Comunicar registro impedido | N27 — Fin | Sin guarda |

Comprobar 27 nodos, dos particiones, 34 flujos, ocho decisiones, un Merge y 16 guardas. Cada Action con una entrada y una salida. Decisiones con una entrada y salidas sí/no excluyentes. N24 reúne cinco impedimentos alternativos; no Fork/Join. Cinco comunicaciones terminales llegan al mismo Fin; todos los nodos alcanzables y con recorrido hasta Fin. Sin bucle automático.

## 4. Correspondencia y aceptación

CU-088 §7 pasos 1–3: N02–N06; pasos 4–6: N07–N10; pasos 7–9: N11–N14; pasos 10–12: N15–N17. A1: N20–N22; A2: N23; E1–E4: N24–N26; E5: N18–N19.

N05 no requiere Buque previo y N06 impide interpretar antecedentes desconocidos como identidad nueva. N08/N09 comprueban admisibilidad conjunta; N10 separa existente de nuevo antes de confirmar alta. N20/N21 revalida reconocimiento y obligaciones aplicables sin edición. N13/N14 evita duplicar un existente surgido después de confirmar. Cinco desenlaces sin Centro/base/asignación automáticos; límites posteriores no prueban ausencia de efectos o reversión.

## 5. Estado y pendientes

**Estado vigente: 1.2 — Consolidado.** Coordinación de Configuracion cerrada: XMI e imagen conformes y revisión compatible completada. Sin nuevas modificaciones de modelo. La primera consolidación 1.0 y sus antecedentes conservan su alcance histórico.

**Histórico de la fase En revisión:**



**Estado vigente: 0.1 — En revisión.** Revisión formal/global completada en el apartado final y contraste material cerrado §26.348. Sin pendientes esenciales conocidos; esta fase se guarda antes de primera consolidación. Futura vista temática CU independiente.

**Antecedentes de preparación y contraste (estados de fases anteriores):**

**Primer contraste material 2026-10-24 (§26.347): una guarda por corregir.** Inspeccionados visualmente **DA-087 — Registrar un Buque.jpg** y estructuralmente **fav(1).xmi** aportados para este diagrama. Coinciden **27 nodos, dos particiones, 34 flujos, ocho decisiones, un Merge y 16 guardas presentes**. Nombres, tipos y marcadores, pertenencias, Documentation del diagrama/particiones/27 nodos —incluido Fin— y extremos semánticos/gráficos conformes. Una de las guardas tiene valor incorrecto; no falta un flujo o elemento.

**Único ajuste en Visual Paradigm:** cambiar de **sí** a **no** el valor de Guard del Control Flow desde **N12 — ¿Confirma la propuesta presentada?** hasta **N23 — Comunicar propuesta no confirmada**. Mantener **sí** en la rama de N12 hacia **N13 — Revalidar propuesta, identidad y autorización**. La rama de no confirmación muestra sí tanto en imagen como en XMI; las dos alternativas de la decisión deben ser excluyentes. No crear otro flujo o cambiar extremos.

La imagen muestra nombres completos y permite seguir alta nueva, reconocimiento de existente, no confirmación, impedimentos y conservación limitada. N24 reúne cinco impedimentos alternativos y cinco comunicaciones terminales llegan al mismo Fin. Actions con una entrada y una salida; puentes distinguen cruces de conexiones, sin bucle o sincronización impuestos. No otros ajustes materiales detectados.

CU-088, DA-087 y ambas guías mantienen **0.1 — En elaboración**. Contraste material abierto hasta comprobar en imagen/XMI el valor **no** de la guarda corregida; revisión formal/global y primera consolidación posteriores. Sin cambio de fuente funcional o Documentation. Futura vista CU independiente; sin DS adicional reservado. El nombre fav(1).xmi identifica esta aportación concreta, no exportaciones anteriores de igual nombre.

**Contraste material cerrado 2026-10-24 (§26.348):** inspeccionados visualmente **DA-087 — Registrar un Buque(1).jpg** y estructuralmente **fav(2).xmi** aportados para este diagrama. La guarda de **N12 — ¿Confirma la propuesta presentada? → N23 — Comunicar propuesta no confirmada** es ahora **no**, tanto en imagen como en XMI; la rama hacia N13 conserva **sí**. Resuelto el único ajuste de §26.347.

Coinciden **27 nodos, dos particiones, 34 flujos, ocho decisiones, un Merge y 16 guardas**. Nombres, tipos y marcadores, pertenencias, Documentation del diagrama/particiones/27 nodos —incluido Fin—, guardas y extremos semánticos/gráficos conformes. Sin diferencias materiales pendientes en Visual Paradigm.

La imagen permite seguir alta nueva, reconocimiento de existente, no confirmación, impedimentos y conservación limitada. N24 reúne cinco impedimentos alternativos y cinco comunicaciones terminales llegan al mismo Fin. Nombres completos, guardas legibles y cruces con puentes diferenciados de conexiones; Actions con una entrada y una salida, sin bucles o sincronización impuestos. El registro no acredita disponibilidad o aptitud ni crea automáticamente base, Centro o asignación.

CU-088, DA-087 y ambas guías mantienen **0.1 — En elaboración**. Siguiente fase: revisión formal CU-000 §25 / DA-000 §19 y global ARQ-000 §21.18, con fase En revisión guardada antes de primera consolidación. Futura materialización y contraste de vista CU independientes, no acreditados por el DA. Sin DS adicional reservado. El nombre fav(2).xmi identifica esta aportación concreta, no exportaciones anteriores de igual nombre.

**0.1 — En elaboración.** Contraste material cerrado (§26.348), sin diferencias pendientes en Visual Paradigm. Revisión formal CU-000 §25 / DA-000 §19, revisión global ARQ-000 §21.18 y primera consolidación pendientes; esta última requiere fase En revisión guardada. Futura vista CU y contraste independientes.

Guía DA (referencia de trabajo: `../../../implementacion/visual-paradigm/diagramas-actividad/DA-087-Implementacion-Visual-Paradigm.md`). Documentation de Fin verificable en XMI sin exigir visibilidad en imagen; XMI no sustituye revisión visual.

## 6. Revisión formal y global

| Criterios | Dictamen | Evidencia |
| --- | --- | --- |
| 1–6 | Conforme | CU-088, RN/RF y dominio identificados; DA justificado por identidad nueva/existente, facultad, confirmación y conservación. Nivel funcional/conceptual y uso histórico como apoyo. |
| 7–10 | Conforme | 27 nodos con granularidad y Documentation; guía secuencial con información material y Documentation adyacente desde creación. |
| 11–16 | Conforme | Ocho decisiones con 16 guardas sí/no excluyentes. N10 distingue existente/nuevo; N24 Merge de cinco impedimentos alternativos, sin sincronización. |
| 17 | No aplicable | Sin concurrencia que requiera Fork/Join. |
| 18–24 | Conforme | Particiones Gestor/Sistema y convergencia alternativa justificadas; E1–E5 representadas sin servicios, componentes o Actores artificiales. |
| 25 | Conforme | N12 → N23 con guarda no representa no confirmación voluntaria, distinta de fallo, impedimento o baja; corrección material confirmada en §26.348. |
| 26 | No aplicable | Sin interrupción UML específica exigida en el alcance. |
| 27–31 | Conforme | N15/N16 separa registro intentado de alta completa; N18/N19 delimita límites sin rollback. N20/N21 protege reconocimiento; N23 no crea Buque. No disponibilidad o aptitud inferidas ni mecanismos técnicos anticipados. |
| 32–34 | Conforme | Fuentes trazables; guía con propietario Activity, partición, tipo, Name y Documentation, 34 flujos al existir extremos y tres comprobaciones progresivas. |
| 35 | Conforme | Imagen §26.348: nombres completos, guardas, alta nueva, reconocimiento, no confirmación, impedimentos y límites legibles; cinco comunicaciones a Fin y puentes en cruces. |
| 36 | No aplicable | Sin notas UML que sustituyan comportamiento. |
| 37–40 | Conforme | fav(2).xmi de la aportación de DA-087 y revisión visual §26.348 confirman nombres, tipos/marcadores, pertenencias, Documentation de diagrama/particiones/27 nodos, guardas y extremos semánticos/gráficos; Fin documentado. |
| 41–43 | Conforme | DA aclara decisión de identidad y desenlaces; identificador/rutas estables, con existencia y estado reflejados en inventario de familia. |

**Balance:** 43 criterios, 40 conformes y tres no aplicables (17/26/36).

**Veinte comprobaciones específicas:**

1. Conforme: Gestor con facultad de registro y ámbito real sin permiso universal por titularidad o contexto.
2. Conforme: Buque como embarcación independiente de Acta, Practica, Centro, Instructor, base y Plantilla.
3. Conforme: No matrícula, propietario, documento, Centro o base obligatorios universales sin fuente.
4. Conforme: Antecedentes protegidos y correspondencia suficientemente interpretables antes de admitir propuesta.
5. Conforme: Nombre, categoría, ubicación o titular declarados no prueban identidad por sí solos.
6. Conforme: Ambigüedad, contradicción o antecedentes desconocidos no autorizan duplicación, fusión o nueva identidad ficticia.
7. Conforme: Propuesta e información conjuntamente admisibles para identidad nueva o reconocimiento.
8. Conforme: Tipo contextual adaptable sin profundidad fija, atributos técnicos o equipamiento físico creado por categoría.
9. Conforme: Clasificación y situación operativa declaradas distintas de validación de uso concreto.
10. Conforme: Existente reconocido bajo revalidación y trazabilidad exigible, sin edición o reactivación.
11. Conforme: Identidad nueva con propuesta presentada antes de confirmación.
12. Conforme: No confirmación con guarda no N12 → N23, distinta de impedimento y fallo posterior.
13. Conforme: Revalidación previa al alta incluye existente surgido y cambios esenciales sin reutilizar confirmación para otro resultado.
14. Conforme: Alta conserva identidad, información admitida, alcance, fundamento, actor/origen y Fechas e histórico exigibles.
15. Conforme: Conservación parcial/fallida/indeterminada no es alta completa, ausencia de efectos o rollback confirmado.
16. Conforme: Cinco desenlaces y comunicaciones terminales claros y protegidos.
17. Conforme: Alta no acredita inscripción oficial, propiedad, homologación, disponibilidad, aptitud o uso.
18. Conforme: Base CU-059, Centro CU-060, asignación CU-011 y otras actuaciones no se ejecutan automáticamente.
19. Conforme: No proveedor registral, notificación, mantenimiento técnico, carga o superclase Recurso introducidos.
20. Conforme: Histórico independiente de Auditoria; consulta de Auditoria exclusivamente administrativa y futura vista CU independiente.


**Fuentes contrastadas:** RN-REC-011/RF-REC-008; RN-REC-001/002/003/006/007, RF-REC-001/002/003/004; RN-SEG-001, RN-AUD-001/002/003, RN-CFG-009 y RF-CFG-005; Fechas funcionales según fuentes cuando proceda. DOM-003 §§9.1–9.4 y DOM-004 §§12.7/13.5. Fronteras CU-059/CU-060 y contraste histórico Relaciones_Unificadas, Clase 19 §§11.1–11.6, realizados en selección §26.345, sin importación de diseño antiguo o atribución de procedimiento/Actor de alta expreso. CU-000 §§9.4/9.5 bis/11/17–19/23/25, DA-000 §19, DS-000 §§5/6.1, NOM-001 §§13–14, NOM-002, NOM-004 §§10–10.4 y ARQ-000 §21.18. Sin nuevo PRC/RN/RF o consolidación global de DOM-002/RF-000.

**Revisión global ARQ-000 §21.18:** propósito, alcance, estructura, coherencia interna, coherencia con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, ejemplos/escenarios, estado, versión, fecha, trazabilidad, normas y ubicación activa: 17 aspectos. Escenarios: facultad insuficiente, identidad ambigua, antecedentes desconocidos, propuesta inadmisible, existente reconocido/no reconocible, nueva identidad confirmada/no confirmada, cambio esencial o existente surgido antes de registrar, conservación completa/parcial/fallida/indeterminada, clasificación contextual y uso posterior independiente. Sin contradicción esencial conocida; no revisión universal de enlaces históricos o externos ajenos al conjunto.

**Revisión formal y global 2026-10-24 (§26.349):** evaluados **48 criterios CU: 45 conformes en el alcance aplicable y tres no aplicables (27/28/43)**; **43 criterios DA: 40 conformes y tres no aplicables (17/26/36)**. Criterio DA 25 conforme por no confirmación voluntaria diferenciada de fallos. Veinte comprobaciones específicas y 17 aspectos de gobierno revisados sin impedimentos esenciales conocidos. Contraste material cerrado §26.348; sin cambios de nombres, Documentation, guardas o conexiones.

CU-088, DA-087 y guía DA pasan a **0.1 — En revisión**, fase diferenciada previa a primera consolidación. Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste en vista temática útil pendientes. Todavía no se declara primera consolidación.

**Primera consolidación 2026-10-24 (§26.350):** CU-088, DA-087 y guía DA alcanzan **1.0 — Consolidado**, tras fase **0.1 En revisión guardada** (§26.349), contraste material cerrado (§26.348) y comprobación global final. CU: 48 criterios, 45 conformes en el alcance aplicable y tres no aplicables (27/28/43). DA: 43 criterios, 40 conformes y tres no aplicables (17/26/36), con criterio 25 conforme por no confirmación diferenciada de fallos. Veinte comprobaciones específicas y 17 aspectos de gobierno revisados sin pendientes esenciales conocidos en el alcance consolidado.

Actor **Gestor** con facultad específica de registro y ámbito real. Identidad nueva de embarcación o Buque existente inequívoco reconocido sin duplicación. Cinco desenlaces: alta nueva conservada, existente reconocido, no confirmación, impedimento previo y conservación limitada. Se mantienen **27 nodos, dos particiones, 34 flujos, ocho decisiones, un Merge y 16 guardas**. Sin cambios de nombres, Documentation, guardas o conexiones respecto de la imagen corregida y fav(2).xmi de esta aportación; guarda no N12 → N23 y Documentation de Fin conformes.

Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste en vista temática útil pendientes de forma independiente. Sin UCD individual exigido o DS adicional reservado. Registrar no acredita propiedad, inscripción oficial, homologación, disponibilidad, aptitud o uso, ni crea automáticamente base, Centro, contactos, Documentos o asignación. Tipo contextual adaptable no impone obligaciones o capacidades por etiquetas. CU-059/CU-060 y demás objetivos consolidados conservan sus fronteras. Auditoria sigue consultable exclusivamente por Administrador del Sistema.

**Comprobación global final:** propósito, alcance, estructura, coherencia interna y con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, ejemplos/escenarios, estado, versión, fecha, trazabilidad, normas y ubicaciones activas revisados conforme a ARQ-000 §21.18. RN-REC-011/RF-REC-008; RN-REC-001/002/003/006/007, RF-REC-001/002/003/004, RN-SEG-001, RN-AUD-001/002/003, RN-CFG-009, RF-CFG-005 y Fechas pertinentes; DOM-003 §§9.1–9.4 y DOM-004 §§12.7/13.5 permanecen compatibles. Fronteras CU-059/CU-060, asignación y uso preservadas. Contraste de antecedentes y propuesta suficiente sin identidad por semejanza o ausencia por desconocimiento. Reconocimiento revalidado sin edición/reactivación; identidad nueva confirmada y revalidada antes de registrar, incluido control de existente surgido. No confirmación e impedimento previo no crean Buque por esa propuesta; conservación parcial/fallida/indeterminada no es alta completa, ausencia de efectos o rollback confirmado. Histórico independiente de Auditoria; sin validaciones técnicas antiguas o relación Centro/amarre importadas. Sin contradicción esencial conocida; fuente, cabeceras, guías e índices coordinados. Primera versión 1.0 conforme a NOM-001 §14.4.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
