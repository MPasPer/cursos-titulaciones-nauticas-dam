# DA-014 — Reconocer antecedentes académicos

[Imagen del diagrama](<../../imagenes/diagramas-actividad/DA-014 — Reconocer antecedentes académicos.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DA-014 — Reconocer antecedentes académicos |
| **Identificador** | `DA-014` |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-09-27 |
| **Última revisión** | 2026-09-28 |
| **Descripción** | Expresa las decisiones necesarias para reconocer expresamente un antecedente académico de un Alumno para una condición concreta de un AlumnoActa de destino existente, conservando origen, evidencia, alcance y efecto individual. |
| **Documentos relacionados** | `DA-000` · `CU-015` · `PRC-005` · `PRC-013` · `DOM-003` · `RF-000` · `NOM-002` · `DS-014` |
| **Dependencias** | `CU-015`, `PRC-005`, `DOM-003 §6.2.2`, requisitos y reglas vigentes aplicables |
| **Palabras clave** | Activity Diagram, reconocimiento, antecedente académico, autorización, evidencia, procedencia |

---

## Índice

1. [Propósito y justificación](#1-propósito-y-justificación)
2. [Identificación y alcance](#2-identificación-y-alcance)
3. [Particiones](#3-particiones)
4. [Recorrido principal](#4-recorrido-principal)
5. [Decisiones y recorridos alternativos](#5-decisiones-y-recorridos-alternativos)
6. [Resultados y conservación](#6-resultados-y-conservación)
7. [Fronteras y trazabilidad](#7-fronteras-y-trazabilidad)
8. [Definición UML inicial](#8-definición-uml-inicial)
9. [Criterios de revisión](#9-criterios-de-revisión)
10. [Estado y cierre de la revisión](#10-estado-y-cierre-de-la-revisión)

---

## 1. Propósito y justificación

Mostrar cómo se identifica un antecedente académico y se comprueba si puede reconocerse para **una condición concreta** de **un `AlumnoActa` de destino existente**. La secuencia de decisiones sobre titularidad, evidencia, vigencia, validez, aplicabilidad, autorización y procedencia del reconocimiento aporta información que una descripción lineal no permite distinguir con la misma claridad.

El antecedente y su evidencia permanecen independientes de la decisión `Reconocimiento` y del posible `CumplimientoRequisito`. `DA-014` no representa una revisión genérica de toda la situación académica del Alumno.

**Documentation UML propuesta del Activity Diagram:** Permite seguir la valoración de un antecedente académico de un Alumno para una condición concreta de un AlumnoActa de destino existente, desde la identificación y autorización hasta la comprobación de evidencia, validez y aplicabilidad, la decisión expresa de reconocimiento y la determinación separada de su efecto, conservando la procedencia histórica.

## 2. Identificación y alcance

| Campo | Valor |
| --- | --- |
| **Tipo UML** | Activity Diagram funcional o conceptual |
| **Nombre visible** | `DA-014 — Reconocer antecedentes académicos` |
| **Caso de uso principal** | `CU-015 — Reconocer antecedentes académicos` |
| **Proceso principal** | `PRC-005 — Reconocer antecedentes académicos` |
| **Actor relacionado** | `Gestor` |
| **Fuente del destino** | `DOM-003 §6.2.2`: cada Reconocimiento formal pertenece exactamente a un AlumnoActa de destino existente |

Incluye la comprobación contextual de autorización, la valoración de evidencia interna o externa, la detección de un reconocimiento ya existente, la decisión expresa favorable, la conservación de procedencia y la determinación individual del efecto. Cuando resulte necesaria una acreditación independiente, solo usa el Resultado especializado de `CU-013`/`PRC-013`.

No crea el `AlumnoActa` de destino, no registra retrospectivamente una Practica, no modifica el antecedente, no ejecuta un traslado o cambio de titulación, no realiza una acreditación general y no declara la obtención final del Titulo.

## 3. Particiones

| Activity Partition | Responsabilidad representada | Documentation exacta propuesta |
| --- | --- | --- |
| `Gestor` | Iniciar la valoración, identificar el antecedente y confirmar expresamente una decisión procedente | Representa a la persona que solicita y confirma la valoración del antecedente para una condición concreta; su intervención no sustituye las comprobaciones académicas ni concede por sí sola autorización técnica. |
| `Sistema` | Identificar destino y condición, comprobar autorización y reglas, valorar evidencia, decidir efectos, conservar hechos e informar | Representa las comprobaciones y resultados funcionales de reconocimiento sin introducir componentes técnicos ni convertir la acreditación, el reconocimiento y el cumplimiento en un único hecho. |

El Alumno titular, `AlumnoActa`, `Documento` y el antecedente son conceptos del dominio, no particiones de actor por aparecer en las comprobaciones.

## 4. Recorrido principal

El recorrido favorable se establece así, con cada nombre como candidato a Action UML y con su significado junto al elemento:

| Orden | Partición | Acción | Documentation exacta propuesta |
| ---: | --- | --- | --- |
| 1 | `Gestor` | Solicitar valoración de un antecedente | El Gestor solicita valorar un antecedente académico de un Alumno para una condición concreta de su contexto de destino, sin presumir que ya resulte reconocible. |
| 2 | `Sistema` | Identificar AlumnoActa de destino y condición | El Sistema identifica el AlumnoActa de destino existente y la condición concreta a la que se pretende atribuir efecto; no crea un destino ficticio ni confunde una valoración preliminar con un Reconocimiento formal. |
| 3 | `Sistema` | Determinar protección y comprobar autorización exigible | El Sistema determina si la operación de reconocimiento está protegida y, solo cuando lo esté, comprueba la autorización efectiva del Usuario que actúa como Gestor en el ámbito del destino; la autorización no sustituye la validez académica. |
| 4 | `Gestor` | Identificar antecedente y evidencia | El Gestor identifica el antecedente de origen y la evidencia disponible sin alterar el hecho académico anterior ni declarar acreditada una mera manifestación. |
| 5 | `Sistema` | Comprobar titularidad y procedencia del antecedente | El Sistema comprueba que el antecedente pertenece al Alumno y que pueden reconstruirse su origen y el vínculo con la evidencia y la condición de destino. |
| 6 | `Sistema` | Comprobar reconocimiento anterior | El Sistema identifica si una decisión anterior válida corresponde exactamente al mismo AlumnoActa de destino, condición y alcance, sin extender el efecto de otra finalidad por inferencia. |
| 7 | `Sistema` | Determinar reglas y momento exigible | El Sistema determina las condiciones, la Normativa, la evidencia exigible y el momento funcional aplicables al antecedente y a la finalidad concreta de destino. |
| 8 | `Sistema` | Comprobar evidencia y validez | El Sistema comprueba la suficiencia y vigencia de la evidencia y la validez del antecedente en el momento exigible; si hace falta una acreditación independiente utiliza solo su Resultado funcional. |
| 9 | `Sistema` | Comprobar aplicabilidad al destino | El Sistema comprueba separadamente si un antecedente válido resulta aplicable a la condición y al AlumnoActa de destino, sin inferir equivalencia por denominación o Tipo. |
| 10 | `Gestor` | Revisar fundamento y responder a confirmación | El Gestor revisa el fundamento y confirma expresamente la decisión favorable cuando la acepta; si no la confirma, no se conserva el Reconocimiento. Su respuesta no modifica el antecedente ni decide por inferencia otras condiciones. |
| 11 | `Sistema` | Comprobar autorización exigible y procedencia conservable | El Sistema vuelve a comprobar la autorización efectiva cuando la operación está protegida y verifica que la procedencia funcional puede conservarse antes de consolidar; si falta una condición exigible no atribuye el reconocimiento. |
| 12 | `Sistema` | Conservar reconocimiento y procedencia | El Sistema conserva la decisión expresa favorable vinculada a un AlumnoActa de destino existente, un antecedente principal y una condición concreta, junto con evidencia, Fechas y fundamento histórico reconstruible. |
| 13 | `Sistema` | Determinar efecto individual del reconocimiento | El Sistema determina separadamente el efecto del reconocimiento: cuando la condición es un Requisito puede corresponder un CumplimientoRequisito contextual; para TituloPractica u otra condición admitida determina su efecto sin crear artificialmente ese cumplimiento. |
| 14 | `Sistema` | Conservar cumplimiento contextual | El Sistema intenta conservar CumplimientoRequisito como hecho distinto únicamente cuando la condición es un Requisito y el reconocimiento basta para satisfacerlo; si no puede conservarse, el cumplimiento queda pendiente sin invalidar el Reconocimiento previo. |
| 15 | `Sistema` | Informar resultado y efecto al Gestor | El Sistema comunica el Reconocimiento realizado y únicamente el efecto individual que corresponda, incluido un efecto parcial o pendiente. |

## 5. Decisiones y recorridos alternativos

| Decisión / guarda semántica | Recorrido | Resultado local | Documentation exacta propuesta del Decision Node |
| --- | --- | --- |
| `¿Existe AlumnoActa de destino y condición concreta?` — `[sí]` / `[no]` | `[no]` termina con E4; una valoración preliminar anterior puede tratarse en el comportamiento que la origina, pero no produce Reconocimiento formal. | No se inventa destino ni condición. | Distingue si la solicitud identifica un AlumnoActa de destino ya existente y una condición concreta. Solo con ambos determinados puede continuar el reconocimiento formal; si falta alguno, se informa la imposibilidad sin crear un destino ficticio. |
| `¿Puede continuar según la autorización exigible?` — `[sí]` / `[no]` | `[no]` termina con E6 solo cuando la operación está protegida y falta autorización efectiva. La comprobación se realiza con el destino identificado y se repite antes de consolidar si sigue siendo exigible. | No se declara inválido el antecedente. | Permite continuar si el reconocimiento no exige autorización o si el Gestor posee autorización efectiva aplicable al destino. Solo cuando la operación está protegida y falta esa autorización se impide continuar; ello no invalida el antecedente. |
| `¿Se identifica origen, titularidad y procedencia?` — `[sí]` / `[no]` | `[no]` termina con E1 o E5 según falte titularidad u origen reconstruible. | Ningún efecto favorable. | Distingue el antecedente cuya titularidad y origen pueden comprobarse y cuyo vínculo con la evidencia y el destino es reconstruible del que carece de esa base necesaria para valorarlo. |
| `¿Hay reconocimiento anterior para esta misma finalidad?` — `[mismo destino, condición y alcance]` / `[no corresponde exactamente]` | En el primer caso se informa **Reconocimiento ya existente** sin duplicarlo; en el segundo se evalúa la nueva decisión y se conserva la cadena de procedencia. | El reconocimiento anterior no extiende su efecto a otro destino. | Comprueba si existe una decisión anterior válida para exactamente el mismo AlumnoActa de destino, condición y alcance. Si coincide, se informa el reconocimiento existente; en otro caso se inicia una nueva valoración contextual. |
| `¿Requiere acreditación independiente?` — `[sí]` / `[no]` | `[sí]` utiliza el Resultado de CU-013/PRC-013; `[no]` continúa con evidencia interna suficiente o la evidencia aplicable, sin exigir Documento externo universal. | Acreditación y reconocimiento siguen separados. | Determina si la evidencia del antecedente requiere una acreditación especializada para la condición solicitada. Cuando no la requiere, permite continuar con la evidencia admisible sin exigir por defecto un Documento externo. |
| `¿Evidencia suficiente y antecedente válido en el momento exigible?` — `[sí]` / `[no]` | `[no]` termina con E2 si falla la evidencia o E3 si el antecedente no es válido; la causa se conserva diferenciada. | No se reescribe el hecho de origen. | Comprueba conjuntamente la suficiencia y vigencia de la evidencia y la validez del antecedente en el momento funcional exigible, manteniendo diferenciadas las causas de evidencia insuficiente y antecedente no válido. |
| `¿Antecedente aplicable a esta condición y destino?` — `[sí]` / `[no]` | `[no]` termina con E3 de falta de aplicabilidad; no se concluye que el antecedente fuera inválido en origen. | Ninguna equivalencia presunta. | Comprueba si el antecedente válido produce efecto para la condición concreta del AlumnoActa de destino. La validez en origen no implica por sí sola aplicabilidad a otro contexto. |
| `¿Es procedente la confirmación favorable?` — `[sí]` / `[no]` | Solo `[sí]` permite confirmar y conservar el reconocimiento. `[no]` comunica el motivo funcional sin fingir una resolución desfavorable formal cuando las fuentes no la exijan. | Decisión expresa y sustentada. | Determina si las comprobaciones realizadas permiten proponer al Gestor una decisión favorable fundada. Cuando no procede, se comunica el motivo sin conservar un Reconocimiento favorable. |
| `¿Gestor confirmó expresamente la decisión?` — `[sí]` / `[no]` | Tras solicitar la confirmación, `[no]` comunica la no realización sin conservar un Reconocimiento; solo `[sí]` permite comprobar de nuevo la autorización, cuando sea exigible, y continuar. | No se atribuye al Gestor una confirmación tácita. | Comprueba si el Gestor aceptó expresamente el fundamento y alcance de la decisión favorable. Sin esa confirmación, concluye la actuación sin atribuir una decisión tácita. |
| `¿Se mantiene la autorización exigible y puede conservarse la procedencia?` — `[sí]` / `[no]` | Antes de consolidar, `[no]` termina con E6 si la operación está protegida y falta autorización, o con E5 si no se puede conservar la procedencia. | No se conserva un reconocimiento sin fundamento reconstruible. | Comprueba, antes de consolidar la decisión, que permanece la autorización efectiva cuando es exigible y que la relación entre origen, evidencia, destino y fundamento podrá conservarse de forma reconstruible. |
| `¿Se conservó el reconocimiento con procedencia reconstruible?` — `[sí]` / `[no]` | Tras intentar conservarlo, `[no]` termina con E5 sin atribuir efecto favorable; `[sí]` permite determinar el efecto individual. | El resultado comunicado se basa en una decisión realmente conservada. | Distingue la decisión favorable efectivamente conservada con procedencia reconstruible de un intento de conservación que no produjo un Reconocimiento válido para atribuir efecto. |
| `¿Qué efecto corresponde a la condición?` — `[Requisito]` / `[TituloPractica u otra]` | Solo `[Requisito]` puede derivar en CumplimientoRequisito si se satisfacen también sus reglas; la otra rama determina el efecto contextual que proceda. | Reconocimiento no implica cumplimiento automático. | Distingue si la condición de destino es un Requisito, un TituloPractica u otra condición admitida, para determinar el efecto propio sin crear un CumplimientoRequisito donde no corresponde. |
| `¿El reconocimiento basta para cumplir el Requisito?` — `[sí]` / `[no]` | `[no]` conserva reconocimiento parcial o efecto pendiente sin CumplimientoRequisito. | No se satisface otra condición por inferencia. | Determina si el reconocimiento satisface por sí solo el Requisito concreto según las reglas aplicables. Si no basta, mantiene un efecto parcial o pendiente sin atribuir un cumplimiento inexistente. |

Las salidas de errores se agrupan únicamente para comunicar **Reconocimiento no realizado** con su causa, preservando la distinción entre E1–E6. Un Merge puede reunir alternativas excluyentes; no se utiliza `Join Node` sin concurrencia real ni se introduce un Resultado «indeterminado» no respaldado por `CU-015`.

## 6. Resultados y conservación

| Resultado | Condición de emisión | Hechos conservados |
| --- | --- | --- |
| **Reconocimiento realizado** | Decisión expresa favorable con destino, condición, evidencia, validez, aplicabilidad y procedencia suficientes | Reconocimiento y efecto concreto; CumplimientoRequisito solo cuando realmente procede |
| **Reconocimiento ya existente** | Decisión anterior aplicable exactamente al mismo destino, condición y alcance | Se reutiliza la referencia sin duplicar el Reconocimiento |
| **Reconocimiento no realizado** | E1–E6, improcedencia o interrupción | Únicamente lo exigido por reglas de actuación y trazabilidad; el antecedente original queda íntegro |

La conservación del histórico funcional no se sustituye por un asiento de `Auditoria`. El Resultado negativo no implica registrar automáticamente una resolución formal desfavorable ni borrar información anterior.

## 7. Fronteras y trazabilidad

* `CU-013`/`PRC-013` son responsables de la acreditación independiente cuando se necesita; DA-014 consume su Resultado.
* `CU-006`, `CU-007` y `CU-008` pueden originar la necesidad de valoración, pero DA-014 no ejecuta traslado, cambio de titulación ni incorporación.
* Una titulación previa puede acreditarse como condición directa de acceso sin crear un Reconocimiento para un destino todavía inexistente. Su reutilización posterior para dispensar de otra condición requiere la decisión formal contextual.
* Un `AlumnoActaPractica` histórico puede justificar reconocimiento de un `TituloPractica`, pero no se duplica ni convierte retrospectivamente en una realización nueva.
* La autorización por `RF-SEG-001`/`RN-SEG-001` y la procedencia académica de la decisión son comprobaciones independientes.

## 8. Definición UML inicial

Se prevén `Initial Node`, dos Activity Partitions, Actions del §4, Decision Nodes del §5, Merge Nodes para convergencias alternativas y Activity Finals para los tres Resultados comunicados. Los nombres, guardas y `Documentation` de los elementos quedan junto a cada paso de `DA-014-Implementacion-Visual-Paradigm.md`, siguiendo `DA-000`, `NOM-002` y `NOM-004`.

### 8.1. Documentation de nodos y acciones auxiliares

Las siguientes descripciones son las fuentes canónicas para los nodos y las acciones auxiliares de la guía de implementación. Los códigos de paso, de flujo y de excepción sirven para seguir la guía, pero no forman parte de la `Documentation` de los elementos UML.

| Elemento | Tipo UML | Documentation exacta propuesta |
| --- | --- | --- |
| `Initial Node` | Initial Node | Inicia la valoración solicitada por el Gestor sin presuponer que el antecedente producirá un reconocimiento favorable. |
| `Utilizar resultado de acreditación independiente` | Action | Utiliza únicamente el resultado especializado de acreditación cuando la condición concreta lo exige; este resultado permite valorar la evidencia, pero no concede por sí mismo el Reconocimiento. |
| `Evidencia disponible para valoración` | Merge Node | Reúne las vías alternativas con evidencia pertinente, procedente de la información interna admisible o de una acreditación independiente, antes de comprobar su suficiencia y validez. |
| `Efecto individual determinado` | Merge Node | Reúne las alternativas de efecto propias de un Requisito, un TituloPractica u otra condición admitida antes de informar el resultado individual al Gestor. |
| `Causas de no realización` | Merge Node | Reúne recorridos excluyentes que impiden realizar el reconocimiento para comunicar la causa específica sin sincronizar actividades concurrentes. |
| `Informar reconocimiento ya existente` | Action | Comunica al Gestor una decisión anterior válida para exactamente el mismo AlumnoActa de destino, condición y alcance, sin crear un nuevo Reconocimiento. |
| `Informar reconocimiento no realizado` | Action | Comunica al Gestor que no se realizó un nuevo Reconocimiento y explica la causa funcional concreta, sin alterar el antecedente ni presumir una resolución formal desfavorable conservada. |
| `Reconocimiento realizado` | Activity Final | Concluye tras conservar una decisión favorable y comunicar al Gestor únicamente el efecto individual realmente determinado. |
| `Reconocimiento no realizado` | Activity Final | Concluye sin conservar un nuevo Reconocimiento favorable y sin atribuir por inferencia el cumplimiento de la condición solicitada. |
| `Reconocimiento ya existente` | Activity Final | Concluye al informar una decisión anterior válida para la misma finalidad, sin duplicarla ni extender su efecto a otros contextos. |

Esta sección contiene la definición funcional canónica; el diagrama ya está construido en Visual Paradigm. La revisión material se documenta en `DA-014-Implementacion-Visual-Paradigm.md` y no determina coordenadas, colores o componentes técnicos en esta fuente.

## 9. Criterios de revisión

1. Se comprueba destino existente y condición concreta antes de reconocer formalmente.
2. Se exige autorización efectiva para la capacidad protegida en el ámbito aplicable.
3. Evidencia, antecedente, reconocimiento y efecto individual se distinguen.
4. Titularidad, validez temporal y aplicabilidad se comprueban por separado.
5. La evidencia interna puede bastar cuando no se exige acreditación independiente.
6. La práctica histórica no se duplica y el antecedente no se reescribe.
7. La decisión ya existente evita otro Reconocimiento para la misma finalidad.
8. Requisito, TituloPractica y otras condiciones no crean por inferencia el mismo tipo de cumplimiento.
9. Se distinguen realizado, ya existente y no realizado sin inventar un resultado indeterminado.
10. La auditoría no sustituye el histórico funcional.

### 9.1. Revisión formal y transversal

| Criterios de `DA-000 §19` | Contraste realizado | Resultado |
| --- | --- | --- |
| 1–10 | Necesidad, fuentes, nivel funcional, significado y documentación de acciones; contraste con `CU-015`, `PRC-005` y `DOM-003 §6.2.2`. | Conforme. El antecedente y la evidencia no se confunden con Reconocimiento ni CumplimientoRequisito. |
| 11–23 | Trece decisiones, 26 guardas, tres convergencias de alternativas, particiones `Gestor` y `Sistema`, ausencia de concurrencia ficticia y de componentes técnicos. | Conforme. La operación de reconocimiento es protegida según `PRC-005 §6.3` y `CU-015 §20`; sus dos comprobaciones de autorización se interpretan en ese alcance. |
| 24–32 | Excepciones E1–E6, tres Resultados finales, efectos parciales o pendientes, procedencia funcional y trazabilidad con `CU-015`, `PRC-005`, `PRC-013`, `RF-SEG-001`, dominio y `DS-014`. | Conforme. No se atribuye cumplimiento por la mera acreditación ni se registra una resolución desfavorable formal que la fuente no exija. |
| 33–43 | Guía lineal con `Documentation` local; revisión de imagen y `fav(3).xmi`: 18 acciones, 13 decisiones, 3 Merge Nodes, 3 Activity Finals, 2 particiones, 1 Initial Node y 48 flujos. | Conforme. La representación y el inventario coinciden con la fuente canónica. |

La revisión formal y transversal queda cerrada. La guía específica conserva los resultados de la comprobación material de Visual Paradigm.

## 10. Estado y cierre de la revisión

**Consolidado.** La revisión de `DA-000 §19` y de las fuentes transversales figura en §9.1. `PRC-005 §6.3` y `CU-015 §20` confirman que decidir y consolidar este reconocimiento es una operación protegida y requiere autorización efectiva en el ámbito del AlumnoActa de destino. La imagen `DA-014 — Reconocer antecedentes académicos(2).jpg` y `fav(3).xmi` confirman los cuatro elementos de autorización, los 48 flujos y las demás descripciones canónicas. La primera versión estable queda cerrada sin añadir cambios al diagrama materializado.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
