# DA-083 — Determinar la situación económica de un AlumnoActa

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-083 — Determinar la situación económica de un AlumnoActa.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-083 — Determinar la situación económica de un AlumnoActa |
| **Identificador** | DA-083 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-22 |
| **Última revisión** | 2026-10-22 |
| **Descripción** | Representa la síntesis económica individual mediante autorización, recuperación de hechos y reglas, interpretación progresiva de componentes, valoración conjunta, revalidación y conservación exigible de fundamentos, diferenciando conclusión fundada, límites e impedimentos sin crear hechos económicos. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-002 · DOM-003 · DOM-004 · RF-000 · PRC-015 · CU-024/025/026/027/028/029 · CU-020 · CU-084 · DA-083 |
| **Dependencias** | RF-ECO-005 · RN-ECO-005/006/007/008 · RN-ALU-012 · RN-SEG-001 · RN-AUD-001/002 · RN-CFG-009 |
| **Palabras clave** | AlumnoActa, situación económica, hechos, obligación, Pago, síntesis, límites, histórico |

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

Nivel funcional o conceptual de [CU-084](../../../05-casos-uso/CU-10-economia/CU-084-Determinar-la-situacion-economica-de-un-AlumnoActa.md).

Gestor canónico según CU-000 §9.5 bis, con autorización efectiva para determinar la situación de un AlumnoActa y acceder a los hechos económicos pertinentes dentro del ámbito permitido. No se crea Responsable contable o Actor Alumno por ser el sujeto, ni se concede acceso universal a información económica o Auditoria.

**Documentation exacta del diagrama:**

> Representa la síntesis económica individual mediante autorización, recuperación de hechos y reglas, interpretación progresiva de componentes, valoración conjunta, revalidación y conservación exigible de fundamentos, diferenciando conclusión fundada, límites e impedimentos sin crear hechos económicos.

**Partición Gestor — Documentation exacta:**

> Representa al Gestor que solicita la situación económica de una participación AlumnoActa, precisa su alcance pertinente y recibe únicamente información y límites autorizados.

**Partición Sistema — Documentation exacta:**

> Representa la delimitación autorizada, recuperación e interpretación de hechos económicos, síntesis conjunta y sus límites, revalidación de respuesta y conservación exigible de fundamentos sin modificar movimientos o situación académica.

## 2. Nodos y recorrido canónico

Referencias auxiliares fuera de Name y Documentation.

