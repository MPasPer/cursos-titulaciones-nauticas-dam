# CU-018 — Registrar una revisión de Resultado de Examen

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-018 — Registrar una revisión de Resultado de Examen |
| **Identificador** | `CU-018` |
| **Versión** | 1.2 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-09-29 |
| **Última revisión** | 2026-11-15 |
| **Descripción** | Conserva una revisión o rectificación acreditada de un Resultado o dato evaluativo de Examen previo, con identidad y evolución trazables dentro de su participación de origen. |
| **Documentos relacionados** | `CU-000` · `CU-016` · `CU-017` · `DA-017` · `RF-000` · `DOM-002` · `DOM-003` |
| **Dependencias** | `RF-EVA-008` · `RN-EVA-013` · `DOM-003 §8.30` |
| **Palabras clave** | Examen, revisión, rectificación, Resultado, procedencia, histórico, AlumnoActaConvocatoria |

---

## Índice

1. [Objetivo e identificación](#1-objetivo-e-identificación)
2. [Alcance y fronteras](#2-alcance-y-fronteras)
3. [Disparador y precondiciones](#3-disparador-y-precondiciones)
4. [Flujo principal](#4-flujo-principal)
5. [Alternativas](#5-alternativas)
6. [Excepciones](#6-excepciones)
7. [Postcondiciones](#7-postcondiciones)
8. [Fuentes y trazabilidad](#8-fuentes-y-trazabilidad)
9. [Correspondencia UML y diagramas](#9-correspondencia-uml-y-diagramas)
10. [Criterios de aceptación y revisión](#10-criterios-de-aceptación-y-revisión)

---

## 1. Objetivo e identificación

El Gestor solicita registrar una actuación de revisión o rectificación acreditada sobre un Resultado o dato evaluativo de Examen ya producido. El Sistema comprueba su fuente, el antecedente afectado y la participación de origen, y conserva qué dato existía, qué actuación se produjo y qué dato resulta válido posteriormente. La actuación puede confirmar el dato previo sin modificarlo.

| Campo | Valor |
| --- | --- |
| Grupo | `CU-07-examenes` |
| Actor principal | `Gestor`, para el registro manual bajo autorización efectiva |
| Actor secundario | Ninguno confirmado; un órgano o responsable puede constituir procedencia de la resolución sin interactuar directamente con el Sistema |
| Resultado funcional | Revisión trazable registrada, revisión idéntica existente informada o impedimento comunicado sin perder antecedentes válidos |

El Gestor corresponde al anterior Personal de gestión y se reutiliza como responsable del registro manual. Esta decisión de análisis no atribuye al Gestor competencia universal para decidir calificaciones ni resolver alegaciones oficiales.

## 2. Alcance y fronteras

Incluye identificar el Resultado o dato evaluativo afectado, su nivel general, módulo o materia y su AlumnoActaConvocatoria, recuperar la evolución anterior, registrar naturaleza de la actuación, Fecha, órgano, responsable o procedencia, motivo y Documento o evidencia cuando sean necesarios, comprobar duplicación y coherencia, y conservar la evolución sin crear un intento nuevo.

**Configuracion y contexto histórico.** Resolver la Configuracion pertinente de la Empresa mediante DC-002 §§14.2.2/14.3.1, incluida evaluacion.modalidad_registro_resultados cuando resulte necesaria para interpretar el seguimiento utilizado. Distinguir la modalidad y las condiciones conservadas del hecho revisado de las condiciones operativas aplicables a su registro actual. Una modalidad posterior sólo final no elimina un parcial anterior ni impide por sí sola su revisión legítima; tampoco obliga a crear o completar otros parciales. Una modalidad detallada posterior no reconstruye el pasado con requisitos nuevos. El registro sólo puede continuar si el objetivo y efecto están soportados, autorizados y suficientemente determinados. Cuando el uso necesite un valor de configuración, su ausencia no admitida o invalidez impide continuar por la excepción de evolución no reconstruible; no se sustituye silenciosamente por otro nivel o un valor inventado. Las reglas y fuentes de la evaluación conservan su autoridad. No se añade un interruptor de revisión ni un parámetro de nota por defecto.

Cada actuación se refiere a un contexto individual y un ámbito evaluativo identificable. Una misma resolución que afecta a varios alumnos o Resultados puede respaldar varias actuaciones individuales relacionadas con la misma fuente; no se fusionan los hechos académicos ni se presupone un tratamiento masivo.

Una revisión puede confirmar el dato previo. Una rectificación puede modificar un Resultado o un dato evaluativo como el derivado de una corrección administrativa o anulación de pregunta cuando su efecto esté acreditado. El Sistema registra el efecto respaldado por la fuente y comprueba la compatibilidad con los niveles que deban relacionarse; no inventa una nueva calificación ni recalcula resultados por una regla no definida.

Quedan fuera presentar o tramitar una alegación pendiente, resolverla por cuenta del organismo competente, generar una decisión académica, registrar el Resultado inicial (`CU-017`), crear una nueva participación (`CU-016`), reconocer aprobados parciales en otra convocatoria, determinar globalmente la situación académica, cerrar el Acta y otorgar el Titulo. Una corrección de la propia actuación de revisión registrada necesitará conservar su evolución, sin editarla destructivamente; ese mantenimiento no se absorbe como alta inicial de esta actuación.

## 3. Disparador y precondiciones

**Disparador:** el Gestor dispone de una actuación de revisión o rectificación acreditada cuyo efecto necesita conservarse sobre un antecedente evaluativo existente.

**Precondiciones:** existen una AlumnoActaConvocatoria identificable y el Resultado o dato evaluativo previo al que se refiere la actuación. El Gestor dispone de identidad y contexto verificables. La autorización efectiva, suficiencia de la fuente, pertenencia del elemento y coherencia temporal y evaluativa se comprueban durante el recorrido.

## 4. Flujo principal

1. El Gestor identifica la participación, el elemento evaluativo afectado y solicita registrar la revisión.
2. El Sistema recupera el antecedente, sus revisiones y las condiciones históricas aplicadas; resuelve la Configuracion pertinente de la Empresa para este registro, manteniendo separados hecho, ámbito y contexto temporal.
3. El Gestor indica la actuación acreditada, su Fecha funcional, procedencia, motivo, soporte y dato posterior o confirmación del dato previo, según corresponda.
4. El Sistema comprueba autorización efectiva, pertenencia del Resultado o dato a la participación y suficiencia de la fuente.
5. El Sistema comprueba si la misma actuación ya está conservada y si puede reconstruirse coherentemente la evolución respecto del antecedente afectado. La Fecha de registro no sustituye la Fecha funcional ni decide por sí sola qué dato debe ser vigente.
6. El Sistema prepara la confirmación del dato previo o la rectificación acreditada y comprueba su compatibilidad con los niveles y condiciones aplicables al hecho revisado. La modalidad actual no exige parciales ficticios ni elimina antecedentes parciales legítimos.
7. El Sistema presenta la actuación, el antecedente y el efecto comprobado al Gestor; este confirma el registro.
8. El Sistema conserva la revisión con identidad funcional propia, su origen, dato previo y posterior, Fechas, procedencia y soporte necesarios. Mantiene los antecedentes y las condiciones aplicadas suficientes para interpretar el dato válido posterior, distinguiendo contexto histórico de Configuracion del registro actual sin duplicar la participación ni el elemento evaluativo.
9. El Sistema comunica la actuación registrada y su efecto, sin afirmar superación global ni obtención del Titulo.

## 5. Alternativas

| ID | Condición y recorrido |
| --- | --- |
| A1 | La actuación confirma el dato anterior. Se conserva la identidad y evidencia de la revisión sin inventar una modificación académica. |
| A2 | La actuación rectifica el dato anterior. Se conserva el vínculo entre dato previo, actuación y dato posterior acreditado, sin pérdida histórica. |
| A3 | Afecta a un módulo o materia. Se comprueba el elemento concreto y que su participación de origen coincide con la de la revisión. |
| A4 | La misma actuación y efecto ya están conservados. Se informa de su existencia sin duplicarlos. |
| A5 | Hay revisiones sucesivas. Se preservan y se comprueba la evolución aplicable; una recepción tardía no sobrescribe automáticamente el dato vigente. |
| A6 | Una resolución tiene varios destinatarios o ámbitos. La fuente se reutiliza para las actuaciones individuales pertinentes, cada una con antecedente y efecto propios. |

## 6. Excepciones

| ID | Motivo y efecto |
| --- | --- |
| E1 | Falta autorización efectiva: se impide el registro protegido y se preservan los antecedentes. |
| E2 | El elemento afectado pertenece a otra participación, AlumnoActa o ámbito: no se atribuye la revisión al contexto incorrecto. |
| E3 | La fuente o evidencia no permite conocer la actuación o su efecto: se comunica la insuficiencia sin inventar dato posterior. |
| E4 | Se vuelve a identificar la misma actuación con un efecto distinto: no se sobrescribe; se comunica la discrepancia y la necesidad de resolver su evolución trazable. |
| E5 | No puede reconstruirse la relación entre antecedente y efecto, faltan condiciones históricas esenciales, una Configuracion necesaria es inválida/no resoluble o existe contradicción con los niveles aplicables: no se aplica un cambio incoherente ni se destruye la información anterior. |

## 7. Postcondiciones

En éxito, puede reconstruirse qué actuación se produjo sobre qué antecedente, dentro de qué participación, con qué procedencia y qué efecto válido tuvo. Si confirmó el dato previo, este permanece; si lo rectificó, el dato anterior sigue siendo interpretable. El registro no constituye otro intento ni otra AlumnoActaConvocatoria y no altera hechos de otras convocatorias.

En duplicado idéntico, no se genera otra revisión. En impedimento, no se incorpora una evolución inválida ni se pierden antecedentes válidos. El histórico funcional permanece diferenciado de la Auditoria técnica de la operación. Se conservan las condiciones históricas y de registro relevantes; un cambio de Configuracion no recalcula de oficio la valoración revisada.

## 8. Fuentes y trazabilidad

| Fuente | Aplicación |
| --- | --- |
| `RF-EVA-008`, `RN-EVA-013` | Conservar revisión, alegación resuelta o rectificación y evolución entre dato previo y posterior cuando sea funcionalmente relevante. |
| `RF-EVA-007`, `RN-EVA-011` | Mantener el origen inequívoco en AlumnoActaConvocatoria. |
| `RN-EVA-012` | Preservar hechos y Resultados sucesivos sin sobrescritura. |
| `DOM-003 §8.30` | Identidad de revisión, efecto general o parcial, confirmación sin cambio y fuente común para actuaciones individuales. |
| `DOM-003 §§8.19–8.22` | Respetar ámbito general, módulos y materias y su coherencia exigible. |
| `CU-016`, `CU-017` | Delimitar participación y registro inicial, sin convertir la dependencia contextual en una relación UML. |
| `RN-AUD-001/005/008` | Reconstrucción histórica y trazabilidad, sin reducir la revisión a una anotación técnica de Auditoria. |
| RF-CFG-001/002/004; RN-CFG-001/002/008; DC-002 §§14.2.2/14.3.1 | Resolver configuración por uso, exigibilidad contextual y condiciones conservadas, sin reemplazar la evaluación histórica por la modalidad actual. |

CU-019 cubre las condiciones generales de obtención de Titulo; no absorbe esta actuación individual sobre un antecedente evaluativo. La selección responde a un objetivo autónomo con antecedente y efecto definidos, no a la continuidad numérica de procesos.

## 9. Correspondencia UML y diagramas

**Use Case:** `Registrar una revisión de Resultado de Examen`.

**Documentation exacta:** Permite al Gestor registrar una revisión o rectificación acreditada de un Resultado o dato evaluativo de Examen previo, conservando su participación de origen, la actuación y la evolución entre el dato anterior y el válido posterior sin generar un nuevo intento ni perder antecedentes.

**Actor:** reutilizar `Gestor` con la Documentation general de CU-000 §9.5 bis.

**Association:** `Gestor — Registrar una revisión de Resultado de Examen`. **Documentation exacta:** El Gestor identifica el antecedente, aporta la actuación acreditada y confirma su registro dentro de su ámbito de autorización efectiva.

No se confirma include, extend ni otro Actor. La guía CU §5 acredita su materialización y consolidación en la vista temática de Examen; esa representación se conserva sin cambios de Use Case o Association. `DA-017` se justifica por procedencia, duplicación, compatibilidad del antecedente y las ramas de confirmación o rectificación. No se reserva DS-016: con las fuentes actuales no se ha confirmado una colaboración temporal adicional que aporte valor suficiente.

## 10. Criterios de aceptación y revisión

1. Cada revisión pertenece a una participación y al elemento evaluativo correcto.
2. Puede confirmarse el dato previo sin inventar una modificación.
3. Una rectificación conserva dato previo, actuación, fuente y dato posterior.
4. Una revisión no constituye otro intento ni otra participación.
5. La misma actuación idéntica no se duplica y una divergencia no sobrescribe su histórico.
6. Los niveles que deban relacionarse mantienen coherencia; la recepción tardía no decide automáticamente vigencia.
7. Una fuente compartida no fusiona los hechos individuales afectados.
8. El registro no resuelve por sí mismo una alegación ni otorga el Titulo.

**Revisión documental formal de 2026-09-30 — CU-000 §25:** se han evaluado los 48 criterios según su aplicabilidad.

| Criterios | Comprobación y resultado |
| --- | --- |
| 1–10 | Objetivo autónomo de registro de una actuación acreditada; Gestor externo, sin autorización universal; alcance distinto de participación, Resultado inicial y resolución de alegaciones. Conforme. |
| 11–17 | Disparador y precondiciones separados de comprobaciones; flujo, alternativas, excepciones y postcondiciones compatibles con registro, existencia idéntica e impedimento. Conforme. |
| 18–25 | RF-EVA-007/008, RN-EVA-011/012/013, DOM-003 §§8.19–8.22 y §8.30 sustentan origen, niveles y evolución; RN-AUD-001/005/008 conserva la separación entre histórico funcional y Auditoria. No se crea un proceso independiente ni se copia íntegramente una fuente. Conforme. |
| 26–30 | Dependencias contextuales de CU-016/CU-017 diferenciadas de UML. Include y extend no se utilizan porque no están justificados. Conforme; requisitos sobre relaciones inexistentes no aplican. |
| 31–34 | Independencia de tecnologías y estrategia física de versionado. No se incorpora documentación histórica como autoridad ni se exige consultarla. Conforme; incorporación histórica no aplicable. |
| 35–42 | UCD diferido a vista temática útil; DA-017 justificado y contrastado; DS evaluado sin colaboración adicional confirmada. Reutilización de Gestor y Documentation preparada en guía. La unicidad material del Use Case y Association se comprobará al construir esa vista; no se declara contraste UCD realizado. |
| 43–48 | Propagación a DA y guías, índices e inventario; versión, estado, terminología e identidad conservados. No quedan cuestiones abiertas que impidan interpretar este objetivo. Conforme; modificación de un CU previamente consolidado no aplicable a esta primera consolidación. |

La revisión se ha contrastado con NOM-001 §§13.4/13.7 y §14, NOM-002 §24, NOM-004 §§10–10.3 y ARQ-000 §§2.4–2.7. Las alternativas no crean una participación nueva, no fusionan antecedentes individuales ni hacen depender el histórico de Auditoria. El detalle técnico de comparación de identidades y conservación se resolverá en diseño posterior, sin alterar estas obligaciones funcionales.

**Contraste de DA-017 cerrado:** la imagen revisada y `fav(20260929-225832).xmi` mantienen 24 nodos y 31 flujos conformes. La Documentation de «Comunicar impedimento» ya coincide con la definición. No se requieren cambios adicionales en Visual Paradigm para este Activity Diagram.

**Estado: 1.2 — Consolidado.** Coordinación funcional compatible de Configuracion: fuente y guía CU conservan su cierre; el Use Case y la Association ya están materializados conforme a la guía CU §5. DA-017 y su guía 1.2 Consolidados: coordinación cerrada con fav(9).xmi, cuatro comentarios corregidos y 27 descripciones/HTML conformes. Se conservan estructura y geometría. Registro de contraste y revisión compatible en DA-017 §6.


**Revisión compatible 2026-11-15.** Contrato, excepciones, fuentes y efectos revisados con DC-002, CU-017 y DC-015 §3.1. Comprobados documentalmente: sólo general sin parciales, parcial histórico con modalidad actual final, detalle posterior sin reconstrucción ficticia, configuración esencial inválida y fuente insuficiente. Se conservan Actor, objetivo y frontera; registrar no decide una alegación. Documentation de Use Case/Association sin cambios. No implementación, versión ejecutable o nuevo contraste material acreditados.


**Cierre compatible 2026-11-15:** **Situación vigente — 2026-11-15:** coordinación de Configuracion en CU-018/DA-017 cerrada: fav(9).xmi confirma cuatro comentarios actualizados y **27 descripciones/HTML conformes**. Se conservan 24 nodos, dos particiones, 31 flujos, guardas, pertenencias y geometría. CU/DA y guías 1.2 Consolidados; DC-002 1.17 coordina consumo. Sin cambios adicionales necesarios en Visual Paradigm. Inventario §26.693; plan §219.

El contraste material DA-017 §6 confirma el consumo ya precisado en este caso. No cambios del Use Case o su Association ni nueva exportación pendiente del alcance. Condiciones técnicas conservan sus pendientes antes de uso real.
