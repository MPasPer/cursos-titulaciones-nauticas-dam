# DA-096 — Consultar el historial académico de un Alumno

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-096 — Consultar el historial académico de un Alumno.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-096 — Consultar el historial académico de un Alumno |
| **Identificador** | DA-096 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Ángel Pastora Pereila |
| **Fecha de creación** | 2026-10-27 |
| **Última revisión** | 2026-10-27 |
| **Descripción** | Representa la consulta autorizada del historial académico de un Alumno mediante delimitación de identidad y alcance, recuperación de participaciones y hechos permitidos, interpretación por contexto y procedencia, comprobación de cobertura y comunicación de historial, ausencia fundada o límites, sin nuevas determinaciones, reconocimientos o hechos académicos. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-002 · DOM-003 · RF-000 · PRC-003/005/007 · CU-006/007/008/013/014/015/016/017/018/020/085/086 · DA-014/019 · CU-097 · DA-096 |
| **Dependencias** | RF-ALU-001 · RN-ALU-001/002/003 · DOM-003 §5.4 · RN-SEG-001 · RN-AUD-001/002/003 · fuentes académicas, históricas, temporales y documentales aplicables |
| **Palabras clave** | Alumno, historial académico, AlumnoActa, participaciones, hechos, procedencia, consulta, cobertura, límites |

---

## Índice