| Referencia | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Inicia una solicitud de síntesis económica para una participación AlumnoActa existente. | N02 — Solicitar situación económica del AlumnoActa |
| N02 | Gestor · Action | Solicitar situación económica del AlumnoActa | Identifica la participación cuya situación económica necesita conocer, sin solicitar un nuevo movimiento. | N03 — Determinar contexto y autorización |
| N03 | Sistema · Action | Determinar contexto y autorización | Determina identidad de acceso, actuación y ámbito permitido para AlumnoActa y hechos económicos pertinentes, sin permiso universal por ser Gestor. | N04 — ¿Está autorizada la determinación solicitada? |
| N04 | Sistema · Decision Node | ¿Está autorizada la determinación solicitada? | Comprueba autorización efectiva para la actuación y participación antes de recuperar o presentar información económica protegida. | [sí] N05 — Precisar alcance pertinente de la síntesis; [no] N32 — Reunir impedimentos de determinación |
| N05 | Gestor · Action | Precisar alcance pertinente de la síntesis | Precisa finalidad y alcance contextual o temporal necesario sin ampliar la participación o autorización, ni exigir filtros técnicos universales. | N06 — Recuperar AlumnoActa y contexto económico |
| N06 | Sistema · Action | Recuperar AlumnoActa y contexto económico | Recupera participación y contexto pertinente e interpreta alcance solicitado, sin seleccionar otra identidad por semejanza o insuficiencia. | N07 — ¿Son interpretables la participación y el alcance? |
| N07 | Sistema · Decision Node | ¿Son interpretables la participación y el alcance? | Comprueba identidad y delimitación suficientes de AlumnoActa y contexto económico para reunir los hechos correspondientes. | [sí] N08 — Recuperar hechos y reglas económicas aplicables; [no] N32 — Reunir impedimentos de determinación |
| N08 | Sistema · Action | Recuperar hechos y reglas económicas aplicables | Recupera obligaciones, Pagos, aplicaciones, ajustes, devoluciones, compensaciones y demás hechos pertinentes, con validación, ámbito, Fechas y reglas necesarias; distingue circuito interno y externo. | N09 — ¿Permite la base interpretar los componentes pertinentes? |
| N09 | Sistema · Decision Node | ¿Permite la base interpretar los componentes pertinentes? | Comprueba base suficiente para identificar y recorrer componentes del conjunto; recuperación fallida o cobertura esencialmente desconocida se delimita sin concluir vacío, cero o satisfacción. | [sí] N10 — Preparar recorrido del conjunto económico; [no] N23 — Reunir causas de síntesis limitada |
| N10 | Sistema · Action | Preparar recorrido del conjunto económico | Delimita componentes funcionales pertinentes del conjunto y su recorrido, sin crear clases o registros y sin duplicar atribuciones de un mismo Pago o hecho compartido. | N11 — Reunir entrada al siguiente componente |
| N11 | Sistema · Merge Node | Reunir entrada al siguiente componente | Reúne alternativamente preparación inicial y continuación tras un componente interpretado, sin sincronizar o reiniciar los hechos económicos. | N12 — ¿Quedan componentes económicos por interpretar? |
| N12 | Sistema · Decision Node | ¿Quedan componentes económicos por interpretar? | Comprueba si queda algún componente delimitado sin interpretar; el conjunto puede no requerir iteraciones, sin que ello determine automáticamente una situación favorable. | [sí] N13 — Identificar el siguiente componente y sus hechos; [no] N20 — Sintetizar el conjunto económico y su cobertura |
| N13 | Sistema · Action | Identificar el siguiente componente y sus hechos | Selecciona un componente pendiente con obligaciones y hechos relacionados, aplicaciones y condiciones pertinentes, sin incorporar nuevas operaciones económicas. | N14 — Interpretar el componente según hechos y reglas |
| N14 | Sistema · Action | Interpretar el componente según hechos y reglas | Valora significado, acreditación y aplicación de hechos, parcialidad, ajustes y demás condiciones según reglas disponibles; no inventa importes, equivalencias de moneda, redondeos o políticas. | N15 — ¿Puede interpretarse con fundamento el componente? |
| N15 | Sistema · Decision Node | ¿Puede interpretarse con fundamento el componente? | Comprueba suficiencia y coherencia material para la conclusión del componente; una parte indeterminada no se transforma en importe cero o satisfacción. | [sí] N16 — Delimitar conclusión fundada del componente; [no] N17 — Delimitar información y límites del componente |
| N16 | Sistema · Action | Delimitar conclusión fundada del componente | Delimita conclusión y fundamento sustentados por hechos y reglas para ese componente, sin sustituir antecedentes por un Estado. | N18 — Reunir interpretación del componente |
| N17 | Sistema · Action | Delimitar información y límites del componente | Delimita parte interpretable e insuficiencias, contradicciones o límites del componente que deberán trasladarse al conjunto sin inventar una conclusión completa. | N18 — Reunir interpretación del componente |
| N18 | Sistema · Merge Node | Reunir interpretación del componente | Reúne alternativamente conclusión fundada o información limitada del componente, sin sincronización concurrente. | N19 — Incorporar fundamento y continuar el recorrido |
| N19 | Sistema · Action | Incorporar fundamento y continuar el recorrido | Incorpora una vez la interpretación del componente y sus límites a la síntesis en preparación y continúa con los pendientes, evitando doble atribución de hechos compartidos. | N11 — Reunir entrada al siguiente componente |
| N20 | Sistema · Action | Sintetizar el conjunto económico y su cobertura | Valora conjuntamente componentes, hechos no aplicados, reglas, ámbito y cobertura; no suma dimensiones incompatibles ni concluye situación completa por un Pago o una etiqueta aislados. | N21 — ¿Está suficientemente fundada la conclusión conjunta? |
| N21 | Sistema · Decision Node | ¿Está suficientemente fundada la conclusión conjunta? | Comprueba fundamento material suficiente de situación y alcance, incluidos límites individuales; ausencia de componentes sólo sustenta conclusión cuando cobertura y reglas lo permiten. | [sí] N22 — Preparar síntesis económica fundada; [no] N23 — Reunir causas de síntesis limitada |
| N22 | Sistema · Action | Preparar síntesis económica fundada | Prepara conclusión económica con fundamento y alcance suficientemente sustentados, distinguiendo obligaciones, validación de Pago, aplicación y situación agregada. | N25 — Reunir síntesis y alcance de respuesta |
| N23 | Sistema · Merge Node | Reunir causas de síntesis limitada | Reúne alternativamente insuficiencia de base inicial e insuficiencia de conclusión conjunta, sin convertirlas en un resultado vacío o favorable. | N24 — Delimitar síntesis económica y límites conocidos |
| N24 | Sistema · Action | Delimitar síntesis económica y límites conocidos | Delimita información conocida y límites de hechos, reglas o cobertura, indicando qué no puede concluirse sin afirmar deuda cero, satisfacción o visión completa. | N25 — Reunir síntesis y alcance de respuesta |
| N25 | Sistema · Merge Node | Reunir síntesis y alcance de respuesta | Reúne alternativamente síntesis fundada o síntesis limitada antes de revalidar autorización y vigencia, sin equiparar sus grados de suficiencia. | N26 — Revalidar autorización y vigencia de la respuesta |
| N26 | Sistema · Action | Revalidar autorización y vigencia de la respuesta | Revalida ámbito permitido y contexto suficientemente vigente de respuesta antes de comunicar síntesis fundada o limitada; no exige una instantánea física o bloqueo técnico. | N27 — ¿Puede presentarse una respuesta vigente y autorizada? |
| N27 | Sistema · Decision Node | ¿Puede presentarse una respuesta vigente y autorizada? | Comprueba que la respuesta preparada puede sostenerse en el contexto actual sin revelar información fuera de autorización; cambio esencial impide presentarla como vigente. | [sí] N28 — Conservar fundamento y trazabilidad exigibles; [no] N32 — Reunir impedimentos de determinación |
| N28 | Sistema · Action | Conservar fundamento y trazabilidad exigibles | Conserva fundamento, alcance, referencias y límites realmente exigibles sin crear movimientos, sobrescribir hechos o imponer Auditoria y nuevo Estado persistente universales. | N29 — ¿Está satisfecha la conservación exigible de la síntesis? |
| N29 | Sistema · Decision Node | ¿Está satisfecha la conservación exigible de la síntesis? | Comprueba obligaciones de conservación aplicables; pueden estar satisfechas sin nuevo registro si no se exige. Parcialidad, fallo o indeterminación esencial no acreditan finalización íntegra. | [sí] N30 — Comunicar síntesis económica y su alcance; [no] N31 — Comunicar límites de conservación de la síntesis |
| N30 | Sistema · Action | Comunicar síntesis económica y su alcance | Comunica explícitamente síntesis fundada o información limitada según el recorrido, con fundamento y límites pertinentes, sin alterar situación académica o certificar pagos por emitir respuesta. | N35 — Fin |
| N31 | Sistema · Action | Comunicar límites de conservación de la síntesis | Comunica alcance conocido y conservación exigible no satisfecha o indeterminada, sin éxito íntegro ficticio, repetición automática o rollback supuesto ni pérdida de hechos recuperados. | N35 — Fin |
| N32 | Sistema · Merge Node | Reunir impedimentos de determinación | Reúne alternativamente autorización inicial insuficiente, participación o alcance no interpretables e imposibilidad de respuesta vigente/autorizada, sin sincronización. | N33 — Conservar motivo permitido del impedimento |
| N33 | Sistema · Action | Conservar motivo permitido del impedimento | Conserva motivo y trazabilidad permitidos y exigibles del impedimento sin crear hechos económicos o exponer contenido protegido; los límites conocidos se trasladan a la respuesta. | N34 — Comunicar determinación impedida |
| N34 | Sistema · Action | Comunicar determinación impedida | Comunica motivo permitido y límites conocidos sin presentar síntesis de otra participación o fuera del ámbito autorizado, ni declarar situación favorable por no poder determinarla. | N35 — Fin |
| N35 | Sistema · Activity Final Node | Fin | Finaliza con síntesis fundada, síntesis limitada, límites de conservación o impedimento comunicados, sin crear hechos económicos o modificar la situación académica. | Sin salida |

