# DA-085 — Consultar comunicaciones

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-085 — Consultar comunicaciones.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-085 — Consultar comunicaciones |
| **Identificador** | DA-085 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-22 |
| **Última revisión** | 2026-10-23 |
| **Descripción** | Representa la consulta protegida de comunicaciones mediante autorización, criterios admisibles, recuperación e interpretación, coincidencias o ausencia fundada, detalle solicitado, límites y revalidación de respuesta, manteniendo estados, Resultados e histórico sin ejecutar comunicaciones. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-002 · DOM-003 · RF-000 · CU-040 · CU-044 · CU-086 · DA-085 |
| **Dependencias** | RF-NOT-008 · RN-NOT-012 · RF-NOT-001/002/005/007 · RN-NOT-001/002/005/007/009/010/011 · RN-SEG-001 · RN-AUD-001/002/003 |
| **Palabras clave** | comunicaciones, consulta, histórico, Notificacion, NotificacionDestinatario, Usuario, autorización, alcance, Resultado |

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

Nivel funcional o conceptual de [CU-086](../../../05-casos-uso/CU-12-notificaciones/CU-086-Consultar-comunicaciones.md).

Usuario canónico según CU-000 §§9.4/9.5 bis. La autorización efectiva debe cubrir actuación, ámbito, coincidencias y detalle solicitado. Cuenta, condición de destinatario, titularidad o papel funcional no conceden acceso universal a contenido, destinos, otros destinatarios o histórico. No se crean Actores por permiso; Auditoria sigue consultable exclusivamente por Administrador del Sistema.

**Documentation exacta del diagrama:**

> Representa la consulta protegida de comunicaciones mediante autorización, criterios admisibles, recuperación e interpretación, coincidencias o ausencia fundada, detalle solicitado, límites y revalidación de respuesta, manteniendo estados, Resultados e histórico sin ejecutar comunicaciones.

**Partición Usuario — Documentation exacta:**

> Representa al Usuario que solicita búsqueda o detalle de comunicaciones y precisa criterios, referencias y alcance, sin acceso universal por cuenta, papel o condición de destinatario.

**Partición Sistema — Documentation exacta:**

> Representa la delimitación autorizada, recuperación e interpretación de comunicaciones e histórico, preparación del detalle solicitado y respuesta con límites y trazabilidad exigibles, sin enviar o alterar hechos funcionales.

## 2. Nodos y recorrido canónico

Referencias auxiliares fuera de Name y Documentation.