- [1. Alcance, particiones y precedentes](#1-alcance-particiones-y-precedentes)
- [2. Nodos y recorrido canónico](#2-nodos-y-recorrido-canónico)
- [3. Resultados y correspondencia](#3-resultados-y-correspondencia)
- [4. Construcción y contraste](#4-construcción-y-contraste)
- [5. Estado y revisión](#5-estado-y-revisión)
- [6. Contraste material](#6-contraste-material)
- [7. Corrección y cierre material](#7-corrección-y-cierre-material)
- [8. Revisión formal y global](#8-revisión-formal-y-global)

---

## 1. Alcance, particiones y precedentes

Nivel funcional o conceptual. Fuente principal [CU-097](../../../05-casos-uso/CU-03-alumnos-instructores/CU-097-Consultar-el-historial-academico-de-un-Alumno.md), §§3/7–10/18–19. RF-ALU-001/RN-ALU-001/002/003 directos, DOM-003 §5.4 y fuentes académicas/históricas pertinentes. Selección §26.403 y desarrollo §26.404.

Una solicitud sobre un Alumno inequívocamente identificado, finalidad y alcance interpretables. Reconstruye y presenta trayectoria mediante participaciones AlumnoActa y hechos académicos relacionados, sin crear una clase HistorialAcademico/Expediente, ficha global materializada o un Alumno por Acta. Persona conserva identidad común; Alumno identidad y trayectoria; cada AlumnoActa su participación. No se constituye Alumno o participación para poder consultar ni se exige participación universal desde toda posible alta académica futura.

El alcance puede comprender conjunto de participaciones o detalle ya identificado de una participación, hecho o relación de procedencia del historial. No obliga a buscar primero, consultar todas las Actas, abrir pantallas sucesivas, paginar o navegar mediante un bucle. Criterios de contexto, periodo o naturaleza de hecho se utilizan cuando aporten sentido; no todos son obligatorios ni fijan interfaz o campos técnicos.

Son posibles contenidos, cuando existan y sean pertinentes/permitidos: Acta/Titulo y participación, incorporación, traslado/cambio de titulación, formación, práctica, participación en convocatoria, Resultados y revisiones, antecedentes, acreditaciones, reconocimientos y efectos, Fechas y determinaciones académicas ya conservadas. No lista cerrada o existencia obligatoria de cada categoría. Un antecedente externo existente puede conservar contexto de origen propio sin fabricar AlumnoActa; su declaración/evidencia/acreditación y efecto en destinos se muestran diferenciados. No incorporar evidencia nueva por consultarlo.

La interpretación recorre contextos académicos pertinentes, como una participación y sus hechos o un contexto de procedencia conservado. No son nuevas clases ni condiciones de cumplimiento de CU-020. Cada hecho mantiene sujeto, participación y actividad/convocatoria/nivel, fuente, alcance y relaciones necesarias. Actas de distintos Títulos o Empresas no se fusionan en una situación global. Sólo se muestran relaciones/cadenas existentes y permitidas; ausencia de vínculo o procedencia desconocida no se suple por semejanza de nombre, Tipo o fecha.

Conservar origen/destino del traslado o reconocimiento cuando procedan, Fechas funcionales con significado y precisión, revisión/resultado afectado y condiciones históricas. Un antecedente referenciado en varios destinos no se cuenta como varias realizaciones distintas. Una revisión conserva secuencia y resultado al que afecta, sin presentar el resultado anterior y revisado como dos resultados vigentes equivalentes ni ocultar su evolución. Precisión temporal insuficiente permite orden parcial o límite explícito; no se inventan fechas u orden total y las marcas técnicas no sustituyen Fechas funcionales. Configuracion, plantilla, Normativa o condiciones actuales no reinterpretan retrospectivamente los hechos.

Información declarada, evidencia, acreditación, reconocimiento, cumplimiento, participación y Resultado conservan significado. Puede mostrarse un pendiente, una limitación o una revisión tal como conste, cuando sea pertinente/permitido, sin validarlo de nuevo o convertirlo en fracaso académico. Inscripción no demuestra presentación; participación o realización no supone superación; resultado favorable no demuestra obtención del Titulo. Una determinación ya conservada se limita a su AlumnoActa, fundamento, tiempo y carácter histórico; no se ejecuta CU-020 para actualizarla por mostrarla. Consultar un antecedente no reconoce su efecto en otro destino: CU-015 mantiene esa decisión.

Autorización específica antes de recuperar contenido protegido, con controles sobre Alumno, ámbito, participaciones, hechos, detalle y relaciones. Identificar un Alumno o una coincidencia no concede acceso a otras Empresas, contenido o documentos. No revelar existencia, identificadores, recuentos, exclusiones o causas protegidas. Un alcance solicitado inadmisible no se sustituye silenciosamente por parte visible presentada como completa; se delimita consulta admisible o impedimento según reglas, sin imponer otra pregunta al Gestor. Autoservicio de Alumno no se activa por tener Usuario; variantes futuras requerirán justificación propia.

La cobertura y coherencia se comprueban para la respuesta solicitada. Historial/detalle recuperado conserva contextos y fundamento; ausencia fundada sólo significa sin coincidencias en ese alcance; recuperación parcial, información inaccesible, fallo, referencias no reconstruibles, incoherencia o cobertura desconocida se comunican como límites permitidos. Una parte recuperada no se pierde por existir otras lagunas, pero tampoco se presenta como trayectoria universal completa. Un vacío no demuestra que la Persona nunca haya estudiado, no tenga títulos externos o carezca de datos fuera de alcance. Las lagunas no equivalen a incumplimiento académico. Identidad o contexto esenciales no interpretables y acceso insuficiente producen impedimento, no historial vacío.

Revalidar identidad/alcance, fundamento y autorización de respuesta antes de comunicar, sin garantía de actualidad para nuevas actuaciones. Atender conservación realmente exigible, sin instantánea o registro nuevo por consulta/contexto. Sus límites no alteran los hechos recuperados. Emisión no acredita recepción y consulta no expide certificado oficial.

Fuera alta/modificación de Persona/Alumno, incorporación/traslado/cambio de titulación, aportación o acreditación de evidencia, reconocimiento nuevo, determinación nueva de situación académica, realización/participación, registro o revisión de resultados, cierre de Acta, expedición de Titulo, informe o exportación automáticos, datos de acceso/seguridad o detalle económico general. La economía conserva objetivo y permisos propios; Auditoria no es el historial académico y sólo puede consultarla Administrador del Sistema. Histórico funcional independiente de Auditoria. Documento externo con enlace estable conserva §26.322. Sin nuevas tablas, clases, atributos, catálogos o implementación.

| Precedente contrastado en §26.403 | Patrón o frontera | Aplicación |
| --- | --- | --- |
| CU-020 §§2–7 / DA-019 §§1–3 | Comprobación de condiciones y nueva síntesis de un AlumnoActa | Consultar trayectoria no recalcula situación global o de cada participación |
| CU-015 §§1–6 / DA-014 §§1–2/4 | Antecedente, evidencia, reconocimiento y efecto distintos | Mostrar relaciones existentes sin transferir efecto o conceder reconocimiento |
| CU-008 / RF-ALU-007 / DOM-003 §5.4 | Identidad de Alumno distinta de participación | No crear identidad por consulta o Acta; alta previa futura mantiene su candidato |
| CU-085 §3 / CU-086 §3 | Consulta con criterios/detalle, ausencia fundada y límites | Reutilizar principios de cobertura/acceso sin copiar Actor Usuario o estructura |

Inventario-Fuentes-Historicas H2-ALU-001 conserva contexto del expediente individual; fuentes actuales permiten reconstruir trayectoria desde participaciones. No importar codigo_expediente, importe_pagado, resultado_final_id o una ficha económica/académica global. Contraste documental acotado de diagramas antiguos y consultas recientes, sin nueva inspección visual/XMI de anteriores. DA-019 no obliga a copiar su bucle de condiciones o cantidades.

**Documentation exacta del diagrama:**

> Representa la consulta autorizada del historial académico de un Alumno mediante delimitación de identidad y alcance, recuperación de participaciones y hechos permitidos, interpretación por contexto y procedencia, comprobación de cobertura y comunicación de historial, ausencia fundada o límites, sin nuevas determinaciones, reconocimientos o hechos académicos.

**Partición Gestor — Documentation exacta:**

> Representa al Gestor que solicita el historial académico y precisa Alumno, finalidad, criterios o detalle y alcance, sin conceder acceso universal o modificar hechos académicos.

**Partición Sistema — Documentation exacta:**

> Representa autorización, delimitación y recuperación permitida, interpretación contextual y de procedencia, cobertura, revalidación y conservación exigible de consulta, sin recalcular situaciones, reconocer antecedentes o consultar Auditoria.

## 2. Nodos y recorrido canónico

34 nodos, dos particiones, 41 flujos, ocho decisiones, cuatro Merge y 16 guardas. Referencias auxiliares fuera de Name y Documentation; nombres humanos como referencia operativa.

| Referencia | Partición y tipo | Nombre visible | Documentation exacta | Salidas |
| --- | --- | --- | --- | --- |
| N01 | Gestor · Initial Node | Inicio | Inicia solicitud de consultar historial académico de un Alumno sin crear participación, reconocer antecedentes o recalcular situación académica. | N02 — Solicitar consulta del historial académico |
| N02 | Gestor · Action | Solicitar consulta del historial académico | Solicita trayectoria académica de un Alumno o detalle identificado de su historial para finalidad y alcance iniciales, sin modificación de hechos o certificado oficial. | N03 — Determinar contexto y autorización |
| N03 | Sistema · Action | Determinar contexto y autorización | Determina contexto de gestión y facultad específica sobre consulta y referencias antes de recuperar contenido académico protegido; identidad, propiedad o función no conceden acceso universal. | N04 — ¿Está autorizada la consulta solicitada? |
| N04 | Sistema · Decision Node | ¿Está autorizada la consulta solicitada? | Distingue facultad suficiente de denegación, sin revelar existencia o hechos protegidos ni tratar acceso insuficiente como historial vacío. | [sí] N05 — Precisar Alumno y alcance de consulta; [no] N31 — Reunir impedimentos de consulta |
| N05 | Gestor · Action | Precisar Alumno y alcance de consulta | Precisa Alumno, finalidad, criterios o detalle identificado y alcance, sin imponer búsqueda previa, matrícula actual, todas las categorías o navegación de pantalla. | N06 — Resolver identidad y criterios de consulta |
| N06 | Sistema · Action | Resolver identidad y criterios de consulta | Resuelve Alumno inequívoco, finalidad, criterios y admisibilidad del alcance según reglas y facultades. No crea identidad/participación o sustituye silenciosamente el alcance por parte visible presentada como completa. | N07 — ¿Es interpretable y admisible la consulta? |
| N07 | Sistema · Decision Node | ¿Es interpretable y admisible la consulta? | Distingue identidad y alcance esenciales interpretables/admisibles de impedimento. No se inventan Alumno, participación, criterios o pregunta alternativa para continuar. | [sí] N08 — Delimitar contextos y fuentes autorizados; [no] N31 — Reunir impedimentos de consulta |
| N08 | Sistema · Action | Delimitar contextos y fuentes autorizados | Delimita participaciones y contextos de procedencia potenciales, fuentes, detalle y cobertura para el alcance autorizado, sin extender acceso a otras Empresas o relaciones por identificar al Alumno. | N09 — Recuperar participaciones y hechos permitidos |
| N09 | Sistema · Action | Recuperar participaciones y hechos permitidos | Comprueba autorización específica antes de recuperar contenido de cada participación, hecho, detalle o relación y recupera sólo lo permitido. Conserva límites de cobertura/fallo sin revelar existencia, recuentos o causas protegidas; sin coincidencias no se presume ausencia universal. | N10 — Reunir entrada al siguiente contexto |
| N10 | Sistema · Merge Node | Reunir entrada al siguiente contexto | Reúne entrada inicial y continuación tras relacionar contexto/fundamento para interpretar otro contexto académico pertinente, sin sincronizar ramas concurrentes. | N11 — ¿Quedan contextos académicos por interpretar? |
| N11 | Sistema · Decision Node | ¿Quedan contextos académicos por interpretar? | Distingue contexto pertinente recuperado pendiente de interpretación del paso a comprobación global; cero iteraciones no demuestra ausencia si recuperación o cobertura son insuficientes. | [sí] N12 — Interpretar contexto, hechos y procedencia; [no] N18 — Comprobar cobertura y coherencia del historial |
| N12 | Sistema · Action | Interpretar contexto, hechos y procedencia | Interpreta participación o contexto de origen conservado, hechos, relaciones, Fechas y precisión, niveles, revisiones/resultado afectado y declaraciones/acreditaciones. No inventa vínculos u orden total, duplica realizaciones por varios destinos, aplica reglas actuales al pasado o recalcula decisiones académicas. | N13 — ¿Es suficientemente interpretable el contexto? |
| N13 | Sistema · Decision Node | ¿Es suficientemente interpretable el contexto? | Distingue información contextual/procedencia coherentes para responder de lagunas o contradicciones que deben conservarse como límites, sin declarar por ellas incumplimiento o fracaso académico. | [sí] N14 — Preparar información académica contextual; [no] N15 — Delimitar información y límites del contexto |
| N14 | Sistema · Action | Preparar información académica contextual | Prepara hechos permitidos con participación/origen, actividad/convocatoria/nivel, Fechas y relaciones existentes. Distingue declaración, acreditación, reconocimiento/efecto y determinación histórica sin producirlos de nuevo o transferirlos a otros destinos. | N16 — Reunir interpretación del contexto |
| N15 | Sistema · Action | Delimitar información y límites del contexto | Delimita parte interpretable y lagunas de hechos, fuente, procedencia, Fechas o relaciones permitidas; no oculta contexto relevante, revela contenido protegido o fabrica cumplimiento, fracaso o historial completo. | N16 — Reunir interpretación del contexto |
| N16 | Sistema · Merge Node | Reunir interpretación del contexto | Reúne información contextual preparada o interpretación limitada con sus fundamentos propios, sin sincronizar alternativas o equiparar información limitada con ausencia. | N17 — Relacionar contexto y fundamento permitido |
| N17 | Sistema · Action | Relacionar contexto y fundamento permitido | Relaciona contexto, hechos/procedencia, precisión temporal y límites permitidos antes de continuar, sin registro persistente por iteración, nueva acreditación, reconocimiento o determinación académica. | N10 — Reunir entrada al siguiente contexto |
| N18 | Sistema · Action | Comprobar cobertura y coherencia del historial | Comprueba cobertura de participaciones/contextos/fuentes y coherencia de respuesta para la pregunta, fuera del bucle. Mantiene límites, duplicidades de referencia y secuencia histórica sin confundir una parte accesible con trayectoria universal completa. | N19 — ¿Puede fundamentarse la respuesta en el alcance? |
| N19 | Sistema · Decision Node | ¿Puede fundamentarse la respuesta en el alcance? | Distingue cobertura/interpretación suficientes para responder en el alcance de recuperación parcial, fallo, contradicción o conjunto desconocido. No exige trayectoria universal, pero una laguna relevante del alcance solicitado conserva respuesta limitada. | [sí] N20 — ¿Hay coincidencias en el alcance consultado?; [no] N23 — Delimitar historial conocido y límites |
| N20 | Sistema · Decision Node | ¿Hay coincidencias en el alcance consultado? | Con respuesta suficientemente fundada distingue historial/detalle recuperado de ausencia de coincidencias sólo en ese alcance. No determina si la Persona nunca estudió o carece de titulaciones externas. | [sí] N21 — Preparar historial o detalle recuperado; [no] N22 — Preparar respuesta sin coincidencias |
| N21 | Sistema · Action | Preparar historial o detalle recuperado | Prepara información académica permitida y fundada con cada contexto, procedencia, Fechas y alcance; una determinación conservada mantiene participación, tiempo y carácter histórico sin recalcular CU-020. | N24 — Reunir respuesta del historial y límites |
| N22 | Sistema · Action | Preparar respuesta sin coincidencias | Prepara ausencia suficientemente fundada dentro del alcance consultado, sin negar estudios, títulos o información externa/fuera de autorización y sin revelar datos protegidos. | N24 — Reunir respuesta del historial y límites |
| N23 | Sistema · Action | Delimitar historial conocido y límites | Delimita participaciones/hechos conocidos y lagunas permitidas cuando no se puede fundar respuesta completa al alcance; no pierde información válida ni presenta error o parcialidad como vacío o fracaso académico. | N24 — Reunir respuesta del historial y límites |
| N24 | Sistema · Merge Node | Reunir respuesta del historial y límites | Reúne historial/detalle, ausencia fundada o información limitada con fundamentos propios antes de revalidar, sin sincronizar alternativas. | N25 — Revalidar alcance y autorización de respuesta |
| N25 | Sistema · Action | Revalidar alcance y autorización de respuesta | Revalida Alumno, pregunta/alcance, fundamento y autorización de contenido, detalle y relaciones antes de comunicar. No garantiza actualidad de hechos históricos para nuevas actuaciones o reintento automático. | N26 — ¿Puede comunicarse una respuesta vigente y autorizada? |
| N26 | Sistema · Decision Node | ¿Puede comunicarse una respuesta vigente y autorizada? | Comprueba respuesta fundada y permitida; cambio esencial o restricción impide presentarla como actual/autorizada, sin convertirlo en historial vacío o modificar hechos académicos. | [sí] N27 — Conservar fundamento y trazabilidad exigibles; [no] N31 — Reunir impedimentos de consulta |
| N27 | Sistema · Action | Conservar fundamento y trazabilidad exigibles | Atiende conservación realmente exigible de consulta, fuentes/contextos, cobertura y límites permitidos. Puede satisfacerse sin registro nuevo y no impone instantánea o Auditoria universal por consulta. | N28 — ¿Está satisfecha la conservación exigible? |
| N28 | Sistema · Decision Node | ¿Está satisfecha la conservación exigible? | Distingue conservación satisfecha de parcialidad, fallo o indeterminación, sin cambiar los hechos académicos recuperados o imponer registro no obligatorio. | [sí] N29 — Comunicar historial, alcance y límites; [no] N30 — Comunicar historial y límites de conservación |
| N29 | Sistema · Action | Comunicar historial, alcance y límites | Comunica historial/detalle, ausencia fundada o información limitada con contexto, procedencia, Fechas y límites permitidos, sin certificado oficial, reconocimiento, nueva determinación o recepción acreditada. | N34 — Fin |
| N30 | Sistema · Action | Comunicar historial y límites de conservación | Comunica información conocida y límites de conservación exigible no satisfecha o indeterminada, sin cierre íntegro ficticio ni alteración del historial material. | N34 — Fin |
| N31 | Sistema · Merge Node | Reunir impedimentos de consulta | Reúne facultad insuficiente, identidad/alcance esenciales no interpretables o inadmisibles y respuesta sin vigencia/autorización suficientes; no los convierte en ausencia de historial. | N32 — Conservar motivo permitido del impedimento |
| N32 | Sistema · Action | Conservar motivo permitido del impedimento | Atiende motivo y trazabilidad exigibles y permitidos del impedimento, con límites conocidos, sin revelar existencia o contenido protegido o exigir registro universal de Auditoria. | N33 — Comunicar consulta impedida |
| N33 | Sistema · Action | Comunicar consulta impedida | Comunica impedimento y límites permitidos sin inventar Alumno, participación, historial vacío o conclusión académica; incluye límites de conservación conocidos sin cierre íntegro ficticio. | N34 — Fin |
| N34 | Sistema · Activity Final Node | Fin | Finaliza con historial/detalle, ausencia fundada, información limitada, límites de conservación o impedimento comunicados para el alcance permitido, sin modificar fuentes o producir nuevas decisiones académicas. | Sin salida |


| Origen | Destino | Guarda |
| --- | --- | --- |
| N01 — Inicio | N02 — Solicitar consulta del historial académico | Sin guarda |
| N02 — Solicitar consulta del historial académico | N03 — Determinar contexto y autorización | Sin guarda |
| N03 — Determinar contexto y autorización | N04 — ¿Está autorizada la consulta solicitada? | Sin guarda |
| N04 — ¿Está autorizada la consulta solicitada? | N05 — Precisar Alumno y alcance de consulta | sí |
| N04 — ¿Está autorizada la consulta solicitada? | N31 — Reunir impedimentos de consulta | no |
| N05 — Precisar Alumno y alcance de consulta | N06 — Resolver identidad y criterios de consulta | Sin guarda |
| N06 — Resolver identidad y criterios de consulta | N07 — ¿Es interpretable y admisible la consulta? | Sin guarda |
| N07 — ¿Es interpretable y admisible la consulta? | N08 — Delimitar contextos y fuentes autorizados | sí |
| N07 — ¿Es interpretable y admisible la consulta? | N31 — Reunir impedimentos de consulta | no |
| N08 — Delimitar contextos y fuentes autorizados | N09 — Recuperar participaciones y hechos permitidos | Sin guarda |
| N09 — Recuperar participaciones y hechos permitidos | N10 — Reunir entrada al siguiente contexto | Sin guarda |
| N10 — Reunir entrada al siguiente contexto | N11 — ¿Quedan contextos académicos por interpretar? | Sin guarda |
| N11 — ¿Quedan contextos académicos por interpretar? | N12 — Interpretar contexto, hechos y procedencia | sí |
| N11 — ¿Quedan contextos académicos por interpretar? | N18 — Comprobar cobertura y coherencia del historial | no |
| N12 — Interpretar contexto, hechos y procedencia | N13 — ¿Es suficientemente interpretable el contexto? | Sin guarda |
| N13 — ¿Es suficientemente interpretable el contexto? | N14 — Preparar información académica contextual | sí |
| N13 — ¿Es suficientemente interpretable el contexto? | N15 — Delimitar información y límites del contexto | no |
| N14 — Preparar información académica contextual | N16 — Reunir interpretación del contexto | Sin guarda |
| N15 — Delimitar información y límites del contexto | N16 — Reunir interpretación del contexto | Sin guarda |
| N16 — Reunir interpretación del contexto | N17 — Relacionar contexto y fundamento permitido | Sin guarda |
| N17 — Relacionar contexto y fundamento permitido | N10 — Reunir entrada al siguiente contexto | Sin guarda |
| N18 — Comprobar cobertura y coherencia del historial | N19 — ¿Puede fundamentarse la respuesta en el alcance? | Sin guarda |
| N19 — ¿Puede fundamentarse la respuesta en el alcance? | N20 — ¿Hay coincidencias en el alcance consultado? | sí |
| N19 — ¿Puede fundamentarse la respuesta en el alcance? | N23 — Delimitar historial conocido y límites | no |
| N20 — ¿Hay coincidencias en el alcance consultado? | N21 — Preparar historial o detalle recuperado | sí |
| N20 — ¿Hay coincidencias en el alcance consultado? | N22 — Preparar respuesta sin coincidencias | no |
| N21 — Preparar historial o detalle recuperado | N24 — Reunir respuesta del historial y límites | Sin guarda |
| N22 — Preparar respuesta sin coincidencias | N24 — Reunir respuesta del historial y límites | Sin guarda |
| N23 — Delimitar historial conocido y límites | N24 — Reunir respuesta del historial y límites | Sin guarda |
| N24 — Reunir respuesta del historial y límites | N25 — Revalidar alcance y autorización de respuesta | Sin guarda |
| N25 — Revalidar alcance y autorización de respuesta | N26 — ¿Puede comunicarse una respuesta vigente y autorizada? | Sin guarda |
| N26 — ¿Puede comunicarse una respuesta vigente y autorizada? | N27 — Conservar fundamento y trazabilidad exigibles | sí |
| N26 — ¿Puede comunicarse una respuesta vigente y autorizada? | N31 — Reunir impedimentos de consulta | no |
| N27 — Conservar fundamento y trazabilidad exigibles | N28 — ¿Está satisfecha la conservación exigible? | Sin guarda |
| N28 — ¿Está satisfecha la conservación exigible? | N29 — Comunicar historial, alcance y límites | sí |
| N28 — ¿Está satisfecha la conservación exigible? | N30 — Comunicar historial y límites de conservación | no |
| N29 — Comunicar historial, alcance y límites | N34 — Fin | Sin guarda |
| N30 — Comunicar historial y límites de conservación | N34 — Fin | Sin guarda |
| N31 — Reunir impedimentos de consulta | N32 — Conservar motivo permitido del impedimento | Sin guarda |
| N32 — Conservar motivo permitido del impedimento | N33 — Comunicar consulta impedida | Sin guarda |
| N33 — Comunicar consulta impedida | N34 — Fin | Sin guarda |

## 3. Resultados y correspondencia

Comprobar 34 nodos, dos particiones, 41 flujos, ocho decisiones, cuatro Merge y 16 guardas. Actions con una entrada y una salida; ocho decisiones sí/no. N10 reúne entrada/continuación, N16 interpretación del contexto, N24 respuestas y N31 impedimentos. N17 relaciona fundamento antes de volver a N10; N18 comprueba cobertura fuera del bucle. N19 no conduce a ausencia: sólo con respuesta suficientemente fundada se llega a N20 para distinguir coincidencias/vacío. Recuperación fallida con cero contextos llega a límites, no a ausencia ficticia. Tres comunicaciones llegan a Fin. Sin Fork/Join o reintento; todos los nodos alcanzables y con recorrido hasta Fin.

CU-097 §§8–10/19 diferencia consulta de trayectoria de nueva determinación o reconocimiento. Contextos académicos son unidades de interpretación de hechos existentes, no condiciones de cumplimiento o pantallas. Resultado material de consulta separado de conservación e impedimentos.

**DA justificado:** acceso e interpretabilidad, recuperación permitida, interpretación por contexto/procedencia y tratamiento de lagunas antes de comprobar cobertura global, con historial/detalle, ausencia fundada o información limitada. Bucle de contextos académicos, no de condiciones de cumplimiento; no navegación de pantalla o nuevo estado académico. Revalidación, conservación e impedimentos separados. Sin concurrencia o Fork/Join confirmados.

**DS no adicionalmente justificado conforme a DS-000 §§5/6.1 en el alcance actual:** la consulta utiliza fuentes y hechos existentes y no concreta intercambio temporal entre responsabilidades que añada claridad suficiente frente al CU/DA. Crear una lifeline por participación, práctica, examen o reconocimiento, repetir Actions como mensajes o copiar DS de síntesis no justifica colaboración propia. DA-014/019 y consultas precedentes aportan fronteras sin imponer un DS. La ausencia de sistema externo no es motivo del rechazo; reevaluar ante colaboración temporal concreta confirmada, sin inventarla o reservar número.

**Vista CU:** futura vista temática útil de objetivos académicos e historial, reutilizando Actor Gestor y Use Case sin UCD individual obligatorio. Datos compartidos, consulta desde otro contexto o relación con reconocimiento no establecen include/extend automáticamente.

## 4. Construcción y contraste

Guía DA-096 (referencia de trabajo: `../../../implementacion/visual-paradigm/diagramas-actividad/DA-096-Implementacion-Visual-Paradigm.md`) con Documentation adyacente y flujos al existir extremos.

| Documento | Ruta relativa al repositorio |
| --- | --- |
| Fuente CU | `documentacion/05-casos-uso/CU-03-alumnos-instructores/CU-097-Consultar-el-historial-academico-de-un-Alumno.md` |
| Fuente DA | `documentacion/07-diseno/DA-diagramas-actividad/02-gestion-academica/DA-096-Consultar-el-historial-academico-de-un-Alumno.md` |
| Guía CU | `documentacion/implementacion/visual-paradigm/diagramas-casos-uso/CU-097-Implementacion-Visual-Paradigm.md` |
| Guía DA | `documentacion/implementacion/visual-paradigm/diagramas-actividad/DA-096-Implementacion-Visual-Paradigm.md` |


Contraste visual: autorización/admisibilidad antes de recuperación, bucle por contexto, fundamento antes de repetir y cobertura fuera, suficiencia antes de distinguir coincidencias/vacío, límites e impedimentos y tres comunicaciones terminales. XMI: nombres/tipos, particiones, Documentation del diagrama/particiones/34 nodos, 41 flujos y 16 guardas. Fin documentado y comprobable en XMI sin exigir mostrar su Documentation en imagen.

## 5. Estado y revisión

**1.0 — Consolidado.** Primera consolidación de CU-097/DA-096 y guía DA (§26.408), tras fase 0.1 En revisión guardada (§26.407), contraste material cerrado (§26.406) y comprobación global final. Sin pendientes esenciales conocidos del alcance consolidado; futura vista CU independiente. Sin DS adicional justificado en el alcance actual.

Modelo DA-096 aportado y contraste material cerrado (§26.406); revisión formal/global completada (§26.407), comprobación final y primera consolidación realizadas (§26.408). Sin cambios de consolidados; DC-031 pausado.

## 6. Contraste material

**Contraste material 2026-10-27 (§26.405):** imagen **DA-096 — Consultar el historial académico de un Alumno.jpg** y **fav(9).xmi** comprobados frente a fuente y guía. Estructura conforme: **34 nodos, dos particiones, 41 flujos, ocho decisiones, cuatro Merge y 16 guardas**. Nombres, tipos/marcadores, pertenencias, Documentation del diagrama, particiones y 33 nodos coinciden. Fin tiene Documentation conforme comprobada en XMI, sin exigir su exposición en imagen.

**Única diferencia pendiente:** en **Preparar historial o detalle recuperado** (referencia auxiliar N21), la Documentation del modelo termina con `CU-020.da igua`; sobra `da igua` después del punto final. Sustituir únicamente su Documentation por este texto exacto:

> Prepara información académica permitida y fundada con cada contexto, procedencia, Fechas y alcance; una determinación conservada mantiene participación, tiempo y carácter histórico sin recalcular CU-020.

No cambiar Name, partición, flujos, guardas o la Documentation canónica de fuente y guía. No se han modificado los archivos aportados. Tras corregir, aportar XMI actualizado para confirmar la Documentation y cerrar el contraste material. No es necesaria otra imagen si el dibujo permanece sin cambios.

Revisión visual: bucle por contextos académicos, fundamento antes de volver y cobertura fuera del bucle; suficiencia previa a distinguir coincidencias/vacío; información limitada en rama propia; tres respuestas reunidas antes de revalidación. Impedimentos laterales y conservación diferenciada, tres comunicaciones a Fin y cruces diferenciados. Extremos gráficos coinciden con extremos semánticos; Actions con una entrada/salida, ocho decisiones binarias y cuatro Merge; todos los nodos alcanzables y con recorrido hasta Fin. Sin Fork/Join o reintento automático.

CU-097, DA-096 y ambas guías mantienen **0.1 — En elaboración**. Cierre material pendiente sólo de la Documentation indicada; revisión formal/global y fase En revisión guardada anteriores a primera consolidación pendientes. Sin DS adicional justificado en el alcance actual; futura vista CU independiente.

Evidencia: imagen libfile_3563ab88f53481918b0032b6047ed7db; XMI libfile_6483ba801f408191afb697c8fabdc7b4, SHA-256 52bd8489e7c45630e2016296f961dd42cdce1fc8e142d40624999d92875526bb. Los nombres identifican esta aportación concreta; sus sufijos automáticos no son incidencias documentales.

## 7. Corrección y cierre material

**Corrección confirmada y cierre material 2026-10-27 (§26.406):** **fav(10).xmi** confirma eliminada la adición `da igua` de la Documentation de **Preparar historial o detalle recuperado** (referencia auxiliar N21). Coincide exactamente con fuente y guía; queda resuelta la única diferencia registrada en §26.405.

Conformes **34 nodos, dos particiones, 41 flujos, ocho decisiones, cuatro Merge y 16 guardas**. Nombres, tipos/marcadores, pertenencias, Documentation del diagrama, ambas particiones y todos los nodos —incluido Fin—, guardas y extremos semánticos/gráficos coinciden con fuente y guía. Representación de todos los elementos gráficos idéntica entre fav(9).xmi y fav(10).xmi: se conserva la revisión visual de la imagen aportada en §26.405, sin requerir otra imagen para esta corrección documental. Sin diferencias materiales ni ajustes pendientes en Visual Paradigm.

Se mantiene el bucle por contextos académicos con fundamento antes de continuar; cobertura y coherencia fuera del bucle, suficiencia antes de distinguir coincidencias/ausencia fundada, información limitada diferenciada. Tres respuestas se reúnen antes de revalidación; impedimentos y conservación separados, tres comunicaciones hasta Fin. Actions con una entrada/salida, decisiones binarias, Merge sin sincronización, todos los nodos alcanzables y con recorrido hasta Fin. Sin Fork/Join o reintento automático. Fin documentado en XMI sin exigir mostrar Documentation en imagen.

CU-097, DA-096 y ambas guías mantienen **0.1 — En elaboración**. Siguiente fase: revisión formal/global completa y fase En revisión guardada antes de primera consolidación. Sin DS adicional justificado en el alcance actual; futura vista CU independiente. Sin cambios del comportamiento o Documentation canónica; los archivos aportados permanecen sin modificar.

Evidencia de cierre: XMI libfile_bbbd8178597881919e82958766485c7d, SHA-256 7c77accd2e5a23106302ff8ec680046c901a89dea892a1b8ccf3a327fd2113a6. Revisión visual conservada de imagen libfile_3563ab88f53481918b0032b6047ed7db (§26.405). fav(10).xmi identifica esta aportación concreta.

## 8. Revisión formal y global

| Criterios | Dictamen | Evidencia |
| --- | --- | --- |
| 1–6 | Conforme | CU-097 principal, fuentes directas/contextuales identificadas, nivel funcional/conceptual. DA-014/019 y consultas anteriores como contraste acotado sin copiar comportamiento o cantidades. |
| 7–10 | Conforme | 34 nodos con significado funcional; Documentation exacta junto a cada paso, coincidente con fuente y cierre material §26.406. |
| 11–16 | Conforme | Ocho decisiones binarias, 16 guardas sí/no y cuatro Merge; referencias auxiliares fuera de Name. Interpretabilidad, cobertura y coincidencias diferenciadas; alternativas representadas. |
| 17 | No aplicable | No existe concurrencia real que requiera Fork/Join. |
| 18–24 | Conforme | Merge reúne alternativas, no sincroniza; Gestor/Sistema aclaran responsabilidad sin clases nuevas. Contenido protegido controlado antes de recuperar y respuesta revalidada. Impedimentos significativos con recorrido propio. |
| 25–26 | No aplicable | Sin cancelación voluntaria o interrupción UML específica en el alcance; no se importan desde mantenimientos. |
| 27–31 | Conforme | N19 separa suficiencia antes de N20 coincidencias; recuperación fallida con cero contextos produce límites. Conservación no cambia hechos recuperados, consulta no crea decisiones académicas ni mecanismos técnicos. |
| 32–34 | Conforme | Trazabilidad a CU/RF/RN/DOM y 34 pasos con cuatro comprobaciones amplias; 41 flujos creados sólo al existir ambos extremos, Documentation adyacente. |
| 35 | Conforme | Imagen revisada §26.405: bucle por contextos, fundamento antes de repetir, cobertura fuera, respuestas reunidas, impedimentos laterales y tres comunicaciones a Fin; cruces diferenciados. |
| 36 | No aplicable | Sin notas UML específicas; no se usan como sustituto del comportamiento. |
| 37–40 | Conforme | fav(10).xmi cierra §26.406: Documentation N21 corregida y completa incluido Fin, nombres/tipos/marcadores/pertenencias, flujos/guardas/extremos conformes. Gráfica idéntica a imagen revisada; comprobaciones complementarias. |
| 41–43 | Conforme | DA aclara contextos y cobertura sin recalcular situación; nombre/ruta estables e inventario fiel al estado. |

**Balance:** 39 conformes y cuatro no aplicables de 43.

**Veinte comprobaciones funcionales de CU-097 §19: conformes en CU/DA y guía.**

1. Gestor con facultad específica sobre Alumno, ámbito, participaciones, hechos, detalle y respuesta antes de recuperar información protegida.
2. Alumno, finalidad, criterios y alcance esenciales interpretables sin crear identidad o participación para consultar.
3. Persona, Alumno y AlumnoActa mantienen identidad y responsabilidad; varias participaciones no crean varios alumnos.
4. Consulta de conjunto o detalle identificado sin búsqueda previa, navegación o pantalla obligatorias.
5. Cada participación y hecho conserva Acta/Titulo, actividad/convocatoria/nivel y contexto de procedencia pertinentes.
6. Alcance solicitado inadmisible no se sustituye silenciosamente por parte visible presentada como completa.
7. No revelar existencia, identificadores, recuentos, relaciones o causas de exclusión fuera de autorización, incluidas otras Empresas.
8. Fechas funcionales conservan significado/precisión; no orden total ficticio o sustitución por marcas técnicas.
9. Condiciones actuales, plantillas o configuración no reescriben hechos y contextos históricos.
10. Antecedente referido en varios destinos no se duplica como varias realizaciones; revisión y resultado afectado conservan secuencia.
11. Declaración, evidencia, acreditación, reconocimiento, cumplimiento, participación y Resultado se muestran diferenciados, incluidos pendientes/limitaciones existentes.
12. Consultar antecedente no reconoce efecto en otro destino ni genera Reconocimiento/CumplimientoRequisito.
13. Determinación ya conservada mantiene participación, fundamento, tiempo y carácter histórico sin recalcular CU-020 o crear situación global.
14. Historial/detalle recuperado corresponde al alcance y cobertura suficientemente interpretables, sin prometer trayectoria universal completa.
15. Ausencia fundada sólo en alcance consultado; vacío no demuestra inexistencia de estudios o títulos externos.
16. Fallo, parcialidad, incoherencia, inaccesibilidad o cobertura desconocida conserva información limitada; no historial vacío o incumplimiento ficticio.
17. Revalidación de identidad, alcance, fundamento y autorización antes de responder, sin garantía futura o reintento automático.
18. Conservación sólo exigible, sin registro universal; sus límites no alteran hechos académicos recuperados.
19. No crear/corregir hechos, acreditaciones, reconocimientos, resultados o determinaciones; no certificado oficial, informe/exportación o expedición automáticos.
20. Histórico funcional independiente de Auditoria; consulta de ésta sólo Administrador del Sistema y emisión distinta de recepción.

**Escenarios recorridos:** varias Actas/Títulos sin fusión de identidad; detalle directo sin búsqueda; antecedente externo sin AlumnoActa ficticio; mismo antecedente con varios destinos sin duplicar realizaciones; revisión y resultado previo sin dos vigencias equivalentes; fechas parciales sin orden inventado; determinación histórica sin ejecutar CU-020; reconocimiento mostrado sin extender efecto. Cero contextos con recuperación completa permite ausencia sólo tras N18/N19; fallo o cobertura desconocida con cero contextos llega a N23, nunca a ausencia fundada. Parte interpretable con lagunas conserva límites; alcance inadmisible o cambio esencial de autorización conduce a impedimento sin revelar contenido. Conservación parcial se comunica sin cambiar el historial recuperado.

**Fuentes y fronteras revisadas:** RF-ALU-001 exige participaciones independientes y evolución reconstruible; RN-ALU-001/002/003 y DOM-003 §5.4 mantienen Persona/Alumno/AlumnoActa. Consulta como concreción de análisis, sin atribuir al RF un procedimiento detallado ni cerrar gestión integral de Alumno. CU-020 §§2–7 y CU-015 §§1–6 releídos: no nueva determinación individual/global ni reconocimiento por mostrar sus hechos; una determinación conservada sigue histórica y contextual. PRC-003/005/007 y otros productores conservan responsabilidad. Declaración/evidencia/acreditación, reconocimiento/efecto y participación/Resultado diferenciados. Configuracion/Normativa actuales no reescriben hechos históricos, Fechas conservan precisión y no se fabrica orden total. Histórico funcional distinto de Auditoria; su consulta sólo por Administrador del Sistema. Precedentes DA-014/019, CU-008/085/086 e histórico H2-ALU-001 contrastados documentalmente en §26.403/404, sin nueva revisión material integral de anteriores o importación de atributos históricos. Normas CU-000 §25, DA-000 §19, DS-000 §§5/6.1, ARQ-000 §21.18, NOM-001 §14.4 y NOM-004 §§10.3/10.4. Sin nuevas RF/RN/PRC, clases, catálogos o permisos universales.

**Revisión global ARQ-000 §21.18 — 17 aspectos:**

| Aspecto | Dictamen y evidencia |
| --- | --- |
| Propósito | Conforme: Consulta de trayectoria y detalle conservados sin nuevas decisiones académicas. |
| Alcance | Conforme: Alumno y finalidad/alcance interpretables, contenido permitido, cobertura y límites explícitos. |
| Estructura | Conforme: Cabeceras, índices, apartados y separación fuente/guía conformes a NOM-004. |
| Coherencia interna | Conforme: CU §§7–10/19 y recorrido DA consistentes; suficiencia precede a coincidencias, tres respuestas y tres comunicaciones terminales. |
| Coherencia con otros documentos | Conforme: Identidad/participación, reconocimientos, situación académica, economía y Auditoria mantienen responsabilidades propias. |
| Referencias | Conforme: Fuentes nucleares y precedentes identificados; históricos como apoyo y vista CU futura no declarada materializada. |
| Enlaces y rutas relativas | Conforme: Anclas y enlaces locales de cuatro documentos comprobados; CU03/DA02 y guías por tipo existentes. |
| Dependencias | Conforme: No exige matrícula actual, historia completa o hechos favorables; acceso/interpretación/cobertura en flujo. |
| Terminología | Conforme: Persona/Alumno/AlumnoActa, contexto/procedencia, declaración/acreditación/reconocimiento/efecto y vacío/límite diferenciados. |
| Pendientes | Conforme: Sin esenciales conocidos del alcance; futura vista CU y primera consolidación independientes. |
| Ejemplos | Conforme: Detalle directo, múltiples participaciones, revisiones, fechas parciales, recuperación vacía/fallida, restricciones y conservación limitada revisados. |
| Estado | Conforme: CU/DA y guía DA 0.1 En revisión; guía CU 0.1 En elaboración con revisión documental completada y vista futura pendiente. |
| Versión | Conforme: 0.1 antes de primera 1.0, sin consolidación anticipada. |
| Fecha de revisión | Conforme: 2026-10-27; fecha de creación preservada. |
| Trazabilidad relevante | Conforme: Selección §26.403, desarrollo §26.404, contraste §26.405, cierre §26.406 y revisión §26.407 relacionados. |
| Normas aplicables | Conforme: 48 criterios CU, 43 DA, 20 comprobaciones funcionales y evaluación de DS cubiertos según aplicabilidad. |
| Estructura activa del repositorio | Conforme: Fuentes por grupo, guías por tipo e índices coordinados; sin nuevos paquetes o implementación. |


**Revisión formal y global 2026-10-27 (§26.407):** CU-097: **48 criterios, 45 conformes en el alcance aplicable y tres no aplicables (27/28/43)**. DA-096: **43 criterios, 39 conformes y cuatro no aplicables (17/25/26/36)**. Veinte comprobaciones funcionales y 17 aspectos globales revisados, sin pendientes esenciales conocidos del alcance.

CU-097, DA-096 y guía DA pasan a **0.1 — En revisión**, fase diferenciada que se guarda antes de primera consolidación. Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste de vista temática pendientes de forma independiente. Cierre material §26.406 conforme; sin cambios de nombres, Documentation canónica, tipos, guardas o conexiones ni nueva exportación requerida. Sin DS adicional justificado según DS-000 §§5/6.1; reevaluar sólo ante colaboración temporal concreta que aporte claridad suficiente, sin reservar número. Todavía no se declara Consolidado.

**Primera consolidación 2026-10-27 (§26.408):** CU-097, DA-096 y guía DA alcanzan **1.0 — Consolidado**, después de fase **0.1 En revisión guardada** (§26.407), contraste material cerrado (§26.406) y comprobación global final. CU: 48 criterios, 45 conformes en el alcance aplicable y tres no aplicables (27/28/43). DA: 43 criterios, 39 conformes y cuatro no aplicables (17/25/26/36). Veinte comprobaciones funcionales y 17 aspectos globales sin pendientes esenciales conocidos del alcance consolidado.

Consulta por Gestor con facultad específica sobre un Alumno y finalidad/alcance interpretables. Cada participación y hecho mantiene contexto, procedencia, Fechas y precisión; Persona/Alumno/AlumnoActa diferenciados. Historial o detalle recuperado, ausencia fundada sólo en alcance, información limitada e impedimento separados. Cero contextos con recuperación fallida/cobertura desconocida no equivale a vacío. Consulta no crea hechos, reconoce efectos para nuevos destinos o recalcula situación académica; condiciones actuales no reescriben historia. Un antecedente referido a varios destinos no se duplica como varias realizaciones y revisiones mantienen secuencia/resultado afectado.

DA conserva **34 nodos, dos particiones, 41 flujos, ocho decisiones, cuatro Merge y 16 guardas**. Bucle por contextos académicos, fundamento antes de continuar y cobertura fuera del bucle; suficiencia antes de coincidencias, tres respuestas reunidas antes de revalidación, impedimentos y conservación separados y tres comunicaciones hasta Fin. Documentation exacta de todos los nodos, incluido Fin, comprobada en XMI; corrección de N21 confirmada y gráfica idéntica a imagen revisada. Sin cambios de nombres, tipos, Documentation canónica, guardas o conexiones; no nueva exportación requerida.

Guía CU mantiene **0.1 — En elaboración**, con revisión documental completada y futura materialización/contraste de vista temática útil pendientes de forma independiente. No UCD individual impuesto. Sin DS adicional justificado conforme a DS-000 §§5/6.1 en el alcance actual; reevaluar ante colaboración temporal concreta que aporte claridad suficiente, sin reservar número ni convertir entidades en lifelines por existir.

**Comprobación global final conforme a ARQ-000 §21.18:** propósito, alcance, estructura, coherencia interna y con fuentes, referencias, enlaces/rutas, dependencias, terminología, pendientes, ejemplos/escenarios, estado, versión, fecha, trazabilidad, normas y ubicación activa comprobados. RF-ALU-001, RN-ALU-001/002/003 y DOM-003 §5.4 conservan participación independiente e historia reconstruible; CU-015/PRC-005 y CU-020/PRC-007 mantienen reconocimiento y determinación académica. Alta/incorporación, acreditación, realizaciones, resultados/revisiones, economía y Auditoria conservan sus responsabilidades. Precedentes antiguos DA-014/019 y consultas CU-085/086, junto con H2-ALU-001, mantienen contraste documental acotado de §26.403/404, sin importar estructuras históricas ni nueva inspección material integral de anteriores.

Revisados detalle directo sin búsqueda, múltiples participaciones, antecedente externo sin AlumnoActa ficticio, varios destinos sin duplicar realizaciones, revisión y resultado previo, Fechas parciales sin orden total inventado, determinaciones históricas sin recalcular, ausencia fundada frente a recuperación fallida, lagunas/cobertura desconocida, acceso restringido, alcance inadmisible, cambio esencial y conservación limitada. Se conserva parte interpretable sin presentarla como trayectoria universal completa; datos inaccesibles no se revelan por existencia, identificadores, recuentos o causas protegidas. Revalidación antes de comunicar sin garantía futura o reintento automático. Conservación sólo exigible, distinta de hechos recuperados; emisión no acredita recepción o certificado oficial. Histórico funcional independiente de Auditoria, consultable ésta sólo por Administrador del Sistema. Primera 1.0 conforme a NOM-001 §14.4, tras fase En revisión guardada; guías conforme a NOM-004 §§10.3–10.4. Modelo material sin cambios.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