## 3. Flujos y convergencias

| Origen | Destino | Guarda |
| --- | --- | --- |
| N01 — Inicio | N02 — Solicitar situación económica del AlumnoActa | Sin guarda |
| N02 — Solicitar situación económica del AlumnoActa | N03 — Determinar contexto y autorización | Sin guarda |
| N03 — Determinar contexto y autorización | N04 — ¿Está autorizada la determinación solicitada? | Sin guarda |
| N04 — ¿Está autorizada la determinación solicitada? | N05 — Precisar alcance pertinente de la síntesis | sí |
| N04 — ¿Está autorizada la determinación solicitada? | N32 — Reunir impedimentos de determinación | no |
| N05 — Precisar alcance pertinente de la síntesis | N06 — Recuperar AlumnoActa y contexto económico | Sin guarda |
| N06 — Recuperar AlumnoActa y contexto económico | N07 — ¿Son interpretables la participación y el alcance? | Sin guarda |
| N07 — ¿Son interpretables la participación y el alcance? | N08 — Recuperar hechos y reglas económicas aplicables | sí |
| N07 — ¿Son interpretables la participación y el alcance? | N32 — Reunir impedimentos de determinación | no |
| N08 — Recuperar hechos y reglas económicas aplicables | N09 — ¿Permite la base interpretar los componentes pertinentes? | Sin guarda |
| N09 — ¿Permite la base interpretar los componentes pertinentes? | N10 — Preparar recorrido del conjunto económico | sí |
| N09 — ¿Permite la base interpretar los componentes pertinentes? | N23 — Reunir causas de síntesis limitada | no |
| N10 — Preparar recorrido del conjunto económico | N11 — Reunir entrada al siguiente componente | Sin guarda |
| N11 — Reunir entrada al siguiente componente | N12 — ¿Quedan componentes económicos por interpretar? | Sin guarda |
| N12 — ¿Quedan componentes económicos por interpretar? | N13 — Identificar el siguiente componente y sus hechos | sí |
| N12 — ¿Quedan componentes económicos por interpretar? | N20 — Sintetizar el conjunto económico y su cobertura | no |
| N13 — Identificar el siguiente componente y sus hechos | N14 — Interpretar el componente según hechos y reglas | Sin guarda |
| N14 — Interpretar el componente según hechos y reglas | N15 — ¿Puede interpretarse con fundamento el componente? | Sin guarda |
| N15 — ¿Puede interpretarse con fundamento el componente? | N16 — Delimitar conclusión fundada del componente | sí |
| N15 — ¿Puede interpretarse con fundamento el componente? | N17 — Delimitar información y límites del componente | no |
| N16 — Delimitar conclusión fundada del componente | N18 — Reunir interpretación del componente | Sin guarda |
| N17 — Delimitar información y límites del componente | N18 — Reunir interpretación del componente | Sin guarda |
| N18 — Reunir interpretación del componente | N19 — Incorporar fundamento y continuar el recorrido | Sin guarda |
| N19 — Incorporar fundamento y continuar el recorrido | N11 — Reunir entrada al siguiente componente | Sin guarda |
| N20 — Sintetizar el conjunto económico y su cobertura | N21 — ¿Está suficientemente fundada la conclusión conjunta? | Sin guarda |
| N21 — ¿Está suficientemente fundada la conclusión conjunta? | N22 — Preparar síntesis económica fundada | sí |
| N21 — ¿Está suficientemente fundada la conclusión conjunta? | N23 — Reunir causas de síntesis limitada | no |
| N22 — Preparar síntesis económica fundada | N25 — Reunir síntesis y alcance de respuesta | Sin guarda |
| N23 — Reunir causas de síntesis limitada | N24 — Delimitar síntesis económica y límites conocidos | Sin guarda |
| N24 — Delimitar síntesis económica y límites conocidos | N25 — Reunir síntesis y alcance de respuesta | Sin guarda |
| N25 — Reunir síntesis y alcance de respuesta | N26 — Revalidar autorización y vigencia de la respuesta | Sin guarda |
| N26 — Revalidar autorización y vigencia de la respuesta | N27 — ¿Puede presentarse una respuesta vigente y autorizada? | Sin guarda |
| N27 — ¿Puede presentarse una respuesta vigente y autorizada? | N28 — Conservar fundamento y trazabilidad exigibles | sí |
| N27 — ¿Puede presentarse una respuesta vigente y autorizada? | N32 — Reunir impedimentos de determinación | no |
| N28 — Conservar fundamento y trazabilidad exigibles | N29 — ¿Está satisfecha la conservación exigible de la síntesis? | Sin guarda |
| N29 — ¿Está satisfecha la conservación exigible de la síntesis? | N30 — Comunicar síntesis económica y su alcance | sí |
| N29 — ¿Está satisfecha la conservación exigible de la síntesis? | N31 — Comunicar límites de conservación de la síntesis | no |
| N32 — Reunir impedimentos de determinación | N33 — Conservar motivo permitido del impedimento | Sin guarda |
| N33 — Conservar motivo permitido del impedimento | N34 — Comunicar determinación impedida | Sin guarda |
| N30 — Comunicar síntesis económica y su alcance | N35 — Fin | Sin guarda |
| N31 — Comunicar límites de conservación de la síntesis | N35 — Fin | Sin guarda |
| N34 — Comunicar determinación impedida | N35 — Fin | Sin guarda |