| Referencia | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Usuario · Initial Node | Inicio | Inicia una solicitud de búsqueda o detalle de comunicaciones conservadas. | N02 — Solicitar consulta de comunicaciones |
| N02 | Usuario · Action | Solicitar consulta de comunicaciones | Solicita buscar comunicaciones o consultar un detalle identificado, con contexto suficiente y sin proponer envío o modificación. | N03 — Determinar contexto y autorización de consulta |
| N03 | Sistema · Action | Determinar contexto y autorización de consulta | Determina identidad de acceso, actuación y ámbito inicial permitido; cuenta, papel o condición de destinatario no conceden consulta universal. | N04 — ¿Está autorizada la consulta en el contexto solicitado? |
| N04 | Sistema · Decision Node | ¿Está autorizada la consulta en el contexto solicitado? | Comprueba autorización efectiva inicial sobre actuación y ámbito antes de recuperar o presentar información protegida. | [sí] N05 — Precisar criterios y detalle requerido; [no] N22 — Reunir impedimentos de consulta |
| N05 | Usuario · Action | Precisar criterios y detalle requerido | Precisa criterios y alcance pertinentes y, cuando requiere detalle en esta solicitud, sus referencias; puede proceder de una consulta anterior sin exigir listado previo o todos los filtros. | N06 — Valorar criterios y contenido permitido |
| N06 | Sistema · Action | Valorar criterios y contenido permitido | Comprueba interpretación y admisibilidad de criterios, referencias y ámbito, incluido el detalle requerido; relaciones o coincidencias previas no amplían permisos ni permiten sustituir silenciosamente la petición por otra reducida. | N07 — ¿Son admisibles los criterios y el ámbito de consulta? |
| N07 | Sistema · Decision Node | ¿Son admisibles los criterios y el ámbito de consulta? | Comprueba que criterios, referencias, detalle solicitado y ámbito son suficientemente interpretables y permitidos; ambigüedad esencial o inadmisibilidad impiden esta consulta. | [sí] N08 — Recuperar comunicaciones y contexto autorizados; [no] N22 — Reunir impedimentos de consulta |
| N08 | Sistema · Action | Recuperar comunicaciones y contexto autorizados | Recupera comunicaciones pertinentes y contexto permitido, manteniendo identidades de Notificacion y NotificacionDestinatario y sin excluir por sí sola una Notificacion aún sin destinatarios materializados. | N09 — Interpretar información conservada y alcance de las fuentes |
| N09 | Sistema · Action | Interpretar información conservada y alcance de las fuentes | Distingue estados general e individual, intentos, Resultado vigente o consolidado e información histórica disponible, con Fechas, canal y destino pertinentes; detecta límites sin inferir fallo de ausencia de Resultado o entrega de programación o intento. | N10 — ¿Es suficiente el alcance efectivamente consultado? |
| N10 | Sistema · Decision Node | ¿Es suficiente el alcance efectivamente consultado? | Comprueba recuperación, interpretación y cobertura suficientes para distinguir coincidencias y ausencia fundada; fallo, parcialidad o cobertura desconocida conducen a límites, no a vacío. | [sí] N11 — ¿Existen coincidencias en el alcance consultado?; [no] N17 — Delimitar información y límites conocidos |
| N11 | Sistema · Decision Node | ¿Existen coincidencias en el alcance consultado? | Distingue comunicaciones pertinentes de consulta suficientemente fundada sin coincidencias, sólo dentro de criterios y ámbito efectivamente consultados. | [sí] N12 — Delimitar coincidencias y alcance permitido; [no] N15 — Delimitar consulta sin coincidencias |
| N12 | Sistema · Action | Delimitar coincidencias y alcance permitido | Delimita comunicaciones autorizadas con identidad y procedencia, sin producir estadísticas, otro Resultado o agregado entre Notificaciones ni conceder acceso automático a otros destinatarios o detalles. | N13 — ¿Se ha solicitado detalle en esta consulta? |
| N13 | Sistema · Decision Node | ¿Se ha solicitado detalle en esta consulta? | Comprueba si la petición ya delimitada requiere detalle o histórico de referencias identificadas; no presupone consulta del histórico completo de todas las coincidencias ni una nueva interacción obligatoria. | [sí] N14 — Preparar detalle e histórico autorizados; [no] N16 — Reunir resultado y alcance de consulta |
| N14 | Sistema · Action | Preparar detalle e histórico autorizados | Prepara sólo contenido, origen, destinatarios e histórico pertinentes, conservados y permitidos; distingue estados, intentos, Resultados, precisión de Fecha y canales sugerido, previsto y efectivo. Mantiene destino utilizado y evidencia de lectura o confirmación sin reconstruir hechos desde valores actuales; señala límites descubiertos sin inventar datos. | N16 — Reunir resultado y alcance de consulta |
| N15 | Sistema · Action | Delimitar consulta sin coincidencias | Delimita ausencia fundada de coincidencias en los criterios y alcance realmente consultados, sin acreditar inexistencia universal de comunicaciones o sustituir una referencia no encontrada por otra. | N16 — Reunir resultado y alcance de consulta |
| N16 | Sistema · Merge Node | Reunir resultado y alcance de consulta | Reúne alternativamente coincidencias sin detalle, detalle solicitado, ausencia fundada o información limitada antes de revalidar respuesta, sin sincronización o equivalencia de sus alcances. | N18 — Revalidar autorización y vigencia de la respuesta |
| N17 | Sistema · Action | Delimitar información y límites conocidos | Delimita información interpretable y límites de recuperación, cobertura, significado o histórico sin inventar vacío, hechos, evidencia de entrega o información protegida; comunica la limitación de detalle cuando corresponda. | N16 — Reunir resultado y alcance de consulta |
| N18 | Sistema · Action | Revalidar autorización y vigencia de la respuesta | Revalida actuación, ámbito, contenido y detalle permitido y vigencia suficiente antes de presentar coincidencias, histórico, ausencia o límites; no impone instantánea física o bloqueo técnico. | N19 — ¿Puede presentarse una respuesta vigente y autorizada? |
| N19 | Sistema · Decision Node | ¿Puede presentarse una respuesta vigente y autorizada? | Comprueba que la respuesta preparada continúa sustentable y protegida; cambio esencial de contexto o autorización impide presentarla como actual, íntegra o permitida. | [sí] N20 — Conservar fundamento y trazabilidad exigibles; [no] N22 — Reunir impedimentos de consulta |
| N20 | Sistema · Action | Conservar fundamento y trazabilidad exigibles | Conserva sólo fundamento, alcance y trazabilidad realmente exigibles de consulta o respuesta, sin copia universal, Auditoria recursiva o modificación de comunicaciones; no registra lectura o confirmación del destinatario. | N21 — ¿Está satisfecha la trazabilidad exigible de la consulta? |
| N21 | Sistema · Decision Node | ¿Está satisfecha la trazabilidad exigible de la consulta? | Comprueba obligaciones aplicables, satisfechas sin registro adicional cuando no existe exigencia; fallo, parcialidad o indeterminación esencial no acreditan finalización íntegra. | [sí] N25 — Comunicar información de comunicaciones y su alcance; [no] N26 — Comunicar límites de trazabilidad de la consulta |
| N22 | Sistema · Merge Node | Reunir impedimentos de consulta | Reúne alternativamente autorización inicial insuficiente, criterios o ámbito inadmisibles e imposibilidad de respuesta vigente y autorizada, sin sincronizar recorridos. | N23 — Conservar motivo permitido del impedimento |
| N23 | Sistema · Action | Conservar motivo permitido del impedimento | Conserva motivo y trazabilidad permitidos y exigibles del impedimento sin revelar información protegida o alterar comunicaciones; límites conocidos se incluyen en la respuesta. | N24 — Comunicar consulta impedida |
| N24 | Sistema · Action | Comunicar consulta impedida | Comunica impedimento permitido y límites conocidos sin presentar información protegida o convertir falta de autorización en consulta sin coincidencias. | N27 — Fin |
| N25 | Sistema · Action | Comunicar información de comunicaciones y su alcance | Comunica coincidencias y detalle solicitado sustentado, ausencia fundada o información limitada según el recorrido, con criterios, alcance y límites permitidos; no envía la Notificacion ni registra lectura, confirmación o un nuevo Resultado de comunicación. | N27 — Fin |
| N26 | Sistema · Action | Comunicar límites de trazabilidad de la consulta | Comunica alcance conocido y trazabilidad exigible no satisfecha o indeterminada sin éxito íntegro, repetición automática o rollback supuesto; no altera hechos consultados. | N27 — Fin |
| N27 | Sistema · Activity Final Node | Fin | Finaliza con coincidencias y detalle solicitado, ausencia fundada, información limitada, límites de trazabilidad o impedimento comunicados, sin enviar o modificar comunicaciones, estados, Resultados o histórico. | Sin salida |

