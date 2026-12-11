# CU-091 — Determinar la disponibilidad de un Recurso

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-091 — Determinar la disponibilidad de un Recurso |
| **Identificador** | CU-091 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-10-25 |
| **Última revisión** | 2026-10-25 |
| **Descripción** | Permite al Gestor autorizado determinar la disponibilidad de un recurso identificado para una Fecha o intervalo y contexto interpretables, valorando aspectos aplicables y sus hechos antes de sintetizar disponibilidad, indisponibilidad o límites con fundamento, sin asignar, reservar o modificar el recurso. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-002 · DOM-003 · DOM-004 · RF-000 · CU-010/011/012/020/084/085 · PRC-011 · DA-009/010/011/019/083/084 · DS-009/010/016 · CU-091 · DA-090 · DS-020 |
| **Dependencias** | RF-REC-011 · RN-REC-014 · RN-REC-001/002/003/004/005 · RF-REC-001/002 · RN-CAL-001/002/005 · RN-SEG-001 · RN-AUD-001/002/003 · RN-CFG-009/RF-CFG-005 cuando proceda |
| **Palabras clave** | Recurso, disponibilidad, intervalo, ocupación, causa, aplicabilidad, límites, fundamento |

---

## Índice

- [1. Propósito](#1-propósito)
- [2. Identificación funcional](#2-identificación-funcional)
- [3. Alcance](#3-alcance)
- [4. Actores](#4-actores)
- [5. Disparador](#5-disparador)
- [6. Precondiciones](#6-precondiciones)
- [7. Flujo principal](#7-flujo-principal)
- [8. Flujos alternativos](#8-flujos-alternativos)
- [9. Excepciones](#9-excepciones)
- [10. Postcondiciones](#10-postcondiciones)
- [11. Reglas de negocio relacionadas](#11-reglas-de-negocio-relacionadas)
- [12. Requisitos funcionales relacionados](#12-requisitos-funcionales-relacionados)
- [13. Procesos relacionados](#13-procesos-relacionados)
- [14. Auditoría y trazabilidad](#14-auditoría-y-trazabilidad)
- [15. Comunicaciones y resultados](#15-comunicaciones-y-resultados)
- [16. Conceptos del dominio relacionados](#16-conceptos-del-dominio-relacionados)
- [17. Relaciones con otros casos de uso](#17-relaciones-con-otros-casos-de-uso)
- [18. Representación UML y contraste de precedentes](#18-representación-uml-y-contraste-de-precedentes)
- [19. Criterios de aceptación](#19-criterios-de-aceptación)
- [20. Cuestiones abiertas y estado funcional](#20-cuestiones-abiertas-y-estado-funcional)
- [21. Incorporación del diagrama de secuencia](#21-incorporación-del-diagrama-de-secuencia)
- [22. Revisión formal y global](#22-revisión-formal-y-global)

---

## 1. Propósito

Conocer con fundamento la disponibilidad de un recurso identificado para una Fecha o intervalo y contexto concretos, sus causas de indisponibilidad o límites de determinación, sin tener que establecer una reserva o asignación.

## 2. Identificación funcional

| Campo | Valor |
| --- | --- |
| Grupo | CU-08-recursos-logistica |
| Actor principal | Gestor |
| Actores secundarios | Ninguno confirmado |
| Requisito nuclear | RF-REC-011 |
| Regla nuclear | RN-REC-014 |
| Proceso específico | Sin PRC autónomo nuevo; PRC-011 contextual |
| Resultado | Disponibilidad sustentada, indisponibilidad sustentada, conclusión limitada/indeterminada o impedimento; límites de conservación diferenciados |

Selección §26.362; desarrollo y contraste con precedentes §26.363.

## 3. Alcance

Un elemento identificado con función contextual de Recurso y una Fecha o intervalo interpretables, bajo finalidad y ámbito permitidos. Puede tratar Instructor, Buque, Vehiculo, Remolque, Centro, LugarPractica, LugarExamen u otro elemento admitido, conservando su naturaleza y reglas propias. No clase general Recurso, campo activo/estado o política de exclusividad universales.

Para una utilización concreta se considera el periodo completo de compromiso según fuentes: preparación, desplazamientos, utilización, regreso, descarga, reacondicionamiento y otras operaciones necesarias cuando procedan. Una consulta más limitada sólo concluye sobre ese alcance. No se inventan duraciones, precisión o equivalencias para completar tiempos desconocidos.

Se identifican aspectos potenciales y fuentes: situación funcional, ocupaciones, asignaciones, reservas, mantenimiento, revisión, bloqueo u otros realmente pertinentes. Se determina primero aplicabilidad; sólo para aspectos aplicables se recuperan hechos protegidos pertinentes. Condición no aplicable no es conflicto ni evidencia favorable; aplicabilidad desconocida se conserva como límite. No se exige una lista cerrada ni un registro por cada categoría, y el conjunto o su cobertura desconocidos no equivalen a conjunto vacío.

Los hechos se interpretan por significado, vigencia, precisión y contexto. Previsión de Plantilla, evento o anotación no implica por sí sola ocupación efectiva, y cancelar una previsión no prueba ausencia de otros compromisos. Un solapamiento no produce indisponibilidad universal sin regla responsable; capacidad, exclusividad y compatibilidad conservan sus fuentes. No se duplican efectos por varias Fechas o eventos del mismo hecho.

La síntesis distingue indisponibilidad con causa suficiente permitida, disponibilidad sustentada para todo el alcance o información limitada/indeterminada. Una afectación parcial no hace disponible todo el intervalo. Una causa suficiente puede sostener indisponibilidad aunque otras circunstancias sigan desconocidas, cuyos límites se mantienen. Disponibilidad positiva exige cobertura suficiente y coherente, no simple ausencia de conflicto conocido. No constituye asignación válida, reserva, garantía futura o acreditación de adecuación/compatibilidad.

Fuera: búsqueda u optimización de todos los candidatos, alta o modificación del recurso, gestión de reservas/bloqueos, resolución de conflictos, mantenimiento realizado, planificación, asignación, realización, compatibilidades o Desplazamiento. Sin sincronización de agendas, cálculo técnico, tablas o implementación.

## 4. Actores

Gestor canónico de gestión ordinaria según CU-000 §9.5 bis, con facultad específica para consultar la disponibilidad del recurso y acceder a referencias y respuesta en el ámbito real. No permiso universal por identidad de acceso, función, titularidad o participación; no se extiende automáticamente el Actor Usuario de CU-085. Instructor, Buque, Vehiculo, Remolque, Centro y demás sujetos o fuentes de datos no son Actores por aparecer en la consulta.

**Documentation exacta del Actor Gestor:**

> Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación.

## 5. Disparador

El Gestor solicita conocer disponibilidad de un recurso para una Fecha o intervalo y finalidad pertinentes sin solicitar asignación, reserva o modificación.

## 6. Precondiciones

1. Identidad de acceso y contexto identificables.
2. Referencias iniciales para precisar el elemento y alcance de la consulta.
3. Fuentes responsables identificables para interpretar sus condiciones.

No exigir disponibilidad, información completa, ausencia de conflictos o actividad ya asignada como precondiciones. Autorización e interpretabilidad se comprueban en el flujo.

## 7. Flujo principal

1. El Gestor solicita la disponibilidad de un recurso identificado.
2. El Sistema determina contexto y autorización de actuación y referencias.
3. El Gestor precisa identidad, finalidad y Fecha o intervalo; el Sistema resuelve su alcance temporal pertinente.
4. El Sistema comprueba identidad y alcance interpretables sin seleccionar otro recurso por semejanza.
5. Identifica aspectos y fuentes potenciales y prepara su recorrido, preservando límites de cobertura.
6. Para cada aspecto pendiente determina si es aplicable, no aplicable o de aplicabilidad indeterminada.
7. Para aspecto aplicable recupera hechos autorizados, comprueba si permiten interpretar su afectación y valora significado, vigencia y alcance temporal. A1/A2 conservan aspectos no aplicables y límites.
8. Relaciona cada conclusión con sus hechos, fundamento y límites antes de continuar con el siguiente aspecto.
9. Tras el recorrido sintetiza afectaciones y cobertura conjunta.
10. Si existe causa suficiente autorizada determina indisponibilidad y alcance afectado. Si no, comprueba si puede sostenerse disponibilidad de todo el alcance; en otro caso delimita resultado limitado/indeterminado.
11. Revalida alcance y autorización de la respuesta y atiende conservación/trazabilidad realmente exigibles, distinguiendo límites de conservación de la disponibilidad material.
12. Comunica conclusión, referencia temporal, causas y límites permitidos, sin reservar, asignar o garantizar condiciones futuras.

## 8. Flujos alternativos

**A1 — Aspecto no aplicable (paso 6):** identificarlo como tal, sin recuperar sus hechos protegidos o tratarlo como impedimento/favorabilidad; relacionar fundamento y continuar.

**A2 — Aspecto o hechos limitados (pasos 6–7):** conservar incertidumbre y cobertura parcial; continuar con los otros aspectos cuando el contexto siga interpretable. No convertir ausencia de información en ausencia de ocupación.

**A3 — Indisponibilidad sustentada (paso 10):** causa suficiente permitida sostiene la conclusión sin afirmar que las otras fuentes son exhaustivas. Afectación parcial y demás límites se conservan.

**A4 — Disponibilidad sustentada (paso 10):** conclusión positiva sólo para el alcance completo respaldado por fuentes suficientes; no prueba adecuación o asignación futura.

**A5 — Síntesis limitada (paso 10):** sin causa negativa suficiente ni cobertura positiva completa, comunicar lo conocido y lo no determinable. Cero iteraciones no implica disponibilidad.

**A6 — Consulta desde otro contexto:** otra actuación puede motivarla sin ejecutarse automáticamente. Nueva finalidad, recurso o periodo esenciales requieren otra delimitación; no bucle de reintento impuesto.

## 9. Excepciones

**E1 — Autorización insuficiente:** impedir sin recuperar o revelar información protegida, ni presentar la denegación como indisponibilidad del recurso.

**E2 — Identidad o alcance no interpretables:** comunicar impedimento permitido sin fabricar recurso o intervalo alternativos.

**E3 — Recuperación fallida, precisión insuficiente o fuentes incoherentes:** delimitar aspecto/cobertura y conservar conclusiones válidas; no concluir vacío, ausencia de conflicto o disponibilidad. Si existe otra causa suficiente de indisponibilidad puede mantenerse esa conclusión con sus límites.

**E4 — Respuesta sin autorización o vigencia suficiente:** impedir su presentación como vigente; no reutilizar contexto de otro recurso/intervalo ni repetir automáticamente la consulta.

**E5 — Conservación exigible parcial/fallida/indeterminada:** comunicar resultado conocido con límites de conservación y sin finalización íntegra ficticia. No convierte disponibilidad material en indisponibilidad, ni exige nuevo registro si no era obligatorio. Emisión no prueba recepción.

## 10. Postcondiciones

**Disponibilidad sustentada:** conclusión para todo el alcance consultado, con fundamento suficiente, referencia temporal y límites; recurso sin reserva o asignación creada.

**Indisponibilidad sustentada:** causa suficiente y afectación comunicadas sólo en alcance permitido; otras incertidumbres no se ocultan ni se presume indisponibilidad universal.

**Resultado limitado/indeterminado:** hechos conocidos y lagunas conservados sin concluir disponibilidad por falta de información.

**Impedimento:** no evaluación válida de disponibilidad comunicada por falta de facultad, identidad, alcance o respuesta vigente; no afirma indisponibilidad material.

**Límites de conservación:** grado conocido distinguido del resultado material y de recepción de la respuesta. Ninguna conclusión retiene el recurso o garantiza futuro uso.

## 11. Reglas de negocio relacionadas

RN-REC-014 nuclear; RN-REC-001/002/003/004/005 conserva naturaleza, adecuación distinta de disponibilidad, compromiso, temporalidad e histórico. RN-CAL-001/002/005 para Fechas y planificación, RN-SEG-001 para facultad y RN-AUD-001/002/003 para fundamento/trazabilidad exigibles. RN-CFG-009 sólo para Tipo contextual cuando proceda.

## 12. Requisitos funcionales relacionados

RF-REC-011 nuclear; RF-REC-001/002 mantiene contexto de Recurso y validación de asignación sin absorberla. RF-CFG-005 sólo cuando exista clasificación sustentada; no catálogo de resultados Tipo creado. RF-CAL-008 como frontera de consulta temporal. No nuevas RN/RF en esta fase.

## 13. Procesos relacionados

PRC-011 §2 conserva asignación y sus comprobaciones; PRC-010 planificación y PRC-012 traslado permanecen responsables de sus hechos. No PRC autónomo nuevo requerido por esta consulta. Selección §26.362 e Inventario-Fuentes-Historicas §10.7, H2-REC-004, como fundamento contrastado, sin importar métodos o diseño históricos.

## 14. Auditoría y trazabilidad

Conservar o permitir reconstruir fundamento, referencias temporales, aspectos aplicables, hechos y límites cuando resulte exigible. No instantánea, copia íntegra, nuevo Estado o Auditoria universales por consulta. Histórico independiente de Auditoria; ésta sigue consultable exclusivamente por Administrador del Sistema. Información protegida no se revela por formar parte de una causa.

## 15. Comunicaciones y resultados

Respuesta directa al Gestor diferencia conclusión, causa permitida, alcance y límites de información/conservación. Las conclusiones son contenidos de la misma respuesta, sin actor externo o notificación obligatorios. No asumir recepción; no inventar nuevos envíos, reintentos, reservas o efectos.

## 16. Conceptos del dominio relacionados

Elemento con función contextual de Recurso, Fecha, intervalo, situación funcional, ocupación, asignación, reserva, mantenimiento, revisión, bloqueo, EventoCalendario y Desplazamiento. DOM-003 §§9.1–9.2 preserva sus diferencias. DOM-004 §§12.7/13.4/13.5 contextualiza clasificaciones y Fechas; etiqueta operativo no sustituye disponibilidad. No clase, método, atributo o tabla por cada aspecto.

## 17. Relaciones con otros casos de uso

CU-011 comprueba de nuevo condiciones al asignar; CU-010 planifica, CU-012 gestiona traslado y CU-085 consulta el calendario. CU-088/089/090 registra identidades y no garantiza disponibilidad. Esta consulta no los ejecuta automáticamente ni cambia sus Actores. Sin include/extend por proximidad temporal o uso compartido de hechos.

## 18. Representación UML y contraste de precedentes

**Use Case — Name:** Determinar la disponibilidad de un Recurso

**Documentation exacta:**

> Permite al Gestor autorizado determinar la disponibilidad de un recurso identificado para una Fecha o intervalo y contexto interpretables, valorando aspectos aplicables y sus hechos antes de sintetizar disponibilidad, indisponibilidad o límites con fundamento, sin asignar, reservar o modificar el recurso.

**Actor:** Gestor canónico de §4.

**Association:** Gestor — Determinar la disponibilidad de un Recurso, sin nombre visible.

**Documentation exacta:**

> El Gestor solicita determinar la disponibilidad de un recurso, precisa identidad, finalidad y alcance temporal y recibe únicamente la conclusión, causas y límites autorizados, sin confirmar una asignación o reserva.

| Precedente revisado | Patrón pertinente | Decisión para disponibilidad |
| --- | --- | --- |
| DA-009 y DS-009, planificación | Condiciones temporales y viabilidad; aportaciones ordenadas de responsabilidades | Delimitar el periodo de consulta/compromiso, sin crear o reprogramar actividad |
| DA-010 §7 y DS-010 §§1–2, asignación | Adecuación, disponibilidad y compatibilidad diferenciadas; repetición y reconfirmación | No declarar recurso válido o asignado por estar disponible; no copiar selección de candidatos |
| DA-011 §§2–7, Desplazamiento | Previsión y realización, preparación e histórico con significado propio | Interpretar qué hecho compromete el recurso y en qué periodo, sin gestionar el traslado |
| DA-019 §2 y DS-016 §§1–3, situación académica | Aplicabilidad antes de hechos, fundamento por condición, síntesis fuera del bucle y replies responsables | Recorrer aspectos potenciales, conservar límites y sintetizar tras relacionar cada fundamento |
| DA-083 §§2–4, situación económica | Interpretación por componente y síntesis de cobertura, sin crear los hechos fuente | No deducir disponibilidad de un único dato o de cero iteraciones |
| DA-084 / CU-085 §3, calendario | Consulta temporal con alcance, precisión y límites; vacío no acredita disponibilidad | La visión de calendario aporta hechos; no sustituye la determinación de disponibilidad |

Contraste documental acotado de fuentes canónicas anteriores; no nueva inspección visual/XMI de esos diagramas ni revisión integral de toda la familia. Los precedentes orientan representación, sin modificar su comportamiento o estado. Los últimos registros de Buque/Vehiculo/Remolque no se usan como molde de alta/confirmación para esta consulta.

**DA justificado:** aplicabilidad por aspecto, repetición con fundamento, cobertura conjunta, causa suficiente de indisponibilidad frente a disponibilidad del intervalo completo, límites y revalidación. No exige Fork/Join: las aportaciones son comprobaciones secuenciales, no concurrencia confirmada.

**DS complementario justificado conforme a DS-000 §§5/6.1:** aclarará quién aporta contexto/reglas, quién aporta hechos pertinentes y cómo sus respuestas alimentan la valoración conjunta antes de comunicar. Orden significativo: autorización y delimitación; aplicabilidad del aspecto antes de recuperar sus hechos; relación del fundamento por iteración; síntesis fuera del bucle; respuesta y obligaciones de conservación aplicables. DS-009/010 y DS-016 son precedentes de colaboración conceptual, no modelos técnicos a copiar. No se presupone un participante por entidad, un servicio externo ni el mismo número de lifelines/mensajes. El contenido de las conclusiones no exige por sí solo un fragmento distinto para cada resultado. DS-020 desarrolla esa colaboración sobre el recorrido DA comprobado; su contraste material está cerrado (§26.368) y la revisión formal de la unidad completada (§26.369).

**Vista CU:** futura vista temática útil, sin UCD individual obligatorio o include/extend por compartir condiciones o aparecer antes de asignación.

[DA-090](../../07-diseno/DA-diagramas-actividad/03-planificacion-y-recursos/DA-090-Determinar-la-disponibilidad-de-un-Recurso.md) · Guía CU (referencia de trabajo: `../../implementacion/visual-paradigm/diagramas-casos-uso/CU-091-Implementacion-Visual-Paradigm.md`).

## 19. Criterios de aceptación

1. Facultad específica e identidad única de recurso, sin autorización universal.
2. Alcance temporal interpretable y compromiso completo cuando corresponda, sin tiempos ficticios.
3. Aplicabilidad antes de recuperar hechos de cada aspecto.
4. Previsión, ocupación, disponibilidad, adecuación y compatibilidad diferenciadas.
5. Fundamento y límites por aspecto antes de síntesis conjunta.
6. Causa negativa suficiente distinta de cobertura positiva completa.
7. Intervalo parcialmente afectado no comunicado como disponible íntegramente.
8. Fuentes desconocidas, recuperación fallida o cero iteraciones no prueban disponibilidad.
9. Sin reserva/asignación, garantía futura, mutación de hechos o habilitación de uso.
10. Contraste de precedentes y evaluación DS documentados; cierres materiales DA/DS y revisión formal/global completados (§26.369), primera consolidación completada (§26.370).

## 20. Cuestiones abiertas y estado funcional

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


## 21. Incorporación del diagrama de secuencia

**Inicio 2026-10-25 (§26.366):** DS-020 — Determinar la disponibilidad de un Recurso y su guía **0.1 — En elaboración**, sobre CU-091 y el recorrido DA-090 materialmente cerrado. Cinco participantes, 37 mensajes: 18 síncronos —incluidos dos self-messages— y 19 replies; seis combined fragments —cinco alt y un loop— y 12 operandos/guardas. Autorización y precisión del Gestor antes de delimitar contexto; aplicabilidad antes de hechos, fundamento por aspecto y síntesis fuera del loop. Revalidación y conservación exigible antes de respuesta; cuatro replies terminales alternativos a una única solicitud inicial. Construcción/contraste y revisión formal/global de la unidad pendientes. DA conserva 38 nodos, 47 flujos y 19 guardas sin cambios; futura vista CU independiente.

[DS-020](../../07-diseno/DS-diagramas-secuencia/DS-020-Determinar-la-disponibilidad-de-un-Recurso.md) · Guía DS (referencia de trabajo: `../../implementacion/visual-paradigm/diagramas-secuencia/DS-020-Implementacion-Visual-Paradigm.md`).

| Recorrido fuente | Colaboración de DS-020 |
| --- | --- |
| CU-091 §§4–7; DA-090 N02–N07 | Solicitar disponibilidad; comprobar autorización; solicitar/aportar precisión; delimitar recurso/periodo y devolver contexto |
| DA-090 N08–N13 | Identificar aspectos y fuentes; devolver cobertura; determinar aplicabilidad de cada aspecto |
| DA-090 N14–N20 | Obtener hechos sólo si aplicable; valorar afectación o delimitar incertidumbre; no aplicable/indeterminada con fundamento |
| DA-090 N21 → N10 | Relacionar aspecto, hechos y límites y confirmar fundamento dentro del loop antes de repetir |
| DA-090 N22–N28 | Sintetizar disponibilidad y cobertura y devolver determinación fuera del loop; distingue causa suficiente, cobertura positiva completa o limitación sin alt artificial por contenido |
| DA-090 N29–N34 | Revalidar respuesta; atender conservación y responder con resultado y límites. Un único intercambio conserva tanto N33 como N34 según contenido |
| DA-090 N35–N37 | Atender motivo y trazabilidad permitidos y responder al impedimento de autorización, contexto o respuesta sobrevenida |

No transformación uno a uno de nodos en mensajes. Una causa suficiente permitida puede sostener indisponibilidad aunque otros aspectos sigan limitados; disponibilidad positiva requiere cobertura suficiente en todo el alcance. Una afectación parcial no acredita disponibilidad íntegra. Cero iteraciones, ausencia de coincidencias o recuperación fallida no dan respuesta favorable por defecto. No se cambian recursos, reservas, asignaciones, Fechas, eventos o traslados; las condiciones de futura asignación se comprobarán de nuevo.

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

## 22. Revisión formal y global

| Criterios | Dictamen | Evidencia |
| --- | --- | --- |
| 1–6 | Conforme | CU §§1–4: objetivo temporal autónomo para un recurso identificado; Gestor con facultad específica. Recurso contextual y fuentes no son Actores; Usuario, función y autorización diferenciados. |
| 7–10 | Conforme | CU §§3/17 delimita consulta sin asignar CU-011, planificar CU-010, gestionar traslado CU-012 o sustituir calendario CU-085. Sin búsqueda/optimización universal o macrogestión. |
| 11–17 | Conforme | CU §§5–10: solicitud, identidad/contexto iniciales y fuentes responsables sin disponibilidad o información completa previas. Seis alternativas y cinco excepciones; conclusión temporal, límites e impedimento diferenciados. |
| 18–21 | Conforme | RN-REC-014/RF-REC-011 nucleares; fuentes REC/CAL/SEG/AUD/CFG y DOM-003 §§9.1–9.2. PRC-011 contextual sin nuevo PRC; no superclase Recurso o estado Boolean universal. |
| 22–25 | Conforme | CU §§14–15: histórico independiente de Auditoria; consulta de ésta sólo administrativa. Causas y límites permitidos; emisión no acredita recepción. Fuentes referenciadas sin duplicación íntegra. |
| 26 | Conforme | CU §17 distingue fronteras funcionales y relaciones UML: disponibilidad no ejecuta asignación/reserva ni impone include/extend. |
| 27–28 | No aplicable | Sin relaciones include/extend confirmadas; secuencia temporal y hechos compartidos no las justifican. |
| 29–34 | Conforme | Sin enlaces ornamentales o implementación. Antecedente H2-REC-004 contrastado en selección §26.362; precedentes antiguos DA/DS revisados en §26.363 sin importar modelos, campos o métodos. |
| 35–39 | Conforme | CU §18 y §21: futura vista temática útil; DA por aspectos y síntesis; DS por colaboración y orden. Sin transformación uno a uno o diagramas por correspondencia numérica. |
| 40–42 | Conforme en alcance documental | Actor canónico, Use Case y Association con Documentation y extremos cotejados con guía CU. Gestor de DS vinculado al Actor de origen canónico en XMI. Futura vista CU pendiente sin atribuirle construcción por existir DA/DS. |
| 43 | No aplicable | Objetivo nuevo antes de primera consolidación; no se altera el comportamiento de otros CU consolidados o sus diagramas. |
| 44–48 | Conforme | Índices, identificadores, rutas y términos coordinados. 0.1 En revisión previo a primera consolidación; pendientes históricos distinguidos del estado vigente y no esenciales abiertos en este alcance. |

**Balance:** 45 conformes y tres no aplicables de 48.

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