Comprobar 35 nodos, dos particiones, 42 flujos, ocho decisiones, cinco Merge y 16 guardas. Cada Action tiene una entrada y una salida. Decisiones con una entrada y salidas sí/no excluyentes. N11 reúne preparación y continuación del recorrido; N18 reúne dos interpretaciones de componente; N23 dos causas de límites; N25 dos respuestas; N32 tres impedimentos. Un bucle funcional N19 → N11, sin Fork/Join. Tres comunicaciones terminales a Fin. Todos los nodos alcanzables y con recorrido hasta Fin.

## 4. Correspondencia y aceptación

CU-084 §7: pasos 1–3 en N02–N07; pasos 4–5 en N08–N10; pasos 6–7 en N11–N19; pasos 8–9 en N20–N25; paso 10 en N26/N27; pasos 11–12 en N28–N31. A1 por N09/no y N23/N24; A2 por N15/no y N17; A3 por N21/no; A4 permite N12/no sin iteración; A5 puede satisfacer N29 sin registro nuevo. E1/E2/E4 a N32–N34; E3 límites N17 o N24; E5 a N31.

El bucle recorre componentes delimitados sin nueva operación económica. N21 no ignora límites materiales incorporados. Síntesis fundada o limitada confluyen en N25 antes de revalidar; N30 conserva su distinción semántica. La falta de hechos no es automáticamente cero o satisfacción. No confirmación de cambios porque este CU no propone editar hechos.

