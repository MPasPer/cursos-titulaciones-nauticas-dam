# CU-017 — Registrar resultado de Examen

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | CU-017 — Registrar resultado de Examen |
| **Identificador** | `CU-017` |
| **Versión** | 1.2 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-09-29 |
| **Última revisión** | 2026-11-14 |
| **Descripción** | Registra un Resultado académico de Examen en el nivel evaluativo aplicable y conserva su procedencia respecto de la participación individual que lo originó. |
| **Documentos relacionados** | `CU-000` · `CU-016` · `DA-016` · `PRC-006` · `PRC-007` · `PRC-017` · `RF-000` · `DOM-002` · `DOM-003` |
| **Dependencias** | `CU-000` · `RF-EVA-003/007/008` · `RN-EVA-011/012/013` · `DOM-003` |
| **Palabras clave** | Examen, Resultado, AlumnoActaConvocatoria, AlumnoExamenModulo, AlumnoExamenMateria, procedencia, histórico |

---

**Situación vigente — 2026-11-14:** coordinación de Configuracion de CU-017/DA-016 y CU-047/DA-046 cerrada tras confirmar fav(20261114-191637).xmi: seis comentarios corregidos y **54 descripciones conformes en texto/HTML**. DA-016 conserva 26 nodos/34 flujos/15 guardas; DA-046, 22 nodos/26 flujos/10 guardas. Fuentes CU/DA y guías DA **1.2 Consolidadas**, revisión compatible cerrada; sin otro cambio de Visual Paradigm. Siguiente: coordinar recursos/economía y delimitar registro de combustible. Inventario §26.655; plan §181.

## Índice

