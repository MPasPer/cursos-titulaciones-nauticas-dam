# CU-020 — Determinar la situación académica de un AlumnoActa

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-020 — Determinar la situación académica de un AlumnoActa |
| **Identificador** | `CU-020` |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-09-30 |
| **Última revisión** | 2026-10-01 |
| **Descripción** | Determina síntesis académica individual con condiciones y hechos válidos y límites de información. |
| **Documentos relacionados** | `CU-000` · `PRC-007` · `DA-019` · `DS-016` · `RF-000` · `DOM-002` · `DOM-003` |
| **Dependencias** | `PRC-007` · `RF-ALU-006` · `RN-ALU-012` |
| **Palabras clave** | AlumnoActa, situación académica, condición, cumplimiento, histórico |

---

## Índice

- [1. Objetivo e identificación](#1-objetivo-e-identificación)
- [2. Alcance y fronteras](#2-alcance-y-fronteras)
- [3. Disparador y precondiciones](#3-disparador-y-precondiciones)
- [4. Flujo principal](#4-flujo-principal)
- [5. Alternativas](#5-alternativas)
- [6. Excepciones y limitaciones](#6-excepciones-y-limitaciones)
- [7. Postcondiciones](#7-postcondiciones)
- [8. Fuentes y selección](#8-fuentes-y-selección)
- [9. Correspondencia UML y diagramas](#9-correspondencia-uml-y-diagramas)
- [10. Aceptación y estado](#10-aceptación-y-estado)
- [11. Revisión documental formal](#11-revisión-documental-formal)

---

## 1. Objetivo e identificación

Determinar una síntesis académica individual, coherente y trazable de un AlumnoActa a partir de las condiciones que realmente le resultan aplicables y de los hechos válidos que permiten comprobarlas. El mismo objetivo comprende determinación durante el recorrido y determinación final cuando corresponda, sin crear un caso independiente por cada condición o categoría.

| Elemento | Definición |
| --- | --- |
| Grupo | CU-03-alumnos-instructores |
| Actor principal | Gestor, bajo autorización efectiva para la actuación individual |
| Actores secundarios | Ninguno confirmado; AlumnoActa y Alumno son contexto y sujeto académico, no participantes externos por defecto |
| Resultado | Determinación comunicada con fundamentos y carácter final o no final, síntesis parcial con limitaciones, o impedimento de inicio comunicado |

PRC-007 no fija un actor obligatorio único. Se reutiliza Gestor por CU-000 §9.5 bis para control y gestión académica; estar autorizado no permite declarar satisfecha una condición que funcionalmente no lo esté.

## 2. Alcance y fronteras

Incluye recuperar el contexto individual, identificar condiciones potenciales y decidir su aplicabilidad, comprobar hechos válidos, realizar una síntesis conjunta y conservar o poder reconstruir los fundamentos relevantes. Requisitos y prerrequisitos, formación, prácticas, Examen, reconocimientos, acreditaciones, antecedentes, Documentos, Fechas y Normativa se consideran cuando correspondan.

La información general de Titulo y Acta no sustituye los hechos individuales. Un antecedente de otra participación requiere aplicabilidad y reconocimiento cuando sean exigibles. La participación en convocatoria no demuestra presentación, Resultado ni superación. El Resultado válido se interpreta en su nivel y participación de origen y atendiendo a su evolución acreditada.

Quedan fuera definir condiciones generales, crear o adaptar Actas, incorporar alumnos, generar realizaciones, Resultados, revisiones, reconocimientos o acreditaciones inexistentes, alterar Fechas o Normativa, tramitar expedición de Titulo y cerrar un Acta. Tampoco se crea una clase de situación académica ni una enumeración técnica o estrategia física de persistencia.

Situación final no significa necesariamente favorable. Una determinación durante el recorrido puede ser fiable y no final si su evolución puede cambiar la síntesis. La ausencia de una condición aplicable no justifica automáticamente una conclusión favorable si falta interpretar el contexto. Economía y situación académica se mantienen diferenciadas salvo dependencia establecida por una regla específica.

## 3. Disparador y precondiciones

**Disparador:** el Gestor necesita conocer o revisar la situación académica individual a partir de los hechos y condiciones disponibles.

**Precondiciones:** existe una participación de Alumno en Acta identificable y el Gestor dispone de identidad y contexto verificables. Autorización, Titulo interpretable, fuentes, aplicabilidad, validez de hechos y suficiencia de información se comprueban durante el recorrido. No se exige que todas las condiciones estén satisfechas ni que el Acta esté cerrada.

## 4. Flujo principal

1. El Gestor identifica el AlumnoActa y solicita la determinación.
2. El Sistema recupera el contexto individual y comprueba autorización efectiva.
3. El Sistema identifica condiciones potenciales desde las fuentes y verifica que el contexto permite iniciar la comprobación.
4. Para cada condición considerada, el Sistema determina su aplicabilidad temporal, normativa y contextual.
5. Si es aplicable, recupera y comprueba los hechos y evidencias necesarios, manteniendo procedencia y niveles diferenciados. Determina la situación de esa condición solo cuando existe fundamento suficiente.
6. Si no es aplicable o no puede comprobarse con fiabilidad, el Sistema lo identifica separadamente, conservando la causa y sin inventar satisfacción o incumplimiento. Relaciona cada comprobación con su fundamento y continúa con las demás condiciones.
7. Tras recorrer el conjunto, el Sistema comprueba coherencia global y obtiene la síntesis justificable. Si no puede concluir globalmente con fiabilidad, delimita la información válida y las limitaciones.
8. Cuando hay síntesis fiable, el Sistema determina si corresponde situación final o si sigue en curso conforme a las condiciones y reglas; no equipara situación final a obtención del Titulo.
9. El Sistema conserva o permite reconstruir fundamento, contexto y limitaciones y preserva determinaciones históricas cuando corresponda.
10. El Sistema comunica la determinación y su alcance al Gestor, sin modificar hechos para producir el resultado deseado.

## 5. Alternativas

| ID | Recorrido funcional |
| --- | --- |
| A1 | Una condición no es aplicable: se identifica sin tratarla como incumplida. |
| A2 | No puede establecerse aplicabilidad o cumplimiento por información insuficiente o incoherente: se conserva la limitación y se continúa con las comprobaciones interpretables. |
| A3 | Hay condiciones pendientes o no satisfechas: se expresan según las reglas, sin confundirlas entre sí ni con falta de información. |
| A4 | Existe reconocimiento o acreditación válido aplicable: se utiliza su fundamento sin crear o duplicar el hecho de origen. |
| A5 | Examen o detalle de módulo/materia no exigible: no se demanda artificialmente ese Resultado. |
| A6 | La determinación es durante el recorrido: se comunica como no final cuando condiciones cuya resolución es relevante pueden modificarla. |
| A7 | La determinación puede ser final: se expresa su carácter final sin declarar automáticamente superación, expedición ni cierre de Acta. |
| A8 | Nuevo hecho válido o revisión acreditada: se realiza nueva determinación sin borrar el significado histórico que deba conservarse. |

## 6. Excepciones y limitaciones

| ID | Motivo y efecto |
| --- | --- |
| E1 | Falta autorización: impedimento protegido, separado de la validez académica. |
| E2 | No es interpretable el contexto individual, Titulo o fuente de condiciones: no se inicia una comprobación artificial; se comunica el impedimento. |
| E3 | Hecho de otro contexto, evidencia insuficiente o meramente declarada, reconocimiento necesario inexistente, Resultado incompatible o Fecha incoherente: no se utiliza como justificación de cumplimiento. Se conserva la limitación de la condición afectada. |
| E4 | No puede obtenerse una síntesis global fiable: se comunica la parte interpretable y lo que impide concluir; no se declara situación final ni se alteran los hechos. |

La ausencia de detalle por módulos o materias no implica condición pendiente cuando el Resultado general válido resulta suficiente según las reglas. Un reconocimiento no se infiere por semejanza y la Normativa vigente hoy no reinterpreta automáticamente hechos históricos de otro contexto.

La información insuficiente no equivale automáticamente a incumplimiento. Un cumplimiento temporal posterior no modifica retroactivamente el momento real exigido para un prerrequisito. Las marcas técnicas no sustituyen las Fechas funcionales.

## 7. Postcondiciones

Puede reconstruirse qué participación y contexto se consideraron, qué condiciones se evaluaron, cuáles eran aplicables y qué hechos y reglas justifican la síntesis y sus limitaciones. Cuando corresponda, queda preservada la interpretación de determinaciones históricas.

No se modifican Resultados, Fechas, realizaciones o reconocimientos para obtener una conclusión. No se traslada automáticamente la situación a otra participación del mismo Alumno. En impedimento de inicio no se declara una conclusión académica.

## 8. Fuentes y selección

| Fuente | Aplicación |
| --- | --- |
| PRC-007 §§2–10 | Contexto individual, aplicabilidad, hechos válidos, síntesis, carácter final y límites por información |
| RF-ALU-006 y RN-ALU-012 | Síntesis académica del conjunto de condiciones, sin deducción desde una actividad aislada |
| RN-EVA-008 y RN-NOR-005/008 | Resultado no equivale a Titulo; cumplimiento individual y temporal |
| DOM-003 §§4.2/4.3, §6.2, §§8.19–8.22 y §8.30 | Participación individual, prerrequisitos, niveles evaluativos y revisión de Resultados |
| DOM-003 §11.16 | Economía separada de situación académica salvo dependencia explícita |
| RN-NOR-001/002/003/004 y RN-AUD-001/002/008 | Contexto normativo, Fechas e histórico independiente de Auditoria |
| CU-000 §9.5 bis | Gestor autorizado como actor de gestión y control |
| CU-009/013/014/015/016/017/018/019 | Fronteras con Acta, hechos académicos y condiciones generales |

La selección compara este objetivo con PRC-017: la determinación individual tiene respaldo directo y consume hechos y condiciones ya delimitados; el cierre general de Acta es distinto y sigue candidato. No se selecciona por numeración ni se afirma que el área académica esté completa.

## 9. Correspondencia UML y diagramas

**Use Case:** `Determinar la situación académica de un AlumnoActa`.

**Documentation exacta:** Permite al Gestor autorizado determinar la situación académica de un AlumnoActa a partir del conjunto de condiciones realmente aplicables y hechos válidos, diferenciando situación final, situación en curso e información insuficiente o incoherente y conservando su fundamento sin modificar antecedentes, cerrar el Acta ni otorgar el Titulo.

**Actor:** reutilizar Gestor con la Documentation general de CU-000 §9.5 bis.

**Association:** Gestor — Determinar la situación académica de un AlumnoActa. **Documentation exacta:** El Gestor solicita la determinación de la situación académica de la participación individual y recibe su síntesis y limitaciones dentro de su ámbito de autorización efectiva.

Sin include ni extend confirmados; las relaciones con casos productores de hechos no constituyen esas relaciones por sí mismas. Materialización del Use Case y Association diferida a una futura vista temática útil.

**DA-019** aporta comprobación repetida por condición, aplicabilidad, falta de información, síntesis global y carácter final o en curso. **DS-016** se justifica tras revisar el recorrido material: ordena la colaboración entre coordinación, contexto y condiciones, hechos y evidencias y síntesis con trazabilidad. La aplicabilidad precede a la consulta de hechos y la síntesis conjunta sucede después de todas las comprobaciones; las respuestas terminales son alternativas de una misma solicitud. Son responsabilidades conceptuales, sin comprometer servicios internos técnicos.

## 10. Aceptación y estado

1. La determinación pertenece a un AlumnoActa y utiliza su contexto.
2. Condición potencial, aplicable, no aplicable y aplicabilidad no determinable se diferencian.
3. La comprobación utiliza hechos válidos sin inventarlos ni modificarlos.
4. Satisfacción, pendiente, no satisfacción e información insuficiente no se confunden.
5. La síntesis considera el conjunto pertinente, no un Resultado aislado.
6. Carácter final no equivale a superación favorable ni obtención del Titulo.
7. El fundamento temporal, normativo e histórico es reconstruible.
8. No se modifica otra participación, ni se cierra el Acta ni se expide el Titulo.

**Estado: 1.0 — Consolidado.** Revisión funcional cerrada el 2026-10-01. Las representaciones se mantienen separadas: DS-016 y su guía están consolidados y contrastados; DA-019 y su guía están consolidados con el ajuste de convergencia contrastado en imagen y fav(6).xmi; Use Case y Association se materializarán en una futura vista temática. El cierre material del DA confirma el comportamiento funcional especificado.

## 11. Revisión documental formal

Evaluados los 48 criterios de CU-000 §25 según aplicabilidad frente a PRC-007 §§2/5/8–10, RF-ALU-006, RN-ALU-012, RN-EVA-008, RN-NOR-005/008, DOM-003 §§4.2/4.3 y §§8.19–8.22 y §11.16, NOM-001, NOM-002, NOM-004 y ARQ-000.

| Criterios | Comprobación y resultado |
| --- | --- |
| 1–10 | Objetivo individual reconocible y autónomo; Gestor reutilizado y autorizado. No hay actores internos ni un caso por condición. Fronteras con producción de hechos, condiciones generales y cierre del Acta explícitas. |
| 11–17 | Disparador y precondiciones diferenciados; flujo ordinario, alternativas, impedimentos iniciales y límites académicos producen postcondiciones coherentes. La insuficiencia no equivale a incumplimiento. |
| 18–25 | Fuentes vigentes responsables identificadas; AlumnoActa conserva contexto propio, niveles evaluativos y Fechas funcionales. Histórico reconstruible sin depender exclusivamente de Auditoria. |
| 26–34 | Sin include/extend artificiales ni dependencias técnicas. No se incorpora comportamiento del histórico; la comprensión depende de las fuentes activas. |
| 35–43 | DA y DS evaluados por valor independiente. DS aporta colaboración temporal; UCD diferido a una vista útil. Gestor conserva definición general. No se exige equivalencia uno a uno entre mensajes y acciones. |
| 44–48 | Índice actualizado; identidad y terminología estables, versión 1.0 conforme a NOM-001. Sin cuestión funcional abierta; contraste material del DA cerrado y futura vista UCD registrada en su guía. |