## 5. Estado y pendientes

**Estado vigente: 1.0 — Consolidado.** Primera consolidación §26.327 tras fase En revisión guardada y contraste material cerrado. Sin pendientes esenciales conocidos en este alcance; futura vista temática CU independiente.

**Histórico de la fase En revisión:**



**Estado vigente: 0.1 — En revisión.** Revisión formal/global completada en el apartado final y contraste material cerrado §26.325. Sin pendientes esenciales conocidos; fase diferenciada que debe guardarse antes de primera consolidación. Futura vista temática CU independiente.

**Antecedentes de preparación y contraste:**

**0.1 — En elaboración.** Comprobación documental inicial realizada; construcción/contraste visual y XMI del DA cerrados (§26.325); revisión formal CU-000 §25 / DA-000 §19 y global ARQ-000 §21.18 pendientes. Primera consolidación requiere fase En revisión guardada. Futura vista CU y contraste independientes; modelo DA construido y contrastado; elementos CU no declarados materializados.

Guía DA (referencia de trabajo: `../../../implementacion/visual-paradigm/diagramas-actividad/DA-083-Implementacion-Visual-Paradigm.md`). Documentation de Fin verificable en XMI sin exigir visibilidad en imagen; XMI no sustituye revisión visual.

**Contraste material cerrado 2026-10-22 (§26.325).** Inspeccionados visualmente **DA-083 — Determinar la situación económica de un AlumnoActa.jpg** y estructuralmente **fav(7).xmi** frente a fuente y guía. Coinciden **35 nodos, dos particiones, 42 flujos, ocho decisiones, cinco Merge y 16 guardas**. Nombres, tipos y marcadores de decisión/convergencia, pertenencias, Documentation del diagrama/particiones/nodos, guardas y extremos semánticos y gráficos conformes. Documentation de Fin comprobada en XMI sin exigir su visibilidad en imagen.