## 3. Flujos y convergencias

| Origen | Destino | Guarda |
| --- | --- | --- |
| N01 — Inicio | N02 — Solicitar consulta de comunicaciones | Sin guarda |
| N02 — Solicitar consulta de comunicaciones | N03 — Determinar contexto y autorización de consulta | Sin guarda |
| N03 — Determinar contexto y autorización de consulta | N04 — ¿Está autorizada la consulta en el contexto solicitado? | Sin guarda |
| N04 — ¿Está autorizada la consulta en el contexto solicitado? | N05 — Precisar criterios y detalle requerido | sí |
| N04 — ¿Está autorizada la consulta en el contexto solicitado? | N22 — Reunir impedimentos de consulta | no |
| N05 — Precisar criterios y detalle requerido | N06 — Valorar criterios y contenido permitido | Sin guarda |
| N06 — Valorar criterios y contenido permitido | N07 — ¿Son admisibles los criterios y el ámbito de consulta? | Sin guarda |
| N07 — ¿Son admisibles los criterios y el ámbito de consulta? | N08 — Recuperar comunicaciones y contexto autorizados | sí |
| N07 — ¿Son admisibles los criterios y el ámbito de consulta? | N22 — Reunir impedimentos de consulta | no |
| N08 — Recuperar comunicaciones y contexto autorizados | N09 — Interpretar información conservada y alcance de las fuentes | Sin guarda |
| N09 — Interpretar información conservada y alcance de las fuentes | N10 — ¿Es suficiente el alcance efectivamente consultado? | Sin guarda |
| N10 — ¿Es suficiente el alcance efectivamente consultado? | N11 — ¿Existen coincidencias en el alcance consultado? | sí |
| N10 — ¿Es suficiente el alcance efectivamente consultado? | N17 — Delimitar información y límites conocidos | no |
| N11 — ¿Existen coincidencias en el alcance consultado? | N12 — Delimitar coincidencias y alcance permitido | sí |
| N11 — ¿Existen coincidencias en el alcance consultado? | N15 — Delimitar consulta sin coincidencias | no |
| N12 — Delimitar coincidencias y alcance permitido | N13 — ¿Se ha solicitado detalle en esta consulta? | Sin guarda |
| N13 — ¿Se ha solicitado detalle en esta consulta? | N14 — Preparar detalle e histórico autorizados | sí |
| N13 — ¿Se ha solicitado detalle en esta consulta? | N16 — Reunir resultado y alcance de consulta | no |
| N14 — Preparar detalle e histórico autorizados | N16 — Reunir resultado y alcance de consulta | Sin guarda |
| N15 — Delimitar consulta sin coincidencias | N16 — Reunir resultado y alcance de consulta | Sin guarda |
| N17 — Delimitar información y límites conocidos | N16 — Reunir resultado y alcance de consulta | Sin guarda |
| N16 — Reunir resultado y alcance de consulta | N18 — Revalidar autorización y vigencia de la respuesta | Sin guarda |
| N18 — Revalidar autorización y vigencia de la respuesta | N19 — ¿Puede presentarse una respuesta vigente y autorizada? | Sin guarda |
| N19 — ¿Puede presentarse una respuesta vigente y autorizada? | N20 — Conservar fundamento y trazabilidad exigibles | sí |
| N19 — ¿Puede presentarse una respuesta vigente y autorizada? | N22 — Reunir impedimentos de consulta | no |
| N20 — Conservar fundamento y trazabilidad exigibles | N21 — ¿Está satisfecha la trazabilidad exigible de la consulta? | Sin guarda |
| N21 — ¿Está satisfecha la trazabilidad exigible de la consulta? | N25 — Comunicar información de comunicaciones y su alcance | sí |
| N21 — ¿Está satisfecha la trazabilidad exigible de la consulta? | N26 — Comunicar límites de trazabilidad de la consulta | no |
| N22 — Reunir impedimentos de consulta | N23 — Conservar motivo permitido del impedimento | Sin guarda |
| N23 — Conservar motivo permitido del impedimento | N24 — Comunicar consulta impedida | Sin guarda |
| N24 — Comunicar consulta impedida | N27 — Fin | Sin guarda |
| N25 — Comunicar información de comunicaciones y su alcance | N27 — Fin | Sin guarda |
| N26 — Comunicar límites de trazabilidad de la consulta | N27 — Fin | Sin guarda |

