# CU-016 — Gestionar la participación en una convocatoria de Examen

**Ajuste documental — 22/11/2026.** Las reglas de planificación y catálogo de lugares de esta revisión sustituyen las exigencias anteriores incompatibles. Los registros de revisión previos se conservan como evidencia histórica, no como verificación del ajuste actual. Se conserva el estado de la base; no se acredita una nueva ejecución SQL ni una revisión material del modelo.

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-016 — Gestionar la participación en una convocatoria de Examen |
| **Identificador** | `CU-016` |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-09-29 |
| **Última revisión** | 2026-11-22 |
| **Descripción** | Permite gestionar para un AlumnoActa su participación en una convocatoria oficial de Examen, conservando la convocatoria efectiva y los hechos administrativos de la participación. |
| **Documentos relacionados** | `CU-000` · `PRC-006` · `PRC-007` · `RF-000` · `DOM-001` · `DOM-002` · `DOM-003` · `DA-015` · `DS-015` |
| **Dependencias** | `CU-000` · `PRC-006` · `RF-000` · `DOM-003` |
| **Palabras clave** | AlumnoActa, AlumnoActaConvocatoria, TituloConvocatoriaExamen, inscripción, admisión, presentación, LugarExamen, histórico |

---

## Índice


- [13. Independencia de convocatoria y lugar — 2026-11-22](#13-independencia-de-convocatoria-y-lugar--2026-11-22)
1. [Propósito e identificación](#1-propósito-e-identificación)
2. [Alcance y fronteras](#2-alcance-y-fronteras)
3. [Disparador y precondiciones](#3-disparador-y-precondiciones)
4. [Flujo principal](#4-flujo-principal)
5. [Flujos alternativos](#5-flujos-alternativos)
6. [Excepciones e interrupciones](#6-excepciones-e-interrupciones)
7. [Postcondiciones](#7-postcondiciones)
8. [Reglas, requisitos y trazabilidad](#8-reglas-requisitos-y-trazabilidad)
9. [Auditoría, comunicaciones y dominio](#9-auditoría-comunicaciones-y-dominio)
10. [Correspondencia UML canónica](#10-correspondencia-uml-canónica)
11. [Criterios de aceptación](#11-criterios-de-aceptación)
12. [Revisión formal y estado](#12-revisión-formal-y-estado)

---

## 1. Propósito e identificación

El `Gestor` solicita gestionar la participación individual de un `AlumnoActa` en una convocatoria oficial de Examen. El Sistema determina la convocatoria efectivamente aplicable, comprueba las condiciones pertinentes y conserva la participación mediante `AlumnoActaConvocatoria`. La convocatoria prevista para el Acta es solo una referencia de planificación.

| Campo | Valor |
| --- | --- |
| Grupo | `CU-07-examenes` |
| Actor principal | `Gestor`, en su contexto funcional de gestión y con autorización efectiva para esta actuación |
| Actor secundario | Ninguno confirmado; el organismo competente aporta condiciones oficiales, sin interacción directa representada |
| Proceso principal | `PRC-006 — Gestionar la participación en una convocatoria de Examen` |
| Resultado | Participación individual registrada o actualizada de forma coherente, o imposibilidad comunicada sin atribuir participación ficticia |

La elección de `Gestor` representa la actuación ordinaria de gestión descrita en `PRC-006 §6.3` y se somete a la autorización efectiva; no crea un Rol técnico ni autoriza universalmente a ese actor.

## 2. Alcance y fronteras

Incluye seleccionar o identificar la convocatoria efectiva, comprobar la correspondencia con el Titulo y el Examen, las Fechas, Plazos, ámbito, Normativa y lugares aplicables, constituir o localizar la participación sin duplicarla y conservar, cuando correspondan y estén justificados, inscripción, admisión, Documento, tasa, lugar asignado o utilizado, presentación o no presentación, incidencia y Fechas funcionales. Cuando el circuito económico interno no resulte aplicable por Configuracion, una tasa oficial exigible se comprueba mediante la acreditación o referencia procedente, sin crear artificialmente `ObligacionEconomica` ni `Pago` internos.

No define la convocatoria oficial, modifica condiciones impuestas por el organismo competente, crea el Acta o incorpora al Alumno, realiza el Examen, registra un Resultado académico, determina la situación académica final, gestiona el cobro ni otorga el Titulo. `PRC-006` conserva el contexto necesario para asociar después un Resultado, pero este caso no lo inventa.

Una participación puede evolucionar en distintas actuaciones temporales. El flujo principal describe su constitución o actualización en un momento dado; los hechos posteriores solo se conservan cuando realmente han ocurrido. Inscripción, admisión provisional, definitiva o no admisión, presentación o no presentación e incidencias se comprueban como hechos distintos según la convocatoria, la fuente y la Fecha aplicables. No se presupone un orden universal ni se exige que admisión y presentación existan al inscribir; la no admisión válida se conserva como situación de la participación, sin eliminarla.

## 3. Disparador y precondiciones

**Disparador:** el Gestor necesita registrar o actualizar una participación individual en una convocatoria de Examen.

**Precondiciones:** existe un `AlumnoActa` identificable, puede determinarse su Titulo y se dispone de al menos una convocatoria candidata o referencia oficial identificable que el Gestor pueda señalar para comprobarla. El Gestor actúa bajo una identidad y contexto de acceso verificables. Que el Titulo exija ese Examen, la validez y aplicabilidad de la convocatoria candidata, la autorización específica y las condiciones exigibles se comprueban durante el recorrido; no se presuponen por la mera identidad ni por la previsión del Acta.

## 4. Flujo principal

1. El Gestor identifica el `AlumnoActa` y solicita gestionar su participación.
2. El Sistema muestra el contexto de Titulo y Examen, las convocatorias potencialmente aplicables y, si existe, la previsión del Acta, diferenciándola de las participaciones ya conservadas.
3. El Gestor identifica la convocatoria efectivamente utilizada y los hechos de participación que desea conservar en esta actuación.
4. El Sistema comprueba autorización efectiva, correspondencia con el Examen y el Titulo, condiciones de ámbito, Normativa, Fechas y Plazos pertinentes y la existencia de una participación equivalente.
5. El Sistema comprueba los Documentos, la tasa y su situación cuando sean condiciones exigibles para el hecho solicitado; valida el `LugarExamen` si se asigna o se declara utilizado, con información oficial o evidencia pertinente, sin exigir que exista un catálogo completo de sedes.
6. El Sistema comprueba la coherencia entre inscripción, admisión, presentación o no presentación e incidencias, sin inferir unos hechos a partir de otros; presenta al Gestor la actuación verificable y este la confirma antes de conservarla.
7. El Sistema constituye o actualiza el `AlumnoActaConvocatoria` de esa convocatoria, conservando hechos, contexto aplicable, Fechas funcionales y procedencia suficiente para reconstruir el histórico.
8. El Sistema comunica al Gestor la participación registrada o actualizada y su situación, diferenciándola de cualquier Resultado académico.

## 5. Flujos alternativos

| ID | Condición y recorrido |
| --- | --- |
| A1 | La convocatoria efectiva difiere de la prevista para el Acta. Se aplica la elegida cuando es válida; la previsión permanece independiente y no genera participaciones para los demás alumnos. |
| A2 | Ya existe una participación equivalente. Se recupera y se incorpora únicamente un hecho nuevo y válido; la solicitud repetida no crea otro `AlumnoActaConvocatoria`. |
| A3 | Solo se registra la intención o la inscripción. La admisión, presentación y Resultado quedan sin afirmar hasta que existan hechos que los sustenten. |
| A4 | Se comunica admisión provisional, definitiva o no admisión. Se conserva la situación respaldada por la fuente aplicable y su fecha, sin cambiar por ello el Resultado académico. |
| A5 | Existen varios lugares oficiales. Se conserva el lugar asignado y, si después difiere, el efectivamente utilizado, sin sustituir uno por otro. |
| A6 | Se comunica presentación o no presentación. Se comprueba su relación con la convocatoria y se conserva como hecho propio; no se genera artificialmente un Resultado. |
| A7 | Se trata de una convocatoria posterior para el mismo `AlumnoActa`. Se crea otra participación y se conserva íntegra la anterior. |
| A8 | Una incidencia justificada afecta a inscripción, admisión, documentación, tasa, fecha o lugar. Se registra con su contexto y se aplica la regla funcional pertinente sin borrar los hechos previos. |

## 6. Excepciones e interrupciones

| ID | Motivo y efecto |
| --- | --- |
| E1 | El Titulo no exige ese Examen o la convocatoria no corresponde al Titulo: no se consolida la participación solicitada. |
| E2 | La convocatoria candidata indicada no es válida o aplicable en el contexto, ámbito o vigencia requeridos, y ninguna candidata identificada permite continuar: se comunica la incompatibilidad sin constituir participación. |
| E3 | El Plazo aplicable está cerrado o no se cumple una condición administrativa obligatoria: se impide el hecho que dependa de ella, conservando solo los hechos anteriores válidos. |
| E4 | Falta evidencia documental o acreditación de la tasa oficial exigible para la actuación: no se afirma su cumplimiento; la acreditación especializada o gestión económica se resuelve en su ámbito propio según la Configuracion aplicable. |
| E5 | El lugar asignado o utilizado no pertenece a los lugares válidos cuando se exige pertenencia: no se conserva como lugar válido. |
| E6 | Se solicita una transición incoherente o una duplicación: se comunica la causa y se conserva el histórico previo. |
| E7 | Falta autorización efectiva: no se realiza la actuación protegida; la denegación de acceso no se confunde con invalidez académica. |

## 7. Postcondiciones

En éxito, el `AlumnoActaConvocatoria` representa a un único `AlumnoActa` en una convocatoria efectiva identificada y conserva exclusivamente los hechos comprobados en ese momento y sus Fechas, condiciones y procedencia pertinentes. Una convocatoria posterior no sobrescribe la anterior. Ni la participación, ni la inscripción, ni la admisión, ni la presentación implican Resultado, superación u obtención del Titulo.

En rechazo o interrupción, no se atribuye una participación válida ni se borra una anterior. Se comunica el motivo funcional o de autorización sin transformar una declaración no acreditada en hecho consolidado.

## 8. Reglas, requisitos y trazabilidad

| Fuente | Aplicación |
| --- | --- |
| `RF-EVA-004`, `RN-EVA-006` | Participación individual mediante `AlumnoActaConvocatoria` respecto de la convocatoria efectiva. |
| `RF-EVA-005`, `RN-EVA-007` | Condiciones oficiales, temporales, territoriales, administrativas, normativas y de lugar. |
| `RF-EVA-006`, `RN-EVA-009` | Previsión del Acta separada de participaciones individuales históricas. |
| `RN-EVA-010` | Lugar oficial disponible, asignado y efectivo diferenciados. |
| `RN-EVA-005` | Estado administrativo separado de Resultado. |
| `PRC-006` | Inscripción, admisión, presentación, incidencia, tasa y documentos se tratan según su significado; histórico funcional propio. |
| `PRC-013`, `PRC-015` | Cuando correspondan, la acreditación especializada y los hechos económicos se gestionan por separado; una tasa oficial no activa por sí sola el circuito económico interno. |
| `PRC-007` | Consume los hechos cuando corresponda para determinar la situación académica; no constituye este objetivo. |
| `RF-EVA-001`, `RN-EVA-001` | Determinar si el Titulo exige Examen, sin modificar su definición general. |
| `RF-NOR-001/002`, `RN-NOR-001/002/003/004` | Determinar vigencia y ámbito de la Normativa aplicable y conservar su referencia histórica cuando la condición dependa de ella. |
| `RF-CAL-001/002/003`, `RN-CAL-001/002/003/004` | Conservar Fechas funcionales, distinguir las oficiales de las organizativas y respetar variaciones individuales justificadas. |
| `RF-DOC-001/002`, `RN-DOC-001/002/007` | Comprobar y vincular el Documento exigible al hecho concreto; su mera existencia no acredita aceptación ni cumplimiento. |
| `RF-ECO-003`, `RN-ECO-003/004` | Distinguir la tasa oficial del precio del curso y su destinatario cuando sea condición de participación. |
| `RF-ECO-009`, `RN-ECO-011`, `PRC-015` | Utilizar la referencia o acreditación de una tasa satisfecha fuera del circuito interno sin crear contabilidad artificial. |
| `RF-SEG-001`, `RN-SEG-001` | Comprobar autorización efectiva para la operación protegida sin sustituir la validación funcional. |
| `RF-AUD-001`, `RN-AUD-001/002` | Conservar la procedencia y el significado histórico de la participación con independencia de Auditoria. |

Las referencias de `PRC-006 §§11–12` relativas a Resultados posteriores se mantienen condicionadas al proceso que los registre; no introducen un Resultado dentro de este caso. Las reglas específicas de transición dependen del hecho solicitado y de las condiciones oficiales aplicables: no se establece un catálogo cerrado de Estados ni se infiere un hecho futuro por el anterior.

## 9. Auditoría, comunicaciones y dominio

Se conserva el histórico funcional de la participación y la trazabilidad de actuaciones protegidas según las reglas de Auditoria aplicables; Auditoria no sustituye la inscripción, admisión, evidencia, Fechas ni la situación individual. El caso comunica al Gestor el desenlace; una comunicación externa independiente se realizará conforme a `PRC-014` cuando proceda, sin asumirla automáticamente.

Conceptos centrales: `AlumnoActa`, `Titulo`, `Examen`, `TituloConvocatoriaExamen`, `AlumnoActaConvocatoria`, `LugarExamen`, Fecha, Plazo, Documento, Estado, Pago, Normativa y Resultado. El último se menciona solo para delimitar frontera y procedencia futura.

## 10. Correspondencia UML canónica

**Use Case:** `Gestionar la participación en una convocatoria de Examen`.

**Documentation:** «Permite al Gestor gestionar la participación individual de un AlumnoActa en la convocatoria oficial de Examen efectivamente utilizada, comprobando las condiciones aplicables y conservando sus hechos administrativos e histórico funcional sin inferir el Resultado académico.»

**Actor:** reutilizar `Gestor` y su descripción general de `CU-000 §9.5 bis`.

**Asociación:** `Gestor — Gestionar la participación en una convocatoria de Examen`. Documentation: «El Gestor inicia y desarrolla la gestión de una participación individual en una convocatoria de Examen dentro de su ámbito de autorización efectiva.»

No se confirma `<<include>>`, `<<extend>>`, otro actor ni UCD individual. La guía `CU-016-Implementacion-Visual-Paradigm.md` prepara el Actor reutilizado, el Use Case y su Association; su materialización y contraste esperan una vista UCD útil, sin crear un diagrama individual aislado. `DA-015` y `DS-015` se justifican por las decisiones administrativas y el orden entre verificación, conservación y respuesta. Sus guías operativas separadas están preparadas y ambos diagramas tienen el contraste material de imagen y XMI cerrado; la revisión funcional y documental queda cerrada.

## 11. Criterios de aceptación

1. La convocatoria efectiva puede diferir de la previsión del Acta sin modificar otras participaciones.
2. La misma solicitud no duplica una participación; distintas convocatorias conservan historias separadas.
3. La inscripción, admisión, presentación y Resultado se interpretan como hechos distintos.
4. Plazos, ámbito, Normativa, Documento, tasa y lugar se validan cuando condicionan la actuación concreta.
5. La no presentación no se representa mediante un Resultado académico inventado.
6. La evolución posterior no altera retroactivamente el contexto histórico de una participación anterior.
7. El acceso autorizado no sustituye la validez funcional y una denegación de acceso no altera los hechos anteriores.

## 12. Revisión formal y estado

La revisión documental de `CU-000 §25` se ha realizado por bloques, en contraste con `PRC-006 §§8–12`, `RF-000`, `DOM-002`, `DOM-003`, `NOM-001`, `NOM-002` y los diagramas derivados:

| Criterios de `CU-000 §25` | Comprobación documental | Resultado |
| --- | --- | --- |
| 1–17 · Objetivo y recorridos | Objetivo individual, Gestor, alcance, inicio, precondición de convocatoria candidata, flujo, alternativas, excepciones y efectos diferenciados. La coherencia antecede a la confirmación; la no admisión válida se conserva. | Conforme en el documento. |
| 18–25 · Fuentes y responsabilidades | Requisitos, reglas y dominio trazados por su ámbito; histórico funcional distinto de Auditoria; comunicación al Gestor y proceso externo separados. | Conforme en el documento. |
| 26–34 · Relaciones y nivel | Association simple justificada; sin `<<include>>`, `<<extend>>`, otros actores, clases técnicas ni traslado automático desde el histórico. | Conforme en el documento. |
| 35–43 · UML y diagramas | UCD individual evaluado y no exigido; DA-015 y DS-015 justificados y contrastados con imagen/XMI. Nombre y `Documentation` del Use Case y Association definidos; reutilización de Gestor preparada. | Definición conforme; materialización del Use Case y Association diferida a una vista UCD útil. |
| 44–48 · Catálogo y evolución | Índice general, estado 1.0 Consolidado, nombres del dominio y continuidad de identidad revisados. Las condiciones oficiales concretas determinarán cada transición, sin catálogo cerrado de Estados inventado. | Conforme; contraste del Use Case y Association diferido a la futura vista UCD. |

El contraste con `NOM-002 §31.4.1` confirma que `Gestor` debe reutilizarse desde `Model Explorer → Actores`, conservando su `Documentation` general. La guía `CU-016-Implementacion-Visual-Paradigm.md` recoge el nombre y la descripción exactos de los tres elementos. La separación de registro de Resultado y cierre de Acta procede de `PRC-006`, `PRC-007` y `PRC-017`.

**Estado: 1.0 — Consolidado.** La revisión documental y los contrastes materiales de DA-015/DS-015 están completados. La revisión final confirma la coherencia de la unidad funcional frente a CU-000, DA-000, DS-000, PRC-006, RF-000, DOM-002 y DOM-003, las convenciones de NOM-002, los criterios de Documentation y guías de NOM-004 y la separación documental de ARQ-000. Se consolida conforme a NOM-001 §§13.4/13.7. La construcción y contraste del Use Case y su Association en una vista UCD útil permanecen como pendientes de implementación; no impiden utilizar esta especificación funcional como referencia vigente. CU-017 mantiene separado el registro de Resultados de Examen. Ninguna condición concreta de convocatoria se presupone satisfecha por la consolidación documental.

## 13. Independencia de convocatoria y lugar — 2026-11-22

El catálogo de lugares se amplía según las necesidades de las Actas y las participaciones y permite reutilizar identidades. No se exige precargar todos los lugares ni mantener una relación exhaustiva de sedes por convocatoria. La convocatoria y el lugar previstos del Acta son opcionales y modificables por el Gestor sin historial obligatorio de sus previsiones anteriores. Cada participación conserva su convocatoria y lugar propios; cambiar la previsión no los modifica, y otra convocatoria real se registra como otra participación sin borrar la anterior ni sus Resultados. La validez de un lugar para una convocatoria se comprueba con la información oficial o evidencia pertinente; no se deduce de su mera presencia en el catálogo. Lugar físico y Administración convocante no son equivalentes. No se reconoce automáticamente un aprobado parcial por coincidencia de lugar o territorio.

Un cambio de convocatoria del alumno se conserva como otra participación real, no sobrescribiendo la anterior. Si cambia asignación/utilización dentro de la misma participación, se mantiene la exigencia de conservar ambos hechos cuando sean distintos; este bloque no afirma que una única FK resuelva ese historial. La decisión de presentarse en otro lugar no concede por sí sola permisos de edición al alumno o instructor. Se mantienen actores y controles vigentes.