Imagen legible: preparación y continuación confluyen en N11; N12 controla componentes pendientes; interpretación fundada y limitada confluyen en N18, se incorporan en N19 y vuelven a N11. El bucle es funcional, sin Fork/Join ni reintento automático de operación fallida. N23 reúne insuficiencia de base y de síntesis conjunta; N25 reúne respuesta fundada/limitada antes de revalidar; N32 reúne tres impedimentos. Cada Action tiene una entrada y una salida; tres comunicaciones terminales llegan a Fin. Cruces con puentes diferenciados de conexiones. Sin diferencias materiales ni ajustes pendientes en Visual Paradigm.

Se conserva síntesis desde hechos aplicables, con límites individuales y conjuntos, sin producir movimientos, sustituir el histórico o modificar situación académica. La insuficiencia de conservación exigible tiene respuesta propia; no se convierte en satisfacción económica o pérdida de los hechos recuperados. Sin cambios funcionales nuevos ni DS adicional.

CU-084, DA-083 y guía DA mantienen **0.1 — En elaboración**. Pendientes revisión formal CU-000 §25 / DA-000 §19, revisión global ARQ-000 §21.18 y fase En revisión guardada antes de primera consolidación. Guía CU mantiene materialización/contraste futuro en vista temática útil independiente; el XMI del DA no acredita Actor, Use Case o Association.

## 6. Revisión formal y global

