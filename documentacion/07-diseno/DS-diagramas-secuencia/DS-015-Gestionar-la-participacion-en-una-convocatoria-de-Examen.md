# DS-015 — Gestionar la participación en una convocatoria de Examen

[Imagen del diagrama](<../imagenes/diagramas-secuencia/DS-015 — Gestionar la participación en una convocatoria de Examen.jpg>).

> **Documentación provisional para revisión del tutor — no definitiva.** Trasladada desde la ficha de trabajo el 19 de noviembre de 2026. Se conserva su versión y estado; esta incorporación no acredita una nueva revisión del modelo ni pruebas de la aplicación. Los registros históricos conservan su fecha.


| Campo | Valor |
| --- | --- |
| **Documento** | DS-015 — Gestionar la participación en una convocatoria de Examen |
| **Identificador** | `DS-015` |
| **Versión** | 1.0 |
| **Estado** | Consolidado |
| **Autor** | Miguel Angel Pastora Pereila |
| **Fecha de creación** | 2026-09-29 |
| **Última revisión** | 2026-09-29 |
| **Descripción** | Ordena las colaboraciones que permiten validar y conservar una participación individual en la convocatoria efectiva. |
| **Documentos relacionados** | `CU-016` · `PRC-006` · `DS-000` · `RF-000` · `DOM-003` · `DA-015` |
| **Dependencias** | `CU-016` · `PRC-006` · `DS-000` |
| **Palabras clave** | AlumnoActa, convocatoria, participación, interacción, Combined Fragment, histórico |

---

## Índice