1. [Objetivo e identificación](#1-objetivo-e-identificación)
2. [Alcance y fronteras](#2-alcance-y-fronteras)
3. [Disparador y precondiciones](#3-disparador-y-precondiciones)
4. [Flujo principal](#4-flujo-principal)
5. [Flujos alternativos](#5-flujos-alternativos)
6. [Excepciones](#6-excepciones)
7. [Postcondiciones](#7-postcondiciones)
8. [Fuentes y trazabilidad](#8-fuentes-y-trazabilidad)
9. [Correspondencia UML y diagramas derivados](#9-correspondencia-uml-y-diagramas-derivados)
10. [Criterios de aceptación y pendientes](#10-criterios-de-aceptación-y-pendientes)
11. [Revisión documental](#11-revisión-documental)

---

## 1. Objetivo e identificación

El `Gestor` solicita conservar un Resultado académico de Examen para un `AlumnoActa` en el contexto de la `AlumnoActaConvocatoria` que originó el hecho evaluativo. El Sistema comprueba la procedencia, el nivel de detalle exigible y la coherencia con los datos ya conservados, y registra el Resultado sin confundirlo con el Estado administrativo de participación.

| Campo | Valor |
| --- | --- |
| Grupo | `CU-07-examenes` |
| Actor principal | `Gestor`, para el registro manual ordinario bajo autorización efectiva |
| Actor secundario | Ninguno confirmado: el organismo competente puede ser la fuente del Resultado sin intervenir directamente en el Sistema |
| Resultado funcional | Resultado inicial conservado en su nivel evaluativo y participación de origen, o impedimento comunicado sin alterar antecedentes válidos |

El Actor histórico «Personal de gestión» corresponde al actual `Gestor`, conforme a la aclaración del responsable del proyecto de 2026-09-29. Se reutiliza su identidad general para el registro manual ordinario. Esta confirmación no establece que toda publicación oficial se introduzca manualmente. La procedencia externa se conserva como dato o evidencia; una futura integración deberá justificarse por fuentes propias.

## 2. Alcance y fronteras

Incluye identificar la participación individual y el hecho evaluativo, determinar si el Resultado se registra a nivel general, de módulo o de materia según la estructura aplicable, comprobar fuente y contexto, conservar las Fechas funcionales y la procedencia, evitar duplicaciones e incoherencias entre niveles y comunicar el registro efectuado.

**Modalidad efectiva de Empresa.** Resolver la modalidad de registro desde Configuracion conforme a [DC-002 §14.3.1](../../07-diseno/DC-diagramas-clases/DC-002-Organizacion-y-Configuracion.md), comprobando compatibilidad con el Examen y su fuente. Se admiten sólo final, por módulos, por materias o combinado compatible según el contexto. La opción de Empresa no rebaja exigencias propias de la evaluación; una modalidad esencial ausente, inválida o incompatible impide este registro sin inventar resultados. Las condiciones aplicadas se conservan cuando sean necesarias para interpretar el hecho; los cambios posteriores no reescriben resultados anteriores.

El nivel general es suficiente cuando no se exige desglose. El detalle por `AlumnoExamenModulo` o `AlumnoExamenMateria` se utiliza únicamente cuando lo requiere la evaluación o el seguimiento de aprobados parciales. Si coexisten varios niveles, deberán ser compatibles conforme a la regla aplicable. Un Resultado de otra convocatoria no sustituye el anterior.

«Registro inicial» se refiere a cada hecho evaluativo y ámbito concreto, no a la primera operación sobre toda la participación. La búsqueda de duplicados distingue el Resultado general, cada módulo y cada materia aplicables. Registrar por primera vez el Resultado de otro módulo o materia en la misma convocatoria es un alta independiente válida si está acreditada y es coherente con los demás niveles; modificar un Resultado ya conservado para ese mismo hecho y ámbito pertenece a revisión o rectificación. No se autorizan varios hechos independientes para el mismo módulo o materia dentro de una participación sin una necesidad funcional adicional justificada.

Quedan fuera gestionar inscripción, admisión o presentación (`CU-016`), crear convocatorias oficiales, realizar el Examen, decidir una revisión, alegación o rectificación de un Resultado ya válido, aplicar un aprobado parcial anterior a otra convocatoria, determinar globalmente la situación académica (`PRC-007`), cerrar el Acta (`PRC-017`) y otorgar el Titulo. Esos objetivos no se convierten automáticamente en relaciones UML entre casos.

## 3. Disparador y precondiciones

**Disparador:** el Gestor dispone de un Resultado de Examen que debe incorporarse al recorrido académico de una participación identificada.

**Precondiciones:** existe un `AlumnoActa` y una `AlumnoActaConvocatoria` identificables para una convocatoria oficial y puede determinarse la estructura de Examen aplicable. La identidad y el contexto de acceso del Gestor son verificables. La autorización efectiva, la autenticidad o suficiencia de la fuente, la atribución del Resultado y su coherencia se comprueban durante la actuación; no se presuponen por existir participación, admisión o presentación.

## 4. Flujo principal

1. El Gestor identifica la participación individual y solicita registrar el Resultado recibido o acreditado.
2. El Sistema recupera el `AlumnoActa`, la convocatoria efectiva, la estructura evaluativa aplicable, la modalidad efectiva de Configuracion de la Empresa y los Resultados anteriores pertinentes para comprobar procedencia y duplicación.
3. El Gestor indica el Resultado, su fuente, Fecha funcional y ámbito evaluativo: Examen general, módulo o materia según corresponda.
4. El Sistema comprueba la autorización para esta actuación, la pertenencia del hecho al `AlumnoActaConvocatoria` indicado, la fuente y la correspondencia entre el ámbito evaluativo y la estructura del Examen.
5. El Sistema comprueba si ya existe el mismo hecho evaluativo y la coherencia de los niveles aplicables bajo la modalidad configurada compatible. Sólo final no exige detalle no utilizado; las modalidades detalladas o combinada exigen lo que corresponda a su estructura y fuente.
6. El Sistema presenta al Gestor el Resultado y su procedencia verificados para su confirmación.
7. El Gestor confirma el registro del hecho evaluativo concreto.
8. El Sistema conserva el Resultado en el nivel aplicable con su referencia inequívoca a la participación de origen, Fecha y soporte necesarios, sin sobrescribir Resultados de otras convocatorias ni transformar el Estado administrativo en Resultado.
9. El Sistema comunica el Resultado registrado y el contexto al que pertenece, sin afirmar por ello superación global, cumplimiento de todas las condiciones ni obtención del Titulo.

## 5. Flujos alternativos

| ID | Condición y recorrido |
| --- | --- |
| A1 | Solo existe Resultado general suficiente. Se conserva ese nivel sin generar registros de módulos o materias inexistentes. |
| A2 | La estructura exige Resultados por módulos. Se conservan únicamente los módulos evaluados con su correspondencia a la participación; los demás no se consideran automáticamente no superados. |
| A3 | La estructura exige detalle por materias. Se conservan las materias evaluadas con el nivel necesario; la ausencia de una materia no se transforma en Resultado desfavorable. |
| A4 | Modalidad Combinado compatible: coexisten Resultado general y detalle parcial acreditados. Se comprueba su coherencia conforme a la evaluación aplicable antes de conservarlos, sin generar un nivel a partir de otro automáticamente. |
| A5 | El mismo `AlumnoActa` tiene Resultado en otra convocatoria. Se mantiene cada Resultado vinculado a su participación de origen sin sustituir el anterior. |
| A6 | El mismo hecho y Resultado ya están conservados con procedencia válida. Se informa de su existencia y no se crea un duplicado. |

## 6. Excepciones

| ID | Motivo y efecto |
| --- | --- |
| E1 | No puede acreditarse que el Resultado corresponde al `AlumnoActa`, la participación o el ámbito evaluativo indicados: no se atribuye a otro contexto. |
| E2 | Falta fuente o evidencia exigible, o esta no permite interpretar el Resultado: se comunica la insuficiencia sin inventar una valoración académica. |
| E3 | Los Resultados general, de módulo o de materia que deben guardar coherencia se contradicen: no se consolida la combinación incompatible. |
| E4 | Se propone sustituir un Resultado anterior mediante revisión o rectificación: se conserva el antecedente y se remite a la actuación de revisión con trazabilidad propia, sin registrar un intento ficticio. |
| E5 | Falta autorización efectiva: se impide la operación protegida sin alterar Resultados previamente conservados. |

## 7. Postcondiciones

En éxito, el Resultado pertenece al `AlumnoActa` y al ámbito evaluativo correcto; cuando procede de Examen oficial, queda vinculada inequívocamente la `AlumnoActaConvocatoria` de origen. Se conservan Fecha, fuente y contexto necesarios para reconstruir su significado y compararlo con participaciones posteriores. El Estado de la participación y la situación académica global siguen siendo hechos distintos.

En impedimento, ningún Resultado se atribuye indebidamente ni se pierde el historial válido. Una revisión posterior no se representa como nueva participación o nuevo intento por el mero hecho de cambiar una valoración.

## 8. Fuentes y trazabilidad

| Fuente | Aplicación al caso |
| --- | --- |
| `RF-EVA-003`, `RN-EVA-003/004/005` | Conservar el Resultado en su contexto académico, diferenciado del Estado administrativo. |
| `RF-EVA-007`, `RN-EVA-011` | Vincular el Resultado general, de módulo o materia a la participación oficial que lo origina. |
| `RF-EVA-008`, `RN-EVA-012/013` | Preservar Resultados sucesivos y distinguir una rectificación trazable de un intento nuevo. |
| `RF-EVA-001/002`, `RN-EVA-001/002` | Aplicar la exigencia y estructura del Examen sin modificarlas desde este caso. |
| `DOM-003 §§8.19–8.22`, `DOM-002` | Separar los niveles de seguimiento; no forzar detalle innecesario y conservar la coherencia cuando coexistan. |
| `PRC-006`, `CU-016` | Utilizar la participación efectiva ya identificada sin confundir su Estado con Resultado. |
| `PRC-007` | Consumir posteriormente el Resultado para determinar situación académica, sin convertir esa determinación en parte del registro. |
| `PRC-017` | Mantener separado el cierre general del Acta. |
| RF-CFG-001/002/004; RN-CFG-001/002/008; DC-002 §§14.2.2/14.3.1 | Resolver modalidad de Empresa compatible, datos exigibles y condiciones históricas sin cambiar reglas académicas. |

`RF-EVA-009` y `RN-EVA-014/015` justifican la conservación contextual y el eventual reconocimiento de aprobados parciales; su aplicación a una convocatoria posterior es una actuación diferente del registro del Resultado original.

## 9. Correspondencia UML y diagramas derivados

**Use Case:** `Registrar resultado de Examen`.

**Documentation:** «Permite al Gestor registrar un Resultado académico de Examen en el nivel evaluativo aplicable, conservando su fuente y su vínculo inequívoco con la participación individual de origen sin confundirlo con el Estado administrativo ni sustituir Resultados anteriores.»

**Actor:** reutilizar `Gestor` con la `Documentation` general de `CU-000 §9.5 bis`; corresponde al anterior Personal de gestión y se confirma para el registro manual de este caso.

**Association:** `Gestor — Registrar resultado de Examen`. Documentation: «El Gestor inicia y confirma el registro de un Resultado de Examen para una participación concreta dentro de su ámbito de autorización efectiva.»

No se confirma relación `<<include>>` o `<<extend>>` con `CU-016` por depender del contexto de participación ni un UCD individual. `DA-016` representa las decisiones sobre niveles evaluativos, duplicación, coherencia y rechazo de la rectificación como intento nuevo; su guía de construcción se mantiene junto a las demás guías de actividad. Un `DS-016` no se justifica con la información actual: solo se preparará si una colaboración temporal entre responsabilidades o fuentes aporta información adicional. La guía de implementación de los elementos UML de este CU queda preparada para una futura vista UCD temática de objetivos de Examen.

## 10. Criterios de aceptación y pendientes

1. Un Resultado de una convocatoria pertenece inequívocamente a su participación y no sustituye Resultados anteriores.
2. Puede conservarse solo el nivel general cuando sea suficiente; el detalle por módulo o materia es condicionado.
3. Los niveles simultáneos que deban relacionarse no se contradicen y la falta de detalle no se convierte en valoración desfavorable.
4. El Estado de participación, la presentación y el Resultado se mantienen diferenciados.
5. La repetición en otra convocatoria y la rectificación del mismo Resultado son hechos distintos.
6. Una fuente insuficiente o una autorización ausente no consolidan un Resultado ni alteran los anteriores.
7. El registro no decide por sí mismo la situación académica global, el cierre del Acta ni la obtención del Titulo.

**Estado: 1.2 — Consolidado.** La procedencia, suficiencia de la fuente y autorización son comprobaciones exigibles en cada actuación. La frontera entre alta inicial y rectificación está revisada. DA-016 y su guía 1.2 Consolidados: coordinación de Configuracion cerrada con fav(20261114-191637).xmi, 29 descripciones conformes en texto/HTML, 26 nodos, 34 flujos y 15 guardas. Las cuatro Documentation modificadas coinciden; nombres, tipos, particiones, guardas y conexiones conservados. El Use Case y la Association se materializarán al preparar una vista UCD temática; este pendiente material no altera la validez de la especificación funcional.

## 11. Revisión documental

Revisión realizada el 2026-09-29 sobre los criterios de `CU-000 §25` (48 criterios), la frontera de `PRC-006 §§2.2/2.6`, `RF-EVA-003/007/008`, `RN-EVA-011/012/013`, `DOM-003 §§8.19–8.22` y el estado documental de `NOM-001 §13`.

| Criterios de CU-000 §25 | Resultado y evidencia |
| --- | --- |
| 1–6 | Objetivo autónomo y Actor externo Gestor confirmado; se diferencia identidad funcional de autorización efectiva. No se añaden actores por existir una fuente externa. |
| 7–10 | Registro de Resultado diferenciado de participación, reconocimiento, revisión, situación académica y cierre de Acta; niveles general, módulo y materia son variantes del mismo objetivo. |
| 11–17 | Disparador, precondiciones, recorrido, alternativas, excepciones y postcondiciones coherentes. Se precisa que cada ámbito evaluativo tiene su alta inicial; duplicación y rectificación se distinguen por el mismo hecho y ámbito. |
| 18–25 | Fuentes y dominio identificados. Procedencia, Fechas e histórico funcional se conservan sin atribuir a Auditoria ni a una comunicación la condición de Resultado académico. |
| 26–34 | No se confunden dependencias funcionales con include/extend ni se importan automáticamente decisiones del histórico; no se anticipan frameworks, clases técnicas o almacenamiento. |
| 35–42 | UCD temático diferido, DA-016 justificado y contrastado, DS no justificado actualmente; Actor reutilizable y Documentation UML vinculada a esta fuente. El Use Case y la Association siguen pendientes de contraste material al preparar la vista. |
| 43–48 | Modificaciones y derivados evaluados por impacto; estado 1.0 Consolidado, índice y terminología coherentes. La revisión final queda cerrada y la materialización UCD permanece como pendiente específico de implementación. |

La revisión confirma la coherencia del alcance actual y permite consolidar esta especificación; el contraste posterior de los elementos del UCD permanece diferido. No se cambia la Documentation de los nodos ya contrastados de DA-016: la precisión del ámbito explicita el significado de «mismo hecho evaluativo».


La revisión final incorpora `NOM-002 §2` para nombres y semántica, `NOM-004 §§9/10/19` para Documentation, guías y contraste, `ARQ-000 §§2.4–2.7` para autoridad y separación documental y `DS-000 §5` para la decisión de no crear un DS adicional. No se han detectado decisiones funcionales bloqueantes. La acreditación de una fuente concreta es una condición de ejecución ya representada en el flujo; una futura integración externa requerirá su propia justificación. La transición a **1.0 — Consolidado** se decide tras esta revisión conforme a `NOM-001 §§13.4/13.7`, sin forzar una fase intermedia de estado. No se modifica CU-016 por ser fuente contextual de participación ni se presupone su consolidación.