| Criterios | Dictamen | Evidencia |
| --- | --- | --- |
| 1–6 | Conforme | Fuente CU-084 y fuentes directas/contextuales identificadas; nivel funcional/conceptual coherente, históricos sólo apoyo. |
| 7–10 | Conforme | 35 nodos con significado y Documentation; 35 pasos de guía con copia controlada junto al elemento y granularidad funcional de componentes, sin clases nuevas. |
| 11–16 | Conforme | Ocho decisiones, 16 guardas excluyentes; límites de base, componente y conjunto diferenciados. N11/N18/N23/N25/N32 son Merge con entradas alternativas justificadas. |
| 17 | No aplicable | Sin concurrencia que exija Fork/Join; bucle no es sincronización. |
| 18–24 | Conforme | Bucle N19 → N11 representa progresión por componentes; roles Gestor/Sistema claros y excepciones significativas representadas sin servicio técnico o Actor nuevo. |
| 25–26 | No aplicable | No se representa cancelación funcional o interrupción UML específica: no existe propuesta de edición/confirmación de hechos que deba cancelarse; impedimentos/límites no se convierten en cancelación. |
| 27–31 | Conforme | Resultado depende del recorrido: vacío no implica deuda cero, Pago no implica satisfacción y límites individuales alcanzan el conjunto. N29/N31 distingue conservación exigible de síntesis; fallo de respuesta no borra hechos válidos. |
| 32–34 | Conforme | Fuentes trazables; guía con propietario, partición, tipo, nombre y Documentation, 42 flujos al existir extremos y cuatro comprobaciones por bloques. |
| 35 | Conforme | Imagen §26.325 inspeccionada: bucle, convergencias, guardas y tres comunicaciones al Fin legibles; cruces con puentes distinguibles. |
| 36 | No aplicable | Sin notas UML que sustituyan comportamiento. |
| 37–40 | Conforme | fav(7).xmi y revisión visual §26.325 confirman nombres, tipos, marcadores, pertenencias, Documentation, guardas y extremos semánticos/gráficos. |
| 41–43 | Conforme | DA aclara recorrido progresivo y conclusión conjunta; identificador y rutas estables, existencia/estado en inventario de familia. |

**Balance:** 43 criterios, 39 conformes y cuatro no aplicables (17/25/26/36).

**Veinte comprobaciones específicas:**

1. Conforme: Gestor autorizado para actuación, AlumnoActa y hechos pertinentes, sin permiso universal.
2. Conforme: Una participación y alcance interpretable, sin síntesis global de Persona/Empresa.
3. Conforme: Obligaciones, Pagos, aplicaciones y demás hechos pertinentes recuperados sin crear movimientos.
4. Conforme: Pago acreditado o estado de comprobación conservado distinto de satisfacción de obligación.
5. Conforme: Hechos externos pertinentes sin ingreso o ApunteContable interno ficticios.
6. Conforme: Componente es unidad funcional de interpretación, no clase o agregado persistente nuevo.
7. Conforme: Recorrido por componentes incorporados una vez sin doble atribución de un hecho compartido.
8. Conforme: Sin importes ficticios, sumas incompatibles, conversiones, redondeos o políticas inventados.
9. Conforme: Base insuficiente produce límites, no vacío o situación favorable automáticos.
10. Conforme: Interpretación limitada del componente continúa e incorpora sus límites al conjunto.
11. Conforme: Cero iteraciones permitido sin fabricar obligación o Pago.
12. Conforme: Conclusión global requiere cobertura y fundamento material suficientes.
13. Conforme: Ausencia de hechos no acredita deuda cero, exención o satisfacción.
14. Conforme: Dimensiones de Estado/Tipo diferenciadas; sin fórmula histórica total menos pagado obligatoria.
15. Conforme: Revalidación de autorización y vigencia antes de presentar toda respuesta.
16. Conforme: Cambio esencial impide presentar síntesis previa como vigente; no recálculo automático impuesto.
17. Conforme: Fundamento/trazabilidad sólo exigibles; no nuevo Estado persistente o Auditoria universal.
18. Conforme: Conservación limitada distinguida de síntesis económica y sin rollback supuesto.
19. Conforme: Histórico económico no sustituido por Estado; situación académica y cierre de Acta preservados.
20. Conforme: Consulta de Auditoria administrativa exclusiva y precisión de documento externo con enlace estable intactas.


**Fuentes contrastadas:** RF-ECO-005 y fronteras RF-ECO-004/009; RN-ECO-005/006/007/008, RN-ALU-012, RN-SEG-001, RN-AUD-001/002 y RN-CFG-009; DOM-003 §§11.15/11.16, PRC-015 §§1.5/8.22/9.17/9.19. DOM-004 §9.4 e IFH H2-ALU-002 contrastados sin adoptar fórmula o taxonomía histórica como regla vigente. Frontera CU-024 leída y objetivos CU-025–029/CU-020/CU-021 diferenciados. CU-000 §§9.5 bis/11/17–19/23/25, DA-000 §19, DS-000 §§5/6.1, NOM-001 §§13–14, NOM-002, NOM-004 §§10–10.4 y ARQ-000 §21.18. Sin nuevo RF/RN o cierre global implícito de DOM-002/RF-000.

