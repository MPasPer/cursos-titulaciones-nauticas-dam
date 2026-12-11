# CU-097 — Consultar el historial académico de un Alumno

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-097 — Consultar el historial académico de un Alumno |
| **Identificador** | CU-097 |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Ángel Pastora Pereila |
| **Fecha de creación** | 2026-10-27 |
| **Última revisión** | 2026-10-27 |
| **Descripción** | Permite al Gestor autorizado consultar la trayectoria académica de un Alumno identificado a partir de sus participaciones y hechos conservados, con contexto, procedencia, Fechas y límites de cobertura, distinguiendo historial recuperado, ausencia fundada e información limitada sin crear hechos, reconocer antecedentes o recalcular la situación académica. |
| **Documentos relacionados** | CU-000 · DA-000 · DS-000 · ARQ-000 · NOM-001 · NOM-002 · NOM-004 · DOM-002 · DOM-003 · RF-000 · PRC-003/005/007 · CU-006/007/008/013/014/015/016/017/018/020/085/086 · DA-014/019 · CU-097 · DA-096 |
| **Dependencias** | RF-ALU-001 · RN-ALU-001/002/003 · DOM-003 §5.4 · RN-SEG-001 · RN-AUD-001/002/003 · fuentes académicas, históricas, temporales y documentales aplicables |
| **Palabras clave** | Alumno, historial académico, AlumnoActa, participaciones, hechos, procedencia, consulta, cobertura, límites |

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
- [21. Contraste material de DA-096](#21-contraste-material-de-da-096)
- [22. Corrección y cierre material](#22-corrección-y-cierre-material)
- [23. Revisión formal y global](#23-revisión-formal-y-global)

---

## 1. Propósito

Consultar la trayectoria académica de un Alumno identificado mediante sus participaciones y hechos conservados, manteniendo contexto, procedencia, Fechas y límites, sin nuevas decisiones académicas o modificación de fuentes.

## 2. Identificación funcional

| Campo | Valor |
| --- | --- |
| Grupo | CU-03-alumnos-instructores |
| Actor principal | Gestor |
| Actores secundarios | Ninguno confirmado |
| Requisito nuclear | RF-ALU-001 |
| Reglas nucleares | RN-ALU-001/002/003 |
| Dominio principal | DOM-003 §5.4 |
| Procesos contextuales | PRC-003/005/007 y productores de hechos pertinentes; sin nuevo PRC |
| Resultado | Historial/detalle recuperado, ausencia fundada, información limitada o impedimento; límites de conservación diferenciados |

Selección §26.403; desarrollo §26.404. Consulta de trayectoria como concreción de análisis de reconstrucción exigida, sin atribuir un procedimiento detallado al texto de RF-ALU-001 ni cerrar gestión integral de Alumno.

## 3. Alcance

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

## 4. Actores

Gestor canónico de gestión ordinaria conforme a CU-000 §9.5 bis, con facultad específica de consulta. Alumno es sujeto, no Actor interactivo o permiso automático por identidad de acceso. No se copian al historial los Actores de calendario/comunicaciones por semejanza de consulta; futuras variantes de autoservicio requieren revisión explícita.

**Documentation exacta del Actor Gestor:**

> Actor funcional externo que actúa bajo el contexto de gestión correspondiente para iniciar y participar en objetivos funcionales del Sistema cuya realización requiere la intervención de un Gestor, sin que su condición implique por sí misma autorización universal para cualquier actuación.

## 5. Disparador

El Gestor solicita conocer la trayectoria académica de un Alumno o un detalle identificado de su historial para una finalidad y alcance precisables, independientemente o desde otro contexto autorizado.

## 6. Precondiciones

1. Identidad de acceso y contexto de gestión identificables.
2. Referencias iniciales del Alumno y finalidad/alcance de consulta.

No se exige matrícula actual, participación en el Acta actual, historial completo, hechos favorables o datos de todas las categorías. Autorización, identidad/admisibilidad y cobertura se comprueban en flujo. No se crea un Alumno para consultar una Persona.

## 7. Flujo principal

1. El Gestor solicita consultar el historial académico.
2. El Sistema determina contexto y autorización específica de consulta y referencias.
3. El Gestor precisa Alumno, finalidad, criterios o detalle y alcance; el Sistema resuelve identidad, interpretación y admisibilidad sin sustituir sujetos o ampliar/reducir silenciosamente la pregunta.
4. El Sistema delimita participaciones/contextos y fuentes potenciales del alcance autorizado, comprueba acceso específico y recupera sólo participaciones, hechos y relaciones permitidos, conservando límites de recuperación/cobertura.
5. Para cada contexto académico pertinente recuperado interpreta participación, hechos, Fechas y procedencia, diferenciando niveles, declaración/acreditación, revisión/resultado, origen/destino y determinaciones históricas.
6. Con interpretación suficiente prepara información contextual; con insuficiencia/incoherencia delimita parte conocida y límites permitidos. Relaciona contexto y fundamento antes de continuar, sin crear registros por iteración.
7. Fuera del recorrido comprueba cobertura y coherencia de la respuesta solicitada. Prepara historial/detalle recuperado, ausencia fundada de coincidencias o información limitada, sin nuevas decisiones académicas.
8. Revalida identidad, alcance, fundamento y autorización de respuesta.
9. Atiende conservación y trazabilidad realmente exigibles con sus límites diferenciados de los hechos recuperados.
10. Comunica respuesta, contexto, procedencia y límites permitidos, sin modificar fuentes o generar un certificado oficial.

## 8. Flujos alternativos

**A1 — Detalle directo:** referencia ya identificada en solicitud permite consultar ese detalle bajo autorización y cobertura propias, sin búsqueda o navegación previas obligatorias.

**A2 — Contexto parcialmente interpretable (pasos 5–6):** conservar lo conocido, procedencia/Fechas o relaciones no reconstruibles y límites permitidos; continuar otros contextos interpretables sin corregir hechos.

**A3 — Sin coincidencias (paso 7):** sólo si cobertura y recuperación permiten fundar ausencia en alcance consultado. No afirmar inexistencia universal de estudios o títulos.

**A4 — Cobertura o información limitadas (pasos 4–7):** comunicar parte recuperada y límites permitidos, sin equiparar recuperación fallida, acceso parcial o conjunto desconocido con vacío.

**A5 — Revisión, reconocimiento o determinación histórica existente:** mostrar su procedencia, destino/condición o referencia temporal tal como conste y resulte permitido; no ejecutar nueva revisión, reconocimiento o CU-020.

**A6 — Inicio desde otro contexto:** devolver respuesta identificable y acotada; la actuación que la utiliza conserva sus controles. Cambio esencial de Alumno o alcance exige nueva delimitación sin reintento automático o include/extend.

## 9. Excepciones

**E1 — Facultad insuficiente:** impedir consulta o respuesta con motivo permitido; no revelar existencia o hechos protegidos ni devolver historial vacío ficticio.

**E2 — Identidad o alcance esenciales no interpretables/admisibles:** comunicar impedimento sin inventar Alumno, participación, criterios o pregunta alternativa. Una restricción no se oculta presentando una parte visible como respuesta completa.

**E3 — Recuperación fallida, cobertura desconocida, hechos incoherentes o procedencia insuficiente:** conservar información limitada y parte interpretable; no declarar ausencia, cumplimiento o fracaso académico.

**E4 — Respuesta sin vigencia de fundamento o autorización suficiente:** impedir presentarla como actual/permitida, sin repetir automáticamente o revelar información excluida.

**E5 — Conservación exigible parcial, fallida o indeterminada:** comunicar hechos recuperados y límites de conservación conocidos sin cierre íntegro ficticio o alteración del historial material.

## 10. Postcondiciones

**Historial/detalle recuperado:** información permitida, contextual y fundada para Alumno/alcance, con procedencia/Fechas y límites pertinentes. No trayectoria universal completa por omisión.

**Sin coincidencias:** ausencia suficientemente fundada sólo en alcance. **Información limitada:** parte conocida y lagunas diferenciadas, sin vacío o resultado académico ficticios. **Impedimento:** motivo permitido sin revelar contenido protegido. **Conservación limitada:** obligación de trazabilidad no satisfecha o indeterminada distinta de hechos recuperados.

Identidades, participaciones, hechos, Resultados, reconocimientos, determinaciones y fuentes permanecen sin modificar.

## 11. Reglas de negocio relacionadas

RN-ALU-001/002/003 directas: participación propia, independencia e historial reconstruible. RN-ALU-004/005/006/008/009/011, reglas de realización/resultados/revisión, temporales y documentales condicionadas a los hechos mostrados, sin nuevo reconocimiento o valoración de cumplimiento. RN-SEG-001 y RN-AUD-001/002/003 preservan acceso y procedencia/histórico, sin consulta de Auditoria por Gestor.

## 12. Requisitos funcionales relacionados

RF-ALU-001 directo; RF-ALU-007 identidad/participación cuando resulte pertinente. RF-ALU-002/003/004/005/006 y RF-PRA/EVA/DOC/CAL pertinentes como fuentes de hechos y fronteras, sin ejecutarlos por consulta. Reconstrucción se concreta aquí como objetivo de consulta sin inventar un RF equivalente nuevo.

## 13. Procesos relacionados

PRC-003 incorpora, PRC-005 reconoce antecedentes y PRC-007 determina situación de AlumnoActa. Otros procesos producen realizaciones, participaciones, resultados o revisiones; mantienen su responsabilidad. La consulta utiliza hechos conservados sin ejecutar esos procesos ni nuevo PRC.

## 14. Auditoría y trazabilidad

Relacionar sujeto, pregunta/alcance, contextos/fuentes consultados, hechos/procedencia, cobertura y límites permitidos en la medida exigible. No instantánea o registro por consulta/contexto universales. Histórico académico funcional independiente de Auditoria; consulta de ésta sólo Administrador del Sistema y sin revelar sus datos por una relación con el historial.

## 15. Comunicaciones y resultados

Respuesta directa al Gestor o retorno permitido al contexto originador, con información, alcance, procedencia y límites. Sin Notificaciones, informe/exportación o certificado oficial automáticos. Emisión no acredita recepción ni actualización de una determinación histórica para nuevas actuaciones.

## 16. Conceptos del dominio relacionados

Persona, Alumno, AlumnoActa, Acta/Titulo, actividades/realizaciones, participación en convocatoria, Resultado/revisión, antecedentes, evidencia/acreditación, Reconocimiento y efecto contextual, Fecha, Tipo, Normativa e histórico funcional cuando correspondan. Cada uno mantiene contexto y fuente; sin clase HistorialAcademico/Expediente o catálogo cerrado por la consulta.

## 17. Relaciones con otros casos de uso

CU-006/007/008 conserva traslado/cambio/incorporación, CU-013 acredita, CU-014 realiza, CU-015 reconoce, CU-016/017/018 conserva participación/resultado/revisión y CU-020 determina situación individual. No ejecución automática por mostrarlos en historial. CU-084 mantiene información económica y CU-081 Auditoria con sus accesos propios. Sin include/extend confirmados.

## 18. Representación UML y contraste de precedentes

| Precedente contrastado en §26.403 | Patrón o frontera | Aplicación |
| --- | --- | --- |
| CU-020 §§2–7 / DA-019 §§1–3 | Comprobación de condiciones y nueva síntesis de un AlumnoActa | Consultar trayectoria no recalcula situación global o de cada participación |
| CU-015 §§1–6 / DA-014 §§1–2/4 | Antecedente, evidencia, reconocimiento y efecto distintos | Mostrar relaciones existentes sin transferir efecto o conceder reconocimiento |
| CU-008 / RF-ALU-007 / DOM-003 §5.4 | Identidad de Alumno distinta de participación | No crear identidad por consulta o Acta; alta previa futura mantiene su candidato |
| CU-085 §3 / CU-086 §3 | Consulta con criterios/detalle, ausencia fundada y límites | Reutilizar principios de cobertura/acceso sin copiar Actor Usuario o estructura |

Inventario-Fuentes-Historicas H2-ALU-001 conserva contexto del expediente individual; fuentes actuales permiten reconstruir trayectoria desde participaciones. No importar codigo_expediente, importe_pagado, resultado_final_id o una ficha económica/académica global. Contraste documental acotado de diagramas antiguos y consultas recientes, sin nueva inspección visual/XMI de anteriores. DA-019 no obliga a copiar su bucle de condiciones o cantidades.

**DA justificado:** acceso e interpretabilidad, recuperación permitida, interpretación por contexto/procedencia y tratamiento de lagunas antes de comprobar cobertura global, con historial/detalle, ausencia fundada o información limitada. Bucle de contextos académicos, no de condiciones de cumplimiento; no navegación de pantalla o nuevo estado académico. Revalidación, conservación e impedimentos separados. Sin concurrencia o Fork/Join confirmados.

**DS no adicionalmente justificado conforme a DS-000 §§5/6.1 en el alcance actual:** la consulta utiliza fuentes y hechos existentes y no concreta intercambio temporal entre responsabilidades que añada claridad suficiente frente al CU/DA. Crear una lifeline por participación, práctica, examen o reconocimiento, repetir Actions como mensajes o copiar DS de síntesis no justifica colaboración propia. DA-014/019 y consultas precedentes aportan fronteras sin imponer un DS. La ausencia de sistema externo no es motivo del rechazo; reevaluar ante colaboración temporal concreta confirmada, sin inventarla o reservar número.

**Vista CU:** futura vista temática útil de objetivos académicos e historial, reutilizando Actor Gestor y Use Case sin UCD individual obligatorio. Datos compartidos, consulta desde otro contexto o relación con reconocimiento no establecen include/extend automáticamente.

**Use Case — Name:** Consultar el historial académico de un Alumno

**Documentation exacta:**

> Permite al Gestor autorizado consultar la trayectoria académica de un Alumno identificado a partir de sus participaciones y hechos conservados, con contexto, procedencia, Fechas y límites de cobertura, distinguiendo historial recuperado, ausencia fundada e información limitada sin crear hechos, reconocer antecedentes o recalcular la situación académica.

**Association Gestor — Use Case, sin nombre — Documentation exacta:**

> El Gestor solicita consultar el historial académico de un Alumno, precisa identidad, finalidad y alcance y recibe participaciones, hechos o detalle permitidos con procedencia y límites, sin modificar la trayectoria o producir nuevas decisiones académicas.

## 19. Criterios de aceptación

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

## 20. Cuestiones abiertas y estado funcional

**1.0 — Consolidado.** Primera consolidación de CU-097/DA-096 y guía DA (§26.408), tras fase 0.1 En revisión guardada (§26.407), contraste material cerrado (§26.406) y comprobación global final. Sin pendientes esenciales conocidos del alcance consolidado; futura vista CU independiente. Sin DS adicional justificado en el alcance actual.

Sin pendientes esenciales conocidos de delimitación inicial; datos o fuentes insuficientes durante ejecución conservan límites, sin suplirlos. Modelo DA-096 aportado y contraste material cerrado (§26.406); revisión formal/global completada (§26.407), comprobación final y primera consolidación realizadas (§26.408). Sin implementación o detalle estructural; DC-031 pausado.

## 21. Contraste material de DA-096

**Contraste material 2026-10-27 (§26.405):** imagen **DA-096 — Consultar el historial académico de un Alumno.jpg** y **fav(9).xmi** comprobados frente a fuente y guía. Estructura conforme: **34 nodos, dos particiones, 41 flujos, ocho decisiones, cuatro Merge y 16 guardas**. Nombres, tipos/marcadores, pertenencias, Documentation del diagrama, particiones y 33 nodos coinciden. Fin tiene Documentation conforme comprobada en XMI, sin exigir su exposición en imagen.

**Única diferencia pendiente:** en **Preparar historial o detalle recuperado** (referencia auxiliar N21), la Documentation del modelo termina con `CU-020.da igua`; sobra `da igua` después del punto final. Sustituir únicamente su Documentation por este texto exacto:

> Prepara información académica permitida y fundada con cada contexto, procedencia, Fechas y alcance; una determinación conservada mantiene participación, tiempo y carácter histórico sin recalcular CU-020.

No cambiar Name, partición, flujos, guardas o la Documentation canónica de fuente y guía. No se han modificado los archivos aportados. Tras corregir, aportar XMI actualizado para confirmar la Documentation y cerrar el contraste material. No es necesaria otra imagen si el dibujo permanece sin cambios.

Revisión visual: bucle por contextos académicos, fundamento antes de volver y cobertura fuera del bucle; suficiencia previa a distinguir coincidencias/vacío; información limitada en rama propia; tres respuestas reunidas antes de revalidación. Impedimentos laterales y conservación diferenciada, tres comunicaciones a Fin y cruces diferenciados. Extremos gráficos coinciden con extremos semánticos; Actions con una entrada/salida, ocho decisiones binarias y cuatro Merge; todos los nodos alcanzables y con recorrido hasta Fin. Sin Fork/Join o reintento automático.

CU-097, DA-096 y ambas guías mantienen **0.1 — En elaboración**. Cierre material pendiente sólo de la Documentation indicada; revisión formal/global y fase En revisión guardada anteriores a primera consolidación pendientes. Sin DS adicional justificado en el alcance actual; futura vista CU independiente.

Evidencia: imagen libfile_3563ab88f53481918b0032b6047ed7db; XMI libfile_6483ba801f408191afb697c8fabdc7b4, SHA-256 52bd8489e7c45630e2016296f961dd42cdce1fc8e142d40624999d92875526bb. Los nombres identifican esta aportación concreta; sus sufijos automáticos no son incidencias documentales.

## 22. Corrección y cierre material

**Corrección confirmada y cierre material 2026-10-27 (§26.406):** **fav(10).xmi** confirma eliminada la adición `da igua` de la Documentation de **Preparar historial o detalle recuperado** (referencia auxiliar N21). Coincide exactamente con fuente y guía; queda resuelta la única diferencia registrada en §26.405.

Conformes **34 nodos, dos particiones, 41 flujos, ocho decisiones, cuatro Merge y 16 guardas**. Nombres, tipos/marcadores, pertenencias, Documentation del diagrama, ambas particiones y todos los nodos —incluido Fin—, guardas y extremos semánticos/gráficos coinciden con fuente y guía. Representación de todos los elementos gráficos idéntica entre fav(9).xmi y fav(10).xmi: se conserva la revisión visual de la imagen aportada en §26.405, sin requerir otra imagen para esta corrección documental. Sin diferencias materiales ni ajustes pendientes en Visual Paradigm.

Se mantiene el bucle por contextos académicos con fundamento antes de continuar; cobertura y coherencia fuera del bucle, suficiencia antes de distinguir coincidencias/ausencia fundada, información limitada diferenciada. Tres respuestas se reúnen antes de revalidación; impedimentos y conservación separados, tres comunicaciones hasta Fin. Actions con una entrada/salida, decisiones binarias, Merge sin sincronización, todos los nodos alcanzables y con recorrido hasta Fin. Sin Fork/Join o reintento automático. Fin documentado en XMI sin exigir mostrar Documentation en imagen.

CU-097, DA-096 y ambas guías mantienen **0.1 — En elaboración**. Siguiente fase: revisión formal/global completa y fase En revisión guardada antes de primera consolidación. Sin DS adicional justificado en el alcance actual; futura vista CU independiente. Sin cambios del comportamiento o Documentation canónica; los archivos aportados permanecen sin modificar.

Evidencia de cierre: XMI libfile_bbbd8178597881919e82958766485c7d, SHA-256 7c77accd2e5a23106302ff8ec680046c901a89dea892a1b8ccf3a327fd2113a6. Revisión visual conservada de imagen libfile_3563ab88f53481918b0032b6047ed7db (§26.405). fav(10).xmi identifica esta aportación concreta.

## 23. Revisión formal y global

| Criterios | Dictamen | Evidencia |
| --- | --- | --- |
| 1–6 | Conforme | CU §§1–4: objetivo de consulta, Gestor externo con facultad específica; Alumno sujeto académico, sin Actor o autoservicio inferidos de Usuario. Roles/Permisos diferenciados. |
| 7–10 | Conforme | CU §3: una identidad y pregunta/alcance; trayectoria o detalle directo sin búsqueda obligatoria. No duplica determinación CU-020, reconocimiento CU-015, incorporación o economía. |
| 11–17 | Conforme | CU §§5–10: identidad/contexto iniciales; autorización e interpretación comprobadas en flujo. Diez pasos, seis alternativas y cinco excepciones; historial, ausencia fundada, información limitada e impedimento diferenciados. |
| 18–21 | Conforme | RF-ALU-001 y RN-ALU-001/002/003 directos; DOM-003 §5.4 preserva Persona/Alumno/AlumnoActa. PRC-003/005/007 y hechos productores son contextuales, no ejecutados por consultar. |
| 22–25 | Conforme | CU §§14–15 conserva fundamento exigible sin instantánea universal; histórico funcional distinto de Auditoria, consultable sólo por Administrador. Comunicación no implica recepción ni certificado. |
| 26 | Conforme | CU §17 separa relación funcional de UML y mantiene controles del contexto originador. |
| 27–28 | No aplicable | Sin include/extend confirmados; uso de hechos comunes o inicio contextual no los crea. |
| 29–34 | Conforme | Sin relaciones ornamentales ni implementación. Históricos H2-ALU-001 como apoyo, sin importar campos o depender de ellos para comprender el caso. |
| 35–39 | Conforme | CU §18 evalúa futura vista temática, DA para contextos/cobertura y ausencia de DS adicional justificado por falta de interacción temporal que aporte claridad suficiente. Sin equivalencia uno a uno. |
| 40–42 | Conforme en alcance documental | Actor, Use Case, Association y Documentation de guía CU coinciden con CU §§4/18. Reutilización sin duplicados; materialización de futura vista pendiente independientemente del DA. |
| 43 | No aplicable | Caso nuevo, sin cambios a un CU consolidado o impacto que propagar a sus derivados. |
| 44–48 | Conforme | Índice, rutas, términos e identidad estables; 0.1 En revisión antes de primera consolidación. Sin pendientes esenciales conocidos del alcance. |

**Balance:** 45 conformes y tres no aplicables de 48, con alcance documental expreso de la futura vista CU.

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
