# DA-088 — Registrar un Vehiculo

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-088 — Registrar un Vehiculo.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-088 — Registrar un Vehiculo |
| **Identificador** | DA-088 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-24 |
| **Última revisión** | 2026-10-25 |
| **Descripción** | Representa el registro autorizado de Vehiculo mediante contraste de identidad y antecedentes, propuesta admisible, reconocimiento de existente o confirmación de alta nueva, revalidación y conservación exigible, sin confundir existencia con disponibilidad, compatibilidad, habilitación del conductor o traslado efectivo. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-002 · DOM-003 · DOM-004 · RF-000 · CU-011 · CU-012 · CU-088 · CU-089 · DA-088 |
| **Dependencias** | RF-REC-009 · RN-REC-012 · RF-REC-001/002/005/006 · RN-REC-001/002/003/008/009 · RN-SEG-001 · RN-AUD-001/002/003 · RN-CFG-009 |
| **Palabras clave** | Vehiculo, transporte terrestre, alta, identidad, Gestor, compatibilidad, histórico, reconocimiento |

---

## Índice

- [1. Alcance y particiones](#1-alcance-y-particiones)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Flujos y convergencias](#3-flujos-y-convergencias)
- [4. Correspondencia y aceptación](#4-correspondencia-y-aceptación)
- [5. Estado y pendientes](#5-estado-y-pendientes)
- [6. Revisión formal y global](#6-revisión-formal-y-global)

---

## 1. Alcance y particiones

Nivel funcional o conceptual de [CU-089](../../../05-casos-uso/CU-08-recursos-logistica/CU-089-Registrar-un-Vehiculo.md).

Gestor canónico de gestión ordinaria según CU-000 §9.5 bis, con facultad específica de registro y ámbito real, incluidas referencias y Empresas pertinentes. Su condición, titularidad declarada o acceso a una actividad no conceden permiso universal. Vehiculo, Remolque, conductor, propietario o proveedor no se convierten en Actores por ser información de la propuesta.

**Documentation exacta del diagrama:**

> Representa el registro autorizado de Vehiculo mediante contraste de identidad y antecedentes, propuesta admisible, reconocimiento de existente o confirmación de alta nueva, revalidación y conservación exigible, sin confundir existencia con disponibilidad, compatibilidad, habilitación del conductor o traslado efectivo.

**Partición Gestor — Documentation exacta:**

> Representa al Gestor que solicita registrar un Vehiculo, precisa información y alcance y confirma o no confirma la propuesta nueva bajo facultad específica.

**Partición Sistema — Documentation exacta:**

> Representa la autorización, recuperación de antecedentes, contraste de identidad y admisibilidad, reconocimiento de existente, presentación y revalidación de alta nueva, conservación exigible y comunicación del resultado real.

## 2. Nodos y recorrido canónico

Referencias auxiliares fuera de Name y Documentation UML.

| Referencia | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Inicia una solicitud de registro funcional de un vehículo terrestre como Vehiculo reutilizable. | N02 — Solicitar registro de Vehiculo |
| N02 | Gestor · Action | Solicitar registro de Vehiculo | Solicita registrar un vehículo terrestre aportando referencias y contexto iniciales, sin pedir por ello compatibilidad, conductor, asignación o traslado. | N03 — Determinar contexto y autorización |
| N03 | Sistema · Action | Determinar contexto y autorización | Determina identidad de acceso, actuación y ámbito real y autorización específica; Gestor, titular declarado o acceso a una actividad no conceden facultad universal. | N04 — ¿Está autorizado el registro solicitado? |
| N04 | Sistema · Decision Node | ¿Está autorizado el registro solicitado? | Comprueba autorización de registro y ámbito pertinente antes de recuperar o presentar antecedentes protegidos. | [sí] N05 — Recuperar antecedentes y reglas permitidos; [no] N24 — Reunir impedimentos previos |
| N05 | Sistema · Action | Recuperar antecedentes y reglas permitidos | Recupera referencias de vehículo terrestre, antecedentes existentes y reglas pertinentes dentro de autorización, sin exigir Vehiculo previo, Buque, Remolque, conductor o Desplazamiento. | N06 — ¿Es inequívoca la identidad y su correspondencia? |
| N06 | Sistema · Decision Node | ¿Es inequívoca la identidad y su correspondencia? | Comprueba suficiencia de identidad y contraste de antecedentes para distinguir vehículo terrestre nuevo de existente; ambigüedad o desconocimiento esenciales no autorizan alta duplicada o identidad por semejanza. | [sí] N07 — Precisar información y alcance del registro; [no] N24 — Reunir impedimentos previos |
| N07 | Gestor · Action | Precisar información y alcance del registro | Precisa información, características, fundamento y alcance admitidos por fuentes responsables, sin matrícula, propietario, documento, conductor o Remolque universales inventados. | N08 — Valorar propuesta, clasificación y admisibilidad |
| N08 | Sistema · Action | Valorar propuesta, clasificación y admisibilidad | Comprueba conjuntamente información suficiente, identidad y alcance y Tipo contextual aplicable; categoría o situación declaradas no acreditan disponibilidad o aptitud, y reconocer existente no permite editarlo. | N09 — ¿Es admisible el registro o reconocimiento solicitado? |
| N09 | Sistema · Decision Node | ¿Es admisible el registro o reconocimiento solicitado? | Comprueba que la propuesta y su información son admisibles para alta nueva o reconocimiento de existente; conflicto, insuficiencia o necesidad de modificar otra identidad impiden este recorrido. | [sí] N10 — ¿Existe un Vehiculo inequívoco admisible?; [no] N24 — Reunir impedimentos previos |
| N10 | Sistema · Decision Node | ¿Existe un Vehiculo inequívoco admisible? | Distingue Vehiculo ya registrado, inequívocamente reconocido y admisible, de identidad nueva suficientemente sustentada; no equipara falta de información con ausencia de registro. | [sí] N20 — Revalidar reconocimiento del Vehiculo existente; [no] N11 — Presentar propuesta de alta para confirmación |
| N11 | Sistema · Action | Presentar propuesta de alta para confirmación | Presenta identidad nueva, información admitida, características, fundamento y alcance pertinentes para confirmar, sin atribuir disponibilidad, aptitud o relaciones automáticas. | N12 — ¿Confirma la propuesta presentada? |
| N12 | Gestor · Decision Node | ¿Confirma la propuesta presentada? | El Gestor confirma o descarta la propuesta concreta de alta nueva; no confirmación impide crear el Vehiculo por esa propuesta. | [sí] N13 — Revalidar propuesta, identidad y autorización; [no] N23 — Comunicar propuesta no confirmada |
| N13 | Sistema · Action | Revalidar propuesta, identidad y autorización | Revalida autorización, vehículo terrestre, antecedentes, información, reglas y propuesta confirmada antes de registrar; existente surgido o cambio esencial impiden aplicar la propuesta anterior. | N14 — ¿Sigue siendo aplicable la propuesta confirmada? |
| N14 | Sistema · Decision Node | ¿Sigue siendo aplicable la propuesta confirmada? | Comprueba identidad nueva y condiciones vigentes para registrar exactamente la propuesta confirmada, sin convertirla silenciosamente en edición o reconocimiento de otro registro. | [sí] N15 — Registrar Vehiculo y conservar fundamento e histórico; [no] N24 — Reunir impedimentos previos |
| N15 | Sistema · Action | Registrar Vehiculo y conservar fundamento e histórico | Registra identidad nueva e información admitida y conserva fundamento, alcance, actor u origen y Fechas e histórico exigibles; sin crear conductor, compatibilidad, contactos, asignación o traslado ni presuponer atomicidad técnica. | N16 — ¿Está comprobada la conservación exigible? |
| N16 | Sistema · Decision Node | ¿Está comprobada la conservación exigible? | Comprueba identidad, información registrada y fundamento e histórico realmente exigibles; parcialidad, fallo o indeterminación no acreditan alta íntegramente conservada. | [sí] N17 — Comunicar Vehiculo registrado; [no] N18 — Delimitar conservación y límites conocidos |
| N17 | Sistema · Action | Comunicar Vehiculo registrado | Comunica identidad nueva realmente registrada y alcance pertinente, sin acreditar inscripción oficial, propiedad, disponibilidad, compatibilidad, habilitación del conductor o uso. | N27 — Fin |
| N18 | Sistema · Action | Delimitar conservación y límites conocidos | Determina hechos conocidos tras intentar registrar, información conservada y obligaciones no satisfechas o indeterminadas, sin suponer ausencia de efectos o rollback. | N19 — Comunicar resultado limitado de conservación |
| N19 | Sistema · Action | Comunicar resultado limitado de conservación | Comunica hechos y límites del intento de alta sin éxito íntegro, repetición automática o reversión supuestos; no lo equipara a impedimento previo. | N27 — Fin |
| N20 | Sistema · Action | Revalidar reconocimiento del Vehiculo existente | Revalida identidad existente, información suficiente, admisibilidad y autorización de respuesta y atiende trazabilidad realmente exigible de reconocimiento, sin editar, reactivar o registrar otra identidad. | N21 — ¿Puede comunicarse el reconocimiento autorizado? |
| N21 | Sistema · Decision Node | ¿Puede comunicarse el reconocimiento autorizado? | Comprueba reconocimiento vigente, sustentado y autorizado y obligaciones aplicables satisfechas; si no puede sostenerse impide respuesta afirmativa sin crear un Vehiculo nuevo. | [sí] N22 — Comunicar Vehiculo existente reconocido; [no] N24 — Reunir impedimentos previos |
| N22 | Sistema · Action | Comunicar Vehiculo existente reconocido | Comunica referencia existente y alcance inequívocamente reconocidos bajo autorización vigente, sin afirmar alta nueva, modificación, disponibilidad o aptitud. | N27 — Fin |
| N23 | Sistema · Action | Comunicar propuesta no confirmada | Comunica propuesta nueva no aplicada por no confirmación, sin crear Vehiculo o afirmar baja, fallo posterior o reversión. | N27 — Fin |
| N24 | Sistema · Merge Node | Reunir impedimentos previos | Reúne alternativamente autorización insuficiente, identidad o antecedentes no interpretables, propuesta inadmisible y revalidación insuficiente, sin sincronizar recorridos concurrentes. | N25 — Conservar motivo permitido del impedimento |
| N25 | Sistema · Action | Conservar motivo permitido del impedimento | Conserva motivo y trazabilidad permitidos y exigibles del impedimento sin crear Vehiculo o revelar antecedentes protegidos; límites conocidos se incluyen en respuesta. | N26 — Comunicar registro impedido |
| N26 | Sistema · Action | Comunicar registro impedido | Comunica impedimento permitido y límites conocidos sin alta nueva, reconocimiento no sustentado o información fuera de autorización. | N27 — Fin |
| N27 | Sistema · Activity Final Node | Fin | Finaliza con Vehiculo nuevo registrado, existente reconocido, no confirmación, impedimento previo o conservación limitada comunicados, sin acreditar disponibilidad o compatibilidad ni crear conductor, relaciones o traslados automáticamente. | Sin salida |

## 3. Flujos y convergencias

| Origen | Destino | Guarda |
| --- | --- | --- |
| N01 — Inicio | N02 — Solicitar registro de Vehiculo | Sin guarda |
| N02 — Solicitar registro de Vehiculo | N03 — Determinar contexto y autorización | Sin guarda |
| N03 — Determinar contexto y autorización | N04 — ¿Está autorizado el registro solicitado? | Sin guarda |
| N04 — ¿Está autorizado el registro solicitado? | N05 — Recuperar antecedentes y reglas permitidos | sí |
| N04 — ¿Está autorizado el registro solicitado? | N24 — Reunir impedimentos previos | no |
| N05 — Recuperar antecedentes y reglas permitidos | N06 — ¿Es inequívoca la identidad y su correspondencia? | Sin guarda |
| N06 — ¿Es inequívoca la identidad y su correspondencia? | N07 — Precisar información y alcance del registro | sí |
| N06 — ¿Es inequívoca la identidad y su correspondencia? | N24 — Reunir impedimentos previos | no |
| N07 — Precisar información y alcance del registro | N08 — Valorar propuesta, clasificación y admisibilidad | Sin guarda |
| N08 — Valorar propuesta, clasificación y admisibilidad | N09 — ¿Es admisible el registro o reconocimiento solicitado? | Sin guarda |
| N09 — ¿Es admisible el registro o reconocimiento solicitado? | N10 — ¿Existe un Vehiculo inequívoco admisible? | sí |
| N09 — ¿Es admisible el registro o reconocimiento solicitado? | N24 — Reunir impedimentos previos | no |
| N10 — ¿Existe un Vehiculo inequívoco admisible? | N20 — Revalidar reconocimiento del Vehiculo existente | sí |
| N10 — ¿Existe un Vehiculo inequívoco admisible? | N11 — Presentar propuesta de alta para confirmación | no |
| N11 — Presentar propuesta de alta para confirmación | N12 — ¿Confirma la propuesta presentada? | Sin guarda |
| N12 — ¿Confirma la propuesta presentada? | N13 — Revalidar propuesta, identidad y autorización | sí |
| N12 — ¿Confirma la propuesta presentada? | N23 — Comunicar propuesta no confirmada | no |
| N13 — Revalidar propuesta, identidad y autorización | N14 — ¿Sigue siendo aplicable la propuesta confirmada? | Sin guarda |
| N14 — ¿Sigue siendo aplicable la propuesta confirmada? | N15 — Registrar Vehiculo y conservar fundamento e histórico | sí |
| N14 — ¿Sigue siendo aplicable la propuesta confirmada? | N24 — Reunir impedimentos previos | no |
| N15 — Registrar Vehiculo y conservar fundamento e histórico | N16 — ¿Está comprobada la conservación exigible? | Sin guarda |
| N16 — ¿Está comprobada la conservación exigible? | N17 — Comunicar Vehiculo registrado | sí |
| N16 — ¿Está comprobada la conservación exigible? | N18 — Delimitar conservación y límites conocidos | no |
| N18 — Delimitar conservación y límites conocidos | N19 — Comunicar resultado limitado de conservación | Sin guarda |
| N20 — Revalidar reconocimiento del Vehiculo existente | N21 — ¿Puede comunicarse el reconocimiento autorizado? | Sin guarda |
| N21 — ¿Puede comunicarse el reconocimiento autorizado? | N22 — Comunicar Vehiculo existente reconocido | sí |
| N21 — ¿Puede comunicarse el reconocimiento autorizado? | N24 — Reunir impedimentos previos | no |
| N24 — Reunir impedimentos previos | N25 — Conservar motivo permitido del impedimento | Sin guarda |
| N25 — Conservar motivo permitido del impedimento | N26 — Comunicar registro impedido | Sin guarda |
| N17 — Comunicar Vehiculo registrado | N27 — Fin | Sin guarda |
| N19 — Comunicar resultado limitado de conservación | N27 — Fin | Sin guarda |
| N22 — Comunicar Vehiculo existente reconocido | N27 — Fin | Sin guarda |
| N23 — Comunicar propuesta no confirmada | N27 — Fin | Sin guarda |
| N26 — Comunicar registro impedido | N27 — Fin | Sin guarda |

Comprobar 27 nodos, dos particiones, 34 flujos, ocho decisiones, un Merge y 16 guardas. Cada Action con una entrada y una salida. Decisiones con una entrada y salidas sí/no excluyentes. N24 reúne cinco impedimentos alternativos; no Fork/Join. Cinco comunicaciones terminales llegan al mismo Fin; todos los nodos alcanzables y con recorrido hasta Fin. Sin bucle automático.

## 4. Correspondencia y aceptación

CU-089 §7 pasos 1–3: N02–N06; pasos 4–6: N07–N10; pasos 7–9: N11–N14; pasos 10–12: N15–N17. A1: N20–N22; A2: N23; E1–E4: N24–N26; E5: N18–N19.

N05 no requiere Vehiculo previo y N06 impide interpretar antecedentes desconocidos como identidad nueva. N08/N09 comprueban admisibilidad conjunta; N10 separa existente de nuevo antes de confirmar alta. N20/N21 revalida reconocimiento y obligaciones aplicables sin edición. N13/N14 evita duplicar un existente surgido después de confirmar. Cinco desenlaces sin conductor/compatibilidad/asignación/traslado automáticos; límites posteriores no prueban ausencia de efectos o reversión.

## 5. Estado y pendientes

**Estado vigente: 1.0 — Consolidado.** Primera consolidación §26.356 tras fase En revisión guardada y contraste material cerrado. Sin pendientes esenciales conocidos en este alcance; futura vista temática CU independiente.

**Histórico de la fase En revisión:**



**Estado vigente: 0.1 — En revisión.** Revisión formal/global completada en el apartado final y contraste material cerrado §26.354. Sin pendientes esenciales conocidos; esta fase se guarda antes de primera consolidación. Futura vista temática CU independiente.

**Antecedentes de preparación y contraste (estados de fases anteriores):**

**Primer contraste material 2026-10-25 (§26.353): Documentation de Fin pendiente.** Inspeccionados visualmente **DA-088 — Registrar un Vehiculo.jpg** y estructuralmente **fav(3).xmi**, aportación de esta revisión. Coinciden **27 nodos, dos particiones, 34 flujos, ocho decisiones, un Merge y 16 guardas**. Nombres, tipos y marcadores, pertenencias, guardas y extremos semánticos/gráficos conformes. Documentation del diagrama, ambas particiones y 26 nodos conforme. Única diferencia: la Documentation de **N27 — Fin** está vacía en el XMI.

**Único ajuste en Visual Paradigm:** incorporar en Documentation del Activity Final Node **Fin** el texto exacto de la fuente y la guía:

> Finaliza con Vehiculo nuevo registrado, existente reconocido, no confirmación, impedimento previo o conservación limitada comunicados, sin acreditar disponibilidad o compatibilidad ni crear conductor, relaciones o traslados automáticamente.

No modificar Name, tipo, flujos o guardas. La imagen permite seguir alta nueva, reconocimiento de existente, no confirmación, impedimentos y conservación limitada; cinco comunicaciones terminales llegan al mismo Fin. Cruces con puentes diferenciados de conexiones y nombres completos legibles; no otros ajustes materiales detectados. Las Actions tienen una entrada y una salida. Sin bucles o sincronización impuestos. Registro separado de compatibilidad, disponibilidad, habilitación del conductor y traslado efectivo.

CU-089, DA-088 y ambas guías mantienen **0.1 — En elaboración**. Contraste material abierto hasta verificar la Documentation de Fin en un XMI actualizado; **no se requiere que esa Documentation sea visible en la imagen ni una nueva imagen si el diagrama no cambia**. Revisión formal/global y primera consolidación posteriores. Futura vista CU independiente; sin DS adicional reservado. No se modifican los archivos aportados ni el texto funcional vigente. fav(3).xmi corresponde a la aportación libfile_0d702aba18c48191bd7e2d376d7c01df; imagen libfile_a5e478444c4481919aa717ceb274dfc3.

**Contraste material cerrado 2026-10-25 (§26.354):** inspeccionados visualmente **DA-088 — Registrar un Vehiculo(1).jpg** y estructuralmente **fav(5).xmi** de esta aportación. La Documentation de **N27 — Fin** ya contiene el texto exacto de la fuente y la guía; resuelto el único ajuste registrado en §26.353. Su comprobación se realiza en el XMI, sin exigir que la Documentation aparezca en la imagen.

Coinciden **27 nodos, dos particiones, 34 flujos, ocho decisiones, un Merge y 16 guardas**. Nombres, tipos y marcadores, pertenencias, Documentation del diagrama, ambas particiones y los 27 nodos —incluido Fin—, guardas y extremos semánticos/gráficos conformes. Sin diferencias materiales pendientes en Visual Paradigm.

La imagen permite seguir alta nueva, reconocimiento de existente, no confirmación, impedimentos y conservación limitada. N24 reúne cinco impedimentos alternativos y cinco comunicaciones terminales llegan al mismo Fin. Nombres completos, guardas legibles y cruces con puentes diferenciados de conexiones. Actions con una entrada y una salida, sin bucles o sincronización impuestos. El registro no acredita disponibilidad, compatibilidad o habilitación del conductor ni crea relaciones, asignaciones o traslados automáticamente.

CU-089, DA-088 y ambas guías mantienen **0.1 — En elaboración**. Siguiente fase: revisión formal CU-000 §25 / DA-000 §19 y global ARQ-000 §21.18, con fase En revisión guardada antes de primera consolidación. Futura materialización y contraste de vista CU independientes, no acreditados por el DA. Sin DS adicional reservado. No se modifican los archivos aportados ni el comportamiento funcional.

Evidencia de esta revisión: imagen libfile_8e29afdd0b248191ad3c1ff92c6531b0; XMI libfile_135ba84b75bc8191b66b5288f4d7f59b, SHA-256 a2f91325c2a9e730b1192f53b43fac2553f55b4b9e7e4f5b8b55ef365dae1ee9. El nombre fav(5).xmi identifica esta aportación concreta.

**0.1 — En elaboración.** Contraste material cerrado (§26.354), sin diferencias pendientes en Visual Paradigm. Revisión formal CU-000 §25 / DA-000 §19, revisión global ARQ-000 §21.18 y primera consolidación pendientes; esta última requiere fase En revisión guardada. Futura vista CU y contraste independientes.

Guía DA (referencia de trabajo: `../../../implementacion/visual-paradigm/diagramas-actividad/DA-088-Implementacion-Visual-Paradigm.md`). Documentation de Fin verificable en XMI sin exigir visibilidad en imagen; XMI no sustituye revisión visual.

## 6. Revisión formal y global

| Criterios | Dictamen | Evidencia |
| --- | --- | --- |
| 1–6 | Conforme | CU-089, RN/RF y dominio identificados; DA justificado por identidad nueva/existente, facultad, confirmación y conservación. Nivel funcional/conceptual y uso histórico como apoyo. |
| 7–10 | Conforme | 27 nodos con granularidad y Documentation; guía secuencial con información material y Documentation adyacente desde creación. |
| 11–16 | Conforme | Ocho decisiones con 16 guardas sí/no excluyentes. N10 distingue existente/nuevo; N24 Merge de cinco impedimentos alternativos, sin sincronización. |
| 17 | No aplicable | Sin concurrencia que requiera Fork/Join. |
| 18–24 | Conforme | Particiones Gestor/Sistema y convergencia alternativa justificadas; E1–E5 representadas sin servicios, componentes o Actores artificiales. |
| 25 | Conforme | N12 → N23 con guarda no representa no confirmación voluntaria, distinta de fallo, impedimento o baja; contraste material cerrado §26.354. |
| 26 | No aplicable | Sin interrupción UML específica exigida en el alcance. |
| 27–31 | Conforme | N15/N16 separa intento de alta de conservación completa; N18/N19 delimita límites sin rollback supuesto. N20/N21 protege reconocimiento; N23 no crea Vehiculo. No compatibilidad, disponibilidad o habilitación del conductor inferidas. |
| 32–34 | Conforme | Fuentes trazables; guía con propietario Activity, partición, tipo, Name y Documentation, 34 flujos al existir extremos y tres comprobaciones progresivas. |
| 35 | Conforme | Imagen §26.354: nombres completos, guardas, alta nueva, reconocimiento, no confirmación, impedimentos y límites legibles; cinco comunicaciones a Fin y puentes en cruces. |
| 36 | No aplicable | Sin notas UML que sustituyan comportamiento. |
| 37–40 | Conforme | fav(5).xmi de la aportación de DA-088 y revisión visual §26.354 confirman nombres, tipos/marcadores, pertenencias, Documentation de diagrama/particiones/27 nodos, guardas y extremos semánticos/gráficos; Fin documentado. |
| 41–43 | Conforme | DA aclara decisión de identidad y desenlaces; identificador/rutas estables, con existencia y estado reflejados en inventario de familia. |

**Balance:** 43 criterios, 40 conformes y tres no aplicables (17/26/36).

**Veinte comprobaciones específicas:**

1. Conforme: Gestor con facultad específica de registro y ámbito real, sin permiso universal por titularidad o contexto.
2. Conforme: Vehiculo terrestre reutilizable independiente de Buque, Remolque, Acta, ActaPractica y Desplazamiento.
3. Conforme: Alta útil también para transporte de Personas, materiales y equipamiento sin Remolque obligatorio.
4. Conforme: Sin matrícula, propiedad, conductor o documento universales inventados.
5. Conforme: Antecedentes autorizados e identidad suficientemente interpretables antes de admitir alta o reconocimiento.
6. Conforme: Coincidencias parciales o antecedentes desconocidos no prueban identidad ni ausencia de registro.
7. Conforme: Propuesta e información conjuntamente admisibles, sin duplicación, fusión o edición silenciosa.
8. Conforme: Tipo sólo cuando corresponda; sin catálogo de Buque trasladado, códigos o valores por defecto inventados.
9. Conforme: Clasificación y situación declaradas distintas de disponibilidad o adecuación para cualquier uso.
10. Conforme: Existente reconocido con autorización vigente y trazabilidad exigible, sin edición o reactivación.
11. Conforme: Identidad nueva con propuesta presentada antes de confirmación.
12. Conforme: No confirmación distinta de impedimento previo y conservación limitada posterior.
13. Conforme: Revalidación antes del alta incluye existente surgido o cambios esenciales, sin reutilizar confirmación para otro resultado.
14. Conforme: Alta conserva identidad, información admitida, fundamento, alcance, actor/origen y Fechas e histórico exigibles.
15. Conforme: Conservación parcial, fallida o indeterminada no acredita alta íntegra, ausencia de efectos o reversión.
16. Conforme: Cinco desenlaces con comunicaciones terminales al mismo Fin; su Documentation conforme en XMI actualizado.
17. Conforme: Registro no acredita inscripción oficial, propiedad, disponibilidad, compatibilidad o habilitación del conductor.
18. Conforme: Compatibilidades Remolque–Vehiculo y Buque–Remolque distintas; sin relación directa Buque–Vehiculo inferida.
19. Conforme: Sin conductor, contactos, Documentos, reserva, asignación, mantenimiento realizado o Desplazamiento automáticos.
20. Conforme: Histórico independiente de Auditoria; consulta de Auditoria sólo Administrador del Sistema. Futura vista CU independiente.


**Fuentes contrastadas:** RN-REC-012/RF-REC-009; RN-REC-001/002/003/008/009, RF-REC-001/002/005/006, RN-SEG-001, RN-AUD-001/002/003 y RN-CFG-009/RF-CFG-005; DOM-003 §§9.7–9.9. Tipo contextual sin catálogo específico de Vehiculo confirmado en selección §26.351. Fronteras CU-011/CU-012/CU-088 conforme a la delimitación vigente; antecedentes de Inventario-Fuentes y búsqueda histórica acotada registrados en §26.351, sin atribuir procedimiento de alta ni lectura histórica integral. CU-000 §25, DA-000 §19, NOM-001 §14.4, NOM-004 §§10.3–10.4 y ARQ-000 §21.18 revisados; evaluación DS-000 §§5/6.1 mantenida sin nueva colaboración temporal que justifique DS. Sin nuevo PRC/RN/RF ni consolidación global de DOM-002/RF-000.

**Revisión global ARQ-000 §21.18:** propósito, alcance, estructura, coherencia interna, coherencia con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, ejemplos/escenarios, estado, versión, fecha, trazabilidad, normas y ubicación activa: 17 aspectos. Escenarios: facultad insuficiente, identidad ambigua, antecedentes desconocidos, propuesta inadmisible, existente reconocido/no reconocible, nueva identidad confirmada/no confirmada, cambio esencial o existente surgido antes de registrar, conservación completa/parcial/fallida/indeterminada, clasificación contextual y uso posterior independiente. Sin contradicción esencial conocida; no revisión universal de enlaces históricos o externos ajenos al conjunto.

**Revisión formal y global 2026-10-25 (§26.355):** evaluados **48 criterios CU: 45 conformes en el alcance aplicable y tres no aplicables (27/28/43)**; **43 criterios DA: 40 conformes y tres no aplicables (17/26/36)**. Criterio DA 25 conforme por no confirmación voluntaria diferenciada de fallos. Veinte comprobaciones específicas y 17 aspectos de gobierno revisados sin impedimentos esenciales conocidos. Contraste material cerrado §26.354; sin cambios de nombres, Documentation, guardas o conexiones.

CU-089, DA-088 y guía DA pasan a **0.1 — En revisión**, fase diferenciada previa a primera consolidación. Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste en vista temática útil pendientes. Todavía no se declara primera consolidación.

**Primera consolidación 2026-10-25 (§26.356):** CU-089, DA-088 y guía DA alcanzan **1.0 — Consolidado**, tras fase **0.1 En revisión guardada** (§26.355), contraste material cerrado (§26.354) y comprobación global final. CU: 48 criterios, 45 conformes en el alcance aplicable y tres no aplicables (27/28/43). DA: 43 criterios, 40 conformes y tres no aplicables (17/26/36). Veinte comprobaciones específicas y 17 aspectos de gobierno revisados sin pendientes esenciales conocidos en el alcance consolidado.

Actor **Gestor** con facultad específica de registro y ámbito real. Identidad nueva de vehículo terrestre o Vehiculo existente inequívoco reconocido sin duplicación. Cinco desenlaces: alta nueva conservada, existente reconocido, no confirmación, impedimento previo y conservación limitada. Se mantienen **27 nodos, dos particiones, 34 flujos, ocho decisiones, un Merge y 16 guardas**. Sin cambios de nombres, Documentation, guardas o conexiones respecto de la imagen DA-088 — Registrar un Vehiculo(1).jpg y fav(5).xmi de §26.354; Documentation de Fin conforme.

Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste en vista temática útil pendientes de forma independiente. Sin UCD individual exigido o DS adicional reservado. Registrar no acredita inscripción oficial, propiedad, disponibilidad, compatibilidad, habilitación del conductor o uso. No crea conductor, contacto, Documento, reserva, relación de compatibilidad, asignación, mantenimiento realizado o Desplazamiento automáticamente. Compatibilidades Remolque–Vehiculo y Buque–Remolque independientes, sin relación directa Buque–Vehiculo inferida. Sin catálogo específico de Vehiculo confirmado, valores por defecto inventados o repertorio de Buque trasladado por analogía. Auditoria sigue consultable exclusivamente por Administrador del Sistema.

**Comprobación global final:** propósito, alcance, estructura, coherencia interna y con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, ejemplos/escenarios, estado, versión, fecha, trazabilidad, normas y ubicaciones activas comprobados conforme a ARQ-000 §21.18. RN-REC-012/RF-REC-009, RN-REC-001/002/003/008/009, RF-REC-001/002/005/006, RN-SEG-001, RN-AUD-001/002/003 y RN-CFG-009/RF-CFG-005 permanecen compatibles con el comportamiento documentado; DOM-003 §§9.7–9.9 conserva identidad y compatibilidades. Fronteras CU-011, CU-012 y CU-088 preservadas. Antecedentes y propuesta suficientes sin identidad por semejanza o ausencia por desconocimiento. Reconocimiento revalidado sin edición/reactivación; alta nueva confirmada y revalidada, incluido control de existente surgido tras confirmar. No confirmación e impedimento previo no crean Vehiculo por esa propuesta; conservación parcial/fallida/indeterminada no acredita alta completa, ausencia de efectos o rollback. Histórico independiente de Auditoria; sin validaciones antiguas, campos o catálogo específicos importados. Comprobadas guías, anclas, rutas e índices del conjunto; fuente y modelo material no cambian. Primera versión 1.0 conforme a NOM-001 §14.4. La selección §26.351 conserva su contraste histórico acotado como antecedente, sin nueva atribución de lectura integral.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
