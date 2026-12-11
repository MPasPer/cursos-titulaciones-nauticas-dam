# DS-014 — Reconocer antecedentes académicos

[Imagen del diagrama](<../imagenes/diagramas-secuencia/DS-014 — Reconocer antecedentes académicos.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DS-014 — Reconocer antecedentes académicos |
| **Identificador** | `DS-014` |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-09-27 |
| **Última revisión** | 2026-09-28 |
| **Descripción** | Define la colaboración conceptual mediante la que el Gestor solicita reconocer un antecedente académico, se comprueban autorización, evidencia, validez, aplicabilidad y procedencia, y se conserva una decisión con su efecto contextual. |
| **Documentos relacionados** | `DS-000` · `CU-015` · `DA-014` · `PRC-005` · `PRC-013` · `DOM-003` · `RF-000` · `NOM-002` |
| **Dependencias** | `CU-015`, `PRC-005`, `DOM-003 §6.2.2` y reglas aplicables de autorización, evidencia y reconocimiento |
| **Palabras clave** | Sequence Diagram, reconocimiento, antecedente académico, autorización, evidencia, procedencia |

---

## Índice

1. [Propósito y justificación](#1-propósito-y-justificación)
2. [Nivel y fronteras](#2-nivel-y-fronteras)
3. [Participantes conceptuales](#3-participantes-conceptuales)
4. [Orden temporal y mensajes](#4-orden-temporal-y-mensajes)
5. [Combined Fragments propuestos](#5-combined-fragments-propuestos)
6. [Resultados y conservación](#6-resultados-y-conservación)
7. [Correspondencia UML y validación](#7-correspondencia-uml-y-validación)
8. [Estado y trabajo pendiente](#8-estado-y-trabajo-pendiente)

---

## 1. Propósito y justificación

El Sequence Diagram expresa **quién solicita cada comprobación, quién devuelve su Resultado y cuándo puede conservarse la decisión**. `CU-015` contiene varias colaboraciones que `DA-014` representa como decisiones, pero cuya secuencia importa: primero debe existir un `AlumnoActa` de destino y autorización efectiva; después se distingue la acreditación de la evidencia de la valoración académica; finalmente se confirma, conserva y comunica el efecto.

Conforme a `DS-000 §5`, el diagrama está justificado por varias responsabilidades, respuestas especializadas y alternativas con efectos temporales distintos. No se crea únicamente para igualar el número del CU.

**Documentation UML propuesta del Sequence Diagram:** Representa la colaboración temporal por la que el Gestor solicita reconocer un antecedente para una condición de un AlumnoActa de destino existente, la coordinación comprueba autorización, procedencia, evidencia, validez y aplicabilidad, solicita acreditación especializada cuando es exigible y conserva la decisión expresa antes de determinar su efecto individual, sin confundir antecedente, evidencia, reconocimiento ni cumplimiento.

## 2. Nivel y fronteras

**Nivel conceptual o de análisis.** Las lifelines representan responsabilidades de colaboración, no clases ni componentes técnicos. No se crean controladores, repositorios, servicios, tablas, endpoints ni mecanismos de persistencia.

El antecedente original no cambia. Un Resultado de acreditación de `CU-013` no constituye Reconocimiento. El reconocimiento formal presupone un `AlumnoActa` de destino ya existente y una condición concreta. Una valoración preliminar durante incorporación o cambio de titulación no envía en este DS una solicitud de reconocimiento formal sin destino. Una titulación acreditada directamente para acceso no equivale por sí sola a dispensar de una condición posterior.

## 3. Participantes conceptuales

Se proponen seis lifelines, con el texto contextual exacto junto a cada elemento:

| Orden | Lifeline | Función | Documentation contextual propuesta |
| ---: | --- | --- | --- |
| 1 | `Gestor` | Actor que inicia y confirma la valoración | Representa al Gestor que solicita valorar un antecedente para una condición concreta, aporta la identificación del hecho y confirma la decisión procedente; su intervención no sustituye las comprobaciones de autorización ni de validez académica. |
| 2 | `Reconocimiento de antecedentes` | Coordinación del objetivo de CU-015 | Coordina la identificación de destino y condición, la autorización, la obtención de evidencia y las comprobaciones académicas; conserva la decisión expresamente confirmada y comunica únicamente el efecto realmente determinado. |
| 3 | `Autorización` | Comprobar la capacidad protegida | Determina si la operación está protegida y, cuando lo está, si el Gestor dispone de autorización efectiva aplicable al AlumnoActa de destino mediante las asignaciones vigentes de Roles y Permisos. |
| 4 | `Acreditación de evidencia` | Aportar el Resultado especializado cuando es exigible | Comprueba o aporta el Resultado de la acreditación independiente cuando la evidencia requiere tratamiento especializado, sin decidir el reconocimiento ni asumir por sí misma el proceso completo de acreditación especializada. |
| 5 | `Condiciones académicas` | Interpretar reglas y determinar aplicabilidad y efecto | Determina las reglas, el momento, la validez y la aplicabilidad para la condición concreta, y valora separadamente si un reconocimiento permite CumplimientoRequisito u otro efecto contextual. |
| 6 | `Trazabilidad funcional` | Conservar decisión y procedencia | Conserva el vínculo funcional entre antecedente, evidencia, AlumnoActa de destino, condición, decisión, Fechas y efecto, sin sustituir ese histórico por Auditoria técnica. |

El Actor UML canónico `Gestor` se reutiliza conforme a `DS-000`; la lifeline contextual no crea otro actor. `Alumno`, `Documento`, `Resultado`, `AlumnoActaPractica` y `TituloPractica` no adquieren lifeline solo por aparecer como datos del dominio. Las responsabilidades se revisan frente a `DS-000` y las fuentes transversales antes de consolidar el documento.

## 4. Orden temporal y mensajes

El inventario inicial usa nombres legibles y `reply` cuando una responsabilidad devuelve el Resultado de una solicitud. Cada fila define su origen, destino y `Documentation` canónica propuesta para la futura guía material. Los códigos de la primera columna son referencias de construcción y no forman parte de las descripciones UML.

| Código | Tipo | Origen → destino | Nombre visible | Documentation exacta propuesta |
| --- | --- | --- | --- | --- |
| M01 | Message | `Gestor` → `Reconocimiento de antecedentes` | Solicitar valoración del antecedente | Solicita valorar un antecedente de un Alumno para una condición determinada del contexto académico de destino, sin presumir que la decisión favorable ya exista. |
| M02 | Self Message | `Reconocimiento de antecedentes` → sí misma | Identificar destino y condición | Identifica el AlumnoActa de destino existente y la condición concreta; si falta alguno no crea un Reconocimiento formal ni inventa un destino. |
| M03 | Message | `Reconocimiento de antecedentes` → `Autorización` | Solicitar comprobación de autorización | Solicita determinar si la operación de reconocimiento está protegida y, cuando lo esté, comprobar la autorización efectiva del Gestor para el AlumnoActa de destino. |
| R03 | Reply Message | `Autorización` → `Reconocimiento de antecedentes` | Resultado de autorización | Devuelve si se exige autorización para esta operación y, en ese caso, si el Gestor dispone de capacidad efectiva aplicable; esta capacidad no acredita ni valida el antecedente. |
| M04 | Message | `Reconocimiento de antecedentes` → `Gestor` | Solicitar identificación del antecedente | Solicita al Gestor identificar el antecedente de origen y la evidencia disponible para la condición concreta, sin modificar el hecho histórico. |
| R04 | Reply Message | `Gestor` → `Reconocimiento de antecedentes` | Aportar antecedente y evidencia | Aporta la identificación del hecho y su evidencia disponible; esta aportación no equivale por sí sola a acreditación suficiente ni a reconocimiento. |
| M05 | Self Message | `Reconocimiento de antecedentes` → sí misma | Comprobar titularidad y procedencia | Comprueba la pertenencia del antecedente al Alumno y la posibilidad de reconstruir origen, evidencia, condición y destino sin depender exclusivamente de Auditoria. |
| M05A | Self Message | `Reconocimiento de antecedentes` → sí misma | Comprobar reconocimiento anterior | Comprueba si existe una decisión anterior válida para exactamente el mismo AlumnoActa de destino, condición y alcance; otra finalidad requiere nueva valoración. |
| M06 | Message | `Reconocimiento de antecedentes` → `Condiciones académicas` | Solicitar reglas y momento exigible | Solicita las reglas, la Normativa, la evidencia necesaria y el momento funcional exigible para la condición concreta del destino. |
| R06 | Reply Message | `Condiciones académicas` → `Reconocimiento de antecedentes` | Condiciones aplicables | Devuelve las condiciones, el momento y las exigencias de evidencia que deben utilizarse para valorar este antecedente en este destino. |
| M07 | Message | `Reconocimiento de antecedentes` → `Acreditación de evidencia` | Solicitar acreditación necesaria | Solicita únicamente cuando corresponde el Resultado especializado de acreditación del hecho o evidencia, sin transferir a esta responsabilidad la decisión de reconocer. |
| R07 | Reply Message | `Acreditación de evidencia` → `Reconocimiento de antecedentes` | Resultado de acreditación | Devuelve si la evidencia exigida resulta suficiente y vigente conforme al momento aplicable; no concede por sí sola el reconocimiento. |
| M08 | Message | `Reconocimiento de antecedentes` → `Condiciones académicas` | Solicitar valoración de validez y aplicabilidad | Solicita comprobar separadamente la validez del antecedente y su aplicabilidad al AlumnoActa y a la condición de destino, considerando titularidad, evidencia y momento exigible. |
| R08 | Reply Message | `Condiciones académicas` → `Reconocimiento de antecedentes` | Resultado de validez y aplicabilidad | Devuelve separadamente validez y aplicabilidad para la finalidad concreta, sin inferir equivalencia por coincidencia de nombre o Tipo. |
| M09 | Message | `Reconocimiento de antecedentes` → `Gestor` | Solicitar confirmación del reconocimiento | Presenta al Gestor el fundamento de una decisión favorable procedente y solicita su confirmación expresa antes de conservar el Reconocimiento. |
| R09 | Reply Message | `Gestor` → `Reconocimiento de antecedentes` | Respuesta a la confirmación del reconocimiento | Devuelve la confirmación expresa del Gestor o indica que no se otorgó para esa condición y destino; no reemplaza las comprobaciones previas ni autoriza por inferencia otros efectos. |
| M09A | Message | `Reconocimiento de antecedentes` → `Autorización` | Revalidar autorización antes de conservar | Solicita comprobar de nuevo la autorización efectiva del Gestor cuando es exigible para consolidar el reconocimiento en el destino concreto. |
| R09A | Reply Message | `Autorización` → `Reconocimiento de antecedentes` | Resultado de revalidación | Devuelve si se mantiene la autorización efectiva cuando es exigible; si la operación está protegida y falta esa autorización, se interrumpe la consolidación sin invalidar el antecedente. |
| M10 | Message | `Reconocimiento de antecedentes` → `Trazabilidad funcional` | Solicitar conservación del reconocimiento | Solicita conservar la decisión favorable vinculada a un AlumnoActa de destino existente, un antecedente principal y una condición, con evidencia, Fechas y procedencia funcional. |
| R10 | Reply Message | `Trazabilidad funcional` → `Reconocimiento de antecedentes` | Resultado de conservación | Confirma que la decisión favorable y su fundamento conservan una procedencia reconstruible independiente de Auditoria, o comunica que no se pudo conservar y que no debe atribuirse efecto. |
| M11 | Message | `Reconocimiento de antecedentes` → `Condiciones académicas` | Solicitar determinación del efecto individual | Solicita determinar separadamente el efecto contextual del reconocimiento, incluido CumplimientoRequisito solo si la condición es un Requisito y se satisfacen sus reglas. |
| R11 | Reply Message | `Condiciones académicas` → `Reconocimiento de antecedentes` | Efecto individual determinado | Devuelve el efecto aplicable, parcial o pendiente sin convertir el reconocimiento en satisfacción general del nuevo Titulo. |
| M11A | Message | `Reconocimiento de antecedentes` → `Trazabilidad funcional` | Conservar cumplimiento contextual | Solicita conservar CumplimientoRequisito como hecho distinto únicamente si la condición es un Requisito y el reconocimiento basta para satisfacerlo conforme a sus reglas; un fallo deja pendiente este cumplimiento sin invalidar el Reconocimiento previo. |
| R11A | Reply Message | `Trazabilidad funcional` → `Reconocimiento de antecedentes` | Resultado del cumplimiento contextual | Confirma la conservación del CumplimientoRequisito contextual o informa que quedó pendiente, sin modificar el antecedente ni atribuir el cumplimiento a otra condición; el Reconocimiento previo sigue siendo válido. |
| M12 | Message | `Reconocimiento de antecedentes` → `Gestor` | Informar reconocimiento y efecto | Comunica el reconocimiento realizado y el efecto individual determinado, sin alterar el antecedente ni afirmar condiciones adicionales no comprobadas. |
| T01 | Message | `Reconocimiento de antecedentes` → `Gestor` | Informar reconocimiento ya existente | Comunica la referencia a una decisión anterior que corresponde exactamente al mismo destino, condición y alcance; no crea otro Reconocimiento ni repite su confirmación. |
| T02 | Message | `Reconocimiento de antecedentes` → `Gestor` | Informar reconocimiento no realizado | Comunica que no se realizó el reconocimiento y explica la causa funcional concreta, como falta de destino, titularidad, evidencia, validez, aplicabilidad, procedencia o autorización exigible, sin presumir una resolución formal desfavorable conservada. |

Los recorridos «ya existente» y «no realizado» terminan respectivamente en T01 y T02; no se introducirán M09–M11 en ramas que no contienen una nueva decisión favorable. M09A/R09A se sitúan tras R09 y antes de M10.

## 5. Combined Fragments propuestos

| Fragmento | Operador | Guarda funcional | Posición y contenido de construcción | Documentation exacta del Combined Fragment | Documentation exacta del operando |
| --- | --- | --- | --- | --- | --- |
| `Destino no determinado` | `break` | `[falta AlumnoActa de destino o condición]` | Después de M02 y antes de M03; contiene T02 (E4). Termina sin crear Reconocimiento formal cuando no se identifica un destino existente y una condición concreta. | Interrumpe la interacción cuando falta un AlumnoActa de destino existente o la condición concreta e informa que no se realizó el reconocimiento. | Cuando falta el destino existente o la condición concreta, informa la causa y finaliza la interacción sin crear un Reconocimiento formal. |
| `Autorización insuficiente` | `break` | `[operación protegida sin autorización efectiva]` | Después de R03 y antes de M04; contiene T02 (E6). Impide la decisión protegida sin pronunciarse sobre la validez académica del antecedente. | Impide continuar una operación protegida cuando el Gestor carece de autorización efectiva aplicable al destino; no califica la validez académica del antecedente. | Cuando la operación está protegida y falta autorización efectiva, comunica la imposibilidad de continuar y finaliza la interacción. |
| `Procedencia no reconstruible` | `break` | `[origen, titularidad o vínculo no reconstruibles]` | Después de M05 y antes de M05A; contiene T02 con causa E1 o E5. Termina sin alterar el antecedente cuando no se puede reconstruir su pertenencia o procedencia. | Interrumpe la valoración cuando no se puede comprobar la titularidad del antecedente o reconstruir su origen y vínculo con la evidencia y el destino, sin alterar el hecho anterior. | Cuando faltan titularidad, origen o vínculo reconstruible con el destino, informa la causa concreta y finaliza la interacción. |
| `Reconocimiento ya existente` | `break` | `[decisión anterior válida para mismo destino, condición y alcance]` | Después de M05A y antes de M06; contiene T01. Finaliza reutilizando la decisión anterior sin duplicarla ni extenderla a otra finalidad. | Informa una decisión anterior válida para el mismo AlumnoActa de destino, condición y alcance, y finaliza sin duplicarla ni extenderla a otra finalidad. | Cuando ya existe una decisión válida para exactamente esta finalidad, comunica el reconocimiento anterior y finaliza la interacción sin crear otro. |
| `Acreditación independiente necesaria` | `opt` | `[requiere acreditación independiente]` | Después de R06 y antes de M08; contiene M07/R07. Obtiene solo el Resultado especializado cuando las reglas de esta condición lo exigen. | Solicita y recibe el resultado de una acreditación especializada únicamente cuando las reglas de la condición concreta exigen esa comprobación. | Cuando la evidencia requiere acreditación independiente, obtiene su resultado especializado antes de continuar la valoración; ese resultado no decide por sí solo el reconocimiento. |
| `Evidencia insuficiente` | `break` | `[evidencia exigible insuficiente o no vigente]` | Después de la evidencia interna o R07, antes de M08; contiene T02 (E2). Interrumpe la valoración cuando la evidencia no justifica el hecho en el momento exigible. | Interrumpe la valoración cuando la evidencia exigible no justifica suficientemente el antecedente o carece de vigencia en el momento aplicable. | Cuando la evidencia exigible es insuficiente o no está vigente, comunica la causa y finaliza la interacción sin reconocimiento favorable. |
| `Antecedente inválido o no aplicable` | `break` | `[antecedente no válido o no aplicable]` | Después de R08 y antes de M09; contiene T02 (E3) con la causa diferenciada. No atribuye al destino un efecto que las reglas no admiten. | Distingue la falta de validez del antecedente de su falta de aplicabilidad al destino y comunica la causa concreta sin atribuir un efecto favorable. | Cuando el antecedente carece de validez o no resulta aplicable a la condición y al destino, informa cuál de las dos causas impide reconocerlo y finaliza la interacción sin conservar una decisión favorable. |
| `Decisión favorable improcedente` | `break` | `[reconocimiento favorable improcedente]` | Después de R08 y antes de M09; contiene T02. Comunica la causa funcional sin presumir una resolución formal desfavorable conservada. | Comunica que las comprobaciones no permiten proponer una decisión favorable fundada, sin presumir una resolución formal desfavorable conservada. | Cuando no procede proponer el reconocimiento favorable, comunica el motivo funcional y finaliza la interacción sin conservar esa decisión. |
| `Confirmación no otorgada` | `break` | `[Gestor no confirma la decisión favorable]` | Después de R09 y antes de M09A; contiene T02. Finaliza sin crear una decisión favorable no confirmada expresamente. | Finaliza la interacción cuando el Gestor no confirma expresamente el fundamento y alcance de la decisión favorable, sin atribuirle una aceptación tácita. | Cuando el Gestor no confirma expresamente la decisión favorable, comunica que el reconocimiento no se realizó y finaliza la interacción. |
| `Autorización no vigente al consolidar` | `break` | `[operación protegida con autorización efectiva revocada o caducada]` | Después de R09A y antes de M10; contiene T02 (E6). Impide conservar la decisión si el Gestor ya no tiene la capacidad protegida aplicable. | Impide conservar el reconocimiento cuando una operación protegida exige autorización efectiva y esta ha dejado de estar vigente antes de consolidar. | Cuando la operación está protegida y la autorización exigible se ha revocado o caducado, comunica la causa y finaliza sin conservar el reconocimiento. |
| `Conservación imposible` | `break` | `[no se conservó la decisión con procedencia reconstruible]` | Después de R10 y antes de M11; contiene T02 (E5). Impide comunicar efecto favorable de un reconocimiento que no quedó conservado. | Impide atribuir efecto favorable a una decisión que no se ha podido conservar con su procedencia funcional reconstruible. | Cuando no se conserva la decisión con una procedencia reconstruible, comunica la causa y finaliza sin atribuirle efectos. |
| `Cumplimiento de Requisito procedente` | `opt` | `[condición es Requisito y reconocimiento suficiente]` | Después de R11 y antes de M12; contiene M11A/R11A. Conserva CumplimientoRequisito como hecho distinto solo cuando procede, sin generalizarlo a otras condiciones. | Conserva el CumplimientoRequisito contextual como hecho distinto solo cuando la condición es un Requisito y el reconocimiento basta para satisfacerlo. | Cuando la condición es un Requisito satisfecho suficientemente por el reconocimiento, solicita conservar el cumplimiento contextual y recibe su resultado; las demás condiciones no generan ese cumplimiento. |

### 5.1. Documentation contextual de mensajes terminales

La descripción general del mensaje de no realización figura en §4. Cada ocurrencia terminal materializada informa la causa propia de su recorrido; estas descripciones exactas se copian junto al mensaje correspondiente. Los códigos de construcción no forman parte de la `Documentation`.

| Recorrido terminal | Documentation exacta del Message |
| --- | --- |
| Destino no determinado | Comunica que no se realizó el reconocimiento porque falta un AlumnoActa de destino existente o la condición concreta. No presupone una resolución formal desfavorable conservada. |
| Autorización insuficiente | Comunica que no se realizó el reconocimiento porque la operación está protegida y falta autorización efectiva para el destino. No presupone una resolución formal desfavorable conservada. |
| Procedencia no reconstruible | Comunica que no se realizó el reconocimiento porque no se pudo comprobar la titularidad, el origen o su vínculo con el destino; precisa la causa concreta. No presupone una resolución formal desfavorable conservada. |
| Reconocimiento ya existente | Comunica la referencia a una decisión anterior válida para el mismo AlumnoActa de destino, condición y alcance, sin duplicarla. |
| Evidencia insuficiente | Comunica que no se realizó el reconocimiento porque la evidencia exigible es insuficiente o no está vigente en el momento aplicable. No presupone una resolución formal desfavorable conservada. |
| Antecedente inválido o no aplicable | Comunica que no se realizó el reconocimiento porque el antecedente no es válido o no resulta aplicable al destino; precisa cuál de las dos causas se produjo. No presupone una resolución formal desfavorable conservada. |
| Decisión favorable improcedente | Comunica que no se realizó el reconocimiento. La decisión favorable no procede conforme a las condiciones comprobadas. No presupone una resolución formal desfavorable conservada. |
| Confirmación no otorgada | Comunica que no se realizó el reconocimiento. El Gestor no confirmó expresamente la decisión favorable. No presupone una resolución formal desfavorable conservada. |
| Autorización no vigente al consolidar | Comunica que no se realizó el reconocimiento porque la autorización exigible para la operación protegida dejó de estar vigente antes de conservar la decisión. No presupone una resolución formal desfavorable conservada. |
| Conservación imposible | Comunica que no se realizó el reconocimiento porque no se pudo conservar la decisión con una procedencia reconstruible. No presupone una resolución formal desfavorable conservada. |

El orden topológico queda fijado: M01 → M02 → break destino → M03/R03 → break autorización → M04/R04 → M05 → break procedencia → M05A → break reconocimiento anterior → M06/R06 → opt acreditación (M07/R07) → break evidencia → M08/R08 → breaks invalidez e improcedencia → M09/R09 → break sin confirmación → M09A/R09A → break sin autorización → M10/R10 → break conservación → M11/R11 → opt cumplimiento contextual (M11A/R11A) → M12. Los `break` de las ramas terminales abarcan el resto de la interacción para que sus mensajes posteriores queden excluidos; T01/T02 se sitúan dentro de cada fragmento correspondiente. La repetición material del mensaje terminal en distintas causas se verificará en XMI; cada ocurrencia tendrá una `Documentation` contextual coherente con la descripción general del mensaje. No se introducen fragmentos vacíos para distinguir efectos: R11 informa el efecto propio de Requisito, TituloPractica u otra condición, incluido el parcial o pendiente. No se atribuye a `CU-015` una resolución formal desfavorable que la fuente no exige.

## 6. Resultados y conservación

* **Reconocimiento realizado:** conserva decisión expresa y efecto individual real; puede existir sin CumplimientoRequisito inmediato.
* **Reconocimiento ya existente:** informa y reutiliza una decisión previamente aplicable a la misma finalidad, sin duplicarla.
* **Reconocimiento no realizado:** comunica la causa de E1–E6 u otra improcedencia, conservando únicamente el hecho funcional que corresponda.

`Trazabilidad funcional` conserva las relaciones entre origen, evidencia, condición, destino, Fechas y decisión. `Auditoria` puede añadir un registro técnico, pero no es su sustituto. La falta de autorización no demuestra falta de validez académica; la falta de acreditación no modifica el hecho anterior.

## 7. Correspondencia UML y validación

Se comprobará que el Actor canónico `Gestor` no se duplica, que las lifelines contextuales tienen `Documentation` y que los mensajes especializados poseen origen, destino y reply coherentes. M07/R07 y M11A/R11A serán condicionados. M09A–M11 se emitirán solo cuando exista una nueva decisión favorable confirmada. El resultado «ya existente» no enviará M10 para crear otro reconocimiento. No habrá lifeline `Sistema` adicional que duplique la responsabilidad coordinadora ni fragmentos `par` sin concurrencia funcional real.

`DS-014-Implementacion-Visual-Paradigm.md` recoge junto a cada elemento la acción de construcción, el anidamiento, guardas, nombres y `Documentation` exacta, conforme a `DS-000` y `NOM-004`. El diagrama ya se ha dibujado; los resultados del contraste material se documentan en esa guía.

### 7.1. Revisión formal y transversal

| Criterios de `DS-000 §17` | Contraste realizado | Resultado |
| --- | --- | --- |
| 1–13 | Necesidad, fuente principal, nivel conceptual, seis participantes, Actor `Gestor` reutilizado, mensajes y replies contrastados con `CU-015`, `PRC-005`, `DA-014` y `ARQ-000 §5.9`. | Conforme. Las lifelines conceptuales no se convierten en clases o servicios definitivos. |
| 14–22 | Diez `break` terminales, dos `opt` con parejas de mensajes, guardas, separación de excepciones E1–E6, evidencia, reconocimiento, efecto y trazabilidad; revisión frente a `CU-015`, `DA-014`, `PRC-013` y `DOM-003 §6.2.2`. | Conforme en la definición canónica. El operando de E3 se ha precisado para distinguir validez y aplicabilidad de la improcedencia general. |
| 23–29 | Trazabilidad con `PRC-005 §6.3`, `RF-SEG-001`, `CU-015 §20` y fuentes del dominio; correspondencia CU/DA/DS y ausencia de detalles tecnológicos. | Conforme. La decisión y consolidación son operaciones protegidas; el texto condicional de autorización del diagrama se aplica a este caso sin crear una vía exenta. |
| 30–40 | Guía lineal con mapa previo, pertenencia, posición, origen/destino, guarda y `Documentation` junto a cada elemento; sin códigos en nombres visibles ni descripciones. | Conforme con la guía actualizada. |
| 41–45 | Imagen y `fav(7).xmi` contrastados con el inventario y la fuente: seis participantes, 35 mensajes, 12 fragmentos y 12 operandos; `fav(6).xmi` permite comprobar que solo cambió la `Documentation` del operando de E3, sin variaciones de geometría ni de los demás elementos. | Conforme. La descripción de E3 coincide con la fuente canónica; inventario actualizado. |

La revisión formal y transversal de la interacción queda cerrada con el contraste material de `fav(7).xmi`. La revisión posterior de la vista temática UCD confirma que la `Documentation` general del Actor compartido `Gestor` en `fav(7).xmi` coincide con `CU-000 §9.5 bis`. No cambia la interacción, las lifelines conceptuales, los mensajes ni los fragmentos propios de DS-014.

## 8. Estado y trabajo pendiente

**Consolidado.** La revisión formal y transversal figura en §7.1. `fav(7).xmi` confirma seis participantes, 35 mensajes, 12 fragmentos con sus operandos y la redacción precisa del operando «Antecedente inválido o no aplicable». La interacción propia del DS está contrastada para su primera versión estable. La `Documentation` del Actor compartido `Gestor` ya coincide con `CU-000 §9.5 bis` y no requiere corrección en Visual Paradigm.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
