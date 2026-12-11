# DA-090 — Determinar la disponibilidad de un Recurso

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-090 — Determinar la disponibilidad de un Recurso.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-090 — Determinar la disponibilidad de un Recurso |
| **Identificador** | DA-090 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-25 |
| **Última revisión** | 2026-10-25 |
| **Descripción** | Representa la determinación autorizada de disponibilidad de un recurso mediante delimitación temporal, comprobación de aplicabilidad y hechos por aspecto, síntesis conjunta de afectaciones y cobertura, revalidación de respuesta y fundamento exigible, sin confundir consulta con reserva, asignación o aptitud de uso. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-002 · DOM-003 · DOM-004 · RF-000 · CU-010/011/012/020/084/085 · PRC-011 · DA-009/010/011/019/083/084 · DS-009/010/016 · CU-091 · DA-090 · DS-020 |
| **Dependencias** | RF-REC-011 · RN-REC-014 · RN-REC-001/002/003/004/005 · RF-REC-001/002 · RN-CAL-001/002/005 · RN-SEG-001 · RN-AUD-001/002/003 · RN-CFG-009/RF-CFG-005 cuando proceda |
| **Palabras clave** | Recurso, disponibilidad, intervalo, ocupación, causa, aplicabilidad, límites, fundamento |

---

## Índice