Comprobar 27 nodos, dos particiones, 33 flujos, siete decisiones, dos Merge y 14 guardas. Cada Action tiene una entrada y una salida; decisiones con una entrada y salidas sí/no excluyentes. N16 reúne cuatro resultados alternativos y N22 tres impedimentos. Tres comunicaciones terminales hacia Fin. Sin Fork/Join o bucles; todos los nodos alcanzables y con recorrido hasta Fin.

## 4. Correspondencia y aceptación

CU-086 §7 pasos 1–4: N02–N07; pasos 5–7: N08–N10; paso 8: N11/N12/N15/N17; paso 9: N13/N14; paso 10: N18/N19; pasos 11–12: N20/N21/N25/N26. A1 en N15; A2/E3 en N17 o límites de N14; A3 en rama no de N13; A4 sigue la misma recuperación con referencia inicial; A5 puede satisfacer N21 sin registro adicional. E1/E2/E4 confluyen N22–N24; E5 en N26.

N09 interpreta información y límites antes de comprobar suficiencia; N10 impide ausencia fundada con base insuficiente. N14 prepara detalle ya solicitado y permitido, sin recuperar todo el histórico por defecto ni añadir una selección interactiva tras presentar datos. Los límites posteriores del detalle permanecen explícitos en N25. Otra petición de detalle posterior a una lista es nueva solicitud, sin bucle obligatorio. N16 reúne cuatro resultados, no sincroniza. N17 puede situarse sobre o al lado de N16 para facilitar lectura. No calcular agregados de CU-044 o modificar estados por consultar.