1. [Propósito, nivel y participantes](#1-propósito-nivel-y-participantes)
2. [Secuencia constructiva de mensajes](#2-secuencia-constructiva-de-mensajes)
3. [Organización anidada de combined fragments](#3-organización-anidada-de-combined-fragments)
4. [Resultados, justificación y pendientes](#4-resultados-justificación-y-pendientes)
5. [Revisión documental final](#5-revisión-documental-final)

---

## 1. Propósito, nivel y participantes

**Nivel de representación:** conceptual o de análisis.

Representar el intercambio temporal de la actuación, desde la solicitud hasta la respuesta, preservando la frontera de autorización, convocatoria, condiciones y resultado administrativo. Este diagrama no describe componentes técnicos, llamadas de red, estructura de persistencia ni el registro de Resultados académicos.

**Documentation canónica del diagrama:** Representa el orden de interacción entre el Gestor y las responsabilidades conceptuales del Sistema para comprobar autorización y condiciones de la convocatoria efectiva, recuperar o constituir la participación individual y conservar únicamente los hechos administrativos válidos, sin inferir Resultado académico.

| Línea de vida conceptual | Documentation contextual |
| --- | --- |
| `Gestor` | Representa a quien solicita y confirma la gestión de una participación individual dentro de su ámbito de autorización efectiva. |
| `Gestión de participación en convocatoria` | Coordina la solicitud, las comprobaciones y la conservación de los hechos de participación individual en la convocatoria efectiva; comunica el desenlace sin inferir un Resultado académico. |
| `Contexto académico` | Proporciona AlumnoActa, Titulo, Examen, convocatoria prevista y participaciones existentes para interpretar la solicitud. |
| `Condiciones de convocatoria` | Determina aplicabilidad, Fechas, Plazos, ámbito, Normativa, Documento, tasa y lugares oficiales necesarios para el hecho solicitado. |
| `Participación individual` | Conserva la relación con la convocatoria efectiva, los hechos administrativos comprobados y el contexto histórico. |

Las cuatro últimas son responsabilidades conceptuales del Sistema, no actores UML adicionales ni clases comprometidas. La autorización efectiva se muestra como comprobación de la coordinación funcional conforme a seguridad, sin inventar un participante técnico.

## 2. Secuencia constructiva de mensajes

La tabla está en el orden vertical de construcción. Los identificadores ayudan a enlazar flujos, **no forman parte de la descripción UML**. Cada mensaje tiene una descripción autosuficiente sin códigos internos. Las guardas y agrupamientos se definen en §3; se puede crear primero el hilo de mensajes y después ajustar los fragmentos anidados sin alterar su orden.

| Paso | Tipo | Emisor → receptor | Mensaje visible | Documentation del mensaje |
| --- | --- | --- | --- | --- |
| M01 | Message | Gestor → Gestión de participación en convocatoria | solicitar gestión de participación | Solicita registrar o actualizar hechos de participación para un AlumnoActa en una convocatoria de Examen. |
| M02 | Message | Gestión de participación en convocatoria → Contexto académico | obtener contexto y opciones | Obtiene el Titulo, Examen, convocatorias posibles, previsión del Acta y participaciones anteriores del AlumnoActa. |
| M03 | Reply Message | Contexto académico → Gestión de participación en convocatoria | devolver contexto y opciones | Devuelve los antecedentes necesarios para distinguir la convocatoria prevista de las participaciones individuales efectivas. |
| M04 | Message | Gestión de participación en convocatoria → Gestor | presentar convocatorias y situación | Presenta las convocatorias potencialmente aplicables y los hechos de participación ya conservados. |
| M05 | Reply Message | Gestor → Gestión de participación en convocatoria | indicar convocatoria y hechos | Indica la convocatoria efectiva y los hechos administrativos que desea incorporar en esta actuación. |
| M06 | Self Message | Gestión de participación en convocatoria → Gestión de participación en convocatoria | comprobar autorización efectiva | Comprueba la autorización aplicable a la actuación concreta sin sustituir las comprobaciones funcionales de la convocatoria. |
| M07 | Message | Gestión de participación en convocatoria → Condiciones de convocatoria | comprobar aplicabilidad y condiciones | Solicita comprobar correspondencia con el Examen y Titulo, ámbito, vigencia, Normativa y condiciones exigibles para el hecho solicitado. |
| M08 | Reply Message | Condiciones de convocatoria → Gestión de participación en convocatoria | devolver condiciones aplicables | Devuelve las condiciones comprobadas, incluidas Fechas, Plazos, evidencia, tasa y lugares cuando sean exigibles. |
| M09 | Message | Gestión de participación en convocatoria → Contexto académico | buscar participación equivalente | Busca una participación del mismo AlumnoActa en la convocatoria efectiva para evitar duplicarla. |
| M10 | Reply Message | Contexto académico → Gestión de participación en convocatoria | devolver participación existente o ausencia | Permite decidir si se evoluciona un registro anterior o se constituye una participación nueva. |
| M11 | Message | Gestión de participación en convocatoria → Participación individual | recuperar histórico existente | Recupera los hechos anteriores válidos antes de añadir un hecho posterior a la misma participación. |
| M12 | Message | Gestión de participación en convocatoria → Participación individual | preparar participación nueva | Prepara una participación nueva para la convocatoria efectiva sin modificar otras convocatorias del AlumnoActa. |
| M13 | Self Message | Gestión de participación en convocatoria → Gestión de participación en convocatoria | comprobar coherencia de hechos | Contrasta inscripción, admisión, presentación, incidencia, Fechas y lugar como hechos diferenciados, sin inferir Resultado académico. |
| M14 | Message | Gestión de participación en convocatoria → Gestor | presentar actuación verificable | Muestra el hecho que puede conservarse y la convocatoria efectiva para su confirmación. |
| M15 | Reply Message | Gestor → Gestión de participación en convocatoria | confirmar actuación | Confirma únicamente los hechos de participación cuya incorporación ha sido verificada. |
| M16 | Message | Gestión de participación en convocatoria → Participación individual | conservar participación y contexto | Conserva AlumnoActaConvocatoria, los hechos ocurridos y el contexto histórico necesario para interpretarlos. |
| M17 | Reply Message | Participación individual → Gestión de participación en convocatoria | confirmar conservación | Confirma que el registro o la actualización conserva la convocatoria efectiva y su procedencia. |
| M18 | Message | Gestión de participación en convocatoria → Gestor | comunicar participación gestionada | Comunica la situación administrativa registrada sin afirmar que exista Resultado, superación u obtención del Titulo. |
| M19 | Message | Gestión de participación en convocatoria → Gestor | comunicar impedimento | Explica por qué la actuación no puede consolidarse y mantiene intactos los hechos anteriores válidos. |

M11 y M12 son alternativas exclusivas. M19 describe **tres ocurrencias distintas** con el mismo nombre visible, una dentro de cada operando de rechazo por autorización, por condiciones y por incoherencia. Cada una comunica su causa concreta y termina su rama; ninguna se envía tras M18. Si la solicitud corresponde solo a la recuperación de una participación sin hecho nuevo, no se inventa una operación de conservación.

## 3. Organización anidada de combined fragments

```mermaid
flowchart TD
    A["alt autorización"] --> B["rama autorizada"]
    A --> R["rama sin autorización: M19"]
    B --> C["alt condiciones aplicables"]
    C --> D["rama válida"]
    C --> S["rama incompatible: M19"]
    D --> E["alt participación previa"]
    E --> F["existe: M11"]
    E --> G["ausente: M12"]
    F --> H["alt hechos coherentes"]
    G --> H
    H --> I["válidos: M14–M18"]
    H --> J["incompatibles: M19"]
```

| Fragmento | Cobertura y operandos | Documentation independiente |
| --- | --- | --- |
| `alt autorización` | Tras M06; `[autorizado]` contiene M07–M18; `[sin autorización]` contiene un mensaje terminal de impedimento. | Distingue una denegación de acceso de una incompatibilidad funcional sin realizar actuaciones protegidas. |
| `alt condiciones aplicables` | Dentro de autorizado, tras M08; `[válidas]` continúa con M09; `[incumplidas]` contiene su mensaje terminal de impedimento. | Exige las condiciones pertinentes para el hecho solicitado sin imponer prematuramente admisión o presentación. |
| `alt participación previa` | Dentro de condiciones válidas, tras M10; `[existe]` ejecuta M11; `[ausente]` ejecuta M12. | Actualiza la misma participación cuando existe y crea otra solamente para una convocatoria efectiva distinta. |
| `alt hechos coherentes` | Tras M11/M12 y M13, dentro de condiciones válidas; `[coherentes]` sigue M14–M18; `[incoherentes]` contiene su mensaje terminal de impedimento. | Impide guardar hechos incompatibles y conserva el histórico previamente válido. |

**Documentation de los operandos, junto a su guarda visible:**

| Fragmento | Guarda | Documentation del operando |
| --- | --- | --- |
| Autorización | `[autorizado]` | Continúa con la comprobación funcional cuando la actuación está permitida en el contexto aplicable. |
| Autorización | `[sin autorización]` | Comunica la denegación de acceso sin atribuir invalidez académica ni conservar nuevos hechos. |
| Condiciones aplicables | `[válidas]` | Continúa cuando la convocatoria y las condiciones exigibles para el hecho solicitado permiten gestionarlo. |
| Condiciones aplicables | `[incumplidas]` | Comunica la incompatibilidad concreta sin afirmar admisión, presentación u otro hecho no producido. |
| Participación previa | `[existe]` | Recupera el recorrido anterior de esta misma convocatoria para incorporar únicamente hechos nuevos válidos. |
| Participación previa | `[ausente]` | Prepara una participación nueva para la convocatoria efectiva conservando otras participaciones anteriores. |
| Hechos coherentes | `[coherentes]` | Permite confirmar y conservar los hechos comprobados sin deducir de ellos un Resultado académico. |
| Hechos coherentes | `[incoherentes]` | Comunica la contradicción concreta y preserva los hechos previamente conservados. |

Las tres ocurrencias terminales **Comunicar impedimento** tienen Documentation contextual diferenciada:

1. Sin autorización: «Comunica que la actuación protegida carece de autorización efectiva, sin decidir por ello la validez académica de la participación».
2. Condiciones incumplidas: «Comunica qué condición exigible de convocatoria, plazo, evidencia, tasa o lugar impide consolidar el hecho solicitado, conservando los hechos anteriores válidos».
3. Hechos incoherentes: «Comunica la contradicción entre los hechos de participación indicados sin generar otro registro ni alterar el recorrido anterior».

El último fragmento está dentro de la rama autorizada y válida, **después** del fragmento de participación previa; no se repite dentro de sus dos operandos. Si la herramienta requiere completar físicamente las cajas exteriores antes de colocar las interiores, el orden material puede organizarse por tramos, manteniendo este anidamiento y el orden vertical de mensajes. Las guardas de incompatibilidad no describen un catálogo cerrado de Estados. Cada descripción de mensaje y fragmento se expresa sin referencias a sus códigos de construcción.

## 4. Resultados, justificación y pendientes

El DS se justifica por la colaboración temporal entre la selección del Gestor, consulta del contexto, comprobación de condiciones y conservación de hechos individuales. La convocatoria prevista puede diferir de la efectiva. Un Resultado académico futuro podrá vincularse a la participación conforme a sus propios requisitos, sin crearse en esta secuencia. No se introduce un `<<include>>` por consultar condiciones ni una comunicación externa automática.

La guía operativa está preparada y la imagen y el XMI de Visual Paradigm se han contrastado en cuanto a participantes, mensajes, respuestas, descripciones y anidamiento. La exportación `fav(20260929-151309).xmi` confirma el nombre y la descripción de la línea de vida coordinadora, los 21 mensajes (seis respuestas), sus extremos y descripciones, los tres impedimentos diferenciados y el anidamiento de los cuatro fragmentos `alt`. El contraste material y la revisión documental conforme a DS-000 y CU-000 quedan cerrados. **Estado: 1.0 — Consolidado**.


## 5. Revisión documental final

Revisión cerrada el 2026-09-29 conforme a los 45 criterios de `DS-000 §17`, CU-016 consolidado, PRC-006, RF-EVA-004/005/006, RN-EVA-005/006/007/009/010, DA-015, NOM-001, NOM-002, NOM-004 y la separación documental de ARQ-000.

| Criterios | Comprobación y resultado |
| --- | --- |
| 1–9 | Colaboración temporal justificada, fuentes y nivel conceptual explícitos. Gestor reutiliza su Actor; las demás lifelines son responsabilidades conceptuales. |
| 10–13 | Intención y orden temporal comprensibles. Los self-messages separan autorización y coherencia. Las seis respuestas corresponden a obtener contexto, presentar opciones, comprobar condiciones, buscar participación, presentar actuación y conservar hechos. |
| 14–20 | Cuatro alt con guardas funcionales y pertenencia correcta. Participación previa y Hechos coherentes son hermanos en la rama válida; los tres impedimentos son ocurrencias intencionadas en sus operandos respectivos. |
| 21–29 | Conservación administrativa diferenciada de Resultado académico y comunicación; no se anticipan redes, clases ni persistencia. La colaboración añade información respecto del DA. |
| 30–39 | Guía autocontenida, mapa previo y construcción lineal con nombres humanos, origen/destino, ubicación, posición, Documentation y padre/operando de cada fragmento. |
| 40–43 | Comprobación conjunta por bloques; imagen y XMI actualizado confirman cinco participantes, 21 mensajes, seis replies, tres impedimentos y cuatro alt anidados. |
| 44–45 | Identidad estable e índice de familia actualizado. |

El comportamiento vigente representa una solicitud de constitución o actualización, no una consulta independiente. Las condiciones concretas se comprueban por actuación; la convocatoria prevista no altera la participación efectiva. La falta de autorización no se interpreta como invalidez académica. Los Resultados de Examen se registran mediante CU-017 y no dentro de esta secuencia.

La revisión no cambia nombres, tipos de mensaje, extremos, Documentation ni anidamiento del modelo contrastado. **Resultado: 1.0 — Consolidado.**

## Exportación para la entrega provisional

La imagen de este diagrama se exportará desde el modelo actualizado de `cursos.vpp`. No se traslada el JPG histórico de FAV. La ficha queda disponible para revisión documental mientras su imagen está pendiente.


**Recepción de exportaciones — 2026-11-20:** JPG incorporado al catálogo documental. Comprobadas su apertura y la correspondencia del código con esta ficha. Se conservan la versión funcional, el estado y los contrastes anteriores; esta incorporación no acredita por sí sola una nueva revisión completa del modelo.
