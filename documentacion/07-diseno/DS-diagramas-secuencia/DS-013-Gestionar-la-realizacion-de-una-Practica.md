# DS-013 — Gestionar la realización de una Practica

[Imagen del diagrama](<../imagenes/diagramas-secuencia/DS-013 — Gestionar la realización de una Practica.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | Gestionar la realización de una Practica |
| **Identificador** | `DS-013` |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-09-26 |
| **Última revisión** | 2026-09-27 |
| **Descripción** | Representa conceptualmente la colaboración temporal necesaria para gestionar una realización concreta de Practica, coordinar sus condiciones, Instructor, contexto temporal, ubicación y recursos, participaciones individuales, Resultados, efectos e histórico funcional. |
| **Documentos relacionados** | `DS-000`, `CU-014`, `DA-013`, `PRC-004`, `PRC-005`, `PRC-010`, `PRC-011`, `PRC-012`, `PRC-013`, `NOM-001`, `NOM-002`, `NOM-004`, `ARQ-000` |
| **Dependencias** | Comportamiento funcional definido por `CU-014`, `PRC-004` y `DA-013`, junto con RF, RN y dominio vigentes aplicables |
| **Palabras clave** | Practica, ActaPractica, Gestor, Instructor, AlumnoActaPractica, Resultado, TituloPractica, recursos, ubicación, histórico |

---

## Índice

1. [Propósito](#1-propósito)
2. [Justificación del Sequence Diagram](#2-justificación-del-sequence-diagram)
3. [Nivel y fuentes](#3-nivel-y-fuentes)
4. [Fronteras de la interacción](#4-fronteras-de-la-interacción)
5. [Participantes](#5-participantes)
6. [Orden temporal de alto nivel](#6-orden-temporal-de-alto-nivel)
7. [Catálogo inicial de mensajes](#7-catálogo-definitivo-de-mensajes)
8. [Alternativas y Combined Fragments](#8-alternativas-y-combined-fragments)
9. [Resultados](#9-resultados)
10. [Criterios de representación](#10-criterios-de-representación)
11. [Correspondencia con la materialización UML](#11-correspondencia-con-la-materialización-uml)
12. [Estado de revisión](#12-estado-de-revisión)
13. [Guía específica de implementación](#13-guía-específica-de-implementación)

---

## 1. Propósito

`DS-013` representa la colaboración temporal entre el `Gestor` y las responsabilidades conceptuales necesarias para gestionar una realización concreta de Practica desde su contextualización hasta la conservación de participaciones, Resultados, efectos e histórico funcional.

No reproduce mecánicamente `DA-013`. El Activity Diagram conserva flujo, decisiones, retornos y convergencias; `DS-013` expresa quién solicita, comprueba, aporta, conserva o informa cuando existe colaboración temporal relevante.

### 1.1. Documentation UML exacta del diagrama

> Representa la colaboración temporal mediante la que el Gestor solicita gestionar una realización concreta de Practica y la responsabilidad coordinadora obtiene y contrasta sus condiciones, Instructor, contexto temporal, ubicación, recursos y participaciones, determina los efectos funcionales aplicables y conserva el histórico de lo realmente ocurrido, manteniendo diferenciadas planificación, realización efectiva, participación, Resultado, satisfacción y reconocimiento.

---

## 2. Justificación del Sequence Diagram

La evaluación definitiva conforme a §5 de `DS-000`, realizada después de estabilizar `DA-013`, determina que existe valor adicional suficiente para crear un Sequence Diagram.

Concurren de forma material los siguientes factores:

* colaboración entre el `Gestor` y varias responsabilidades conceptuales;
* orden temporal significativo entre identificación de la realización, condiciones, preparación contextual, participaciones, Resultados y efectos;
* comprobaciones especializadas de Instructor y capacitación;
* utilización condicionada de planificación, ubicación, recursos, logística y Desplazamiento sin absorber sus procesos responsables;
* repetición significativa para uno o varios `AlumnoActa`;
* alternativas en participación efectiva, Resultado y satisfacción de `TituloPractica`;
* necesidad de distinguir hecho material, validez y efectos;
* conservación histórica posterior a los hechos y decisiones funcionales;
* y devolución final de un Resultado interpretable al `Gestor`.

`DA-013` expresa adecuadamente el recorrido funcional, pero no pretende resolver por sí mismo qué responsabilidad solicita información a cuál, qué respuestas regresan a la coordinación ni el orden temporal de esas colaboraciones.

Por tanto:

**necesidad de Sequence Diagram = justificada.**

**identificador = `DS-013 — Gestionar la realización de una Practica`.**

---

## 3. Nivel y fuentes

### 3.1. Nivel

**Conceptual o de análisis.**

No se introducirán controladores, servicios, repositorios, endpoints, tablas, modelos Eloquent, componentes Android, clases Java ni mecanismos de persistencia.

### 3.2. Fuentes responsables

Fuente funcional principal: `CU-014 — Gestionar la realización de una Practica`.

Proceso principal: `PRC-004 — Gestionar la Realización de una Practica`.

Fuente gráfica complementaria: `DA-013 — Gestionar la realización de una Practica`.

Fuentes de frontera: `PRC-005`, `PRC-010`, `PRC-011`, `PRC-012` y `PRC-013`.

Fuentes transversales: DOM, RF, RN, `DS-000`, `NOM-001`, `NOM-002`, `NOM-004` y `ARQ-000`.

---

## 4. Fronteras de la interacción

Se conservarán expresamente:

**planificación ≠ realización efectiva.**

**asignación de recursos ≠ utilización efectiva.**

**realización ≠ participación individual.**

**participación ≠ Resultado favorable.**

**Resultado favorable ≠ satisfacción automática de `TituloPractica`.**

**realización actual ≠ reconocimiento de un antecedente.**

**hecho material producido ≠ validez automática de todos sus efectos.**

**histórico funcional ≠ Auditoria.**

Las responsabilidades contextuales aportarán información o recibirán referencias de revisión sin ejecutar íntegramente planificación, asignación, Desplazamiento, acreditación, reconocimiento o comunicación.

---

## 5. Participantes

Se establecen inicialmente ocho participantes/lifelines conceptuales.

### 5.1. `Gestor`

Actor UML canónico reutilizado. Se conserva sin modificación la `Documentation` propia del Actor UML compartido.

### 5.2. `Gestión de la realización de Practica`

Responsabilidad conceptual coordinadora.

**Documentation exacta**

> Coordina funcionalmente la gestión de una realización concreta de Practica, integra su contexto y condiciones, solicita las comprobaciones especializadas necesarias, coordina participaciones y Resultados, determina los efectos que correspondan y mantiene las fronteras con procesos especializados sin anticipar una solución técnica de implementación.

### 5.3. `Condiciones de la realización`

Responsabilidad conceptual de comprobación funcional.

**Documentation exacta**

> Determina y reevalúa las condiciones aplicables a la preparación, participación, realización, validación y efectos de la Practica según el sujeto, ámbito y momento funcional correspondiente, sin transformar artificialmente todas las condiciones en requisitos del AlumnoActa.

### 5.4. `Instructor y capacitación`

Responsabilidad conceptual especializada.

**Documentation exacta**

> Determina cuándo la realización requiere Instructor, comprueba la capacitación exigible en el contexto correspondiente y permite conservar su participación contextual sin convertir al Instructor en actor del Sistema ni considerar universal una capacitación válida para otro ámbito.

### 5.5. `Contexto temporal, ubicación y recursos`

Responsabilidad conceptual contextual.

**Documentation exacta**

> Aporta y contrasta el contexto temporal, la ubicación y los recursos relevantes para la realización, manteniendo diferenciadas previsión y hecho efectivo, Centro y LugarPractica específico, asignación y utilización, e identificando necesidades logísticas o de Desplazamiento sin absorber sus procesos responsables.

### 5.6. `Participaciones de la Practica`

Responsabilidad conceptual de participación individual.

**Documentation exacta**

> Gestiona conceptualmente la identificación y conservación de la participación efectiva de cada AlumnoActa en la realización mediante AlumnoActaPractica, evitando crear una participación ficticia cuando no exista asistencia o intervención efectiva.

### 5.7. `Resultados y efectos académicos`

Responsabilidad conceptual de interpretación funcional.

**Documentation exacta**

> Conserva el Resultado individual cuando corresponda y determina separadamente el efecto que una participación válida puede producir sobre el TituloPractica aplicable, sin equiparar participación, Resultado favorable, satisfacción, reconocimiento ni situación académica final.

### 5.8. `Histórico funcional de la realización`

Responsabilidad conceptual de conservación.

**Documentation exacta**

> Conserva el contexto, participantes, condiciones, Fechas, ubicación, recursos, Resultados, efectos e incidencias necesarios para interpretar históricamente la realización y sus participaciones sin sustituir este significado por Auditoria técnica.

No se crearán lifelines independientes para `Alumno`, `AlumnoActa`, `Acta`, `Practica`, `TituloPractica`, `ActaPractica`, `ActaPracticaInstructor`, `AlumnoActaPractica`, Centro, `LugarPractica`, Buque, Recurso, Fecha, Normativa, Configuracion o Auditoria únicamente porque sean información o conceptos utilizados por la interacción.

---

## 6. Orden temporal de alto nivel

La interacción seguirá conceptualmente:

1. solicitud de gestión por el `Gestor`;
2. identificación de Acta, Practica y realización;
3. determinación de `TituloPractica` cuando corresponda;
4. comprobación de existencia o constitución de `ActaPractica`;
5. determinación de condiciones aplicables;
6. tratamiento de Instructor y capacitación cuando corresponda;
7. obtención del contexto temporal, ubicación, recursos y necesidades logísticas;
8. determinación o confirmación de Fechas funcionales;
9. tratamiento iterativo de cada `AlumnoActa`;
10. reevaluación de condiciones individuales;
11. conservación de participación efectiva;
12. conservación de Resultado cuando corresponda;
13. determinación independiente del efecto sobre `TituloPractica`;
14. comprobación de coherencia global;
15. confirmación del `Gestor` cuando el recorrido lo permita;
16. consolidación de la realización y sus efectos;
17. conservación del histórico funcional;
18. información del Resultado al `Gestor`.

---

## 7. Catálogo definitivo de mensajes

El catálogo se define desde la perspectiva de interacción. No reproduce mecánicamente las Actions ni las decisiones de `DA-013`. Cada mensaje conserva una responsabilidad temporal identificable y una `Documentation` exacta reutilizable en la guía de implementación.

### 7.1. M01 — `Solicitar gestión de una realización de Practica`
`Gestor` → `Gestión de la realización de Practica`

> Solicita gestionar una realización concreta de Practica dentro de un contexto de Acta suficientemente identificable.

### 7.2. M02 — `Identificar contexto e identidad de la realización`
Self-message de `Gestión de la realización de Practica`.

> Identifica Acta, Practica, contexto funcional, TituloPractica cuando corresponda y posible realización existente antes de atribuir nuevos efectos.

### 7.3. M03 — `Determinar condiciones aplicables`
`Gestión de la realización de Practica` → `Condiciones de la realización`

> Solicita determinar las condiciones aplicables a la realización y su momento de exigibilidad.

### 7.4. R03 — `Aportar condiciones de la realización`
`Condiciones de la realización` --> `Gestión de la realización de Practica`

> Devuelve las condiciones aplicables diferenciando las que resulten satisfechas, pendientes no impeditivas o impeditivas según su ámbito.

### 7.5. M04 — `Comprobar necesidad y condiciones de Instructor`
`Gestión de la realización de Practica` → `Instructor y capacitación`

> Solicita determinar si la realización requiere Instructor y qué condiciones de capacitación deberán comprobarse cuando corresponda.

### 7.6. R04 — `Informar necesidad de Instructor`
`Instructor y capacitación` --> `Gestión de la realización de Practica`

> Devuelve si la realización requiere Instructor y las condiciones de capacitación que deberán comprobarse en ese contexto, sin considerar todavía identificado ni válido a ningún Instructor concreto.

### 7.7. M05 — `Solicitar identificación de Instructor participante`
`Gestión de la realización de Practica` → `Gestor`

> Solicita al Gestor identificar uno o varios Instructores que hayan de participar en la realización cuando la necesidad de Instructor haya quedado determinada.

### 7.8. R05 — `Aportar Instructor participante`
`Gestor` --> `Gestión de la realización de Practica`

> Aporta la identidad funcional del Instructor o Instructores cuya participación debe comprobarse en el contexto de la realización.

### 7.9. M06 — `Comprobar capacitación del Instructor identificado`
`Gestión de la realización de Practica` → `Instructor y capacitación`

> Solicita comprobar la capacitación y demás condiciones exigibles del Instructor o Instructores identificados para esta realización concreta.

### 7.10. R06 — `Informar validez contextual del Instructor`
`Instructor y capacitación` --> `Gestión de la realización de Practica`

> Devuelve la validez contextual de la participación del Instructor diferenciando condiciones satisfechas, pendientes no impeditivas y condiciones impeditivas.

### 7.11. M06a — `Conservar participación contextual de Instructor`
Self-message de `Gestión de la realización de Practica` dentro de `CF02 — Validez contextual del Instructor` → `[condiciones satisfechas]`.

> Conserva la participación del Instructor en la realización concreta mediante el contexto funcional correspondiente, permitiendo interpretar su función y participación sin convertirlo en actor del Sistema.

### 7.12. M06b — `Conservar condición pendiente de Instructor`
Self-message de `Gestión de la realización de Practica` dentro de `CF02 — Validez contextual del Instructor` → `[pendiente no impeditivo]`.

> Conserva la condición de Instructor todavía pendiente cuando las reglas permiten continuar, limitando únicamente los efectos que dependan de su resolución y sin borrar el resto del contexto de la realización.

### 7.13. M06c — `Conservar limitación de validez por Instructor`
Self-message de `Gestión de la realización de Practica` dentro de `CF02 — Validez contextual del Instructor` → `[condición impeditiva]`.

> Conserva la condición impeditiva relacionada con Instructor y el contexto necesario para interpretar sus efectos, evitando atribuir validez funcional al efecto afectado aunque deban conservarse hechos materiales ya producidos.

### 7.11. M07 — `Solicitar contexto temporal, ubicación y recursos`
`Gestión de la realización de Practica` → `Contexto temporal, ubicación y recursos`

> Solicita obtener o contrastar la previsión temporal, la ubicación, los recursos y las necesidades logísticas relevantes para la realización, sin confundir asignación previa con utilización efectiva.

### 7.12. R07 — `Aportar contexto de realización`
`Contexto temporal, ubicación y recursos` --> `Gestión de la realización de Practica`

> Devuelve el contexto temporal, de ubicación, recursos y logística aplicable manteniendo diferenciados los elementos previstos, asignados, comunicados y efectivamente utilizados cuando corresponda.

### 7.13. M08 — `Solicitar datos efectivos de la realización`
`Gestión de la realización de Practica` → `Gestor`

> Solicita al Gestor completar o confirmar los recursos efectivamente participantes y las Fechas funcionales que no puedan establecerse suficientemente a partir del contexto previo.

### 7.14. R08 — `Aportar datos efectivos de la realización`
`Gestor` --> `Gestión de la realización de Practica`

> Aporta o confirma los recursos materialmente participantes y las Fechas funcionales disponibles, conservando la diferencia entre previsión y realización efectiva.

### 7.15. M09 — `Solicitar AlumnoActa participante`
`Gestión de la realización de Practica` → `Gestor`

> Solicita identificar el AlumnoActa cuya participación debe tratarse en la iteración actual.

### 7.16. R09 — `Aportar AlumnoActa participante`
`Gestor` --> `Gestión de la realización de Practica`

> Aporta el AlumnoActa cuya participación debe comprobarse y, en su caso, conservarse.

### 7.17. M10 — `Reevaluar condiciones individuales`
`Gestión de la realización de Practica` → `Condiciones de la realización`

> Solicita reevaluar las condiciones individuales exigibles al AlumnoActa en el momento funcional correspondiente.

### 7.18. R10 — `Informar condiciones individuales`
`Condiciones de la realización` --> `Gestión de la realización de Practica`

> Devuelve la situación de las condiciones individuales aplicables sin convertir automáticamente todo pendiente en impedimento ni crear una participación inexistente.

### 7.19. M11 — `Conservar participación efectiva`
`Gestión de la realización de Practica` → `Participaciones de la Practica`

> Solicita conservar mediante AlumnoActaPractica la participación materialmente producida del AlumnoActa en la realización correcta.

### 7.20. R11 — `Confirmar participación conservada`
`Participaciones de la Practica` --> `Gestión de la realización de Practica`

> Confirma la conservación contextual de la participación efectiva sin atribuir por sí misma Resultado favorable ni satisfacción de TituloPractica.

### 7.21. M12 — `Solicitar Resultado individual`
`Gestión de la realización de Practica` → `Gestor`

> Solicita aportar o confirmar el Resultado individual cuando la participación requiera un Resultado funcionalmente interpretable.

### 7.22. R12 — `Aportar Resultado individual`
`Gestor` --> `Gestión de la realización de Practica`

> Aporta o confirma el Resultado correspondiente a la participación tratada sin convertirlo por sí mismo en satisfacción automática del requisito académico.

### 7.23. M13 — `Conservar Resultado y determinar efecto académico`
`Gestión de la realización de Practica` → `Resultados y efectos académicos`

> Solicita conservar el Resultado cuando corresponda y determinar separadamente el efecto que la participación válida produce sobre el TituloPractica aplicable.

### 7.24. R13 — `Informar efecto de la participación`
`Resultados y efectos académicos` --> `Gestión de la realización de Practica`

> Devuelve si la participación satisface, no satisface, deja pendiente o no permite determinar el efecto sobre el TituloPractica correspondiente, sin confundir ese efecto con reconocimiento ni con situación académica final.

### 7.25. M14 — `Comprobar coherencia global de la realización`
Self-message de `Gestión de la realización de Practica`.

> Integra las condiciones, hechos, participaciones, Resultados y efectos conservados para determinar el recorrido de cierre funcional aplicable a la realización.

### 7.26. M15 — `Solicitar confirmación de actuación`
`Gestión de la realización de Practica` → `Gestor`

> Solicita la confirmación funcional del Gestor cuando las comprobaciones permiten consolidar total o limitadamente la actuación.

### 7.27. R15 — `Confirmar actuación`
`Gestor` --> `Gestión de la realización de Practica`

> Confirma la actuación dentro del ámbito autorizado y conforme a las comprobaciones comunicadas, sin sustituir la validez funcional determinada por el Sistema.

### 7.28. M16 — `Conservar histórico funcional de la realización`
`Gestión de la realización de Practica` → `Histórico funcional de la realización`

> Solicita conservar el significado histórico suficiente de la realización, sus participaciones, condiciones, Resultados, efectos y, cuando proceda, la referencia al antecedente o a la incoherencia detectada.

### 7.29. R16 — `Confirmar histórico conservado`
`Histórico funcional de la realización` --> `Gestión de la realización de Practica`

> Confirma la conservación funcional necesaria para interpretar posteriormente lo ocurrido sin depender exclusivamente de Auditoria técnica.

### 7.30. M17a–M17e — Información final del Resultado

La responsabilidad conceptual de informar el Resultado se materializa mediante una instancia diferenciada en cada operando de cierre:

* `M17a — Informar realización consolidada`;
* `M17b — Informar realización con efectos pendientes o limitados`;
* `M17c — Informar hecho material sin efecto funcional válido`;
* `M17d — Informar gestión no consolidada por incoherencia`;
* `M17e — Informar derivación del antecedente a reconocimiento`.

Todas tienen origen `Gestión de la realización de Practica` y destino `Gestor`. Sus `Documentation` exactas se conservan en la guía específica junto al punto material de construcción.

---

## 8. Alternativas y Combined Fragments

Los Combined Fragments se justifican únicamente cuando modifican realmente la colaboración temporal. Por ello, la identificación de `TituloPractica`, la existencia de `ActaPractica` y la clasificación del efecto académico no se transforman automáticamente en `alt` si la secuencia posterior no cambia.

### 8.1. CF01 — `Instructor requerido` — `opt`

Guarda: `[requiere Instructor]`.

Contiene la identificación del Instructor, la comprobación de su capacitación y `CF02 — Validez contextual del Instructor`.

### 8.2. CF02 — `Validez contextual del Instructor` — `alt`

Anidado en `CF01 — Instructor requerido` → `[requiere Instructor]`.

Operandos:
* `[condiciones satisfechas]`;
* `[pendiente no impeditivo]`;
* `[condición impeditiva]`.

La clasificación condiciona el cierre posterior, pero no obliga a duplicar toda la secuencia común restante.

### 8.3. CF03 — `Datos efectivos complementarios` — `opt`

Guarda: `[datos efectivos requieren confirmación]`.

Representa la interacción adicional con el Gestor cuando el contexto previo no basta para conocer recursos efectivamente participantes o Fechas funcionales.

### 8.4. CF04 — `Participaciones de AlumnoActa` — `loop`

Guarda: `[mientras existan participaciones que tratar]`.

Contiene la identificación del AlumnoActa, la reevaluación de condiciones y `CF05 — Participación efectiva`.

### 8.5. CF05 — `Participación efectiva` — `alt`

Anidado en `CF04 — Participaciones de AlumnoActa`.

Operandos:
* `[participa efectivamente]`;
* `[no participa]`.

La rama `[no participa]` no crea `AlumnoActaPractica`, no solicita Resultado y vuelve a la siguiente iteración cuando exista.

### 8.6. CF05.1 — `Resultado individual` — `opt`

Anidado en `CF05 — Participación efectiva` → `[participa efectivamente]`.

Guarda: `[requiere Resultado]`.

Contiene la solicitud y aportación del Resultado individual. Después, la secuencia común determina el efecto académico.

### 8.7. CF06 — `Cierre funcional de la realización` — `alt`

Fragmento de nivel principal posterior a la comprobación de coherencia global.

Operandos:
* `[coherente]`;
* `[efectos pendientes o limitados]`;
* `[hecho material sin efecto funcional válido]`;
* `[incoherencia bloqueante]`;
* `[corresponde a antecedente histórico]`.

Cada operando conserva únicamente la confirmación, histórico e información final que realmente le correspondan. La guía específica define su construcción exacta, Documentation de fragmentos y operandos y el mapa completo de anidamiento.

---

## 9. Resultados

El DS deberá permitir distinguir dinámicamente:

* `Realización consolidada`;
* `Realización con efectos pendientes o limitados`;
* `Hecho material conservado sin efecto funcional válido`;
* `Gestión no consolidada por incoherencia`;
* `Antecedente derivado a reconocimiento`.

Estos Resultados no obligan a una lifeline propia ni a un Combined Fragment por cada Resultado cuando puedan derivarse inequívocamente del recorrido.

---

## 10. Criterios de representación

1. No transformar mecánicamente cada Action de `DA-013` en mensaje.
2. No transformar mecánicamente cada Decision Node en Combined Fragment.
3. Reutilizar `Gestor`; no crear un Actor duplicado.
4. Mantener los demás participantes como responsabilidades conceptuales, no como clases técnicas.
5. Utilizar replies conceptuales cuando exista una solicitud seguida de una devolución significativa.
6. No crear lifelines para conceptos de dominio sin responsabilidad dinámica propia.
7. Mantener las fronteras con planificación, asignación, Desplazamiento, acreditación, reconocimiento y comunicaciones.
8. Mantener `Auditoria` fuera del histórico funcional.
9. Utilizar denominaciones humanas para Combined Fragments; los códigos internos serán auxiliares.
10. Toda referencia operativa en la guía deberá incluir código auxiliar y nombre funcional legible; nunca código aislado.

---

## 11. Correspondencia con la materialización UML

`DS-013` dispone ya de representación material completa en Visual Paradigm 17. La revisión visual se ha realizado sobre `DS-013 — Gestionar la realización de una Practica(2).jpg` y el contraste estructural sobre `fav(9).xmi`. La materialización conserva ocho participantes, los Combined Fragments previstos, sus anidamientos funcionales y los mensajes de conservación diferenciados de `CF02`. La imagen y el XMI actúan únicamente como evidencias de contraste y no como fuente funcional independiente.

Cadena de autoridad:

`CU-014 / PRC-004 y fuentes responsables`
→ `DA-013 — fuente gráfica complementaria`
→ `DS-013 — fuente canónica de interacción`
→ `DS-013-Implementacion-Visual-Paradigm.md — guía específica`
→ `Sequence Diagram materializado`
→ `XMI / imágenes — evidencias de contraste`.

---

## 12. Estado de revisión

`DS-013 — Gestionar la realización de una Practica` queda en:

**Versión 0.1 — En revisión.**

La construcción material, la revisión visual y el contraste estructural XMI han sido realizados. Quedan pendientes la revisión formal completa conforme a los criterios vigentes de `DS-000`, la revisión transversal y el cierre documental.


### 12.1. Revisión formal conforme a DS-000

Completada la construcción material, la revisión visual y el contraste estructural mediante XMI, se han aplicado individualmente los 36 criterios vigentes de §17 de `DS-000`.

**Criterios 1–12 = 12/12 satisfechos.**

Se confirma la necesidad real del Sequence Diagram, la identificación estable de fuentes, el nivel conceptual o de análisis, la justificación de los ocho participantes, la reutilización del Actor canónico `Gestor`, la ausencia de lifelines técnicas o de dominio sin responsabilidad dinámica, y el uso correcto de mensajes, replies y self-messages.

**Criterios 13–24 = 12/12 satisfechos.**

Se confirma el orden temporal, la utilización selectiva de Combined Fragments, la adecuación de `opt`, `alt` y `loop`, las guardas funcionales, la ausencia de mensajes de relleno, el anidamiento correcto de `CF02`, `CF05` y `CF05.1`, la repetición intencionada de participaciones, la separación entre condiciones, excepciones y Resultados, el mantenimiento del nivel conceptual y la trazabilidad con `CU-014`, `DA-013`, `PRC-004`, RF/RN y dominio.

**Criterios 25–36 = 12/12 satisfechos.**

25. **Satisfecho.** La materialización UML no contradice la fuente canónica; las rectificaciones de `CF02` se han propagado al documento y a la guía.
26. **Satisfecho.** Se reutiliza el Actor UML canónico `Gestor` y no se crean copias conceptuales innecesarias.
27. **Satisfecho.** No existe duplicidad injustificada de actores ni de elementos UML; Instructor y AlumnoActa permanecen conceptos funcionales cuando no interactúan directamente con el Sistema.
28. **Satisfecho.** La representación es independiente de Laravel, Android, Java, API, controladores, repositorios, persistencia y demás decisiones técnicas futuras.
29. **Satisfecho.** El diagrama aporta valor adicional al explicitar colaboración temporal, solicitudes, replies, validación contextual del Instructor, iteración de participaciones, Resultado individual, efecto académico y cierre funcional.
30. **Satisfecho.** La `Documentation` necesaria para participantes, mensajes, replies, self-messages, Combined Fragments y operandos está definida canónicamente y repetida de forma controlada junto a los pasos de construcción.
31. **Satisfecho.** La guía específica es autocontenida y utiliza referencias operativas en forma `código auxiliar — nombre funcional legible`, sin exigir búsquedas repetitivas.
32. **Satisfecho.** La complejidad estructural justificó comprobación XMI, utilizada para contrastar participantes, mensajes, replies, self-messages, Combined Fragments, operandos, guardas y anidamientos.
33. **Satisfecho.** La revisión no se ha basado únicamente en apariencia gráfica: JPG y XMI se han utilizado de forma complementaria.
34. **Satisfecho.** Fuente canónica, guía, Visual Paradigm 17 y XMI permanecen coordinados después de las rectificaciones de `CF02`.
35. **Satisfecho.** El identificador y nombre `DS-013 — Gestionar la realización de una Practica` permiten localizar establemente la unidad documental y UML.
36. **Satisfecho.** `DS-013` existe documental y materialmente y figura en el inventario principal; su estado se actualiza conjuntamente a `En revisión` y deja de describirse como pendiente de materialización.

**Revisión formal = 36/36 criterios satisfechos.**

**Correcciones formales del diagrama pendientes = 0.**

La revisión global y transversal final se completó el 2026-09-27 contra `CU-014`, `PRC-004`, DOM, RF/RN, NOM, ARQ y los procesos fronterizos aplicables. No se detectaron contradicciones funcionales ni estructurales que exigieran modificar Visual Paradigm, RF, RN o DOM.

Se confirma la separación entre `TituloPractica`, `ActaPractica`, `AlumnoActaPractica` y `ActaPracticaInstructor`; entre planificación, asignación, Desplazamiento, realización, participación, Resultado, satisfacción y reconocimiento; y entre histórico funcional y `Auditoria`.

**Revisión global y transversal = superada.**

**Estado final = `1.0 — Consolidado`.**

---

## 13. Guía específica de implementación

La construcción material se documenta separadamente en:

`DS-013-Implementacion-Visual-Paradigm.md` (referencia de trabajo: `../../../implementacion/visual-paradigm/diagramas-secuencia/DS-013-Implementacion-Visual-Paradigm.md`)

La guía deberá ser autocontenida, utilizar nombres funcionales legibles junto con cualquier código auxiliar y conservar junto a cada elemento su `Documentation` exacta.

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