## 5. Estado y pendientes

**Estado vigente: 1.0 — Consolidado.** Primera consolidación §26.338 tras fase En revisión guardada y contraste material cerrado. Sin pendientes esenciales conocidos en este alcance; futura vista temática CU independiente.

**Histórico de la fase En revisión:**



**Estado vigente: 0.1 — En revisión.** Revisión formal/global completada en el apartado final y contraste material cerrado §26.336. Sin pendientes esenciales conocidos; esta fase se guarda antes de primera consolidación. Futura vista temática CU independiente.

**Antecedentes de preparación y contraste (estados de fases anteriores):**

**Primer contraste material 2026-10-23 (§26.335): dos ajustes pendientes.** Inspeccionados visualmente **DA-085 — Consultar comunicaciones.jpg** y estructuralmente **fav(9).xmi** frente a DA-085 y su guía. Coinciden **27 nodos, dos particiones, 33 flujos, siete decisiones, dos Merge y 14 guardas**. Nombres internos, tipos y marcadores de decisiones/convergencias, pertenencias, Documentation del diagrama y particiones, guardas y extremos semánticos/gráficos conformes. Documentation de 26 nodos conforme; **N27 — Fin carece de Documentation en el XMI**.

El recorrido visual distingue coincidencias, detalle solicitado, ausencia fundada y límites hacia N16 antes de revalidar. N22 reúne tres impedimentos; tres comunicaciones terminales llegan al mismo Fin. Las Actions conservan una entrada y una salida, con puentes que diferencian cruces y conexiones; sin bucles o sincronización impuestos. **N09 — Interpretar información conservada y alcance de las fuentes** muestra el nombre truncado con puntos suspensivos; ampliar la figura o ajustar el texto para mostrar completo el nombre canónico, sin abreviarlo o cambiarlo.

**Ajustes en Visual Paradigm:**

1. Incorporar a **N27 — Fin** la Documentation exacta de la fuente y guía:

> Finaliza con coincidencias y detalle solicitado, ausencia fundada, información limitada, límites de trazabilidad o impedimento comunicados, sin enviar o modificar comunicaciones, estados, Resultados o histórico.

2. Mostrar completo el nombre de **N09 — Interpretar información conservada y alcance de las fuentes** en la exportación visual.