- [1. Alcance, particiones y precedentes](#1-alcance-particiones-y-precedentes)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Flujos y convergencias](#3-flujos-y-convergencias)
- [4. Correspondencia y aceptación](#4-correspondencia-y-aceptación)
- [5. Estado y pendientes](#5-estado-y-pendientes)
- [6. Revisión formal y global](#6-revisión-formal-y-global)

---

## 1. Alcance, particiones y precedentes

Nivel funcional o conceptual de [CU-091](../../../05-casos-uso/CU-08-recursos-logistica/CU-091-Determinar-la-disponibilidad-de-un-Recurso.md).

Gestor canónico de gestión ordinaria según CU-000 §9.5 bis, con facultad específica para consultar la disponibilidad del recurso y acceder a referencias y respuesta en el ámbito real. No permiso universal por identidad de acceso, función, titularidad o participación; no se extiende automáticamente el Actor Usuario de CU-085. Instructor, Buque, Vehiculo, Remolque, Centro y demás sujetos o fuentes de datos no son Actores por aparecer en la consulta.

| Precedente revisado | Patrón pertinente | Decisión para disponibilidad |
| --- | --- | --- |
| DA-009 y DS-009, planificación | Condiciones temporales y viabilidad; aportaciones ordenadas de responsabilidades | Delimitar el periodo de consulta/compromiso, sin crear o reprogramar actividad |
| DA-010 §7 y DS-010 §§1–2, asignación | Adecuación, disponibilidad y compatibilidad diferenciadas; repetición y reconfirmación | No declarar recurso válido o asignado por estar disponible; no copiar selección de candidatos |
| DA-011 §§2–7, Desplazamiento | Previsión y realización, preparación e histórico con significado propio | Interpretar qué hecho compromete el recurso y en qué periodo, sin gestionar el traslado |
| DA-019 §2 y DS-016 §§1–3, situación académica | Aplicabilidad antes de hechos, fundamento por condición, síntesis fuera del bucle y replies responsables | Recorrer aspectos potenciales, conservar límites y sintetizar tras relacionar cada fundamento |
| DA-083 §§2–4, situación económica | Interpretación por componente y síntesis de cobertura, sin crear los hechos fuente | No deducir disponibilidad de un único dato o de cero iteraciones |
| DA-084 / CU-085 §3, calendario | Consulta temporal con alcance, precisión y límites; vacío no acredita disponibilidad | La visión de calendario aporta hechos; no sustituye la determinación de disponibilidad |

Contraste documental acotado de fuentes canónicas anteriores; no nueva inspección visual/XMI de esos diagramas ni revisión integral de toda la familia. Los precedentes orientan representación, sin modificar su comportamiento o estado. Los últimos registros de Buque/Vehiculo/Remolque no se usan como molde de alta/confirmación para esta consulta.

**Documentation exacta del diagrama:**

> Representa la determinación autorizada de disponibilidad de un recurso mediante delimitación temporal, comprobación de aplicabilidad y hechos por aspecto, síntesis conjunta de afectaciones y cobertura, revalidación de respuesta y fundamento exigible, sin confundir consulta con reserva, asignación o aptitud de uso.

**Partición Gestor — Documentation exacta:**

> Representa al Gestor que solicita disponibilidad de un recurso identificado, precisa finalidad y alcance temporal y recibe la conclusión, causas y límites permitidos sin asignar o reservar.

**Partición Sistema — Documentation exacta:**

> Representa autorización y delimitación del recurso y tiempo, comprobación por aspecto aplicable, valoración conjunta de afectaciones y cobertura, revalidación y conservación exigible de fundamento, sin modificar fuentes o crear compromisos.

## 2. Nodos y recorrido canónico

Referencias N01–N38 auxiliares fuera de Name y Documentation UML.

| Referencia | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Inicia una solicitud de disponibilidad de un recurso identificado para un alcance temporal interpretable, sin asignarlo o reservarlo. | N02 — Solicitar disponibilidad de un Recurso |
| N02 | Gestor · Action | Solicitar disponibilidad de un Recurso | Solicita conocer disponibilidad y causas o límites para un elemento identificado y finalidad pertinente, sin pedir alta, reserva o asignación. | N03 — Determinar contexto y autorización |
| N03 | Sistema · Action | Determinar contexto y autorización | Determina identidad de acceso, recurso referido, actuación y ámbito real y autorización de consulta antes de recuperar hechos protegidos; ser Gestor no concede facultad universal. | N04 — ¿Está autorizada la determinación solicitada? |
| N04 | Sistema · Decision Node | ¿Está autorizada la determinación solicitada? | Comprueba autorización de actuación y referencias dentro del ámbito solicitado, sin confundir denegación con indisponibilidad material del recurso. | [sí] N05 — Precisar recurso, finalidad y alcance temporal; [no] N35 — Reunir impedimentos de determinación |
| N05 | Gestor · Action | Precisar recurso, finalidad y alcance temporal | Precisa identidad del recurso, finalidad y Fecha o intervalo pertinentes; para uso concreto aporta el contexto de compromiso sin inventar tiempos o ampliar facultades. | N06 — Resolver identidad y alcance temporal |
| N06 | Sistema · Action | Resolver identidad y alcance temporal | Resuelve elemento y periodo con precisión y significado suficientes; considera compromiso completo cuando corresponda y explicita consulta más limitada sin fabricar duraciones o seleccionar otro recurso. | N07 — ¿Son interpretables el recurso y el alcance? |
| N07 | Sistema · Decision Node | ¿Son interpretables el recurso y el alcance? | Comprueba identidad inequívoca y alcance temporal suficiente para iniciar determinación; ambigüedad esencial no se transforma en resultado favorable o consulta de otro elemento. | [sí] N08 — Identificar aspectos y fuentes potenciales; [no] N35 — Reunir impedimentos de determinación |
| N08 | Sistema · Action | Identificar aspectos y fuentes potenciales | Identifica aspectos y fuentes responsables de situación funcional, ocupación, asignación, reserva, mantenimiento, revisión, bloqueo u otros pertinentes; preserva cobertura desconocida sin hacerlos todos aplicables. | N09 — Preparar recorrido y límites de cobertura |
| N09 | Sistema · Action | Preparar recorrido y límites de cobertura | Delimita aspectos potenciales y cobertura conocida de sus fuentes; un conjunto no identificable o vacío no prueba disponibilidad y sus límites se mantienen para la síntesis. | N10 — Reunir entrada al siguiente aspecto |
| N10 | Sistema · Merge Node | Reunir entrada al siguiente aspecto | Reúne preparación inicial y continuación tras relacionar un aspecto con su fundamento, sin sincronizar comprobaciones concurrentes. | N11 — ¿Quedan aspectos por comprobar? |
| N11 | Sistema · Decision Node | ¿Quedan aspectos por comprobar? | Comprueba si queda un aspecto potencial pendiente dentro del conjunto delimitado; cero iteraciones no elimina límites de cobertura ni determina disponibilidad. | [sí] N12 — Determinar aplicabilidad del aspecto; [no] N22 — Sintetizar afectaciones, cobertura y periodo |
| N12 | Sistema · Action | Determinar aplicabilidad del aspecto | Determina si el aspecto afecta al recurso y finalidad en el tiempo consultado según naturaleza, vigencia, reglas y precisión pertinentes, antes de recuperar sus hechos protegidos. | N13 — ¿Qué aplicabilidad tiene el aspecto? |
| N13 | Sistema · Decision Node | ¿Qué aplicabilidad tiene el aspecto? | Distingue aspecto aplicable, no aplicable y aplicabilidad indeterminada; no aplicabilidad no equivale a disponibilidad ni permite inventar hechos. | [aplicable] N14 — Recuperar hechos autorizados del aspecto; [no aplicable] N17 — Identificar aspecto no aplicable; [indeterminada] N18 — Reunir límites del aspecto |
| N14 | Sistema · Action | Recuperar hechos autorizados del aspecto | Recupera sólo hechos pertinentes del aspecto aplicable, con procedencia, significado previsto o efectivo, vigencia y referencias temporales; recuperación fallida no equivale a ausencia de ocupación. | N15 — ¿Permiten los hechos interpretar el aspecto? |
| N15 | Sistema · Decision Node | ¿Permiten los hechos interpretar el aspecto? | Comprueba suficiencia, coherencia, precisión y correspondencia para interpretar la afectación; fuentes incompletas o contradictorias se conservan como límites, no como ausencia de conflicto. | [sí] N16 — Valorar afectación temporal del aspecto; [no] N18 — Reunir límites del aspecto |
| N16 | Sistema · Action | Valorar afectación temporal del aspecto | Valora hechos y reglas para determinar afectación o ausencia sustentada de afectación en el alcance; distingue previsión de compromiso y no impone exclusividad, capacidad o solapamiento universales. | N20 — Reunir conclusión del aspecto |
| N17 | Sistema · Action | Identificar aspecto no aplicable | Identifica el aspecto no aplicable y su fundamento sin recuperar sus hechos protegidos o tratarlo como conflicto o evidencia favorable. | N20 — Reunir conclusión del aspecto |
| N18 | Sistema · Merge Node | Reunir límites del aspecto | Reúne alternativamente aplicabilidad indeterminada e imposibilidad de interpretar sus hechos, sin equiparar desconocimiento a disponibilidad. | N19 — Delimitar incertidumbre del aspecto |
| N19 | Sistema · Action | Delimitar incertidumbre del aspecto | Delimita lagunas, contradicciones, precisión o recuperación insuficientes del aspecto y conserva lo conocido para la síntesis conjunta. | N20 — Reunir conclusión del aspecto |
| N20 | Sistema · Merge Node | Reunir conclusión del aspecto | Reúne aspecto valorado, no aplicable o limitado antes de relacionar su fundamento, sin perder diferencias de suficiencia o sincronizar ramas. | N21 — Relacionar aspecto, hechos y límites |
| N21 | Sistema · Action | Relacionar aspecto, hechos y límites | Relaciona cada comprobación con reglas, hechos, periodo y límites antes de continuar con otro aspecto; no crea compromisos ni modifica fuentes. | N10 — Reunir entrada al siguiente aspecto |
| N22 | Sistema · Action | Sintetizar afectaciones, cobertura y periodo | Valora conjuntamente afectaciones y límites de todos los aspectos y cobertura de fuentes; evita doble efecto de referencias al mismo hecho y no deduce disponibilidad de un único dato o cero iteraciones. | N23 — ¿Existe causa suficiente de indisponibilidad? |
| N23 | Sistema · Decision Node | ¿Existe causa suficiente de indisponibilidad? | Comprueba causa suficiente y autorizada de indisponibilidad para el alcance, aunque otras circunstancias sigan limitadas; no presenta una causa parcial como conocimiento exhaustivo. | [sí] N24 — Determinar indisponibilidad y alcance afectado; [no] N25 — ¿Está sustentada la disponibilidad de todo el alcance? |
| N24 | Sistema · Action | Determinar indisponibilidad y alcance afectado | Determina indisponibilidad sustentada y afectación pertinente, conservando otras incertidumbres; una afectación parcial impide afirmar disponibilidad íntegra y no implica indisponibilidad universal. | N28 — Reunir determinación y alcance de respuesta |
| N25 | Sistema · Decision Node | ¿Está sustentada la disponibilidad de todo el alcance? | Comprueba fuentes suficientes y coherentes para afirmar disponibilidad en todo el alcance consultado; ausencia de causa conocida, acceso parcial, fuentes desconocidas o precisión insuficiente no bastan. | [sí] N26 — Determinar disponibilidad fundamentada; [no] N27 — Delimitar resultado limitado o indeterminado |
| N26 | Sistema · Action | Determinar disponibilidad fundamentada | Determina disponibilidad respaldada sólo para recurso, finalidad y periodo consultados, sin acreditar adecuación, compatibilidad, reserva, asignación o garantía futura. | N28 — Reunir determinación y alcance de respuesta |
| N27 | Sistema · Action | Delimitar resultado limitado o indeterminado | Delimita lo conocido y lo no determinable cuando falta causa suficiente de indisponibilidad y tampoco puede sostenerse disponibilidad íntegra, sin conclusión favorable ficticia. | N28 — Reunir determinación y alcance de respuesta |
| N28 | Sistema · Merge Node | Reunir determinación y alcance de respuesta | Reúne indisponibilidad, disponibilidad o resultado limitado antes de revalidar respuesta, conservando fundamento, referencia temporal y límites propios. | N29 — Revalidar alcance y autorización de respuesta |
| N29 | Sistema · Action | Revalidar alcance y autorización de respuesta | Revalida identidad, contexto temporal y autorización de conclusión, causas y límites que pueden comunicarse; no retiene el recurso ni asegura condiciones futuras o instantánea técnica. | N30 — ¿Puede comunicarse una respuesta vigente y autorizada? |
| N30 | Sistema · Decision Node | ¿Puede comunicarse una respuesta vigente y autorizada? | Comprueba que la respuesta sigue sustentada y permitida en su referencia temporal; cambio esencial o facultad insuficiente impiden presentarla como vigente sin repetir automáticamente. | [sí] N31 — Conservar fundamento y trazabilidad exigibles; [no] N35 — Reunir impedimentos de determinación |
| N31 | Sistema · Action | Conservar fundamento y trazabilidad exigibles | Atiende fundamento e histórico realmente exigibles de la consulta, con referencias temporales y límites, sin imponer nuevo registro, Auditoria o copia íntegra universales. | N32 — ¿Está satisfecha la conservación exigible? |
| N32 | Sistema · Decision Node | ¿Está satisfecha la conservación exigible? | Comprueba conservación aplicable, que puede satisfacerse sin nuevo registro; parcialidad, fallo o indeterminación se distinguen de la disponibilidad material del recurso. | [sí] N33 — Comunicar disponibilidad, causa y límites; [no] N34 — Comunicar resultado y límites de conservación |
| N33 | Sistema · Action | Comunicar disponibilidad, causa y límites | Comunica disponibilidad sustentada, indisponibilidad con causa o resultado limitado según síntesis, con alcance temporal y límites permitidos; no reserva, asigna, modifica fuentes o acredita recepción. | N38 — Fin |
| N34 | Sistema · Action | Comunicar resultado y límites de conservación | Comunica conclusión material conocida y límites de conservación exigible no satisfecha o indeterminada, sin finalización íntegra ficticia ni convertir esos límites en indisponibilidad del recurso. | N38 — Fin |
| N35 | Sistema · Merge Node | Reunir impedimentos de determinación | Reúne falta de autorización inicial, recurso o alcance no interpretables e imposibilidad de respuesta vigente/autorizada, sin sincronizar o afirmar indisponibilidad material. | N36 — Conservar motivo permitido del impedimento |
| N36 | Sistema · Action | Conservar motivo permitido del impedimento | Atiende motivo y trazabilidad permitidos y exigibles del impedimento; límites conocidos se incluyen en respuesta sin revelar hechos protegidos o imponer Auditoria universal. | N37 — Comunicar determinación impedida |
| N37 | Sistema · Action | Comunicar determinación impedida | Comunica motivo permitido y límites del impedimento sin evaluar otro recurso o alcance ni equiparar falta de autorización o contexto a indisponibilidad material. | N38 — Fin |
| N38 | Sistema · Activity Final Node | Fin | Finaliza con disponibilidad sustentada, indisponibilidad sustentada, resultado limitado, límites de conservación o impedimento comunicados, sin crear reserva o asignación, modificar el recurso o garantizar su disponibilidad futura. | Sin salida |

## 3. Flujos y convergencias

| Origen | Destino | Guarda |
| --- | --- | --- |
| N01 — Inicio | N02 — Solicitar disponibilidad de un Recurso | Sin guarda |
| N02 — Solicitar disponibilidad de un Recurso | N03 — Determinar contexto y autorización | Sin guarda |
| N03 — Determinar contexto y autorización | N04 — ¿Está autorizada la determinación solicitada? | Sin guarda |
| N04 — ¿Está autorizada la determinación solicitada? | N05 — Precisar recurso, finalidad y alcance temporal | sí |
| N04 — ¿Está autorizada la determinación solicitada? | N35 — Reunir impedimentos de determinación | no |
| N05 — Precisar recurso, finalidad y alcance temporal | N06 — Resolver identidad y alcance temporal | Sin guarda |
| N06 — Resolver identidad y alcance temporal | N07 — ¿Son interpretables el recurso y el alcance? | Sin guarda |
| N07 — ¿Son interpretables el recurso y el alcance? | N08 — Identificar aspectos y fuentes potenciales | sí |
| N07 — ¿Son interpretables el recurso y el alcance? | N35 — Reunir impedimentos de determinación | no |
| N08 — Identificar aspectos y fuentes potenciales | N09 — Preparar recorrido y límites de cobertura | Sin guarda |
| N09 — Preparar recorrido y límites de cobertura | N10 — Reunir entrada al siguiente aspecto | Sin guarda |
| N10 — Reunir entrada al siguiente aspecto | N11 — ¿Quedan aspectos por comprobar? | Sin guarda |
| N11 — ¿Quedan aspectos por comprobar? | N12 — Determinar aplicabilidad del aspecto | sí |
| N11 — ¿Quedan aspectos por comprobar? | N22 — Sintetizar afectaciones, cobertura y periodo | no |
| N12 — Determinar aplicabilidad del aspecto | N13 — ¿Qué aplicabilidad tiene el aspecto? | Sin guarda |
| N13 — ¿Qué aplicabilidad tiene el aspecto? | N14 — Recuperar hechos autorizados del aspecto | aplicable |
| N13 — ¿Qué aplicabilidad tiene el aspecto? | N17 — Identificar aspecto no aplicable | no aplicable |
| N13 — ¿Qué aplicabilidad tiene el aspecto? | N18 — Reunir límites del aspecto | indeterminada |
| N14 — Recuperar hechos autorizados del aspecto | N15 — ¿Permiten los hechos interpretar el aspecto? | Sin guarda |
| N15 — ¿Permiten los hechos interpretar el aspecto? | N16 — Valorar afectación temporal del aspecto | sí |
| N15 — ¿Permiten los hechos interpretar el aspecto? | N18 — Reunir límites del aspecto | no |
| N16 — Valorar afectación temporal del aspecto | N20 — Reunir conclusión del aspecto | Sin guarda |
| N17 — Identificar aspecto no aplicable | N20 — Reunir conclusión del aspecto | Sin guarda |
| N18 — Reunir límites del aspecto | N19 — Delimitar incertidumbre del aspecto | Sin guarda |
| N19 — Delimitar incertidumbre del aspecto | N20 — Reunir conclusión del aspecto | Sin guarda |
| N20 — Reunir conclusión del aspecto | N21 — Relacionar aspecto, hechos y límites | Sin guarda |
| N21 — Relacionar aspecto, hechos y límites | N10 — Reunir entrada al siguiente aspecto | Sin guarda |
| N22 — Sintetizar afectaciones, cobertura y periodo | N23 — ¿Existe causa suficiente de indisponibilidad? | Sin guarda |
| N23 — ¿Existe causa suficiente de indisponibilidad? | N24 — Determinar indisponibilidad y alcance afectado | sí |
| N23 — ¿Existe causa suficiente de indisponibilidad? | N25 — ¿Está sustentada la disponibilidad de todo el alcance? | no |
| N24 — Determinar indisponibilidad y alcance afectado | N28 — Reunir determinación y alcance de respuesta | Sin guarda |
| N25 — ¿Está sustentada la disponibilidad de todo el alcance? | N26 — Determinar disponibilidad fundamentada | sí |
| N25 — ¿Está sustentada la disponibilidad de todo el alcance? | N27 — Delimitar resultado limitado o indeterminado | no |
| N26 — Determinar disponibilidad fundamentada | N28 — Reunir determinación y alcance de respuesta | Sin guarda |
| N27 — Delimitar resultado limitado o indeterminado | N28 — Reunir determinación y alcance de respuesta | Sin guarda |
| N28 — Reunir determinación y alcance de respuesta | N29 — Revalidar alcance y autorización de respuesta | Sin guarda |
| N29 — Revalidar alcance y autorización de respuesta | N30 — ¿Puede comunicarse una respuesta vigente y autorizada? | Sin guarda |
| N30 — ¿Puede comunicarse una respuesta vigente y autorizada? | N31 — Conservar fundamento y trazabilidad exigibles | sí |
| N30 — ¿Puede comunicarse una respuesta vigente y autorizada? | N35 — Reunir impedimentos de determinación | no |
| N31 — Conservar fundamento y trazabilidad exigibles | N32 — ¿Está satisfecha la conservación exigible? | Sin guarda |
| N32 — ¿Está satisfecha la conservación exigible? | N33 — Comunicar disponibilidad, causa y límites | sí |
| N32 — ¿Está satisfecha la conservación exigible? | N34 — Comunicar resultado y límites de conservación | no |
| N33 — Comunicar disponibilidad, causa y límites | N38 — Fin | Sin guarda |
| N34 — Comunicar resultado y límites de conservación | N38 — Fin | Sin guarda |
| N35 — Reunir impedimentos de determinación | N36 — Conservar motivo permitido del impedimento | Sin guarda |
| N36 — Conservar motivo permitido del impedimento | N37 — Comunicar determinación impedida | Sin guarda |
| N37 — Comunicar determinación impedida | N38 — Fin | Sin guarda |

Comprobar 38 nodos, dos particiones, 47 flujos, nueve decisiones, cinco Merge y 19 guardas. Actions con una entrada y una salida. N13 tiene tres salidas excluyentes: aplicable, no aplicable e indeterminada; las otras ocho decisiones tienen sí/no. N10 reúne inicio y continuación; N18 límites; N20 conclusión por aspecto; N28 determinaciones; N35 impedimentos. Sin Fork/Join. Bucle N10–N21 sólo por aspectos pendientes, no por recursos o reintentos. Tres comunicaciones terminales llegan al mismo Fin. Todos los nodos alcanzables y con recorrido hasta Fin.

## 4. Correspondencia y aceptación

CU-091 §7: pasos 1–4 corresponden a N02–N07; pasos 5–8 a N08–N21; pasos 9–10 a N22–N28; pasos 11–12 a N29–N34. A1: N17; A2/E3: N18–N19; A3: N24; A4: N26; A5: N27; A6 no impone bucle adicional. E1/E2/E4: N35–N37; E5: N34.

Aplicabilidad antes de hechos; N21 conserva fundamento antes de repetir; síntesis fuera del bucle. N23 permite indisponibilidad suficientemente fundada aunque otras circunstancias sean desconocidas; N25 exige cobertura positiva completa. N22 conserva lagunas iniciales y no interpreta cero iteraciones como disponibilidad. N29/N30 revalida respuesta sin bloquear recursos. Conservación transversal no cambia resultado material.

**DA justificado:** aplicabilidad por aspecto, repetición con fundamento, cobertura conjunta, causa suficiente de indisponibilidad frente a disponibilidad del intervalo completo, límites y revalidación. No exige Fork/Join: las aportaciones son comprobaciones secuenciales, no concurrencia confirmada.

**DS complementario justificado conforme a DS-000 §§5/6.1:** aclarará quién aporta contexto/reglas, quién aporta hechos pertinentes y cómo sus respuestas alimentan la valoración conjunta antes de comunicar. Orden significativo: autorización y delimitación; aplicabilidad del aspecto antes de recuperar sus hechos; relación del fundamento por iteración; síntesis fuera del bucle; respuesta y obligaciones de conservación aplicables. DS-009/010 y DS-016 son precedentes de colaboración conceptual, no modelos técnicos a copiar. No se presupone un participante por entidad, un servicio externo ni el mismo número de lifelines/mensajes. El contenido de las conclusiones no exige por sí solo un fragmento distinto para cada resultado. DS-020 desarrolla esa colaboración sobre el recorrido DA comprobado; su contraste material está cerrado (§26.368) y la revisión formal de la unidad completada (§26.369).

**Vista CU:** futura vista temática útil, sin UCD individual obligatorio o include/extend por compartir condiciones o aparecer antes de asignación.

## 5. Estado y pendientes

**Estado vigente: 1.0 — Consolidado.** Primera consolidación §26.370 después de fase En revisión guardada, revisión formal/global y cierres materiales. Sin pendientes esenciales conocidos.

**Antecedentes de preparación y contraste:**

**Primer contraste material 2026-10-25 (§26.364): Documentation de N37 pendiente.** Inspeccionados visualmente **DA-090 — Determinar la disponibilidad de un Recurso.jpg** y estructuralmente **fav(7).xmi** de esta aportación. Coinciden **38 nodos, dos particiones, 47 flujos, nueve decisiones, cinco Merge y 19 guardas**. Nombres, tipos y marcadores, pertenencias, guardas y extremos semánticos/gráficos conformes. Documentation del diagrama, ambas particiones y 37 nodos —incluido Fin— conforme. Única diferencia: Documentation vacía de **N37 — Comunicar determinación impedida**.

**Único ajuste en Visual Paradigm:** incorporar en Documentation de la Action **Comunicar determinación impedida** el texto exacto de la fuente y la guía:

> Comunica motivo permitido y límites del impedimento sin evaluar otro recurso o alcance ni equiparar falta de autorización o contexto a indisponibilidad material.

No modificar Name, tipo, partición, guardas o flujos. Sólo se requiere un XMI actualizado para comprobar la Documentation; no una nueva imagen si no cambia el dibujo, ni mostrar la Documentation en ella.

La revisión visual permite seguir el recorrido inicial autorizado, el bucle por aspectos y la síntesis conjunta fuera de éste. N13 presenta aplicable/no aplicable/indeterminada; N21 vuelve a N10 después de relacionar el fundamento. N23 separa causa suficiente de indisponibilidad y N25 cobertura positiva del alcance completo. N24/N26/N27 convergen en N28 sin reinterpretar incertidumbre como disponibilidad. N34 mantiene los límites de conservación distintos de la situación material y N35 reúne tres impedimentos alternativos. Tres comunicaciones terminales llegan al mismo Fin; cruces con puentes diferenciados de conexiones. Sin otros ajustes materiales detectados. Las Actions tienen una entrada y una salida; decisiones y Merge con grados conformes, sin Fork/Join. Todos los nodos alcanzables y con recorrido hasta Fin.

CU-091, DA-090 y ambas guías mantienen **0.1 — En elaboración**. Contraste material abierto hasta verificar la Documentation de N37 en XMI actualizado. El DS complementario ya justificado se desarrollará después del cierre material del DA, sin identificador reservado; revisión formal/global de la unidad y primera consolidación posteriores. Futura vista CU independiente. Fuentes funcionales y archivos aportados sin modificar.

Evidencia de esta revisión: imagen libfile_7043ea567ecc81919b5d515c253063ab; XMI libfile_7430aeeb136c819188006ce4a653095d, SHA-256 51bae917608afc850aba5c08a99806b017375d36021f5a27324d43fd0ae2e24d. fav(7).xmi identifica esta aportación concreta.

**Contraste material cerrado 2026-10-25 (§26.365):** verificado **fav(8).xmi** de esta aportación frente a DA-090 y su guía. La Documentation de **N37 — Comunicar determinación impedida** ya contiene el texto exacto; resuelto el único ajuste de §26.364.

Coinciden **38 nodos, dos particiones, 47 flujos, nueve decisiones, cinco Merge y 19 guardas**. Nombres, tipos y marcadores, pertenencias, Documentation del diagrama, ambas particiones y los 38 nodos —incluidos N37 y Fin—, guardas y extremos semánticos/gráficos conformes. Sin diferencias materiales pendientes en Visual Paradigm.

Se conserva la revisión visual de **DA-090 — Determinar la disponibilidad de un Recurso.jpg**, aportada con fav(7).xmi. Los elementos de representación gráfica del diagrama son idénticos en fav(7).xmi y fav(8).xmi; no se ha aportado ni exigido otra imagen. N13 conserva aplicable/no aplicable/indeterminada; N21 relaciona fundamento antes de volver a N10 y N22 sintetiza fuera del bucle. N23 distingue causa suficiente de indisponibilidad y N25 cobertura positiva completa. Tres comunicaciones terminales llegan al mismo Fin; límites de conservación distintos del resultado material. Sin cambios de comportamiento o nuevos elementos UML.

CU-091, DA-090 y ambas guías mantienen **0.1 — En elaboración**. Próximo paso: desarrollar el DS complementario justificado en §26.363, con contraste de los precedentes DS-009/010/016 y el recorrido DA ya comprobado. Sin identificador DS reservado todavía. Revisión formal/global de la unidad y primera consolidación posteriores, con fase En revisión guardada antes de consolidar. Futura vista CU independiente. Archivos aportados sin modificar.

Evidencia: XMI libfile_692e1057ca28819187e0122d85b4f37b, SHA-256 b7a6ab8e34c4fe2089647ef165b2a52c3f36159b8f4dfc11a65302ec6ae7f900; imagen revisada libfile_7043ea567ecc81919b5d515c253063ab. fav(8).xmi identifica esta aportación concreta.

**1.0 — Consolidado.** Primera consolidación de CU-091/DA-090/DS-020 y guías DA/DS (§26.370), tras fase 0.1 En revisión guardada (§26.369), contrastes materiales DA §26.365 / DS §26.368 y comprobación global final. Sin pendientes esenciales conocidos en el alcance consolidado; futura vista CU independiente.

Guía DA (referencia de trabajo: `../../../implementacion/visual-paradigm/diagramas-actividad/DA-090-Implementacion-Visual-Paradigm.md`). Documentation de Fin verificable en XMI sin exigir visibilidad en imagen.

**Inicio 2026-10-25 (§26.366):** DS-020 — Determinar la disponibilidad de un Recurso y su guía **0.1 — En elaboración**, sobre CU-091 y el recorrido DA-090 materialmente cerrado. Cinco participantes, 37 mensajes: 18 síncronos —incluidos dos self-messages— y 19 replies; seis combined fragments —cinco alt y un loop— y 12 operandos/guardas. Autorización y precisión del Gestor antes de delimitar contexto; aplicabilidad antes de hechos, fundamento por aspecto y síntesis fuera del loop. Revalidación y conservación exigible antes de respuesta; cuatro replies terminales alternativos a una única solicitud inicial. Construcción/contraste y revisión formal/global de la unidad pendientes. DA conserva 38 nodos, 47 flujos y 19 guardas sin cambios; futura vista CU independiente.

**Primer contraste material 2026-10-25 (§26.367): un mensaje por corregir.** Inspeccionados visualmente **DS-020 — Determinar la disponibilidad de un Recurso.jpg** y estructuralmente **fav(9).xmi** de esta aportación. Confirmados **cinco participantes, 37 mensajes, dos self-messages, seis Combined Fragments —cinco alt y un loop— y doce operandos/guardas**. Se exportan **18 replies** en vez de los 19 previstos porque el mensaje 28 tiene tipo incorrecto.

**Único mensaje con ajustes:** **M28 — Informar disponibilidad, causas y límites**. Debe quedar:

| Propiedad | Valor correcto |
| --- | --- |
| Tipo UML | Reply Message |
| Origen | Coordinación de disponibilidad |
| Destino | Gestor |
| Solicitud a la que responde | Solicitar disponibilidad de un Recurso (M01) |
| Ubicación | Autorización de consulta → [autorizada] → Contexto interpretable → [interpretable] → Continuidad de la respuesta → [vigente y autorizada] |
| Posición | Después de Devolver alcance de conservación y límites; respuesta terminal de ese operando |

En imagen y XMI aparece como **Synchronous Message** dirigido a **Valoración de disponibilidad y fundamento**. Corregir tipo y destino; conservar origen, nombre, Documentation y ubicación, ya conformes. No crear un mensaje adicional. Una vez ajustado habrá **18 síncronos —incluidos dos self-messages— y 19 replies**, manteniendo 37 mensajes.

**Resto conforme:** nombres, Documentation de diagrama, cinco participantes, 37 mensajes, seis fragmentos y doce operandos; guardas, operadores, jerarquía, ubicación de ambos eventos de todos los mensajes y orden vertical. Extremos y tipos de los otros 36 mensajes conformes; replies correctos con extremos inversos a sus solicitudes. El XMI no exporta Documentation separada de Interaction en esta aportación; no se atribuye por ello una omisión editable, manteniéndose comprobada la del diagrama.

La imagen permite seguir precisión del Gestor, contexto, loop por aspecto y ramas de aplicabilidad, con Hechos interpretables sólo dentro de aplicable. Relacionar aspecto, hechos y límites y su reply quedan dentro del loop después del alt de aplicabilidad; síntesis y revalidación fuera. Continuidad de la respuesta distingue respuesta vigente de impedimento. Los otros tres replies terminales llegan al Gestor. No otros ajustes materiales detectados. Activaciones automáticas aceptadas como presentación conceptual, sin número fijo o cambios imposibles exigidos; anchura de marcos no sustituye pertenencia estructural.

DS-020 y su guía, CU-091/DA-090 y sus guías mantienen **0.1 — En elaboración**. Contraste DS abierto hasta comprobar tipo/destino corregidos de M28 en **imagen y XMI actualizados**. DA-090 conserva cierre material §26.365 y modelo sin cambios; no nueva exportación DA requerida. Revisión formal/global de la unidad y primera consolidación posteriores, con fase En revisión guardada. Futura vista CU independiente. No se modifican los archivos aportados o la fuente funcional.

Evidencia: imagen libfile_41f60e3de8ec8191895640ba3403bca2; XMI libfile_9c9d1a9a661481918bdd0ec6129687c8, SHA-256 ecde6875cacb6a9c7f1ae75081415463596eda4bf15cd6e86dfb826a49668511. fav(9).xmi identifica esta aportación concreta.

**Contraste material cerrado 2026-10-25 (§26.368):** inspeccionados visualmente **DS-020 — Determinar la disponibilidad de un Recurso(1).jpg** y estructuralmente **fav(10).xmi** de esta aportación. **M28 — Informar disponibilidad, causas y límites** es ahora **Reply Message**, con origen **Coordinación de disponibilidad** y destino **Gestor**, dentro de Continuidad de la respuesta → [vigente y autorizada], como respuesta a Solicitar disponibilidad de un Recurso. Resuelto el único mensaje con ajustes registrado en §26.367.

Conformes **cinco participantes, 37 mensajes —18 síncronos, incluidos dos self-messages, y 19 replies—, seis Combined Fragments —cinco alt y un loop— y doce operandos/guardas**. Nombres, tipos, extremos, Documentation del diagrama, participantes, mensajes, fragmentos y operandos, guardas, jerarquía, pertenencia de ambos eventos y orden vertical conformes. Replies con extremos inversos a sus solicitudes; cuatro respuestas terminales alternativas a la misma solicitud inicial. Sin diferencias materiales pendientes en Visual Paradigm.

La revisión visual confirma precisión del Gestor, contexto interpretable, aplicabilidad antes de hechos y valoración por aspecto. Hechos interpretables pertenece sólo a aplicable. Relacionar aspecto, hechos y límites y su reply están dentro del loop tras el alt; síntesis y revalidación fuera del loop. Los cuatro replies terminales llegan al Gestor y no continúan por operandos hermanos. Activaciones automáticas aceptadas como presentación conceptual, sin número fijo o cambios imposibles exigidos. La Interaction no exporta Documentation independiente en esta aportación, sin atribuir una omisión editable; la del diagrama está comprobada.

CU-091, DA-090, DS-020 y sus guías mantienen **0.1 — En elaboración**. Ambos contrastes materiales cerrados: DA-090 §26.365 y DS-020 §26.368. Siguiente fase: revisión formal CU-000 §25 / DA-000 §19 / DS-000 §17 y global ARQ-000 §21.18 de la unidad, con fase En revisión guardada antes de primera consolidación. Futura vista CU independiente. Sin cambio de comportamiento o Documentation canónica, ni modificación de los archivos aportados.

Evidencia: imagen libfile_03dc0acb34348191a8f487d3e2e674cd; XMI libfile_5373d1d510e88191a1503d3e88a35a0d, SHA-256 2348df80fb48f4e8422269ad920e5c6c0c25efbbcbb9c6b5b86772dfa9a97016. fav(10).xmi identifica esta aportación concreta.

## 6. Revisión formal y global

| Criterios | Dictamen | Evidencia |
| --- | --- | --- |
| 1–6 | Conforme | CU-091, RN-REC-014/RF-REC-011 y dominio identificados; precedentes DA-009/010/011/019 y DS-009/010/016 tratados como apoyo, nivel funcional/conceptual explícito. |
| 7–10 | Conforme | 38 nodos comprensibles y granularidad por aspecto, no por cada entidad. Documentation canónica y guía coincidentes, disponible durante cada paso de construcción. |
| 11–16 | Conforme | Nueve decisiones y 19 guardas: N13 aplicable/no aplicable/indeterminada, otras ocho sí/no. Cinco Merge representan alternativas; N10 separa inicio y continuación del bucle. |
| 17 | No aplicable | Sin concurrencia real o Fork/Join requerido. |
| 18–24 | Conforme | Particiones Gestor/Sistema, convergencias y excepciones E1–E5 sin lifelines/clases internas artificiales. Reutilización del Gestor canónico y responsabilidades funcionales. |
| 25 | No aplicable | Consulta sin cancelación voluntaria funcional específica definida; no se inventa rama de cancelación por analogía con altas. |
| 26 | No aplicable | Sin interrupción UML específica requerida; impedimento de contexto o autorización no equivale a interrupción de actividad en curso. |
| 27–31 | Conforme | N23 permite causa suficiente negativa con otras lagunas; N25 exige cobertura positiva de todo el alcance. N31/N32 distingue conservación exigible de resultado material; N34 no convierte límite transversal en indisponibilidad. Sin modificación técnica de fuentes. |
| 32–34 | Conforme | Trazabilidad con CU-091 y DS-020; guía con 38 pasos, 47 flujos al existir extremos y cuatro checkpoints. Síntesis fuera del bucle. |
| 35 | Conforme | Imagen DA-090 revisada en §26.364 y gráfico idéntico en §26.365: bucle, tres ramas de aplicabilidad, síntesis, tres respuestas terminales y cruces distinguibles. |
| 36 | No aplicable | Sin notas UML que sustituyan o complementen comportamiento en esta representación. |
| 37–40 | Conforme | fav(8).xmi: nombres, tipos/marcadores, pertenencias, 47 flujos, 19 guardas y Documentation de diagrama/particiones/38 nodos, incluidos N37 y Fin, conformes. Cierre §26.365; XMI y revisión visual complementarios. |
| 41–43 | Conforme | DA aclara aplicabilidad, fundamento y diferencia entre causa suficiente y cobertura completa; identidad/rutas estables e índice con estado actualizado. |

**Balance:** 39 conformes y cuatro no aplicables de 43.

**Veinticuatro comprobaciones específicas:**

1. Conforme: Identidad de un único recurso y naturaleza propia, sin superclase común impuesta.
2. Conforme: Gestor con facultad específica de consulta y respuesta; autorización antes de hechos protegidos.
3. Conforme: Precisión de recurso, finalidad y periodo mediante solicitud y reply antes de resolver contexto.
4. Conforme: Fecha/intervalo interpretables sin fabricar duraciones, precisión o equivalencias.
5. Conforme: Periodo completo de compromiso para uso concreto; consulta menor delimitada como tal.
6. Conforme: Aspectos potenciales y cobertura inicial conocidos o desconocidos, sin lista cerrada obligatoria.
7. Conforme: Aplicabilidad antes de recuperar los hechos del aspecto.
8. Conforme: No aplicable no es conflicto ni prueba favorable y no recupera hechos protegidos.
9. Conforme: Aplicabilidad indeterminada y hechos insuficientes conservan sus límites.
10. Conforme: Hechos previstos/efectivos, vigencia y significado de eventos diferenciados de ocupación.
11. Conforme: Sin exclusividad, capacidad o tolerancia universal por solapamiento.
12. Conforme: Sin doble efecto por varias referencias temporales a un mismo hecho.
13. Conforme: Fundamento por aspecto relacionado antes de repetir, sin registro persistente universal.
14. Conforme: Síntesis conjunta fuera del bucle, con cobertura y lagunas preservadas.
15. Conforme: Cero iteraciones o ausencia de conflictos conocidos no acreditan disponibilidad.
16. Conforme: Causa suficiente negativa puede sostener indisponibilidad con otras incertidumbres conocidas.
17. Conforme: Disponibilidad positiva exige todo el alcance suficientemente respaldado.
18. Conforme: Afectación parcial no se comunica como disponibilidad íntegra ni indisponibilidad universal.
19. Conforme: Revalidación antes de responder sin bloqueo, reserva o garantía futura.
20. Conforme: Conservación sólo exigible y límites transversales distintos del resultado material.
21. Conforme: Cuatro respuestas DS terminales alternativas con extremos hacia Gestor, incluida M28.
22. Conforme: Emisión distinta de recepción; impedimento de autorización/contexto no afirma indisponibilidad.
23. Conforme: Sin creación/modificación de recursos, asignaciones, reservas, Fechas, eventos o traslados.
24. Conforme: Futura asignación revalida condiciones; histórico independiente de Auditoria y consulta de ésta sólo Administrador del Sistema.


**Fuentes y alcance del contraste:** RN-REC-014/RF-REC-011; RN-REC-001/002/003/004/005, RF-REC-001/002, RN-CAL-001/002/005, RN-SEG-001, RN-AUD-001/002/003 y RN-CFG-009/RF-CFG-005 cuando proceda. DOM-003 §§9.1–9.2 y DOM-004 §§12.7/13.4/13.5 conservan naturaleza, temporalidad y clasificación contextual. Fronteras CU-010/011/012/085 y PRC-011 conforme a la delimitación de selección §26.362; precedentes documentales de DA-009/010/011/019 y DS-009/010/016 contrastados en §26.363. H2-REC-004 y lectura histórica acotada de §26.362 se mantienen como antecedente, sin nueva lectura integral o autoridad histórica sobre las fuentes activas. CU-000 §25, DA-000 §19, DS-000 §§5/6.1/14.8/17, ARQ-000 §21.18 y NOM-001/002/004, especialmente NOM-001 §14.4 y NOM-004 §§10.3–10.4. No nuevas RN/RF, PRC, ramas Tipo, clases o implementación.

**Revisión global ARQ-000 §21.18:** propósito, alcance, estructura, coherencia interna, coherencia con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, ejemplos/escenarios, estado, versión, fecha, trazabilidad, normas y ubicación activa: 17 aspectos. Escenarios de identidad ambigua, autorización inicial o final insuficiente, periodo desconocido o consulta parcial, compromiso completo, aspecto no aplicable/indeterminado, recuperación fallida, cobertura desconocida, cero iteraciones, causa negativa suficiente con otras lagunas, afectación parcial, conclusión positiva fundada, síntesis limitada y conservación parcial/fallida/indeterminada. Sin contradicción esencial conocida. Revisión de enlaces y ubicaciones circunscrita a la unidad y referencias locales verificables; no certificación universal de históricos o enlaces externos.

**Revisión formal y global 2026-10-25 (§26.369):** CU-091: **48 criterios, 45 conformes en el alcance aplicable y tres no aplicables (27/28/43)**. DA-090: **43 criterios, 39 conformes y cuatro no aplicables (17/25/26/36)**; consulta sin concurrencia, cancelación, interrupción o notas UML específicas. DS-020: **45 criterios conformes**, con self-messages y replies justificados. Veinticuatro comprobaciones funcionales y 17 aspectos globales revisados sin pendientes esenciales conocidos.

CU-091, DA-090, DS-020 y guías DA/DS pasan a **0.1 — En revisión**, fase diferenciada que se guarda antes de primera consolidación. Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste de vista temática pendientes de forma independiente. Ambos contrastes materiales cerrados: DA §26.365 y DS §26.368. No cambios de nombres, Documentation, guardas, mensajes o conexiones y no nuevas exportaciones solicitadas. Todavía no se declara Consolidado.

**Primera consolidación 2026-10-25 (§26.370):** CU-091, DA-090, DS-020 y guías DA/DS alcanzan **1.0 — Consolidado**, después de fase **0.1 En revisión guardada** (§26.369), cierres materiales DA §26.365 / DS §26.368 y comprobación global final. CU: 48 criterios, 45 conformes y tres no aplicables (27/28/43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17/25/26/36). DS: 45 criterios conformes. Veinticuatro comprobaciones funcionales y 17 aspectos globales sin pendientes esenciales conocidos en el alcance consolidado.

Gestor con facultad específica consulta un recurso identificado y un alcance temporal interpretable, sin asignarlo o reservarlo. Aplicabilidad antes de hechos, fundamento por aspecto antes de repetir y síntesis fuera del bucle. Una causa suficiente puede sostener indisponibilidad con otras lagunas; disponibilidad positiva exige cobertura suficiente de todo el alcance. Afectación parcial, incertidumbre, impedimento y límites de conservación conservan significados distintos. Sin exclusividad, capacidad, tiempos o clasificación universales inventados; no garantía futura, superclase Recurso o modificaciones automáticas de hechos.

DA conserva **38 nodos, dos particiones, 47 flujos y 19 guardas**; DS conserva **cinco participantes, 37 mensajes —18 síncronos, incluidos dos self-messages, y 19 replies—, cinco alt, un loop y doce operandos/guardas**. Documentation de N37/Fin DA y M28 Reply Message hacia Gestor DS conformes. Sin cambios de nombres, Documentation, guardas, conexiones o mensajes respecto de las evidencias de cierre.

Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste de vista temática útil pendientes de forma independiente. No UCD individual impuesto. Auditoria sigue independiente del histórico funcional y sólo consultable por Administrador del Sistema. Esta consolidación no cierra la gestión integral de disponibilidad, reservas o mantenimiento de todas las áreas.

**Comprobación global final conforme a ARQ-000 §21.18:** propósito, alcance, estructura, coherencia interna y con fuentes, referencias, enlaces/rutas del conjunto, dependencias, terminología, pendientes, ejemplos/escenarios, estado, versión, fecha, trazabilidad, normas y ubicación activa comprobados. RN-REC-014/RF-REC-011 y sus fuentes REC/CAL/SEG/AUD/CFG permanecen compatibles; DOM-003 §§9.1–9.2 y DOM-004 §§12.7/13.4/13.5 conservan identidad, temporalidad y clasificación contextual. Fronteras de planificación CU-010, asignación CU-011/PRC-011, traslado CU-012 y calendario CU-085 preservadas. Contraste histórico acotado de §26.362 y precedentes DA-009/010/011/019 y DS-009/010/016 de §26.363 se mantienen como antecedentes, sin nueva atribución de lectura integral.

Autorización inicial y final, identidad/contexto insuficientes, consulta parcial frente a compromiso completo, no aplicabilidad, aplicabilidad indeterminada, hechos incoherentes, recuperación fallida, cobertura desconocida, cero iteraciones, causa negativa suficiente, afectación parcial, cobertura positiva completa y conservación parcial/fallida/indeterminada siguen diferenciados. Los cuatro replies DS terminales responden alternativamente a la solicitud inicial; síntesis y revalidación fuera del loop. No reintento o reserva automáticos, recepción acreditada o cambio de situación material por límites de conservación. Guías con Documentation adyacente, mapa de fragmentos previo, ubicaciones y posiciones completas; activaciones automáticas admitidas. Primera versión 1.0 conforme a NOM-001 §14.4, sin cambio del modelo material.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