**Revisión global ARQ-000 §21.18:** comprobados propósito, alcance, estructura, coherencia interna y con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, escenarios, estado, versión, fecha, trazabilidad, normas y ubicación activa: 17 aspectos. Escenarios: autorizado/impedido, alcance no interpretable, base insuficiente, conjunto sin componentes, componente fundado/limitado, límites trasladados al conjunto, conclusión fundada/limitada, hecho externo o compartido, revalidación insuficiente y conservación exigible/no exigible/insuficiente. Sin contradicción esencial conocida; no se declara auditoría universal de rutas históricas o enlaces externos ajenos al conjunto.

**Revisión formal y global 2026-10-22 (§26.326):** evaluados **48 criterios CU: 45 conformes en el alcance aplicable y tres no aplicables (27/28/43)**; **43 criterios DA: 39 conformes y cuatro no aplicables (17/25/26/36)**. Veinte comprobaciones específicas y 17 aspectos de gobierno revisados sin impedimentos esenciales conocidos. Contraste material cerrado §26.325; no se requieren cambios de nombres, Documentation, guardas o conexiones.

CU-084, DA-083 y guía DA pasan a **0.1 — En revisión**, fase diferenciada previa a primera consolidación. Guía CU mantiene **0.1 — En elaboración** con revisión documental completada y futura materialización/contraste en vista temática útil pendientes. Todavía no se declara primera consolidación.

**Primera consolidación 2026-10-22 (§26.327):** CU-084, DA-083 y guía DA alcanzan **1.0 — Consolidado**, tras fase **0.1 En revisión guardada** (§26.326), contraste material cerrado (§26.325) y comprobación global final. CU: 48 criterios, 45 conformes en el alcance aplicable y tres no aplicables (27/28/43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17/25/26/36). Veinte comprobaciones específicas y 17 aspectos de gobierno revisados, sin pendientes esenciales conocidos en el alcance consolidado.

Actor **Gestor** bajo autorización efectiva para actuación, AlumnoActa y hechos económicos pertinentes. Síntesis desde el conjunto de hechos con interpretación por componentes, valoración conjunta, alcance y límites, sin crear movimientos, sustituir el histórico o modificar situación académica. Se mantienen 35 nodos, dos particiones, 42 flujos y 16 guardas, ocho decisiones y cinco Merge. Sin cambios de nombres, Documentation, guardas o conexiones respecto del modelo material contrastado.

Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste en vista temática útil pendientes de forma independiente. Sin UCD individual exigido o DS adicional reservado. CU-024–029 conservan producción/aplicación de hechos económicos; CU-020 mantiene síntesis académica y CU-021 cierre general. La consulta de Auditoria sigue exclusiva del Administrador del Sistema y la precisión §26.322 sobre documento externo con enlace estable permanece intacta.

**Comprobación global final:** propósito, alcance, estructura, coherencia interna y con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, escenarios, estado, versión, fecha, trazabilidad, normas y ubicaciones activas revisados conforme a ARQ-000 §21.18. RF-ECO-005, RN-ECO-005/006/007/008, RN-ALU-012, PRC-015 §§1.5/8.22/9.17, DOM-003 §§11.15/11.16 y fronteras de CU-024–029/CU-020/CU-021 permanecen compatibles. DOM-004 §9.4 e IFH H2-ALU-002 utilizados como contraste sin fórmula o taxonomía histórica obligatorias. Componentes incorporados sin doble atribución, límites trasladados al conjunto y vacío sin satisfacción automática. Respuesta vigente/autorizada, conservación sólo exigible y límites reales sin crear hechos, rollback supuesto o sincronización técnica. Sin contradicción esencial conocida; fuentes, cabeceras, índices y guías coordinados. Primera versión 1.0 conforme a NOM-001 §14.4.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