No cambio funcional de fuente, numeración, conexiones o guardas. Fin se comprueba en XMI; no se pide mostrar su Documentation en la imagen. Tras corregir, contrastar nueva imagen y XMI. Contraste material todavía abierto; revisión formal/global y primera consolidación pendientes. Los cuatro documentos conservan **0.1 — En elaboración**. Futura vista CU y contraste independientes; sin DS reservado.

**Contraste material cerrado 2026-10-23 (§26.336):** inspeccionados visualmente **DA-085 — Consultar comunicaciones(1).jpg** y estructuralmente **fav(10).xmi** frente a fuente y guía. Resueltos los dos ajustes de §26.335: N09 muestra completo **Interpretar información conservada y alcance de las fuentes** y N27 — Fin incorpora exactamente la Documentation canónica, comprobada en XMI sin exigir visibilidad en imagen.

Coinciden **27 nodos, dos particiones, 33 flujos, siete decisiones, dos Merge y 14 guardas**. Nombres, tipos y marcadores, pertenencias, Documentation del diagrama/particiones y los 27 nodos, guardas y extremos semánticos/gráficos conformes. Sin diferencias materiales pendientes en Visual Paradigm.

La imagen permite seguir coincidencias, detalle solicitado, ausencia fundada y límites que confluyen en N16 antes de revalidar; N22 reúne tres impedimentos por separado. Tres comunicaciones terminales llegan al mismo Fin. Nombres completos, guardas legibles y cruces con puentes diferenciados de conexiones; Actions con una entrada y una salida, sin bucles o sincronización impuestos. El detalle no marca lectura/confirmación ni cambia estados o Resultados.

CU-086, DA-085 y ambas guías mantienen **0.1 — En elaboración**. Siguiente fase: revisión formal de CU-000 §25 / DA-000 §19 y global conforme a ARQ-000 §21.18, con fase En revisión guardada antes de primera consolidación. Futura materialización de vista CU y su contraste permanecen independientes; no acreditados por el DA. Sin DS adicional reservado.

**0.1 — En elaboración.** Contraste material cerrado (§26.336), sin diferencias pendientes en Visual Paradigm. Revisión formal CU-000 §25 / DA-000 §19, revisión global ARQ-000 §21.18 y primera consolidación pendientes; esta última requiere fase En revisión guardada. Futura vista CU y contraste independientes.

Guía DA (referencia de trabajo: `../../../implementacion/visual-paradigm/diagramas-actividad/DA-085-Implementacion-Visual-Paradigm.md`). Documentation de Fin verificable en XMI sin exigir visibilidad en imagen; XMI no sustituye revisión visual.

## 6. Revisión formal y global

| Criterios | Dictamen | Evidencia |
| --- | --- | --- |
| 1–6 | Conforme | CU-086 y fuentes RN/RF/dominio identificados; nivel funcional o conceptual coherente y antecedentes sin importación automática. |
| 7–10 | Conforme | 27 nodos con significado y Documentation; recuperación, interpretación, preparación de detalle y respuesta diferenciadas. Guía con Documentation adyacente y creación progresiva. |
| 11–16 | Conforme | Siete decisiones y 14 guardas sí/no excluyentes; coincidencias/ausencia/límites y detalle solicitado. N16 reúne cuatro resultados alternativos; N22 tres impedimentos. |
| 17 | No aplicable | Sin concurrencia que requiera Fork/Join. |
| 18–24 | Conforme | Merge alternativos, particiones Usuario/Sistema y E1–E5 claros; sin servicios, clases, Actores o componentes artificiales. |
| 25–26 | No aplicable | Consulta sin cancelación funcional o interrupción UML específica; ver cancelación histórica no equivale a ejecutar cancelación en este objetivo. |
| 27–31 | Conforme | N10 impide vacío con base insuficiente; N14 conserva límites de detalle; N18/N19 protegen vigencia y autorización; N21/N26 distinguen trazabilidad. No intento, lectura, modificación de estado o Resultado por consultar. |
| 32–34 | Conforme | Fuentes suficientes; guía con Activity propietaria, partición, tipo, nombre y Documentation junto al elemento. 33 flujos al existir extremos y cuatro comprobaciones progresivas. |
| 35 | Conforme | Imagen corregida §26.336: N09 completo; detalle, ausencia, límites, impedimentos y tres comunicaciones a Fin legibles, con puentes que distinguen cruces. |
| 36 | No aplicable | Sin notas UML que sustituyan comportamiento. |
| 37–40 | Conforme | fav(10).xmi y contraste visual §26.336: nombres, tipos/marcadores, pertenencias, Documentation de diagrama/particiones/27 nodos, guardas y extremos semánticos/gráficos conformes, incluida Documentation de Fin. |
| 41–43 | Conforme | DA aclara decisiones, detalle y respuestas; identificador y rutas estables; inventario de familia refleja existencia y estado. |

**Balance:** 43 criterios, 39 conformes y cuatro no aplicables (17/25/26/36).

**Veinte comprobaciones específicas:**

1. Conforme: Usuario canónico y autorización efectiva por actuación, ámbito y contenido.
2. Conforme: Cuenta, papel, titularidad o condición de destinatario no conceden consulta universal.
3. Conforme: Criterios pertinentes sin exigirlos todos ni imponer interfaz o proveedor.
4. Conforme: Acceso directo a detalle admitido sin búsqueda previa obligatoria.
5. Conforme: Detalle posterior a coincidencias como nueva solicitud con autorización vigente, sin bucle impuesto.
6. Conforme: Permiso de coincidencia no concede acceso a otros destinatarios, destinos o contenido relacionado.
7. Conforme: Notificacion consultable puede existir sin destinatarios materializados.
8. Conforme: Identidades y pertenencia de cada NotificacionDestinatario conservadas.
9. Conforme: Estado general e individual distintos del intento y Resultado vigente o consolidado opcional.
10. Conforme: Ausencia de Resultado no equivale a fallo.
11. Conforme: Programación, intento o registro no acreditan entrega, lectura o confirmación.
12. Conforme: Canal sugerido, previsto y efectivo diferenciados cuando corresponda.
13. Conforme: Fechas y precisión, destino utilizado e histórico conservan contexto, sin reinterpretación desde valores actuales.
14. Conforme: Detalle insuficiente conserva límites sin fabricar hechos, horas o versiones anteriores.
15. Conforme: Fallo, parcialidad o cobertura desconocida producen límites y no vacío fundado.
16. Conforme: Ausencia fundada limitada al alcance efectivamente consultado; no recuentos o existencia protegidos revelados.
17. Conforme: Revalidación de autorización y vigencia de toda respuesta, incluidos detalle, ausencia y límites.
18. Conforme: Trazabilidad sólo exigible, con fallos o indeterminación diferenciados y sin rollback o reintento supuestos.
19. Conforme: Consultar no envía, reintenta, determina Resultados, marca lectura/confirmación o ejecuta agregado CU-044.
20. Conforme: Histórico funcional independiente de Auditoria; consulta de esta última exclusivamente administrativa.


**Fuentes contrastadas:** RF-NOT-008/RN-NOT-012, RF-NOT-001/002/005/007 y RN-NOT-001/002/005/007/009/010/011; RN-SEG-001 y RN-AUD-001/002/003; DOM-003 §10.11. Fronteras CU-040/CU-044 contrastadas en selección §26.333: ejecución e información agregada distintas de búsqueda/detalle. No se atribuye a PRC-014 un procedimiento de consulta general previamente documentado, ni se declara lectura integral de todos los históricos. CU-000 §§9.4/9.5 bis/11/17–19/23/25, DA-000 §19, DS-000 §§5/6.1, NOM-001 §§13–14, NOM-002, NOM-004 §§10–10.4 y ARQ-000 §21.18. Sin nuevas RN/RF o consolidación global de DOM-002/RF-000.

**Revisión global ARQ-000 §21.18:** comprobados propósito, alcance, estructura, coherencia interna, coherencia con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, ejemplos y escenarios, estado, versión, fecha, trazabilidad, normas y ubicación activa: 17 aspectos. Escenarios revisados: autorización insuficiente, criterio o referencia inadmisible, búsqueda con/sin coincidencias, detalle directo, consulta sin detalle, Notificacion sin destinatarios, ausencia de Resultado, distintos estados/Resultados por destinatario, recuperación o histórico insuficiente, cambio esencial antes de respuesta y trazabilidad exigible/no exigible/insuficiente. Sin contradicción esencial conocida; no revisión universal de enlaces históricos o externos ajenos al conjunto.

**Revisión formal y global 2026-10-23 (§26.337):** evaluados **48 criterios CU: 45 conformes en el alcance aplicable y tres no aplicables (27/28/43)**; **43 criterios DA: 39 conformes y cuatro no aplicables (17/25/26/36)**. Veinte comprobaciones específicas y 17 aspectos de gobierno revisados sin impedimentos esenciales conocidos. Contraste material cerrado §26.336; no se requieren cambios de nombres, Documentation, guardas o conexiones.

CU-086, DA-085 y guía DA pasan a **0.1 — En revisión**, fase diferenciada previa a primera consolidación. Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste en vista temática útil pendientes. Todavía no se declara primera consolidación.

**Primera consolidación 2026-10-23 (§26.338):** CU-086, DA-085 y guía DA alcanzan **1.0 — Consolidado**, tras fase **0.1 En revisión guardada** (§26.337), contraste material cerrado (§26.336) y comprobación global final. CU: 48 criterios, 45 conformes en el alcance aplicable y tres no aplicables (27/28/43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17/25/26/36). Veinte comprobaciones específicas y 17 aspectos de gobierno revisados sin pendientes esenciales conocidos en el alcance consolidado.

Actor **Usuario** bajo autorización efectiva de actuación, ámbito y contenido. Búsqueda, detalle e histórico funcional conservado de comunicaciones, con coincidencias, ausencia fundada, información limitada e impedimentos diferenciados. Se mantienen **27 nodos, dos particiones, 33 flujos, siete decisiones, dos Merge y 14 guardas**. Sin cambios de nombres, Documentation, guardas o conexiones respecto del modelo material contrastado con imagen corregida y fav(10).xmi, incluida Documentation de Fin.

Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste en vista temática útil pendientes de forma independiente. Sin UCD individual exigido o DS adicional reservado. Consultar no envía, reintenta, determina nuevos Resultados, cambia estados o registra lectura/confirmación. No ejecuta agregado CU-044, estadísticas entre Notificaciones o acceso obligatorio a proveedores. El histórico conserva canal, destino y contexto conocidos sin reconstrucción desde condiciones actuales; Auditoria sigue consultable exclusivamente por Administrador del Sistema.

**Comprobación global final:** propósito, alcance, estructura, coherencia interna y con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, ejemplos/escenarios, estado, versión, fecha, trazabilidad, normas y ubicaciones activas revisados conforme a ARQ-000 §21.18. RF-NOT-008, RN-NOT-012, RF-NOT-001/002/005/007, RN-NOT-001/002/005/007/009/010/011, RN-SEG-001, RN-AUD-001/002/003 y DOM-003 §10.11 permanecen compatibles; fronteras CU-040/CU-044 preservadas. Búsqueda y acceso directo a detalle sirven al mismo objetivo y no implican navegación obligatoria. Autorización cubre contenido y detalle; coincidencia no concede acceso universal. Notificacion sin destinatarios puede seguir consultable; estado general, individual, intento y Resultado opcional conservan significado. Ausencia de Resultado no implica fallo y consulta vacía exige base suficiente. Límites de recuperación, histórico y trazabilidad explícitos sin hechos ficticios o información protegida; respuesta revalidada. Sin contradicción esencial conocida; cabeceras, índices, guías y fuente coordinados. Primera versión 1.0 conforme a NOM-001 §14.4.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
